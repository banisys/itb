<template>
    <div>
        <!-- admin-crm-help -->
        <admin-crm-files-help></admin-crm-files-help>

        <!-- admin-crm-files-form -->
        <admin-crm-files-form
            :all-cities-states="allCitiesStates"
            @callback="refresh"
            :store="selected">
        </admin-crm-files-form>

        <my-list
            id="admin-crm-files-list"
            model="CrmFile"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="[]"
            search
            table-class="table-responsive table-hover table-sm"
            :filters="filters"
            detail-row-component="crm-file-detail-row">

            <template slot="top">
                <button v-if="canCreate()" class="btn btn-success" @click.prevent="createItem()">
                    <i class="fa fa-plus"></i>
                    ایجاد فایل جدید
                </button>

                <button class="btn btn-warning float-right" @click.prevent="showModalHelp">
                    <i class="fa fa-question"></i> فلوچارت
                </button>

                <!--
                <button class="btn btn-secondary float-right mr-1" @click.prevent="bReturn2SalesExpert()">
                    <i class="fa fa-share-square-o"></i> برگشت به کارشناس فروش بدلیل نقص اطلاعات
                </button>
                -->

                <button v-if="canSend2Admin()" class="btn btn-primary float-right mr-1" @click.prevent="bSend2Admin()">
                    <i class="fa fa-share-square-o"></i>
                    ارسال به مدیر فروش
                </button>

                <button v-if="canDelete()" class="btn btn-danger float-right mr-1" @click.prevent="bDelete()">
                    <i class="fa fa-trash"></i>
                    حذف
                </button>

                <div class="clearfix"></div>
                <hr/>
            </template>

            <template slot="created_at" slot-scope="props">
                <span dir="ltr" :title="props.rowData.created_at.substr(11, 8)">{{ props.rowData.created_at.substr(0, 10) }}</span>
            </template>

            <template slot="store" slot-scope="props">
                <template v-if="props.rowData.user && props.rowData.user.seller">
                    <a :href="props.rowData.user.seller.link" target="_blank" :title="props.rowData.user.seller.store_name">
                        <i class="fa fa-external-link"></i>
                    </a>
                </template>
            </template>

            <template slot="user_name" slot-scope="props">
                <div>
                    {{ props.rowData.user_gender ? genders[props.rowData.user_gender] : '' }}
                    {{ props.rowData.user_name }}
                </div>
                <div class="text-truncate en" style="max-width: 100px" :title="props.rowData.user_email">
                    {{ props.rowData.user_email }}
                </div>
            </template>

            <template slot="manager_name" slot-scope="props">
                <div>
                    {{ props.rowData.manager_gender ? genders[props.rowData.manager_gender] : '' }}
                    {{ props.rowData.manager_name }}
                </div>
                <div class="text-truncate en" style="max-width: 100px" :title="props.rowData.manager_email">
                    {{ props.rowData.manager_email }}
                </div>
            </template>


            <template slot="tel" slot-scope="props">
                <span class="en" dir="ltr">
                    <template v-if="props.rowData.pre_tel">
                        ({{ props.rowData.pre_tel }})
                    </template>
                    {{ props.rowData.tel }}
                </span>
            </template>

            <template slot="fax" slot-scope="props">
                <span class="en" dir="ltr">
                    <template v-if="props.rowData.pre_fax">
                        ({{ props.rowData.pre_fax }})
                    </template>
                    {{ props.rowData.fax }}
                </span>
            </template>

            <template slot="address" slot-scope="props">
                {{ props.rowData.city.state.name }}، {{ props.rowData.city.name }}، {{ props.rowData.address }}
            </template>

            <template slot="status" slot-scope="props">
            <span :class="[statuses[props.rowData.status]['color']]"
                  :title="statuses[props.rowData.status]['title']">
                    <i :class="['fa', 'fa-lg', statuses[props.rowData.status]['icon']]"></i>
            </span>
            </template>

            <template slot="custom-actions" slot-scope="props">
                <button v-if="canView(props.rowData, props.rowIndex)" title="جزئیات" class="btn btn-sm btn-primary"
                    @click.prevent="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i>
                </button><button v-if="canEdit(props.rowData, props.rowIndex)" title="ویرایش" class="btn btn-sm btn-success"
                                 @click.prevent="editItem(props.rowData, props.rowIndex)">
                <i class="fa fa-pencil"></i>
            </button><button v-if="canDelete(props.rowData, props.rowIndex)" title="حذف" class="btn btn-sm btn-danger"
                             @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                <i class="fa fa-trash"></i>
            </button>
            </template>

        </my-list>

        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
    </div>
</template>

<script>
    import Vue from 'vue';
    import CrmFileDetailRow from './DetailRow';
    import AdminCrmFilesForm from "./Form";
    import AdminCrmFilesHelp from "./Help";

    Vue.component('crm-file-detail-row', CrmFileDetailRow);

    export default {
        components: {AdminCrmFilesHelp, AdminCrmFilesForm},
        data: function () {
            let self = this;

            return {
                selectedCount: 0,
                loadingAjax: false,
                selected: null,
                statuses: {
                    'ap': {color: 'text-success', title: 'تایید شده', icon: 'fa-check-circle'},
                    're': {color: 'text-danger', title: 'رد شده', icon: 'fa-times-circle'},
                    'pm': {color: 'text-warning', title: 'منتظر بررسی مدیر فروش', icon: 'fa-clock-o'},
                    'pa': {color: 'text-primary', title: 'منتظر بررسی ادمین', icon: 'fa-clock-o'},
                    'cr': {color: 'text-secondary', title: 'ایحاد شده', icon: 'fa-magic'},
                },
                genders: {
                    'male': 'آقای',
                    'female': 'خانم',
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
                        name: '__slot:created_at',
                        title: 'تاریخ ایجاد',
                        sortField: 'created_at',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap text-sm',
                    },
                    {
                        name: 'store_name',
                        title: 'نام فایل',
                        sortField: 'store_name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left text-sm',
                    },
                    {
                        name: '__slot:store',
                        title: 'فروشگاه',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:user_name',
                        title: 'مسئول',
                        sortField: 'user_name',
                        titleClass: 'text-center',
                        dataClass: 'text-center text-sm',
                    },
                    {
                        name: '__slot:manager_name',
                        title: 'مدیر',
                        sortField: 'manager_name',
                        titleClass: 'text-center',
                        dataClass: 'text-center text-sm',
                    },
                    {
                        name: 'user_mobile',
                        title: 'موبایل',
                        sortField: 'user_mobile',
                        titleClass: 'text-center',
                        dataClass: 'text-center text-sm',
                    },
                    {
                        name: '__slot:tel',
                        title: 'تلفن',
                        sortField: 'tel',
                        titleClass: 'text-center',
                        dataClass: 'text-center text-sm',
                    },
                    {
                        name: '__slot:fax',
                        title: 'فکس',
                        sortField: 'fax',
                        titleClass: 'text-center',
                        dataClass: 'text-center text-sm',
                    },
                    {
                        name: '__slot:address',
                        title: 'آدرس',
                        sortField: 'address',
                        titleClass: 'text-left',
                        dataClass: 'text-left text-sm',
                    },
                    {
                        name: '__slot:status',
                        title: 'وضعیت',
                        sortField: 'status',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-center',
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
                appendParams: {'state_id': '', 'user_city_id': '', 'sales_expert_id': '', 'status': ''},
                filters: [
                    {
                        name: 'sales_expert_id',
                        label: 'کارشناس فروش',
                        hide: self.$root.can('onlyown', 'Crm', self.user),
                        options: function () {
                            return self.allSalesExperts;
                        }
                    },
                    {
                        name: 'status',
                        label: 'وضعیت',
                        options: function () {
                            return [
                                {text: 'ایجاد شده', value: 'cr'},
                                {text: 'منتظر بررسی مدیر فروش', value: 'pm'},
                                {text: 'رد شده', value: 're'},
                                {text: 'منتظر بررسی ادمین', value: 'pa'},
                                {text: 'تایید شده', value: 'ap'},
                            ];
                        }
                    },
                    {
                        name: 'state_id',
                        label: 'استان',
                        options: function () {
                            return self.allStates;
                        },
                        relations: [
                            {
                                name: 'user_city_id',
                                label: 'شهر',
                                options: function () {
                                    return self.allCities.filter(function (el) {
                                        if (el.state_id === self.appendParams['state_id']) return el;
                                    });
                                }
                            },
                        ],
                    },
                ],
            };
        },
        props: {
            'user': {
                type: Object,
                required: true
            },
            'all-states': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-cities': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-cities-states': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-sales-experts': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/crm-files';
            },
        },
        methods: {
            refresh() {
                let self = this;

                let list = self.$root['admin-crm-files-list'];
                if (list) {
                    list.getState();
                }
            },
            showModal(modalId, data) {
                this.selected = data;
                this.$root.showModal(modalId);
            },
            canDelete(data, index) {
                if (data === undefined && index === undefined) {
                    return this.$root.can('delete', 'CrmFile', this.user) && this.$root.can('onlyown', 'CrmFile', this.user);
                } else {
                    return this.$root.can('delete', 'CrmFile', this.user) && this.$root.can('onlyown', 'CrmFile', this.user) &&
                        data.sales_expert_id === this.user.id && data.status === 'cr';
                }
            },
            canView(data, index) {
                return this.$root.can('view', 'CrmFile', this.user) && (data.sales_expert_id === this.user.id || !this.$root.can('onlyown', 'CrmFile', this.user));
            },
            canEdit(data, index) {
                return this.$root.can('update', 'CrmFile', this.user) && this.$root.can('onlyown', 'CrmFile', this.user) &&
                    data.sales_expert_id === this.user.id && data.status === 'cr';
            },
            canSend2Admin() {
                return this.$root.can('status', 'CrmFile', this.user) && this.$root.can('onlyown', 'CrmFile', this.user)
            },
            canReject(data, index) {

            },
            canApprove(data, index) {

            },
            canCreate() {
                return this.$root.can('create', 'CrmFile', this.user) && this.$root.can('onlyown', 'CrmFile', this.user);
            },
            editItem(data, index) {
                this.showModal('admin-crm-files-form-modal', data);
            },
            viewItem(data, index) {
                this.$root['admin-crm-files-list'].$refs.vuetable.toggleDetailRow(data.id);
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

                        axios['delete'](self.apiUrl + '/' + data.id)
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.refresh();
                                if (response && response.data && response.data.message) {
                                    self.$root.toastr.success(response.data.message);
                                }
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                });
            },
            createItem() {
                this.showModal('admin-crm-files-form-modal', null);
            },
            showModalHelp() {
                this.$root.showModal('admin-crm-files-help-modal');
            },
            bReturn2SalesExpert() {
                let self = this;
                let ids = self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo;

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: ids.length + ' آیتم به کارشناس فروش مربوطه برگشت داده خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-return2salesexpert', {ids: ids})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.refresh();
                                if (response && response.data && response.data.message) {
                                    self.$root.toastr.success(response.data.message);
                                }

                                self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo = [];
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    } else {
                        self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo = [];
                    }
                }).catch(function () {
                    self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo = [];
                });
            },
            bSend2Admin() {
                let self = this;
                let ids = self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo;

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: ids.length + ' آیتم برای بررسی به مدیر ارسال خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-send2admin', {ids: ids})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.refresh();
                                if (response && response.data && response.data.message) {
                                    self.$root.toastr.success(response.data.message);
                                }

                                self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo = [];
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    } else {
                        self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo = [];
                    }
                }).catch(function () {
                    self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo = [];
                });
            },
            bDelete() {
                let self = this;
                let ids = self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo;

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: ids.length + ' آیتم حذف خواهد شد. ادامه می دهید؟',
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-delete', {ids: ids})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.refresh();
                                if (response && response.data && response.data.message) {
                                    self.$root.toastr.success(response.data.message);
                                }

                                self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo = [];
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    } else {
                        self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo = [];
                    }
                }).catch(function () {
                    self.$root['admin-crm-files-list'].$refs.vuetable.selectedTo = [];
                });
            }
        },
        mounted() {
            //window.C = this;
        }
    }
</script>

<style scoped>

</style>
