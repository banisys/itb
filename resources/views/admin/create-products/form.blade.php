@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
        ['name' => 'images', 'label' => __('Images')],
    ]
])

    @slot('details')
        <admin-create-product-form
                :all-categories="{{ $allcategories }}"
                :all-brands="{{ $allbrands }}">
        </admin-create-product-form>

        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="page_title"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Product Page Title')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#page_title" :count="{{ \App\Models\Setting::get('title.length') }}"></my-char-counter>
                        <input type="text" name="page_title" id="page_title" placeholder="@lang('Browser Title')"
                               class="form-control" value="{{ $val('page_title') }}"/>
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_keywords"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Keywords')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#meta_keywords" :count="{{ \App\Models\Setting::get('keywords.length') }}"></my-char-counter>
                        <input type="text" name="meta_keywords" id="meta_keywords" placeholder="@lang('Meta Keywords')"
                               class="form-control" value="{{ $val('meta_keywords') }}"/>
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_description"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Description')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#meta_description" :count="{{ \App\Models\Setting::get('description.length') }}"></my-char-counter>
                        <textarea name="meta_description" id="meta_description" class="form-control" rows="3"
                                  placeholder="@lang('Meta Description')">{{ $val('meta_description') }}</textarea>
                    </div>
                </div>
            </div>

        </div>
    @endslot

    @slot('images')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($createproduct) && isset($product))

                    <admin-file-list
                            fileable-type="product"
                            fileable-id="{{ $product->id }}"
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
    @endslot


@endcomponent
