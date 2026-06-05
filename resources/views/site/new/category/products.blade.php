{{--@include('site.new.category.brand.products')--}}
@extends('layouts.front')

@section('content')
    {{-- breadcrumb --}}
    <div class="container">
        @component('layouts.components.breadcrumb', ['items_202110' => $breadcrumb])@endcomponent
    </div>

    {{-- description_top --}}
    <div class="container">
        <div class="dsc">
            @if ($meta && !request()->query('page'))
                {!! $meta->description_top !!}
            @endif
        </div>
    </div>

    {{-- top banners - BT710 (A) --}}
    @if ($modules['position-14']->count())
        <div class="container mb-3">
            <div id="banners-position-14" class="mt-4">
                <banner api-url="{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}"
                        position="position-14"></banner>
            </div>
        </div>
    @endif

    {{-- it-takhfif --}}
    @component('layouts.components.it-takhfif', ['items' => $it_takhfif_banners, 'css_class' => 'mt-4 mb-4'])
    @endcomponent

    {{-- products-list --}}
    <div class="container category-products-container">
        @if($is_desktop)
            @component('site.new.category.components.desktop', get_defined_vars())
            @endcomponent
        @else
            @component('site.new.category.components.mobile', get_defined_vars())
            @endcomponent
        @endif
    </div>

    {{-- brands --}}
    @component('layouts.components.brands', $brands_component_data)
    @endcomponent
    {{-- brands --}}

    {{-- faqs --}}
    @if (count($category->faqs))
        <div class="container mt-5">
            <div class="bg-white shadow-sm rounded p-4 mb-3">
                <h3 class="product-box-title text-danger">
                    <i class="it it-cart-2 mr-1"></i>پرسش های متداول
                    <span class="text-secondary">{{ $category->name }}</span>
                </h3>
                <category-faqs :faqs="{{ json_encode($category->faqs) }}"></category-faqs>
            </div>
        </div>
    @endif

    {{-- description_bottom --}}
    @if ($meta && $meta->description_bottom && !request()->query('page'))
        <div class="container mt-5">
            <div class="dsc">
                {!! $meta->description_bottom !!}
            </div>
        </div>
    @endif

    {{-- new-products --}}
    <div class="container">
        @if (isset($new_products))
            @component('layouts.components.top-new-products', [
                'css_class' => 'mt-5',
                'tabsData' => [
                    [
                        'id' => 'new',
                        'label' => (isset($brand) ? 'جدید ترین ' . $category->name . ' های ' . $brand->page_title : ' جدید ترین ' . $category->name . ' های ') . ' ' .\Carbon\Carbon::now()->format('Y'),
                        'products' => $new_products,
                    ],
                ],
            ])
            @endcomponent
        @endif
    </div>

    {{-- bottom banners - BB710 (F) --}}
    @if ($modules['position-19']->count())
        <div class="container">
            <div id="banners-position-19" class="mt-5">
                <banner api-url="{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}"
                        position="position-19"></banner>
            </div>
        </div>
    @endif

@endsection