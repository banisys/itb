@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
        //['name' => 'cfields', 'label' => __('CFields')],
        //['name' => 'description', 'label' => __('Description')],
        //['name' => 'seo', 'label' => __('SEO')],
        //['name' => 'pics', 'label' => __('Images')],
    ]
])

    @slot('details')
        {{--<div class="row">

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title" class="col-sm-4 col-form-label"><strong>@lang('Product Name')
                            *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('name', null, ['placeholder' => __('Product Name'), 'class' => 'form-control', 'id' => 'name']) }}
                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>--}}
    @endslot

    @slot('cfields')
        <div class="row">
            cfields
        </div>
    @endslot

    @slot('description')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="p-description"
                           class="col-12 col-form-label"><strong>@lang('Product Description')</strong></label>
                    <my-tiny-mce-editor name="description" class="col-12" id="p-description"
                                        value="{{ isset($product) && $product->productDescription ? $product->productDescription->description : '' }}"></my-tiny-mce-editor>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="i-description"
                           class="col-12 col-form-label"><strong>@lang('Images Page Description')</strong></label>
                    <my-tiny-mce-editor name="pics_description" class="col-12" id="i-description"
                                     value="{{ isset($product) && $product->productDescription ? $product->productDescription->pics_description : '' }}"></my-tiny-mce-editor>
                </div>
            </div>
        </div>
    @endslot

    @slot('seo')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="page_title"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Product Page Title')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        {{ Form::text('page_title', null, ['placeholder' => __('Product Page Title'), 'class' => 'form-control', 'id' => 'page_title']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_keywords"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Keywords')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        {{ Form::text('meta_keywords', null, ['placeholder' => __('Meta Keywords'), 'class' => 'form-control', 'id' => 'meta_keywords']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_description"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Description')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        {{ Form::textarea('meta_description', null, ['rows' => 3, 'placeholder' => __('Meta Description'), 'class' => 'form-control', 'id' => 'meta_description']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="pics_page_title"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Images Page Title')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        {{ Form::text('pics_page_title', null, ['placeholder' => __('Images Page Title'), 'class' => 'form-control', 'id' => 'pics_page_title']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="pics_meta_keywords"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Images Page Meta Keywords')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        {{ Form::text('pics_meta_keywords', null, ['placeholder' => __('Images Page Meta Keywords'), 'class' => 'form-control', 'id' => 'pics_meta_keywords']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="pics_meta_description"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Images Page Meta Description')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        {{ Form::textarea('pics_meta_description', null, ['rows' => 3, 'placeholder' => __('Images Page Meta Description'), 'class' => 'form-control', 'id' => 'pics_meta_description']) }}
                    </div>
                </div>
            </div>
        </div>
    @endslot

    @slot('pics')
        <upload-file :fileable_id="{{ isset($product) ? $product->id : null }}"
                     fileable_type="product"
                     :files="{{ isset($product) ? $product->images : [] }}"></upload-file>
    @endslot

@endcomponent


