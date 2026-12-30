<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int, string> */
    protected array $createdImages = [];

    protected function tearDown(): void
    {
        foreach ($this->createdImages as $path) {
            $fullPath = public_path(ltrim($path, '/'));
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }

        parent::tearDown();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.posts.index'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.profiles.index'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.users.index'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.settings.edit'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_login_by_username_and_logout(): void
    {
        $user = User::factory()->create([
            'username' => 'pengelola',
            'password' => 'SandiKuat123!',
        ]);

        $this->post(route('admin.login.store'), [
            'username' => 'pengelola',
            'password' => 'salah',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();

        $this->post(route('admin.login.store'), [
            'username' => 'pengelola',
            'password' => 'SandiKuat123!',
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_only_super_admin_can_manage_accounts(): void
    {
        $admin = User::factory()->create();
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->get(route('admin.settings.edit'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Baru',
                'username' => 'baru',
                'role' => User::ROLE_ADMIN,
                'password' => 'SandiKuat123!',
                'password_confirmation' => 'SandiKuat123!',
            ])->assertForbidden();

        $this->actingAs($superAdmin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($admin->username);

        $this->actingAs($superAdmin)
            ->post(route('admin.users.store'), [
                'name' => 'Staf Humas',
                'username' => 'humas',
                'role' => User::ROLE_ADMIN,
                'password' => 'SandiKuat123!',
                'password_confirmation' => 'SandiKuat123!',
            ])->assertRedirect(route('admin.users.index'));

        $created = User::where('username', 'humas')->firstOrFail();
        $this->assertSame(User::ROLE_ADMIN, $created->role);

        $this->actingAs($superAdmin)
            ->delete(route('admin.users.destroy', $superAdmin->id))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $superAdmin->id]);

        $this->actingAs($superAdmin)
            ->delete(route('admin.users.destroy', $created->id))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_admin_can_crud_posts_with_sanitized_html_and_image(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('admin.posts.store'), [
            'title' => 'Kejuaraan Atletik Pelajar Sinjai',
            'body' => '<p>Berita resmi.</p><script>alert(1)</script>',
            'featured_image' => UploadedFile::fake()->image('poster.png', 400, 300),
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::firstOrFail();
        $this->assertSame('kejuaraan-atletik-pelajar-sinjai', $post->slug);
        $this->assertSame('<p>Berita resmi.</p>', $post->body);
        $this->assertSame('Berita resmi.', $post->excerpt);
        $this->assertNotNull($post->featured_image);
        $this->assertStringStartsWith('/images/posts/', $post->featured_image);
        $this->createdImages[] = $post->featured_image;
        $this->assertFileExists(public_path(ltrim($post->featured_image, '/')));

        $uploadedPath = public_path(ltrim($post->featured_image, '/'));

        $this->put(route('admin.posts.update', $post->id), [
            'title' => 'Kejuaraan Atletik Pelajar 2026',
            'slug' => $post->slug,
            'body' => '<p>Diperbarui.</p>',
        ])->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertSame('Kejuaraan Atletik Pelajar 2026', $post->title);
        $this->assertSame('<p>Diperbarui.</p>', $post->body);

        $this->delete(route('admin.posts.destroy', $post->id))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertFileDoesNotExist($uploadedPath);
    }

    public function test_post_creation_requires_image_and_autogenerates_slug_and_excerpt(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('admin.posts.store'), [
            'title' => 'Kejuaraan Dayung Sinjai',
            'body' => '<p>Isi berita.</p>',
        ])->assertSessionHasErrors('featured_image');

        $this->assertDatabaseCount('posts', 0);

        $this->post(route('admin.posts.store'), [
            'title' => 'Kejuaraan Dayung Sinjai',
            'body' => '<h2>Hasil Lomba</h2><p>Atlet <strong>Sinjai</strong> juara.</p><ul><li>Satu</li><li>Dua</li></ul><script>alert(1)</script>',
            'featured_image' => UploadedFile::fake()->image('dayung-1.png', 400, 300),
        ])->assertRedirect(route('admin.posts.index'));

        $first = Post::firstOrFail();
        $this->createdImages[] = $first->featured_image;
        $this->assertSame('kejuaraan-dayung-sinjai', $first->slug);
        $this->assertStringContainsString('<h2>Hasil Lomba</h2>', $first->body);
        $this->assertStringContainsString('<ul><li>Satu</li><li>Dua</li></ul>', $first->body);
        $this->assertStringNotContainsString('<script>', $first->body);
        $this->assertNotSame('', $first->excerpt);

        $this->post(route('admin.posts.store'), [
            'title' => 'Kejuaraan Dayung Sinjai',
            'body' => '<p>Berita kedua dengan judul sama.</p>',
            'featured_image' => UploadedFile::fake()->image('dayung-2.png', 400, 300),
        ])->assertRedirect(route('admin.posts.index'));

        $second = Post::orderByDesc('id')->firstOrFail();
        $this->createdImages[] = $second->featured_image;
        $this->assertSame('kejuaraan-dayung-sinjai-2', $second->slug);

        $this->get(route('posts.show', $first->slug))
            ->assertOk()
            ->assertSee('<h2>Hasil Lomba</h2>', false)
            ->assertSee('<ul><li>Satu</li><li>Dua</li></ul>', false);
    }

    public function test_admin_can_crud_pages_with_sanitized_html(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('admin.profiles.store'), [
            'title' => 'Profil Layanan Daerah',
            'body' => '<p>Didirikan di Sinjai.</p><iframe src="https://evil.test"></iframe>',
            'is_published' => '1',
        ])->assertRedirect(route('admin.profiles.index'));

        $page = Page::where('slug', 'profil-layanan-daerah')->firstOrFail();
        $this->assertSame('profil-layanan-daerah', $page->slug);
        $this->assertSame('profil', $page->group);
        $this->assertTrue($page->is_published);
        $this->assertSame('<p>Didirikan di Sinjai.</p>', $page->body);

        $this->get(route('pages.profile'))
            ->assertOk()
            ->assertSee('Profil Layanan Daerah');

        $this->put(route('admin.profiles.update', $page->id), [
            'title' => 'Sejarah Dispora',
            'slug' => 'profil-layanan-daerah',
            'body' => '<p>Konten baru.</p>',
        ])->assertRedirect(route('admin.profiles.index'));

        $page->refresh();
        $this->assertSame('profil', $page->group);
        $this->assertFalse($page->is_published);
        $this->assertSame('<p>Konten baru.</p>', $page->body);

        $this->get(route('pages.profile'))
            ->assertOk()
            ->assertDontSee('Sejarah Dispora');

        $this->delete(route('admin.profiles.destroy', $page->id))
            ->assertRedirect(route('admin.profiles.index'));

        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }
}
