@extends('layouts.amp')

{{--
@section('content')
    <h1>
        {{ $product->name }}
        <span class="text-secondary small" style="display: block;">{{ $product->title }}</span>
    </h1>

    <div class="box" id="images">
        @if($images->count())
            <amp-state id="carousel">
                <script type="application/json">
                    {
                        "selectedSlide": 0
                    }
                </script>
            </amp-state>
            <amp-carousel id="productImagesCarousel"
                          width="600"
                          height="550"
                          layout="responsive"
                          [slide]="carousel.selectedSlide"
                          type="slides" dir="ltr" on="slideChange:AMP.setState({carousel: {selectedSlide:event.index}})" loop>
                @foreach($images as $image)
                    <amp-img src="{{ $image->url['original'] }}"
                             width="600"
                             height="550"
                             layout="responsive"
                             title="{{ $image->title }}"
                             alt="{{ $image->alt }}">
                    </amp-img>
                @endforeach
            </amp-carousel>
            <amp-selector
                layout="container"
                name="thumbnail_carousel_selector"
                id="thumbnailCarouselSelector"
                [selected]="carousel.selectedSlide"
            >
                <amp-carousel type="carousel" dir="ltr" layout="fixed-height" width="auto" height="90" class="thumbnail-carousel">
                    @foreach($images as $image)
                        <div class="thumbnail-carousel-item-box">
                            <amp-img src="{{ $image->url['tiny'] }}"
                                     option="{{ $loop->index }}" {{ $loop->index === 0 ? 'selected' : '' }}
                                     class="thumbnail-carousel-item"
                                     width="78"
                                     height="72"
                                     title="{{ $image->title }}"
                                     alt="{{ $image->alt }}"
                                     layout="fixed"
                                     role="button"
                                     tabindex="{{ $loop->index }}"
                                     on="tap:AMP.setState({carousel: {selectedSlide:{{ $loop->index }}}})"
                            >
                            </amp-img>
                        </div>
                    @endforeach
                </amp-carousel>
            </amp-selector>
        @endif

        <div class="text-center">
            @if ($prices['low_price'])
                <div class="text-green num-fa font-weight-bold font-size-120">
                    @lang('Price from :amount to up', ['amount' => number_format((int) ($prices['low_price']->amount / 10))])
                </div>
            @endif

            @if ($prices['prices_online']->count())
                <div class="text-secondary num-fa">{{ __('From :count Stores', ['count' => number_format($prices['prices_online']->count())]) }}</div>
            @else
                @if($prices['prices_offline']->count())
                    <div class="text-secondary num-fa">{{ __('From :count Stores', ['count' => number_format($prices['prices_offline']->count())]) }}</div>
                @endif
            @endif
        </div>

        {{--
        <div class="social-bar">
            <amp-social-share type="email" width="34" height="34"></amp-social-share>
            <amp-social-share type="linkedin" width="34" height="34"></amp-social-share>
        </div>
        --}}
{{--
    </div>

    @if (count($modules['position-14']))
        @component('site.banner', ['endPoint' => route('site.product.json-banners', ['product_id' => $product->id]) . '?pos=position-14', 'width' => 810, 'height' => 120])
        @endcomponent
    @endif

    <div id="prices">
        <div class="scroll-anchor">
            <a id="pricesAnchor"></a>
        </div>

        @if (!$prices['prices_online']->count() && !$prices['prices_offline']->count())
            <div class="alert alert-info">@lang('MSG-product-no-prices :product', ['product' => $product->name])</div>
            @if ($prices['prices_old']->count())
                <h3>
                    @lang('Prices of old products :name', ['name' => $product->name])
                </h3>

                <div class="box">
                    @component('site.product.amp.prices', ['prices' => $prices['prices_old'], 'type' => 'old'])
                    @endcomponent
                </div>
            @endif
        @endif

        @if ($prices['prices_online']->count() > 0)
            <h3>
                @lang('Internet Stores')
            </h3>

            <div class="box">
                @component('site.product.amp.prices', ['prices' => $prices['prices_online'], 'type' => 'online'])
                @endcomponent
            </div>
        @endif

        @if ($prices['prices_offline']->count() > 0)
            @if ($prices['prices_online']->count() > 0)
                <h3>
                    @lang('Other Stores')
                </h3>
            @else
                <h3>
                    @lang('Sellers of') {{ $product->name }}
                </h3>
            @endif

            <div class="box">
                @component('site.product.amp.prices', ['prices' => $prices['prices_offline'], 'type' => 'offline'])
                @endcomponent
            </div>
        @endif
    </div>

    @if (count($modules['position-15']))
        @component('site.banner', ['endPoint' => route('site.product.json-banners', ['product_id' => $product->id]) . '?pos=position-15', 'width' => 400, 'height' => 120])
        @endcomponent
    @endif

    <div id="description">
        <div class="scroll-anchor">
            <a id="descriptionAnchor"></a>
        </div>

        <h3>
            <i class="fa fa-list-alt"></i>
            @lang('Technical Details') {{ $product->name }}
        </h3>

        <div class="box">
            {!! str_replace(['<img ', '</img>'], ['<amp-img ', '</amp-img>'], $product->description) !!}

            <dl class="row cfields">
                @foreach ($cfields as $cfield)
                    <dt class="col-6">
                        <div class="key">{{ $cfield->label }}</div>
                    </dt>
                    <dd class="col-6">
                        <div>{{ $cfield->pivot->value }}</div>
                    </dd>
                @endforeach
            </dl>
        </div>
    </div>

    @if ($product->faqs->count())
        <h3>@lang('FAQ About :product', ['product' => $product->name])</h3>

        <div class="box">
            <ol>
                @foreach($product->faqs as $faq)
                    <li>
                        <p>{{ $faq->question }}</p>
                        <p>{!! $faq->answer !!}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    @endif

    <div class="box text-center">
        <a href="{{ route('site.category.brand.prices.amp',
            ['category_id' => $product->category_id, 'brand_id' => $product->brand_id, 'categorybrand_aliases' => $category->alias . $brand->alias]) }}"
           style="max-width:100%;" class="btn btn-lg btn-info text-white text-truncate" target="_blank">
            <i class="it it-categories float-right ml-1"></i>
            @lang('Price List') {{ $product->category->name }} {{ $product->brand->name }}
        </a>
    </div>

    @if (count($modules['position-12']))
        @component('site.banner', ['endPoint' => route('site.product.json-banners', ['product_id' => $product->id]) . '?pos=position-12', 'width' => 240, 'height' => 120])
        @endcomponent
    @endif

    @if (count($similars))
        <div id="similar-products" class="products-carousel">
            <h3>
                @lang('Similars Products')
            </h3>

            <amp-carousel type="carousel" dir="ltr" layout="fixed-height" height="230">
                @foreach($similars as $similar)
                    @if ($similar->image)
                        <div class="carousel-item-box">
                            <a href="{{ $similar->amp_link }}">
                                <amp-img src="{{ $similar->image->url['small'] }}"
                                         width="164"
                                         height="150"
                                         layout="fixed"
                                         title="{{ $similar->title }}"
                                         alt="{{ $similar->alt }}">
                                </amp-img>
                            </a>
                            <div class="product-name text-center">
                                <a href="{{ $similar->amp_link }}" class="text-dark">{{ $similar->caption }}</a>
                            </div>
                        </div>
                    @endif
                @endforeach
            </amp-carousel>
        </div>
    @endif

    <div id="comment-form">
        <div class="scroll-anchor">
            <a id="commentFormAnchor"></a>
        </div>

        <h3>@lang('Send your comment')</h3>

        <div class="box">
            @if (!$comments->count())
                <div class="alert alert-info">@lang('Still no comments sent, Be the first!')</div>
            @endif

            <form method="post"
                  action-xhr="{{ route('site.comments.store') }}"
                  target="_top">
                @csrf

                <div class="form-row">
                    <div class="form-group col-12">
                        <label for="name">@lang('Name') <span class="text-danger">*</span></label>
                        <input type="text" name="name" required class="form-control"
                               value="{{ $user ? $user->name : '' }}" {{ $user ? 'readonly="readonly"' : '' }} />
                    </div>

                    <div class="form-group col-12">
                        <label for="email">@lang('Email') <span class="text-danger">*</span></label>
                        <input type="email" name="email" required class="form-control"
                               value="{{ $user ? $user->email : '' }}" {{ $user ? 'readonly="readonly"' : '' }} />
                    </div>

                    <div class="form-group col-12">
                        <label for="website">@lang('Website')</label>
                        <input type="url" name="website" class="form-control"
                               value="{{ ($user && $user->seller && $user->seller->website) ? $user->seller->website : '' }}" {{ ($user && $user->seller && $user->seller->website) ? 'readonly="readonly"' : '' }} />
                    </div>

                    <div class="form-group col-12">
                        <label>@lang('Score') <span class="text-danger">*</span></label>

                        <fieldset class="rating">
                            <input name="score"
                                   type="radio"
                                   id="rating5"
                                   value="5">
                            <label for="rating5"
                                   title="5 stars">☆</label>

                            <input name="score"
                                   type="radio"
                                   id="rating4"
                                   value="4">
                            <label for="rating4"
                                   title="4 stars">☆</label>

                            <input name="score"
                                   type="radio"
                                   id="rating3"
                                   value="3">
                            <label for="rating3"
                                   title="3 stars">☆</label>

                            <input name="score"
                                   type="radio"
                                   id="rating2"
                                   value="2"
                                   checked="checked">
                            <label for="rating2"
                                   title="2 stars">☆</label>

                            <input name="score"
                                   type="radio"
                                   id="rating1"
                                   value="1"
                            >
                            <label for="rating1"
                                   title="1 stars">☆</label>
                        </fieldset>
                    </div>

                    <div class="form-group col-12">
                        <label for="text">@lang('Text') <span class="text-danger">*</span></label>
                        <textarea name="text" required class="form-control" rows="6"></textarea>
                    </div>

                </div>

                <hr/>
                <p class="text-center">
                    <input type="hidden" name="commentable_id" value="{{ $product->id }}"/>
                    <input type="hidden" name="commentable_type" value="product"/>
                    <input type="submit" value="@lang('Send')" class="btn btn-primary"/>
                </p>

                <div submit-error class="alert alert-danger">
                    <template type="amp-mustache">
                        @lang('Error!') @{{message}}
                    </template>
                </div>

                <div submit-success class="alert alert-success">
                    <template type="amp-mustache">
                        @lang('Success!') @{{message}}
                    </template>
                </div>

            </form>


        </div>
    </div>

    @if ($comments->count())
        <div id="comments">
            <h3>
                <i class="fa fa-commenting"></i>
                @lang('User Comments about') {{ $product->name }}
            </h3>


            @foreach($comments as $comment)
                <div class="box">
                    <div>
                    <span class="comment-author">
                        @if ($comment->user)
                            {{ $comment->user->name }} {{ $comment->user->label }}
                        @else
                            {{ $comment->name }}
                        @endif
                    </span>
                        <span class="comment-date">{{ substr($comment->created_at, 0, 16) }}</span>
                        <div class="clearfix"></div>
                    </div>

                    <div class="comment-text">
                        {!! $comment->text !!}

                        @foreach($comment->children as $child)
                            <div class="box">
                                <div>
                                <span class="comment-author">
                                    @if ($child->user)
                                        {{ $child->user->name }} {{ $child->user->label }}
                                    @else
                                        {{ $child->name }}
                                    @endif
                                </span>
                                    <span class="comment-date">{{ substr($child->created_at, 0, 16) }}</span>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="comment-text">
                                    {!! $child->text !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div id="bottom-buttons">
        <a on="tap:pricesAnchor.scrollTo(duration=200)">
            <i class="it it-categories"></i>
            <span>@lang('Price')</span>
            @if ($prices['prices_online']->count())
                <span class="badge bg-success">{{ number_format($prices['prices_online']->count()) }}</span>
            @else
                @if ($prices['prices_offline']->count())
                    <span class="badge bg-success">{{ number_format($prices['prices_offline']->count()) }}</span>
                @endif
            @endif
        </a>
        <a on="tap:descriptionAnchor.scrollTo(duration=200)">
            <i class="it it-documents"></i>
            <span>@lang('Tech Details')</span>
        </a>

        <a on="tap:commentFormAnchor.scrollTo(duration=200)">
            <i class="it it-comment"></i>
            <span>{{ $comments->count() ? __('Comments') : __('Send Comment') }}</span>
            @if ($comments->count())
                <span class="badge bg-success">{{ $comments->count() }}</span>
            @endif
        </a>
    </div>
@endsection
--}}
