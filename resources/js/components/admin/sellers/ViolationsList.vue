<template>
    <my-list
            :init-data="null"
            model="Violation"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="[]"
            table-class="table-responsive table-sm table-hover"
            :load-on-start="false"
            :use-state="false"
            :filters="filters"
            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

        <template slot="product" slot-scope="props">
            {{ props.rowData.price.product.name }}
            <a :href="props.rowData.price.product.link" target="_blank"><i class="fa fa-external-link"></i></a>
        </template>


        <template slot="price_status" slot-scope="props">
            <span :title="statuses[(props.rowData.price.status)]['title']"
                  :class="[statuses[(props.rowData.price.status)]['color']]">
                <i :class="['fa', 'fa-lg', statuses[(props.rowData.price.status)]['icon']]"></i>
            </span>
        </template>

        <template slot="created_at" slot-scope="props">
            <span v-if="props.rowData.created_at" class="en" dir="ltr" :title="props.rowData.created_at">
                {{ props.rowData.created_at.substr(0, 10) }}
            </span>
        </template>

        <template slot="suspend_end_at" slot-scope="props">
            <span v-if="props.rowData.suspend_end_at" class="en" dir="ltr" :title="props.rowData.suspend_end_at">
                {{ props.rowData.suspend_end_at.substr(0, 10) }}
            </span>
        </template>

        <template slot="notify" slot-scope="props">
            <span :title="notifies[(props.rowData.notify)]['title']"
                  :class="[notifies[(props.rowData.notify)]['color']]">
                <i :class="['fa', 'fa-lg', notifies[(props.rowData.notify)]['icon']]"></i>
            </span>
        </template>

        <template slot="custom-actions" slot-scope="props">
            <button v-if="can('delete')" class="btn btn-sm btn-danger" title="حذف"
                    @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                <i class="fa fa-trash"></i>
            </button>
        </template>

        <div slot="top" v-if="loadingAjax" class="loading-ajax">در حال دریافت اطلاعات...</div>
    </my-list>
</template>

<script>
    //
    export default {
        name: 'admin-sellers-violations-list',
        components: {},
        data: function () {
            let self = this;

            return {
                loaded: false,
                loadingAjax: false,
                notifies: {
                    '0': {color: 'text-danger', icon: 'fa-times-circle', title: 'اطلاع رسانی نشده'},
                    '1': {color: 'text-success', icon: 'fa-check-circle', title: 'اطلاع رسانی شده'},
                },
                statuses: {
                    'u': {color: 'text-danger', icon: 'fa-times-circle', title: 'عدم انتشار'},
                    'p': {color: 'text-success', icon: 'fa-check-circle', title: 'منتشر شده'},
                    's': {color: 'text-warning', icon: 'fa-minus-circle', title: 'معلق'},
                },
                causes: {
                    'fake_down': {title: 'پایین تر از قیمت قابل تحویل'},
                    'fake_up': {title: 'بالاتر از قیمت واقعی'},
                    'stoke': {title: 'کالای کارکرده'},
                    'different': {title: 'برند متفاوت'},
                    'guaranty': {title: 'عدم تطابق گارانتی'},
                    'notexists': {title: 'عدم موجودی'},
                    'notupdate': {title: 'عدم تطابق قیمت با سایت'},
                    'notsame': {title: 'عدم تحویل کالا با قیمت اعلام شده'},
                    'conflict_technical_specifications': {title: 'عدم تطابق مشخصات فنی'},
                    'wronglink': {title: 'لینک اشتباه'},
                    'fake': {title: 'قیمت غیر واقعی'},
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
                        name: '__slot:product',
                        title: 'کالا',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'amount',
                        title: 'قیمت تخلف',
                        sortField: 'amount',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        callback(val) {
                            return val.toLocaleString();
                        },
                        width: '1%',
                    },
                    {
                        name: 'price.amount',
                        title: 'قیمت فعلی',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        callback(val) {
                            return val.toLocaleString();
                        },
                        width: '1%',
                    },
                    {
                        name: '__slot:price_status',
                        title: 'وضعیت قیمت',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: 'num',
                        title: 'چندمین بار؟',
                        sortField: 'num',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:created_at',
                        title: 'شروع تعلیق',
                        sortField: 'created_at',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:suspend_end_at',
                        title: 'پایان تعلیق',
                        sortField: 'suspend_end_at',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: 'cause',
                        title: 'علت',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        sortField: 'cause',
                        callback(val) {
                            return self.causes[val] ? self.causes[val]['title'] : '';
                        },
                    },
                    {
                        name: '__slot:notify',
                        title: 'اطلاع رسانی؟',
                        sortField: 'notify',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%'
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
                appendParams: {},
                filters: [],
            };
        },
        props: {
            'user': {
                type: Object,
                required: true
            },
            'seller-id': {
                type: Number,
                required: true
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/sellers/' + this.sellerId + '/violations';
            },
        },
        methods: {
            can: function (action, model) {
                if (this.$children[0]) {
                    return this.$children[0].can(action, model);
                }

                return false;
            },
            refresh() {
                this.$children[0].$refs.vuetable.refresh();
            },
            deleteItem: function (data, index) {
                let self = this;

                self.$swal({
                    title: 'حذف شود؟ آیا مطمئن هستید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، حذف کن!',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['delete'](self.$root.siteUrl + 'admin/violations/' + data.id)
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.refresh();
                                self.$root.toastr.success(response.data.message);
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    if (error.response.data && error.response.data.message) {
                                        self.$root.toastr.error(error.response.data.message);
                                    } else {
                                        self.$root.toastr.error(error.response.statusText);
                                    }
                                }
                            });
                    }
                });
            },
            load() {
                if (this.loaded === false) {
                    this.refresh();
                    this.loaded = true;
                }
            }
        },
        mounted() {
            //
            window.sellerViolationsList = this;
        }
    }
</script>
