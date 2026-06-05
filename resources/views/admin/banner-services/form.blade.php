@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [
        ['name' => 'details', 'label' => __('Details'), 'active' => true],
        ['name' => 'banners', 'label' => __('Banners') . ' ' .
            (isset($bannerservice) ? '<span class="badge badge-pill badge-danger">' . $bannerservice->modules()->count() . '</span>': '')
        ],
    ]
])

    @slot('details')

        <div class="form-row">
            {{-- type --}}
            <div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                <label for="type"><strong>@lang('Contract Type') <span
                            class="text-danger">*</span></strong></label>
                <select name="type" id="type" class="form-control">
                    <option></option>
                    <option value="new" {{ $val('type') === 'new' ? 'selected' : '' }}>@lang('New')</option>
                    <option
                        value="renew" {{ $val('type') === 'renew' ? 'selected' : '' }}>@lang('Renew')</option>
                </select>
                @if ($errors->has('type'))
                    <span class="text-danger">@lang($errors->first('type'))</span>
                @endif
            </div>

            {{-- duration --}}
            <div class="form-group col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12">
                <label for="duration"><strong>@lang('Contract Duration (Day)')</strong></label>
                <input id="duration" name="duration" class="form-control" value="{{ $duration }}" disabled/>
            </div>

            {{-- amount --}}
            <div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                <label for="amount"><strong>@lang('Contract Amount (Rial)') <span
                            class="text-danger">*</span></strong></label>
                <my-money-input id="amount" name="amount" class="form-control"
                                value="{{ $val('amount') }}"></my-money-input>
                @if ($errors->has('amount'))
                    <span class="text-danger">@lang($errors->first('amount'))</span>
                @endif
            </div>
        </div>

        <div class="form-row">
            <div class="col-xl-3 col-lg-12 col-md-12 col-sm-12 col-12">
            </div>
            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                {{-- start_at and end_at --}}
                <date-start-end
                    start_at="{{ $val('start_at') }}"
                    end_at="{{ $val('end_at') }}"
                    start_title="start_at"
                    end_title="end_at"
                    required
                    days="{{ $duration }}"
                ></date-start-end>

                @if ($errors->has('start_at'))
                    <span class="text-danger">@lang($errors->first('start_at'))</span>
                @endif
                @if ($errors->has('end_at'))
                    <span class="text-danger">@lang($errors->first('end_at'))</span>
                @endif
            </div>
            <div class="col-xl-3 col-lg-12 col-md-12 col-sm-12 col-12">
            </div>
        </div>

    @endslot

    @slot('banners')
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                @if (isset($bannerservice))
                    {{--
                    <admin-file-list
                        fileable-type="module"
                        fileable-id="{{ $bannerservice->module->id }}"
                        :user="{{ json_encode($user) }}"
                    >
                    </admin-file-list>
                    --}}
                @else
                    <div class="alert alert-warning">
                        @lang('For uploading banners, please first save!')
                    </div>
                @endif
            </div>
        </div>
    @endslot

@endcomponent
