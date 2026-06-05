<template>
    <div class="card">
        <div class="card-body">
            <spa-admin-sellers-info :store="formData.store"></spa-admin-sellers-info>

            <my-tabs :tabs="tabs">
                <template slot="details">
                    <div class="form-row">
                        <!-- moduleposition_id -->
                        <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            <label for="moduleposition_id"><strong>موقعیت <span class="text-danger">*</span></strong></label>
                            <select id="moduleposition_id" class="form-control" v-model="item.moduleposition_id">
                                <option></option>
                                <option v-for="pos in formData.allPositions" :value="pos.id">{{ pos.code }} - ({{ pos.label }})</option>
                            </select>
                        </div>

                        <!-- note -->
                        <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            <label for="note"><strong>توضیحات ادمین </strong></label>
                            <textarea id="note" class="form-control" v-model="item.note"></textarea>
                        </div>

                    </div>

                    <div class="form-row">
                        <!-- image -->
                        <div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <label for="image"><strong>تصویر</strong></label>

                            <div class="form-row">
                                <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" id="image" class="custom-file-input" @change="onChangeImageInput">
                                            <label for="image" class="custom-file-label en">{{ image_file_name }}</label>
                                        </div>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-danger" :disabled="!image_file_name" @click.prevent="resetSelectImage">
                                                <i class="fa fa-close"></i> پاکسازی
                                            </button>
                                        </div>
                                    </div>

                                    <!--
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" id="image" class="custom-file-input" @change="onChangeImageInput">
                                            <label for="image" class="custom-file-label">{{ image_file_name }}</label>
                                        </div>
                                    </div>
                                    -->
                                    <div class="image_preview text-center">
                                        <div v-if="item && item.image && item.image.url" class="mb-4">
                                            <video v-if="item.image.type === 'video'" autoplay loop muted playsinline>
                                                <source :src="item.image.url['xx']" type="video/mp4">
                                            </video>

                                            <picture v-else-if="item.image.type === 'picture'">
                                                <img :src="item.image.url['xx']" />
                                            </picture>

                                            <picture v-else>
                                                <img :src="item.image.url['o']" />
                                            </picture>
                                        </div>
                                        <div>
                                            <picture v-if="image_file_src">
                                                <img :src="image_file_src" />
                                            </picture>

                                            <video v-if="video_file_src" autoplay loop muted playsinline>
                                                <source :src="video_file_src" type="video/mp4">
                                            </video>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                    <!-- link -->
                                    <div class="form-group row">
                                        <label for="link" class="col-sm-4 col-form-label"><strong>لینک تصویر</strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" id="link" class="form-control en" v-model="item.image.link">
                                        </div>
                                    </div>

                                    <!-- link_target -->
                                    <div class="form-group row">
                                        <label for="link_target" class="col-sm-4 col-form-label"><strong>نوع بازشدن لینک</strong></label>
                                        <div class="col-sm-8">
                                            <select id="link_target" class="form-control" v-model="item.image.link_target">
                                                <option value="">عادی</option>
                                                <option value="_blank">در تب جدید</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- alt -->
                                    <div class="form-group row">
                                        <label for="alt" class="col-sm-4 col-form-label"><strong>متن جایگزین</strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" id="alt" class="form-control" v-model="item.image.alt">
                                        </div>
                                    </div>

                                    <!-- title -->
                                    <div class="form-group row">
                                        <label for="title" class="col-sm-4 col-form-label"><strong>عنوان</strong></label>
                                        <div class="col-sm-8">
                                            <input type="text" id="title" class="form-control" v-model="item.image.title">
                                        </div>
                                    </div>

                                    <!-- rel -->
                                    <div class="form-group row">
                                        <label for="rel" class="col-sm-4 col-form-label"><strong>ربات ها</strong></label>
                                        <div class="col-sm-8">
                                            <select id="rel" class="form-control" v-model="item.image.rel">
                                                <option value=""></option>
                                                <option value="nofollow">nofollow</option>
                                                <option value="noopener">noopener</option>
                                                <option value="nofollow noopener">nofollow noopener</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </template>

                <template slot="pages">
                    <!-- pages -->
                    <div class="form-group row">
                        <div class="col-12">
                            <my-traverse
                                name="pages"
                                :data-list="formData.allPages"
                                css-class="tree" pre="page"
                                :value="item.assigned_pages"></my-traverse>
                        </div>
                    </div>
                </template>

                <template slot="categories">
                    <!-- categories -->
                    <div class="form-group row">
                        <div class="col-12">
                            <div class="container">
                                <my-traverse name="categories"
                                             :data-list="formData.allCategories"
                                             css-class="row tree"
                                             :value="item.assigned_categories"
                                             li-class="col-xl-4 col-lg-4 col-md-6 col-sm-6" pre="category"></my-traverse>
                            </div>
                        </div>
                    </div>
                </template>

                <template slot="categories-1">
                    <!-- categories -->
                    <div class="form-group row">
                        <div class="col-12">
                            <div class="container">
                                <my-traverse name="categories1"
                                             :data-list="formData.allCategories"
                                             css-class="row tree"
                                             :value="item.assigned_categories_1"
                                             li-class="col-xl-4 col-lg-4 col-md-6 col-sm-6" pre="category1"></my-traverse>
                            </div>
                        </div>
                    </div>
                </template>
            </my-tabs>
        </div>

        <div class="card-footer">
            <div class="row no-gutters form-buttons">
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                    <button class="btn btn-primary" @click.prevent="save('apply')"
                            :disabled="$root.loading">
                        <i class="fa fa-save"></i> ذخیره</button>
                </div>
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                    <button class="btn btn-info" @click.prevent="save('save-close')"
                            :disabled="$root.loading">
                        <i class="fa fa-save"></i> ذخیره و بستن</button>
                </div>
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                    <button class="btn btn-danger" @click.prevent="cancel"><i class="fa fa-close"></i> انصراف</button>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
    import SpaAdminSellersInfo from "../../sellers/_Info";
    import MyTabs from "../../../../MyTabs";
    import MyTraverse from "../../../../MyTraverse";
    import EnhancedMedia from "../../../../EnhancedMedia";

    export default {
        name: 'spa-admin-banner-services-banners-form',
        components: {EnhancedMedia, MyTraverse, MyTabs, SpaAdminSellersInfo},
        data() {
            let self = this;

            return {
                item: {
                    moduleposition_id: '',
                    note: '',
                    assigned_categories: [],
                    assigned_categories_1: [],
                    assigned_pages: [],
                    image: {
                        link: '',
                        link_target: '_blank',
                        alt: '',
                        title: '',
                        rel: 'nofollow noopener',
                    }
                },
                image_file_name: '',
                image_file_src: null,
                video_file_src: null,
                tabs: [
                    {name: 'details', label: 'جزئیات', active: true},
                    {name: 'pages', label: 'تخصیص به صفحات', 'label-after': self.getPagesCountHtml()},
                    {name: 'categories', label: 'تخصیص به کتگوری ها', 'label-after': self.getCategoriesCountHtml()},
                    {name: 'categories-1', label: 'تخصیص به لیست قیمت کتگوری ها', 'label-after': self.getCategories1CountHtml()},
                ],
            };
        },
        props: {
            formData: {
                type: Object,
                default() {
                    return {};
                }
            },
            type: {
                type: String,
                default() {
                    return 'create';
                }
            }
        },
        computed: {},
        methods: {
            getCategories1CountHtml() {
                let cnt = 0;
                if (this.formData.item && this.formData.item.assigned_categories_1.length) {
                    cnt = this.formData.item.assigned_categories_1.length;
                }

                return '<span class="badge badge-pill badge-danger">' + cnt + '</span>';
            },
            getCategoriesCountHtml() {
                let cnt = 0;
                if (this.formData.item && this.formData.item.assigned_categories.length) {
                    cnt = this.formData.item.assigned_categories.length;
                }
                return '<span class="badge badge-pill badge-danger">' + cnt + '</span>';
            },
            getPagesCountHtml() {
                let cnt = 0;
                if (this.formData.item && this.formData.item.assigned_pages.length) {
                    cnt = this.formData.item.assigned_pages.length;
                }
                return '<span class="badge badge-pill badge-danger">' + cnt + '</span>';
            },
            save(save) {
                switch (this.type) {
                    case 'create':
                        this.store(save);
                        break;
                    case 'edit':
                        this.update(save);
                        break;
                }
            },
            store(save) {
                let self = this;

                let formdata = new FormData();
                let element = $('input[type="file"]#image')[0];

                formdata.append('image', element.files[0]);
                formdata.append("_method", "post");
                formdata.append("moduleposition_id", self.item.moduleposition_id);
                formdata.append('data', JSON.stringify(self.item));

                self.$root.loading = true;
                axios.post('api/admin/banner-services/banners/' + self.formData.bannerService.id, formdata)
                    .then((response) => {
                        self.$root.loading = false;

                        switch (save) {
                            case 'apply':
                                self.$router.push({name: 'banner-services.banners.edit', params: {id: response.data.item.id}});
                                break;
                            case 'save-close':
                                self.$router.push({name: 'banner-services.edit', params: {id: response.data.item.banner_service_id}});
                                break;
                        }

                        self.$root.toastr.success(response.data.message);
                    })
                    .catch((error) => {
                        self.$root.fireError(error);
                    });
            },
            update(save) {
                let self = this;

                let formdata = new FormData();
                let element = $('input[type="file"]#image')[0];

                formdata.append('image', element.files[0]);
                formdata.append("_method", "put");
                formdata.append("moduleposition_id", self.item.moduleposition_id);
                formdata.append('data', JSON.stringify(self.item));

                // post with _method = put means put. this is a patch for using put method with FormData
                self.$root.loading = true;
                axios.post('api/admin/banner-services/banners/' + self.formData.item.id, formdata)
                    .then((response) => {
                        self.$root.loading = false;

                        switch (save) {
                            case 'apply':
                                self.$root.refresh();
                                break;
                            case 'save-close':
                                self.$router.push({name: 'banner-services.edit', params: {id: response.data.item.banner_service_id}});
                                break;
                        }

                        self.$root.toastr.success(response.data.message);
                    })
                    .catch((error) => {
                        self.$root.fireError(error);
                    });
            },
            cancel() {
                this.$router.push({name: 'banner-services.edit', params: {id: this.formData.bannerService.id}});
            },
            onChangeImageInput(e) {
                let self = this;

                self.video_file_src = self.image_file_src = null;

                let element = $('input[type="file"]#image')[0];
                if (element.files[0]) {
                    this.image_file_name = element.files[0].name;

                    let reader = new FileReader();
                    reader.onload = function (e) {
                        if (element.files[0].type === 'video/mp4') {
                            self.video_file_src = e.target.result;
                        } else {
                            self.image_file_src = e.target.result;
                        }
                    };
                    reader.readAsDataURL(element.files[0]);
                }
            },
            resetSelectImage() {
                $('input[type="file"]#image')[0].value = '';
                this.image_file_src = null;
                this.image_file_name = '';
            }
        },
        created() {
            //window.T2 = this;

            //console.log(this.formData);
            if (this.formData.item) {
                this.item = this.formData.item;
            }
        },
    }
</script>
<style>
    .image_preview {
        max-width: 100%;
        overflow: hidden;
        margin-top: 15px;
    }
    .image_preview img {
        max-width: 100%;
        margin: auto;
    }
    .image_preview video {
        max-width: 100%;
        margin: auto;
    }
</style>
