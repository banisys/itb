<template>
	<div class="row bg-white p-3" v-show="filterShown">
		<div class="w-100">
			<button class="btn btn-link btn-sm float-right p-0 text-danger" @click="resetFilter">بازنشانی همه</button>
			<button class="close float-left" @click="filterShown = false">&times;</button>
		</div>

		<hr class="w-100">

		<div class="col-12">
			<div class="form-group mb-0">
				<label class="label-bottom mr-4">وضعیت محصول</label>
				<div class="custom-control custom-radio custom-control-inline px-3 ml-1">
					<input type="radio"
						   id="product_condition-n"
						   name="product_condition"
						   class="custom-control-input"
						   value="n"
						   v-model="filters.pc">
					<label class="custom-control-label" for="product_condition-n">نو</label>
				</div>
				<div class="custom-control custom-radio custom-control-inline px-3 ml-1">
					<input type="radio"
						   id="product_condition-u"
						   name="product_condition"
						   class="custom-control-input"
						   value="u"
						   v-model="filters.pc">
					<label class="custom-control-label" for="product_condition-u">کارکرده</label>
				</div>
			</div>
		</div>

		<hr class="w-100">

		<div class="col-12" v-if="brands.length">
			<label>برند</label>
			<my-multi-select
				v-if="brandsShown"
				:disabled="0"
				:max="5"
				item-label="name"
				id="brands"
				:selected="[]"
				:options="brands"
				placeholder="حداکثر میتوانید 5 برند انتخاب نمائید."
				max-elements="حداکثر میتوانید 5 برند انتخاب نمائید."
				no-options="برند وارد شده یافت نشد."
				no-result="برند وارد شده یافت نشد."
				:placeholder-toggleable="true"
				@optionSelected="addBrand"
				@optionRemoved="removeBrand">
			</my-multi-select>
		</div>

		<hr class="w-100" v-if="brands.length">

		<div class="col-12 mb-3">
			<label>محل</label>
			<my-multi-select
				v-if="citiesShown"
				:disabled="0"
				:max="5"
				item-label="name"
				id="cities"
				:selected="[]"
				:options="cities"
				placeholder="حداکثر میتوانید 5 محل انتخاب نمائید."
				max-elements="حداکثر میتوانید 5 محل انتخاب نمائید."
				no-options="محل وارد شده یافت نشد."
				no-result="محل وارد شده یافت نشد."
				:placeholder-toggleable="true"
				@optionSelected="addCity"
				@optionRemoved="removeCity">
			</my-multi-select>
		</div>

		<hr class="w-100">

		<div class="col-12 mb-3">

			<label for="price-from" class="form-label">قیمت از</label>
			<input type="range"
				   class="form-range custom-range"
				   :min="0"
				   :max="maxPrice"
				   :step="Math.round(maxPrice / minPrice)"
				   id="price-from"
				   v-model="priceFrom">
			<input class="form-control num-fa" type="number" v-model="priceFrom">
			<span class="range-indicator num-fa">{{ parseInt(priceFrom).toLocaleString() }} تومان</span>

			<!-- <div id="form-wrapper">
				<div>
					<div id="debt-amount-slider" dir="ltr">

						<input type="radio" name="debt-amount" id="price-range-1" value="1">
						<label for="price-range-1" data-debt-amount="< 1000"></label>

						<input type="radio" name="debt-amount" id="price-range-2" value="2">
						<label for="price-range-2" data-debt-amount="100,000"></label>

						<input type="radio" name="debt-amount" id="price-range-3" value="3">
						<label for="price-range-3" data-debt-amount="300,000"></label>

						<input type="radio" name="debt-amount" id="price-range-4" value="4">
						<label for="price-range-4" data-debt-amount="700,000"></label>

						<input type="radio" name="debt-amount" id="price-range-5" value="5">
						<label for="price-range-5" data-debt-amount="> 1,000,000"></label>

						<div id="debt-amount-pos"></div>

					</div>
				</div>
			</div>-->

		</div>

		<div class="col-12">
			<label for="price-to" class="form-label">قیمت تا</label>
			<input type="range"
				   class="form-range custom-range"
				   :min="0"
				   :max="maxPrice"
				   :step="Math.round(maxPrice / minPrice)"
				   id="price-to"
				   v-model="priceTo">
			<input class="form-control num-fa" type="number" v-model="priceTo">
			<span class="range-indicator num-fa">{{ parseInt(priceTo).toLocaleString() }} تومان</span>
		</div>

		<hr class="w-100">

		<div class="col-12">
			<div class="custom-control custom-checkbox px-3 ml-1">
				<input type="checkbox" class="custom-control-input" id="only-sellers" v-model="filters.os">
				<label class="custom-control-label" for="only-sellers">فقط آگهی های فروشگاه ها</label>
			</div>
		</div>

		<hr class="w-100">

		<div class="col-12">
			<div class="custom-control custom-checkbox px-3 ml-1">
				<input type="checkbox" class="custom-control-input" id="has-image" v-model="filters.hi">
				<label class="custom-control-label" for="has-image">فقط آگهی های دارای تصویر</label>
			</div>
		</div>

		<hr class="w-100">

		<div class="col-12">
			<div class="custom-control custom-checkbox px-3 ml-1">
				<input type="checkbox" class="custom-control-input" id="only-liftups" v-model="filters.l">
				<label class="custom-control-label" for="only-liftups">فقط آگهی های آسانسور شده</label>
			</div>
		</div>

		<hr class="w-100">

		<div class="col-12">
			<div class="custom-control custom-checkbox px-3 ml-1">
				<input type="checkbox" class="custom-control-input" id="except-deals" v-model="exceptDeals">
				<label class="custom-control-label" for="except-deals">حذف توافقی ها</label>
			</div>
		</div>

		<hr class="w-100">

		<div class="col-12 ml-2 pl-4">
			<button class="btn btn-link btn-sm float-right p-0 text-danger" @click="exchanges = null" v-if="exchanges != null">بازنشانی</button>
			<div class="form-group">
				<div class="custom-control custom-radio custom-control-inline p-0 mr-4">
					<input type="radio"
						   id="except-exchanges"
						   name="exchanges"
						   class="custom-control-input"
						   value="ee"
						   v-model="exchanges">
					<label class="custom-control-label ml-1" for="except-exchanges">حذف معاوضه ها</label>
				</div>
				<div class="custom-control custom-radio custom-control-inline p-0 m-0">
					<input type="radio"
						   id="only-exchanges"
						   name="exchanges"
						   class="custom-control-input"
						   value="oe"
						   v-model="exchanges">
					<label class="custom-control-label" for="only-exchanges">فقط معاوضه ها</label>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
	export default {
		name: "filter-ads"

	}
</script>