<div class="mb-3">
    <h1 class="page-title d-inline-block">{{ $page->title }}</h1>
    <div class="span-date-box d-inline-block num-fa">
        <i class="it it-time text-secondary"></i>
        <span class="text-secondary ml-1"> {{ $page->jalaliDate }} </span>
    </div>
</div>
<div class="row" style="margin: 0 -5px">
    <div class="col-xx-2 col-el-3 col-xl-3 col-lg-3 col-md-3 col-12 p-0">
        <div class="w-100 filters">
            <category-filters
                    :mode="'{{$mode}}'"
                    :categories="{{$categories}}"
                    :attributes="{{$attributes}}"
                    :category="{{$category}}"
                    :brands="{{$brands}}"
                    :price="{min:{{$price_range['min']}},max:{{$price_range['max']}}}"
                    :default-sort="'{{$default_sort}}'"
            >
            </category-filters>
        </div>
    </div>
    <div class="col-xx-10 col-el-9 col-xl-9 col-lg-9 col-md-9 col-12 bg-transparent">
        <div class="row products-box">
            <div class="col-sm-12 sorting-container">
                <div class="w-100 bg-white">
                    <div class="w-100 d-flex">
                        <div class="d-flex sorting-box">
                            <div class="d-flex align-items-center sorting-icon-container">
                                <div class="d-flex align-items-center justify-content-center sorting-icon-box">
                                    <span class="it it-sort-icon pb-1"></span>
                                    <span class="pl-2">ترتیب</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center sorting-items-container">
                                <a href="{{ $current_url }}?sort=cheapest"
                                   class="pl-4 pr-3 {{ $sort === 'cheapest' ? 'text-danger' : 'text-secondary' }}"
                                   style="text-decoration: none"
                                   rel="noopener nofollow">ارزان‌ترین</a>

                                <a href="{{ $current_url }}?sort=costliest"
                                   class="pl-3 pr-3 {{ $sort === 'costliest' ? 'text-danger' : 'text-secondary' }}"
                                   style="text-decoration: none"
                                   rel="noopener nofollow">گران‌ترین</a>

                                <a href="{{ $current_url }}?sort=latest"
                                   class="pl-3 pr-3 {{ $sort === 'latest' ? 'text-danger' : 'text-secondary' }}"
                                   style="text-decoration: none"
                                   rel="noopener nofollow">آخرین بروزرسانی</a>
                                <!--
                                <a href="{{ $current_url }}?sort=sellers-count"
                                   class="pl-3 pr-3 {{ $sort === 'sellers-count' ? 'text-danger' : 'text-secondary' }}"
                                   style="text-decoration: none"
                                   rel="noopener nofollow">تعداد فروشگاه‌ها</a>
                                -->
                                @if($mode === 'elastic')
                                    <a href="{{ $current_url }}?sort=most-relevant"
                                       class="pl-3 pr-3 {{ $sort === 'most-relevant' ? 'text-danger' : 'text-secondary' }}"
                                       style="text-decoration: none"
                                       rel="noopener nofollow">مرتبط ترین</a>
                                @endif
                                <!--
                                        <a href="{{ $current_url }}?sort=discount"
                                           class="pl-3 pr-3 {{ $sort === 'discount' ? 'text-danger' : 'text-secondary' }}"
                                           style="text-decoration: none"
                                           rel="noopener nofollow">تخفیف‌دار</a>
                                        -->
                            </div>
                        </div>
                        <div class="d-flex justify-content-end align-items-center pr-2 num-fa items-count-box">
                            {{$products->total()}} مورد یافت شد
                        </div>
                    </div>
                </div>
            </div>
            <div id="category-products" class="col-sm-12 category-products-container">
                <category-banner
                        class="row"
                        :api-url="'{{ route($route->getName(), array_merge($route->parameters(), ['ctrl' => 'ajax.banners'])) }}'"
                        :position="'position-12'"
                        :classes="'col-xx-2 col-el-2-4 col-xl-3 col-lg-3 col-md-4 col-sm-4 col-tm-6 col-xs-12 product-col'">
                </category-banner>
                <div class="row">
                    {{-- SSR (Blade) --}}
                    @foreach($products as $key => $product)
                        <div class="col-xx-2 col-el-2-4 col-xl-3 col-lg-3 col-md-4 col-sm-4 col-tm-6 col-xs-12 product-col"
                             v-if="!$store.state.products.onAjax">
                            <div class="category-product-item w-100 text-center {{ !$product->amount ? 'not-exists' : '' }} product-item">
                                <a href="{{ $product->link }}">
                                    <img src="{{ $product->image?->url['small'] ?? asset('images/no-image-s.jpg') }}"
                                         alt="{{ $product->name }}" title="{{ $product->name }}"
                                         width="164" height="150"
                                         class="product-image" loading="lazy">
                                </a>
                                <div class="w-100 px-2 product-name-box">
                                    <a href="{{ $product->link }}"
                                       class="d-block">
                                        <h2 class="mobile-product-name  two-line-ellipsis  category-product-name">
                                            {{ $product->name }}
                                        </h2>
                                    </a>
                                </div>
                                <div class="col-sm-12 text-center pt-2 pb-0 price-box num-fa text-lg product-price-box">
                                    @if ($product->amount)
                                        <div class="text-sm text-secondary product-currency">قیمت از:</div>
                                        <div class="w-100 text-nowrap overflow-hidden text-ellipsis">
                                            <span class="font-weight-bold">{{ number_format($product->amount) }}</span>
                                            <span class="text-sm text-secondary product-currency">تومان</span>
                                        </div>
                                    @else
                                        <span class="text-sm text-secondary">ناموجود</span>
                                    @endif
                                </div>
                                {{--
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
                    {{-- CSR (Vue) --}}
                    <template v-if="$store.state.products.onAjax">
                        <div class="col-xx-2 col-el-2-4 col-xl-3 col-lg-3 col-md-4 col-sm-4 col-tm-6 col-xs-12 product-col"
                             v-for="product in $store.state.products.products"
                             :key="product.id">
                            <div class="category-product-item w-100 text-center product-item"
                                 :class="{ 'not-exists': !product.amount }">
                                <a :href="product.link">
                                    <img :src="product.image?.url?.small || '/images/no-image-s.jpg'"
                                         :alt="product.name" :title="product.name"
                                         width="164" height="150"
                                         class="product-image" loading="lazy">
                                </a>

                                <div class="mobile-product-name w-100 px-2 product-name-box">
                                    <a :href="product.link" class="d-block">
                                        <h2 class="mobile-product-name  two-line-ellipsis  category-product-name" v-html="product.name"></h2>
                                    </a>
                                </div>

                                <div class="col-sm-12 text-center pt-2 pb-0 price-box num-fa text-lg product-price-box">
                                    <template v-if="product.amount">
                                        <div class="text-sm text-secondary product-currency">قیمت از:</div>
                                        <div class="w-100 text-nowrap overflow-hidden text-ellipsis">
                                            <span class="font-weight-bold">@{{ new Intl.NumberFormat('fa-IR').format(product.amount) }}</span>
                                            <span class="text-sm text-secondary product-currency">تومان</span>
                                        </div>
                                    </template>
                                    <span v-else class="text-sm text-secondary">ناموجود</span>
                                </div>
                                {{--
                                <div class="col-sm-12" v-if="product.sellers_count">
                                    <div class="w-100 pt-2 pb-2">
                                        <div class="w-100 product-divider"></div>
                                    </div>
                                    <div class="text-secondary d-flex align-items-center justify-content-center num-fa">
                                        <div class="sellers-count-container">
                                            <div class="sellers-count-box d-flex align-items-center justify-content-center">
                                                <span class="mr-1">در</span>
                                                <span>@{{ new Intl.NumberFormat('fa-IR').format(product.sellers_count) }}</span>
                                                <span>&nbsp;فروشگاه</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                --}}
                            </div>
                        </div>
                    </template>
                </div>
            </div>
            @if ($products->count())
                <div id="pagination-container" class="col-12 mt-3 mb-4 num-fa new-pagination">
                    {{ $products->onEachSide(1)->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>

</div>