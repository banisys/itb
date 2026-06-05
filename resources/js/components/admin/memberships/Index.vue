<template>
    <my-list
            :init-data="initData"
            model="Membership"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="membership-detail-row">

        <template slot="title" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.title }}
            </a>
            <slot v-else>{{ props.rowData.title }}</slot>
        </template>

        <div slot="publish" slot-scope="props" :title="statuses[props.rowData.status]['title']">
            <a v-if="can('status')" href="#"
               :class="'custom-actions btn btn-sm ' + statuses[props.rowData.status]['color']"
               @click.prevent="publishItem(props.rowData, props.rowIndex)">
                <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
            </a>
            <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
                    <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
                </span>
        </div>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import MembershipDetailRow from './DetailRow';
    Vue.component('membership-detail-row', MembershipDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                statuses: {
                    'p': {color: 'btn-success', icon: 'fa-check-circle', title: 'منتشر شده'},
                    'u': {color: 'btn-danger', icon: 'fa-times-circle', title: 'عدم انتشار'},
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
                        name: '__slot:title',
                        title: 'عنوان',
                        sortField: 'title',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'days_count',
                        title: 'مدت (روز)',
                        sortField: 'days_count',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'prices_count',
                        title: 'تعداد کالا',
                        sortField: 'prices_count',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'price',
                        title: 'قیمت (تومان)',
                        sortField: 'price',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        callback: function (val) {
                            return val.toLocaleString();
                        }
                    },
                    {
                        name: '__slot:publish',
                        title: 'انتشار',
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
                appendParams: {status: ''},
                filters: [
                    {
                        name: 'status',
                        label: 'وضعیت انتشار',
                        options: function () {
                            return [
                                {text: 'منتشر شده', value: 'p'},
                                {text: 'عدم انتشار', value: 'u'}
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
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/memberships';
            },
        },
    }
</script>
