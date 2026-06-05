@component('mail::message')
# @lang('Hello dear :name!', ['name' => $user->name])

این یک تست است!

@lang('Regards'),<br>{{ config('app.name') }}
@endcomponent


