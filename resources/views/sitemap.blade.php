{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach($staticUrls as $url)
        <url>
            <loc>{{ $url }}</loc>
        </url>
    @endforeach
    @foreach($posts as $post)
        <url>
            <loc>{{ route('posts.show', $post) }}</loc>
            @if($post->updated_at_source ?? $post->published_at)
                <lastmod>{{ ($post->updated_at_source ?? $post->published_at)->toAtomString() }}</lastmod>
            @endif
        </url>
    @endforeach
</urlset>
