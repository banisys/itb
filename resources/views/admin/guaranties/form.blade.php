@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details') . ' *', 'active' => true],
        ['name' => 'seo', 'label' => __('SEO')],
        ['name' => 'images', 'label' => __('Images')],
    ]
])

    @slot('details')
        <div class="row">

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name" class="col-sm-4 col-form-label"><strong>@lang('Guaranty Name')
                            <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('name', null, ['placeholder' => __('Guaranty Name'), 'class' => 'form-control', 'id' => 'name']) }}
                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="company_name" class="col-sm-4 col-form-label"><strong>@lang('Company Name')
                        </strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('company_name', null, ['placeholder' => __('Company Name'), 'class' => 'form-control', 'id' => 'company_name']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="alias" class="col-sm-4 col-form-label"><strong>نام مستعار</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('alias', null, ['placeholder' => __('نام مستعار'), 'class' => 'form-control', 'id' => 'alias']) }}
                    </div>
                </div>
            </div>

            @can('status', 'App\Guaranty')
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="active" class="col-sm-4 col-form-label"><strong>@lang('Status')</strong></label>
                        <div class="col-sm-8">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="custom-control custom-radio">
                                        {{ Form::radio('status', 'p', null, ['id' => 'published', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('published', __('Published'), ['class' => 'custom-control-label text-success']) }}
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="custom-control custom-radio">
                                        {{ Form::radio('status', 'u', null, ['id' => 'unpublished', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('unpublished', __('Unpublished'), ['class' => 'custom-control-label text-danger']) }}
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="custom-control custom-radio">
                                        {{ Form::radio('status', 'a', null, ['id' => 'archive', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('archive', __('archive'), ['class' => 'custom-control-label text-grey']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="website"
                           class="col-sm-4 col-form-label"><strong>@lang('Website')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('website', null, ['placeholder' => __('Website'), 'class' => 'form-control', 'id' => 'website']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="tel"
                           class="col-sm-4 col-form-label"><strong>@lang('TEL')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('tel', null, ['placeholder' => __('TEL'), 'class' => 'form-control', 'id' => 'tel']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="fax"
                           class="col-sm-4 col-form-label"><strong>@lang('Fax')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('fax', null, ['placeholder' => __('Fax'), 'class' => 'form-control', 'id' => 'fax']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="email" class="col-sm-4 col-form-label"><strong>@lang('Email')
                        </strong></label>
                    <div class="col-sm-8">
                        {{ Form::email('email', null, ['placeholder' => __('Email'), 'class' => 'form-control', 'id' => 'email']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="score" class="col-sm-4 col-form-label"><strong>@lang('Score')
                        </strong></label>
                    <div class="col-sm-8">
                        {{ Form::number('score', null, ['min' => 1, 'max' => 7, 'placeholder' => __('Score'), 'class' => 'form-control', 'id' => 'score']) }}
                        @if ($errors->has('score'))
                            <span class="text-danger">@lang($errors->first('score'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="fax"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Address')</strong></label>
                    <div class="col-xl-10 col-sm-8">
                        {{ Form::textArea('address', null, ['placeholder' => __('Address'), 'class' => 'form-control', 'id' => 'address', 'rows' => 3]) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="description"
                           class="col-12 col-form-label"><strong>@lang('Description')</strong></label>
                    <my-tiny-mce-editor name="description" class="col-12" id="description"
                                        value="{{ isset($guaranty) ? $guaranty->description : '' }}"></my-tiny-mce-editor>
                </div>
            </div>

        </div>
    @endslot

    @slot('seo')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="page_title"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Page Title')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#page_title" :count="{{ \App\Models\Setting::get('title.length') }}"></my-char-counter>
                        {{ Form::text('page_title', null, ['placeholder' => __('Page Title'), 'class' => 'form-control', 'id' => 'page_title']) }}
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

    @slot('images')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($guaranty))

                    <admin-file-list
                            count="1"
                            fileable-type="guaranty"
                            fileable-id="{{ $guaranty->id }}"
                            :user="{{ json_encode($user) }}"
                    >
                    </admin-file-list>

                @else
                    <div class="alert alert-info">
                        @lang('For uploading image, please first save guaranty!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

@endcomponent