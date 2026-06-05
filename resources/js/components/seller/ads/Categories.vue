<template>
	<div>
		<select name="category_id" autocomplete="off" @change="getCategoryBrands">
			<option value="">دسته بندی را انتخاب نمائید</option>
			<optgroup v-for="category in categories" :key="category.id" :label="category.name">
				<option
					v-for="subCategory in category.children"
					:key="subCategory.id"
					:value="subCategory.id"
					:selected="subCategory.id == oldCategoryId">
					{{subCategory.name}}
				</option>
			</optgroup>
		</select>

		<br>

		<select name="brand_id" @change="getCategoryProducts" v-if="brands.length">
			<option value="">برند را انتخاب نمائید</option>
			<option
				v-for="brand in brands"
				:value="brand.id"
				:selected="brand.id == oldBrandId">{{ brand.name }}</option>
		</select>

		<select name="product_id" v-if="products.length">
			<option value="">محصول مورد نظر را انتخاب نمائید</option>
			<option
				v-for="product in products"
				:value="product.id"
				:selected="product.id == oldProductId">{{ product.name }}</option>
		</select>

		<br><br>

		<template v-for="cfield in cfields">
			<template v-if="cfield.type == 'text'">
				<input
					type="text"
					:key="cfield.id"
					:name="`cfields[${cfield.id}]`"
					:placeholder="cfield.label"
					:value="oldCfields[cfield.id] != undefined ? oldCfields[cfield.id] : ''">
				<input
					type="hidden"
					:name="`cfield_label[${cfield.id}]`"
					:value="cfield.label">
			</template>
		</template>
	</div>
</template>

<script>
	export default {
		props: {
			categories: {
				type: Array,
				default() {
					return [];
				}
			},
			oldCategoryId: {
				type: Number,
				default() {
					return 0;
				}
			},
			oldCfields: {
				default() {
					return [];
				}
			},
			oldCfieldLabel: {
				default() {
					return [];
				}
			},
			oldBrandId: {
				default() {
					return 0;
				}
			},
			oldProductId: {
				default() {
					return 0;
				}
			},
		},
		data() {
			return {
				cfields: [],
				products: [],
				selectedProduct: '',
				brands: [],
				selectedSubCategoryId: '',
			}
		},
		methods: {
			getCategoryBrands(e) {
				let subCategoryId = e.target != undefined ? e.target.value : e;
				if(subCategoryId != '') {
					let thisD = this;
					thisD.selectedSubCategoryId = subCategoryId;

					axios.get('/brands?category_id=' + subCategoryId, {})
						.then(function (response) {
							thisD.brands = response.data;
						})
						.catch(function (error) {
							thisD.alertErrors(error);
						});

					thisD.categories.forEach(function(category) {
						category.children.forEach(function(subCategory) {
							if(subCategory.id == subCategoryId) {
								thisD.cfields = subCategory.cfields;
							}
						});
					});
				}
			},
			getCategoryProducts(e) {
				let thisD = this;
				let brandId = e.target != undefined ? e.target.value : e;
				axios.get('/products?brand_id=' + brandId + '&category_id=' + thisD.selectedSubCategoryId, {})
					.then(function (response) {
						thisD.products = response.data;
					})
					.catch(function (error) {
						thisD.alertErrors(error);
					});
			}
		},
		mounted() {
			this.getCategoryBrands(this.oldCategoryId);
			this.getCategoryProducts(this.oldBrandId);
		},
	}
</script>
