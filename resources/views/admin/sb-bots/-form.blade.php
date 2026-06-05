@component('layouts.components.messages') @endcomponent

@component('layouts.components.tab', [
    'tabs' => [['name' => 'details', 'label' => __('Details'), 'active' => true]]
])

    @slot('details')
        <div class="form-row">
            {{-- user_id --}}
            <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                <label for="user_id"><strong>فروشگاه <span class="text-danger">*</span></strong></label>
                @if (isset($sbbot))
                    <input type="hidden" name="user_id" value="{{ $val('user_id') }}">
                    <input type="text" class="form-control" id="user_id" value="{{ $sbbot->user->seller->store_name }}" disabled/>
                @else
                    <modal-select-seller
                            :user="{{ json_encode($user) }}"
                            :selected="{{ isset($seller) ? json_encode($seller) : json_encode(null) }}"
                    >
                    </modal-select-seller>
                @endif

                @if ($errors->has('user_id'))
                    <span class="text-danger">@lang($errors->first('user_id'))</span>
                @endif
            </div>

            {{-- website --}}
            <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                <label for="website"><strong>وب سایت <span class="text-danger">*</span></strong></label>
                <input type="url" class="form-control en" placeholder="https://" value="{{ isset($sbbot) ? $sbbot->user->seller->website : '' }}">
            </div>

            {{-- cms --}}
            <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                <label for="cms"><strong>CMS <span class="text-danger">*</span></strong></label>
                <select name="cms" id="cms" class="form-control">
                    <option value="">از لیست انتخاب کنید</option>
                    <option value="wordpress" {{ (isset($sbbot) && $sbbot->user->bot->cms === 'wordpress') ? 'selected="selected"' : '' }}>
                        وردپرس
                    </option>
                    {{--
                    <option value="opencart" {{ (isset($sbbot) && $sbbot->user->bot->cms === 'opencart') ? 'selected="selected"' : '' }}>
                        اوپن کارت
                    </option>
                    <option value="prestashop" {{ (isset($sbbot) && $sbbot->user->bot->cms === 'prestashop') ? 'selected="selected"' : '' }}>
                        پرستا شاپ
                    </option>
                    <option value="other" {{ (isset($sbbot) && $sbbot->user->bot->cms === 'other') ? 'selected="selected"' : '' }}>
                        سایر
                    </option>
                    --}}
                </select>
                @if ($errors->has('cms'))
                    <span class="text-danger">@lang($errors->first('cms'))</span>
                @endif
            </div>


            {{-- currency --}}
            <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                <label for="currency"><strong>واحد پول <span class="text-danger"> *</span></strong></label>
                <select name="currency" id="currency" class="form-control">
                    <option value="">از لیست انتخاب کنید</option>
                    <option value="r" {{ (isset($sbbot) && $sbbot->user->bot->currency === 'r') ? 'selected="selected"' : '' }}>ریال
                    </option>
                    <option value="t" {{ (isset($sbbot) && $sbbot->user->bot->currency === 't') ? 'selected="selected"' : '' }}>تومان
                    </option>
                </select>
                @if ($errors->has('currency'))
                    <span class="text-danger">@lang($errors->first('currency'))</span>
                @endif
            </div>


            {{-- period --}}
            <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                <label for="period"><strong>بازه زمانی ربات قیمت خوان (دقیقه)<span class="text-danger"> *</span></strong></label>
                <input type="number" class="form-control" id="period" name="period"
                       value="{{ (isset($sbbot) && $sbbot->user->bot->period) ? $sbbot->user->bot->period : 360 }}"
                       min="360"/>
                @if ($errors->has('period'))
                    <span class="text-danger">@lang($errors->first('period'))</span>
                @endif
            </div>


            {{-- max_product_changes_count --}}
            <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                <label for="max_product_changes_count"><strong>حداکثر تعداد درخواست ساخت کالا<span
                                class="text-danger"> *</span></strong></label>
                <div class="input-group search-box">
                    <input type="number" id="max_product_changes_count" name="max_product_changes_count" class="form-control"
                           value="{{ $val('max_product_changes_count') ? $val('max_product_changes_count') : 800 }}">

                    @if (isset($sbbot))
                        <div class="input-group-append">
                            <span class="input-group-text" title="تعداد درخواست ها تاکنون">{{ $val('product_changes_count') }}</span>
                        </div>
                    @endif
                </div>

                @if ($errors->has('max_product_changes_count'))
                    <span class="text-danger">@lang($errors->first('max_product_changes_count'))</span>
                @endif
            </div>


            {{-- status --}}
            <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                <label for="status"><strong>وضعیت</strong></label>
                <div class="itb-radio">
                    <div>
                        <input id="status-e" type="radio" name="status" value="e" {{ $val('status') === 'e' ? 'checked' : '' }}
                                {{ $user->can('status', 'App\SbBot') ? '' : 'disabled' }}>
                        <label for="status-e">فعال</label>
                    </div>
                    <div>
                        <input id="status-d" type="radio" name="status" value="d" {{ $val('status') !== 'e' ? 'checked' : '' }}
                                {{ $user->can('status', 'App\SbBot') ? '' : 'disabled' }}>
                        <label for="status-d" class="radio-red">غیرفعال</label>
                    </div>
                </div>
            </div>


            {{-- state --}}
            @if (isset($sbbot))
                <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                    <label for="state"><strong>مرحله</strong></label>
                    <select name="state" id="state" class="form-control" disabled>
                        <option value="c" {{ (!$val('state') || $val('state') === 'c') ? 'selected="selected"' : '' }}>کراول</option>
                        <option value="r" {{ $val('state') === 'r' ? 'selected="selected"' : '' }}>امکان سنجی</option>
                        <option value="s" {{ $val('state') === 's' ? 'selected="selected"' : '' }}>انتخاب</option>
                    </select>
                </div>



                {{-- sb-products --}}
                <div class="col-12">
                    <div class="form-row">
                        <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                            <label><strong>تعداد کل کالاهای سایت</strong></label>
                            <input type="text" class="form-control" disabled value="{{ $sbbot->total }}">
                        </div>
                        <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                            <label><strong>تعداد کالاهای خوانده شده توسط کراولر</strong></label>
                            <input type="text" class="form-control" disabled value="{{ $sbbot->sb_products_count }}">
                        </div>
                        <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                            <label><strong>تعداد کالای انتخاب شده</strong></label>
                            <input type="text" class="form-control" disabled value="{{ $sbbot->sb_products_selected_count }}">
                        </div>
                        <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                            <label><strong>تعداد کالای آماده شده</strong></label>
                            <input type="text" class="form-control" disabled value="{{ $sbbot->sb_products_ready_count }}">
                        </div>
                    </div>
                </div>
                {{-- sb-products --}}


                {{-- crawler --}}
                <div class="form-group col-12 mt-4">
                    <label for="state"><strong>آخرین وضعیت کراولر</strong></label>

                    <table class="table table-bordered table-sm table-hover" width="100%">
                        <tr>
                            <th class="text-center">ورژن پلاگین</th>
                            <th class="text-center">تاریخ</th>
                            <th class="text-center">کد خطا</th>
                            <th class="text-center">پیغام خطا</th>
                        </tr>
                        @if (isset($sbbot) && $sbbot->crawl_last_date_fa && $sbbot->crawl_last_date_fa != '0000/00/00 00:00:00')
                            <tr>
                                <td class="text-center">{{ $sbbot->plugin_version }}</td>
                                <td class="text-center" dir="ltr">{{ $sbbot->crawl_last_date_fa }}</td>
                                <td class="text-center">{{ $val('crawl_last_status') ? $val('crawl_last_status') : '-' }}</td>
                                <td class="text-center">{{ $val('crawl_last_message') ? $val('crawl_last_message')  : '-' }}</td>
                            </tr>
                        @endif
                    </table>
                </div>
            @endif

        </div>
    @endslot

@endcomponent



