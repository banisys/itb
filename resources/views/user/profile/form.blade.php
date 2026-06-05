@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'user_info', 'label' => __('User Info'), 'active' => true],
    ]
])

    @slot('user_info')
        <div class="row">

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name" class="col-sm-4 col-form-label"><strong>@lang('User Name')
                            *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('name', null, ['placeholder' => __('User Name'), 'class' => 'form-control', 'id' => 'name']) }}
                        @if ($errors->has('name'))
                            <span class="text-danger">@lang($errors->first('name'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="email" class="col-sm-4 col-form-label"><strong>@lang('Email')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::email('email', null, ['placeholder' => __('Email'), 'class' => 'form-control', 'id' => 'email', 'disabled' => true]) }}
                        @if ($errors->has('email'))
                            <span class="text-danger">@lang($errors->first('email'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="mobile"
                           class="col-sm-4 col-form-label"><strong>@lang('Mobile')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('mobile', null, ['placeholder' => __('Mobile'), 'class' => 'form-control', 'id' => 'mobile']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="gender"
                           class="col-sm-4 col-form-label"><strong>@lang('Gender')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::select('gender', ['male' => __('Male'), 'female' => __('Female')], null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'gender']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="city_id"
                           class="col-sm-4 col-form-label"><strong>@lang('City') *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::select('city_id', $states, $user->city_id, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'city_id']) }}
                        @if ($errors->has('city_id'))
                            <span class="text-danger">@lang($errors->first('city_id'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="birth_date"
                           class="col-sm-4 col-form-label"><strong>@lang('Birth Date')</strong></label>
                    <div class="col-sm-8">
                        <date-picker name="birth_date" value="{{ (isset($user) ? $user->birth_date_fa : '') }}"></date-picker>
                    </div>
                </div>
            </div>

        </div>
    @endslot

@endcomponent



