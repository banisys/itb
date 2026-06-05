@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')
        <div class="row">

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="currency"
                           class="col-sm-4 col-form-label"><strong>@lang('Website') *</strong></label>
                    <div class="col-sm-8 en">
                        <a href="{{ $user->seller->website }}" target="_blank" rel="nofollow noopener noreferrer"><i class="fa fa-external-link"></i> {{ $user->seller->website }}</a>
                        @if (!$user->seller->website)
                            <div class="alert alert-danger">
                                @lang('Store website address must set!')
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="currency"
                           class="col-sm-4 col-form-label"><strong>@lang('Sales Expert')</strong></label>
                    <div class="col-sm-8 en">
                        {{ $user->sales_expert ? $user->sales_expert->name : 'بدون کارشناس' }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="currency"
                           class="col-sm-4 col-form-label"><strong>@lang('Currency Unit') *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::select('currency', ['r' => __('Rial'), 't' => __('Tooman')], null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'currency']) }}
                        @if ($errors->has('currency'))
                            <span class="text-danger">@lang($errors->first('currency'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="period" class="col-sm-4 col-form-label"><strong>@lang('Period')
                            *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::number('period', null, ['min' => \App\Models\Setting::get('bot.period', 60), 'placeholder' => __('Period'), 'class' => 'form-control', 'id' => 'period']) }}
                        @if ($errors->has('period'))
                            <span class="text-danger">@lang($errors->first('period'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="status" class="col-sm-4 col-form-label"><strong>@lang('Status')
                            *</strong></label>
                    <div class="col-sm-8">
                        <div>
                            {{ Form::label('status_a', __('Approved'), []) }}
                            {{ Form::radio('status', 'a', null, ['id' => 'status_a']) }}
                            {{ Form::label('status_p', __('Pending'), []) }}
                            {{ Form::radio('status', 'p', 1, ['id' => 'status_p']) }}
                            {{ Form::label('status_r', __('Rejected'), []) }}
                            {{ Form::radio('status', 'r', 1, ['id' => 'status_r']) }}
                        </div>
                        @if ($errors->has('status'))
                            <span class="text-danger">@lang($errors->first('status'))</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- cms --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="cms"
                           class="col-sm-4 col-form-label"><strong>CMS *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::select('cms', ['wordpress' => 'وردپرس', 'opencart' => 'اوپن کارت', 'prestashop' => 'پرستا شاپ', 'other' => 'سایر'], null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'cms']) }}
                        @if ($errors->has('cms'))
                            <span class="text-danger">@lang($errors->first('cms'))</span>
                        @endif
                    </div>
                </div>
            </div>
            {{-- cms --}}

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="comment" class="col-sm-2 col-form-label"><strong>@lang('Comment')</strong></label>
                    <div class="col-sm-10">
                        {{ Form::textarea('comment', null, ['rows' => 3, 'placeholder' => __('If you rejected this bot please comment here.'), 'class' => 'form-control', 'id' => 'comment']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <bot-element-type
                    selector_type="{{$bot->selector_type}}"
                    attr="{{$bot->attr}}"
                    errors="{{json_encode([
                                'selector' => $errors->has('selector') ? $errors->first('selector') : '',
                                'active' => $errors->has('active') ? $errors->first('active') : '',
                                'clean_up' => $errors->has('clean_up') ? $errors->first('clean_up') : '',
                            ])}}"
                    selector="{{$bot->selector}}"
                    clean_up="{{$bot->clean_up}}"
                    active="{{$bot->active}}"
                    stock_selector="{{$bot->stock_selector}}"
                    stock_selector_type="{{$bot->stock_selector_type}}"
                    stock_attr="{{$bot->stock_attr}}"
                    fake_bot="{{$bot->fake_bot}}"
                ></bot-element-type>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <fieldset class="bg-warning bg-warning p-3 mt-4 custom-fieldset">
                    <legend>@lang('Price Bot Reader Tester')</legend>
                    <my-robot-test>
                    </my-robot-test>
                </fieldset>
            </div>
        </div>


    @endslot

@endcomponent



