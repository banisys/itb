@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')
        <div class="row">

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name" class="col-sm-4 col-form-label"><strong>@lang('Bank Name')
                            *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('name', null, ['placeholder' => __('Bank Name'), 'class' => 'form-control', 'id' => 'name']) }}
                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="owner"
                           class="col-sm-4 col-form-label"><strong>@lang('Account Owner Name')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('owner', null, ['placeholder' => __('Account Owner Name'), 'class' => 'form-control', 'id' => 'owner']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="account_no"
                           class="col-sm-4 col-form-label"><strong>@lang('Account Number')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('account_no', null, ['placeholder' => __('Account Number'), 'class' => 'form-control', 'id' => 'account_no']) }}
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="card_no"
                           class="col-sm-4 col-form-label"><strong>@lang('Card Number')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('card_no', null, ['placeholder' => __('Card Number'), 'class' => 'form-control', 'id' => 'card_no']) }}
                    </div>
                </div>
            </div>

            @can('status', 'App\Models\Bank')
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="active" class="col-sm-4 col-form-label"><strong>@lang('Status')</strong></label>
                        <div class="col-sm-8">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="custom-control custom-radio">
                                        {{ Form::radio('status', 'p', (isset($bank) ? $bank->status == 'p' : null), ['id' => 'published', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('published', __('Published'), ['class' => 'custom-control-label text-success']) }}
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="custom-control custom-radio">
                                        {{ Form::radio('status', 'u', (isset($bank) ? $bank->status == 'u' : true), ['id' => 'unpublished', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('unpublished', __('Unpublished'), ['class' => 'custom-control-label text-danger']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

        </div>
    @endslot

@endcomponent



