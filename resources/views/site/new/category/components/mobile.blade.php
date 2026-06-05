<category-filters
        :mode="'{{$mode}}'"
        :categories="{{$categories}}"
        :attributes="{{$attributes}}"
        :category="{{$category}}"
        :brands="{{$brands}}"
        :price="{min:{{$price_range['min']}},max:{{$price_range['max']}}}"
        :default-sort="'{{$default_sort}}'"
        :desktop="@if($is_desktop) true @else false @endif"
>
</category-filters>

<div class="w-100 d-flex">
    <div style="width: calc(100% - 120px)">
        <h1 class="page-title d-inline-block font-weight-bold"
            style="font-size: 14px;overflow: hidden;text-wrap: nowrap;text-overflow: ellipsis">{{ $page->title }}</h1>
    </div>
    <div style="width: 120px">
        <div class="d-flex justify-content-end align-items-center pr-2 num-fa items-count-box font-weight-bold"
             style="font-size: 12px;color: grey">
            {{$products->total()}} مورد یافت شد
        </div>
    </div>
</div>
<div class="row" style="margin: 0 -5px">
    <div class="col-12 bg-transparent">
        <div class="row products-box">
            <div id="category-products" class="col-sm-12 category-products-container">
                <div class="row  category-banner">
                    <category-banner
                            class="row"
                            :api-url="'{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}'"
                            :position="'position-12'"
                            :classes="'col-lg-6 col-md-6 col-sm-6 col-tm-6 col-xs-6 product-col'">
                    </category-banner>
                    {{-- SSR (Blade) --}}
                    @foreach($products as $product)
                        <div class="col-lg-6 col-md-6 col-sm-12 col-tm-12 col-xs-12 product-col"
                             v-if="!$store.state.products.onAjax">
                            <div class="category-product-item mobile-category-product-item w-100 text-center {{ !$product->amount ? 'not-exists' : '' }} product-item">
                                <div class="d-flex">
                                    <div class="d-flex align-items-center justify-content-center mobile-category-img-wrapper">
                                        <a href="{{ $product->link }}">
                                            <picture>
                                                <source
                                                        type="image/webp"
                                                        srcset="
            {{ $product->image?->url['tiny_webp'] ?? '' }} 1x,
            {{ $product->image?->url['tiny_webp_1_5x'] ?? '' }} 1.5x,
            {{ $product->image?->url['tiny_webp_2x'] ?? '' }} 2x
        "
                                                        sizes="98px"
                                                >
                                                <source
                                                        type="image/jpeg"
                                                        srcset="
            {{ $product->image?->url['tiny'] ?? '' }} 1x,
            {{ $product->image?->url['tiny_1_5x'] ?? '' }} 1.5x,
            {{ $product->image?->url['tiny_2x'] ?? '' }} 2x
        "
                                                        sizes="98px"
                                                >
                                                <img
                                                        src="{{ $product->image?->url['tiny'] ?? asset('images/no-image-s.jpg') }}"
                                                        alt="{{ $product->name }}"
                                                        width="98" height="90"
                                                        loading="lazy"
                                                />
                                            </picture>

                                        </a>
                                    </div>
                                    <div class="mobile-category-details-wrapper">
                                        <div class="mobile-category-title-box">
                                            <div class="w-100 p-2 product-name-box">
                                                <a href="{{ $product->link }}"
                                                   class="d-block">
                                                    <h2 class="two-line-ellipsis category-product-name font-weight-bold mobile-product-name text-left">
                                                        {{ $product->name }}
                                                    </h2>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="mobile-category-price-section">
                                            <div class="text-right pb-0 price-box num-fa text-lg product-price-box d-flex align-items-end justify-content-end pr-2 mobile-category-price-box">
                                                <div class="w-100">
                                                    @if ($product->amount)
                                                        <div class="text-sm text-secondary product-currency text-left">
                                                            قیمت از:
                                                        </div>
                                                        <div class="w-100 text-nowrap overflow-hidden text-ellipsis">
                                                            <span class="font-weight-bold">{{ number_format($product->amount) }}</span>
                                                            <span class="text-sm text-secondary product-currency">تومان</span>
                                                        </div>
                                                    @else
                                                        <span class="text-sm text-secondary">ناموجود</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{--
                                <div class="w-100">
                                    <div class="border-top m-auto mobile-category-divider"></div>
                                    <div class="text-center mobile-category-seller-box">
                                        @if ($product->sellers_count)
                                            <div class="text-secondary d-flex align-items-center justify-content-center num-fa p-1">
                                                <div class="sellers-count-container">
                                                    <div class="sellers-count-box d-flex align-items-center justify-content-center font-weight-bold mobile-category-seller-text">
                                                        <span class="mr-1">در</span>
                                                        <span>{{ number_format($product->sellers_count) }}</span>
                                                        <span>&nbsp;فروشگاه</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="mobile-category-right-remaining"></div>
                                </div>
                                --}}

                                {{--
                                <a href="{{ $product->link }}">
                                    <img src="{{ $product->image?->url['small'] ?? asset('images/no-image-s.jpg') }}"
                                         alt="{{ $product->name }}" title="{{ $product->name }}"
                                         width="164" height="150"
                                         class="product-image" loading="lazy">
                                </a>

                                <div class="mobile-product-name w-100 px-2 product-name-box">
                                    <a href="{{ $product->link }}"
                                       class="two-line-ellipsis d-block category-product-name">
                                        {{ $product->name }}
                                    </a>
                                </div>

                                <div class="col-sm-12 text-center pt-2 pb-0 price-box num-fa text-lg product-price-box">
                                    @if ($product->amount)
                                        <span class="font-weight-bold">{{ number_format($product->amount) }}</span>
                                        <span class="text-sm text-secondary product-currency">تومان</span>
                                    @else
                                        <span class="text-sm text-secondary">ناموجود</span>
                                    @endif
                                </div>

                                @if ($product->sellers_count)
                                    <div class="col-sm-12">
                                        <div class="w-100 pt-2 pb-2">
                                            <div class="w-100 product-divider"></div>
                                        </div>
                                        <div class="text-secondary d-flex align-items-center justify-content-center num-fa">
                                            <div class="sellers-count-container">
                                                <div class="sellers-count-box d-flex align-items-center justify-content-center">
                                                    <span class="mr-1">در</span>
                                                    <span>{{ number_format($product->sellers_count) }}</span>
                                                    <span>&nbsp;فروشگاه</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                --}}


                            </div>
                        </div>
                    @endforeach
                    <!-- CSR (Vue) -->
                    <div
                            v-if="$store.state.products.onAjax"
                            class="col-lg-6 col-md-6 col-sm-12 col-tm-12 col-xs-12 product-col"
                            v-for="product in $store.state.products.products"
                            :key="product.id"
                    >
                        <div
                                class="category-product-item mobile-category-product-item w-100 text-center product-item"
                                :class="{'not-exists': !product.amount}"
                        >
                            <div class="d-flex">

                                <!-- image -->
                                <div class="d-flex align-items-center justify-content-center mobile-category-img-wrapper">
                                    <a :href="product.link">
                                        <picture>
                                            <source
                                                    type="image/webp"
                                                    :srcset="`
                                ${product.image?.url.tiny_webp || ''} 1x,
                                ${product.image?.url.tiny_webp_1_5x || ''} 1.5x,
                                ${product.image?.url.tiny_webp_2x || ''} 2x
                            `"
                                                    sizes="98px"
                                            >
                                            <source
                                                    type="image/jpeg"
                                                    :srcset="`
                                ${product.image?.url.tiny || ''} 1x,
                                ${product.image?.url.tiny_1_5x || ''} 1.5x,
                                ${product.image?.url.tiny_2x || ''} 2x
                            `"
                                                    sizes="98px"
                                            >
                                            <img
                                                    :src="product.image?.url.tiny || '/images/no-image-s.jpg'"
                                                    :alt="product.name"
                                                    width="98" height="90"
                                                    loading="lazy"
                                            />
                                        </picture>
                                    </a>
                                </div>

                                <!-- title + price -->
                                <div class="mobile-category-details-wrapper">
                                    <div class="mobile-category-title-box">
                                        <div class="w-100 p-2 product-name-box">
                                            <a
                                                    :href="product.link"
                                                    class="d-block"

                                            >
                                                <h2 v-html="product.name"
                                                    class="two-line-ellipsis category-product-name font-weight-bold mobile-product-name text-left"></h2>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mobile-category-price-section">
                                        <div class="text-right pb-0 price-box num-fa text-lg product-price-box d-flex align-items-end justify-content-end pr-2 mobile-category-price-box">
                                            <div class="w-100">
                                                <template v-if="product.amount">
                                                    <div class="text-sm text-secondary product-currency text-left">قیمت
                                                        از:
                                                    </div>
                                                    <div class="w-100 text-nowrap overflow-hidden text-ellipsis">
                                                        <span class="font-weight-bold"
                                                              v-html="Number(product.amount).toLocaleString('fa-IR')"></span>
                                                        <span class="text-sm text-secondary product-currency">تومان</span>
                                                    </div>
                                                </template>
                                                <template v-else>
                                                    <span class="text-sm text-secondary">ناموجود</span>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!--
                            <div class="w-100">
                                <div class="border-top m-auto mobile-category-divider"></div>

                                <div class="text-center mobile-category-seller-box" v-if="product.sellers_count">
                                    <div class="text-secondary d-flex align-items-center justify-content-center num-fa p-1">
                                        <div class="sellers-count-container">
                                            <div class="sellers-count-box d-flex align-items-center justify-content-center font-weight-bold mobile-category-seller-text">
                                                <span class="mr-1">در</span>
                                                <span v-html="Number(product.sellers_count).toLocaleString('fa-IR')"></span>
                                                <span>&nbsp;فروشگاه</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mobile-category-right-remaining"></div>
                            </div>
                            sellers -->
                        </div>
                    </div>
                </div>
            </div>
            @if ($products->count())
                <div id="pagination-container" class="col-12 mt-3 mb-4 num-fa new-pagination p-0">
                    {{ $products->onEachSide(0)
                        ->appends(request()->query())
                        ->links('pagination::bootstrap-4', ['is_desktop' => $is_desktop]) }}
                </div>
            @endif
        </div>
    </div>
</div>