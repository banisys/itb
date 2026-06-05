<template>
    <div>
        <div class="row">
            <!-- category & brand -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <my-select-category-brand
                        :allbrands="allBrands"
                        :allcategories="allCategories"
                        @change="onChangeCategoryBrand"
                >
                </my-select-category-brand>
            </div>

            <!-- link -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="bot_url"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>لینک کالا <span class="text-danger">*</span></strong></label>
                    <div class="col-xl-10 col-sm-8">
                        <input v-model="link" type="url" id="bot_url" name="bot_url" placeholder="لینک کالا"
                               class="form-control en" @keypress="onChangeLink" />
                    </div>
                </div>
            </div>

        </div>

        <!-- button -->
        <p style="text-align: center;">
            <button class="btn btn-info btn-lg" @click.prevent="read">بررسی</button>
        </p>
        <hr/>

        <div class="row">
            <!-- name -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>نام کالا </strong></label>
                    <div class="col-xl-10 col-sm-8">
                        <input v-model="name" type="text" id="name" name="name" placeholder="نام کالا"
                               class="form-control"/>
                    </div>
                </div>
            </div>

            <!-- title -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title"
                           class="col-xl-2 col-sm-4 col-form-label"><strong>عنوان کالا </strong></label>
                    <div class="col-xl-10 col-sm-8">
                        <input v-model="title" type="text" id="title" name="title" placeholder="عنوان کالا"
                               class="form-control"/>
                    </div>
                </div>
            </div>

            <!-- cfields -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label class="col-xl-2 col-sm-4 col-form-label"><strong>فیلدهای سفارشی </strong></label>
                    <div class="col-xl-10 col-sm-8">
                        <div class="form-group row" v-for="(cfield, index) in cfields">
                            <div class="col-xl-8 col-sm-8">
                                <input type="text" :value="cfield" :id="'cfiled_' + index"  name="cfield_values[]" class="form-control"/>
                            </div>
                            <div class="col-xl-4 col-sm-4">
                                <select class="form-control" name="cfield_ids[]">
                                    <option value=""></option>
                                    <option v-for="opt in allcfields" :value="opt.id">{{ opt.label }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div v-if="loadingAjax" class="loading-ajax">در حال ارسال اطلاعات...</div>
    </div>
</template>

<script>
    import MySelectCategoryBrand from "./mySelectCategoryBrand";

    export default {
        components: {MySelectCategoryBrand},
        name: 'my-admin-product-by-bot',
        data() {
            let self = this;

            return {
                loadingAjax: false,

                category_id: '',
                brand_id: '',
                link: '',
                name: '',
                title: '',
                cfields: [],
                allcfields: [],
            };
        },
        props: {
            'all-brands': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-categories': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        computed: {
            apiUrl () {
                let self = this;

                return self.$root.siteUrl + 'admin/products/read-by-bot';
            }
        },
        methods: {
            read () {
                let self = this;

                // Form validation
                if (!self.category_id || !self.brand_id || !self.link) {
                    self.$swal({title: 'تکمیل فیلدهای ستاره دار الزامی است!', icon: 'error', confirmButtonText: 'بستن'});
                    return false;
                }

                self.loadingAjax = true;
                axios['post'](self.apiUrl,
                    {
                        link: self.link,
                        category_id: self.category_id,
                        brand_id: self.brand_id,
                    })
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.name = response.data.name;
                        self.title = response.data.title;
                        self.cfields = response.data.cfields;
                        self.allcfields = response.data.allcfields;
                        //self.saveState();

                        console.log(response.data);
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        console.log(error.response);
                    });
            },
            onChangeCategoryBrand (category_id, brand_id) {
                let self = this;

                self.category_id = category_id;
                self.brand_id = brand_id;
                self.title = '';
                self.name = '';
                self.cfields = [];
            },
            onChangeLink () {
                let self = this;
                self.title = '';
                self.name = '';
                self.cfields = [];
            },
            /*
            onChangeCField (e, index) {
                let id = e.target.value;
                jQuery('#cfiled_' + index).attr('name', 'cfields[' + id + ']');
            },
            readState () {
                let self = this;

                let state = JSON.parse(localStorage.getItem(self.apiUrl));
                if (state) {
                    self.category_id = state.category_id;
                    self.brand_id = state.brand_id;
                    self.link = state.link;
                    self.name = state.name;
                    self.title = state.title;
                    self.cfields = state.cfields;
                    self.allcfields = state.allcfields;

                    jQuery('#category_id').val(self.category_id).change();
                    jQuery('#brand_id').val(self.brand_id);
                }
            },
            saveState () {
                let self = this;

                let state = {
                    category_id: self.category_id,
                    brand_id: self.brand_id,
                    link: self.link,
                    name: self.name,
                    title: self.title,
                    cfields: self.cfields,
                    allcfields: self.allcfields,
                };
                localStorage.setItem(self.apiUrl, JSON.stringify(state));
            },*/
        },
        mounted () {
            let self = this;

            //self.readState();
            //window.TT = this;
        }
    }
</script>
