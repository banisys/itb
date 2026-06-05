@extends('layouts.front')

@section('content')
    {{-- breadcrumb --}}
    @component('layouts.components.breadcrumb', ['items' => $breadcrumb])
    @endcomponent
    {{-- breadcrumb --}}

    <div class="container">
        <h1 class="page-title">
            <i class="fa fa-key mr-1"></i>تغییر رمز
        </h1>
        <div class="bg-white p-3 rounded shadow-sm mb-4">

            @component('layouts.components.messages') @endcomponent

            <div class="alert alert-info">
                <ul>
                    <li>رمز عبور باید حداقل 6 کاراکتر باشد.</li>
                    <li>برای امنیت بیشتر رمز را بصورت ترکیبی از حروف کوچک و بزرگ و عدد و کاراکتر انتخاب کنید.</li>
                </ul>
            </div>

            <form method="post" action="{{ route('seller.password.update') }}" autocomplete="off">
                @csrf
                @method('PATCH')

                <div style="max-width: 500px" class="mt-5 ml-auto mr-auto">

                    {{-- old_password --}}
                    <div class="form-group form-group-password">
                        <input id="old_password" type="password"
                               class="form-control @error('old_password') is-invalid @enderror"
                               name="old_password" required placeholder="رمز عبور کنونی" autocomplete="off">
                        <i class="btn btn-lg it it-view text-lg text-secondary" @click="showPassword($event, 'old_password')"></i>

                        @error('old_password')
                            <span class="invalid-feedback" role="alert">
                                <strong>@lang($message)</strong>
                            </span>
                        @enderror
                    </div>

                    {{-- new_password --}}
                    <div class="form-group form-group-password">
                        <input id="new_password" type="password"
                               class="form-control @error('new_password') is-invalid @enderror"
                               name="new_password" required placeholder="رمز عبور جدید" autocomplete="off">
                        <i class="btn btn-lg it it-view text-lg text-secondary" @click="showPassword($event, 'new_password')"></i>

                        @error('new_password')
                        <span class="invalid-feedback" role="alert">
                                <strong>@lang($message)</strong>
                            </span>
                        @enderror
                    </div>

                    {{-- ret_password --}}
                    <div class="form-group form-group-password">
                        <input id="ret_password" type="password"
                               class="form-control @error('ret_password') is-invalid @enderror"
                               name="ret_password" required placeholder="تکرار رمز عبور جدید" autocomplete="off">
                        <i class="btn btn-lg it it-view text-lg text-secondary" @click="showPassword($event, 'ret_password')"></i>

                        @error('ret_password')
                        <span class="invalid-feedback" role="alert">
                                <strong>@lang($message)</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <button class="btn btn-primary mr-1" type="submit" name="save" value="apply">
                            <i class="fa fa-save"></i> @lang('Save')</button>
                        <a class="btn btn-danger" href="{{ route('seller.index') }}">
                            <i class="fa fa-close"></i>
                            @lang('Cancel')
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
