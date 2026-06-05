<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>چاپ فاکور</title>
    {{\Illuminate\Support\Facades\Vite::useBuildDirectory('.')->withEntryPoints([
            'css/main-fonts.css',
            'sass/site.scss',
            'sass/back.scss',
            'css/back.css',
            'sass/admin.scss'
        ])->useManifestFilename('dist/manifest.json')
    }}
</head>
<style>
    .main-financial {
        height: 100vh;
        text-align: center;
    }
    .factor-img {
        margin: auto;
        display: flex;
    }
</style>
<body>
<div class="bg-dark main-financial">
    <div class="factor-img">
        <img  src={{asset($invoice->factor_url ?? '')}} alt="{{$invoice->code ?? ''}}" title="{{$invoice->code ?? ''}}">
    </div>

    <a href="/financial/print/{{$invoice->code}}" class="btn btn-primary text-blue">چاپ</a>
</div>

</body>
</html>
