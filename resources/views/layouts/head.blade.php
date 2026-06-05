

{{-- Google Analytics
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-33587367-3"></script>
<script>
window.dataLayer = window.dataLayer || [];

function gtag() {
dataLayer.push(arguments);
}

gtag('js', new Date());
@if (\Illuminate\Support\Facades\Auth::check())
gtag('config', 'UA-33587367-3', {
'user_id': '{{ \Illuminate\Support\Facades\Auth::user()->id }}'
});
gtag('config', 'G-CLT0KHZ6Z8', {
'user_id': '{{ \Illuminate\Support\Facades\Auth::user()->id }}'
});
@else
gtag('config', 'UA-33587367-3');
gtag('config', 'G-CLT0KHZ6Z8');
{{-- gtag('config', 'AW-997675415'); --}}
{{-- @endif
</script>
{{-- Event snippet for Website lead conversion page
<script>
gtag('event', 'conversion', {'send_to': 'AW-997675415/LOJ6CLbr09QCEJej3dsD'});
</script>
--}}
{{-- Google Analytics  --}}

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
{{-- <base href="{{ URL::to('/') }}/"> --}}
<meta name="base" content="{{ URL::to('/') }}/">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ isset($page) ? $page->page_title : '' }}</title>
@yield('head')
@if (isset($page))
    @if (!is_null($page->meta_keywords) && $page->meta_keywords != '')
        <meta name="keywords" content="{{ $page->meta_keywords }}"/>
    @endif
    @if (!is_null($page->meta_description) && $page->meta_description != '')
        <meta name="description" content="{{ $page->meta_description }}"/>
    @endif
@endif
<meta name="referrer" content="always"/>
<meta name="theme-color" content="#a70303"/>

@if (isset($page) &&
        ($page->route_name === 'site.product.prices' ||
            $page->route_name === 'site.search' ||
            $page->route_name === 'site.product.images' ||
            $page->route_name === 'site.terms-of-service'))
    <meta name="robots" content="noindex, follow"/>
@endif

@if (isset($page) && $page->route_name === 'site.product')
    <meta name="robots" content="index, follow"/>
@endif

<link rel="preload"
      as="font"
      type="font/woff2"
      crossorigin="anonymous"
      href="{{ \Illuminate\Support\Facades\Vite::useBuildDirectory('.')->useManifestFilename('dist/manifest.json')->asset('fonts/woff2/IRANSansXV.woff2') }}">

@if (isset($route_name) && $route_name === 'site.sellers')
    {{ \Illuminate\Support\Facades\Vite::useBuildDirectory('.')
  ->withEntryPoints(['js/sellers.js', 'sass/front.scss', 'sass/site.scss', 'css/main-fonts.css', 'css/main.css'])
  ->useManifestFilename('dist/manifest.json') }}
@elseif (isset($route_name) && $route_name === 'seller.index')
    {{ \Illuminate\Support\Facades\Vite::useBuildDirectory('.')
  ->withEntryPoints(['js/seller.js', 'sass/front.scss', 'css/main.css', 'sass/site.scss', 'css/main-fonts.css'])
  ->useManifestFilename('dist/manifest.json') }}
@else
    {{ \Illuminate\Support\Facades\Vite::useBuildDirectory('.')
  ->withEntryPoints(['js/app.js', 'sass/front.scss', 'sass/site.scss', 'css/main-fonts.css', 'css/main.css'])
  ->useManifestFilename('dist/manifest.json')
  ->usePreloadTagAttributes([]) }}
@endif










{{-- preload images --}}
@if (isset($images) && isset($images[0]))
    <link rel="preload"
          imagesrcset="{{ $images[0]->url['medium_webp_1_5x'] }} 1.5x, {{ $images[0]->url['medium_webp_2x'] }} 2x"
          href="{{ $images[0]->url['medium_webp'] }}" as="image">
    {{-- <link rel="preload" href="{{ $images[0]->url['medium'] }}" as="image"> --}}
@endif
{{--
<link rel="preload" href="{{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37-2x.webp') }}" as="image">
{{-- preload images --}}


@if (isset($canonical))
    <link rel="canonical" href="{{ $canonical }}"/>
@endif

{{--
@if (isset($amp))
<link rel="amphtml" href="{{ $amp }}">
@endif
--}}

@if (isset($head_links))
    @foreach ($head_links as $head_link)
        <link rel="{{ $head_link['rel'] }}" href="{{ $head_link['href'] }}"/>
    @endforeach
@endif

<link rel="shortcut icon" href="{{ asset('images/itbazar-favicons/favicon-16x16-v1.png') }}"/>
<link rel="apple-touch-icon" sizes="57x57" href="{{ asset('images/itbazar-favicons/apple-icon-57x57-v1.png') }}">
<link rel="apple-touch-icon" sizes="60x60" href="{{ asset('images/itbazar-favicons/apple-icon-60x60-v1.png') }}">
<link rel="apple-touch-icon" sizes="72x72" href="{{ asset('images/itbazar-favicons/apple-icon-72x72-v1.png') }}">
<link rel="apple-touch-icon" sizes="76x76" href="{{ asset('images/itbazar-favicons/apple-icon-76x76-v1.png') }}">
<link rel="apple-touch-icon" sizes="114x114" href="{{ asset('images/itbazar-favicons/apple-icon-114x114-v1.png') }}">
<link rel="apple-touch-icon" sizes="120x120" href="{{ asset('images/itbazar-favicons/apple-icon-120x120-v1.png') }}">
<link rel="apple-touch-icon" sizes="144x144" href="{{ asset('images/itbazar-favicons/apple-icon-144x144-v1.png') }}">
<link rel="apple-touch-icon" sizes="152x152" href="{{ asset('images/itbazar-favicons/apple-icon-152x152-v1.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/itbazar-favicons/apple-icon-180x180-v1.png') }}">
<link rel="icon" type="image/png" sizes="192x192"
      href="{{ asset('images/itbazar-favicons/android-icon-192x192-v1.png') }}">
<link rel="icon" type="image/png" sizes="32x32"
      href="{{ asset('images/itbazar-favicons/favicon-32x32-v1.png') }}">
<link rel="icon" type="image/png" sizes="96x96"
      href="{{ asset('images/itbazar-favicons/favicon-96x96-v1.png') }}">
<link rel="icon" type="image/png" sizes="16x16"
      href="{{ asset('images/itbazar-favicons/favicon-16x16-v1.png') }}">
<meta name="msapplication-TileImage" content="{{ asset('images/itbazar-favicons/ms-icon-144x144-v1.png') }}">

{{-- <link href="{{ asset('css/app.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet"> --}}
{{-- <link href="{{ asset('css/rtl.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet"> --}}
{{-- <link href="{{ asset('css/fonts.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet"> --}}
{{-- <link href="{{ asset('css/front.css') . '?' . \App\Models\Setting::get('version') }}" rel="stylesheet"> --}}
{{-- <link href="{{\Illuminate\Support\Facades\Vite::asset('resources/css/font.css')}}"> --}}


@isset($prefetches)
    @foreach ($prefetches as $prefetch)
        <link rel="prefetch" href="{{ $prefetch }}"/>
    @endforeach
@endisset


{{--
<link rel='preconnect' href='//www.clarity.ms'/>
--}}
{{-- <link rel='preconnect' href='//stats.g.doubleclick.net'/> --}}

<link rel='preconnect' href='//www.google.com'/>
<link rel='preconnect' href='//googletagmanager.com'/>
<link rel='preconnect' href='//www.google-analytics.com'/>
<link rel='dns-prefetch' href='//www.google.com'/>
<link rel='dns-prefetch' href='//googletagmanager.com'/>
<link rel='dns-prefetch' href='//www.google-analytics.com'/>

{{--
<link rel='preconnect' href='//www.gstatic.com'/>
<link rel='preconnect' href='//fonts.gstatic.com'/>
--}}
{{--
<link rel='dns-prefetch' href='//cdn.sendpulse.com'/>
--}}
{{-- Start Alexa Certify Javascript --
<link rel='preconnect' href='//certify.alexametrics.com'/>
<link rel='preconnect' href='//certify-js.alexametrics.com'/>
{{-- End Alexa Certify Javascript --}}
{{--
<script charset="UTF-8" src="//cdn.sendpulse.com/js/push/c0e1cb09b6f1fdccaeb7b3088d3e2620_1.js"
async></script>
--}}
{{--
<link rel="preload" href="{{ asset('/fonts/woff2/itbazar.woff2?0.2.8') }}" as="font" type="font/woff2" crossorigin>
--}}
{{-- <link rel="preload" href="{{ asset('fonts/woff2/IRANSansWeb.woff2') }}" as="font" type="font/woff2" crossorigin> --}}
{{-- @dd() --}}
{{-- <link rel="preload" href="{{ asset('fonts/woff2/IRANSansWeb_Medium.woff2') }}" as="font" type="font/woff2" crossorigin> --}}
{{-- <link rel="preload" href="{{ asset('fonts/woff2/IRANSansWeb(FaNum).woff2') }}" as="font" type="font/woff2" crossorigin> --}}
{{-- <link rel="preload" href="{{ asset('fonts/fontawesome-webfont.woff2?v=4.7.0') }}" as="font" type="font/woff2" crossorigin> --}}

{{-- preload fonts --
<link rel="preload" href="{{ asset('/fonts/woff2/IRANSansWeb.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('/fonts/woff2/IRANSansWeb_Bold.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('/fonts/woff/itbazar.woff?0.0.9') }}" as="font" type="font/woff" crossorigin>
{{-- preload fonts --}}
