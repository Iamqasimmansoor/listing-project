<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach ($url as $v)
    <url>
        <loc>{{ $v }}</loc>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach
</urlset>