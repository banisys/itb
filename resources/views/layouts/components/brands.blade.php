<div class="container {{ isset($class) ? $class : '' }}">

    @if($category->children()->where('status', 'p')->count())
        <span class="mb-2 h6 d-block">زیر دسته های {{ $category->name }}</span>
        @php
            foreach($category->children()->where('status', 'p')->get() as $subcategory) {
                $subcategories[] = [
                    'name' => $subcategory->name,
                    'url' => route('site.category.products', ['category_id' => $subcategory->id]),
                ];
            }
        @endphp
        <site-subcategory-shortcut v-if="['md', 'sm', 'tm', 'im'].includes($root.device())"
                                   :subcategories="{{ json_encode($subcategories) }}"
                                   category="{{ $category->name }}">
        </site-subcategory-shortcut>

        <div class="bg-white p-3 rounded shadow-sm mb-3" v-else>
            <div class="category-brands-list mt-2" id="subcategory-list" style="height: 29px;">
                <div class="row no-gutters">
                    @foreach($subcategories as $subcategory)
                        <div class="col-xx-1 col-el-1 col-xl-1 col-lg-1 col-md-2 col-sm-3 col-tm-4 col-4 mb-1">
                            <a href="{{ $subcategory['url'] }}"
                               class="btn btn-sm btn-outline-secondary text-truncate"
                               title="{{$subcategory['name']}}"
                            >
                                {{ $subcategory['name'] }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="text-center mt-2">
                <show-more aria="#subcategory-list"></show-more>
            </div>
        </div>

    @endif

    @if ($brands->count())
        <div class="bg-white p-3 rounded shadow-sm">
            @if(isset($description))
                <div class="mb-3 num-fa">
                    {!! $description !!}
                </div>
            @endif
            <div class="category-brands-list mt-2" id="test" style="height: 29px;">
                <div class="row no-gutters">
                    @foreach ($brands as $bra)
                        @if ($bra->id && $bra->sellers_count)
                            <div class="col-xx-1 col-el-1 col-xl-1 col-lg-1 col-md-2 col-sm-3 col-tm-4 col-4 mb-1">
                                @if (isset($type) && $type === 'products')
                                    <a href="{{ route('site.category.brand.products', ['category_id' => $category->id, 'brand_id' => $bra->id]) }}"
                                       class="btn btn-sm btn-{{ $brand ? ($brand->id != $bra->id ? 'outline-secondary' : 'primary') : 'outline-secondary' }}
                                               text-truncate"
                                       title="{{$category->name." ".$bra->page_title}}"
                                    >{{ $bra->page_title }}</a>
                                @else
                                    {{-- <a href="{{ route('site.category.brand.prices', ['category_id' => $category->id, 'brand_id' => $bra->id,
                                        'categorybrand_aliases' => $category->alias . $bra->alias]) }}"
                                       class="btn btn-sm btn-{{ $brand ? ($brand->id != $bra->id ? 'outline-secondary' : 'primary') : 'outline-secondary' }}
                                               text-truncate"
                                       title="{{$category->name." ".$bra->page_title}}"
                                    >{{ $bra->page_title }}</a> --}}
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="text-center mt-2">
                <show-more aria="#test"></show-more>
            </div>
        </div>
    @endif

</div>

