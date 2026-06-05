@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'store_info', 'label' => __('Store Info'), 'active' => true],
    ]
])

    @slot('store_info')
        <div class="row">

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="store_name" class="col-sm-4 col-form-label"><strong>@lang('Store Name')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" value="{{ isset($seller) ? $seller->store_name : '' }}" name="store_name" id="store_name" placeholder="@lang('Store Name')" class="form-control" disabled />
                        @if ($errors->has('store_name'))
                            <span class="text-danger">@lang($errors->first('store_name'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="manager_name" class="col-sm-4 col-form-label"><strong>@lang('Manager Name') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="text" value="{{ isset($seller) ? $seller->manager_name : '' }}" name="manager_name" id="manager_name" placeholder="@lang('Manager Name')" class="form-control" disabled />
                        @if ($errors->has('manager_name'))
                            <span class="text-danger">@lang($errors->first('manager_name'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="manager_email" class="col-sm-4 col-form-label"><strong>@lang('Manager Email') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="email" value="{{ isset($seller) ? $seller->manager_email : '' }}" name="manager_email" id="manager_email" placeholder="@lang('Manager Email')" class="form-control en" disabled />
                        @if ($errors->has('manager_email'))
                            <span class="text-danger">@lang($errors->first('manager_email'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="tel" class="col-sm-4 col-form-label"><strong>@lang('TEL') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="text" value="{{ isset($seller) ? $seller->tel : '' }}" name="tel" id="tel" placeholder="@lang('TEL')" class="form-control" disabled />
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="mobile"
                           class="col-sm-4 col-form-label"><strong>@lang('Mobile') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <input type="text" value="{{ isset($seller) ? $seller->user->mobile : '' }}" name="mobile" id="mobile" placeholder="@lang('Mobile')" class="form-control" disabled />
                        @if ($errors->has('mobile'))
                            <span class="text-danger">@lang($errors->first('mobile'))</span>
                        @endif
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
                                           disabled
                                           {{ (isset($user) && $user->mobile_public === 1) ? 'checked' : '' }}
                                           value="1" class="custom-control-input">
                                    <label for="mobile_public-1" class="custom-control-label">بلی</label>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-12">
                                    <input type="radio" id="mobile_public-0" name="mobile_public"
                                           disabled
                                           {{ (isset($user) && $user->mobile_public === 0) ? 'checked' : '' }}
                                           value="0" class="custom-control-input">
                                    <label for="mobile_public-0" class="custom-control-label">خیر</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="fax" class="col-sm-4 col-form-label"><strong>@lang('Fax')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" value="{{ isset($seller) ? $seller->fax : '' }}" name="fax" id="fax" placeholder="@lang('Fax')" class="form-control" disabled />
                    </div>
                </div>
            </div>


            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="city_id"
                           class="col-sm-4 col-form-label"><strong>@lang('City')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::select('city_id', $states, $user->city_id, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'city_id', 'disabled' => true]) }}
                        @if ($errors->has('city_id'))
                            <span class="text-danger">@lang($errors->first('city_id'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="address" class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Address')</strong></label>
                    <div class="col-xl-10 col-sm-8">
                        <textArea type="text" name="address" id="address" placeholder="@lang('Do not write city here!')" class="form-control" rows="3" disabled>{{ isset($seller) ? $seller->address : '' }}</textArea>
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="activity_description"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Activity Description')</strong></label>
                    <div class="col-xl-10 col-sm-8">
                        {{ Form::textArea('activity_description', null, ['placeholder' => __('Activity Description'), 'class' => 'form-control', 'id' => 'activity_description', 'rows' => 6, 'disabled' => true]) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="website" class="col-sm-4 col-form-label"><strong>@lang('Website')</strong></label>
                    <div class="col-sm-8">
                        <input type="url" value="{{ isset($seller) ? $seller->website : '' }}" name="website" id="website" placeholder="@lang('Website')" class="form-control en" disabled />
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="telegram" class="col-sm-4 col-form-label"><strong>@lang('Telegram')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::url('telegram', null, ['placeholder' => __('Telegram'), 'class' => 'form-control en', 'id' => 'telegram', 'disabled' => true]) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="linkedin" class="col-sm-4 col-form-label"><strong>@lang('Linkedin')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::url('linkedin', null, ['placeholder' => __('Linkedin'), 'class' => 'form-control en', 'id' => 'linkedin', 'disabled' => true]) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="instagram" class="col-sm-4 col-form-label"><strong>@lang('Instagram')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::url('instagram', null, ['placeholder' => __('Instagram'), 'class' => 'form-control en', 'id' => 'instagram', 'disabled' => true]) }}
                    </div>
                </div>
            </div>


            <!-- clicks -->
            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="clicks" class="col-sm-4 col-form-label"><strong>@lang('Number of Store Profile View')</strong></label>
                    <div class="col-sm-8">
                        <input type="text" value="{{ isset($seller) ? $seller->clicks : '' }}" name="clicks" id="clicks" placeholder="@lang('Number of Store Profile View')" class="form-control" disabled />
                    </div>
                </div>
            </div>

        </div>
    @endslot

@endcomponent



