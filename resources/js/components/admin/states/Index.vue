<template>
    <my-list
            :init-data="initData"
            model="State"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="state-detail-row">

        <template slot="name" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.name }}
            </a>
            <template v-else>{{ props.rowData.name }}</template>
        </template>

        <template slot="cities_count" slot-scope="props">
            <a v-if="can('_list', 'City')" href="#" class="custom-actions btn btn-sm btn-secondary"
               @click.prevent="viewCities(props.rowData, props.rowIndex)">
                {{ props.rowData.cities_count }}
            </a>
            <template v-else>
                {{ props.rowData.cities_count }}
            </template>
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
    import Vue from "vue";
    import StateDetailRow from './DetailRow';
    Vue.component('state-detail-row', StateDetailRow);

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
                        title: 'نام استان',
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
                        name: '__slot:cities_count',
                        title: 'تعداد شهرها',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center nowrap',
                        sortField: 'cities_count',
                        width: '105px',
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
                            return [{text: 'منتشر شده', value: 'p'}, {text: 'منتشر نشده', value: 'u'}];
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
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/states';
            },
        },
        methods: {
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
            viewCities: function (data, index) {
                this.$root.viewList('admin/cities', {state_id: data.id});
            },
        },
    }
</script>

<style scoped>

</style>
