@if (isset($style) && $style === 'card')
    <div class="card">
        <div class="card-header"><h5><a href="{{ $guaranty->link }}">{{ $guaranty->name }}</a></h5>
        </div>
        <div class="card-body">
            @endif

            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">LOGO</div>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-fw fa-user text-info"></i>
                            @lang('Name of guaranty company'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            {{ $guaranty->company_name }}
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-fw fa-phone text-info"></i>
                            @lang('TEL'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            {{ $guaranty->tel }}
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-fw fa-fax text-info"></i>
                            @lang('Fax'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            {{ $guaranty->fax }}
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-fw fa-globe text-info"></i>
                            @lang('Website'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            {{ $guaranty->website }}
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-fw fa-envelope text-info"></i>
                            @lang('Email'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            @if (Auth::check())
                                {{ $guaranty->email }}
                            @else
                                <a title="@lang('For viewing email, first login.')" href="{{ route('login') }}">******</a>
                            @endif
                        </div>
                        <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-fw fa-map-marker text-info"></i>
                            @lang('Address'): </label>
                        <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                            {{ $guaranty->address }}
                        </div>
                    </div>
                </div>
            </div>

            @if (isset($style) && $style === 'card')
        </div>
    </div>
@endif