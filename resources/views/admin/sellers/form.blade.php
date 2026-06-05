@component('layouts.components.messages') @endcomponent

@php
    $tabs = [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
        ['name' => 'manager', 'label' => __('Manager Info')],
        ['name' => 'seo', 'label' => __('SEO')],
        ['name' => 'images', 'label' => __('Images')],
    ];
    $num_violations = 0;
@endphp


@can('update', 'App\Models\User')
    @php
        $tabs[] = ['name' => 'user', 'label' => __('User')];
    @endphp
@endcan

@can('_list', 'App\Models\Violation')
    @php
        if (isset($seller) && $seller->user) {
            $num_violations = $seller->user->violations()->count();
        }
        $tabs[] = ['name' => 'violations',
        'label' => __('Violations') . ' ' .
            ($num_violations ? '<span class="badge badge-pill badge-danger">' . $num_violations . '</span>' : ''),
        'onclick' => '$root.run(\'sellerViolationsList.refresh\')'];
    @endphp
@endcan

@php
    $tabs[] = ['name' => 'sales_experts',
        'label' => __('Sales Experts'),
        'onclick' => '$root.run(\'sellerSalesExpertsList.refresh\')'];
    $tabs[] = ['name' => 'statistics',
        'label' => __('Account statistics')];
    /*if ($currentuser->can('_list', 'App\MembershipService')) {
        $tabs[] = ['name' => 'membership_service',
        'label' => __('Panels'),
        'onclick' => '$root.run(\'crmMembershipServicesList.refresh\')'];
    }*/
@endphp


@component('layouts.components.tab', [
    'tabs' => $tabs
])

    @slot('details')
        <div class="row">
            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="store_name"
                           class="col-sm-4 col-form-label"><strong>@lang('Store Name')
                            <span class="text-danger">*</span></strong></label>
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
                    <label for="status" class="col-sm-4 col-form-label"><strong>@lang('Status')
                            <span class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        <div>
                            {{ Form::label('status_a', __('Approved'), []) }}
                            {{ Form::radio('status', 'a', null, ['id' => 'status_a']) }}
                            {{ Form::label('status_p', __('Pending'), []) }}
                            {{ Form::radio('status', 'p', 1, ['id' => 'status_p']) }}
                            {{ Form::label('status_r', __('Rejected'), []) }}
                            {{ Form::radio('status', 'r', 1, ['id' => 'status_r']) }}
                        </div>
                        @if ($errors->has('status'))
                            <span class="text-danger">@lang($errors->first('status'))</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- city_id --}}
            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="city_id"
                           class="col-sm-4 col-form-label"><strong>@lang('City') <span
                                    class="text-danger">*</span></strong></label>
                    <div class="col-sm-8">
                        {{ Form::select('city_id', $states, $user->city_id, ['placeholder' => __('Select from the list'), 'class' => 'form-control', 'id' => 'city_id']) }}
                        <city-pre-code-setter city-selector="#city_id" pre-fax-selector="#pre_fax"
                                              pre-tel-selector="#pre_tel"
                                              :data="{{ json_encode($pre_codes) }}"></city-pre-code-setter>
                        @if ($errors->has('city_id'))
                            <span class="text-danger">@lang($errors->first('city_id'))</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="negative_score"
                           class="col-sm-4 col-form-label text-danger"><strong>@lang('Negative Score') <i
                                    class="fa fa-caret-down"></i></strong></label>
                    <div class="col-sm-8">
                        {{ Form::number('negative_score', null, ['placeholder' => __('Negative Score'), 'class' => 'form-control', 'id' => 'negative_score', 'min' => 0]) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="address"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Address')</strong></label>
                    <div class="col-xl-10 col-sm-8">
                        {{ Form::textArea('address', null, ['placeholder' => __('Address'), 'class' => 'form-control', 'id' => 'address', 'rows' => 3]) }}
                    </div>
                </div>
            </div>

            <div class="col-12">
                <my-map :height="400" :width="400" :lat="{{ $seller->lat ?? 35.72196594077845 }}" :lon="{{ $seller->lon ?? 51.40460313139571 }}" :zoom="15"></my-map>
                <div class="form-group row mt-3">
                    <label for="lat" class="col-md-2 col-form-label">
                        <strong>عرض جغرافیایی</strong>
                    </label>
                    <div class="col-12 col-md-4 mb-3">
                        {{ Form::text('lat', null, ['placeholder' => 'Latitude', 'class' => 'form-control', 'id' => 'lat']) }}
                    </div>

                    <label for="lon" class="col-md-2 col-form-label">
                        <strong>طول جغرافیایی</strong>
                    </label>
                    <div class="col-12 col-md-4">
                        {{ Form::text('lon', null, ['placeholder' => 'Longitude', 'class' => 'form-control', 'id' => 'lon']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="website"
                           class="col-sm-4 col-form-label"><strong>@lang('Website')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::url('website', null, ['placeholder' => __('Website'), 'class' => 'form-control', 'id' => 'website']) }}
                    </div>
                </div>
            </div>

            {{-- tel --}}
            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="tel"
                           class="col-sm-4 col-form-label"><strong>@lang('TEL')</strong></label>
                    <div class="col-sm-8">
                        <div class="row no-gutters">
                            <div class="col-10">
                                {{ Form::text('tel', null, ['placeholder' => __('TEL'), 'class' => 'form-control', 'id' => 'tel']) }}
                            </div>
                            <div class="col-2">
                                <input type="text" id="pre_tel" name="pre_tel" value="{{ $seller->pre_tel }}"
                                       class="form-control en ml-1">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- fax  --}}
            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="fax"
                           class="col-sm-4 col-form-label"><strong>@lang('Fax')</strong></label>
                    <div class="col-sm-8">
                        <div class="row no-gutters">
                            <div class="col-10">
                                {{ Form::text('fax', null, ['placeholder' => __('Fax'), 'class' => 'form-control', 'id' => 'fax']) }}
                            </div>
                            <div class="col-2">
                                <input type="text" id="pre_fax" name="pre_fax" class="form-control en ml-1"
                                       value="{{ $seller->pre_fax }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="telegram"
                           class="col-sm-4 col-form-label"><strong>@lang('Telegram')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::url('telegram', null, ['placeholder' => __('Telegram'), 'class' => 'form-control', 'id' => 'telegram']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="telegram"
                           class="col-sm-4 col-form-label"><strong>@lang('Linkedin')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::url('linkedin', null, ['placeholder' => __('Linkedin'), 'class' => 'form-control', 'id' => 'linkedin']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="telegram"
                           class="col-sm-4 col-form-label"><strong>@lang('Instagram')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::url('instagram', null, ['placeholder' => __('Instagram'), 'class' => 'form-control', 'id' => 'instagram']) }}
                    </div>
                </div>
            </div>

            {{-- enamad_link--}}
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="enamad_link" class="col-sm-2 col-form-label">
                        <strong>لینک اینماد</strong>
                    </label>
                    <div class="col-sm-10">
                        <input type="url"
                               name="enamad_link"
                               id="enamad_link"
                               class="form-control en"
                               value="{{ old('enamad_link', $seller->enamad ? $seller->enamad->enamad : '') }}"/>
                    </div>
                </div>
            </div>

            {{-- activity_description --}}
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="activity_description"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>@lang('Activity Description')</strong></label>
                    <div class="col-xl-10 col-sm-8">
                        {{ Form::textArea('activity_description', null, ['placeholder' => __('Activity Description'), 'class' => 'form-control', 'id' => 'activity_description', 'rows' => 6]) }}
                    </div>
                </div>
            </div>

            {{-- teaching_date --}}
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="teaching_date"
                           class="col-sm-4 col-form-label"><strong>@lang('Teaching Date')</strong></label>
                    <div class="col-sm-8">
                        <date-picker name="teaching_date" type="datetime"
                                     value="{{ (isset($seller) && $seller->teaching_date !== '0000/00/00 00:00:00' ? $seller->teaching_date : '') }}"></date-picker>
                    </div>
                </div>
            </div>

            {{-- teaching_person --}}
            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="teaching_person"
                           class="col-sm-4 col-form-label"><strong>@lang('Teaching Person')</strong></label>
                    <div class="col-sm-8">
                        {{ Form::text('teaching_person', null, ['placeholder' => __('Teaching Person'), 'class' => 'form-control', 'id' => 'teaching_person']) }}
                    </div>
                </div>
            </div>
            {{-- passage --}}
            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="teaching_person"
                           class="col-sm-4 col-form-label"><strong>پاساژ</strong></label>
                    <div class="col-sm-8">
                        <admin-modal-select-passage
                                :passage="{{json_encode($passage)}}"
                                :states="{{json_encode($states2)}}"
                        ></admin-modal-select-passage>
                    </div>
                </div>
            </div>
        </div>
    @endslot

    @slot('manager')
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

    @slot('seo')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="page_title"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Browser Title')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#page_title"
                                         :count="{{ 100 ?? \App\Models\Setting::get('title.length') }}"></my-char-counter>
                        {{ Form::text('page_title', null, ['placeholder' => __('Browser Title'), 'class' => 'form-control', 'id' => 'page_title']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_keywords"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Keywords')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#meta_keywords"
                                         :count="{{ 100 ?? \App\Models\Setting::get('keywords.length') }}"></my-char-counter>
                        {{ Form::text('meta_keywords', null, ['placeholder' => __('Meta Keywords'), 'class' => 'form-control', 'id' => 'meta_keywords']) }}
                    </div>
                </div>
            </div>

            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="meta_description"
                           class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>@lang('Meta Description')</strong></label>
                    <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                        <my-char-counter el="#meta_description"
                                         :count="{{ 100 ?? \App\Models\Setting::get('description.length') }}"></my-char-counter>
                        {{ Form::textarea('meta_description', null, ['rows' => 3, 'placeholder' => __('Meta Description'), 'class' => 'form-control', 'id' => 'meta_description']) }}
                    </div>
                </div>
            </div>
        </div>
    @endslot

    @slot('images')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($seller))

                    <admin-file-list
                            count="1"
                            fileable-type="seller"
                            fileable-id="{{ $seller->id }}"
                            :user="{{ json_encode($currentuser) }}"
                    >
                    </admin-file-list>

                @else
                    <div class="alert alert-info">
                        @lang('For uploading logo, please first save seller!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

    @slot('user')
        <div style="text-align:center; margin-top: 30px">
            <a href="{{ route('admin.users.edit', [$seller->user->id]) }}"
               class="btn btn-lg btn-warning">@lang('View & Edit User Information')</a>
        </div>
    @endslot

    @slot('violations')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($seller))
                    <admin-sellers-violations-list
                            :seller-id="{{ $seller->id }}"
                            :user="{{ json_encode($currentuser) }}">
                    </admin-sellers-violations-list>
                @else
                    <div class="alert alert-info">
                        @lang('No violations found!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

    @slot('sales_experts')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

                @if (isset($seller))

                    <admin-sellers-assign-to-sales-expert
                            @call-back="$root.run('sellerSalesExpertsList.refresh')"
                            :seller-id="{{ $seller->id }}"
                            :all-sales-experts="{{ $allSalesExperts }}">
                    </admin-sellers-assign-to-sales-expert>

                    <hr/>

                    <h5>
                        @lang('Old sales experts list')
                    </h5>

                    <admin-sellers-sales-experts-list
                            :seller-id="{{ $seller->id }}"
                            :user="{{ json_encode($currentuser) }}">
                    </admin-sellers-sales-experts-list>
                @else
                    <div class="alert alert-info">
                        @lang('No Sales Experts found!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

    @slot('statistics')
        <div class="row">
            <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <table class="table table-bordered table-hover table-dark table-sm">
                    <tr>
                        <td>@lang('Number of Store Profile View')</td>
                        <td>{{ number_format($seller->clicks) }}</td>
                    </tr>
                    <tr>
                        <td>@lang('Number of prices views')</td>
                        <td>{{ number_format($seller->user->prices()->sum('clicks')) }}</td>
                    </tr>
                    <tr title="@lang('From 14 mehr 98')">
                        <td>@lang('Number of updates')</td>
                        <td>{{ number_format($seller->clicks_update) }}</td>
                    </tr>
                    <tr>
                        <td>@lang('Maximum of products count')</td>
                        <td>
                            {{ ($seller->user->membershipService && $seller->user->membershipService->active) ? number_format($seller->user->membershipService->prices_count) : 0 }}
                        </td>
                    </tr>
                    <tr>
                        <td>@lang('Number of Pricing products')</td>
                        <td>{{ number_format($seller->user->prices()->count()) }}</td>
                    </tr>
                    <tr>
                        <td>@lang('Number of pricing violations')</td>
                        <td>{{ number_format($num_violations) }}</td>
                    </tr>
                    <tr>
                        <td>@lang('Panel expire time')</td>
                        <td dir="ltr">
                            {{ ($seller->user->membershipService && $seller->user->membershipService->active) ? $seller->user->membershipService->end_at : '' }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    @endslot

    @slot('membership_service')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($seller))
                    <admin-crm-membership-services-list
                            :seller-id="{{ $seller->id }}"
                            :user="{{ json_encode($currentuser) }}">
                    </admin-crm-membership-services-list>
                @else
                    <div class="alert alert-info">
                        @lang('No services found!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

@endcomponent


