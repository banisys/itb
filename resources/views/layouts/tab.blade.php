@php
    $sections = View::getSections();
@endphp

<ul class="nav nav-tabs" id="myTab" role="tablist">

    <li class="nav-item">
        <a class="nav-link active" id="details-tab" data-toggle="tab" href="#details" role="tab" aria-controls="details" aria-selected="true">
            @lang('Details')
        </a>
    </li>

    @if (array_key_exists('tab-content-params', $sections))
        <li class="nav-item">
            <a class="nav-link" id="params-tab" data-toggle="tab" href="#params" role="tab" aria-controls="params" aria-selected="false">
                @lang('Params')
            </a>
        </li>
    @endif

    @if (array_key_exists('tab-content-assignment', $sections))
        <li class="nav-item">
            <a class="nav-link" id="assignment-tab" data-toggle="tab" href="#assignment" role="tab" aria-controls="assignment" aria-selected="false">
                @lang('Assignment to Pages')
            </a>
        </li>
    @endif

    @if (array_key_exists('tab-content-cfields', $sections))
        <li class="nav-item">
            <a class="nav-link" id="cfields-tab" data-toggle="tab" href="#cfields" role="tab" aria-controls="cfields" aria-selected="false">
                @lang('Custom Fields')
            </a>
        </li>
    @endif

    @if (array_key_exists('tab-content-description', $sections))
        <li class="nav-item">
            <a class="nav-link" id="description-tab" data-toggle="tab" href="#description" role="tab" aria-controls="description" aria-selected="false">
                @lang('Description')
            </a>
        </li>
    @endif

    @if (array_key_exists('tab-content-seo', $sections))
        <li class="nav-item">
            <a class="nav-link" id="seo-tab" data-toggle="tab" href="#seo" role="tab" aria-controls="seo" aria-selected="false">
                @lang('SEO')
            </a>
        </li>
    @endif

    @if (array_key_exists('tab-content-pics', $sections))
        <li class="nav-item">
            <a class="nav-link" id="pics-tab" data-toggle="tab" href="#pics" role="tab" aria-controls="pics" aria-selected="false">
                @lang('Images')
            </a>
        </li>
    @endif
</ul>
<div class="tab-content" id="myTabContent">

    <div class="tab-pane fade show active" id="details" role="tabpanel" aria-labelledby="details-tab">
        @yield('tab-content-details')
    </div>

    @if (array_key_exists('tab-content-params', $sections))
        <div class="tab-pane fade" id="params" role="tabpanel" aria-labelledby="params-tab">
            @yield('tab-content-params')
        </div>
    @endif

    @if (array_key_exists('tab-content-assignment', $sections))
        <div class="tab-pane fade" id="assignment" role="tabpanel" aria-labelledby="assignment-tab">
            @yield('tab-content-assignment')
        </div>
    @endif

    @if (array_key_exists('tab-content-cfields', $sections))
        <div class="tab-pane fade" id="cfields" role="tabpanel" aria-labelledby="cfields-tab">
            @yield('tab-content-cfields')
        </div>
    @endif

    @if (array_key_exists('tab-content-description', $sections))
        <div class="tab-pane fade" id="description" role="tabpanel" aria-labelledby="description-tab">
            @yield('tab-content-description')
        </div>
    @endif

    @if (array_key_exists('tab-content-seo', $sections))
        <div class="tab-pane fade" id="seo" role="tabpanel" aria-labelledby="seo-tab">
            @yield('tab-content-seo')
        </div>
    @endif

    @if (array_key_exists('tab-content-pics', $sections))
        <div class="tab-pane fade" id="pics" role="tabpanel" aria-labelledby="pics-tab">
            @yield('tab-content-pics')
        </div>
    @endif
</div>

