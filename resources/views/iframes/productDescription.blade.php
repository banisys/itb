<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    {{\Illuminate\Support\Facades\Vite::useBuildDirectory('.')->withEntryPoints([
            'sass/front.scss',
            'sass/site.scss',
            'css/main-fonts.css',
            'css/main.css'
        ])->useManifestFilename('dist/manifest.json')
    }}
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title></title>
    <style>
        #description {
            padding: 15px;
        }

        body {
            background-color: white !important;
        }
    </style>
</head>
<body dir="rtl">
<div id="description" class="product-description">
    {!! $result !!}
</div>
</body>
</html>



