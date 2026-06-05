<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
        @if (isset($widget))

            <admin-file-list
                    fileable-type="module"
                    fileable-id="{{ $widget->module->id }}"
                    :user="{{ json_encode($user) }}"
            >
            </admin-file-list>

        @else
            <div class="alert alert-info">
                @lang('For uploading image, please first save!')
            </div>
        @endif
    </div>
</div>