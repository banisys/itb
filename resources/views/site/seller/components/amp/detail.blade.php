@if(!$full)
    <div class="title-with-buttons">
        <h3><a href="{{ route('site.seller.amp', ['seller_alias' => $seller->alias]) }}">{{ $seller->store_name }}</a></h3>
        @if($seller->website)
            <a href="{{ $seller->website }}" class="btn btn-sm btn-success mt-1"
               title="{{ __('Website') . ' ' . $seller->store_name }}"
               rel="nofollow noopener" data-toggle="tooltip" target="_blank">
                <i class="it it-globe"></i>
            </a>
        @endif
        @if($seller->tel)
            <a class="btn btn-sm btn-orange mr-1 mt-1" href="tel:{{ $seller->pre_tel . $seller->tel }}"
               title="{{ __('Contact with') . ' ' . $seller->store_name }}">
                <i class="it it-call"></i>
            </a>
        @endif
    </div>
@endif
<div class="box information">

    @if($seller->logo)
        <div class="text-center">
            <a href="{{ route('site.seller.amp', ['seller_alias' => $seller->alias]) }}">
                <amp-img src="{{ $seller->logo->url['small'] }}"
                         width="164"
                         height="150"
                         layout="fixed"
                         title="{{ $seller->logo->title }}"
                         alt="{{ $seller->logo->alt }}">
                </amp-img>
            </a>

        </div>

        <hr/>
    @else

    @endif

    <div class="row">

        <div class="col-5 col-tm-12">
            <i class="it it-account float-right ml-1 text-info"></i>@lang('Manager Name')
        </div>
        <div class="col-7 col-tm-12">{{ $seller->manager_name }}</div>

        <div class="col-5 col-tm-12">
            <i class="it it-email float-right ml-1 text-info"></i>@lang('Manager Email')
        </div>
        <div class="col-7 col-tm-12 text-truncate">
            @if (\Illuminate\Support\Facades\Auth::check())
                <span dir="ltr">{{ $seller->manager_email }}</span>
            @else
                <a href="{{ route('login') }}" rel="nofollow">@lang('For viewing email, first login.')</a>
            @endif
        </div>

        <div class="col-5 col-tm-12">
            <i class="it it-account float-right ml-1 text-info"></i>@lang('Operator Name')
        </div>
        <div class="col-7 col-tm-12">{{ $seller->user->name }}</div>

        <div class="col-5 col-tm-12">
            <i class="it it-email float-right ml-1 text-info"></i>@lang('Operator Email')
        </div>
        <div class="col-7 col-tm-12 text-truncate">
            @if (\Illuminate\Support\Facades\Auth::check())
                <span dir="ltr">{{ $seller->user->email }}</span>
            @else
                <a href="{{ route('login') }}" rel="nofollow">@lang('For viewing email, first login.')</a>
            @endif
        </div>

        <div class="col-5 col-tm-12">
            <i class="it it-globe float-right ml-1 text-info"></i>@lang('Website')
        </div>
        <div class="col-7 col-tm-12 text-truncate">
            <a href="{{ $seller->website }}" rel="nofollow noopener" target="_blank">
                <span dir="ltr">{{ $seller->website }}</span>
            </a>
        </div>


        @if ($full)
            <div class="col-5 col-tm-12">
                <i class="it it-telegram float-right ml-1 text-info"></i>@lang('Telegram')
            </div>
            <div class="col-7 col-tm-12">
                <a href="{{ $seller->telegram }}" rel="nofollow noopener" target="_blank">
                    <span dir="ltr">{{ $seller->telegram }}</span>
                </a>
            </div>

            <div class="col-5 col-tm-12">
                <i class="it it-instagram float-right ml-1 text-info"></i>@lang('Instagram')
            </div>
            <div class="col-7 col-tm-12">
                <a href="{{ $seller->instagram }}" rel="nofollow noopener" target="_blank">
                    <span dir="ltr">{{ $seller->instagram }}</span>
                </a>
            </div>

            <div class="col-5 col-tm-12">
                <i class="it it-linkedin float-right ml-1 text-info"></i>@lang('Linkedin')
            </div>
            <div class="col-7 col-tm-12">
                <a href="{{ $seller->linkedin }}" rel="nofollow noopener" target="_blank">
                    <span dir="ltr">{{ $seller->linkedin }}</span>
                </a>
            </div>
        @endif

        <div class="col-5 col-tm-12">
            <i class="it it-location float-right ml-1 text-info"></i>@lang('Address')</div>
        <div class="col-7 col-tm-12">
            {{ $seller->user->city->state->name }}،
            {{ $seller->user->city->name }}،
            {{ $seller->address }}
        </div>

        <div class="col-5 col-tm-12">
            <i class="it it-call float-right ml-1 text-info"></i>@lang('TEL')</div>
        <div class="col-7 col-tm-12">
            <a href="tel:{{ $seller->pre_tel . $seller->tel }}">
                {{ $seller->pre_tel . $seller->tel }}
            </a>
        </div>

        @if ($full)
            <div class="col-5 col-tm-12">
                <i class="it it-fax float-right ml-1 text-info"></i>@lang('Fax')</div>
            <div class="col-7 col-tm-12">
                {{ $seller->pre_fax . $seller->fax }}
            </div>
        @endif

        @if ($seller->user->mobile_public)
            <div class="col-5 col-tm-12">
                <i class="it it-mobile float-right ml-1 text-info"></i>@lang('Mobile')</div>
            <div class="col-7 col-tm-12">
                <a href="tel:{{ $seller->user->mobile }}">
                    {{ $seller->user->mobile }}
                </a>
            </div>
        @endif

    </div>


    @if ($full)
        @if ($seller->activity_description)
            <hr/>
            <div>
                {{ $seller->activity_description }}
            </div>
        @endif
    @else
        <div class="text-center">
            <a class="btn btn-secondary btn-sm" title="{{ $seller->store_name }}"
               href="{{ route('site.seller.amp', ['seller_alias' => $seller->alias]) }}">
                @lang('More Details')
            </a>
        </div>
    @endif

</div>
