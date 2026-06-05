<template>
    <my-list
            :init-data="initData"
            model="UserReport"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['delete']"
            search
            search-label="جستجوی گزارش دهنده"
            :filters="filters"
            detail-row-component="user-report-detail-row"
            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

        <template slot="reporter" slot-scope="props">
            {{ props.rowData.message.sender.name }} <span class="text-secondary">{{ props.rowData.message.sender.mobile }}</span>
            <span v-if="props.rowData.message.sender.seller">
                - {{ props.rowData.message.sender.seller.store_name }}
                <a :href="props.rowData.message.sender.seller.link" target="_blank"><i class="fa fa-external-link"></i></a>
            </span>
        </template>

        <div slot="text" slot-scope="props">
            <a class="btn btn-sm btn-primary" :href="$root.siteUrl + 'admin/messages/' + props.rowData.message_id + '/edit'">
                <i class="fa fa-expand"></i></a>
            <span class="text-secondary">
                {{ text(props.rowData) }} ...
            </span>
        </div>

        <template slot="store" slot-scope="props">
            <div v-if="props.rowData.price">
                {{ props.rowData.price.user.seller.store_name }}
                <a :href="props.rowData.price.user.seller.link" target="_blank"><i class="fa fa-external-link"></i></a>
            </div>
        </template>

        <template slot="product" slot-scope="props">
            <div v-if="props.rowData.price">
                {{ props.rowData.price.product.name }}
                <a :href="props.rowData.price.product.link" target="_blank"><i class="fa fa-external-link"></i></a>
            </div>
        </template>

        <template slot="reply" slot-scope="props">
            <span :class="['custom-actions', 'disabled', 'btn', 'btn-sm', reply_statuses[props.rowData.reply]['color']]"
                  :title="reply_statuses[props.rowData.reply]['title']">
                <i :class="['fa', reply_statuses[props.rowData.reply]['icon']]"></i>
            </span>
        </template>

        <template slot="done" slot-scope="props">
            <button v-if="can('status')" :class="['custom-actions', 'btn', 'btn-sm', done_statuses[props.rowData.done]['color']]"
                :title="done_statuses[props.rowData.done]['title']"
                    @click.prevent="bDone([props.rowData.id], props.rowData.done === 1 ? 0 : 1)">
                <i :class="['fa', done_statuses[props.rowData.done]['icon']]"></i>
            </button>
            <button v-else :class="['custom-actions', 'disabled', 'btn', 'btn-sm', done_statuses[props.rowData.done]['color']]"
                    :title="done_statuses[props.rowData.done]['title']">
                <i :class="['fa', done_statuses[props.rowData.done]['icon']]"></i>
            </button>
        </template>

        <div slot="created_at" slot-scope="props">
            <span class="en" dir="ltr">
                {{ props.rowData.created_at }}
            </span>
        </div>


        <template slot="filters">
            <modal-select-seller
                    close-on-select
                    :user="user"
                    :selected="null"
                    @change="doFilterUser">
            </modal-select-seller>

            <div class="mr-1">
                <button class="btn btn-warning" @click.prevent="done(0)">
                    <i class="fa fa-clock-o"></i>
                    منتظر بررسی
                </button>
            </div>
            <div>
                <button class="btn btn-success" @click.prevent="done(1)">
                    <i class="fa fa-check-circle"></i>
                    اقدام شد
                </button>
            </div>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import UserReportDetailRow from './DetailRow';
    Vue.component('user-report-detail-row', UserReportDetailRow);
    import ModalSelectSeller from "./../sellers/ModalSelectSeller";

    export default {
        name: 'admin-user-report-list',
        components: {ModalSelectSeller},
        data: function () {
            let self = this;

            return {
                done_statuses: {
                    '1': {color: 'btn-success', title: 'اقدام شده', icon: 'fa-check-circle'},
                    '0': {color: 'btn-warning', title: 'منتظر بررسی', icon: 'fa-clock-o'},
                },
                reply_statuses: {
                    '1': {color: 'btn-success', title: 'پاسخ داده شده', icon: 'fa-check-circle'},
                    '0': {color: 'btn-danger', title: 'پاسخ داده نشده', icon: 'fa-times-circle'},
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
                        name: '__slot:reporter',
                        title: 'گزارش دهنده',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left nowrap',
                    },
                    {
                        name: '__slot:text',
                        title: 'متن',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:store',
                        title: 'فروشگاه',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:product',
                        title: 'کالا',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'amount',
                        title: 'قیمت (تومان)',
                        sortField: 'amount',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        callback (val) {
                            return val.toLocaleString();
                        }
                    },
                    {
                        name: '__slot:reply',
                        title: 'پاسخ',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:done',
                        title: 'وضعیت',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:created_at',
                        title: 'تاریخ',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '170px',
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
                appendParams: {done: '', reply: '', user_id: ''},
                filters: [
                    {
                        name: 'done',
                        label: 'وضعیت',
                        options: function () {
                            return [
                                {text: 'اقدام شده', value: 1},
                                {text: 'منتظر بررسی', value: 0},
                            ];
                        }
                    },
                    {
                        name: 'reply',
                        label: 'فیلتر پاسخ',
                        options: function () {
                            return [
                                {text: 'پاسخ داده شده', value: 1},
                                {text: 'پاسخ داده نشده', value: 0},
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
        },
        methods: {
            refresh () {
                let self = this;

                if (self.$children[0] && self.$children[0]) {
                    self.$children[0].getState();
                }
            },
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
            doFilterUser (val) {
                this.appendParams.user_id = val;
                this.$children[0].onFilter();

            },
            text (data) {
                let text = data.message.text.substr(0, 300);

                let tmp = document.createElement("DIV");
                tmp.innerHTML = text;
                text = tmp.textContent || tmp.innerText || "";

                return text;
            },
            done (done) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;

                return self.bDone(ids, done, function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                    self.selectedCount = 0;
                });
            },
            bDone (ids, done, callback) {
                let self = this;
                let found = null;
                let items = [];

                ids.forEach(function (id) {
                    found = self.$children[0].$refs.vuetable.tableData.find(function (el) {
                        if (el.id === id) return el;
                    });

                    if (found) {
                        items.push({id: found.id, done: done});
                    }
                });

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند کالا را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: ids.length + ' آیتم به عنوان "' + self.done_statuses[done]['title'] + '" علامت خواهد خورد. ادامه می دهید؟',
                    type: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'بله، ادامه می دهم',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;

                        axios['post'](self.apiUrl + '/b-done', {items: items})
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.refresh();

                                if (response.data.success) {
                                    self.$root.toastr.success(response.data.success);
                                    self.$children[0].$refs.vuetable.selectedTo = [];

                                    if (callback) {
                                        callback();
                                    }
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
                    }
                }).catch(function () {
                    if (callback) {
                        callback();
                    }
                });
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/user-reports';
            },
        },
        mounted() {
            //window.UU = this;
        }
    }
</script>
