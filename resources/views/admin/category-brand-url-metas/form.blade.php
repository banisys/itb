@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')
        <div class="row">

            <!-- category and brand -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <my-select-category-brand
                        :allbrands="{{ $allbrands }}"
                        :allcategories="{{ $allcategories }}"
                        category_id="{{ isset($urlmeta) ? $urlmeta->category_id : '' }}"
                        brand_id="{{ isset($urlmeta) ? $urlmeta->brand_id : '' }}"
                >
                </my-select-category-brand>
            </div>

            <!-- page_title -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="page_title"
                           class="col-sm-2 col-form-label"><strong>@lang('Browser Title')</strong></label>
                    <div class="col-sm-10">
                        <my-char-counter el="#page_title" :count="{{ \App\Models\Setting::get('title.length') }}"></my-char-counter>
                        <input type="text" name="page_title" id="page_title" placeholder="@lang('Browser Title')"
                               class="form-control" value="{{ $val('page_title') }}" />
                    </div>
                </div>
            </div>


            <!-- meta_keywords -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_keywords"
                           class="col-sm-2 col-form-label"><strong>@lang('Meta Keywords')</strong></label>
                    <div class="col-sm-10">
                        <my-char-counter el="#meta_keywords" :count="{{ \App\Models\Setting::get('keywords.length') }}"></my-char-counter>
                        <input type="text" name="meta_keywords" id="meta_keywords" placeholder="@lang('Meta Keywords')"
                               class="form-control" value="{{ $val('meta_keywords') }}" />
                    </div>
                </div>
            </div>

            <!-- meta_description -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_description"
                           class="col-sm-2 col-form-label"><strong>@lang('Meta Description')</strong></label>
                    <div class="col-sm-10">
                        <my-char-counter el="#meta_description" :count="{{ \App\Models\Setting::get('keywords.length') }}"></my-char-counter>
                        <textarea name="meta_description" id="meta_description" placeholder="@lang('Meta Description')"
                               class="form-control">{{ $val('meta_description') }}</textarea>
                    </div>
                </div>
            </div>


            <!-- description_top -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="description_top"
                           class="col-sm-2 col-form-label"><strong>@lang('Top Description')</strong></label>
                    <div class="col-sm-10">
                        <my-tiny-mce-editor name="description_top" class="col-12" id="top-description"
                                         value="{{ $val('description_top') }}"></my-tiny-mce-editor>
                    </div>
                </div>
            </div>

            <!-- description_bottom -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="description_bottom"
                           class="col-sm-2 col-form-label"><strong>@lang('Bottom Description')</strong></label>
                    <div class="col-sm-10">
                        <my-tiny-mce-editor name="description_bottom" class="col-12" id="bottom-description"
                                         value="{{ $val('description_bottom') }}"></my-tiny-mce-editor>
                    </div>
                </div>
            </div>

        </div>
    @endslot

@endcomponent



