@if (!isset($hasPos1))
    @php
        // Init $hasPosX
        for ($i = 1; $i <= 31; $i++) {
            $varname =  'hasPos' . $i;
            ${$varname} = false;
        }

        if (isset($modules)) {
            $i = 0;
            foreach ($modules as $poslabel => $posvalue) {
                $i++;
                $varname =  'hasPos' . $i;
                ${$varname} = $posvalue->count() > 0;
            }
        }

        $includePos = function ($module) {
            return 'layouts.modules.' . ($module->widget ? $module->widget->widgettype->name : 'banner');
        }
    @endphp
@endif


<div class="container-fluid">


    @if ($hasPos1 || $hasPos2 || $hasPos3)
        <div class="row">

            
			{{--
			<div class="d-xl-block d-lg-block col-12 d-none" style="padding:0;text-align: center;background: #00a367;">
				<a href="https://www.itbazar.com/mag/%d8%ad%d9%85%d8%a7%db%8c%d8%aa-%d8%a2%db%8c-%d8%aa%db%8c-%d8%a8%d8%a7%d8%b2%d8%a7%d8%b1-%d8%a7%d8%b2-%da%a9%d8%b3%d8%a8%d9%87-%d8%a8%d8%a7%d8%b2%d8%a7%d8%b1-%d8%a2%db%8c-%d8%aa%db%8c/" style="display: block" onclick="gtag('event', 'Desktop click on header banner', { 'event_category': 'Offer', 'event_label': 'COVID-19'});"><img src="https://www.itbazar.com/uploadfiles/stay-at-home-green.jpg"></a>
			</div>
            <div class="d-xl-none d-lg-none col-m-12 col-sm-12 col-12" style="text-align: center;margin-bottom: 15px;">
				<a href="https://www.itbazar.com/mag/%d8%ad%d9%85%d8%a7%db%8c%d8%aa-%d8%a2%db%8c-%d8%aa%db%8c-%d8%a8%d8%a7%d8%b2%d8%a7%d8%b1-%d8%a7%d8%b2-%da%a9%d8%b3%d8%a8%d9%87-%d8%a8%d8%a7%d8%b2%d8%a7%d8%b1-%d8%a2%db%8c-%d8%aa%db%8c/" onclick="gtag('event', 'Mobile click on header banner', { 'event_category': 'Offer', 'event_label': 'COVID-19'});" style="display: block;"><img src="https://www.itbazar.com/uploadfiles/itbazar-supports-it-market-sellers-during-coronavirus.jpg" style="max-width: 100%;height: auto;-webkit-box-shadow: 0 1px 2px 0 rgba(60,64,67,.3), 0 2px 6px 2px rgba(60,64,67,.15);box-shadow: 0 1px 2px 0 rgba(60,64,67,.3), 0 2px 6px 2px rgba(60,64,67,.15);"></a>
			</div>
			--}}
            
            <div class="d-xl-block d-lg-block col-xl-3 col-lg-3 d-none">
                @if ($hasPos1)
                    <div id="top-menu">
                        @foreach ($modules['position-1'] as $module)
                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="d-xl-block d-lg-block col-xl-6 col-lg-6 d-none">
                @if ($hasPos2)
                    <div id="slogan">
                        @foreach ($modules['position-2'] as $module)
                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="d-xl-block d-lg-block col-xl-3 col-lg-3 d-none">
                @if ($hasPos3)
                    <div id="logo">
                        @foreach ($modules['position-3'] as $module)
                            @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif


    @if ($hasPos4)
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div id="main-menu">
                    @foreach ($modules['position-4'] as $module)
                        @include($includePos($module), ['module' => $module, 'params' => $module->widget ? $module->widget->params : null])
                    @endforeach
                </div>
            </div>
        </div>
    @endif

</div>

@if ($hasPos5)
    @foreach ($modules['position-5'] as $module)
        @if($module->widget->data)
            <nav class="navbar navbar-expand-lg navbar-light bg-white" id="mega-menu"
                 style="margin-bottom: 20px">
                <button type="button" data-toggle="collapse"
                        data-target="#megamenu-content"
                        aria-controls="megamenu-content"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                        class="navbar-toggler"><span class="navbar-toggler-icon"></span></button>

                <!-- only mobile -->
                <div class="d-xl-none d-lg-none">
                    <mobile-search-logo url="{{ route('site.index') }}"></mobile-search-logo>
                </div>
                <!-- only mobile -->

                <div id="megamenu-content" class="collapse navbar-collapse">
                    <ul class="navbar-nav ml-auto">
                        @foreach ($module->widget->data['categories'] as $category)
                            <li class="nav-item dropdown">
                                <a href="{{ $category->link }}" id="megamenu-dropdown-{{ $category->id }}"
                                   role="button"
                                   data-toggle="dropdown" aria-haspopup="true"
                                   aria-expanded="false" class="nav-link dropdown-toggle">
                                    <img src="{{ $category->image ? $category->image->url['icon'] : '' }}"
                                         width="49" height="45" alt="{{ $category->name }}" />
                                    <span><i class="fa fa-caret-down"></i> {{ $category->name }}</span>
                                </a>
                                <div aria-labelledby="megamenu-dropdown-{{ $category->id }}"
                                     class="dropdown-menu shadow">
                                    <h3 class="text-left">
                                        <a href="{{ $category->link }}">{{ $category->name }}</a>
                                    </h3>
                                    <ul class="row">
                                        @foreach ($category->children as $child)
                                            <li class="col-xl-3 col-lg-3 col-md-4">
                                                <a href="{{ $child->link }}">{{ $child->name }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>


            </nav>
        @endif
    @endforeach
@endif

<input type="hidden" id="csrf-token" value="{{ csrf_token() }}"/>
<input type="hidden" id="base" value="{{ URL::to('/') }}/"/>
