<div class="bg-white shadow-sm rounded guaranty-category-brands {{ isset($css_class) ? $css_class : '' }}">
    <div class="row no-gutters">
        @foreach($items as $item)
            <div class="col-xx-2 col-el-2 col-xl-2 col-lg-3 col-md-3 col-sm-12 col-tm-12 col-12 bg-gray-{{ $loop->index % 2 }} gcb-l">
                <div class="p-3 text-secondary font-weight-bold">
                    <i class="it it-{{ $item->icon }}"></i>
                    {{ $item->name }}
                </div>
            </div>
            <div class="col-xx-9 col-el-8 col-xl-8 col-lg-7 col-md-7 col-sm-12 col-tm-12 col-12 border-bottom p-3">
                <div class="gcb-v text-secondary text-justify" id="gcb-v-{{ $item->id }}">
                    <div>
                        @foreach($item->brands as $brand)
                            @if ($brand->link)
                                <a href="{{ $brand->link }}" class="" target="_blank">
                                    {{ $brand->category_name . ' ' . $brand->name }}
                                </a>
                            @else
                                <span>{{ $brand->category_name . ' ' . $brand->name }}</span>
                            @endif
                            @if($loop->index < count($item->brands) - 1)
                                <span class="font-weight-bold"> | </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-xx-1 col-el-2 col-xl-2 col-lg-2 col-md-2 col-sm-12 col-tm-12 col-12 gcb-m text-right ">
                <show-more aria="#gcb-v-{{ $item->id }}"></show-more>
            </div>
        @endforeach
    </div>
</div>
