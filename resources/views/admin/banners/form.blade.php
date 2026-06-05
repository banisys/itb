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
                    <label for="name" class="col-sm-4 col-form-label"><strong>@lang('Bank Name')
                            *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('name', null, ['placeholder' => __('Bank Name'), 'class' => 'form-control', 'id' => 'name']) }}
                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    @endslot

@endcomponent



