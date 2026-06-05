<template>
    <my-list model="Ad"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="[]"
        :filters="filters"
        detail-row-component="ad-detail-row"
        :show-params-bar="showParamsBar">

        <template slot="top" v-if="showTop">

            <template v-if="can('create', 'Ad', user)">
                 <a v-if="appendParams.user_id != ''"
                    class="btn btn-primary float-left"
                    :href="`${apiUrl}/create?user_id=${appendParams.user_id}`">
                    <i class="fa fa-plus"></i>
                    آگهی جدید
                </a>

                <div class="mr-1 float-right">
                    <select class="form-control bg-danger text-white" @change.prevent="rejectAd">
                        <option value="">رد آگهی‌های انتخاب شده به علت...؟</option>
                        <option v-for="rejectReason in rejectReasons" :value="rejectReason">{{ rejectReason }}</option>
                    </select>
                </div>

                <button class="btn btn-success float-right mr-1" @click.prevent="approveAd">تائید آگهی‌های انتخاب شده (تغییرات جزئی یا آگهی جدید)</button>
				<button class="btn btn-primary float-right mr-1" @click.prevent="approveAd($event, true)">تائید آگهی‌های انتخاب شده (تغییرات ساختاری)</button>
            </template>

            <div class="clearfix"></div>
            <hr>
        </template>

        <template slot="filters">
            <modal-select-seller
                placeholder=""
                button-caption="فیلتر فروشگاه"
                :user="user"
                :selected="null"
                @change="doFilterUser">
            </modal-select-seller>
        </template>

        <template slot="name" slot-scope="props">
            <a v-if="can('update', 'Ad')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.name }}
            </a>
            <slot v-else>{{ props.rowData.name }}</slot>
        </template>

        <div slot="status_confirm" slot-scope="props" :title="statusesConfirm[props.rowData.status_confirm]['title']">
            <i :class="'fa ' + statusesConfirm[props.rowData.status_confirm]['icon'] + ' ' + statusesConfirm[props.rowData.status_confirm]['color']"></i>
            <p :class="'small ' + statusesConfirm[props.rowData.status_confirm]['color']">{{statusesConfirm[props.rowData.status_confirm]['title']}}</p>
        </div>

        <div slot="status" slot-scope="props" :title="statuses[props.rowData.status]['title']">
            <i :class="'fa ' + statuses[props.rowData.status]['icon'] + ' ' + statuses[props.rowData.status]['color']"></i>
            <p :class="'small ' + statuses[props.rowData.status]['color']">{{statuses[props.rowData.status]['title']}}</p>
        </div>

        <div slot="image" slot-scope="props">
            <div class="modal"
                id="adFull"
                tabindex="-1"
                role="dialog"
                aria-labelledby="adFullLabel"
                aria-hidden="true">

                <div class="modal-dialog modal-lg" role="ad">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="adFullLabel">تصویر آگهی</h5>
                        </div>
                        <div class="modal-body">
                            <div v-if="adFullLoading === true" class="image-loading spinner-border text-danger" role="status">
                                <span class="sr-only">در حال بارگذاری...</span>
                            </div>
                            <div v-show="adFullLoading === false" class="ad-images" dir="ltr" style="direction: ltr">
                                <carousel loop
                                          navigation-enabled
                                          class="ad-images-modal"
                                          :pagination-enabled="false"
                                          :per-page-custom="[[1500, 1], [1300, 1], [1200, 1], [992, 1], [768, 1], [576, 1], [360, 1], [200, 1]]">
                                    <slide v-for="(slide, index) in adFull" :key="index" dir="rtl">
                                        <picture>
                                            <source @load="adFullLoading = false"
                                                    type="image/webp"
                                                    :srcset="slide.url.webp.original"
                                                    alt="تصویر آگهی"
                                                    title="تصویر آگهی"
                                                    style="width: 100%; height: 100%;">
                                            <source @load="adFullLoading = false"
                                                    type="image/jpeg"
                                                    :srcset="slide.url.jpg.original"
                                                    alt="تصویر آگهی"
                                                    title="تصویر آگهی"
                                                    style="width: 100%; height: 100%;">
                                            <img @load="adFullLoading = false"
                                                 :src="slide.url.jpg.original"
                                                 alt="تصویر آگهی"
                                                 style="width: 100%; height: 100%;"
												 loading="lazy">
                                        </picture>
                                    </slide>
                                </carousel>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button"
                                class="btn btn-secondary"
                                data-dismiss="modal">ببند</button>
                        </div>
                    </div>
                </div>

            </div>

            <a v-if="props.rowData.images && props.rowData.images.length" href="#">
                <img :src="props.rowData.images[0].url.webp.tiny"
                     @click.prevent="adFull = props.rowData.images"
                     class="m-1"
                     width="100"
                     height="100"
                     data-toggle="modal"
                     data-target="#adFull"
					 loading="lazy">
            </a>
            <template v-else> - </template>
        </div>

        <template slot="answer_time" slot-scope="props">
            {{ props.rowData.can_answer_from + ' تا ' + props.rowData.can_answer_to }}
        </template>

        <template slot="comment" slot-scope="props">
            {{ props.rowData.status_confirm == 'r' && props.rowData.comment ? props.rowData.comment : ' - ' }}
        </template>

        <template slot="custom-actions" slot-scope="props" v-if="props.rowData.status !== 'r'">
            <button v-if="props.rowData.parent_id != null && can('view', 'Ad')"
                :title="$children[0].actions['view']['title']"
                :class="'btn btn-sm ' + $children[0].actions['view']['class']"
                @click.prevent="$children[0].actions['view']['callback'](props.rowData, props.rowIndex)">
                <i :class="'fa ' + $children[0].actions['view']['icon']"></i>
            </button>
            <!-- TODO: Fix it after testing `create`.-->
            <!--<button v-if="props.rowData.parent_id == null && can('update', 'Ad')"
                :title="$children[0].actions['update']['title']"
                :class="'btn btn-sm ' + $children[0].actions['update']['class']"
                @click.prevent="$children[0].actions['update']['callback'](props.rowData, props.rowIndex)">
                <i :class="'fa ' + $children[0].actions['update']['icon']"></i>
            </button>-->
            <button v-if="props.rowData.transactions.length == 0 && can('delete', 'Ad')"
                :title="$children[0].actions['delete']['title']"
                :class="'btn btn-sm ' + $children[0].actions['delete']['class']"
                @click.prevent="$children[0].actions['delete']['callback'](props.rowData, props.rowIndex)">
                <i :class="'fa ' + $children[0].actions['delete']['icon']"></i>
            </button>
        </template>
    </my-list>
</template>

<script>
    import Vue from 'vue';
    import AdDetailRow from './DetailRow';
    Vue.component('ad-detail-row', AdDetailRow);
    import ModalSelectSeller from "./../sellers/ModalSelectSeller";
    import moment from 'moment-jalaali';

    export default {
        name: 'admin-ad-list',
        components: {ModalSelectSeller},
        data() {
            let self = this;

            return {
                that: this,
                adFull: [],
                adFullLoading: true,
                adPath: '/admin/ads/image/',
                rejectReasons: [
                    'واضح نبودن تصویر', 'تصویر نامرتبط', 'تصویر مغایر با قوانین کشور',
                    'تصویر دِفُرمه', 'محتوای مغایر با قوانین کشور', 'محتوای نامرتبط',
                    'محتوای اهانت آمیز، خشونت، جنسی، نژادپرستانه و...', 'لینک مخرب',
                    'لینک نا مرتبط', 'پیدا نشدن صفحه لینک', 'خطا در لینک',
                ],
                statusesConfirm: {
                    p: {color: 'text-warning', icon: 'fa-clock-o', title: 'در دست بررسی'},
                    r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شد'},
                    c: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شد'},
                },
                statuses: {
                    u: {color: 'text-warning', icon: 'fa-clock-o', title: 'منتشر نشده'},
                    p: {color: 'text-success', icon: 'fa-check-circle', title: 'منتشر شده'},
                    d: {color: 'text-warning', icon: 'fa-file', title: 'پیش نویس'},
                    e: {color: 'text-danger', icon: 'fa-times-circle', title: 'منقضی شده'},
                    r: {color: 'text-info', icon: 'fa-trash', title: 'حذف شده'},
                },
                adTypes: {
                    b: 'خرید', e: 'معاوضه', s: 'فروش',
                },
                priceTypes: {
                    p: 'با قیمت', d: 'توافقی', f: 'رایگان',
                },
                genuinenesses: {
                    o: 'اصل', f: 'غیر اصل',
                },
                productConditions: {
                    n: 'نو', u: 'کار کرده',
                },
                fields: [{
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    width: '1%',
                }, {
                    name: '__checkbox',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    width: '1%',
                }, {
                    name: 'id',
                    title: 'شناسه',
                    sortField: 'id',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }, {
                    name: 'owner.name',
                    title: 'آگهی دهنده',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }, {
                    name: 'title',
                    title: 'عنوان',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap',
                }, {
                    name: 'category.name',
                    title: 'دسته بندی',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap',
                }, {
                    name: 'brand.name',
                    title: 'برند',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap',
                    callback(brandName) {
                        return brandName != null ? brandName : ' - ';
                    }
                }, {
                    name: 'cfields',
                    title: 'ویژگی ها',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    width: '480px',
                    callback(cfields) {
                        if(cfields != null && cfields.length) {
                            let cfieldValues = '';
                            let itemsToShow = 3;

                            for(let [key, cfield] of Object.entries(cfields)) {
                                if(itemsToShow == 0) {
                                    break;
                                }
                                cfieldValues += cfield.label + ': ' + cfield.pivot.value + ' | ';
                                itemsToShow--;
                            }

                            return cfieldValues.slice(0, -3);
                        }

                        return '-';
                    }
                }, {
                    name: 'guaranty',
                    title: 'گارانتی',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap',
                    callback(guaranty) {
                        return guaranty == 0 ? 'ندارد' : 'دارد';
                    }
                }, {
                    name: 'ad_type',
                    title: 'نوع آگهی',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(adType) {
                        return self.adTypes[adType];
                    }
                }, {
                    name: 'price_type',
                    title: 'نوع معامله',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(priceType) {
                        return self.priceTypes[priceType];
                    }
                }, {
                    name: 'price',
                    title: 'قیمت',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(price) {
                        return price ?? ' - ';
                    }
                }, {
                    name: 'genuineness',
                    title: 'اصالت محصول',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(genuineness) {
                        return self.genuinenesses[genuineness];
                    }
                }, {
                    name: 'liftup',
                    title: 'آسانسور/عادی',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(liftup) {
                        return liftup == 1 ? 'آسانسور' : 'عادی';
                    }
                }, {
                    name: 'special',
                    title: 'ویژه/عادی',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(special) {
                        return special == 1 ? 'ویژه' : 'عادی';
                    }
                }, /*{
                    name: 'sold',
                    title: 'فروخته شده؟',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap',
                    callback(sold) {
                        return sold == 's' ? 'فروخته شده' : 'فروخته نشده';
                    }
                },*/ {
                    name: 'product_condition',
                    title: 'وضعیت محصول',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(productCondition) {
                        return self.productConditions[productCondition];
                    }
                }, {
                    name: 'district',
                    title: 'محله',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap',
                    callback(district) {
                        if(district != null) {
                            if(district.city.name == district.name) {
                                return district.name;
                            } else {
                                return district.city.name + ' - ' + district.name;
                            }
                        }

                        return ' - ';
                    }
                }, {
                    name: 'tags',
                    title: 'برچسب ها',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(tags) {
                        if(tags != null && tags.length) {
                            let tagValues = '';

                            for(let [key, tag] of Object.entries(tags)) {
                                tagValues += tag.name + ' | ';
                            }

                            return tagValues.slice(0, -3);
                        }

                        return '-';
                    }
                }, {
                    name: '__slot:image',
                    title: 'تصاویر',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }, {
                    name: 'sell_reason',
                    title: 'دلیل فروش',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(sellReason) {
                        return sellReason ?? ' - ';
                    }
                }, {
                    name: 'description',
                    title: 'توضیحات محصول',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(description) {
                        return description ?? ' - ';
                    }
                }, {
                    name: 'link',
                    title: 'لینک',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(link) {
                        return link ?? ' - ';
                    }
                }, {
                    name: '__slot:answer_time',
                    title: 'زمان پاسخگویی',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap',
                }, {
                    name: 'ad_rank',
                    title: 'رتبه آگهی',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }, {
                    name: 'publish_date',
                    title: 'تاریخ انتشار',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap ltr',
                    callback(publishDate) {
                        return publishDate ? moment(publishDate).format('jYYYY/jMM/jDD HH:mm:ss') : ' - ';
                    }
                }, {
                    name: 'ad_expiration_date',
                    title: 'تاریخ انقضای آگهی',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap ltr',
                    callback(adExpirationDate) {
                        return adExpirationDate ? moment(adExpirationDate).format('jYYYY/jMM/jDD HH:mm:ss') : ' - ';
                    }
                }, {
                    name: 'special_expiration_date',
                    title: 'تاریخ انقضای ویژه',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap ltr',
                    callback(specialExpirationDate) {
                        return specialExpirationDate ? moment(specialExpirationDate).format('jYYYY/jMM/jDD HH:mm:ss') : ' - ';
                    }
                }, {
                    name: '__slot:status_confirm',
                    title: 'وضعیت تائید',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap',
                    width: '120px',
                }, {
                    name: '__slot:comment',
                    title: 'ملاحظات',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle text-nowrap',
                    width: '240px',
                }, {
                    name: '__slot:status',
                    title: 'وضعیت انتشار',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center align-middle text-nowrap',
                    width: '120px',
                }, {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-center',
                    dataClass: 'text-center text-nowrap align-middle',
                    width: '10%',
                }],
                appendParams: {
                    status_confirm: '',
                    ad_type: '',
                    user_id: '',
                    parent_id: '',
                    id: '',
                },
                filters: [{
                    name: 'status_confirm',
                    label: 'وضعیت تائید',
                    options: function () {
                        return [
                            {text: 'در دست بررسی', value: 'p'},
                            {text: 'رد شده', value: 'r'},
                            {text: 'تائید شده', value: 'c'},
                        ];
                    }
                }],
                extraKey: '',
                extraValue: '',
            };
        },
        props: {
            user: {
                type: Object,
                required: self.showTop,
            },
            adId: {
                default() {
                    return '';
                }
            },
            parentId: {
                default() {
                    return '';
                }
            },
            showParamsBar: {
                type: Boolean,
                default() {
                    return true;
                }
            },
            showTop: {
                type: Boolean,
                default() {
                    return true;
                }
            },
            childFilters: {
                type: Array,
                default() {
                    return this.filters;
                }
            }
        },
        methods: {
            doFilterUser: function (user) {
                this.appendParams.user_id = user;
                this.$children[0].onFilter();
            },
            rejectAd(e) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let el = e.target;
                let val = el.value;
                el.value = '';

                if(ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند مورد را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    type: 'question',
                    title: 'توجه!',
                    text: 'از رد آگهی‌های انتخاب شده اطمینان دارید؟',
                    showCancelButton: true,
                    confirmButtonText: 'بله',
                    cancelButtonText: 'خیر',
					confirmButtonColor: '#e3342f',
					customClass: 'itb-swal',
                }).then(function (result) {
                    if(result.value) {
                        axios.post(self.apiUrl + '/reject', {ids: ids, reject_reason: val})
                            .then(function (response) {
                                self.$children[0].getState();
                                self.$root.toastr.success(response.data.message);
                                self.$children[0].$refs.vuetable.selectedTo = [];
                                self.selectedCount = 0;
                            })
                            .catch(function (error) {
                                self.$root.fireError(error);
                            }).then(function () {
                                $('#adFull').modal('hide');
                            });
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                });
            },
            approveAd(e, fundamentally = false) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let el = e.target;
                el.value = '';

                if(ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند مورد را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    type: 'question',
                    title: 'توجه!',
                    text: 'از تائید آگهی‌های انتخاب شده اطمینان دارید؟',
                    showCancelButton: true,
                    confirmButtonText: 'بله',
                    cancelButtonText: 'خیر',
					customClass: 'itb-swal',
                }).then(function (result) {
                    if(result.value) {
						let requestTo = self.apiUrl + '/approve';
						if(fundamentally) {
							requestTo += '?fundamentally=1';
						}
                        axios.post(requestTo, {ids: ids})
                            .then(function (response) {
                                self.$children[0].getState();
                                self.$root.toastr.success(response.data.message);
                                self.$children[0].$refs.vuetable.selectedTo = [];
                                self.selectedCount = 0;
                            })
                            .catch(function (error) {
                                self.$root.fireError(error);
                            });
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                });
            },
            can: function (action, model) {
                return this.$root.can(action, model, this.user);
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
            hideImage() {
                this.adFullLoading = true;
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/ads';
            },
        },
        mounted() {

            $('#adFull').on('hidden.bs.modal', this.hideImage);
            this.appendParams.parent_id = this.parentId;
            if(this.childFilters != undefined) {
                this.filters = this.childFilters;
            }
        }
    }
</script>

<style>
    .VueCarousel .VueCarousel-navigation-button {
        opacity: 0.5;
        transition: all 0.3s;
    }
    .VueCarousel .VueCarousel-navigation-button:hover {
        opacity: 0.9;
        color: #e3342f;
    }
    .VueCarousel .VueCarousel-navigation-prev {
        transform: translateY(-50%) translateX(-50%) !important;
        left: 20px;
        box-shadow: 0 0 2px 2px #ababab7d;
    }
    .VueCarousel .VueCarousel-navigation-prev:hover:before {
        box-shadow: 0 0 2px 2px #ababab7d;
    }
    .VueCarousel .VueCarousel-navigation-prev:before {
        padding-right: 3px;
    }
    .VueCarousel .VueCarousel-navigation-next {
        transform: translateY(-50%) translateX(50%) !important;
        right: 20px;
        box-shadow: 0 0 2px 2px #ababab7d;
    }
    .VueCarousel .VueCarousel-navigation-next:hover:before {
        box-shadow: 0 0 2px 2px #ababab7d;
    }
    .VueCarousel .VueCarousel-navigation-next:before {
        padding-left: 3px;
    }
    .VueCarousel .VueCarousel-navigation-button::before {
        font-size: 14px;
        width: 26px;
        height: 26px;
        line-height: 2;
    }
</style>
