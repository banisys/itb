<div class="row no-gutters form-buttons">
    @can('update', 'App\bannerService')
        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
            <button class="btn btn-primary" type="submit" name="save" value="apply">
                <i class="fa fa-save"></i> @lang('Save')</button>
        </div>

        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
            <button class="btn btn-info" type="submit" name="save"
                    value="save-close">@lang('Save & Close')</button>
        </div>
    @endcan

    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
        <a class="btn btn-danger" href="{{ route('admin.index') }}"><i class="fa fa-close"></i> @lang('Cancel')</a>
    </div>
</div>
