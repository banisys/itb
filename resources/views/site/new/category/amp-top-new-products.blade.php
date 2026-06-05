@php
    $tabs = [
        [
            'id' => 'top',
            'label' => 'پر فروش ترین های' . ' ' . $category->name . (isset($brand) && $brand !== '' ? ' ' . $brand->page_title : '')
        ],
        [
            'id' => 'new',
            'label' => 'جدید ترین'
        ]
    ];
@endphp
<div class="container" id="related-top-products">
    <amp-selector class="tabs-with-flex" role="tablist">
        @foreach($tabs as $key => $tab)
            <div class="mdc-tab" id="tab{{$key + 1}}" role="tab" aria-controls="tabpanel{{$key + 1}}" option
                    {{$key == 0 ? 'selected' : ''}} >{{$tab['label']}}</div>
            <div id="tabpanel{{$key + 1}}" role="tabpanel" aria-labelledby="tab{{$key + 1}}">
                <amp-list
                        id="tab-products"
                        class="box-body row m-0"
                        src="{{ route('site.category.prices.top-new-products.amp',['category_id' => $category['id'],'type' => $tab['id']]) }}"
                        width="auto"
                        height="300"
                        overflow
                >
                    <template type="amp-mustache" class="row m-0">
                        <div class="col bg-white text-center p-2">
                            <a href="@{{amp_link}}"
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
                            <div class="title mt-2 pb-2">
                                <a href="@{{ amp_link }}">@{{ name }}</a>
                            </div>
                        </div>
                    </template>
                    <div overflow class="see-more-button-div">
                        <button class="show-more-button text-primary">
                            نمایش بیشتر
                            <i class="it it-arrow-down"></i>
                        </button>
                    </div>
                </amp-list>
            </div>
        @endforeach
    </amp-selector>
</div>