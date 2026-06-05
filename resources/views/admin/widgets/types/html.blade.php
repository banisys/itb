<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        <div class="form-group row">
            <label for="content"
                   class="col-12 col-form-label"><strong>@lang('Content')</strong></label>
            <my-tiny-mce-editor name="content" class="col-12" id="content"
                             value="{{ $widget->content }}"></my-tiny-mce-editor>
        </div>
    </div>
</div>