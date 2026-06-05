@extends('layouts.site')

@section('content')
	{{-- breadcrumb --}}
	<x-breadcrumb :items="$breadcrumb"></x-breadcrumb>
	{{-- breadcrumb --}}

	<div class="row">
		<div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-none col-sm-none col-tm-none col-none">
			{{-- user sidebar --}}
			<x-user-sidebar active="files"></x-user-sidebar>
			{{-- user sidebar --}}
		</div>
		<div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-12 col-sm-12 col-tm-12 col-12 border-right-1">
			<h1 class="page-title">
				<i class="fa fa-certificate"></i>
				{{ $page->title }}
			</h1>

			{{-- messages --}}
			<x-messages></x-messages>
			{{-- messages --}}

			<div class="alert alert-info">به بخش
				 <a href="{{ route('user.orders.index') }}">سفارشات</a>
				مراجعه کنید.</div>
			{{--
			<user-licenses-index></user-licenses-index>
			--}}

		</div>
	</div>
@endsection
