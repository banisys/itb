@component('mail::message')
	# Invoice Paid

	Your invoice has been paid!

	@component('mail::button', ['url' => route('site.register.activate', ['link' => $user->activation_link]) . '?email=' . $user->email])
		View Invoice
	@endcomponent

	Thanks,<br>
	{{ config('app.name') }}
@endcomponent