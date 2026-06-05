<template>
    <my-list
            id="admin-possibility-products-list"
            model="PossibilityProduct"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="[]"
            search
            :filters="filters"
            table-class="table-responsive table-hover table-sm"
            detail-row-component="possibility-product-detail-row">

        <template slot="top">
            <!--
            <modal-connection-product
                    @connect="connectItem"
                    @approve="approve"
                    @reject="reject"
                    :all-brands="allBrands"
                    :all-categories="allCategories"
                    :all-subcategories="allSubcategories"
                    :user="user"
                    :seller-product="selected">
            </modal-connection-product>
            -->
        </template>

        <template slot="name" slot-scope="props">
            {{ props.rowData.name }}
            <a :href="props.rowData.url" target="_blank" rel="nofollow noopener noreferrer">
                <i class="fa fa-external-link"></i>
            </a>
        </template>

        <template slot="store_name" slot-scope="props">
            {{ props.rowData.user.seller.store_name }}
            <a v-if="props.rowData.user.seller.link" :href="props.rowData.user.seller.link" target="_blank">
                <i class="fa fa-external-link"></i>
            </a>
        </template>

        <template slot="robot_status" slot-scope="props">
            <template v-if="props.rowData.user.bot">
                <span
                    :class="[robot_statuses[props.rowData.user.bot.status]['color']]"
                    :title="robot_statuses[props.rowData.user.bot.status]['title']">
                    <i :class="['fa', 'fa-lg', robot_statuses[props.rowData.user.bot.status]['icon']]"></i>
                </span>
            </template>
            <template v-else>
                <span
                    :class="[robot_statuses['na']['color']]"
                    :title="robot_statuses['na']['title']">
                    <i :class="['fa', 'fa-lg', robot_statuses['na']['icon']]"></i>
                </span>
            </template>
        </template>

        <template slot="custom-actions" slot-scope="props">
            <button class="btn btn-sm btn-primary" title="جزئیات" @click.prevent="viewItem(props.rowData, props.rowIndex)">
                <i class="fa fa-eye"></i></button>
        </template>

        <template slot="filters">
            <modal-select-seller
                    placeholder=""
                    button-caption="فیلتر فروشگاه"
                    :user="user"
                    :selected="null"
                    @change="doFilterUser"
            >
            </modal-select-seller>

            <div class="mr-1">
                <button class="btn btn-success" @click.prevent="bApprove">
                    <i class="fa fa-check"></i>
                    تایید کالاهای انتخاب شده
                </button>

                <select class="form-control bg-danger text-white" @change.prevent="bReject">
                    <option value="">به دلیل ... رد شود.</option>
                    <option value="undependent">کالای نامربوط</option>
                    <option value="notexist">ناموجود در سایت فروشنده</option>
                    <option value="httperror">خطا در سایت فروشنده</option>
                    <option value="other">دلایل دیگر</option>
                </select>
            </div>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import PossibilityProductDetailRow from './DetailRow';
    Vue.component('possibility-product-detail-row', PossibilityProductDetailRow);

    import ModalSelectSeller from "./../sellers/ModalSelectSeller";
    import ModalConnectionProduct from "./../products/ModalConnectionProduct";

    export default {
        components: {ModalSelectSeller, ModalConnectionProduct},
        data () {
            let self = this;

            return {
                selected: null,
                robot_statuses: {
                    'a': {color: 'text-success', title: 'تایید شده', icon: 'fa-check'},
                    'r': {color: 'text-danger', title: 'رد شده', icon: 'fa-times-circle'},
                    'p': {color: 'text-warning', title: 'منتظر بررسی', icon: 'fa-clock-o'},
                    'na': {color: 'text-black', title: 'بدون ربات', icon: 'fa-exclamation-triangle'},
                },
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__checkbox',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:name',
                        title: 'نام کالای فروشنده',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:store_name',
                        title: 'فروشگاه',
                        sortField: 'user_id',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:robot_status',
                        title: 'ربات قیمت خوان',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: 'id',
                        title: 'شناسه',
                        sortField: 'id',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
                appendParams: {user_id: '', robot_status: ''},
                filters: [
                    {
                        name: 'robot_status',
                        label: 'وضعیت ربات قیمت خوان',
                        options: function () {
                            return [
                                {text: 'تایید شده', value: 'a'},
                                {text: 'منتظر بررسی', value: 'p'},
                                {text: 'رد شده', value: 'r'},
                                {text: 'بدون ربات', value: 'na'},
                            ];
                        }
                    },

                ],
            };
        },
        props: {
            'init-data': {
                type: Object,
            },
            'user': {
                type: Object,
                required: true
            },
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
            'all-subcategories': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        methods: {
            refresh () {
                this.$children[0].$refs.vuetable.refresh();
            },
            can (action, model) {
                if (this.$children[0]) {
                    return this.$children[0].can(action, model);
                }

                return false;
            },
            doFilterUser (val) {
                this.appendParams.user_id = val;
                this.$children[0].doFilter();
            },
            doFilterProduct (val) {
                this.appendParams.product_id = val;
                this.$children[0].doFilter();
            },
            viewItem (data, index) {
                this.$root['admin-possibility-products-list'].$refs.vuetable.toggleDetailRow(data.id);
                /*let self = this;
                self.selected = data;
                data.selected = true;

                $('#connectionProductModal').modal();*/
            },
            bApprove (bclear) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let items = [];


                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    return false;
                }


                self.$swal({
                    title: ids.length + ' آیتم تایید خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-approve', {ids: ids})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.$children[0].$refs.vuetable.refresh();

                                if (response.data.success) {
                                    self.$root.toastr.success(response.data.success);
                                    self.$children[0].$refs.vuetable.selectedTo = [];
                                    self.selectedCount = 0;
                                    bclear();
                                }
                                if (response.data.error)
                                    self.$root.toastr.error(response.data.error);
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    } else {
                        self.$children[0].$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                    bclear();
                });
            },
            bReject () {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let el = event.target;


                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    el.value = '';
                    return false;
                }


                self.$swal({
                    title: ids.length + ' آیتم رد خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-reject', {ids: ids, admin_note: el.value})
                            .then(function (response) {
                                self.loadingAjax = false;
                                el.value = '';
                                self.$children[0].$refs.vuetable.refresh();

                                if (response.data.success) {
                                    self.$root.toastr.success(response.data.success);
                                    self.$children[0].$refs.vuetable.selectedTo = [];
                                    self.selectedCount = 0;
                                }
                                if (response.data.error)
                                    self.$root.toastr.error(response.data.error);
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;
                                el.value = '';

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                    else {
                        el.value = '';
                        self.$children[0].$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                    el.value = '';
                });
            },
            connectItem (id1, id2) {
                let self = this;

                self.loadingAjax = true;
                axios['post'](self.apiUrl + '/' + id1 + '/connect', {product_id: id2})
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.refresh();

                        self.$root.toastr.success('متصل شد.');
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            }
        },
        computed: {
            apiUrl () {
                return this.$root.siteUrl + 'admin/possibility-products';
            },
        },
        mounted() {
            //window.ORO = this;
        }
    }
</script>
