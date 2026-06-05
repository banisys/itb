@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
        ['name' => 'seo', 'label' => __('SEO')],
        //['name' => 'module_assignment', 'label' => __('Module Assignment')],
        //['name' => 'banner_assignment', 'label' => __('Banner Assignment')],
    ]
])

    @slot('details')
        <div class="row">

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="label" class="col-sm-4 col-form-label"><strong>@lang('Page Label')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('label', null, ['placeholder' => __('Page Label'), 'class' => 'form-control', 'id' => 'label']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title" class="col-sm-4 col-form-label"><strong>@lang('Page Title')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('title', null, ['placeholder' => __('Page Title'), 'class' => 'form-control', 'id' => 'title']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="css_class"
                           class="col-sm-4 col-form-label"><strong>@lang('CSS Class')
                        </strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('css_class', null, ['placeholder' => __('CSS Class'), 'class' => 'form-control en', 'id' => 'css_class']) }}
                    </div>
                </div>
            </div>

            @can('status', 'App\Models\Page')
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="active" class="col-sm-4 col-form-label"><strong>@lang('Status')</strong></label>
                        <div class="col-sm-8">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="custom-control custom-radio">
                                        {{ Form::radio('status', 'p', null, ['id' => 'published', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('published', __('Published'), ['class' => 'custom-control-label text-success']) }}
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="custom-control custom-radio">
                                        {{ Form::radio('status', 'u', null, ['id' => 'unpublished', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('unpublished', __('Unpublished'), ['class' => 'custom-control-label text-danger']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="description"
                           class="col-12 col-form-label"><strong>@lang('Description')</strong></label>
                    <my-tiny-mce-editor name="description" class="col-12" id="description"
                                     value="{{ isset($page) ? $page->description : '' }}"></my-tiny-mce-editor>
                </div>
            </div>

        </div>
    @endslot

    @slot('seo')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="page_title"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Browser Title')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#page_title" :count="{{ \App\Models\Setting::get('title.length') }}"></my-char-counter>
                        {{ Form::text('page_title', null, ['placeholder' => __('Browser Title'), 'class' => 'form-control', 'id' => 'page_title']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_keywords"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Keywords')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#meta_keywords" :count="{{ \App\Models\Setting::get('keywords.length') }}"></my-char-counter>
                        {{ Form::text('meta_keywords', null, ['placeholder' => __('Meta Keywords'), 'class' => 'form-control', 'id' => 'meta_keywords']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_description"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Description')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#meta_description" :count="{{ \App\Models\Setting::get('description.length') }}"></my-char-counter>
                        {{ Form::textarea('meta_description', null, ['rows' => 3, 'placeholder' => __('Meta Description'), 'class' => 'form-control', 'id' => 'meta_description']) }}
                    </div>
                </div>
            </div>
        </div>
    @endslot

    @slot('module_assignment')
        <div class="row">

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title"
                           class="col-xl-2 col-lg-2 col-md-4 col-sm-12 col-12 col-form-label">
                        <strong>@lang('Select modules')</strong></label>
                    <div class="col-xl-10 col-lg-10 col-md-8 col-sm-12 col-12">

                    </div>
                </div>
            </div>

        </div>
    @endslot

    @slot('banner_assignment')
        <div class="row">

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title"
                           class="col-xl-2 col-lg-2 col-md-4 col-sm-12 col-12 col-form-label">
                        <strong>@lang('Select banners')</strong></label>
                    <div class="col-xl-10 col-lg-10 col-md-8 col-sm-12 col-12">

                    </div>
                </div>
            </div>

        </div>
    @endslot

@endcomponent
