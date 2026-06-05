@if (isset($modules) && isset($position) && isset($modules[$position]) && $modules[$position]->count())
    <div id="banners-{{ $position }}" class="{{ isset($css_class) ? $css_class : '' }}">
        <div class="row">
            @foreach ($modules[$position] as $module)
                @if ($module->bannerService)
                    <div class="col mt-2">
                        <a
{{--                            href="{{ route('site.redirect.banner', ['id' => $module->id]) }}"--}}
                            href="{{$module->bannerService->data['image']->link_title}}"
                           @click="gtag('event', 'Click', {'event_category': 'Banner', 'event_label': '{{ $module->bannerService->data['analytics'] }}'});"
                           target="{{ $module->bannerService->data['image']->link_target }}"
                           rel="{{ $module->bannerService->data['image']->rel }}">
                            @if ($module->image)
                                @if (isset($old) && $old)
                                    @if ($module->image->type === 'video')
                                        <video loop autoplay muted playsinline poster="{{ str_replace('-xx.mp4', '-poster-xx.jpg', $module->image->url['xx']) }}" class="rounded shadow-sm">
                                            <source src="{{ $module->image->url['xx'] }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    @elseif ($module->image->type === 'picture')
                                        <picture>
                                            <img src="{{ $module->image->url['xx'] }}" class="rounded shadow-sm"
                                                 alt="{{ $module->image->alt }}"
                                                 title="{{ $module->image->title }}" />
                                        </picture>
                                    @else
                                        <picture>
                                            <img src="{{ $module->image->url['o'] }}" class="rounded shadow-sm"
                                                 alt="{{ $module->image->alt }}"
                                                 title="{{ $module->image->title }}" />
                                        </picture>
                                    @endif
                                @else
                                    @if ($module->image->type === 'video')
                                        <video loop autoplay muted playsinline poster="{{ str_replace('-xx.mp4', '-poster-xx.jpg', $module->image->url['xx']) }}" class="rounded shadow-sm">
                                            <source src="{{ $module->image->url['xx'] }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    @elseif ($module->image->type === 'picture')
                                        <picture>
                                            <source media="(min-width: 1500px)"
                                                    srcset="{{ $module->image->url['xx'] }}">
                                            <source media="(min-width: 1300px) and (max-width: 1499px)"
                                                    srcset="{{ $module->image->url['el'] }}">
                                            <source media="(min-width: 1200px) and (max-width: 1299px)"
                                                    srcset="{{ $module->image->url['xl'] }}">
                                            <source media="(min-width: 992px) and (max-width: 1199px)"
                                                    srcset="{{ $module->image->url['lg'] }}">
                                            <source media="(min-width: 768px) and (max-width: 991px)"
                                                    srcset="{{ $module->image->url['md'] }}">
                                            <source media="(min-width: 576px) and (max-width: 767px)"
                                                    srcset="{{ $module->image->url['sm'] }}">
                                            <source media="(min-width: 360px) and (max-width: 575px)"
                                                    srcset="{{ $module->image->url['tm'] }}">
                                            <source media="(max-width: 359px)"
                                                    srcset="{{ $module->image->url['im'] }}">

                                            <img src="{{ $module->image->url['xx'] }}" class="rounded shadow-sm"
                                                 alt="{{ $module->image->alt }}"
                                                 title="{{ $module->image->title }}" />
                                        </picture>
                                    @else
                                        <picture>
                                            <img src="{{ $module->image->url['o'] }}" class="rounded shadow-sm"
                                                 alt="{{ $module->image->alt }}"
                                                 title="{{ $module->image->title }}" />
                                        </picture>
                                    @endif
                                @endif
                            @endif
                        </a>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
@endif


{{--
@if ($modules['position-10']->count())
    <div class="container">
        <div id="top-banners" class="mb-4">
            <div class="row">
                @foreach ($modules['position-10'] as $module)
                    @if ($module->bannerService)
                        <div class="col rounded">
                            <a href="{{ route('site.redirect.banner', ['id' => $module->id]) }}"
                               @click="gtag('event', 'Click', {'event_category': 'Banner', 'event_label': '{{ $module->bannerService->data['analytics'] }}'});"
                               target="{{ $module->bannerService->data['image']->link_target }}"
                               rel="{{ $module->bannerService->data['image']->rel }}">
                                @if ($module->image)
                                    <picture>
                                        <source media="(min-width: 1500px)" srcset="{{ $module->image->url['xx'] }}">
                                        <source media="(min-width: 1300px) and (max-width: 1499px)" srcset="{{ $module->image->url['el'] }}">
                                        <source media="(min-width: 1200px) and (max-width: 1299px)" srcset="{{ $module->image->url['xl'] }}">
                                        <source media="(min-width: 992px) and (max-width: 1199px)" srcset="{{ $module->image->url['lg'] }}">
                                        <source media="(min-width: 768px) and (max-width: 991px)" srcset="{{ $module->image->url['md'] }}">
                                        <source media="(min-width: 576px) and (max-width: 767px)" srcset="{{ $module->image->url['sm'] }}">
                                        <source media="(min-width: 360px) and (max-width: 575px)" srcset="{{ $module->image->url['tm'] }}">
                                        <source media="(max-width: 359px)" srcset="{{ $module->image->url['im'] }}">
                                        <img src="{{ $module->image->url['o'] }}"
                                             alt="{{ $module->image->alt }}"
                                             title="{{ $module->image->title }}"/>
                                    </picture>
                                @endif
                            </a>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endif
--}}
