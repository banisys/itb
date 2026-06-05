<template>
    <my-list
            :init-data="initData"
            model="SellerProduct"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['delete']"
            search
            :filters="filters"
            table-class="table-responsive table-hover table-sm"
            detail-row-component="seller-product-detail-row">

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

        <template slot="product_name" slot-scope="props">
            <template v-if="props.rowData.product">
                {{ props.rowData.product.name }}
                <a :href="props.rowData.product.link" target="_blank">
                    <i class="fa fa-external-link"></i>
                </a>
            </template>
        </template>

        <template slot="admin" slot-scope="props">
            <template v-if="props.rowData.admin">
                {{ props.rowData.admin.name }}
            </template>
        </template>

        <template slot="status" slot-scope="props">
            <div :title="statuses[props.rowData.status]['title']" data-toggle="tooltip">
                <span class="btn btn-secondary btn-sm">{{ statuses[props.rowData.status]['label'] }}</span>
            </div>
        </template>

        <template slot="admin_note" slot-scope="props">
            <div :title="props.rowData.admin_note" v-if=" props.rowData.admin_note" data-toggle="tooltip">
                {{ props.rowData.admin_note.substr(0, 15) }}...
            </div>
        </template>

        <template slot="custom-actions" slot-scope="props">
            <button class="btn btn-sm btn-warning" title="رهگیری" data-toggle="tooltip"
                    @click.prevent="findItem(props.rowData, props.rowIndex)">
                <i class="fa fa-search-plus"></i></button>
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
            <modal-select-product
                    placeholder=""
                    button-caption="فیلتر کالا"
                    :user="user"
                    :selected="null"
                    @change="doFilterProduct"
                    :all-categories="allCategories"
                    :all-subcategories="allSubcategories"
                    :all-brands="allBrands"
            >
            </modal-select-product>

            <div class="mr-1">
                <select class="form-control bg-info text-white" @change.prevent="bchangeStatus">
                    <option value="">تغییر وضعیت به...؟</option>
                    <option value="created">ایجاد شده</option>
                    <option value="readed">منتظر انتخاب</option>
                    <option value="selected">منتظر امکان سنجی</option>
                    <option value="rejected">رد شده</option>
                    <option value="approved">تایید شده</option>
                    <option value="assignment">منتظر ارجاع</option>
                </select>
            </div>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import SellerProductDetailRow from './DetailRow';
    Vue.component('seller-product-detail-row', SellerProductDetailRow);

    import ModalSelectSeller from "./../sellers/ModalSelectSeller";
    import ModalSelectProduct from "./../products/ModalSelectProduct";

    export default {
        components: {ModalSelectSeller, ModalSelectProduct},
        data () {
            let self = this;

            return {
                robot_statuses: {
                    'a': {color: 'text-success', title: 'تایید شده', icon: 'fa-check'},
                    'r': {color: 'text-danger', title: 'رد شده', icon: 'fa-times-circle'},
                    'p': {color: 'text-warning', title: 'منتظر بررسی', icon: 'fa-clock-o'},
                    'na': {color: 'text-black', title: 'بدون ربات', icon: 'fa-exclamation-triangle'},
                },
                statuses: {
                    'created': {label: 'ایجاد شده', title: 'لینک کالا از سایت مپ، خوانده شده و در صف کراول ربات قرار گرفته است.'},
                    'readed': {label: 'منتظر انتخاب', title: 'لینک کالا کراول اولیه شده و نام کالا خوانده شده است. در این وضعیت کالا در پنل انتخاب، دیده می شود.'},
                    'selected': {label: 'منتظر امکان سنجی', title: 'برای کارشناس ارسال شده و منتظر امکان سنجی است.'},
                    'rejected': {label: 'رد شده', title: 'ادمین، کالا را بررسی و بدلایلی آن را رد کرده. کالای رد شده از چرخه خارج می شود و امکان ارسال مجدد آن توسط فروشنده نیست.'},
                    'connected': {label: 'متصل شده', title: 'ادمین، کالا را به یک کالای موجود، متصل کرده است. فروشنده می تواند این کالا را قیمت گذاری کند.'},
                    'approved': {label: 'تایید شده', title: 'کالا پذیرفته شده و منتظر ساخت اولیه است.'},
                    'assignment': {label: 'منتظر ارجاع', title: 'کالا منتظر ارجاع است.'},
                    'assigned': {label: 'ارجاع شده', title: 'کالا برای تکمیل به کارشناس مربوطه ارجاع شده است.'},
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
                        name: '__slot:product_name',
                        title: 'کالای آی تی بازار',
                        sortField: 'product_id',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:admin',
                        title: 'تخصیص به',
                        sortField: 'admin_id',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:status',
                        title: 'وضعیت',
                        sortField: 'status',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center nowrap',
                    },
                    {
                        name: '__slot:admin_note',
                        title: 'توضیحات ادمین',
                        sortField: 'admin_note',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left nowrap',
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
                appendParams: {user_id: '', product_id: '', admin_id: '', status: ''},
                filters: [
                    {
                        name: 'status',
                        label: 'وضعیت',
                        options: function () {
                            return [
                                {value: 'created', text: 'ایجاد شده'},
                                {value: 'readed', text: 'منتظر انتخاب'},
                                {value: 'selected', text: 'منتظر امکان سنجی'},
                                {value: 'rejected', text: 'رد شده'},
                                {value: 'connected', text: 'متصل شده'},
                                {value: 'approved', text: 'تایید شده'},
                                {value: 'assignment', text: 'منتظر ارجاع'},
                                {value: 'assigned', text: 'ارجاع شده'},
                            ];
                        }
                    },
                    {
                        name: 'admin_id',
                        label: 'فیلتر تخصیص',
                        options: function () {
                            return self.allAdmins;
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
            'all-admins': {
                type: Array,
                default() {
                    return [];
                }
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
            can (action, model) {
                if (this.$children[0]) {
                    return this.$children[0].can(action, model);
                }

                return false;
            },
            doFilterUser (val) {
                this.appendParams.user_id = val;
                this.$children[0].onFilter();
            },
            doFilterProduct (val) {
                //console.log(val);
                this.appendParams.product_id = val;
                this.$children[0].onFilter();
            },
            findItem (data, index) {
                let self = this;
                let key = '';

                switch (data.status) {
                    case 'readed':
                        key = 'admin/select-products';
                        break;
                    case 'selected':
                        key = 'admin/possibility-products';
                        break;
                    case 'approved':
                        key = 'admin/create-products';
                        break;
                    default:
                        return;
                }

                let state = {
                    'appendParams': {'q': 'id:' + data.id},
                    'currentPage': 1,
                    'sortOrder': [],
                };

                localStorage.setItem(self.$root.siteUrl + key, JSON.stringify(state));

                window.location = self.$root.siteUrl + key;
            },
            bchangeStatus (bclear) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let el = event.target;


                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    el.value = '';
                    return false;
                }

                let status = el.options[el.selectedIndex].text;

                self.$swal({
                    title: 'وضعیت ' + ids.length + ' آیتم به "' + status + '" تغییر خواهد کرد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-change-status', {ids: ids, status: el.value})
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
            }
        },
        computed: {
            apiUrl () {
                return this.$root.siteUrl + 'admin/sellers-products';
            },
        },
        mounted () {

        }
    }
</script>
