@component('mail::message')
# کاربر گرامی،

یک درخواست از ایمیل شما برای دریافت کد فعال سازی به دست ما رسیده است.

لطفا برای فعال سازی ایمیلتان از کد
{{ $user->activation_code }}
استفاده کنید و یا اینکه مستقیما روی لینک زیر کلیک کنید.

@component('mail::button', ['url' => route('verify.email', ['code' => $user->activation_code]) . '?email=' . $user->email, 'color' => 'blue'])
    <span style="font-size:16px;">{{ $user->activation_code }}</span>
@endcomponent

اگر این درخواست از طرف شما ارسال نشده ممکن است شخصی سهوا یا عمدا از ایمیل شما برای ثبت نام در سایت آی تی بازار استفاده کرده باشد.
در این صورت لطفا این ایمیل را نادیده گرفته و حذف کنید.

اطلاعات بیشتر راجع به این درخواست در زیر ارائه شده است.

<div dir="ltr" style="direction: ltr">
    <strong>EMAIL: </strong>{{ $user->email }}
</div>

<div dir="ltr" style="direction: ltr">
<strong>TIME: </strong>{{ $time }}
</div>

<div dir="ltr" style="direction: ltr">
<strong>IP Address: </strong>{{ $ip }}
</div>
<br>
<div style="font-size:12px;">اگر لینک بالا کار نمی کند، لینک زیر را کپی کرده و در نوار آدرس مرورگرتان بچسبانید.</div>
<div style="font-size:12px;">{{ route('verify.email', ['code' => $user->activation_code]) . '?email=' . $user->email }}</div>
<br>

با احترام,<br>آی تی بازار - ذره بین مقایسه قیمت کالاهای دیجیتال<br>ITBazar

@endcomponent


