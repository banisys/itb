@component('layouts.components.messages') @endcomponent
@php
    $tabs = [
        ['name' => 'details', 'label' => __('Details') . ' *', 'active' => true],
        ['name' => 'brands', 'label' => __('Brands')],
        ['name' => 'seo', 'label' => __('SEO')],
    ];

    if ($user->can('_list', 'App\Models\GCfield')) {
        $tabs[] = ['name' => 'g_cfields', 'label' => 'اتریبیوت ها'];
    }

    if ($user->can('_list', 'App\Models\Faq')) {
        $tabs[] = ['name' => 'faqs', 'label' => __('FAQ'), 'onclick' => '$root.run(\'faqslist.load\')'];
    }
@endphp
@component('layouts.components.tab', ['tabs' => $tabs])

    @slot('details')
        <div class="row">
            <!-- name -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name" class="col-sm-4 col-form-label"><strong>@lang('Title') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="name" id="name" placeholder="@lang('Title')" class="form-control"
                               value="{{ $val('name') }}"/>
                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- parent_id -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="parent_id" class="col-sm-4 col-form-label"><strong>@lang('Parent')</strong></label>
                    <div class="col-sm-8">
                        <select name="parent_id" id="parent_id" class="form-control" value="{{ $val('parent_id') }}">
                            <option value="">@lang('Select from list')</option>
                            <?php $traverse = function ($items, $index = 0) use (&$traverse, $val) { ?>
                            <?php foreach ($items as $item) : ?>
                            <option class="l-{{ $index }}"
                                    value="{{ $item->id }}" {{ ($val('parent_id') == $item->id) ? 'selected' : '' }} {{ $item->id === $val('id') ? 'disabled' : ''}}><?php for ($i = 0; $i < $index * 4; $i++) : ?>
                                &nbsp;<?php endfor; ?>{{ $item->name }}</option>

                            {{ $traverse($item->children, $index + 1) }}
                            <?php endforeach; ?>
                            <?php }; ?>
                            {{ $traverse($allparents) }}
                        </select>
                    </div>
                </div>
            </div>

            <!-- alias -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="alias" class="col-sm-4 col-form-label"><strong>نام مستعار فارسی <span
                                class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="alias" id="alias" placeholder="نام مستعار فارسی" class="form-control"
                               value="{{ $val('alias') }}" {{ isset($category) ? 'disabled' : '' }} />

                        @if ($errors->has('alias'))
                            <span class="text-danger">
                                @lang($errors->first('alias'))
                            </span>
                        @endif
                    </div>
                </div>
            </div>


            <!-- slug -->

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="slug" class="col-sm-4 col-form-label"
                           title="کاراکترهای مجاز: حروف کوچک انگلیسی، عدد و دش"><strong>نام مستعار انگیسی
                            <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="slug" id="slug" placeholder="نام مستعار انگیسی" class="form-control"
                               value="{{ $val('slug') }}" {{ isset($category) ? 'disabled' : '' }} />

                        @if ($errors->has('slug'))
                            <span class="text-danger">
                                @lang($errors->first('slug'))
                                (کاراکترهای مجاز: حروف کوچک انگلیسی، عدد و دش)
                            </span>
                        @endif
                    </div>
                </div>
            </div>


            <!-- nickname_1 -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="nickname_1" class="col-sm-4 col-form-label"><strong>@lang('Nickname 1')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="nickname_1" id="nickname_1" placeholder="@lang('Nickname 1')" class="form-control"
                               value="{{ $val('nickname_1') }}"/>
                    </div>
                </div>
            </div>

            <!-- nickname_2 -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="nickname_2" class="col-sm-4 col-form-label"><strong>@lang('Nickname 2')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="nickname_2" id="nickname_2" placeholder="@lang('Nickname 2')" class="form-control"
                               value="{{ $val('nickname_2') }}"/>
                    </div>
                </div>
            </div>

            <!-- nickname_3 -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="nickname_3" class="col-sm-4 col-form-label"><strong>نام دیگر 3 (انگلیسی)</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="nickname_3" id="nickname_3" placeholder="نام دیگر 3 (انگلیسی)" class="form-control"
                               value="{{ $val('nickname_3') }}"/>
                    </div>
                </div>
            </div>


            <!-- ordering -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="ordering" class="col-sm-4 col-form-label"><strong>@lang('Ordering') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="number" name="ordering" id="ordering" placeholder="@lang('Ordering')" min="0"
                               class="form-control" value="{{ $val('ordering', 0) }}"/>
                        @if ($errors->has('ordering'))
                            <span class="text-danger">@lang($errors->first('ordering'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- status -->
            @can('status', 'App\Category')
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="status" class="col-sm-4 col-form-label"><strong>@lang('Status') <span
                                        class="text-danger">*</span></strong></label>
                        <div class="col-sm-8">
                            <div class="row no-gutters">
                                <div class="col-sm-6">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" name="status" id="status-p" value="p"
                                               class="custom-control-input" {{ ($val('status', 'u') == 'p') ? 'checked' : '' }} />
                                        <label for="status-p" class="custom-control-label">@lang('Published')</label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" name="status" id="status-u" value="u"
                                               class="custom-control-input" {{ ($val('status', 'u') == 'u') ? 'checked' : '' }} />
                                        <label for="status-u" class="custom-control-label">@lang('Unpublished')</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

            <!-- Purchase Guide Link -->
            @if(!isset($category) || !is_null($category->parent_id))
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="purchase_guide_link" class="col-sm-4 col-form-label">
                            <strong>لینک راهنمای خرید</strong>
                        </label>
                        <div class="col-sm-8">
                            <input type="url"
                                   name="purchase_guide_link"
                                   id="purchase_guide_link"
                                   placeholder="لینک راهنمای خرید"
                                   class="form-control ltr"
                                   value="{{ $val('purchase_guide_link') }}"/>
                        </div>
                    </div>
                </div>
            @endif

            <!-- description -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="description"
                           class="col-12 col-form-label"><strong>@lang('Description')</strong></label>
                    <my-tiny-mce-editor name="description" class="col-12"
                            id="description"
                            value="{{ isset($category) ? $category->description : '' }}">
                    </my-tiny-mce-editor>
                </div>
            </div>

        </div>
    @endslot
    @slot('g_cfields')
        @if (isset($category))
            @if ($category->parent_id)
                <admin-category-g-cfields-list
                        :category-id="{{ $category->id }}"
                        :u-n-a-s="{{ $category->showing_group_base_filters }}"
                        :user="{{ json_encode($user) }}">
                </admin-category-g-cfields-list>
            @else
                <div class="alert alert-info">
                    به کتگوری اصلی نمی توان اتریبیوت اختصاص داد!
                </div>
            @endif
        @else
            <div class="alert alert-info">
                @lang('For adding cfields, please first save category!')
            </div>
        @endif
    @endslot
    @slot('brands')
        <div class="row">

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="brands"
                           class="col-xl-2 col-lg-2 col-md-4 col-sm-12 col-12 col-form-label">
                        <strong>@lang('Select brands')</strong></label>
                    <div class="col-xl-10 col-lg-10 col-md-8 col-sm-12 col-12">
                        <my-multi-select
                                :disabled="{{ empty($val('brands')) ? 0 : 1 }}"
                                item-label="name"
                                id="brands"
                                :selected="{{ $val('brands') ? json_encode($val('brands')) : json_encode([]) }}"
                                name="brands[]"
                                :options="{{ $allbrands }}">
                        </my-multi-select>
                    </div>
                </div>
            </div>

        </div>
    @endslot
    @slot('seo')
        <div class="row">

            <!-- page_title -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="page_title"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Browser Title')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#page_title"
                                         :count="{{ \App\Models\Setting::get('title.length') }}"></my-char-counter>
                        <input type="text" name="page_title" id="page_title" placeholder="@lang('Browser Title')"
                               class="form-control" value="{{ $val('page_title') }}"/>
                    </div>
                </div>
            </div>

            <!-- meta_keywords -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_keywords"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Keywords')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#meta_keywords"
                                         :count="{{ \App\Models\Setting::get('keywords.length') }}"></my-char-counter>
                        <input type="text" name="meta_keywords" id="meta_keywords" placeholder="@lang('Meta Keywords')"
                               class="form-control" value="{{ $val('meta_keywords') }}"/>
                    </div>
                </div>
            </div>

            <!-- meta_description -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_description"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Description')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#meta_description"
                                         :count="{{ \App\Models\Setting::get('description.length') }}"></my-char-counter>
                        <textarea name="meta_description" id="meta_description" class="form-control" rows="3"
                                  placeholder="@lang('Meta Description')">{{ $val('meta_description') }}</textarea>
                    </div>
                </div>
            </div>

        </div>
    @endslot
    @slot('faqs')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($category))

                    <admin-categories-faqs-list
                        :category-id="{{ $category->id }}"
                        :user="{{ json_encode($user) }}">
                    </admin-categories-faqs-list>

                @else
                    <div class="alert alert-info">
                        @lang('First save the category!')
                    </div>
                @endif
            </div>
        </div>
    @endslot
@endcomponent

