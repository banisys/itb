@component('layouts.components.messages') @endcomponent

<div class="alert alert-warning en text-right">
    This view has been removed due to new update!<br />
    Please use <a href="{{ route('admin.crm.index') }}">CRM</a> view instead.
</div>

{{--
@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
    ]
])

    @slot('details')
        <div class="row">

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="user_id" class="col-sm-4 col-form-label"><strong>@lang('Store') <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">

                        <modal-select-seller
                                :user="{{ json_encode($user) }}"
                                :selected="{{ isset($seller) ? json_encode($seller) : json_encode(null) }}"
                        >
                        </modal-select-seller>

                        @if ($errors->has('user_id'))
                            <span class="text-danger">@lang($errors->first('user_id'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="prices_count"
                           class="col-sm-4 col-form-label"><strong>@lang('Products Count') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        {{ Form::number('prices_count', null, ['min' => 0, 'placeholder' => __('Products Count'), 'class' => 'form-control', 'id' => 'prices_count']) }}
                        @if ($errors->has('prices_count'))
                            <span class="text-danger">@lang($errors->first('prices_count'))</span>
                        @endif
                    </div>
                </div>
            </div>


            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="start_at"
                           class="col-sm-4 col-form-label"><strong>@lang('Start At') <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <date-picker name="start_at" type="datetime"
                                     value="{{ (isset($membershipservice) ? $membershipservice->start_at : '') }}"></date-picker>
                        @if ($errors->has('start_at'))
                            <span class="text-danger">@lang($errors->first('start_at'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="end_at"
                           class="col-sm-4 col-form-label"><strong>@lang('End At') <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <date-picker name="end_at" type="datetime"
                                     value="{{ (isset($membershipservice) ? $membershipservice->end_at : '') }}"></date-picker>
                        @if ($errors->has('end_at'))
                            <span class="text-danger">@lang($errors->first('end_at'))</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    @endslot

@endcomponent
--}}