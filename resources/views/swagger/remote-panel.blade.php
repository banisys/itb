<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="base" content="{{ URL::to('/') }}/"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Itbazar Remote Panel API</title>
    @include('swagger/css')
</head>
<body>
<div id="swagger-api"></div>
{{\Illuminate\Support\Facades\Vite::useBuildDirectory('.')->withEntryPoints([
        'js/swagger-remote-panel.js',
    ])->useManifestFilename('dist/manifest.json')
}}
</body>
</html>
