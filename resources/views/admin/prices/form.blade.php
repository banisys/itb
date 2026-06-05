@component('layouts.components.messages') @endcomponent

@php
    $tabs = [['name' => 'details', 'label' => __('Details'), 'active' => true]];

    if ($user->can('_list', 'App\Violation')) {
        $tabs[] = ['name' => 'violations', 'label' =>
            __('Violations') . ' ' .
            (isset($price) && $price->num_violations ? '<span class="badge badge-pill badge-danger">' . $price->num_violations . '</span>' : ''),
            'onclick' => '$root.run(\'priceViolationsList.refresh\')'
        ];
    }
@endphp

@component('layouts.components.tab', [
    'tabs' => $tabs
])

    @slot('details')

        <input type="hidden" name="product_id" value="{{ $product->id }}"/>

        <div class="form-row">
            {{-- price --}}
            <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <label for="amount"><strong>@lang('Price (Rial)') <span
                                class="text-danger">*</span></strong></label>
                <my-money-input id="amount" name="amount" class="form-control"
                                value="{{ $val('amount') }}"></my-money-input>
                @if ($errors->has('amount'))
                    <span class="text-danger">@lang($errors->first('amount'))</span>
                @endif
            </div>

            {{-- guaranty_id --}}
            <div class="form-group col-xl-4 col-lg-4 col-md-7 col-sm-12 col-12">
                <label for="guaranty_id"><strong>@lang('Guaranty')</strong></label>
                <select id="guaranty_id" name="guaranty_id" class="form-control">
                    <option>@lang('Select from the list')</option>
                    @foreach($allguaranties as $guaranty)
                        <option value="{{ $guaranty->id }}" {{ ($val('guaranty_id') == $guaranty->id) ? 'selected' : '' }}>{{ $guaranty->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- guaranty_duration --}}
            <div class="form-group col-xl-2 col-lg-2 col-md-5 col-sm-12 col-12">
                <label for="guaranty_duration"><strong>@lang('Guaranty Duration (Month)')</strong></label>
                <input type="number" class="form-control" id="guaranty_duration" name="guaranty_duration"
                       value="{{ $val('guaranty_duration') }}"/>
            </div>
        </div>


        <div class="form-row">
            {{-- status --}}
            @can('status', 'App\Models\Price')
                @php
                    $disabled = $val('status', 'u') === 's' ? 'disabled' : '';
                @endphp
                <fieldset class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <legend class="col-form-label col-xl-3 col-lg-3 col-md-3 col-sm-2 col-12 pt-0">
                            <strong>@lang('Price Status')</strong></legend>
                        <div class="col-xl-9 col-lg-9 col-md-9 col-sm-10 col-12">
                            <div class="custom-control custom-radio">
                                <input type="radio" id="status-p" name="status" {{ ($val('status', 'u') === 'p') ? 'checked' : '' }}
                                class="custom-control-input" {{ $disabled }} value="p"/>
                                <label class="custom-control-label" for="status-p">@lang('Published')</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="status-u" name="status" {{ ($val('status', 'u') === 'u') ? 'checked' : '' }}
                                class="custom-control-input" {{ $disabled }} value="u"/>
                                <label class="custom-control-label" for="status-u">@lang('Unpublished')</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="status-s" name="status" {{ ($val('status', 'u') === 's') ? 'checked' : '' }}
                                class="custom-control-input" {{ $disabled }} value="s"/>
                                <label class="custom-control-label" for="status-s">
                                    @lang('Suspend')
                                    @if ($val('status', 'u') === 's')
                                        @lang('Until') <span class="en" dir="ltr">{{ $val('suspend_end_at') }}</span>
                                    @endif
                                </label>
                            </div>
                        </div>
                    </div>
                </fieldset>
            @endcan

            {{-- bot_status --}}
            @can('status-bot', 'App\Models\Price')
                <fieldset class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="row">
                        <legend class="col-form-label col-xl-3 col-lg-3 col-md-3 col-sm-2 col-12 pt-0">
                            <strong>@lang('Robot Link Status')</strong></legend>
                        <div class="col-xl-9 col-lg-9 col-md-9 col-sm-10 col-12">
                            <div class="custom-control custom-radio">
                                <input type="radio" id="bot_status-a" name="bot_status"
                                       {{ ($val('bot_status', 'p') === 'a') ? 'checked' : '' }}
                                       class="custom-control-input" value="a"/>
                                <label class="custom-control-label" for="bot_status-a">@lang('Approved')</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="bot_status-r" name="bot_status"
                                       {{ ($val('bot_status', 'p') === 'r') ? 'checked' : '' }}
                                       class="custom-control-input" value="r"/>
                                <label class="custom-control-label" for="bot_status-r">@lang('Rejected')</label>
                            </div>
                            <div class="custom-control custom-radio">
                                <input type="radio" id="bot_status-p" name="bot_status"
                                       {{ ($val('bot_status', 'p') === 'p') ? 'checked' : '' }}
                                       class="custom-control-input" value="p"/>
                                <label class="custom-control-label" for="bot_status-p">@lang('Pending')</label>
                            </div>
                        </div>
                    </div>
                </fieldset>
            @endcan
        </div>


        {{-- description --}}
        <div class="form-group">
            <label for="description"><strong>@lang('Description')</strong></label>
            <textarea class="form-control" id="description" name="description">{{ $val('description', '') }}</textarea>
        </div>

        {{-- url
        <div class="form-group">
            <label for="url"><strong>@lang('Product Link')</strong></label>
            <input type="url" class="form-control en" id="url" name="url" placeholder="https://"
                   value="{{ $val('url') }}"/>
        </div>
        --}}


        {{-- bot_url --}}
        <div class="form-group">
            <label for="bot_url"><strong>@lang('Robot Link')</strong></label>
            <input type="url" class="form-control en" id="bot_url" name="bot_url" placeholder="https://"
                   value="{{ $val('bot_url') }}"/>
        </div>











        {{--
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
        @endif
        --}}

    @endslot

    @slot('violations')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($price))
                    <admin-prices-violations-list
                            :price-id="{{ $price->id }}"
                            :user="{{ json_encode($user) }}">
                    </admin-prices-violations-list>
                @else
                    <div class="alert alert-info">
                        @lang('No violations found!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

    {{--
    @slot('price_info')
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
                        {{ Form::number('guaranty_duration', null, ['min' => 0, 'placeholder' => __('Guaranty Duration (Month)'), 'class' => 'form-control', 'id' => 'guaranty_duration']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="amount"
                           class="col-sm-4 col-form-label"><strong>@lang('Price (Rial)') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <my-money-input id="amount" name="amount" class="form-control" placeholder="@lang('Price (Rial)')" value="{{ isset($price) ? $price->amount : 1 }}"></my-money-input>
                        @if ($errors->has('amount'))
                            <span class="text-danger">@lang($errors->first('amount'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="status"
                           class="col-sm-4 col-form-label"><strong>@lang('Price Status') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <div>
                            {{ Form::label('published', __('Published'), []) }}
                            {{ Form::radio('status', 'p', null, ['id' => 'published']) }}
                            {{ Form::label('unpublished', __('Unpublished'), []) }}
                            {{ Form::radio('status', 'u', null, ['id' => 'unpublished']) }}
                        </div>
                        @if ($errors->has('status'))
                            <span class="text-danger">@lang($errors->first('status'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="description"
                           class="col-sm-4 col-form-label"><strong>@lang('Description')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::textArea('description', null, ['placeholder' => __('Description'), 'class' => 'form-control', 'id' => 'description', 'rows' => 3]) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="bot_status"
                           class="col-sm-4 col-form-label"><strong>@lang('Robot Link Status')</strong></label>
                    <div class="col-sm-8">
                        <div>
                            {{ Form::label('approved', __('Approved'), []) }}
                            {{ Form::radio('bot_status', 'a', null, ['id' => 'approved']) }}
                            {{ Form::label('rejected', __('Rejected'), []) }}
                            {{ Form::radio('bot_status', 'r', null, ['id' => 'rejected']) }}
                            {{ Form::label('pending', __('Pending'), []) }}
                            {{ Form::radio('bot_status', 'p', null, ['id' => 'pending']) }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="url"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Product Link')</strong></label>
                    <div class="col-xl-10 col-sm-8">
                        {{ Form::text('url', null, ['placeholder' => __('Product Link'), 'class' => 'form-control en', 'id' => 'url']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="bot_url"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Robot Link')</strong></label>
                    <div class="col-xl-10 col-sm-8">
                        {{ Form::text('bot_url', null, ['placeholder' => __('Robot Link'), 'class' => 'form-control en', 'id' => 'bot_url']) }}
                    </div>
                </div>
            </div>

        </div>
    @endslot
    --}}

@endcomponent



