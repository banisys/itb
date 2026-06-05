<template>
    <div>
        <modal
            id="admin-crm-banner-services-list-modal"
            :title="store ? store.store_name : ''"
            size="modal-xl modal-dialog-scrollable"
            @show="refresh"
            :show-confirm-button="false"
        >
            <my-list
                id="admin-crm-banner-services-list"
                model="BannerService"
                :api-url="apiUrl"
                :fields="fields"
                :user="user"
                :load-on-start="false"
                :use-state="false"
                :append-params="appendParams"
                :default-custom-actions="['view']"
                :show-top-pagination="false"
                :filters="filters"
                table-class="table-responsive table-sm table-hover"
                detail-row-component="banner-services-list-detail-row"
                :sort-order="[{field: 'end_at', sortField: 'end_at', direction: 'desc'}]">

                <template slot="top" v-if="$root.can('create', 'BannerService', user)">
                    <button v-if="$root.can('create', 'BannerService', user)" class="btn btn-primary float-right"
                            @click.prevent="createItem()">
                        <i class="fa fa-plus"></i>
                        قرارداد جدید
                    </button>
                    <div class="clearfix"></div>
                </template>

                <template slot="position" slot-scope="props">
                    <table class="table table-bordered table-sm">
                        <tr>
                            <th>موقعیت</th>
                            <th>صفحه</th>
                        </tr>
                        <tr v-for="module in props.rowData.modules">
                            <td>{{ module.moduleposition.code }} - ({{ module.moduleposition.label }})</td>
                            <td>
                                <span v-for="page in module.pages" class="btn btn-sm btn-info m-1">
                                    {{ page.name }}
                                </span>
                                <a v-for="category in module.categories"  :href="category.link" target="_blank">
                                    <span class="btn btn-sm btn-secondary m-1">
                                        {{ category.name }}
                                    </span>
                                </a>
                            </td>
                        </tr>
                    </table>
                </template>

                <template slot="start_at" slot-scope="props">
                    <span :title="props.rowData.start_at.substr(11, 8)">
                        {{ props.rowData.start_at.substr(0, 10) }}
                    </span>
                </template>

                <template slot="end_at" slot-scope="props">
                    <span :title="props.rowData.end_at.substr(11, 8)">
                        {{ props.rowData.end_at.substr(0, 10) }}
                    </span>
                </template>

                <template slot="active" slot-scope="props">
                    <span :class="actives[props.rowData.active]['color']"
                          :title="actives[props.rowData.active]['title']">
                            <i :class="['fa', 'fa-lg', actives[props.rowData.active]['icon']]"></i>
                    </span>
                </template>

                <template slot="amount" slot-scope="props">
                    {{ props.rowData.amount.toLocaleString() }}
                </template>

                <template slot="custom-actions" slot-scope="props">
                    <button v-if="$root.can('update', 'BannerService', user)" class="btn btn-sm btn-primary"
                            title="ویرایش قرارداد" @click.prevent="editItem(props.rowData, props.rowIndex)">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <button v-if="$root.can('delete', 'BannerService', user)" class="btn btn-sm btn-danger"
                            title="حذف قرارداد" @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                        <i class="fa fa-trash"></i>
                    </button>
                </template>

            </my-list>
        </modal>
    </div>
</template>

<script>
import Vue from 'vue';
    import Modal from "../../Modal";

    import BannerServicesListDetailRow from './BannerServicesListDetailRow';
    Vue.component('banner-services-list-detail-row', BannerServicesListDetailRow);

    export default {
        name: 'admin-crm-banner-services-list',
        components: { Modal },
        data: function () {
            let self = this;

            return {
                actives: {
                    '1': {color: 'text-success', title: 'فعال', icon: 'fa-check-circle'},
                    '0': {color: 'text-danger', title: 'غیر فعال', icon: 'fa-times-circle'},
                },
                service_types: {
                    'new': {title: 'جدید'},
                    'renew': {title: 'تمدیدی'},
                },
                oldStoreId: 0,
                selected: null,
                apiUrl: '',
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: 'type',
                        title: 'نوع قرارداد',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap en',
                        callback(val) {
                            return val ? self.service_types[val]['title'] : '';
                        }
                    },
                    {
                        name: '__slot:position',
                        title: 'موقعیت',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:start_at',
                        title: 'تاریخ شروع',
                        sortField: 'start_at',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap en',
                    },
                    {
                        name: '__slot:end_at',
                        title: 'تاریخ انقضا',
                        sortField: 'end_at',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap en',
                    },
                    {
                        name: '__slot:active',
                        title: 'وضعیت',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '70px',
                    },
                    {
                        name: '__slot:amount',
                        title: 'مبلغ (تومان)',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap',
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
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        sortField: 'id',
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
            'store': {
                required: true,
            },
        },
        methods: {
            refresh () {
                let self = this;
                let vueCom = self.$children[0].$children[0].$refs.vuetable;

                if (self.store) {

                    self.apiUrl = self.$root.siteUrl + 'admin/crm/' + self.store.id + '/banner-services';

                    if (self.oldStoreId === self.store.id) {
                        vueCom.refresh();
                    } else {
                        vueCom.setData([]);
                    }

                    self.oldStoreId = self.store.id;
                }
            },
            showModal (modalId, data) {
                this.selected = data;
                this.$root.showModal(modalId);
            },
            createItem() {
                let storeId = this.store.user_id;
                window.open(this.$root.siteUrl + 'admin/banner-services/create?storeid=' + storeId);
            },
            editItem(data, index) {
                window.open(this.$root.siteUrl + 'admin/banner-services/' + data.id + '/edit');
            },
            change () {
                this.$emit('callback');
                this.refresh();
            },
            deleteItem(data, index) {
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

                        axios['delete'](self.$root.siteUrl + 'admin/banner-services/' + data.id)
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.change();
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
        },
        computed: {

        },
        mounted () {
            //window.BB = this;
        }
    }
</script>
