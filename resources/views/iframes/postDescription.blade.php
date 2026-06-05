<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    {{ Illuminate\Support\Facades\Vite::useBuildDirectory('.')
        ->withEntryPoints([
            'css/app.css',
            'css/main-fonts.css'
            ])
        ->useManifestFilename('dist/manifest.json')
    }}
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=5">
    <title></title>
</head>
<body dir="rtl">
<h1>{{ $post->post_title }}</h1>
<img src="{{ $post->featureImages[0]->guid }}" class="wp-feature-image"/>
<div id="description" class="product-description">
    {!! $post->post_content !!}
</div>
</body>
</html>



