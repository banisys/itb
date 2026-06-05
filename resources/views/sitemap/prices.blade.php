<?php
echo '<?xml version="1.0" encoding="UTF-8"?><?xml-stylesheet type="text/xsl" href="' . asset('css/sitemap.xsl') . '"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($category_prices as $category_price)
    <url>
        <loc>{{ $category_price->loc }}</loc>
        <lastmod>{{ $category_price->at }}</lastmod>
    </url>
@endforeach
</urlset>