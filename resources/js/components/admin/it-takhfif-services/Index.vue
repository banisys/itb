<template>
    <div>
        <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>

        <div>
            <a v-if="$root.can('create', 'ItTakhfifService', user)" class="btn btn-primary"
               :href="$root.siteUrl + 'admin/it-takhfif-services/create'">
                <i class="fa fa-plus"></i>
                ایجاد قرارداد جدید
            </a>
            <hr/>
        </div>
        <my-list
            :api-token="apiToken"
            :model="model"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="[]"
            search
            table-class="table-responsive table-hover table-sm"
            :filters="filters"
            show-top-pagination
            detail-row-component="it-takhfif-service-detail-row"
            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

            <template slot="store" slot-scope="props">
                <a v-if="$root.can('update', model, user)"
                   :href="$root.siteUrl + 'admin/it-takhfif-services/' + props.rowData.id + '/edit'">
                    {{ props.rowData.user.seller.store_name }}
                </a>
                <template v-else>{{ props.rowData.user.seller.store_name }}</template>
                <a v-if="props.rowData.user.seller.website" :href="props.rowData.user.seller.website"
                   target="_blank" rel="nofollow noopener" class="">
                    <i class="fa fa-external-link"></i>
                </a>
            </template>
            <template slot="sales_expert" slot-scope="props">
              {{ props.rowData.sales_expert ? props.rowData.sales_expert.name : '' }}
            </template>
            <template slot="banners_count" slot-scope="props">
                <span class="badge badge-sm badge-success" title="بنر فعال">{{ props.rowData.active_banners_count }}</span>
                <span class="badge badge-sm badge-danger" title="بنر غیر فعال">{{ props.rowData.inactive_banners_count }}</span>
            </template>

            <template slot="start_at_fa" slot-scope="props">
                <span :title="props.rowData.start_at_fa.substr(11, 8)">
                    {{ props.rowData.start_at_fa.substr(0, 10) }}
                </span>
            </template>

            <template slot="end_at_fa" slot-scope="props">
                <span :title="props.rowData.end_at_fa.substr(11, 8)">
                    {{ props.rowData.end_at_fa.substr(0, 10) }}
                </span>
            </template>

            <template slot="active" slot-scope="props">
                    <span :class="actives[props.rowData.active]['color']"
                          :title="actives[props.rowData.active]['title']">
                            <i :class="['fa', actives[props.rowData.active]['icon']]"></i>
                        <template v-if="props.rowData.remain === false">
                            شروع نشده
                        </template>
                        <template v-else-if="props.rowData.remain >= 0">
                            {{ props.rowData.remain }} روز مانده
                        </template>
                        <template v-else>
                            {{ Math.abs(props.rowData.remain) }} روز گذشته
                        </template>
                    </span>
            </template>

            <template slot="custom-actions" slot-scope="props">
                <a v-if="$root.can('update', model, user)" class="btn btn-sm btn-dark" title="ویرایش قرارداد"
                   :href="$root.siteUrl + 'admin/it-takhfif-services/' + props.rowData.id + '/edit'">
                    <i class="fa fa-pencil text-success"></i>
                </a>
                <button v-if="$root.can('delete', model, user)" class="btn btn-sm btn-dark" title="حذف قرارداد"
                        @click.prevent="destroy(props.rowData, props.rowIndex)">
                    <i class="fa fa-trash text-danger"></i>
                </button>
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
            </template>
        </my-list>
    </div>
</template>

<script>
import Vue from 'vue';

import ItTakhfifServiceDetailRow from './DetailRow';
import ModalSelectSeller from "../sellers/ModalSelectSeller";

Vue.component('it-takhfif-service-detail-row', ItTakhfifServiceDetailRow);

export default {
    components: {ModalSelectSeller},
    name: 'admin-it-takhfif-services-index',
    data: function () {
        let self = this;

        return {
            show: false,
            model: 'ItTakhfifService',
            actives: {
                '1': {color: 'text-success', title: 'فعال', icon: 'fa-check-circle'},
                '0': {color: 'text-danger', title: 'غیر فعال', icon: 'fa-times-circle'},
            },
            service_types: {
                'new': {title: 'جدید'},
                'renew': {title: 'تمدیدی'},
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
                    name: '__slot:store',
                    title: 'فروشگاه',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-left nowrap',
                },
                {
                  name: '__slot:sales_expert',
                  title: 'کارشناس فروش',
                  titleClass: 'text-left nowrap',
                  dataClass: 'text-left nowrap',
                },
                {
                    name: '__slot:banners_count',
                    title: 'تعداد بنرها',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: 'type',
                    sortField: 'type',
                    title: 'نوع قرارداد',
                    titleClass: 'text-center',
                    dataClass: 'text-center nowrap en',
                    callback(val) {
                        return val ? self.service_types[val]['title'] : '';
                    }
                },
                {
                    name: '__slot:start_at_fa',
                    sortField: 'start_at',
                    title: 'تاریخ شروع',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap en',
                },
                {
                    name: '__slot:end_at_fa',
                    sortField: 'end_at',
                    title: 'تاریخ پایان',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap en',
                },
                {
                    name: 'duration',
                    title: 'مدت (روز)',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap en',
                    callback(val) {
                        return val.toLocaleString();
                    }
                },
                {
                    name: '__slot:active',
                    sortField: 'active',
                    title: 'وضعیت',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: 'amount',
                    sortField: 'amount',
                    title: 'مبلغ (تومان)',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap en',
                    callback(val) {
                        return val.toLocaleString();
                    }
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
            appendParams: {user_id: '', type: '', active: ''},
            filters: [
                {
                    name: 'type',
                    label: 'نوع قرارداد',
                    options() {
                        return [
                            {text: 'جدید', value: 'new'},
                            {text: 'تمدیدی', value: 'renew'},
                        ];
                    }
                },
                {
                    name: 'active',
                    label: 'وضعیت',
                    options() {
                        return [
                            {text: 'فعال', value: '1'},
                            {text: 'غیر فعال', value: '0'},
                        ];
                    }
                },
            ],
        };
    },
    props: {
        user: {
            type: Object,
            required: true
        },
    },
    computed: {
        apiUrl() {
            return this.$root.siteUrl + 'api/admin/it-takhfif-services';
        },
        apiToken() {
            let apiToken = document.head.querySelector('meta[name="api-token"]');
            if (apiToken) {
                return apiToken.content;
            }

            return '';
        },
        vuetable() {
            return this.$children[0] && this.$children[0].$refs ? this.$children[0].$refs.vuetable : null;
        },
        mylist() {
            return this.$children[0];
        },
    },
    methods: {
        doFilterUser: function (val) {
            this.appendParams.user_id = val;
            //this.$children[0].onFilter();
            this.vuetable.refresh();
        },
        destroy(data, index) {
            let self = this;

            self.$swal({
                title: 'حذف شود؟ آیا مطمئن هستید؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف کن!',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.value) {
                    self.$root.loading = true;
                    axios.delete(self.apiUrl + '/' + data.id)
                        .then((response) => {
                            self.$root.loading = false;

                            self.vuetable.reload();

                            self.$root.toastr.success(response.data.message);
                        })
                        .catch((error) => {
                            self.$root.fireError(error);
                        });
                }
            });
        }
    },
    mounted() {
        //window.IT = this;
    }
}
</script>
