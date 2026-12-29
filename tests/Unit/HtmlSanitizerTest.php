<?php

namespace Tests\Unit;

use App\Support\HtmlSanitizer;
use Tests\TestCase;

class HtmlSanitizerTest extends TestCase
{
    public function test_strips_dangerous_tags_events_comments_and_shortcodes(): void
    {
        $dirty = '<!-- wp:paragraph --><p class="lead" onclick="alert(1)">Halo [gallery id="1"]<script>evil()</script><strong>Dunia</strong></p><iframe src="https://evil.example"></iframe>';

        $clean = HtmlSanitizer::clean($dirty);

        $this->assertSame('<p>Halo <strong>Dunia</strong></p>', $clean);
    }

    public function test_sanitizes_links_and_adds_noopener_to_external_urls(): void
    {
        $dirty = '<p><a href="https://drive.google.com/file/d/123" style="color:red">LKJ</a> <a href="javascript:alert(1)">Bad</a></p>';

        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringContainsString('href="https://drive.google.com/file/d/123"', $clean);
        $this->assertStringContainsString('rel="noopener noreferrer"', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('style=', $clean);
    }

    public function test_generates_plain_excerpt(): void
    {
        $html = '<p>Dinas Pemuda &amp; Olahraga <strong>Kabupaten Sinjai</strong> menggelar turnamen.</p>';

        $this->assertSame('Dinas Pemuda & Olahraga Kabupaten Sinjai menggelar turnamen.', HtmlSanitizer::excerpt($html, 120));
    }
}
