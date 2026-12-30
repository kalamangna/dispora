<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\InformationRequest;
use App\Models\Page;
use App\Models\Post;
use App\Models\PpidDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int, string> */
    protected array $createdFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->createdFiles as $path) {
            $fullPath = public_path(ltrim($path, '/'));
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        parent::tearDown();
    }

    public function test_only_super_admin_can_access_audit_log_index(): void
    {
        $this->get(route('admin.audit-logs.index'))
            ->assertRedirect(route('login'));

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin)
            ->get(route('admin.audit-logs.index'))
            ->assertForbidden();

        $superAdmin = User::factory()->superAdmin()->create();
        $this->actingAs($superAdmin)
            ->get(route('admin.audit-logs.index'))
            ->assertOk()
            ->assertSee('Audit Log');
    }

    public function test_auth_events_are_recorded_with_sanitized_failed_username(): void
    {
        $user = User::factory()->create([
            'name' => 'Pengelola Uji',
            'username' => 'pengelola',
            'password' => 'SandiKuat123!',
        ]);

        $dirtyUsername = "salah\n\r\tpengguna";

        $this->post(route('admin.login.store'), [
            'username' => $dirtyUsername,
            'password' => 'bukan-sandi',
        ])->assertSessionHasErrors('username');

        $failedLog = AuditLog::query()->where('action', AuditLog::ACTION_LOGIN_FAILED)->firstOrFail();
        $this->assertNull($failedLog->user_id);
        $this->assertNull($failedLog->actor_name);
        $this->assertSame('salah pengguna', $failedLog->actor_username);

        AuditLog::record(
            AuditLog::MODULE_AUTH,
            AuditLog::ACTION_LOGIN_FAILED,
            'Percobaan masuk gagal.',
            attemptedUsername: str_repeat('a', 80),
        );
        $truncatedLog = AuditLog::query()->latest('id')->firstOrFail();
        $this->assertSame(64, mb_strlen($truncatedLog->actor_username));

        $this->post(route('admin.login.store'), [
            'username' => 'pengelola',
            'password' => 'SandiKuat123!',
        ])->assertRedirect(route('admin.posts.index'));

        $loginLog = AuditLog::query()->where('action', AuditLog::ACTION_LOGIN)->firstOrFail();
        $this->assertSame($user->id, $loginLog->user_id);
        $this->assertSame('pengelola', $loginLog->actor_username);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('login'));

        $logoutLog = AuditLog::query()->where('action', AuditLog::ACTION_LOGOUT)->firstOrFail();
        $this->assertSame($user->id, $logoutLog->user_id);
    }

    public function test_crud_and_private_download_events_are_recorded(): void
    {
        Storage::fake('local');

        $superAdmin = User::factory()->superAdmin()->create([
            'username' => 'superuji',
        ]);
        $this->actingAs($superAdmin);

        $this->post(route('admin.posts.store'), [
            'title' => 'Berita Audit Baru',
            'body' => '<p>Isi berita uji audit.</p>',
            'featured_image' => UploadedFile::fake()->image('cover.jpg', 800, 600),
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->firstOrFail();
        $this->createdFiles[] = (string) $post->featured_image;

        $this->put(route('admin.posts.update', $post->id), [
            'title' => 'Berita Audit Diubah',
            'body' => '<p>Isi baru.</p>',
        ])->assertRedirect(route('admin.posts.index'));

        $this->delete(route('admin.posts.destroy', $post->id))
            ->assertRedirect(route('admin.posts.index'));

        $this->post(route('admin.profiles.store'), [
            'title' => 'Profil Uji',
            'body' => '<p>Isi profil.</p>',
            'is_published' => '1',
        ])->assertRedirect(route('admin.profiles.index'));

        $page = Page::query()->firstOrFail();
        $this->delete(route('admin.profiles.destroy', $page->id))
            ->assertRedirect(route('admin.profiles.index'));

        $this->post(route('admin.ppid.store'), [
            'title' => 'Dokumen PPID Uji',
            'category' => 'berkala',
            'year' => 2026,
            'is_published' => '1',
        ])->assertRedirect(route('admin.ppid.index'));

        $document = PpidDocument::query()->firstOrFail();
        $this->delete(route('admin.ppid.destroy', $document->id))
            ->assertRedirect(route('admin.ppid.index'));

        $this->put(route('admin.settings.update'), [
            'contact_phone' => '0482-21234',
        ])->assertRedirect(route('admin.settings.edit'));

        Storage::disk('local')->put('ppid-responses/uji.pdf', '%PDF-1.4 test');
        $infoRequest = InformationRequest::query()->create([
            'ticket_number' => 'PPID-2026-000001',
            'applicant_name' => 'Warga Uji',
            'applicant_email' => 'warga@example.com',
            'applicant_phone' => '081234567890',
            'applicant_address' => 'Sinjai Utara',
            'information_detail' => 'Rincian uji.',
            'usage_purpose' => 'Tujuan uji.',
            'delivery_method' => 'online',
            'status' => InformationRequest::STATUS_SUBMITTED,
            'due_at' => now()->addDays(10),
            'response_file_path' => 'ppid-responses/uji.pdf',
            'response_file_size' => 13,
        ]);

        $this->get(route('admin.ppid.requests.file', $infoRequest->id))
            ->assertOk();

        $this->put(route('admin.ppid.requests.update', $infoRequest->id), [
            'status' => InformationRequest::STATUS_COMPLETED,
            'response_note' => 'Sudah selesai.',
        ])->assertRedirect(route('admin.ppid.requests.show', $infoRequest->id));

        $this->delete(route('admin.ppid.requests.destroy', $infoRequest->id))
            ->assertRedirect(route('admin.ppid.requests.index'));

        $this->post(route('admin.users.store'), [
            'name' => 'Staf Uji',
            'username' => 'stafuji',
            'role' => User::ROLE_ADMIN,
            'password' => 'SandiKuat123!',
            'password_confirmation' => 'SandiKuat123!',
        ])->assertRedirect(route('admin.users.index'));

        $staff = User::query()->where('username', 'stafuji')->firstOrFail();
        $this->delete(route('admin.users.destroy', $staff->id))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('audit_logs', [
            'module' => AuditLog::MODULE_POSTS,
            'action' => AuditLog::ACTION_CREATED,
            'subject_label' => 'Berita Audit Baru',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => AuditLog::MODULE_POSTS,
            'action' => AuditLog::ACTION_UPDATED,
            'subject_label' => 'Berita Audit Diubah',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => AuditLog::MODULE_POSTS,
            'action' => AuditLog::ACTION_DELETED,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => AuditLog::MODULE_PROFILES,
            'action' => AuditLog::ACTION_CREATED,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => AuditLog::MODULE_PPID_DOCUMENTS,
            'action' => AuditLog::ACTION_CREATED,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => AuditLog::MODULE_SETTINGS,
            'action' => AuditLog::ACTION_UPDATED,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => AuditLog::MODULE_PPID_REQUESTS,
            'action' => AuditLog::ACTION_DOWNLOADED,
            'subject_label' => 'PPID-2026-000001',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => AuditLog::MODULE_PPID_REQUESTS,
            'action' => AuditLog::ACTION_UPDATED,
            'subject_label' => 'PPID-2026-000001',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => AuditLog::MODULE_PPID_REQUESTS,
            'action' => AuditLog::ACTION_DELETED,
            'subject_label' => 'PPID-2026-000001',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'module' => AuditLog::MODULE_USERS,
            'action' => AuditLog::ACTION_DELETED,
            'subject_label' => 'Staf Uji (stafuji)',
        ]);
    }

    public function test_deleted_actor_snapshot_persists_and_filters_work(): void
    {
        $actor = User::factory()->create([
            'name' => 'Aktor Lama',
            'username' => 'aktorlama',
        ]);

        AuditLog::record(
            AuditLog::MODULE_POSTS,
            AuditLog::ACTION_CREATED,
            'Menambahkan berita: Turnamen Sepak Bola',
            null,
            'Turnamen Sepak Bola',
            $actor,
        );

        AuditLog::record(
            AuditLog::MODULE_SETTINGS,
            AuditLog::ACTION_UPDATED,
            'Memperbarui pengaturan kontak.',
            null,
            null,
            $actor,
        );

        $actor->delete();

        $superAdmin = User::factory()->superAdmin()->create();
        $this->actingAs($superAdmin);

        $log = AuditLog::query()->where('module', AuditLog::MODULE_POSTS)->firstOrFail();
        $this->assertNull($log->user_id);
        $this->assertSame('Aktor Lama', $log->actor_name);
        $this->assertSame('aktorlama', $log->actor_username);

        $this->get(route('admin.audit-logs.index', [
            'modul' => AuditLog::MODULE_POSTS,
            'aksi' => AuditLog::ACTION_CREATED,
            'q' => 'Turnamen',
        ]))
            ->assertOk()
            ->assertSee('Turnamen Sepak Bola')
            ->assertDontSee('Memperbarui pengaturan kontak.');
    }
}
