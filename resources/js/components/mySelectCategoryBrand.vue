<template>
    <div class="row">

        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="form-group row">
                <label for="category_id" class="col-sm-4 col-form-label"><strong>دسته بندی <span class="text-danger">*</span></strong></label>
                <div class="col-sm-8">
                    <my-select @change="onCategorySelect" name="category_id"
                                 :options="allcategories"
                                 :selected="category_id"></my-select>
                    <!--<input v-if="category_id !== ''" type="hidden" name="category_id" :value="category_id" />-->
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="form-group row">
                <label for="brand_id" class="col-sm-4 col-form-label"><strong>برند <span class="text-danger">*</span></strong></label>
                <div class="col-sm-8">
                    <select class="form-control" name="brand_id" id="brand_id" @change="onBrandSelect">
                        <option value="">از لیست انتخاب کنید</option>
                        <option v-for="brand in availableBrands" :value="brand.value" :selected="brand.value === parseInt(brand_id)">{{ brand.text }}</option>
                    </select>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
    import mySelect from "./mySelect";

    export default {
        components: { mySelect },
        data: function () {
            let self = this;

            return {
                availableBrands: [],
            };
        },
        props: {
            allbrands: {
                type: Array,
                default() {
                    return [];
                }
            },
            allcategories: {
                type: Array,
                default() {
                    return [];
                }
            },
            category_id: {
                type: String,
                default() {
                    return '';
                }
            },
            brand_id: {
                type: String,
                default() {
                    return '';
                }
            }
        },
        computed: {

        },
        methods: {
            onCategorySelect: function (e) {
                let self = this;
                let category_id = parseInt(e.target.value);

                self.availableBrands = self.allbrands.filter(function (el) {
                    if (el.category_id === category_id) return el
                });

                this.$emit('change', category_id, '');
            },
            onBrandSelect: function (e) {
                let self = this;
                let brand_id = parseInt(e.target.value);

                this.$emit('change', $('#category_id').val(), brand_id);
            }
        },
        mounted: function () {
            let self = this;

            if (self.category_id && self.brand_id) {
                let category_id = parseInt(self.category_id);

                self.availableBrands = self.allbrands.filter(function (el) {
                    if (el.category_id === category_id) return el
                });
            }
        }
    }
</script>

