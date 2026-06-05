@extends('layouts.site')

@section('content')
	{{-- breadcrumb --}}
	<x-breadcrumb :items="$breadcrumb"></x-breadcrumb>
	{{-- breadcrumb --}}

	<div class="row">
		<div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-none col-sm-none col-tm-none col-none">
			{{-- user sidebar --}}
			<x-user-sidebar active="dashboard"></x-user-sidebar>
			{{-- user sidebar --}}
		</div>
		<div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-12 col-sm-12 col-tm-12 col-12 border-right-1">
			<h1 class="page-title">
				<i class="fa fa-dashboard"></i>
				{{ $page->title }}
			</h1>

			{{-- messages --}}
			<x-messages></x-messages>
			{{-- messages --}}

			<div class="row no-gutters dashboard-icons mt-5">
				<div class="col dashboard-icon">
					<a href="{{ route('user.orders.index') }}" class="text-dark">
						<i class="fa fa-file-text-o text-dark"></i>
						<span class="label">سفارشات</span>
						@if($orders_pay_count)
							<span class="badge">{{ $orders_pay_count }}</span>
						@endif
					</a>
				</div>

				{{--
				<div class="col dashboard-icon">
					<a href="{{ route('user.files.index') }}" class="text-dark">
						<i class="fa fa-download text-dark"></i>
						<span class="label">فایل های خریداری شده</span>
						@if($files_buy_count)
							<span class="badge">{{ $files_buy_count }}</span>
						@endif
					</a>
				</div>

				<div class="col dashboard-icon">
					<a href="{{ route('user.licenses.index') }}" class="text-dark">
						<i class="fa fa-certificate text-dark"></i>
						<span class="label">لایسنس ها</span>
						@if($licenses_count)
							<span class="badge">{{ $licenses_count }}</span>
						@endif
					</a>
				</div>
				--}}

				<div class="col dashboard-icon">
					<a href="{{ route('user.tickets.index') }}" class="text-dark">
						<i class="fa fa-life-ring text-dark"></i>
						<span class="label">تیکت های پشتیبانی</span>
						@if($tickets_answer_count)
							<span class="badge">{{ $tickets_answer_count }}</span>
						@endif
					</a>
				</div>

				<div class="col dashboard-icon">
					<a href="{{ route('site.products.index') }}" class="text-dark">
						<i class="fa fa-cubes text-dark"></i>
						<span class="label">محصولات</span>
					</a>
				</div>

				<div class="col dashboard-icon">
					<a href="{{ route('user.logout') }}" class="text-dark">
						<i class="fa fa fa-sign-out text-dark"></i>
						<span class="label">خروج</span>
					</a>
				</div>
			</div>
		</div>
	</div>
@endsection
