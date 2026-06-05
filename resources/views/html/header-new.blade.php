@php
    use App\Helpers\Helper;
    use Illuminate\Support\Facades\Auth;use Illuminate\Support\Facades\Route;
$routeName = Route::current() ? Route::current()->getName() : ''
@endphp

@if(isset($is_wordpress))
    <meta name="base" content="{{ URL::to('/') }}/"/>
    {{\Illuminate\Support\Facades\Vite::useBuildDirectory('.')
        ->withEntryPoints([
            'js/w-app.js',
            'sass/front.scss',
            'sass/site.scss',
            'css/main-fonts.css',
            'css/main.css'
        ])->useManifestFilename('dist/manifest.json')->usePreloadTagAttributes([])
    }}
@endif
<header class="it-base-header mb-3 shadow-sm" style="background: #ffffff;
@if(!Helper::device('isDesktop')) @if($routeName === 'site.category.products') ;height: 109px @else;height: 47px @endif @endif "

>
    <site-header

            :active-sellers-count="{{ $active_sellers_count ?? 0}}"
            :is-wordpress="@if(!isset($is_wordpress)) true @else false @endif"
            :ext-is-desktop="@if(Helper::device('isDesktop')) true @else false @endif"
            :user="@if(Auth::check()) {{Auth::user()}} @else '' @endif"
            :group="@if(Auth::check()) '{{Auth::user()->group}}'  @else '' @endif"
            :route-name="'{{$routeName}}'"
    >
    </site-header>
</header>

<input type="hidden" id="csrf-token" value="{{ csrf_token() }}"/>
<input type="hidden" id="base" value="{{ URL::to('/') }}/"/>


