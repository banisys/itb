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
				ایجاد تیکت پشتیبانی
			</h1>

			{{-- messages --}}
			<x-messages></x-messages>
			{{-- messages --}}

			<form method="post" action="{{ route('user.tickets.store') }}">
				@csrf
				@method('POST')

				<div class="form-row">

					{{-- subject --}}
					<div class="form-group col-8">
						<label for="subject">موضوع <span class="text-danger">*</span></label>
						<input type="text" id="subject" name="subject"
									 class="form-control @error('subject') is-invalid @enderror" required autofocus>
						@if ($errors->has('subject'))
							<span class="text-danger text-sm">
								@lang($errors->first('subject'))
							</span>
						@endif
					</div>

					{{-- priority --}}
					<div class="form-group col-4">
						<label for="priority">اهمیت <span class="text-danger">*</span></label>
						<select id="priority" name="priority"
										class="form-control @error('subject') is-invalid @enderror">
							<option value="n">متوسط</option>
							<option value="i">مهم</option>
							<option value="f">فوری</option>
						</select>
						@if ($errors->has('priority'))
							<span class="text-danger text-sm">
								@lang($errors->first('priority'))
							</span>
						@endif
					</div>

					{{-- text --}}
					<div class="form-group col-12">
						<label for="text">متن <span class="text-danger">*</span> (کمتر از 1000 کاراکتر)</label>
						<textarea id="text" name="text" class="form-control @error('text') is-invalid @enderror"
											required rows="7" placeholder="متن را اینجا وارد کنید">{{ old('text') }}</textarea>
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
					ارسال
				</button>
				<a href="{{ route('user.tickets.index') }}" class="mr-1 btn btn-danger">
					<i class="fa fa-close"></i>
					انصراف
				</a>
			</form>
		</div>
	</div>
@endsection