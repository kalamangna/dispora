<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContentPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('services.simompo.api_key', '');
        Http::fake();
    }

    public function test_news_index_search_and_detail_pages_work(): void
    {
        $first = Post::create([
            'source_wp_id' => 101,
            'slug' => 'penutupan-turnamen-futsal',
            'title' => 'Penutupan Turnamen Futsal Sinjai',
            'excerpt' => 'Turnamen futsal pelajar resmi ditutup di GOR.',
            'body' => '<p>Kegiatan berlangsung lancar dan aman.</p>',
            'featured_image' => '/images/posts/contoh-foto.jpg',
            'published_at' => '2026-10-12 09:00:00',
        ]);

        Post::create([
            'source_wp_id' => 102,
            'slug' => 'rapat-koordinasi-okp',
            'title' => 'Rapat Koordinasi OKP',
            'excerpt' => 'Pembahasan agenda kepemudaan tahunan.',
            'body' => '<p>Dihadiri seluruh pengurus OKP lokal.</p>',
            'featured_image' => null,
            'published_at' => '2026-10-08 09:00:00',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Penutupan Turnamen Futsal Sinjai')
            ->assertSee('12 Oktober 2026');

        $this->get(route('posts.index'))
            ->assertOk()
            ->assertSee('Penutupan Turnamen Futsal Sinjai')
            ->assertSee('Rapat Koordinasi OKP');

        $this->get(route('posts.index', ['q' => 'Futsal']))
            ->assertOk()
            ->assertSee('Penutupan Turnamen Futsal Sinjai')
            ->assertDontSee('Rapat Koordinasi OKP');

        $this->get(route('posts.show', $first))
            ->assertOk()
            ->assertSee('Kegiatan berlangsung lancar dan aman.')
            ->assertSee('Rapat Koordinasi OKP')
            ->assertSee('<meta property="og:image" content="'.url('/images/posts/contoh-foto.jpg').'">', false);
    }

    public function test_profile_and_documents_pages_render(): void
    {
        Page::create([
            'source_wp_id' => 80,
            'slug' => 'visi-misi',
            'group' => 'profil',
            'title' => 'VISI & MISI',
            'body' => '<p>Visi Dispora Sinjai.</p>',
            'updated_at_source' => '2026-10-12 09:00:00',
        ]);

        Page::create([
            'source_wp_id' => 1721,
            'slug' => 'dokumen-publik-2024',
            'group' => 'dokumen',
            'title' => 'DOKUMEN PUBLIK DISPORA',
            'body' => '<p><a href="https://drive.google.com/file/d/abc" target="_blank" rel="noopener noreferrer">LKJ 2024</a></p>',
            'updated_at_source' => '2025-05-14 15:00:00',
        ]);

        $this->get(route('pages.profile'))
            ->assertOk()
            ->assertSee('VISI &amp; MISI', false)
            ->assertSee('Visi Dispora Sinjai.');

        $this->get(route('pages.documents'))
            ->assertRedirect(route('ppid.index'));

        $this->get(route('ppid.index'))
            ->assertOk()
            ->assertSee('PPID Pelaksana')
            ->assertSee('DOKUMEN PUBLIK DISPORA')
            ->assertSee('LKJ 2024');
    }
}
