@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'user_info', 'label' => __('User Info'), 'active' => true],
        ['name' => 'store_info', 'label' => __('Store Info'), ],
        ['name' => 'manager_info', 'label' => __('Manager Info')],
        ['name' => 'operator_info', 'label' => __('Operator Info')],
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
                    <label for="email" class="col-sm-4 col-form-label"><strong>@lang('Email')
                            *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::email('email', null, ['placeholder' => __('Email'), 'class' => 'form-control', 'id' => 'email']) }}
                        @if ($errors->has('email'))
                            <span class="text-danger">@lang($errors->first('email'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="password"
                           class="col-sm-4 col-form-label"><strong>@lang('Password')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::password('password', ['placeholder' => __('Password'), 'class' => 'form-control', 'id' => 'password']) }}
                        @if ($errors->has('password'))
                            <span class="text-danger">@lang($errors->first('password'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="ret_password"
                           class="col-sm-4 col-form-label"><strong>@lang('Retype Password')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::password('ret_password', ['placeholder' => __('Retype Password'), 'class' => 'form-control', 'id' => 'ret_password']) }}
                        @if ($errors->has('ret_password'))
                            <span class="text-danger">@lang($errors->first('ret_password'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="birth_date"
                           class="col-sm-4 col-form-label"><strong>@lang('Birth Date')</strong></label>
                    <div class="col-sm-8">
                        <date-picker name="birth_date"
                                     value="{{ (isset($user) ? $user->birth_date_fa : '') }}"></date-picker>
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
                    <label for="active" class="col-sm-4 col-form-label"><strong>@lang('Status')
                            *</strong></label>
                    <div class="col-sm-8">
                        <div>
                            {{ Form::label('active_1', __('Active'), []) }}
                            {{ Form::radio('active', '1', null, ['id' => 'active_1']) }}
                            {{ Form::label('active_0', __('Block'), []) }}
                            {{ Form::radio('active', '0', null, ['id' => 'active_0']) }}
                        </div>
                        @if ($errors->has('active'))
                            <span class="text-danger">@lang($errors->first('active'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="role_id" class="col-sm-4 col-form-label"><strong>@lang('Role')
                            *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::select('role_id', $roles, null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'role_id']) }}
                        @if ($errors->has('role_id'))
                            <span class="text-danger">@lang($errors->first('role_id'))</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    @endslot

    @slot('store_info')
        <div class="row">

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="store_name"
                           class="col-sm-4 col-form-label"><strong>@lang('Store Name')
                            *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('store_name', null, ['placeholder' => __('Store Name'), 'class' => 'form-control', 'id' => 'store_name']) }}
                        @if ($errors->has('store_name'))
                            <span class="text-danger">@lang($errors->first('store_name'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="active"
                           class="col-sm-4 col-form-label"><strong>@lang('Store Status')
                            *</strong></label>
                    <div class="col-sm-8">
                        <div>
                            {{ Form::label('approved', __('Approved'), []) }}
                            {{ Form::radio('status', 'p', null, ['id' => 'approved']) }}
                            {{ Form::label('not_approved', __('Not Approved'), []) }}
                            {{ Form::radio('status', 'u', null, ['id' => 'not_approved']) }}
                        </div>
                        @if ($errors->has('status'))
                            <span class="text-danger">@lang($errors->first('status'))</span>
                        @endif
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

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="fax"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Address')</strong></label>
                    <div class="col-xl-10 col-sm-8">
                        {{ Form::textArea('address', null, ['placeholder' => __('Address'), 'class' => 'form-control', 'id' => 'address', 'rows' => 3]) }}
                    </div>
                </div>
            </div>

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

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="telegram"
                           class="col-sm-4 col-form-label"><strong>@lang('Telegram')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('telegram', null, ['placeholder' => __('Telegram'), 'class' => 'form-control', 'id' => 'telegram']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="telegram"
                           class="col-sm-4 col-form-label"><strong>@lang('Linkedin')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('linkedin', null, ['placeholder' => __('Linkedin'), 'class' => 'form-control', 'id' => 'linkedin']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="telegram"
                           class="col-sm-4 col-form-label"><strong>@lang('Instagram')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('instagram', null, ['placeholder' => __('Instagram'), 'class' => 'form-control', 'id' => 'instagram']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="activity_description"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Activity Description')</strong></label>
                    <div class="col-xl-10 col-sm-8">
                        {{ Form::textArea('activity_description', null, ['placeholder' => __('Activity Description'), 'class' => 'form-control', 'id' => 'activity_description', 'rows' => 6]) }}
                    </div>
                </div>
            </div>


        </div>
    @endslot

    @slot('manager_info')
        <div class="row">

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="manager_name"
                           class="col-4 col-form-label"><strong>@lang('Manager Name')</strong></label>
                    <div class="col-8">
                        {{ Form::text('manager_name', null, ['placeholder' => __('Manager Name'), 'class' => 'form-control', 'id' => 'manager_name']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="manager_email"
                           class="col-4 col-form-label"><strong>@lang('Manager Email')</strong></label>
                    <div class="col-8">
                        {{ Form::email('manager_email', null, ['placeholder' => __('Manager Email'), 'class' => 'form-control', 'id' => 'manager_email']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="manager_gender"
                           class="col-4 col-form-label"><strong>@lang('Gender')</strong></label>
                    <div class="col-8">
                        {{ Form::select('manager_gender', ['male' => __('Male'), 'female' => __('Female')], null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'manager_gender']) }}
                    </div>
                </div>
            </div>

        </div>
    @endslot

    @slot('operator_info')
        <div class="row">

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="operator_name"
                           class="col-4 col-form-label"><strong>@lang('Operator Name')</strong></label>
                    <div class="col-8">
                        {{ Form::text('operator_name', null, ['placeholder' => __('Operator Name'), 'class' => 'form-control', 'id' => 'operator_name']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="operator_email"
                           class="col-4 col-form-label"><strong>@lang('Operator Email')</strong></label>
                    <div class="col-8">
                        {{ Form::email('operator_email', null, ['placeholder' => __('Operator Email'), 'class' => 'form-control', 'id' => 'operator_email']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="operator_gender"
                           class="col-4 col-form-label"><strong>@lang('Gender')</strong></label>
                    <div class="col-8">
                        {{ Form::select('operator_gender', ['male' => __('Male'), 'female' => __('Female')], null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'operator_gender']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="operator_birth_date"
                           class="col-4 col-form-label"><strong>@lang('Birth Date')</strong></label>
                    <div class="col-8">
                        <date-picker name="operator_birth_date"
                                     value="{{ $user_extra->operator_birth_date_fa }}"></date-picker>
                    </div>
                </div>
            </div>

        </div>
    @endslot

@endcomponent



