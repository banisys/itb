@extends('layouts.front')
@section('head')
    <script type="application/ld+json">{!! $faqs_json_data !!}</script>
@endsection
@section('content')
    <div class="faq-main-div">
        {{--         breadcrumb--}}
        @component('layouts.components.breadcrumb', ['modules' => $modules])@endcomponent
        {{--         breadcrumb--}}
        <div class="container bg-white p-0">
            <div class="contact-content1 mb-4">
                <div class="row faq-header m-0">
                    <span class="contact-bullet"></span>
                    <h5 class="contact-bullet-title">پرسش های متداول</h5>
                </div>
                <div class="contact-image-div pr-4 pl-4">
                    <img src="{{asset('images/faq-header.jpg')}}">
                </div>
            </div>

            <div class="container pb-3">
                @if($faqs->count() > 0)
                    <div class="accordion product-faqs dsc" id="site-faqs">
                        @foreach($faqs as $key => $faq)
                            <div class="shadow-sm mb-3 product-faq rounded">
                                <div id="faq-h-{{$key}}">
                                    <h4 class="mb-0">
                                        <button class="btn btn-lg btn-block text-left {{$key === 0 ? '' : 'collapsed'}}" type="button" data-toggle="collapse"
                                                data-target="#collapse-{{$key}}" aria-expanded="{{$key === 0}}" aria-controls="collapse-{{$key}}">
                                            <span class="num-fa">{{ $key + 1 }}. </span>
                                            <span>{{ $faq->question }}</span>
                                            <i class="it float-right it-circle"></i>
                                        </button>
                                    </h4>
                                </div>
                                <div id="collapse-{{$key}}" class="collapse {{$key === 0 ? 'show' : ''}}" aria-labelledby="faq-h-{{$key}}"
                                     data-parent="#site-faqs">
                                    <div class="pt-0 pb-3 pl-4 pr-3">
                                        <span>{{ $faq->answer }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
{{--            <div class="contact-content3 p-3">--}}
{{--            <span class="contact-bullet-title-sm pr-3" >--}}
{{--                پرسش خود را از طریق فرم زیر بپرسید.--}}
{{--            </span>--}}
{{--                <contact-us-form mobile="{{isset($user) ? $user->mobile : ''}}" email="{{isset($user) ? $user->email : ''}}" ></contact-us-form>--}}
{{--            </div>--}}
        </div>
{{--        <div class="container p-0 bg-white">--}}
{{--            <div class="faq-footer"></div>--}}
{{--        </div>--}}
    </div>
@endsection
