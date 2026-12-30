<?php

namespace Tests\Feature;

use App\Models\InformationRequest;
use App\Models\PpidDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PpidTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_ppid_filters_and_blocks_exempt_downloads(): void
    {
        PpidDocument::create([
            'title' => 'Laporan Keuangan 2026',
            'category' => 'berkala',
            'year' => 2026,
            'external_url' => 'https://example.test/laporan.pdf',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $exempt = PpidDocument::create([
            'title' => 'Daftar Rahasia Kepegawaian',
            'category' => PpidDocument::CATEGORY_EXEMPT,
            'year' => 2026,
            'description' => 'UU KIP Pasal 17',
            'file_path' => '/documents/ppid/tidak-boleh-tampil.pdf',
            'external_url' => 'https://evil.test/rahasia.pdf',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->assertNull($exempt->publicFileUrl());
        $this->assertNull($exempt->safeExternalUrl());

        $this->get(route('ppid.index'))
            ->assertOk()
            ->assertSee('Laporan Keuangan 2026')
            ->assertSee('Daftar Rahasia Kepegawaian')
            ->assertSee('UU KIP Pasal 17')
            ->assertDontSee('tidak-boleh-tampil.pdf', false)
            ->assertDontSee('evil.test/rahasia.pdf', false);

        $this->get(route('ppid.index', ['kategori' => 'dikecualikan']))
            ->assertOk()
            ->assertSee('Daftar Rahasia Kepegawaian')
            ->assertDontSee('Laporan Keuangan 2026');

        $this->get(route('ppid.index', ['q' => 'Keuangan', 'tahun' => 2026]))
            ->assertOk()
            ->assertSee('Laporan Keuangan 2026')
            ->assertDontSee('Daftar Rahasia Kepegawaian');
    }

    public function test_public_file_url_allows_legacy_documents_and_blocks_traversal(): void
    {
        $legacy = new PpidDocument([
            'category' => 'berkala',
            'file_path' => '/documents/2021-LKJ-Dispora.pdf',
        ]);
        $traversal = new PpidDocument([
            'category' => 'berkala',
            'file_path' => '/documents/../.env',
        ]);
        $outside = new PpidDocument([
            'category' => 'berkala',
            'file_path' => '/images/logo.png',
        ]);

        $this->assertSame('/documents/2021-LKJ-Dispora.pdf', $legacy->publicFileUrl());
        $this->assertNull($traversal->publicFileUrl());
        $this->assertNull($outside->publicFileUrl());
    }

    public function test_admin_cannot_attach_file_or_url_to_exempt_document_and_switching_clears_old_attachment(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $pdf = UploadedFile::fake()->create('rahasia.pdf', 100, 'application/pdf');

        $this->post(route('admin.ppid.store'), [
            'title' => 'Dokumen Rahasia',
            'category' => PpidDocument::CATEGORY_EXEMPT,
            'file' => $pdf,
            'external_url' => 'https://example.test/rahasia.pdf',
            'is_published' => '1',
        ])->assertSessionHasErrors(['file', 'external_url']);

        $publicPdf = UploadedFile::fake()->create('publik.pdf', 100, 'application/pdf');
        $this->post(route('admin.ppid.store'), [
            'title' => 'Dokumen Awal Publik',
            'category' => 'berkala',
            'year' => 2026,
            'file' => $publicPdf,
            'external_url' => 'https://example.test/awal.pdf',
            'is_published' => '1',
        ])->assertRedirect(route('admin.ppid.index'));

        $doc = PpidDocument::where('title', 'Dokumen Awal Publik')->firstOrFail();
        $storedRelative = ltrim((string) $doc->file_path, '/');
        $this->assertTrue(str_starts_with((string) $doc->file_path, '/documents/ppid/'));
        $this->assertTrue(File::exists(public_path($storedRelative)));

        try {
            $this->put(route('admin.ppid.update', $doc->id), [
                'title' => 'Dokumen Jadi Rahasia',
                'category' => PpidDocument::CATEGORY_EXEMPT,
                'external_url' => '',
                'is_published' => '1',
            ])->assertRedirect(route('admin.ppid.index'));

            $doc->refresh();
            $this->assertSame(PpidDocument::CATEGORY_EXEMPT, $doc->category);
            $this->assertNull($doc->file_path);
            $this->assertNull($doc->file_size);
            $this->assertNull($doc->external_url);
            $this->assertFalse(File::exists(public_path($storedRelative)));
        } finally {
            if (File::exists(public_path($storedRelative))) {
                File::delete(public_path($storedRelative));
            }
        }
    }

    public function test_information_request_honeypot_and_contact_validation(): void
    {
        $this->post(route('ppid.requests.store'), [
            'website' => 'https://spam.test',
            'applicant_name' => 'Bot',
        ])->assertRedirect(route('ppid.requests.submitted'));

        $this->assertDatabaseCount('information_requests', 0);

        $this->post(route('ppid.requests.store'), [
            'applicant_name' => 'Budi Santoso',
            'applicant_address' => 'Sinjai Utara',
            'information_detail' => 'Daftar kegiatan 2026',
            'usage_purpose' => 'Penelitian',
            'delivery_method' => 'online',
        ])->assertSessionHasErrors(['applicant_email', 'applicant_phone']);
    }

    public function test_information_request_lifecycle_with_private_signed_pdf_download(): void
    {
        Storage::fake('local');

        $this->post(route('ppid.requests.store'), [
            'applicant_name' => 'Siti Aminah',
            'applicant_email' => 'Siti@Example.Test',
            'applicant_phone' => '0812-3456-7890',
            'applicant_address' => 'Kel. Balangnipa, Sinjai Utara',
            'information_detail' => 'Rincian program kepemudaan 2026',
            'usage_purpose' => 'Referensi karya tulis',
            'delivery_method' => 'online',
        ])->assertRedirect(route('ppid.requests.submitted'));

        $item = InformationRequest::firstOrFail();
        $this->assertMatchesRegularExpression('/^PPID-\d{4}-[A-HJ-NP-Z2-9]{6}$/', $item->ticket_number);
        $this->assertSame('siti@example.test', $item->applicant_email);
        $this->assertTrue($item->matchesContact('SITI@example.test'));
        $this->assertTrue($item->matchesContact('6281234567890'));
        $this->assertFalse($item->matchesContact('salah@example.test'));

        $expectedDue = InformationRequest::addBusinessDays(Carbon::now(), 10)->toDateString();
        $this->assertSame($expectedDue, $item->due_at->toDateString());

        $this->withSession(['ppid_receipt' => [
            'ticket_number' => $item->ticket_number,
            'due_at' => $item->due_at->locale('id')->translatedFormat('d F Y'),
        ]])->get(route('ppid.requests.submitted'))
            ->assertOk()
            ->assertSee('noindex, nofollow', false)
            ->assertHeader('Cache-Control', 'no-store, private');

        $this->get(route('admin.ppid.requests.file', $item->id))
            ->assertRedirect(route('login'));

        $admin = User::factory()->create();
        $this->actingAs($admin);

        $responsePdf = UploadedFile::fake()->create('jawaban.pdf', 120, 'application/pdf');
        $this->put(route('admin.ppid.requests.update', $item->id), [
            'status' => InformationRequest::STATUS_COMPLETED,
            'response_note' => 'Dokumen terlampir.',
            'response_file' => $responsePdf,
        ])->assertRedirect(route('admin.ppid.requests.show', $item->id));

        $item->refresh();
        $this->assertNotNull($item->response_file_path);
        Storage::disk('local')->assertExists($item->response_file_path);

        auth()->logout();

        $this->post(route('ppid.requests.track.submit'), [
            'ticket_number' => $item->ticket_number,
            'contact' => 'wrong@example.test',
        ])->assertSessionHasErrors('ticket_number');

        $trackResponse = $this->post(route('ppid.requests.track.submit'), [
            'ticket_number' => strtolower($item->ticket_number),
            'contact' => '6281234567890',
        ])->assertOk()
            ->assertSee('Dokumen terlampir.')
            ->assertSee('noindex, nofollow', false)
            ->assertHeader('Cache-Control', 'no-store, private');

        $this->get(route('ppid.requests.download', $item->id))
            ->assertForbidden();

        $signedUrl = URL::temporarySignedRoute(
            'ppid.requests.download',
            now()->addMinutes(15),
            ['informationRequest' => $item->id],
        );
        $this->get($signedUrl)
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Cache-Control', 'no-store, private');

        $this->assertStringContainsString('ppid/lacak/berkas', $trackResponse->getContent());

        $expiredUrl = URL::temporarySignedRoute(
            'ppid.requests.download',
            now()->subMinute(),
            ['informationRequest' => $item->id],
        );
        $this->get($expiredUrl)->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('admin.ppid.requests.destroy', $item->id))
            ->assertRedirect(route('admin.ppid.requests.index'));

        $this->assertDatabaseMissing('information_requests', ['id' => $item->id]);
        Storage::disk('local')->assertMissing($item->response_file_path);
    }
}
