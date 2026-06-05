@extends('layouts.front')

@section('content')
<div class="container">
    @component('layouts.components.messages') @endcomponent
	<form id="ads-store" method="post" action="{{route('seller.ads.store')}}" enctype="multipart/form-data">
		@csrf
		<input type="text" name="title" placeholder="عنوان" value="{{old('title', isset($draftAd) ? $draftAd->title : null)}}">

		<br><br>

		<ad-categories :categories="{{ json_encode($categories) }}"
			:old-category-id="{{ intval(old('category_id', isset($draftAd) ? $draftAd->category_id : null)) }}"
			:old-cfields="{{ json_encode($oldCfields ?? []) }}"
			:old-cfield-label="{{ json_encode($oldCfieldLabels ?? []) }}"
			:old-brand-id="{{ intval(old('brand_id', isset($draftAd) && $draftAd->brand_id ? $draftAd->brand_id : 0)) }}"
			:old-product-id="{{ intval(old('product_id', isset($draftAd) && $draftAd->product_id ? $draftAd->product_id : 0)) }}">
		</ad-categories>

		<br><br>

		<div data-category_id="{{old('category_id', isset($draftAd) ? $draftAd->category_id : null)}}" id="cfields"></div>

		<ad-districts :states="{{ json_encode($states) }}"
			:old-city-id="{{ intval(old('city_id', isset($draftAd) && $draftAd->district ? $draftAd->district->city->id : 0)) }}"
			:old-district-id="{{ intval(old('district_id', isset($draftAd) ? $draftAd->district_id : 0)) }}"></ad-districts>

		<br><br>

		<ad-uploads :image="{{ isset($draftAd) ? json_encode($draftAd->images) : json_encode([]) }}"
			image-count="1"
			request-to="{{ route('seller.ads.upload-image') }}"
			delete-route="{{ substr(route('seller.ads.delete-image', ['id' => 0]), 0, -2) }}"
			multiple="true"
			upload-button="true"
			label="تصویر آگهی"></ad-uploads>

		<br>

		<select name="guaranty_id">
			<option value="">گارانتی را انتخاب نمائید</option>
			@foreach($guaranties as $guaranty)
				<option @if($guaranty->id == old('guaranty_id', isset($draftAd) ? $draftAd->guaranty_id : null)) selected @endif value="{!!$guaranty->id!!}">{!!$guaranty->name!!}</option>
			@endforeach
		</select>

		<input class="{!!old('guaranty_id', isset($draftAd) ? $draftAd->guaranty_id : null) ? '' : 'collapse'!!}"
			type="text"
			name="guaranty_duration"
			placeholder="مدت گارانتی (ماه)"
			value={{old('guaranty_duration', isset($draftAd) ? $draftAd->duration : null)}}>

		<br><br>

		<label>
			خرید
			<input type="radio"
				name="ad_type"
				value="b"
				{!!old('ad_type', isset($draftAd) ? $draftAd->ad_type : null) === 'b' ? 'checked' : '' !!}>
		</label>
		<label>
			معاوضه
			<input type="radio"
				name="ad_type"
				value="e"
				{!!old('ad_type', isset($draftAd) ? $draftAd->ad_type : null) === 'e' ? 'checked' : '' !!}>
		</label>
		<label>
			فروش
			<input type="radio"
				name="ad_type"
				value="s"
				{!!old('ad_type', isset($draftAd) ? $draftAd->ad_type : null) === 's' ? 'checked' : '' !!}>
		</label>

		<br><br>

		<label>
			توافقی
			<input type="radio"
				name="price_type"
				value="d"
				{!!old('price_type', isset($draftAd) ? $draftAd->price_type : null) === 'd' ? 'checked' : '' !!}>
		</label>
		<label>
			رایگان
			<input type="radio"
				name="price_type"
				value="f"
				{!!old('price_type', isset($draftAd) ? $draftAd->price_type : null) === 'f' ? 'checked' : '' !!}>
		</label>
		<label>
			قیمت
			<input type="radio"
				name="price_type"
				value="p"
				{!!old('price_type', isset($draftAd) ? $draftAd->price_type : null) === 'p' ? 'checked' : '' !!}>
		</label>

		<input class="{!!old('price_type', isset($draftAd) ? $draftAd->price_type : null) === 'p' ? '' : 'collapse'!!}"
			type="text"
			name="price"
			value="{{ old('price_type', isset($draftAd) ? $draftAd->price_type : null) === 'p' ? old('price', isset($draftAd) ? $draftAd->price : null) : '' }}"
			placeholder="قیمت">

		<br><br>

		<label>
			اصل
			<input type="radio"
				name="genuineness"
				value="o"
				{!!old('genuineness', isset($draftAd) ? $draftAd->genuineness : null) === 'o' ? 'checked' : '' !!}>
		</label>
		<label>
			کپی
			<input type="radio"
				name="genuineness"
				value="c"
				{!!old('genuineness', isset($draftAd) ? $draftAd->genuineness : null) === 'c' ? 'checked' : '' !!}>
		</label>
		<label>
			های کپی
			<input type="radio"
				name="genuineness"
				value="h"
				{!!old('genuineness', isset($draftAd) ? $draftAd->genuineness : null) === 'h' ? 'checked' : '' !!}>
		</label>

		<br><br>

		<label>
			فوری
			<input type="checkbox"
				name="urgent"
				{!!old('urgent', isset($draftAd) ? $draftAd->urgent : null) == '1' ? 'checked' : '' !!}>
		</label>

		<label>
			ویژه
			<input type="checkbox"
				name="special"
				{!!old('special', isset($draftAd) ? $draftAd->special : null) == '1' ? 'checked' : '' !!}>
		</label>

		<br><br>

		<input type="text"
			name="publish_date"
			value="{{ old('publish_date', isset($draftAd) ? $draftAd->publish_date : null) }}"
			placeholder="تاریخ انتشار">

		<input type="text"
			name="ad_expiration_date"
			value="{{ old('ad_expiration_date', isset($draftAd) ? $draftAd->ad_expiration_date : null) }}"
			placeholder="تاریخ انقضا">

		{{-- <label>
			منتشر شود
			<input type="radio"
				name="status"
				value="p"
				{!!old('status', isset($draftAd) ? $draftAd->status : null) === 'p' ? 'checked' : '' !!}>
		</label>
		<label>
			منتشر نشود
			<input type="radio"
				name="status"
				value="u"
				{!!old('status', isset($draftAd) ? $draftAd->status : null) === 'u' ? 'checked' : '' !!}>
		</label> --}}

		<br><br>

		<label>
			نو
			<input type="radio"
				name="product_condition"
				value="n"
				{!!old('product_condition', isset($draftAd) ? $draftAd->product_condition : null) === 'n' ? 'checked' : '' !!}>
		</label>
		<label>
			کارکرده
			<input type="radio"
				name="product_condition"
				value="u"
				{!!old('product_condition', isset($draftAd) ? $draftAd->product_condition : null) === 'u' ? 'checked' : '' !!}>
		</label>
		<label>
			نیاز به تعمیر
			<input type="radio"
				name="product_condition"
				value="nr"
				{!!old('product_condition', isset($draftAd) ? $draftAd->product_condition : null) === 'nr' ? 'checked' : '' !!}>
		</label>

		<br><br>

		<textarea name="sell_reason" placeholder="دلیل فروش؟">{{old('sell_reason', isset($draftAd) ? $draftAd->sell_reason : null)}}</textarea>

		<br><br>

		<textarea name="description" placeholder="توضیحات">{{old('description', isset($draftAd) ? $draftAd->description : null)}}</textarea>

		<br><br>

		<label>مخصوص آگهی‌های ویژه</label>
		<input type="text" name="link" placeholder="لینک به محصول شما" value="{{old('link', isset($draftAd) ? $draftAd->link : null)}}">

		<br><br>

		<input class="timepicker"
			type="text"
			name="can_answer_from"
			placeholder="زمان پاسخگویی از"
			value="{{old('can_answer_from', isset($draftAd) ? $draftAd->can_answer_from : null)}}">
		<input class="timepicker"
			type="text"
			name="can_answer_to"
			placeholder="زمان پاسخگویی تا"
			value="{{old('can_answer_to', isset($draftAd) ? $draftAd->can_answer_to : null)}}">

		<br><br>

		<ad-tags :all-tags="{{$tags}}"
			:old-tags="{{old('tags') ? json_encode(old('tags')) : json_encode(isset($draftAd) ? $draftAd->tags->pluck('id')->toArray() : [])}}"
			:old-tags-string="{{old('tags_string') ? json_encode(old('tags_string')) : json_encode([])}}"></ad-tags>

		<button class="btn btn-primary" id="ads-store-submit" onclick="clearInterval(adTempStore)">Go</button>
		<a id="ads-store-cancel" class="btn btn-danger" href="{{route('site.home')}}">Cancel</a>
	</form>
</div>

<script type="application/javascript">
	window.onload = function() {
		requestTo = "{{ route('seller.ads.temp-store') }}";
		adTempStore = setInterval(function() {
			formData = new FormData(document.getElementById('ads-store'));
			axios.post(requestTo, formData)
                .then(function (response) {
                    console.log(response);
                })
                .catch(function (error) {
                    console.log(error);
                });
		}, 10000);

		$('#ads-store-submit').on('click', function(e) {
            e.preventDefault();

            $('[type="checkbox"]').is(':checked') ? $('[type="checkbox"]').val('1') : $('[type="checkbox"]').val('0');

            $('#ads-store').trigger('submit');
        });

        $(document).on('change', '[name="guaranty_id"]', function() {
            if($(this).val() != '') {
                $('[name="guaranty_duration"]').slideDown();
            } else {
                $('[name="guaranty_duration"]').val('').slideUp();
            }
        });

        $(document).on('change', '[name="price_type"]', function() {
            if($(this).val() == 'p') {
                $('[name="price"]').slideDown();
            } else {
                $('[name="price"]').val('').slideUp();
            }
        });
	};
</script>

@endsection
