@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details') . ' *', 'active' => true],
    ]
])

    @slot('details')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <p>
                    {{ $setting->description }}
                </p>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="value" class="col-sm-4 col-form-label"><strong>@lang('Value') <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('value', null, ['placeholder' => __('Value'), 'class' => 'form-control', 'id' => 'value']) }}
                        @if ($errors->has('value'))
                            <span class="text-danger">@lang($errors->first('value'))</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    @endslot

@endcomponent
