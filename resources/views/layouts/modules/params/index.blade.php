<div class="row">
    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
        <div class="form-group row">
            <label for="params_show_title"
                   class="col-sm-4 col-form-label"><strong>@lang('Show Title')</strong></label>
            <div class="col-sm-8">
                <div>
                    {{ Form::label('show_title_1', __('Yes'), []) }}
                    {{ Form::radio('params[show_title]', 1, null, ['id' => 'show_title_1']) }}
                    {{ Form::label('show_title_0', __('No'), []) }}
                    {{ Form::radio('params[show_title]', 0, 1, ['id' => 'show_title_0']) }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
        <div class="form-group row">
            <label for="params_link_title"
                   class="col-sm-4 col-form-label"><strong>@lang('Link Title')</strong></label>
            <div class="col-sm-8">
                {{ Form::text('params[link_title]', null, ['placeholder' => __('Link Title'), 'class' => 'form-control', 'id' => 'params_link_title']) }}
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
        <div class="form-group row">
            <label for="params_css_class"
                   class="col-sm-4 col-form-label"><strong>@lang('CSS Class')</strong></label>
            <div class="col-sm-8">
                {{ Form::text('params[css_class]', null, ['placeholder' => __('CSS Class'), 'class' => 'form-control', 'id' => 'params_css_class']) }}
            </div>
        </div>
    </div>

    @component('layouts.modules.params.' . $type,
    [
        'params' => $params,
        'menus' => $menus,
        'linkcategories' => $linkcategories,
    ])
    @endcomponent

</div>