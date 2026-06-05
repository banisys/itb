<button class="btn btn-sm dropdown-toggle login-register-{{ $layout }}" type="button"
        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
    <i class="it it-user-login"></i>
    <span class="text-truncate">ورود / عضویت</span>
</button>
<div class="dropdown-menu dropdown-menu-{{ $layout }}">
    <a class="dropdown-item" href="{{ route('login') }}">ورود</a>
    <a class="dropdown-item" href="{{ route('register') }}">عضویت</a>
{{--    <div role="separator" class="dropdown-divider"></div>--}}
{{--    <a class="dropdown-item" href="{{ route('password.request') }}">بازیابی رمز عبور</a>--}}
</div>

