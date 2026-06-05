@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')
        <div class="row">

            <!-- name -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name" class="col-sm-4 col-form-label"><strong>@lang('Role Title')
                            *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('name', null, ['placeholder' => __('Role Title'), 'class' => 'form-control', 'id' => 'name']) }}
                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- description -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="description"
                           class="col-sm-2 col-form-label"><strong>@lang('Description')</strong></label>
                    <div class="col-sm-10">
                        {{ Form::textarea('description', null, ['placeholder' => __('Description'), 'class' => 'form-control', 'id' => 'description', 'rows' => 3]) }}
                    </div>
                </div>
            </div>

            <!-- is_operator -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="is_operator"
                               name="is_operator" {{ isset($role) ? ($role->is_operator === 1 ? 'checked="checked"' : '') : '' }} />
                        <label class="custom-control-label" for="is_operator">
                            @lang('Is this role an operator role?')
                        </label>
                    </div>
                </div>
            </div>

            <!-- is_sales_expert -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="is_sales_expert"
                               name="is_sales_expert" {{ isset($role) ? ($role->is_sales_expert === 1 ? 'checked="checked"' : '') : '' }} />
                        <label class="custom-control-label" for="is_sales_expert">
                            @lang('Is this role an sales expert role?')
                        </label>
                    </div>
                </div>
            </div>


            <!-- addtomodules -->
            @if (!isset($role))
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="addtomodules"
                                   name="addtomodules" value="1" />
                            <label class="custom-control-label" for="addtomodules">
                                @lang('Add this role to all widgets and banners')
                            </label>
                        </div>
                    </div>
                </div>
            @endif


            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <div class="col-12">
                        <hr />
                        {{--<permissions-table :role="{{ isset($role) ? $role : 'undefined' }}"></permissions-table>--}}
                        <permissions-editor :permissions="{{ isset($role) ? json_encode($role->permissions) : '{}' }}"></permissions-editor>
                    </div>
                </div>
            </div>

        </div>
    @endslot

@endcomponent

