@if($count)
    <div class="row m-0 mb-3 justify-content-between">
        <div class="col-xx-7 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 p-2">
            <h3 class="product-box-title text-danger">
                <i class="it it-user-feedback mr-1"></i>امتیاز و دیدگاه کاربران
                <span class="text-secondary num-fa">{{ $product->name }}</span>
            </h3>
        </div>
        @if($product->users_score_average > 0)
            <div id="product-comments-main" class="col-xx-5 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12">
                <div class="num-fa product-score-ps p-2">
                    <div class="ps-gr" dir="ltr">
                        @php
                            $totalCount = $product['score_1_count'];
                            for ($ch = 1;$ch <= 5;$ch++){
                                if ($totalCount < $product['score_'.$ch.'_count']){
                                    $totalCount = $product['score_'.$ch.'_count'];
                                }
                            }
                        @endphp
                        @for($s = 5;$s >= 1;$s--)
                            <div class="ps-bc">
                                <div class="ps-bl">{{ $s }}</div>
                                <div class="ps-ba">
                                    <div class="ps-col ps-col-{{$s}}"
                                         style="width: {{$totalCount== 0 ? 0 : $product['score_'.$s.'_count']*100/$totalCount}}%;"></div>
                                </div>
                            </div>
                        @endfor
                    </div>

                    <div class="ps-nu">
                        <div class="ps-sc">{{ $product->users_score_average }}</div>
                        <div class="ps-st" dir="ltr">
                            <div title="امتیاز  {{$product->users_score_average}} ستاره از 5 ستاره از تعداد{{$product->users_score_count}} رای">
                                @for($a = 1;$a <= 5;$a++)
                                    @if($a <= $product->users_score_average)
                                        <i class="it it-rate star"></i>
                                    @else
                                        <i class="it it-rate-o star-h star">
                                            @if($a == (floor($product->users_score_average) + 1))
                                                <i class="it it-rate star star-c" style="width: {{($product->users_score_average - floor($product->users_score_average)) * 100}}%"></i>
                                            @endif
                                        </i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <div class="ps-co">
                            {{ $product->users_score_count }}
                            <i class="it it-user"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <amp-list
        class="product-comments-pc"
        src="{{route('site.lazy-comments',['product_id' => $product->id])}}"
        width="auto"
        height="250"
        layout="fixed-height"
        load-more="manual"
        load-more-bookmark="next"
    >
        <template type="amp-mustache">
            <div class="pc-co mb-3 p-2 rounded" id="@{{id}}">
                <div class="pc-av">
                    @{{#avatar}}
                        @{{#link}}
                            <a href="@{{link}}" target="_blank">
                                @{{#avatar}}
                                    <div style="background-image: url({{asset('images/itbazar-logo/itbazar.com-logo-black-121x57.webp')}})"></div>
                                @{{/avatar}}
                                @{{^avatar}}
                                    <div style="background-image: url('{{asset('uploadfiles/sellers/')}}/@{{ avatar }}')"></div>
                                @{{/avatar}}
                            </a>
                        @{{/link}}
                        @{{^link}}

                            @{{#avatar}}
                                <div style="background-image: url({{asset('images/itbazar-logo/itbazar.com-logo-black-121x57.webp')}})"></div>
                            @{{/avatar}}
                            @{{^avatar}}
                                <div style="background-image: url('{{asset('uploadfiles/sellers/')}}/@{{ avatar }}')"></div>
                            @{{/avatar}}
                        @{{ /link }}
                    @{{/avatar}}
                    @{{^avatar}}
                        <i class="it it-avatar"></i>
                    @{{/avatar}}
                </div>
                <div class="pc-ma">
                    <div class="pc-he">
                        <div class="pc-na font-weight-bold">
                            @{{#link}}
                                <a href="@{{link}}" target="_blank">@{{name}}</a>
                            @{{ /link }}
                            @{{^link}}
                                @{{name}}
                            @{{ /link }}
                        </div>
                        <div class="pc-st">
                            @for($cc = 5;$cc >= 1;$cc--)
                                <i class="it it-rate star" [class]="@{{ score }} >= {{$cc}} ? 'it it-rate star' : 'it it-rate-o star-h star'"></i>
                            @endfor
                        </div>
                        <div class="pc-da num-fa text-sm">@{{ date }}</div>
                        <div class="pc-li">
                            <form method="post"
                                  action-xhr="{{route('site.comments.like',['id' => 1])}}"
                                  target="_top">
                                @csrf
                                <div>
                                    <input type="hidden" name="comment_id" value="@{{ id }}" />
                                    <button class="btn btn-sm">
                                        <span class="num-fa" [text]="(like@{{id}} && @{{like}} == false) ? @{{likes}} + 1 : ((like@{{ id }} && @{{ like }} == true) ? @{{likes}} - 1 : @{{likes}})">@{{likes}}</span>
                                        <i tabindex="@{{ id }}" role="button" id="like-icon-@{{ id }}" [class]="@{{ like }} ? 'it it-thumb-up text-danger' : 'it it-thumb-up-o'"
                                           on="tap:like-icon-@{{ id }}.toggleClass(class='text-danger'),
                                               like-icon-@{{ id }}.toggleClass(class='it-thumb-up'),
                                               like-icon-@{{ id }}.toggleClass(class='it-thumb-up-o'),
                                               AMP.setState({like@{{ id }} : !like@{{ id }} })
                                                "></i>
                                    </button>

    {{--                                <div submit-error class="alert alert-danger">--}}
    {{--                                    <template type="amp-mustache">--}}
    {{--                                        @lang('Error!') @{{message}}--}}
    {{--                                    </template>--}}
    {{--                                </div>--}}
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="pc-re ml-4">
                        <button class="btn" title="پاسخ به این دیدگاه" type="button">
                            <span>پاسخ به دیدگاه</span>
                            <i id="comment-btn"
                               tabindex="@{{ id }}"
                               role="button"
                               class="it it-reply comment-btn"
                               on="tap:AMP.setState({
                                replayCommentPlaceholder: 'به دیدگاه @{{ name }} اینجا پاسخ دهید.',
                                replayCommentTitle: 'پاسخ به دیدگاه  @{{ name }}',
                                replayCommentId: @{{ id }},
                               }),comment-modal"
                            ></i>
                        </button>
                    </div>
                    <div class="pc-te num-fa">@{{ text }}</div>
                    @{{ #children }}
                    <div class="product-comments-ch">
                        <div class="pc-ch-co mt-3 p-2 rounded" id="@{{id}}">
                            <div class="pc-av">
                                @{{#avatar}}
                                    @{{#link}}
                                        <a href="@{{link}}" target="_blank">
                                            @{{#avatar}}
                                            <div style="background-image: url({{asset('images/itbazar-logo/itbazar.com-logo-black-121x57.webp')}})"></div>
                                            @{{/avatar}}
                                            @{{^avatar}}
                                            <div style="background-image: url('{{asset('uploadfiles/sellers/')}}/@{{ avatar }}')"></div>
                                            @{{/avatar}}
                                        </a>
                                    @{{/link}}
                                    @{{^link}}
                                        @{{#avatar}}
                                        <div style="background-image: url({{asset('images/itbazar-logo/itbazar.com-logo-black-121x57.webp')}})"></div>
                                        @{{/avatar}}
                                        @{{^avatar}}
                                        <div style="background-image: url('{{asset('uploadfiles/sellers/')}}/@{{ avatar }}')"></div>
                                        @{{/avatar}}
                                    @{{ /link }}
                                @{{/avatar}}
                                @{{^avatar}}
                                    <i class="it it-avatar"></i>
                                @{{/avatar}}
                            </div>
                            <div class="pc-ma">
                                <div class="pc-he">
                                    <div class="pc-na font-weight-bold">
                                        @{{#link}}
                                            <a href="@{{link}}" target="_blank">@{{name}}</a>
                                        @{{ /link }}
                                        @{{^link}}
                                            @{{name}}
                                        @{{ /link }}
                                    </div>
                                    <div class="pc-da num-fa text-sm">@{{ date }}</div>
                                    <div class="pc-li">
                                        <form method="post"
                                              action-xhr="{{route('site.comments.like',['id' => 1])}}"
                                              target="_top">
                                            @csrf
                                            <div>
                                                <input type="hidden" name="comment_id" value="@{{ id }}" />
                                                <button class="btn btn-sm">
                                                    <span class="num-fa" [text]="(like@{{id}} && @{{like}} == false) ? @{{likes}} + 1 : ((like@{{ id }} && @{{ like }} == true) ? @{{likes}} - 1 : @{{likes}})">@{{likes}}</span>
                                                    <i tabindex="@{{ id }}" role="button" id="like-icon-@{{ id }}" [class]="@{{ like }} ? 'it it-thumb-up text-danger' : 'it it-thumb-up-o'"
                                                       on="tap:like-icon-@{{ id }}.toggleClass(class='text-danger'),
                                                   like-icon-@{{ id }}.toggleClass(class='it-thumb-up'),
                                                   like-icon-@{{ id }}.toggleClass(class='it-thumb-up-o'),
                                                   AMP.setState({like@{{ id }} : !like@{{ id }} })
                                                    "></i>
                                                </button>
    {{--                                            <div submit-error class="alert alert-danger">--}}
    {{--                                                <template type="amp-mustache">--}}
    {{--                                                    @lang('Error!') @{{message}}--}}
    {{--                                                </template>--}}
    {{--                                            </div>--}}
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <div class="pc-re ml-4">
                                    <button class="btn" title="پاسخ به این دیدگاه" type="button">
                                        <span>پاسخ به دیدگاه</span>
                                        <i id="comment-btn"
                                           role="button"
                                           class="it it-reply comment-btn"
                                           tabindex="@{{ id }}"
                                           on="tap:AMP.setState({
                                                replayCommentPlaceholder: 'به دیدگاه @{{ name }} اینجا پاسخ دهید.',
                                                replayCommentTitle: 'پاسخ به دیدگاه  @{{ name }}',
                                                replayCommentId: @{{ id }},
                                           }),comment-modal"
                                        ></i>
                                    </button>
                                </div>
                                <div class="pc-te">@{{ text }}</div>
                                @{{#children}}
                                <div class="product-comments-ch">
                                    <div class="pc-ch-co mt-3 p-2 rounded" id="@{{id}}">
                                        <div class="pc-av">
                                            @{{#avatar}}
                                                @{{#link}}
                                                <a href="@{{link}}" target="_blank">
                                                    @{{#avatar}}
                                                        <div style="background-image: url({{asset('images/itbazar-logo/itbazar.com-logo-black-121x57.webp')}})"></div>
                                                    @{{/avatar}}
                                                    @{{^avatar}}
                                                        <div style="background-image: url('{{asset('uploadfiles/sellers/')}}/@{{ avatar }}')"></div>
                                                    @{{/avatar}}
                                                </a>
                                                @{{/link}}
                                                @{{^link}}
                                                    @{{#avatar}}
                                                        <div style="background-image: url({{asset('images/itbazar-logo/itbazar.com-logo-black-121x57.webp')}})"></div>
                                                    @{{/avatar}}
                                                    @{{^avatar}}
                                                        <div style="background-image: url('{{asset('uploadfiles/sellers/')}}/@{{ avatar }}')"></div>
                                                    @{{/avatar}}
                                                @{{ /link }}
                                            @{{/avatar}}
                                            @{{^avatar}}
                                                <i class="it it-avatar"></i>
                                            @{{/avatar}}
                                        </div>
                                        <div class="pc-ma">
                                            <div class="pc-he">
                                                <div class="pc-na font-weight-bold">
                                                    @{{#link}}
                                                    <a href="@{{link}}" target="_blank">@{{name}}</a>
                                                    @{{ /link }}
                                                    @{{^link}}
                                                    @{{name}}
                                                    @{{ /link }}
                                                </div>
                                                <div class="pc-da num-fa text-sm">@{{ date }}</div>
                                                <div class="pc-li">
                                                    <form method="post"
                                                          action-xhr="{{route('site.comments.like',['id' => 1])}}"
                                                          target="_top">
                                                        @csrf
                                                        <div>
                                                            <input type="hidden" name="comment_id" value="@{{ id }}" />
                                                            <button class="btn btn-sm">
                                                                <span class="num-fa" [text]="(like@{{id}} && @{{like}} == false) ? @{{likes}} + 1 : ((like@{{ id }} && @{{ like }} == true) ? @{{likes}} - 1 : @{{likes}})">@{{likes}}</span>
                                                                <i
                                                                role="button"
                                                                tabindex="@{{ id }}"
                                                                id="like-icon-@{{ id }}" [class]="@{{ like }} ? 'it it-thumb-up text-danger' : 'it it-thumb-up-o'"
                                                                on="tap:like-icon-@{{ id }}.toggleClass(class='text-danger'),
                                                                   like-icon-@{{ id }}.toggleClass(class='it-thumb-up'),
                                                                   like-icon-@{{ id }}.toggleClass(class='it-thumb-up-o'),
                                                                   AMP.setState({like@{{ id }} : !like@{{ id }} })
                                                                "></i>
                                                            </button>
    {{--                                                        <div submit-error class="alert alert-danger">--}}
    {{--                                                            <template type="amp-mustache">--}}
    {{--                                                                @lang('Error!') @{{message}}--}}
    {{--                                                            </template>--}}
    {{--                                                        </div>--}}
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <div class="pc-te">@{{ text }}</div>
                                        </div>
                                    </div>
                                </div>
                                @{{ /children }}
                            </div>
                        </div>
                    </div>
                    @{{ /children }}
                </div>
            </div>
        </template>
        <amp-list-load-more load-more-button class="text-center see-more-button-div">
            <span class="show-more-button text-primary">
                نمایش بیشتر
                <i class="it it-arrow-down"></i>
            </span>
        </amp-list-load-more>
    </amp-list>
@endif
<div id="showNewCommentForm">
    @component('site.product.amp.comment-form',[
        'title' => 'دیدگاه خود را برای ما ارسال فرمایید',
        'product_id' => $product->id,
        'user' => $user,
        'parent_id' => null,
        'placeholder' => 'نظرتان را در مورد این کالا به دیگران بگویید. آیا خرید این کالا را پیشنهاد می دهید و چرا؟'
    ])@endcomponent
</div>
<amp-lightbox id="comment-modal" layout="nodisplay">
    <div class="lightbox" role="button" tabindex="0">
        <div class="container o-flow-auto">
            @component("site.product.amp.comment-form",[
               'title' => null,
               'product_id' => $product['id'],
               'user' => $user
           ])@endcomponent
        </div>
    </div>
</amp-lightbox>
