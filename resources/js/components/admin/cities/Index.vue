<template>
    <my-list
            :init-data="initData"
            model="City"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="city-detail-row">

        <template slot="name" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.name }}
            </a>
            <template v-else>{{ props.rowData.name }}</template>
        </template>

        <template slot="publish" slot-scope="props">
            <a v-if="can('status')" href="#"
               :class="'custom-actions btn btn-sm ' + statuses[props.rowData.status]['color']"
               @click.prevent="publishItem(props.rowData, props.rowIndex)">
                <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
            </a>
            <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
                    <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
                </span>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';
    import CityDetailRow from './DetailRow';
    Vue.component('city-detail-row', CityDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                statuses: {
                    'p': {color: 'btn-success', icon: 'fa-check-circle'},
                    'u': {color: 'btn-danger', icon: 'fa-times-circle'},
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
                        title: 'نام شهر',
                        sortField: 'name',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'ordering',
                        title: 'ترتیب نمایش',
                        sortField: 'ordering',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '120px',
                    },
                    {
                        name: 'state.name',
                        title: 'استان',
                        dataClass: 'text-center nowrap',
                        width: '1%',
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
                appendParams: {status: '', state_id: ''},
                filters: [
                    {
                        name: 'status',
                        label: 'وضعیت انتشار',
                        options: function () {
                            return [{text: 'منتشر شده', value: 'p'}, {text: 'منتشر نشده', value: 'u'}];
                        }
                    },
                    {
                        name: 'state_id',
                        label: 'همه استان ها',
                        options: function () {
                            return self.allstates;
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
            'allstates': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/cities';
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
    }
</script>

<style scoped>

</style>
