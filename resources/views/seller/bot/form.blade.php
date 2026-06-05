@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'bot_info', 'label' => __('Bot Info'), 'active' => true],
    ]
])

    @slot('bot_info')

        <div class="row">

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <div class="alert alert-info">@lang('Seller Robot Website info')</div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <div class="form-group row">
                            <label for="website" class="col-sm-4 col-form-label"><strong>@lang('Website Address')
                                    *</strong></label>
                            <div class="col-sm-8">
                                @if (isset($bot))
                                    <span dir="ltr" class="en">{{ $user->seller->website }}</span>
                                    <input type="hidden" name="website" value="{{ $user->seller->website }}"/>
                                @else
                                    {{ Form::url('website', $user->seller->website, ['placeholder' => __('Website Address'), 'class' => 'form-control en', 'id' => 'website']) }}
                                    @if ($errors->has('website'))
                                        <span class="text-danger">@lang($errors->first('website'))</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <div class="alert alert-info">@lang('Seller Robot Currency info')</div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <div class="form-group row">
                            <label for="currency" class="col-sm-4 col-form-label"><strong>@lang('Currency Unit')
                                    *</strong></label>
                            <div class="col-sm-8">
                                @if (isset($bot))
                                    <span dir="ltr" class="en">@lang('Currency ' . $bot->currency)</span>
                                    <input type="hidden" name="currency" value="{{ $bot->currency }}"/>
                                @else
                                    {{ Form::select('currency', ['r' => __('Rial'), 't' => __('Tooman')], null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'currency']) }}
                                    @if ($errors->has('currency'))
                                        <span class="text-danger">@lang($errors->first('currency'))</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <div class="alert alert-info">@lang('Seller Robot Period info')</div>
                    </div>
                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <div class="form-group row">
                            <label for="period" class="col-sm-4 col-form-label"><strong>@lang('Robot Period (minutes)')
                                </strong></label>
                            <div class="col-sm-8">
                                {{ Form::number('period', null, ['min' => \App\Models\Setting::get('bot.period', 60), 'placeholder' => __('Robot Period (minutes)'), 'class' => 'form-control', 'id' => 'period']) }}
                                @if ($errors->has('period'))
                                    <span class="text-danger">@lang($errors->first('period'))</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    @endslot

@endcomponent



