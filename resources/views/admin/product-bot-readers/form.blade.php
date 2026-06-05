@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')
        <div class="row">

            {{-- active --}}
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="active"
                               name="active" {{ $val('active', 1) == 1 ? 'checked="checked"' : '' }} />
                        <label class="custom-control-label" for="active">
                            @lang('Is robot active?')
                        </label>
                    </div>
                </div>
                <hr />
            </div>

            {{-- user_id --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="user_id" class="col-sm-4 col-form-label"><strong>@lang('Store') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">

                        <modal-select-seller
                                :user="{{ json_encode($user) }}"
                                :selected="{{ isset($seller) ? json_encode($seller) : json_encode(null) }}"
                        >
                        </modal-select-seller>

                        @if ($errors->has('user_id'))
                            <span class="text-danger">@lang($errors->first('user_id'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12"> </div>

            {{-- name_selector --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name_selector"
                           class="col-sm-4 col-form-label"><strong>@lang('Name Selector')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="name_selector" id="name_selector"
                               placeholder="@lang('Name Selector')"
                               class="form-control en" value="{{ $val('name_selector') }}"/>

                        @if ($errors->has('name_selector'))
                            <span class="text-danger">@lang($errors->first('name_selector'))</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- title_selector --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title_selector"
                           class="col-sm-4 col-form-label"><strong>@lang('Title Selector')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="title_selector" id="title_selector"
                               placeholder="@lang('Title Selector')"
                               class="form-control en" value="{{ $val('title_selector') }}"/>
                    </div>
                </div>
            </div>

            {{-- cfields_name_selector --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="cfields_name_selector"
                           class="col-sm-4 col-form-label"><strong>@lang('CFields Name Selector')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="cfields_name_selector" id="cfields_name_selector"
                               placeholder="@lang('CFields Name Selector')"
                               class="form-control en" value="{{ $val('cfields_name_selector') }}"/>
                    </div>
                </div>
            </div>

            {{-- cfields_value_selector --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="cfields_value_selector"
                           class="col-sm-4 col-form-label"><strong>@lang('CFields Value Selector')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="cfields_value_selector" id="cfields_value_selector"
                               placeholder="@lang('CFields Value Selector')"
                               class="form-control en" value="{{ $val('cfields_value_selector') }}"/>
                    </div>
                </div>
            </div>

            {{-- images_selector --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="images_selector"
                           class="col-sm-4 col-form-label"><strong>@lang('Images Selector')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="images_selector" id="images_selector"
                               placeholder="@lang('Images Selector')"
                               class="form-control en" value="{{ $val('images_selector') }}"/>
                    </div>
                </div>
            </div>

            {{-- images_attr --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="images_attr"
                           class="col-sm-4 col-form-label"><strong>@lang('img HTML Attribute')</strong></label>
                    <div class="col-sm-8">
                        <select name="images_attr" id="images_attr"
                                class="form-control">
                            <option value="src" {{ $val('images_attr') === 'src' ? 'selected="selected"' : '' }}>src</option>
                            <option value="data-src" {{ $val('images_attr') === 'data-src' ? 'selected="selected"' : '' }}>data-src</option>
                        </select>
                    </div>
                </div>
            </div>


            {{-- description_selector --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="description_selector"
                           class="col-sm-4 col-form-label"><strong>@lang('Description Selector')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="description_selector" id="description_selector"
                               placeholder="@lang('Description Selector')"
                               class="form-control en" value="{{ $val('description_selector') }}"/>
                    </div>
                </div>
            </div>

            {{-- status --}}
            @can('status', 'App\ProductBotReader')
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="status"
                               class="col-sm-4 col-form-label"><strong>@lang('Status')</strong></label>
                        <div class="col-sm-8">
                            <select name="status" id="status" disabled
                                    class="form-control">
                                <option value="created">@lang('status-created')</option>
                                <option value="crawled">@lang('status-crawled')</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endcan

            <hr />

            {{-- products_list_link_type --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="products_list_link_type"
                           class="col-sm-4 col-form-label"><strong>@lang('Products List Link Type')</strong></label>
                    <div class="col-sm-8">
                        <select name="products_list_link_type" id="products_list_link_type"
                                class="form-control">
                            @php
                                $opts = [
                                    'sitemap' => __('Sitemap URL'),
                                    'feed' => __('Feed URL'),
                                    'html' => __('html URL'),
                                    'list' => __('List'),
                                ];
                            @endphp
                            @foreach($opts as $value => $label)
                                <option value="{{ $value }}" {{ $value === $val('products_list_link_type') ? 'selected="selected"' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>


            {{-- products_list_link --}}
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="products_list_link"
                           class="col-sm-2 col-form-label"><strong>@lang('Products List Link')</strong></label>
                    <div class="col-sm-10">
                        <textarea name="products_list_link" id="products_list_link" rows="8"
                                  class="form-control en text-right">{{  $val('products_list_link')  }}</textarea>

                        @if ($errors->has('products_list_link'))
                            <span class="text-danger">@lang($errors->first('products_list_link'))</span>
                        @endif
                    </div>
                </div>
            </div>


        </div>


        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <fieldset class="bg-warning bg-warning p-3 mt-4 custom-fieldset">
                <legend>@lang('Product Bot Reader Tester')</legend>
                <my-product-bot-reader-tester
                        name-selector="#name_selector"
                        title-selector="#title_selector"
                        cfields-name-selector="#cfields_name_selector"
                        cfields-value-selector="#cfields_value_selector"
                        description-selector="#description_selector"
                        images-selector="#images_selector"
                        images-attr="#images_attr"
                ></my-product-bot-reader-tester>
            </fieldset>
            </div>
        </div>

    @endslot

@endcomponent
