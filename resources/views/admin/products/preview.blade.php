@extends('layouts.site')

@section('content')
	<div class="row">
		<div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-none col-sm-none col-tm-none col-none">
		</div>
		<div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-12 col-sm-12 col-tm-12 col-12 border-right-1">
			<div class="row">
				<div class="col col-product-image text-center" dir="ltr" style="direction: ltr">

					{{-- images --}}
					<product-images :images="{{ $images }}" width="328" height="232"
									title="{{ $product->name_fa }}"></product-images>
					{{-- images --}}

				</div>
				<div class="col col-product-name">
					<h1 class="page-title">
						<span class="product-name-fa">{{ $product->name_fa }}</span>
						<span class="product-name-en">{{ $product->name_en }}</span>
					</h1>


					{{-- category --}}
					@if ($category)
						<div class="row mt-4">
							<div class="col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-6 col-tm-12 col-12">
								دسته:
								<a href="{{ $category->parent->link }}">
									{{ $category->parent->name }}
								</a>
							</div>
							<div class="col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-6 col-tm-12 col-12">
								زیردسته:
								<a href="{{ $category->link }}">
									{{ $category->name }}
								</a>
							</div>
						</div>
					@endif
					{{-- category --}}


					{{-- short_description --}}
					<div class="product-short-description mt-4 mb-4">
						{!! $product->short_description !!}
					</div>
					{{-- short_description --}}


				</div>
			</div>

			{{-- description --}}
			<div class="mt-5">
				<div class="scroll-anchor">
					<a id="descriptionAnchor" class="anchor-point"></a>
				</div>

				<div class="product-description">
					{!! $product->description !!}
				</div>
			</div>
			{{-- description --}}

		</div>
	</div>
@endsection


