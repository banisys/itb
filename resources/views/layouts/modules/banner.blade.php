@extends('layouts.modules.index')

@section('module_content_' . $module->id)

    {{--
    @if ($module->bannerService && $module->bannerService->data && $module->bannerService->data['image'])
        @if ($module->bannerService->data['image']->link)
            <a href="{{ route('site.redirect.banner', ['id' => $module->id]) }}"
               @click="gtag('event', 'Click', {'event_category': 'Banner', 'event_label': '{{ $module->bannerService->data['analytics'] }}'});"
               target="{{ $module->bannerService->data['image']->link_target }}"
                rel="{{ $module->bannerService->data['image']->rel }}">
                @endif
                <img src="{{ asset('images/images-bg.png') }}"
                     class="lazyload" data-src="{{ $module->bannerService->data['image']->url['original'] }}" alt="{{ $module->bannerService->data['image']->alt }}"
                     title="{{ $module->bannerService->data['image']->title }}" data-toggle="tooltip" />
                <noscript><img src="{{ $module->bannerService->data['image']->url['original'] }}" alt="{{ $module->bannerService->data['image']->alt }}"
                               title="{{ $module->bannerService->data['image']->title }}" data-toggle="tooltip" /></noscript>
                @if ($module->bannerService->data['image']->link)
            </a>
        @endif
    @endif
    --}}

    @if ($module->data && $module->image)
        @if ($module->image->link)
            <a
{{--                href="{{ route('site.redirect.banner', ['id' => $module->id]) }}"--}}
                href="{{$module->image->link}}"
               @click="gtag('event', 'Click', {'event_category': 'Banner', 'event_label': '{{ $module->data['analytics'] }}'});"
               target="{{ $module->image->link_target }}"
               rel="{{ $module->image->rel }}">
                @endif
                <img src="{{ asset('images/images-bg.png') }}"
                     class="lazyload" data-src="{{ $module->image->url['o'] }}" alt="{{ $module->image->alt }}"
                     title="{{ $module->image->title }}" data-toggle="tooltip"/>
                <noscript><img src="{{ $module->image->url['o'] }}" alt="{{ $module->image->alt }}"
                               title="{{ $module->image->title }}" data-toggle="tooltip"/></noscript>
                @if ($module->image->link)
            </a>
        @endif
    @endif
@endsection



{{--
@if (isset($module->params))
    @section('module_content_' . $module->id)
        @if($module->data)
            {!! $module->data['content'] !!}
        @endif
    @endsection
@else
    @section('banner_content_' . $module->id)
        @if($module->data)
            {!! $module->data['content'] !!}
        @endif
    @endsection
@endif
--}}

