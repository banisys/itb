<template>
    <my-list
            :init-data="initData"
            model="Role"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :default-custom-actions="['view']"
            search
            detail-row-component="role-detail-row">

        <template slot="name" slot-scope="props">
            <a v-if="can('update') && [1, 2, 3, 4].indexOf(props.rowData.id) === -1"
               :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.name }}
            </a>
            <slot v-else>{{ props.rowData.name }}</slot>
        </template>

        <template slot="active-users" slot-scope="props" v-if="props.rowData.id !== 4">
            <a href="#" class="btn btn-sm btn-success rounded-circle"
               @click.prevent="showActiveUsers(props.rowData, props.rowIndex)">
                {{ props.rowData.active_users_count }}
            </a>

        </template>

        <template slot="block-users" slot-scope="props" v-if="props.rowData.id !== 4">
            <a href="#" class="btn btn-sm btn-danger rounded-circle" @click.prevent="showBlockUsers(props.rowData, props.rowIndex)">
                {{ props.rowData.block_users_count }}
            </a>
        </template>

        <template slot="is_operator" slot-scope="props">
            <span :title="is_operators[props.rowData.is_operator]['title']"
                  :class="[is_operators[props.rowData.is_operator]['color']]">
                <i :class="['fa', 'fa-lg', is_operators[props.rowData.is_operator]['icon']]"></i>
            </span>
        </template>

        <template slot="is_sales_expert" slot-scope="props">
            <span :title="is_sales_experts[props.rowData.is_sales_expert]['title']"
                  :class="[is_sales_experts[props.rowData.is_sales_expert]['color']]">
                <i :class="['fa', 'fa-lg', is_sales_experts[props.rowData.is_sales_expert]['icon']]"></i>
            </span>
        </template>

        <template slot="custom-actions" class="custom-actions" slot-scope="props">
            <button v-if="can('update') && [1, 2, 3, 4].indexOf(props.rowData.id) === -1"
                    class="btn btn-sm btn-primary" title="ویرایش"
                    @click.prevent="editItem(props.rowData, props.rowIndex)">
                <i class="fa fa-pencil"></i></button>
            <button v-if="can('delete') && [1, 2, 3, 4].indexOf(props.rowData.id) === -1" class="btn btn-sm btn-danger" title="حذف"
                    @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                <i class="fa fa-trash"></i></button>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import RoleDetailRow from './DetailRow';

    Vue.component('role-detail-row', RoleDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                is_operators: {
                    '1': {color: 'text-success', icon: 'fa-check-circle', title: 'اپراتور است'},
                    '0': {color: 'text-danger', icon: 'fa-times-circle', title: 'اپراتور نیست'},
                },
                is_sales_experts: {
                    '1': {color: 'text-success', icon: 'fa-check-circle', title: 'کارشناس فروش است'},
                    '0': {color: 'text-danger', icon: 'fa-times-circle', title: 'کارشناس فروش نیست'},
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
                        title: 'عنوان',
                        sortField: 'name',
                        titleClass: 'text-left',
                        dataClass: 'text-left nowrap',
                    },
                    {
                        name: '__slot:active-users',
                        title: 'تعداد کاربران فعال',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:block-users',
                        title: 'تعداد کاربران محدود شده',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: 'description',
                        title: 'توضیحات',
                        sortField: 'description',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:is_operator',
                        title: 'اپراتور؟',
                        sortField: 'is_operator',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '70px',
                    },
                    {
                        name: '__slot:is_sales_expert',
                        title: 'کارشناس فروش؟',
                        sortField: 'is_sales_expert',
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
                if (this.$children[0]) {
                    return this.$children[0].can(action, model);
                }

                return false;
            },
            editItem: function (data, index) {
                return this.$children[0].editItem(data, index);
            },
            deleteItem: function (data, index) {
                return this.$children[0].deleteItem(data, index);
            },
            showActiveUsers: function (data, index) {
                //localStorage.setItem('/admin/users', JSON.stringify({role_id: data.id, active: 1}));
                //window.location = '/admin/users';
            },
            showBlockUsers: function (data, index) {
                //localStorage.setItem('/admin/users', JSON.stringify({role_id: data.id, active: 0}));
                //window.location = '/admin/users';
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/roles';
            },
        },
        mounted () {
            //window.TEST = this;
        }
    }
</script>
