<template>
    <div>
        <div class="row" v-if="show === true">

            <!-- sellerProduct.id -->
            <input type="hidden" name="sellerproduct_id" id="sellerproduct_id" v-model="form.sellerProduct.id" />

            <!-- url -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label class="col-xl-2 col-sm-4 col-form-label"><strong>کالای فروشنده</strong></label>
                    <div class="col-xl-10 col-sm-8">
                        <a :href="form.sellerProduct.url" target="_blank" rel="nofollow noopener noreferrer">
                            {{ form.sellerProduct.name }}
                            <i class="fa fa-external-link"></i>
                        </a>
                    </div>
                </div>

                <hr />
            </div>

            <!-- button -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center">
                <button class="btn btn-primary btn-lg" @click.prevent="read" :disabled="retState">
                    دریافت خودکار اطلاعات از سایت فروشنده
                    <i class="fa fa-download"></i>
                </button>
                <hr/>
            </div>

            <!-- category & brand -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <my-select-category-brand
                        :allbrands="allBrands"
                        :allcategories="allCategories"
                        :category_id="form.product.category_id"
                        :brand_id="form.product.brand_id"
                        @change="onChangeCategoryBrand"
                >
                </my-select-category-brand>
            </div>

            <!-- name -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="name"
                           class="col-xl-4 col-sm-4 col-form-label"><strong>نام کالا <span class="text-danger">*</span></strong></label>
                    <div class="col-xl-8 col-sm-8">
                        <my-char-counter el="#name" :count="52"></my-char-counter>
                        <input v-model="form.product.name" type="text" id="name" name="name" @change="saveState"
                               placeholder="نام کالا" class="form-control" />
                    </div>
                </div>
            </div>

            <!-- title -->
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="title"
                           class="col-xl-4 col-sm-4 col-form-label"><strong>عنوان کالا <span class="text-danger">*</span></strong></label>
                    <div class="col-xl-8 col-sm-8">
                        <my-char-counter el="#title" :count="60"></my-char-counter>
                        <input v-model="form.product.title" type="text" id="title" name="title" @change="saveState"
                               placeholder="عنوان کالا" class="form-control" />
                    </div>
                </div>
            </div>


            <!-- description -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <label for="description" class="col-xl-2 col-sm-4 col-form-label" >
                        <strong>توضیحات <span class="text-danger">*</span></strong>
                    </label>
                    <div class="col-xl-10 col-sm-8">
                        <tiny-mce-editor name="description" id="description" @change="onChangeDescription"
                                         :value="form.product.description"></tiny-mce-editor>
                    </div>
                </div>
            </div>

            <!-- images -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="form-group row">
                    <div class="col-xl-2 col-sm-4 col-form-label">
                        <label class="col-form-label">
                            <strong>تصاویر</strong>
                        </label>
                        <p v-if="form.product.images.length" class="text-center">
                            <button @click.prevent="downloadImages" class="btn btn-info">
                                دانلود تصاویر
                                <i class="fa fa-download"></i>
                            </button>
                        </p>
                    </div>

                    <div class="col-xl-10 col-sm-8">
                        <img v-for="image in form.product.images" :src="image" width="165" height="165" class="img-thumbnail mr-1" />
                    </div>
                </div>
            </div>


            <!-- cfields -->
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 cfields">
                <div class="form-group row">
                    <label class="col-xl-2 col-sm-4 col-form-label">
                        <strong>فیلدهای سفارشی <span class="text-danger">*</span></strong>
                    </label>
                    <div class="col-xl-10 col-sm-8">
                        <table class="table table-bordered">
                            <tr>
                                <th>فیلد سایت فروشنده</th>
                                <th>مقدار</th>
                                <th>فیلد آی تی بازار</th>
                            </tr>
                            <tr v-for="(cfield, index) in form.product.cfields">
                                <td>
                                    {{ cfield.name }}
                                    <input type="hidden" name="cfield_originals[]" :value="cfield.name" />
                                </td>
                                <td>
                                    <input class="form-control" :value="cfield.value" @change="onChangeCfield"
                                           name="cfield_values[]" :id="'cfiled_' + index" />
                                </td>
                                <td>
                                    <select class="form-control" name="cfield_ids[]">
                                        <option value=""></option>
                                        <option v-for="opt in allcfields" :value="opt.id">{{ opt.label }}</option>
                                    </select>
                                </td>
                            </tr>
                        </table>

                    </div>
                </div>
            </div>


        </div>

        <div v-if="loadingAjax" class="loading-ajax">{{ loadingAjaxText }}</div>
    </div>
</template>

<script>
    import MySelectCategoryBrand from "./../../mySelectCategoryBrand";
    import TinyMceEditor from "../../tinymce/myTinyMceEditor.vue";
    import MyCharCounter from  "./../../myCharCounter";

    export default {
        name: 'admin-create-product-form',
        components: {MySelectCategoryBrand, TinyMceEditor, MyCharCounter},
        data () {
            let self = this;

            return {
                show: false,
                retState: false,
                loadingAjax: false,
                loadingAjaxText: '',
                allcfields: [],
                'form': {
                    'sellerProduct': {
                        'id': '',
                        'url': '',
                        'name': '',
                    },
                    'product': {
                        'name': '',
                        'title': '',
                        'description': '',
                        'images': [],
                        'cfields': [],
                        'category_id': '',
                        'brand_id': '',
                    },
                    'category': {

                    }
                }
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
            'all-cFields': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        computed: {
            apiUrl () {
                return this.$root.siteUrl + 'admin/create-products';
            },
        },
        methods: {
            refresh () {
                let self = this;

                window.setTimeout(function () {
                    self.show = false;
                    window.setTimeout(function () {
                        self.show = true;
                    }, 100);
                }, 100);
            },
            onChangeCfield (e) {
                let self = this;

                let index = $(e.target).attr('id');
                index = index.split('_')[1];

                self.form.product.cfields[index].value = $(e.target).val();

                self.saveState();
            },
            onChangeCategoryBrand (category_id, brand_id) {
                let self = this;
                let cur_category_id = self.form.product.category_id;

                self.form.product.category_id = category_id.toString();
                self.form.product.brand_id = brand_id.toString();

                self.saveState();

                // if category changed then reload cfields list for this category
                if (parseInt(cur_category_id) !== parseInt(category_id)) {
                    axios['get'](self.$root.siteUrl + 'admin/categories/' + category_id + '/load-allcfields',
                        {
                            category_id: self.category_id,
                        })
                        .then(function (response) {
                            self.loadingAjax = false;

                            self.allcfields = response.data.allcfields;

                            console.log(response.data);
                        })
                        .catch(function (error) {
                            self.loadingAjax = false;

                            console.log(error.response);
                        });
                }
            },
            onChangeDescription (e) {
                let self = this;

                self.form.product.description = e.target.getContent();

                self.saveState();
            },
            downloadImages () {
                let self = this;

                self.loadingAjax = true;
                self.loadingAjaxText = 'در حال آماده سازی فایل...';
                axios['post'](self.apiUrl + '/download-images', {urls: self.form.product.images})
                    .then(function (response) {
                        self.loadingAjax = false;

                        window.location = response.data.link;
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.data);
                        }
                    });
            },
            saveState () {
                let self = this;

                localStorage.setItem(self.apiUrl + '/create', JSON.stringify(self.form));
            },
            read () {
                let self = this;

                self.loadingAjax = true;
                self.loadingAjaxText = 'درحال دریافت اطلاعات از سایت فروشنده...';
                axios['post'](self.$root.siteUrl + 'admin/product-bot-readers/read', {seller_product_id: self.form.sellerProduct.id})
                    .then(function (response) {
                        self.loadingAjax = false;


                        // fill form
                        let ret = (response.data && response.data.ret && response.data.ret.return && response.data.ret.return[self.form.sellerProduct.url]) ? response.data.ret.return[self.form.sellerProduct.url] : null;
                        if (ret) {
                            self.retState = true;
                            self.form.product.name = ret.name;
                            self.form.product.title = ret.title;
                            self.form.product.description = ret.description;
                            self.form.product.images = ret.images;
                            self.form.product.cfields = ret.cfields || [];
                        }

                        //console.log(ret);
                        //console.log(self.form.product.description);

                        self.saveState();
                        self.refresh();
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.data);
                        }
                    });
            }
        },
        mounted () {
            let self = this;
            //window.TT = this;

            let state = localStorage.getItem(self.apiUrl + '/create');
            state = JSON.parse(state);
            //console.log('0');
            //console.log(state);

            if (state) {
                if (state.sellerProduct) {
                    //console.log('1');
                    self.form.sellerProduct = state.sellerProduct;
                }
                if (state.product) {
                    //console.log('2');
                    self.form.product = state.product;
                }
            }


            self.refresh();
        }
    }
</script>
