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
                    <label for="title" class="col-sm-4 col-form-label"><strong>@lang('Title')
                            <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('title', null, ['placeholder' => __('Title'), 'class' => 'form-control', 'id' => 'title']) }}
                        @if ($errors->has('title'))
                            <span class="text-danger">@lang($errors->first('title'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="days_count"
                           class="col-sm-4 col-form-label"><strong>@lang('Duration (Day)') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        {{ Form::number('days_count', null, ['min' => 0, 'placeholder' => __('Duration (Day)'), 'class' => 'form-control', 'id' => 'days_count']) }}
                        @if ($errors->has('days_count'))
                            <span class="text-danger">@lang($errors->first('days_count'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="prices_count"
                           class="col-sm-4 col-form-label"><strong>@lang('Products Count') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        {{ Form::number('prices_count', null, ['min' => 0, 'placeholder' => __('Products Count'), 'class' => 'form-control', 'id' => 'prices_count']) }}
                        @if ($errors->has('prices_count'))
                            <span class="text-danger">@lang($errors->first('prices_count'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="price"
                           class="col-sm-4 col-form-label"><strong>@lang('Price (Rial)') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        {{ Form::number('price', null, ['min' => 0, 'placeholder' => __('Price (Rial)'), 'class' => 'form-control', 'id' => 'price']) }}
                        @if ($errors->has('price'))
                            <span class="text-danger">@lang($errors->first('price'))</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    @endslot

@endcomponent
