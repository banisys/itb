<template>
    <div>
        <!-- admin-crm-membership-service-form -->
        <admin-crm-membership-service-form
                @callback="change"
                :service="selected"
                :services="allServices"
                size="modal-dialog-scrollable"
                :store="store">
        </admin-crm-membership-service-form>

        <modal
                id="admin-crm-membership-services-list-modal"
                :title="store ? store.store_name : ''"
                size="modal-xl"
                @show="refresh"
                :show-confirm-button="false"
        >
            <my-list
                    @onLoaded="onLoaded"
                    id="admin-crm-membership-services-list"
                    model="MembershipService"
                    :api-url="apiUrl"
                    :fields="fields"
                    :user="user"
                    :load-on-start="false"
                    :use-state="false"
                    :append-params="appendParams"
                    :default-custom-actions="[]"
                    :show-top-pagination="false"
                    :filters="filters"
                    :sort-order="[{field: 'end_at', sortField: 'end_at', direction: 'desc'}]">

                <template slot="top" v-if="$root.can('create', 'MembershipService', user)">
                    <button v-if="$root.can('create', 'MembershipService', user)" class="btn btn-primary float-right" @click.prevent="createItem()">
                        <i class="fa fa-plus"></i>
                        قرارداد جدید
                    </button>
                    <div class="clearfix"></div>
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
                    <button v-if="$root.can('update', 'MembershipService', user)" class="btn btn-sm btn-primary"
                            title="ویرایش قرارداد" @click.prevent="editItem(props.rowData, props.rowIndex)">
                        <i class="fa fa-pencil"></i>
                    </button>
                    <button v-if="$root.can('delete', 'MembershipService', user)" class="btn btn-sm btn-danger"
                            title="حذف قرارداد" @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                        <i class="fa fa-trash"></i>
                    </button>
                </template>

            </my-list>
        </modal>
    </div>
</template>

<script>
    import Modal from "../../Modal";
    import AdminCrmMembershipServiceForm from "./MembershipServiceForm";

    export default {
        name: 'admin-crm-membership-services-list',
        components: {AdminCrmMembershipServiceForm, Modal },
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
                allServices: [],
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
                        name: 'start_at',
                        title: 'تاریخ شروع',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap en',
                    },
                    {
                        name: 'end_at',
                        title: 'تاریخ انقضا',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap en',
                    },
                    {
                        name: 'prices_count',
                        title: 'تعداد کالا',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap en',
                        callback(val) {
                            return val.toLocaleString();
                        }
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
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: 'id',
                        title: 'شناسه',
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
            'store': {
                required: true,
            },
        },
        methods: {
            refresh () {
                let self = this;
                let vueCom = self.$children[1].$children[0].$refs.vuetable;

                if (self.store) {

                    self.apiUrl = self.$root.siteUrl + 'admin/crm/' + self.store.id + '/membership-services';

                    if (self.oldStoreId === self.store.id) {
                        vueCom.refresh();
                    } else {
                        vueCom.setData([]);
                    }

                    self.oldStoreId = self.store.id;
                }
            },
            onLoaded () {
                let self = this;
                let vueCom = self.$children[1].$children[0].$refs.vuetable;
                if (vueCom) {
                    self.allServices = vueCom.tableData;
                }
            },
            showModal (modalId, data) {
                this.selected = data;
                this.$root.showModal(modalId);
            },
            createItem() {
                this.showModal('admin-crm-membership-service-form-modal', null);
            },
            editItem(data, index) {
                this.showModal('admin-crm-membership-service-form-modal', data);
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

                        axios['delete'](self.$root.siteUrl + 'admin/membership-services/' + data.id)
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
            window.L = this;
        }
    }
</script>
