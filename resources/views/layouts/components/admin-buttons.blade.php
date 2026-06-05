<div class="row no-gutters form-buttons">

    @can('update', $modelclass)
        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
            <button class="btn btn-primary" type="submit" name="save" value="apply">
                <i class="fa fa-save"></i> @lang('Save')</button>
        </div>

        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
            <button class="btn btn-info" type="submit" name="save"
                    value="save-close">@lang('Save & Close')</button>
        </div>

        @can('create', $modelclass)
            <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                <button class="btn btn-secondary" type="submit" name="save"
                        value="save-new">@lang('Save & New')</button>
            </div>
        @endcan
    @endcan

    @if (isset($extra))

        @if ($extra == 'copy')
            @can('update', $modelclass)
                @can('create', $modelclass)
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                        <button class="btn btn-success" type="submit" name="save" value="{{ $extra }}">@lang($extra)</button>
                    </div>
                @endcan
            @endcan
        @endif

        {{--
        @if ($extra == 'archive')
            @can('update', $modelclass)
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                    <button class="btn btn-warning" type="submit" name="save" value="{{ $extra }}">@lang($extra)</button>
                </div>
            @endcan
        @endif
        --}}
    @endif

    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
        @can('_list', $modelclass)
            <a class="btn btn-danger" href="{{ $slot }}"><i class="fa fa-close"></i> @lang('Cancel')</a>
        @else
            <a class="btn btn-danger" href="{{ route('admin.index') }}"><i class="fa fa-close"></i> @lang('Cancel')</a>
        @endcan
    </div>


</div>
