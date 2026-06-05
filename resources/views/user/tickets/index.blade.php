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
				{{ $page->title }}
			</h1>

			{{-- messages --}}
			<x-messages></x-messages>
			{{-- messages --}}

			<p><b>لطفا قبل از ایجاد تیکت:</b></p>
			<div class="alert alert-info">
				<ul>
					<li>از ارسال تیکت تکراری بپرهیزید.</li>
					<li>هر مشکل یا موضوع را روی همان تیکت پیگیری کنید.</li>
					<li>برای مشکل یا موضوع جدید، تیکت جدید ایجاد کنید.</li>
				</ul>
				<div class="text-center">
					<a href="{{ route('user.tickets.create') }}" class="btn btn-primary">ایجاد تیکت</a>
				</div>
			</div>


			<hr />
			<user-tickets-index></user-tickets-index>

		</div>
	</div>
@endsection
