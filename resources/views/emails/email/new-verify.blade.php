@component('mail::message')
# @lang('Hello dear :name!', ['name' => $user->name])


 برای فعال سازی ایمیل حساب خود از کد
{{ $user->activation_code }}
استفاده کنید.

@lang('Regards'),<br>{{ config('app.name') }}
@endcomponent


