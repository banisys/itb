<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
    <div class="form-group row">
        <label for="params_menu_id"
               class="col-sm-4 col-form-label"><strong>@lang('Menu')</strong></label>
        <div class="col-sm-8">
            {{ Form::select('params[menu_id]', $menus, null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'params_menu_id']) }}
        </div>
    </div>
</div>
