@php
    $title = "کالاهای مرتبط با" . " " . $product->category->name . " " . $product->brand->page_title;
    $tabs = [
        [
            'id' => 'related',
            'label' => $title,
            'heading' => 'h3'
        ],
        [
            'id' => 'top',
            'label' => 'پر فروش ترین',
            'heading' => ''
        ]
    ];
@endphp
<amp-selector class="tabs-with-flex justify-content-between" role="tablist">
    @foreach($tabs as $key => $tab)
        <div class="mdc-tab" id="tab{{$key + 1}}" role="tab" aria-controls="tabpanel{{$key + 1}}" option selected >
            {{$tab['label']}}
        </div>
        <div class="" id="tabpanel{{$key + 1}}" role="tabpanel" aria-labelledby="tab{{$key + 1}}">
            <amp-list
                    id="related-products"
                    class="box-body"
                    src="{{route('site.lazy-top-products',['product_id' => $product['id'],'type' => $tab['id']])}}"
                    width="auto"
                    height="300"
                    overflow
            >
                <template type="amp-mustache">
                    <div class="shadow-sm bg-white rounded">
                        <div class="row no-gutters">
                            <div class="col text-center p-2">
                                <a href="{{URL::to('/')}}/amp/p_@{{id}}.aspx"
                                   title="@{{name}}">
                                    @{{#image}}
                                    <amp-img src="@{{image.url.small}}"
                                             width="164"
                                             height="150"
                                             title="@{{ name }}"
                                             alt="@{{ name }}"
                                    ></amp-img>
                                    @{{ /image }}
                                </a>
                                <div class="title mt-2 mb-2 num-fa">
                                    <a href="{{URL::to('/')}}/amp/p_@{{id}}.aspx">@{{ name }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
                <div overflow class="see-more-button-div">
                    <span class="show-more-button text-primary">
                        نمایش بیشتر
                        <i class="it it-arrow-down"></i>
                    </span>
                </div>
            </amp-list>
        </div>
    @endforeach
</amp-selector>

