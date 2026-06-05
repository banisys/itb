@extends('layouts.site')

@section('content')
	{{-- breadcrumb --}}
	<x-breadcrumb :items="$breadcrumb"></x-breadcrumb>
	{{-- breadcrumb --}}

	<div class="row">
		<div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-none col-sm-none col-tm-none col-none">
			{{-- user sidebar --}}
			<x-user-sidebar active="tickets"></x-user-sidebar>
			{{-- user sidebar --}}
		</div>
		<div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-12 col-sm-12 col-tm-12 col-12 border-right-1">
			<h1 class="page-title">
				<i class="fa fa-life-ring"></i>
				تیکت شماره {{ $ticket->number }}
			</h1>


			<div class="form-row">
				<div class="form-group col-xx-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12">
					<div class="form-row">
						<label class="col-xl-2 col-lg-2 col-md-4 col-sm-12 col-12">موضوع:</label>
						<div class="col-xl-10 col-lg-10 col-md-8 col-sm-12 col-12 font-weight-bold text-secondary">{{ $ticket->subject }}</div>
					</div>
				</div>
				<div class="form-group col-xx-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
					<div class="form-row">
						<label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">شماره تیکت:</label>
						<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12 text-secondary">{{ $ticket->number }}</div>
					</div>
				</div>
				<div class="form-group col-xx-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
					<div class="form-row">
						<label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">تاریخ ایجاد:</label>
						<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12 num-fa text-secondary">
							<i class="fa fa-calendar"></i>
							{{ \Morilog\Jalali\Jalalian::forge($ticket->created_at)->format('%A %d %B %Y') }}
							<i class="fa fa-clock-o"></i>
							{{ \Morilog\Jalali\Jalalian::forge($ticket->created_at)->format('H:i') }}
						</div>
					</div>
				</div>
				<div class="form-group col-xx-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
					<div class="form-row">
						<label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">اهمیت:</label>
						<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12 text-secondary">{{ \App\Ticket::$priorities[$ticket->priority]['title'] }}</div>
					</div>
				</div>
				<div class="form-group col-xx-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
					<div class="form-row">
						<label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12">وضعیت:</label>
						<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12 text-secondary">
								 <span class="btn btn-sm btn-no-btn {{ \App\Ticket::$statuses[$ticket->status]['color'] }}">
									{{ \App\Ticket::$statuses[$ticket->status]['title'] }}
								 </span>
						</div>
					</div>
				</div>
			</div>

			@if ($ticket->status === 'c')
				<div class="alert alert-info">
					این تیکت بسته شده است. جهت بازگشایی آن، باید پاسخی ارسال کنید.
				</div>
			@endif

			<hr/>

			{{-- messages --}}
			<x-messages></x-messages>
			{{-- messages --}}

			{{-- reply --}}
			<form method="post" action="{{ route('user.tickets.update', $ticket->number) }}">
				@csrf
				@method('PATCH')

				<div class="form-row">

					<div class="form-group col-12">
						<label for="text">پاسخ <span class="text-danger">*</span> (کمتر از 1000 کاراکتر)</label>
						<textarea id="text" name="text" class="form-control @error('text') is-invalid @enderror"
											required rows="7" placeholder="پاسخ را اینجا وارد کنید">{{ old('text') }}</textarea>
						<input-char-counter el="#text" :count="1000"></input-char-counter>
						@if ($errors->has('text'))
							<span class="text-danger text-sm">
								@lang($errors->first('text'))
							</span>
						@endif
					</div>
				</div>

				<button type="submit" class="btn btn-success">
					<i class="fa fa-paper-plane"></i>
					ارسال پاسخ
				</button>
				<a href="{{ route('user.tickets.index') }}" class="mr-1 btn btn-danger">
					<i class="fa fa-close"></i>
					انصراف
				</a>
			</form>
			{{-- reply --}}

			<hr/>

			{{-- ticket replies --}}
			@foreach ($ticket->ticketReplies as $ticketReply)
				<div class="shadow-sm rounded mb-3 {{ $ticketReply->sender_id === $user->id ? 'table-primary' : 'bg-other table-secondary' }}">
					<div class="border-bottom-1 p-2">
						<span class="font-weight-bold">
							<i class="fa fa-user fa-lg"></i>
							{{ $ticketReply->sender->name }}
						</span>

						<span class="text-sm float-left num-fa">
							<i class="fa fa-calendar"></i>
							{{ \Morilog\Jalali\Jalalian::forge($ticketReply->created_at)->format('%A %d %B %Y') }}
							<i class="fa fa-clock-o"></i>
							{{ \Morilog\Jalali\Jalalian::forge($ticketReply->created_at)->format('H:i') }}
						</span>
					</div>
					<div class="p-3">
						<pre class="text">{!! $ticketReply->text !!}</pre>
					</div>
				</div>
			@endforeach
			{{-- ticket replies --}}

		</div>
	</div>



	{{--




			<div class="card">
					<h5 class="card-header">
							{{ $product->name }}
							<a href="{{ $product->link }}" class="btn float-right btn-sm btn-primary"
								 target="_blank"><i class="fa fa-eye"></i></a>

							<a href="{{ $price->user->seller->link }}" class="btn btn-link"
								 target="_blank">
									{{ $price->user->seller->store_name }}
									<i class="fa fa-external-link"></i>
							</a>
					</h5>
					<div class="card-body">
							@include('admin.prices.form')
					</div>
					<div class="card-footer">
							@component('layouts.components.admin-buttons', ['modelclass' => 'App\Price'])
									{{ route('admin.prices.index') }}
							@endcomponent
					</div>
			</div>

	--}}
@endsection


