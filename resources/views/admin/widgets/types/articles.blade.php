{{--
<div class="row">

    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
        <div class="form-group row">
            <label for="params_count" class="col-sm-4 col-form-label"><strong>@lang('Articles Count')</strong></label>
            <div class="col-sm-8">
                {{ Form::text('params[count]', isset($params->count) ? $params->count : $allparams->count, ['placeholder' => __('Articles Count'), 'class' => 'form-control', 'id' => 'params_count']) }}
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
        <div class="form-group row">
            <label for="params_links" class="col-sm-4 col-form-label"><strong>@lang('Links Count')</strong></label>
            <div class="col-sm-8">
                {{ Form::text('params[links]', isset($params->links) ? $params->links : $allparams->links, ['placeholder' => __('Links Count'), 'class' => 'form-control', 'id' => 'params_links']) }}
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
        <div class="form-group row">
            <label class="col-sm-4 col-form-label"><strong>@lang('Show Description')</strong></label>
            <div class="col-sm-8">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="custom-control custom-radio">
                            {{ Form::radio("params[showdescription]", 1, isset($params->showdescription) ? $params->showdescription == 0 : $allparams->showdescription == 0, ['id' => 'params_show_description_yes', 'class' => 'custom-control-input']) }}
                            {{ Form::label('params_show_description_yes', __('Yes'), ['class' => 'custom-control-label text-success']) }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="custom-control custom-radio">
                            {{ Form::radio("params[showdescription]", 0, isset($params->showdescription) ? $params->showdescription == 1 : $allparams->showdescription == 1, ['id' => 'params_show_description_no', 'class' => 'custom-control-input']) }}
                            {{ Form::label('params_show_description_no', __('No'), ['class' => 'custom-control-label text-danger']) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
        <div class="form-group row">
            <label for="params_sortfield" class="col-sm-4 col-form-label"><strong>@lang('Sort With')</strong></label>
            <div class="col-sm-8">
                {{ Form::select('params[sortfield]', ['ID' => __('شناسه')], isset($params->sortfield) ? $params->sortfield : $allparams->sortfield, ['placeholder' => __('Sort With'), 'class' => 'form-control', 'id' => 'params_sortfield']) }}
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
        <div class="form-group row">
            <label for="params_sortdirection" class="col-sm-4 col-form-label"><strong>@lang('Sort Method')</strong></label>
            <div class="col-sm-8">
                {{ Form::select('params[sortdirection]', ['asc' => __('صعودی'), 'desc' => __('نزولی')], isset($params->sortdirection) ? $params->sortdirection : $allparams->sortdirection, ['placeholder' => __('Sort Method'), 'class' => 'form-control', 'id' => 'params_sortdirection']) }}
            </div>
        </div>
    </div>

</div>
--}}