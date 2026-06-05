{{--
@php
    $tabsData = [
        [
            'id' => 'new',
            'label' => 'محصولات مرتبط',
            'products' => $related_products,
        ],
                [
            'id' => 'top',
            'label' => 'پر فروش ترین',
            'products' => $top_products,
        ],
    ];
@endphp
--}}
<div id="related-top-products" class="tab-products {{ isset($css_class) ? $css_class : '' }}">
    <tab-products :tabs="{{ json_encode($tabsData) }}"></tab-products>
</div>
