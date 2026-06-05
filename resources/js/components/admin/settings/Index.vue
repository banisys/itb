<template>
    <my-list
            :init-data="initData"
            model="Setting"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update']"
            table-class="table-responsive table-sm"
            search
            :filters="filters"
            detail-row-component="setting-detail-row">

        <template slot="label" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.label }}
            </a>
            <template v-else>{{ props.rowData.label }}</template>
        </template>

        <template slot="value" slot-scope="props">
            {{ props.rowData.value }}
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import SettingDetailRow from './DetailRow';
    Vue.component('setting-detail-row', SettingDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:label',
                        title: 'عنوان',
                        sortField: 'label',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                        width: '200px',
                    },
                    {
                        name: '__slot:value',
                        title: 'مقدار',
                        sortField: 'value',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center en',
                    },
                    {
                        name: 'description',
                        title: 'توضیحات',
                        sortField: 'description',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                ],
                appendParams: {status: '', parent_category_id: '', category_id: '', brand_id: ''},
                filters: [],
            };
        },
        props: {
            initData: {
                type: Object,
            },
            user: {
                type: Object,
                required: true
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/settings';
            }
        },
        methods: {
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
        },
    }
</script>
