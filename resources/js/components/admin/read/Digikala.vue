<template>

	<div>

		<!-- Categories -->
		<button class="btn btn-primary" v-if="$root.can('update', 'Digikala', user)" @click="setCategoryLinks">بروزرسانی دسته بندی ها از دیجی کالا</button>
		<p v-if="categoryRemainingHere > 0">تعداد باقیمانده: {{ categoryRemainingHere }}</p>
		<div class="row">
			<label class="col">
				از صفحه
				<input class="form-control" type="number" v-model="categoryParams.from_page">
			</label>
			<label class="col">
				تا صفحه
				<input class="form-control" type="number" max="500" v-model="categoryParams.to_page">
			</label>
			<label class="col">
				دسته بندی
				<select class="form-control" v-model="categoryParams.category">
					<option value="">انتخاب نمائید</option>
					<option v-for="category in categories" :value="category">
						{{ category }}
					</option>
				</select>
			</label>
		</div>

		<!-- Products -->
	    <button v-if="$root.can('update', 'Digikala', user)" class="btn btn-primary mt-3" @click="setProductsDetail">بروزرسانی محصولات از دیجی کالا</button>
		<p v-if="productRemainingHere > 0">تعداد باقیمانده: {{ productRemainingHere }}</p>
		<div class="row">
			<label class="col">
				از صفحه
				<input class="form-control" type="number" v-model="productParams.from_page">
			</label>
			<label class="col">
				تا صفحه
				<input class="form-control" type="number" max="500" v-model="productParams.to_page">
			</label>
			<label class="col">
				دسته بندی
				<select class="form-control" v-model="productParams.category">
					<option value="">انتخاب نمائید</option>
					<option v-for="category in categories" :value="category">
						{{ category }}
					</option>
				</select>
			</label>
		</div>

	</div>

</template>

<script>
    export default {
    	props: ['categoryRemaining', 'productRemaining','user'],
        data() {
            return {
            	categories: [
            		'mobile-phone', 'tablet-ebook-reader', 'laptop', 'camera', 'computer-parts', 'office-machines',
		            'wearable-gadget', 'accessories-main', 'internet-services', 'game-console'
	            ],
            	categoryParams: {
            		from_page: 1,
	                to_page: 500,
	                category: '',
	            },
	            productParams: {
            		from_page: 1,
	                to_page: 500,
	                category: '',
	            },
	            categoryRemainingHere: 0,
	            productRemainingHere: 0,
            };
        },
	    mounted() {
    		this.categoryRemainingHere = this.categoryRemaining;
    		this.productRemainingHere = this.productRemaining;
	    },
        methods: {
        	setCategoryLinks() {
        		let self = this;

        		axios.post(self.apiUrl + '/category-links', self.categoryParams)
                    .then(function (response) {
                    	let data = response.data;
                        self.$root.toastr.success(data.message);
                        self.categoryRemainingHere = data.categoryRemaining;
                    })
                    .catch(function (error) {
                        self.$root.fireError(error);
                    });
	        },
	        setProductsDetail() {
        		let self = this;

        		axios.post(self.apiUrl + '/products-detail', self.productParams)
                    .then(function (response) {
                    	let data = response.data;
                        self.$root.toastr.success(data.message);
                        self.productRemainingHere = data.productRemaining;
                    })
                    .catch(function (error) {
                        self.$root.fireError(error);
                    });
	        },
        },
        computed: {
            apiUrl() {
                return this.$root.siteUrl + 'admin/digikala';
            },
        },
    }
</script>

<style scoped>
	code {
		min-height:300px;
	}
</style>
