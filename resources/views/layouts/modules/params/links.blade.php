<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
    <div class="form-group row">
        <label for="params_category_id"
               class="col-sm-4 col-form-label"><strong>@lang('Category')</strong></label>
        <div class="col-sm-8">
            {{ Form::select('params[category_id]', $linkcategories, null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'params_category_id']) }}
        </div>
    </div>
</div>
<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
    <div class="form-group row">
        <label for="params_columns" class="col-sm-4 col-form-label"><strong>@lang('Columns Count')</strong></label>
        <div class="col-sm-8">
            {{ Form::number('params[columns]', null, ['min' => 1, 'max' => 12, 'placeholder' => __('Columns Count'), 'class' => 'form-control', 'id' => 'params_columns']) }}
        </div>
    </div>
</div>
