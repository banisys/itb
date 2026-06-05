<div id="related-articles" class="{{ isset($css_class) ? $css_class : '' }}">
    <related-articles api-url="{{ $api_url }}" title="{{ isset($title) ? $title : 'مقالات مرتبط' }}"></related-articles>
</div>

{{--
<div id="related-articles" class="mb-4">
    <div class="shadow-sm bg-white rounded">
        <h3 class="box-title text-secondary p-2">
            <i class="it it-news"></i> اخبار مرتبط

            <div class="all-news">
                <a href="{{ route('site.index') }}/ag/" class="text-primary font-weight-bold">
                    مطالعه دیگر اخبار آی تی در اینجا
                    <i class="it it-arrow-left"></i>
                </a>
            </div>
        </h3>


        <div class="box-body">
            <div class="row">
                @foreach ($related_articles as $article)
                    @if ($loop->index < 3)
                        <div class="col-xx-4 col-el-4 col-xl-4 col-lg-6 col-md-6 col-sm-12 col-tm-12 col-12">
                            <div class="news-item p-3">
                                <div class="news-thumb rounded">
                                    <a href="{{ $article->link }}">
                                        <picture>
                                            <img src="{{ $article->url }}" width="72" height="72"
                                                 alt="{{ $article->alt }}" title="{{ $article->title }}"/>
                                        </picture>
                                    </a>
                                </div>
                                <div class="news-title">
                                    <a href="{{ $article->link }}">
                                        {{ $article->title }}
                                    </a>
                                </div>
                                <a href="{{ $article->link }}" title="{{ $article->title }}" class="news-more text-primary">
                                    بیشتر بخوانید <i class="it it-arrow-left text-sm"></i>
                                </a>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="box-footer p-2 text-center">
            <div class="all-news">
                <a href="{{ route('site.index') }}/mag/" class="text-primary font-weight-bold">
                    مطالعه دیگر اخبار آی تی در اینجا
                    <i class="it it-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
</div>
--}}
