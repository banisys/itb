{{--
@php
    $tabsData = [];
    if (isset($products)) {
         $tabsData[] =  [
            'id' => 'products',
            'label' => 'محصولات',
            'products' => $products,
        ];
    }
    if (isset($top_products)) {
         $tabsData[] =  [
            'id' => 'top',
            'label' => 'پر فروش ترین',
            'products' => $top_products,
        ];
    }
    if (isset($new_products)) {
         $tabsData[] =  [
            'id' => 'new',
            'label' => 'جدید ترین',
            'products' => $new_products,
        ];
    }
@endphp
--}}
<div id="top-new-products" class="tab-products {{ isset($css_class) ? $css_class : '' }}">
    <tab-products :tabs="{{ json_encode($tabsData) }}"></tab-products>
</div>
