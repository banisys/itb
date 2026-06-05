@component('layouts.components.messages') @endcomponent

@php
    $tabs = [['name' => 'details', 'label' => __('Details'), 'active' => true]];
@endphp

@can('update', 'App\Seller')
    @php
        if (isset($user) && $user->role_id === 2) {
            $tabs[] = ['name' => 'store', 'label' => __('Store')];
        }
    @endphp
@endcan

@component('layouts.components.tab', [
    'tabs' => $tabs
])

    @slot('details')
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
                                     value="{{ (isset($user) ? $user->birth_date : '') }}"></date-picker>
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

            {{-- mobile --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="mobile"
                           class="col-sm-4 col-form-label"><strong>@lang('Mobile')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('mobile', null, ['placeholder' => __('Mobile'), 'class' => 'form-control', 'id' => 'mobile']) }}
                    </div>
                </div>
            </div>

            {{-- mobile_public --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="mobile_public" class="col-sm-4 col-form-label"><strong>نمایش موبایل</strong></label>
                    <div class="col-sm-8">
                        <div class="custom-control custom-radio">
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-12">
                                    <input type="radio" id="mobile_public-1" name="mobile_public"
                                           {{ (old('mobile_public') === '1' || old('mobile_public') === null || (isset($user) && $user->mobile_public === 1)) ? 'checked' : '' }}
                                           value="1" class="custom-control-input">
                                    <label for="mobile_public-1" class="custom-control-label">بلی</label>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-12">
                                    <input type="radio" id="mobile_public-0" name="mobile_public"
                                           {{ (old('mobile_public') === '0' || (isset($user) && $user->mobile_public === 0)) ? 'checked' : '' }}
                                           value="0" class="custom-control-input">
                                    <label for="mobile_public-0" class="custom-control-label">خیر</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="city_id"
                           class="col-sm-4 col-form-label"><strong>@lang('City') *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::select('city_id', $allstates, isset($user) ? $user->city_id : null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'city_id']) }}
                        @if ($errors->has('city_id'))
                            <span class="text-danger">@lang($errors->first('city_id'))</span>
                        @endif
                    </div>
                </div>
            </div>


            @can('status', 'App\User')
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="form-group row">
                        <label for="active" class="col-sm-4 col-form-label"><strong>وضعیت اکانت</strong></label>
                        <div class="col-sm-8">
                            <div class="custom-control custom-radio">
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6 col-12">
                                        {{ Form::radio('active', '1', isset($user) ? $user->active == 1 : true, ['id' => 'active', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('active', __('Active'), ['class' => 'custom-control-label']) }}
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-12">
                                        {{ Form::radio('active', '0', null, ['id' => 'block', 'class' => 'custom-control-input']) }}
                                        {{ Form::label('block', __('Block'), ['class' => 'custom-control-label']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan


            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="role_id" class="col-sm-4 col-form-label"><strong>@lang('Role')
                            *</strong></label>
                    <div class="col-sm-8">
                        {{ Form::select('role_id', $allroles, null, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'role_id']) }}
                        @if ($errors->has('role_id'))
                            <span class="text-danger">@lang($errors->first('role_id'))</span>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    @endslot

    @slot('store')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($user) && $user->seller)
                    <div style="text-align:center; margin-top: 30px">
                        <a href="{{ route('admin.sellers.edit', [$user->seller->id]) }}"
                           class="btn btn-lg btn-warning">@lang('View & Edit Store Information')</a>
                    </div>
                @else
                    <div class="alert alert-info">
                        @lang('For uploading image, please first set category and brand and save product!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

@endcomponent



