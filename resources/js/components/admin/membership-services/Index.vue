<template>
    <my-list
            :init-data="initData"
            model="MembershipService"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="membership-service-detail-row">

        <template slot="store_name" slot-scope="props">
            <template v-if="props.rowData.user.seller">
                <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                    {{ props.rowData.user.seller.store_name }}
                </a>
                <template v-else>{{ props.rowData.user.seller.store_name }}</template>
                <a v-if="props.rowData.user.seller.link" :href="props.rowData.user.seller.link" target="_blank">
                    <i class="fa fa-external-link"></i>
                </a>
            </template>
            <template v-else>
                {{ props.rowData.user.name }}
            </template>
        </template>
        <template slot="sales_expert" slot-scope="props">
            {{ props.rowData.sales_expert ? props.rowData.sales_expert.name : '' }}
        </template>

        <template slot="active" slot-scope="props">
            <div :class="'disabled custom-actions btn btn-sm disabled ' + statuses[props.rowData.active]['color']"
                 :title="statuses[props.rowData.active]['title']"
            >
                    <i :class="'fa ' + statuses[props.rowData.active]['icon']"></i>
            </div>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import MembershipServiceDetailRow from './DetailRow';
    Vue.component('membership-service-detail-row', MembershipServiceDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                statuses: {
                    '1': {color: 'btn-success', icon: 'fa-check-circle', title: 'فعال'},
                    '0': {color: 'btn-danger', icon: 'fa-times-circle', title: 'غیر فعال'},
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
                        name: '__slot:store_name',
                        title: 'فروشگاه',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                      name: '__slot:sales_expert',
                      title: 'کارشناس فروش',
                      titleClass: 'text-left',
                      dataClass: 'text-left',
                    },
                    {
                        name: 'start_at',
                        title: 'تاریخ شروع',
                        sortField: 'start_at',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap en',
                    },
                    {
                        name: 'end_at',
                        title: 'تاریخ انقضا',
                        sortField: 'end_at',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap en',
                    },
                    {
                        name: '__slot:active',
                        title: 'وضعیت',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '70px',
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
                appendParams: {active: ''},
                filters: [
                    {
                        name: 'active',
                        label: 'سرویس',
                        options: function () {
                            return [
                                {text: 'فعال', value: 1},
                                {text: 'غیر فعال', value: 0},
                                //{text: 'بدون سرویس', value: 'na'},
                                {text: 'یک هفته مانده به انقضا', value: '1w'},
                                {text: 'دو هفته مانده به انقضا', value: '2w'},
                                {text: 'یک ماه مانده به انقضا', value: '1m'},
                                {text: 'یک هفته گذشته از انقضا', value: '-1w'},
                                {text: 'دو هفته گذشته از انقضا', value: '-2w'},
                                {text: 'یک ماه گذشته از انقضا', value: '-1m'},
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
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
            activeItem: function (data, index) {
                /*let self = this;

                self.loadingAjax = true;
                axios['post'](self.apiUrl + '/' + data.id + '/active',)
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.$children[0].getState();
                        self.$root.toastr.success('با موفقیت بروزرسانی شد.');
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.data);
                        }
                    });*/
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/membership-services';
            },
        },
    }
</script>
