<?php
echo '<?xml version="1.0" encoding="UTF-8"?><?xml-stylesheet type="text/xsl" href="' . asset('css/sitemap.xsl') . '"?>' . "\n";
?>
<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd http://www.google.com/schemas/sitemap-image/1.1 http://www.google.com/schemas/sitemap-image/1.1/sitemap-image.xsd"
        xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach($guaranties as $guaranty)
        <url>
            <loc>{{ $guaranty->link }}</loc>
            <lastmod>{{ $guaranty->at }}</lastmod>
            @if($guaranty->image)
                <image:image>
                    <image:loc>{{ $guaranty->image->url['original'] }}</image:loc>
                    <image:title><![CDATA[{{ $guaranty->image->title }}]]></image:title>
                    <image:caption><![CDATA[{{ $guaranty->image->alt }}]]></image:caption>
                </image:image>
            @endif
        </url>
    @endforeach
</urlset>