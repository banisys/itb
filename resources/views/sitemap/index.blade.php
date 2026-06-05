<?php
echo '<?xml version="1.0" encoding="UTF-8"?><?xml-stylesheet type="text/xsl" href="' . asset('css/sitemap.xsl') . '"?>' . "\n";
?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($sitemaps as $sitemap)
    <sitemap>
        <loc>{{ $sitemap->loc }}</loc>
        <lastmod>{{ $sitemap->at }}</lastmod>
    </sitemap>
@endforeach
</sitemapindex>