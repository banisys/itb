@extends('layouts.back')

@section('content')
<div class="container">
	@component('layouts.components.messages') @endcomponent
	<form id="ads-store" method="post" action="{{route('admin.ads.update', ['ad' => $ad->parent_id ?? $ad->id])}}" enctype="multipart/form-data">
		@csrf
		@method('patch')
		<input type="text" name="title" placeholder="عنوان" value="{{old('title', $ad->title)}}">

		<br><br>

		<ad-categories :categories="{{ json_encode($categories) }}"
			:old-category-id="{{ intval(old('category_id', $ad->category_id)) }}"
			:old-cfields="{{ json_encode($oldCfields ?? []) }}"
			:old-cfield-label="{{ json_encode($oldCfieldLabels ?? []) }}"
			:old-brand-id="{{ intval(old('brand_id', $ad->brand_id)) }}"
			:old-product-id="{{ intval(old('product_id', $ad->product_id)) }}">
		</ad-categories>

		<br><br>

		<div data-category_id="{{ old('category_id', $ad->category_id) }}" id="cfields"></div>

		<ad-districts :states="{{ json_encode($states) }}"
			:old-city-id="{{ intval(old('city_id', $ad->district->city->id)) }}"
			:old-district-id="{{ intval(old('district_id', $ad->district_id)) }}"></ad-districts>

		<br><br>

		<ad-uploads for-edit="true"
			:temp-image-uploaded="{{ old('temp_image_uploaded') ? 'true' : 'false' }}"
			:temp-image="{{ json_encode(Session::get('ad_temp_images', [])) }}"
			:image="{{ json_encode($ad->images) }}"
			image-count="1"
			request-to="{{ route('admin.ads.upload-image', ['ad' => $ad->parent_id ?? $ad->id]) }}"
			delete-route="{{ substr(route('admin.ads.delete-image', ['id' => 0]), 0, -2) }}"
			user-id="{{ $ad->user_id }}"
			multiple="true"
			upload-button="true"
			label="تصویر آگهی"></ad-uploads>

		<br>

		<select name="guaranty_id">
			<option value="">گارانتی را انتخاب نمائید</option>
			@foreach($guaranties as $guaranty)
				<option @if($guaranty->id == old('guaranty_id', $ad->guaranty_id)) selected @endif value="{!!$guaranty->id!!}">{!!$guaranty->name!!}</option>
			@endforeach
		</select>

		<input class="{!!old('guaranty_id', $ad->guaranty_id) ? '' : 'collapse'!!}"
			type="text"
			name="guaranty_duration"
			placeholder="مدت گارانتی (ماه)"
			value={{old('guaranty_duration', $ad->duration)}}>

		<br><br>

		<label>
			خرید
			<input type="radio"
				name="ad_type"
				value="b"
				{!! old('ad_type', $ad->ad_type) === 'b' ? 'checked' : '' !!}>
		</label>
		<label>
			معاوضه
			<input type="radio"
				name="ad_type"
				value="e"
				{!! old('ad_type', $ad->ad_type) === 'e' ? 'checked' : '' !!}>
		</label>
		<label>
			فروش
			<input type="radio"
				name="ad_type"
				value="s"
				{!! old('ad_type', $ad->ad_type) === 's' ? 'checked' : '' !!}>
		</label>

		<br><br>

		<label>
			توافقی
			<input type="radio"
				name="price_type"
				value="d"
				{!! old('price_type', $ad->price_type) === 'd' ? 'checked' : '' !!}>
		</label>
		<label>
			رایگان
			<input type="radio"
				name="price_type"
				value="f"
				{!! old('price_type', $ad->price_type) === 'f' ? 'checked' : '' !!}>
		</label>
		<label>
			قیمت
			<input type="radio"
				name="price_type"
				value="p"
				{!! old('price_type', $ad->price_type) === 'p' ? 'checked' : '' !!}>
		</label>

		<input class="{!!old('price_type', $ad->price_type) === 'p' ? '' : 'collapse'!!}"
			type="text"
			name="price"
			value="{{ old('price_type', $ad->price_type) === 'p' ? old('price', $ad->price) : '' }}"
			placeholder="قیمت">

		<br><br>

		<label>
			اصل
			<input type="radio"
				name="genuineness"
				value="o"
				{!! old('genuineness', $ad->genuineness) === 'o' ? 'checked' : '' !!}>
		</label>
		<label>
			کپی
			<input type="radio"
				name="genuineness"
				value="c"
				{!! old('genuineness', $ad->genuineness) === 'c' ? 'checked' : '' !!}>
		</label>
		<label>
			های کپی
			<input type="radio"
				name="genuineness"
				value="h"
				{!! old('genuineness', $ad->genuineness) === 'h' ? 'checked' : '' !!}>
		</label>

		<br><br>

		<label>
			آسانسور
			<input type="checkbox"
				name="liftup"
				{!!old('liftup', $ad->liftup) == '1' ? 'checked' : '' !!}>
		</label>

		<label>
			ویژه
			<input type="checkbox"
				name="special"
				{!!old('special', $ad->special) == '1' ? 'checked' : '' !!}>
		</label>

		<br><br>

		<input type="text"
			name="publish_date"
			value="{{ old('publish_date', $ad->publish_date) }}"
			placeholder="تاریخ انتشار">

		<input type="text"
			name="ad_expiration_date"
			value="{{ old('ad_expiration_date', $ad->ad_expiration_date) }}"
			placeholder="تاریخ انقضا">

		<br><br>

		<label>
			نو
			<input type="radio"
				name="product_condition"
				value="n"
				{!!old('product_condition', $ad->product_condition) === 'n' ? 'checked' : '' !!}>
		</label>
		<label>
			کارکرده
			<input type="radio"
				name="product_condition"
				value="u"
				{!!old('product_condition', $ad->product_condition) === 'u' ? 'checked' : '' !!}>
		</label>
		<label>
			نیاز به تعمیر
			<input type="radio"
				name="product_condition"
				value="nr"
				{!!old('product_condition', $ad->product_condition) === 'nr' ? 'checked' : '' !!}>
		</label>

		<br><br>

		<textarea name="sell_reason" placeholder="دلیل فروش؟">{{old('sell_reason', $ad->sell_reason)}}</textarea>
		
		<br><br>
		
		<textarea name="description" placeholder="توضیحات">{{old('description', $ad->description)}}</textarea>

		<br><br>

		<label>مخصوص آگهی‌های ویژه</label>
		<input type="text" name="link" placeholder="لینک به محصول شما" value="{{old('link', $ad->link)}}">

		<br><br>

		<input class="timepicker"
			type="text"
			name="can_answer_from"
			placeholder="زمان پاسخگویی از"
			value="{{old('can_answer_from', $ad->can_answer_from)}}">
		<input class="timepicker"
			type="text"
			name="can_answer_to"
			placeholder="زمان پاسخگویی تا"
			value="{{old('can_answer_to', $ad->can_answer_to)}}">

		<br><br>

		<ad-tags :all-tags="{{$tags}}"
			:old-tags="{{old('tags') ? json_encode(old('tags')) : json_encode($ad->tags->pluck('id')->toArray())}}"
			:old-tags-string="{{old('tags_string') ? json_encode(old('tags_string')) : json_encode([])}}"></ad-tags>

		<br><br><br>

		<label>رنک آگهی</label>
		<input type="text"
			name="ad_rank"
			value="{{old('ad_rank', $ad->ad_rank)}}">

		<button class="btn btn-primary" id="ads-store-submit">Go</button>
		<a id="ads-store-cancel" class="btn btn-danger" href="{{route('site.home')}}">Cancel</a>
	</form>
</div>

<script type="application/javascript">
    window.onload = function() {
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
    }
</script>
@endsection