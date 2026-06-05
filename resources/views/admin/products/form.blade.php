@component('layouts.components.messages') @endcomponent

@php
    $tabs = [
            ['name' => 'details', 'label' => __('Details') . ' *','active' => true],
            ['name' => 'description', 'label' => __('Description')],
            ['name' => 'g_cfields', 'label' => 'اتریبیوت ها'],
            //['name' => 'cfields', 'label' => __('Custom Fields')],
            ['name' => 'images', 'label' => __('Images')],
            ['name' => 'adv_dis', 'label' => 'نقاط ضعف و قوت'],
    ];

       if ($user->can('_list', 'App\Faq')) {
          $tabs[] = ['name' => 'faqs', 'label' => __('FAQ'), 'onclick' => '$root.run(\'faqslist.load\')'];
      }

       $tabs[] =  ['name' => 'variables', 'label' => 'متغیر ها'];
       $tabs[] =  ['name' => 'sellers', 'label' => __('Sellers'), 'onclick' => '$root.run(\'sellerslist.load\')'];
@endphp

@component('layouts.components.tab', ['tabs' => $tabs])
    @slot('adv_dis')
        @if (isset($product))
            <admin-product-pros-and-cons
                    :product-id="{{ $product->id }}"
            />
        @else
            <div class="alert alert-info">
                @lang('برای وارد کردن نقاط قوت و ضعف ابتدا کالا را ذخیره کنید!')
            </div>
        @endif
    @endslot

    @slot('variables')
        @if(isset($product))
            @foreach($product -> variableGroups as $variableGroup)
                <admin-product-variable
                        :id="{{$product->id}}"
                        :group="{{json_encode($variableGroup)}}"
                        :values="{{json_encode($variableGroup->variables()->with(['product' => function($q){$q->select('id','name');}])->get())}}"
                />
            @endforeach
        @else
            <div class="alert alert-info">
                برای بررسی  متغیر های مرتبط ابتدا کالا را ذخیره کنید!
            </div>
        @endif
    @endslot


    @slot('details')
        <div class="row">

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name" class="col-sm-4 col-form-label"><strong>@lang('Product Name')
                            <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <my-char-counter el="#name" :count="52"></my-char-counter>
                        {{ Form::text('name', null, ['placeholder' => __('Product Name'), 'class' => 'form-control', 'id' => 'name']) }}
                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title" class="col-sm-4 col-form-label"><strong>@lang('Product Title')
                        </strong></label>
                    <div class="col-sm-8">
                        <my-char-counter el="#title" :count="60"></my-char-counter>
                        {{ Form::text('title', null, ['placeholder' => __('Product Title'), 'class' => 'form-control', 'id' => 'title']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <my-select-category-brand
                        :allbrands="{{ $allbrands }}"
                        :allcategories="{{ $allcategories }}"
                        category_id="{{ isset($product) ? $product->category_id : '' }}"
                        brand_id="{{ isset($product) ? $product->brand_id : '' }}"
                >
                </my-select-category-brand>
            </div>

            @can('status', 'App\Product')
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

            {{-- part_number --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="part_number" class="col-sm-4 col-form-label en"><strong>Part NO.
                        </strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('part_number', null, ['placeholder' => 'Part NO.', 'class' => 'form-control en text-center', 'id' => 'part_number']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                {{-- source_link --}}
                <div class="form-group row">
                    <label for="source_link" class="col-sm-2 col-form-label"><strong>لینک منبع</strong></label>
                    <div class="col-sm-10">
                        <input type="url" class="form-control en" id="source_link" name="source_link"
                               placeholder="https://"
                               value="{{ $val('source_link') }}"/>
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <hr/>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="creator" class="col-sm-4 col-form-label"><strong>@lang('Creator')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="creator" id="creator" class="form-control" disabled
                               value="{{ isset($product) ? $product->creator->name : '' }}"/>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="updater" class="col-sm-4 col-form-label"><strong>@lang('Updater')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" name="updater" id="updater" class="form-control" disabled
                               value="{{ isset($product) ? $product->updater->name : '' }}"/>
                    </div>
                </div>
            </div>

            {{-- user_id --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="user_id" class="col-sm-4 col-form-label"><strong>@lang('Created for') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <seller-by-id-input
                                :disabled="{{ ($user->can('seller-change', 'App\Product') || !isset($seller) || (isset($product) && $product->archives->count())) ? 0 : 1 }}"
                                id="seller_id"
                                :seller="{{ isset($seller) ? json_encode($seller) : json_encode(null) }}"
                                name="seller_id">
                        </seller-by-id-input>
                    </div>
                </div>
            </div>

            {{--complete_seller_product --}}
            @if ($canCompleteSellerProduct)
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="complete_seller_product"
                                   name="complete_seller_product"/>
                            <label class="custom-control-label" for="complete_seller_product">
                                @lang('Complete Seller Product?')
                            </label>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    @endslot

    @slot('description')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="p-description"
                           class="col-12 col-form-label"><strong>@lang('Product Description')</strong></label>
                    <my-tiny-mce-editor
                            :frontend-link="{{ isset($product) ? json_encode(['url' => $product->link, 'title' => $product->name]) : json_encode(null) }}"
                            name="description" class="col-12" id="p-description"
                            value="{{ isset($product) && $product->productDescription ? $product->productDescription->description : '' }}">
                    </my-tiny-mce-editor>
               
                </div>
            </div>


            @can('status', 'App\Product')
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <hr/>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="robots"
                                   name="robots" {{ isset($product) ? ($product->robots === 'index, follow' ? 'checked="checked"' : '') : '' }} />
                            <label class="custom-control-label" for="robots">
                                @lang('Allow search engines to index this product.')
                            </label>
                        </div>
                    </div>
                    <hr/>
                </div>
            @endif

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="page_title"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Product Page Title')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#page_title"
                                         :count="{{ \App\Models\Setting::get('title.length', 67) }}"></my-char-counter>
                        {{ Form::text('page_title', null, ['class' => 'form-control', 'id' => 'page_title']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_description"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Description')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#meta_description"
                                         :count="{{ \App\Models\Setting::get('description.length', 156) }}"></my-char-counter>
                        {{ Form::textarea('meta_description', null, ['rows' => 3, 'class' => 'form-control', 'id' => 'meta_description']) }}
                    </div>
                </div>
            </div>

        </div>
    @endslot

    @slot('g_cfields')
        @if (isset($product))
            <admin-product-g-cfields-list :product-id="{{ $product->id }}" :category-id="{{ $product->category_id }}"
                                          :user="{{ json_encode($user) }}"></admin-product-g-cfields-list>
        @else
            <div class="alert alert-info">
                @lang('For view and edit custom fields, please first set category and brand and save product!')
            </div>
        @endif
    @endslot

    @slot('images')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($product))

                    <admin-file-list
                            fileable-type="product"
                            fileable-id="{{ $product->id }}"
                            :user="{{ json_encode($user) }}"
                    >
                    </admin-file-list>

                @else
                    <div class="alert alert-info">
                        @lang('For uploading image, please first set category and brand and save product!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

    @slot('sellers')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($product))

                    <admin-products-prices-list
                            :product="{{ $product }}"
                            :product-id="{{ $product->id }}"
                            :user="{{ json_encode($user) }}">
                    </admin-products-prices-list>

                @else
                    <div class="alert alert-info">
                        ابتدا کالا را ذخیره کنید!
                    </div>
                @endif
            </div>
        </div>
    @endslot

    @slot('faqs')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($product))

                    <admin-products-faqs-list
                            :product-id="{{ $product->id }}"
                            :user="{{ json_encode($user) }}">
                    </admin-products-faqs-list>

                @else
                    <div class="alert alert-info">
                        @lang('First save the product!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

@endcomponent
