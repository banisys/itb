<amp-state
        id="similars"
        src="{{route('site.lazy-same-products',['product_id' => $product['id']])}}"
>
</amp-state>
<amp-bind-macro
        id="formatNumber"
        arguments="value,fixed,point,thous"
        expression="
            (value<0?'-':'')+
            (abs(value)||0).toFixed(fixed||0).split('.').map(
                (v,i)=>i?v:v.split('').map(
                    (v,i,a)=>(
                    i&&(a.length-i)%3==0?thous||',':'')+v
                ).join('')
            ).join(point||'.')
        ">
</amp-bind-macro>
@if($hasSimilar)
    <div id="similar-products" class="products-carousel shadow-sm bg-white rounded psp mb-3 mt-3">
        <h5 class="psp-ti">@lang('Similars Products')</h5>
        <amp-list
                id="same-products"
                src="amp-state:similars"
                width="auto"
                height="200"
                overflow
        >
            <template type="amp-mustache">
                <div class="psp-pr">
                    <a href="{{URL::to('/')}}/amp/p_@{{id}}.aspx">
                        @{{#image}}
                        <amp-img src="@{{image.url.small}}"
                                 width="164"
                                 height="150"
                                 title="@{{ name }}"
                                 alt="@{{ name }}"
                        ></amp-img>
                        @{{/image}}
                    </a>
                    <div class="psp-de">
                        <div class="psp-na"><a href="{{URL::to('/')}}/amp/p_@{{id}}.aspx" target="_blank">@{{ name }}</a></div>
                        <div class="psp-pc">
                            <span class="psp-prc num-fa ml-1" [text]="formatNumber(@{{ price }})"></span>
                            <span class="text-sm text-secondary">@lang('Tooman')</span>
                        </div>
                        <div class="psp-co num-fa">
                            <i class="it it-store"></i>
                            <span>@{{ sellers_count }} @lang('Store')</span>
                        </div>
                    </div>
                </div>
            </template>
        </amp-list>
    </div>
@endif
