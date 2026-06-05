@extends('layouts.front')

@section('content')

    <div id="career-form" class="container px-0 px-lg-3 pb-5 pb-lg-0 mb-3">
        <h1 class="page-title">استخدام در آی تی بازار</h1>
        <div class="row d-flex justify-content-center mx-0 shadow rounded">

            <div id="career-img-wrap" class="d-none col-4 d-lg-flex align-items-center justify-content-center">
                <div>
                    <h1 class="text-center h3">جای شما اینجا خالیه!</h1>
                    <img class="w-100" src="/images/careers/occupation.png" alt="فرصت های شغلی در آی تی بازار">
                </div>
            </div>
            <div class="col-12 col-lg-8 pl-0">
                <div class="d-block d-lg-none pt-3">
                    <h1 class="text-center h3">جای شما اینجا خالیه!</h1>
                </div>

                <div class="card p-3 border-0">
                    <div class="text-center border-bottom mb-4">
                        <p>اطلاعات خود را تکمیل نموده و رزومه خود را با فرمت PDF بارگذاری نمائید.</p>
                    </div>

                    @include('layouts.components.messages')

                    <form method="post" action="{{ route('site.careers.store') }}" class="form-card"
                          enctype="multipart/form-data" autocomplete="off">
                        @csrf

                        <div class="form-group row">
                            <label for="name" class="col-12 col-md-3 col-xl-2 col-form-label text-nowrap">
                                <strong>نام و نام خانوادگی</strong><span class="text-danger"> *</span>
                            </label>
                            <div class="col-12 col-md-9 col-xl mb-3">
                                <input type="text" class="form-control" id="name" name="name"
                                       placeholder="نام و نام خانوادگی خود را وارد نمائید" value="{{ old('name') }}">
                            </div>

                            <label for="date-of-birth" class="col-12 col-md-3 col-xl-2 col-form-label text-nowrap">
                                <strong>تاریخ تولد</strong><span class="text-danger"> *</span>
                            </label>
                            <div class="col-12 col-md-9 col-xl">
                                <date-picker
                                        simple
                                        color="#23883d"
                                        id="date-of-birth"
                                        name="date_of_birth_miladi"
                                        input-format="YYYY-MM-DD"
                                        format="jYYYY-jMM-jDD"
                                        alt-name="date_of_birth"
                                        alt-format="YYYY-MM-DD"
                                        input-class="text-center ltr vpd-main-input"
                                        placeholder="تاریخ تولد خود را وارد نمائید"
                                        value="{{ old('date_of_birth_miladi') }}"/>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="mobile" class="col-12 col-md-3 col-xl-2 col-form-label text-nowrap">
                                <strong>شماره تماس</strong><span class="text-danger"> *</span>
                            </label>
                            <div class="col-12 col-md-9 col-xl mb-3">
                                <input type="text" class="form-control" id="mobile" name="mobile"
                                       placeholder="شماره تماس خود را وارد نمائید" value="{{ old('mobile') }}">
                            </div>

                            <label for="email" class="col-12 col-md-3 col-xl-2 col-form-label text-nowrap">
                                <strong>ایمیل</strong><span class="text-danger"> *</span>
                            </label>
                            <div class="col-12 col-md-9 col-xl">
                                <input type="text" class="form-control ltr" id="email" name="email"
                                       placeholder="email@example.com" value="{{ old('email') }}">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="education" class="col-12 col-md-3 col-xl-2 col-form-label text-nowrap">
                                <strong>میزان تحصیلات</strong><span class="text-danger"> *</span>
                            </label>
                            <div class="col-12 col-md-9 col-xl mb-3">
                                <select class="form-control" name="education" id="education" autocomplete="off">
                                    <option value="">انتخاب نمائید</option>
                                    <option {{ old('education') == 'دیپلم' ? 'selected' : '' }} value="دیپلم">دیپلم
                                    </option>
                                    <option {{ old('education') == 'کاردانی' ? 'selected' : '' }} value="کاردانی">
                                        کاردانی
                                    </option>
                                    <option {{ old('education') == 'کارشناسی' ? 'selected' : '' }} value="کارشناسی">
                                        کارشناسی
                                    </option>
                                    <option {{ old('education') == 'کارشناسی ارشد' ? 'selected' : '' }} value="کارشناسی ارشد">
                                        کارشناسی ارشد
                                    </option>
                                    <option {{ old('education') == 'دکتری' ? 'selected' : '' }} value="دکتری">دکتری
                                    </option>
                                </select>
                            </div>

                            <label for="certificate" class="col-12 col-md-3 col-xl-2 col-form-label text-nowrap">
                                <strong>مدرک تحصیلی</strong><span class="text-danger"> *</span>
                            </label>
                            <div class="col-12 col-md-9 col-xl">
                                <input type="text" class="form-control" id="certificate" name="certificate"
                                       placeholder="مدرک تحصیلی خود را وارد نمائید" value="{{ old('certificate') }}">
                            </div>
                        </div>

                        <div class="form-group row mb-4">
                            <label for="address" class="col-12 col-md-3 col-xl-2 col-form-label text-nowrap">
                                <strong>آدرس</strong><span class="text-danger"> *</span>
                            </label>
                            <div class="col-12 col-md-9 col-xl mb-3">
                                <input type="text" class="form-control" id="address" name="address"
                                       placeholder="آدرس پستی خود را وارد نمائید" value="{{ old('address') }}">
                            </div>
                        </div>

                        <strong>سمت مورد نظر خود را انتخاب نمائید.</strong><span class="text-danger"> *</span>
                        <div class="row mt-3">

                            <div class="col-12 col-lg-6 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span>ادمین سوشیال مدیا</span>
                                    <input type="radio" name="position"
                                           value="ادمین سوشیال مدیا" {!! old('position') == 'ادمین سوشیال مدیا' ? 'checked' : '' !!}>
                                    <span class="checkmark"></span>
                                </label>
                            </div>

                            <div class="col-12 col-lg-6 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span>کارشناس فروش</span>
                                    <input type="radio" name="position"
                                           value="کارشناس فروش" {!! old('position') == 'کارشناس فروش' ? 'checked' : '' !!}>
                                    <span class="checkmark"></span>
                                </label>
                            </div>


                            {{--
                            <div class="col-12 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span>هوش مصنوعی</span>
                                    <input type="radio" name="position" value="هوش مصنوعی" {!! old('position') == 'هوش مصنوعی' ? 'checked' : '' !!}>
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            --}}

                            <div class="col-12 col-lg-6 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span>توسعه دهنده Laravel + Vue</span>
                                    <input type="radio" name="position"
                                           value="توسعه دهنده Laravel + Vue" {!! old('position') == 'توسعه دهنده Laravel + Vue' ? 'checked' : '' !!}>
                                    <span class="checkmark"></span>
                                </label>
                            </div>

                            <div class="col-12 col-lg-6 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span>توسعه دهنده اپلیکیشن React Native</span>
                                    <input type="radio" name="position"
                                           value="توسعه دهنده اپلیکیشن" {!! old('position') == 'توسعه دهنده اپلیکیشن' ? 'checked' : '' !!}>
                                    <span class="checkmark"></span>
                                </label>
                            </div>

                            <div class="col-12 col-lg-6 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span>کارشناس تولید محتوا (حضوری)</span>
                                    <input type="radio" name="position"
                                           value="کارشناس تولید محتوا (حضوری)" {!! old('position') == 'کارشناس تولید محتوا (حضوری)' ? 'checked' : '' !!}>
                                    <span class="checkmark"></span>
                                </label>
                            </div>

                            <div class="col-12 col-lg-6 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span>کارشناس تولید محتوا (آنلاین)</span>
                                    <input type="radio" name="position"
                                           value="کارشناس تولید محتوا (دورکاری)" {!! old('position') == 'کارشناس تولید محتوا (دورکاری)' ? 'checked' : '' !!}>
                                    <span class="checkmark"></span>
                                </label>
                            </div>

                            {{--
                            <div class="col-12 col-lg-6 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span>تحلیلگر کسب و کار</span>
                                    <input type="radio" name="position" value="تحلیلگر کسب و کار" {!! old('position') == 'تحلیلگر کسب و کار' ? 'checked' : '' !!}>
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            --}}

                            {{--
                            <div class="col-12 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span>حسابدار</span>
                                    <input type="radio" name="position" value="حسابدار" {!! old('position') == 'حسابدار' ? 'checked' : '' !!}>
                                    <span class="checkmark"></span>
                                </label>
                            </div>

                            <div class="col-12 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span class="text-secondary">شبکه های اجتماعی</span>
                                    <input type="radio" name="position" value="شبکه های اجتماعی" {!! old('position') == 'شبکه های اجتماعی' ? 'checked' : '' !!} disabled>
                                    <span class="checkmark"></span>
                                </label>
                            </div>

                            <div class="col-12 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span class="text-secondary">نیروی خدماتی</span>
                                    <input type="radio" name="position" value="نیروی خدماتی" {!! old('position') == 'نیروی خدماتی' ? 'checked' : '' !!} disabled>
                                    <span class="checkmark"></span>
                                </label>
                            </div>



                            <div class="col-12 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span class="text-secondary">حمل و نقل</span>
                                    <input type="radio" name="position" value="حمل و نقل" {!! old('position') == 'حمل و نقل' ? 'checked' : '' !!} disabled>
                                    <span class="checkmark"></span>
                                </label>
                            </div>

                            <div class="col-12 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span class="text-secondary">گرافیست</span>
                                    <input type="radio" name="position" value="گرافیست" {!! old('position') == 'گرافیست' ? 'checked' : '' !!} disabled>
                                    <span class="checkmark"></span>
                                </label>
                            </div>

                            <div class="col-12 col-md-6 col-lg-4">
                                <label class="ita-radio mb-4 text-nowrap">
                                    <span class="text-secondary">تسهیل دار</span>
                                    <input type="radio" name="position" value="تسهیل دار" {!! old('position') == 'تسهیل دار' ? 'checked' : '' !!} disabled>
                                    <span class="checkmark"></span>
                                </label>
                            </div>
                            --}}

                        </div>

                        <div class="row">
                            <div class="form-group col-12">
                                <label for="description">
                                    <strong>توضیحات</strong>
                                </label>
                                <textarea rows="4" class="form-control" name="description" id="description"
                                          placeholder="توضیحات خود را وارد نمائید"
                                          rows="2">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-sm-8 col-xl-5">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <label class="btn btn-danger" id="select-file">
                                            انتخاب پرونده
                                            <input class="d-none" type="file" name="resume" id="resume"
                                                   accept="application/pdf">
                                        </label>
                                    </div>
                                    <input type="text" class="form-control" placeholder="بارگذاری رزومه (فایل PDF)"
                                           aria-label="select resume file" aria-describedby="select-file" disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-4 col-xl-7 d-flex align-items-baseline justify-content-end">
                                <button id="submit" class="btn btn-primary-2 mx-auto mr-sm-1">ارسال</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script type="application/javascript">
        window.addEventListener('load', function () {
            $('#career-form #resume').on('change', function () {
                const filename = $(this).val().split('\\').pop();
                $(this).parent().parent().parent().find('input[type="text"]').val(filename);
            });
        });
    </script>

@endsection
