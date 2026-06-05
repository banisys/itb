<div id="news">
    <div class="shadow-sm bg-white rounded">
        <div class="box-title text-secondary">
            <i class="it it-news"></i>
            تازه ترین مقالات آی تی و فناوری
        </div>
        <div class="box-body">
            <div class="row">
                @foreach($data['posts'] as $item)
                    <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-6 col-sm-12 col-tm-12 col-12">
                        <div class="news-item">
                            <a href="{{ $item->link }}" title="{{ $item->title }}">
                                <div class="news-thumb rounded">
                                    <picture>
                                        <img src="{{ $item->image }}" width="88" height="46"
                                             alt="{{ $item->alt }}" title="{{ $item->title }}"/>
                                    </picture>
                                </div>
                                <div class="news-title">
                                    {{ $item->title }}
                                </div>
                                <div class="clearfix"></div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="text-center box-footer">
            <a href="{{ route('site.index') }}/mag/" class="text-primary font-weight-bold">
                مقالات آی تی
                <i class="it it-arrow-left"></i>
            </a>
        </div>
    </div>
</div>
