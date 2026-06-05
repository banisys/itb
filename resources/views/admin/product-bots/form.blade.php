@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')
        <div class="row">

            <!-- domain -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="domain" class="col-sm-3 col-form-label"><strong>@lang('Domain') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-9">
                        <input type="text" name="domain" id="domain" placeholder="@lang('Ex. itbazar.com')"
                               class="form-control en" value="{{ $val('domain') }}"/>
                        @if ($errors->has('domain'))
                            <span class="text-danger">@lang($errors->first('domain'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- name_selector -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name_selector" class="col-sm-3 col-form-label"><strong>@lang('Name Selector') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-9">
                        <input type="text" name="name_selector" id="name_selector" placeholder="@lang('Name Selector')"
                               class="form-control en" value="{{ $val('name_selector') }}"/>
                        @if ($errors->has('name_selector'))
                            <span class="text-danger">@lang($errors->first('name_selector'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- title_selector -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title_selector" class="col-sm-3 col-form-label"><strong>@lang('Title Selector') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-9">
                        <input type="text" name="title_selector" id="title_selector" placeholder="@lang('Title Selector')"
                               class="form-control en" value="{{ $val('title_selector') }}"/>
                        @if ($errors->has('title_selector'))
                            <span class="text-danger">@lang($errors->first('title_selector'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- cfield_selector -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="cfield_selector" class="col-sm-3 col-form-label"><strong>@lang('CField Selector') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-9">
                        <input type="text" name="cfield_selector" id="cfield_selector" placeholder="@lang('CField Selector')"
                               class="form-control en" value="{{ $val('cfield_selector') }}"/>
                        @if ($errors->has('cfield_selector'))
                            <span class="text-danger">@lang($errors->first('cfield_selector'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- utf8 -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="utf8" class="col-sm-4 col-form-label"><strong>@lang('UTF-8') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <div class="row no-gutters">
                            <div class="col-sm-6">
                                <div class="custom-control custom-radio">
                                    <input type="radio" name="utf8" id="utf8-1" value="1"
                                           class="custom-control-input" {{ ($val('utf8', '0') == '1') ? 'checked' : '' }} />
                                    <label for="utf8-1" class="custom-control-label">@lang('Yes')</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="custom-control custom-radio">
                                    <input type="radio" name="utf8" id="utf8-0" value="0"
                                           class="custom-control-input" {{ ($val('utf8', '0') == '0') ? 'checked' : '' }} />
                                    <label for="utf8-0" class="custom-control-label">@lang('No')</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endslot


@endcomponent