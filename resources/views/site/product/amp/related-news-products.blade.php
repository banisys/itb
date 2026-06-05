<div class="shadow-sm bg-white rounded mb-3">
    <h3 class="box-title text-black p-2">
        <i class="it it-news text-danger ml-2"></i>
        <span class="text-secondary">
            {{$title}}
        </span>
    </h3>
    <amp-list
        class="box-body"
        src="{{route('site.lazy-articles',['product_id' => $product_id])}}"
        width="auto"
        height="300"
        layout="fixed-height"
    >
        <template type="amp-mustache">
            <div class="news-item p-3">
                <div class="news-thumb rounded">
                    <a href="@{{link}}">
                        <amp-img src="@{{ url }}"
                             width="88"
                             height="46"
                             layout="responsive"
                             title="@{{ title }}"
                             alt="@{{ alt }}"
                        >
                        </amp-img>
                    </a>
                </div>
                <div class="news-title">
                    <a href="@{{link}}">
                        @{{title}}
                    </a>
                </div>
{{--                <a href="@{{link}}" title="@{{title}}" class="news-more text-primary">--}}
{{--                    بیشتر بخوانید <i class="it it-arrow-left text-sm"></i>--}}
{{--                </a>--}}
                <div class="clearfix"></div>
            </div>
        </template>
    </amp-list>
    <div class="box-footer p-2 text-center">
        <div class="all-news">
            <a href="/mag/" class="text-primary font-weight-bold">
                مقالات آی تی بازار
                <i class="it it-arrow-left"></i>
            </a>
        </div>
    </div>
</div>