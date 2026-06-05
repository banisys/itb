<?php
echo '<?xml version="1.0" encoding="UTF-8"?><?xml-stylesheet type="text/xsl" href="' . asset('css/sitemap.xsl') . '"?>' . "\n";
?>
<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd http://www.google.com/schemas/sitemap-image/1.1 http://www.google.com/schemas/sitemap-image/1.1/sitemap-image.xsd"
        xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach($sellers as $seller)
        <url>
            <loc>{{ $seller->link }}</loc>
            <lastmod>{{ $seller->at }}</lastmod>
            @if(isset($seller->logo('g')->first()->url['original']))
                <image:image>
                    <image:loc>{{ $seller->logo('g')->first()->url['original'] }}</image:loc>
                    <image:title><![CDATA[{{ $seller->store_name }}]]></image:title>
                    <image:caption><![CDATA[{{ $seller->store_name }}]]></image:caption>
                </image:image>
            @endif
        </url>
    @endforeach
</urlset>