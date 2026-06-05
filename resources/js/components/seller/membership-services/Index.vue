<template>
    <my-list
            :show-params-bar="false"
            :init-data="null"
            model="MembershipService"
            :api-url="$root.siteUrl + 'seller/membership-services'"
            :fields="fields"
            :append-params="appendParams"
            :filters="filters"
            :use-state="false"
            load-on-start
            table-class="table-responsive"
            :show-top-pagination="false"
            :sort-order="[{field: 'end_at', sortField: 'end_at', direction: 'desc'}]">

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


    </my-list>
</template>

<script>
    export default {
        name: 'seller-membership-service-list',
        components: { },
        data() {
            let self = this;

            return {
                actives: {
                    '1': {color: 'text-success', title: 'فعال', icon: 'fa-check-circle'},
                    '0': {color: 'text-danger', title: 'غیر فعال', icon: 'fa-times-circle'},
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
                        name: 'prices_count',
                        title: 'تعداد کالا',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap en',
                        callback(val) {
                            return val.toLocaleString();
                        }
                    },
                    {
                        name: '__slot:start_at',
                        title: 'تاریخ شروع',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap en',
                        width: '1%',
                    },
                    {
                        name: '__slot:end_at',
                        title: 'تاریخ انقضا',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap en',
                        width: '1%',
                    },
                    {
                        name: '__slot:active',
                        title: 'وضعیت',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '70px',
                    },
                ],
                appendParams: {},
                filters: [],
            };
        },
        props: {

        },
        methods: {

        },
    }
</script>
