<template>
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="form-group">
                <input type="url" name="url" id="url" v-model="url"
                       placeholder="URL:"
                       class="form-control en"/>
            </div>
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-2">
            <pre id="tester-result" class="cmd">{{ result }}</pre>
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center">
            <button class="btn btn-primary btn-lg" @click.prevent="start">بررسی</button>
        </div>

        <div v-if="loadingAjax" class="loading-ajax">درحال دریافت اطلاعات...</div>
    </div>
</template>

<script>
    import Vue from 'vue';

    import VueSweetAlert from 'vue-sweetalert2';
    Vue.use(VueSweetAlert);

    export default {
        name: 'my-product-bot-reader-tester',
        data: function () {
            let self = this;

            return {
                loadingAjax: false,
                result: '',

                url: '',
                name_selector: '',
                title_selector: '',
                cfields_name_selector: '',
                cfields_value_selector: '',
                images_selector: '',
                description_selector: '',
                images_attr: '',
            };
        },
        props: {
            'name-selector': {
                type: String,
                default () {
                    return '';
                }
            },
            'title-selector': {
                type: String,
                default () {
                    return '';
                }
            },
            'cfields-name-selector': {
                type: String,
                default () {
                    return '';
                }
            },
            'cfields-value-selector': {
                type: String,
                default () {
                    return '';
                }
            },
            'images-selector': {
                type: String,
                default () {
                    return '';
                }
            },
            'description-selector': {
                type: String,
                default () {
                    return '';
                }
            },
            'images-attr': {
                type: String,
                default () {
                    return '';
                }
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/product-bot-readers/read';
            }
        },
        methods: {
            start () {
                let self = this;

                self.reload();

                if (!self.url) {
                    self.$swal('خطا!', 'لطفا آدرس URL را برای تست وارد کنید!', 'error');
                    return;
                }



                let data = {
                    url: self.url,
                    name_selector: self.name_selector,
                    title_selector: self.title_selector,
                    cfields_name_selector: self.cfields_name_selector,
                    cfields_value_selector:self.cfields_value_selector,
                    images_selector: self.images_selector,
                    description_selector: self.description_selector,
                    images_attr: self.images_attr,
                    test_mode: true,
                };


                self.loadingAjax = true;
                axios['post'](self.apiUrl, data)
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.result = response.data;
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.data);
                        }
                    });
            },
            reload () {
                let self = this;
                self.name_selector = $(self.nameSelector).val();
                self.title_selector = $(self.titleSelector).val();
                self.cfields_name_selector = $(self.cfieldsNameSelector).val();
                self.cfields_value_selector = $(self.cfieldsValueSelector).val();
                self.images_selector = $(self.imagesSelector).val();
                self.description_selector = $(self.descriptionSelector).val();
                self.images_attr = $(self.imagesAttr).val();
            },
        },
        mounted: function () {
            //window.OO = this;

        }
    }
</script>
