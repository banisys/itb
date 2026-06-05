@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'product_info', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('product_info')
        <fieldset>
            <legend>@lang('Product Details') <span class="text-danger">*</span></legend>

            @if (isset($product))
                <div class="row">
                    <div class="col-12">
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><strong>@lang('Product Name')</strong></label>
                            <div class="col-sm-10">
                                <input type="hidden" name="product_id" value="{{ $product->id }}"/>
                                {{ Form::text('product_name', $product->name, ['disabled' => true,'placeholder' => __('Product Name'), 'class' => 'form-control', 'id' => 'product_name']) }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><strong>@lang('Category')</strong></label>
                            <div class="col-sm-10">
                                {{ Form::text('category', $product->category->parent->name . ' > ' . $product->category->name, ['disabled' => true,'placeholder' => __('Category'), 'class' => 'form-control', 'id' => 'category']) }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><strong>@lang('Brand Name')</strong></label>
                            <div class="col-sm-10">
                                {{ Form::text('brand', $product->brand->name , ['disabled' => true,'placeholder' => __('Brand Name'), 'class' => 'form-control', 'id' => 'brand']) }}
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <my-product-select
                        :all-categories="{{ $allcategories }}"
                        :all-subcategories="{{ $allsubcategories }}"
                        :all-brands="{{ $allbrands }}"
                >
                </my-product-select>
            @endif
        </fieldset>

        <fieldset>
            <legend>@lang('Pricing')</legend>

            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="guaranty_id"
                               class="col-sm-4 col-form-label"><strong>@lang('Guaranty')</strong></label>
                        <div class="col-sm-8">
                            {{ Form::select('guaranty_id', $guaranties, null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'guaranty_id']) }}
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="guaranty_duration"
                               class="col-sm-4 col-form-label"><strong>@lang('Guaranty Duration (Month)')</strong></label>
                        <div class="col-sm-8">
                            {{ Form::number('guaranty_duration', isset($price) ? $price->guaranty_duration : 0, ['min' => 0, 'max' => 120, 'placeholder' => __('Guaranty Duration (Month)'), 'class' => 'form-control', 'id' => 'guaranty_duration']) }}
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="amount"
                               class="col-sm-4 col-form-label"><strong>@lang('Price (Rial)') <span
                                        class="text-danger">*</span></strong></label>
                        <div class="col-sm-8">
                            <my-money-input id="amount" name="amount" class="form-control" placeholder="@lang('Price (Rial)')" value="{{ isset($price) ? $price->amount : '' }}"></my-money-input>
                            @if ($errors->has('amount'))
                                <span class="text-danger">@lang($errors->first('amount'))</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="status"
                               class="col-sm-4 col-form-label"><strong>@lang('Status') <span
                                        class="text-danger">*</span></strong></label>
                        <div class="col-sm-8">
                            <div>
                                {{ Form::label('published', __('Published'), []) }}
                                {{ Form::radio('status', 'p', (isset($price) ? $price->status == 'p' : true), ['id' => 'published']) }}
                                {{ Form::label('unpublished', __('Unpublished'), []) }}
                                {{ Form::radio('status', 'u', null, ['id' => 'unpublished']) }}
                            </div>
                            @if ($errors->has('status'))
                                <span class="text-danger">@lang($errors->first('status'))</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="description"
                               class="col-xl-2 col-sm-4 col-form-label">
                            <strong>@lang('Description')</strong>
                            @lang('(Only persian characters accepts!)')
                        </label>
                        <div class="col-xl-10 col-sm-8">
                            <my-char-counter el="#description" :count="99"></my-char-counter>
                            {{ Form::textArea('description', null, ['placeholder' => __('Description'), 'class' => 'form-control', 'id' => 'description', 'rows' => 3]) }}
                        </div>
                    </div>
                </div>

                {{--
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="url"
                               class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Product Link')</strong></label>
                        <div class="col-xl-10 col-sm-8">
                            {{ Form::url('url', null, ['placeholder' => __('http://'), 'class' => 'form-control en', 'id' => 'url']) }}
                        </div>
                    </div>
                </div>
                --}}



                @if ($canEditBotUrl)
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="alert alert-info">
                            @lang('If you change robot link, must wait for approving.')
                        </div>
                    </div>
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="bot_url"
                               class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Robot Link')</strong>
                        </label>
                        <div class="col-xl-10 col-sm-8">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    @if (isset($price))
                                        @if ($price->bot_status == 'r')
                                            <span class="input-group-text bg-danger text-white"
                                                  title="@lang('Rejected')">
                                            <i class="fa fa-times-circle"></i>
                                        </span>
                                        @elseif ($price->bot_status == 'a')
                                            <span class="input-group-text bg-success text-white"
                                                  title="@lang('Approved')">
                                            <i class="fa fa-check-circle"></i>
                                        </span>
                                        @else
                                            <span class="input-group-text bg-warning text-black"
                                                  title="@lang('Pending')">
                                            <i class="fa fa-clock-o"></i>
                                            </span>
                                        @endif
                                    @else
                                        <span class="input-group-text bg-warning text-black"
                                              title="@lang('Pending')">
                                            <i class="fa fa-clock-o"></i>
                                            </span>
                                    @endif
                                </div>
                                {{ Form::url('bot_url', null, ['placeholder' => __('http://'), 'class' => 'form-control en', 'id' => 'bot_url']) }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif

            </div>

        </fieldset>
    @endslot

@endcomponent



