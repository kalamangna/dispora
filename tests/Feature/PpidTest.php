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

    public function test_objection_workflow_eligibility_tracking_and_admin_resolution(): void
    {
        $openItem = InformationRequest::create([
            'ticket_number' => 'PPID-2026-OPEN01',
            'applicant_name' => 'Rina Pemohon',
            'applicant_email' => 'rina@example.test',
            'applicant_address' => 'Sinjai Utara',
            'information_detail' => 'Data realisasi kegiatan 2026.',
            'usage_purpose' => 'Penelitian',
            'delivery_method' => 'online',
            'status' => InformationRequest::STATUS_SUBMITTED,
            'due_at' => now()->addDays(5)->toDateString(),
        ]);

        // Permohonan masih dalam tenggat tidak boleh diajukan keberatan.
        $this->post(route('ppid.objections.store'), [
            'ticket_number' => $openItem->ticket_number,
            'contact' => 'rina@example.test',
            'objection_reason' => 'tidak_ditanggapi',
            'objection_detail' => 'Belum ada balasan.',
        ])->assertSessionHasErrors('ticket_number');

        // Setelah ditolak, keberatan wajib diterima dan mendapat tiket KEB-YYYY-XXXXXX + tenggat 30 hari kerja.
        $openItem->update(['status' => InformationRequest::STATUS_REJECTED]);

        // Kontak salah ditolak dengan pesan generik.
        $this->post(route('ppid.objections.store'), [
            'ticket_number' => $openItem->ticket_number,
            'contact' => 'salah@example.test',
            'objection_reason' => 'penolakan',
            'objection_detail' => 'Mohon ditinjau ulang.',
        ])->assertSessionHasErrors('ticket_number');

        $expectedDue = InformationRequest::addBusinessDays(now(), 30)->toDateString();

        $this->post(route('ppid.objections.store'), [
            'ticket_number' => strtolower($openItem->ticket_number),
            'contact' => 'RINA@EXAMPLE.TEST',
            'objection_reason' => 'penolakan',
            'objection_detail' => 'Mohon dasar hukum penolakan dijelaskan.',
        ])->assertRedirect(route('ppid.objections.submitted'));

        $openItem->refresh();
        $this->assertNotNull($openItem->objection_ticket);
        $this->assertStringStartsWith('KEB-', $openItem->objection_ticket);
        $this->assertSame(InformationRequest::OBJECTION_STATUS_SUBMITTED, $openItem->objection_status);
        $this->assertSame($expectedDue, $openItem->objection_due_at?->toDateString());

        // Keberatan kedua pada tiket yang sama ditolak.
        $this->post(route('ppid.objections.store'), [
            'ticket_number' => $openItem->ticket_number,
            'contact' => 'rina@example.test',
            'objection_reason' => 'penolakan',
            'objection_detail' => 'Duplikat keberatan.',
        ])->assertSessionHasErrors('ticket_number');

        // Admin memfilter keberatan dan menyimpan keputusan Atasan PPID (tercatat di Audit Log).
        $admin = User::factory()->create();
        $this->actingAs($admin)
            ->get(route('admin.ppid.requests.index', ['keberatan' => '1']))
            ->assertOk()
            ->assertSee($openItem->ticket_number)
            ->assertSee('Keberatan: Diajukan');

        $this->actingAs($admin)
            ->put(route('admin.ppid.requests.objection.update', $openItem->id), [
                'objection_status' => InformationRequest::OBJECTION_STATUS_ACCEPTED,
                'objection_response_note' => 'Keberatan diterima, dokumen akan diberikan.',
            ])->assertRedirect(route('admin.ppid.requests.show', $openItem->id));

        $this->assertDatabaseHas('audit_logs', [
            'module' => 'ppid_requests',
            'action' => 'updated',
            'subject_label' => $openItem->objection_ticket,
        ]);

        auth()->logout();

        // Pemohon melihat keputusan Atasan PPID lewat tiket permohonan maupun tiket keberatan.
        $this->post(route('ppid.requests.track.submit'), [
            'ticket_number' => $openItem->ticket_number,
            'contact' => 'rina@example.test',
        ])->assertOk()
            ->assertSee($openItem->objection_ticket)
            ->assertSee('Diterima')
            ->assertSee('Keberatan diterima, dokumen akan diberikan.');

        $this->post(route('ppid.requests.track.submit'), [
            'ticket_number' => strtolower($openItem->objection_ticket),
            'contact' => 'rina@example.test',
        ])->assertOk()
            ->assertSee($openItem->ticket_number)
            ->assertSee('Keberatan diterima, dokumen akan diberikan.');
    }

    public function test_public_ppid_displays_service_summary_without_personal_data(): void
    {
        InformationRequest::create([
            'ticket_number' => 'PPID-2026-RKP001',
            'applicant_name' => 'Rahasia Pemohon',
            'applicant_email' => 'rahasia@example.test',
            'applicant_address' => 'Alamat Rahasia',
            'information_detail' => 'Rincian rahasia',
            'usage_purpose' => 'Arsip',
            'delivery_method' => 'online',
            'status' => InformationRequest::STATUS_COMPLETED,
            'due_at' => now()->toDateString(),
            'objection_ticket' => 'KEB-2026-RKP001',
            'objection_reason' => 'tidak_sesuai',
            'objection_detail' => 'Uraian rahasia',
            'objection_status' => InformationRequest::OBJECTION_STATUS_ACCEPTED,
            'objection_submitted_at' => now(),
            'objection_due_at' => now()->addDays(30)->toDateString(),
        ]);

        $this->get(route('ppid.index'))
            ->assertOk()
            ->assertSee('Laporan Layanan Informasi')
            ->assertSee((string) now()->year)
            ->assertDontSee('Rahasia Pemohon')
            ->assertDontSee('rahasia@example.test')
            ->assertDontSee('PPID-2026-RKP001')
            ->assertDontSee('KEB-2026-RKP001');
    }

    public function test_sp4n_lapor_and_skm_links_render_safely_from_settings(): void
    {
        $this->get(route('ppid.index'))
            ->assertOk()
            ->assertSee('https://www.lapor.go.id', false)
            ->assertDontSee('Survei Kepuasan (SKM)');

        $admin = User::factory()->create();
        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'sp4n_lapor_url' => 'javascript:alert(1)',
                'skm_url' => 'javascript:alert(2)',
            ])->assertSessionHasErrors(['sp4n_lapor_url', 'skm_url']);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'sp4n_lapor_url' => 'https://sinjai.lapor.go.id',
                'skm_url' => 'https://skm.sinjaikab.go.id/dispora',
            ])->assertRedirect(route('admin.settings.edit'));

        auth()->logout();

        $this->get(route('ppid.index'))
            ->assertOk()
            ->assertSee('https://sinjai.lapor.go.id', false)
            ->assertSee('https://skm.sinjaikab.go.id/dispora', false)
            ->assertSee('Survei Kepuasan (SKM)');
    }
}
