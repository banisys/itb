<template>
    <my-list
            :init-data="initData"
            model="Guaranty"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="guaranty-detail-row">

        <template slot="image" slot-scope="props">
            <img v-if="props.rowData.image" :src="props.rowData.image.url['icon']" class="icon-image"/>
        </template>

        <template slot="name" slot-scope="props">
            <a :href="props.rowData.link" target="_blank"><i class="fa fa-external-link"></i></a>
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.name }}
            </a>
            <template v-else>{{ props.rowData.name }}</template>
        </template>

        <template slot="website" slot-scope="props">

            <div style="max-width:150px;" class="text-truncate" :title="props.rowData.website">
                <a v-if="props.rowData.website" :href="props.rowData.website" target="_blank" rel="nofollow noopener noreferrer"><i class="fa fa-external-link"></i></a>
                {{ props.rowData.website }}
            </div>
        </template>

        <template slot="email" slot-scope="props">
            <div style="max-width:100px;" class="text-truncate" :title="props.rowData.email">
                {{ props.rowData.email }}
            </div>
        </template>

        <template slot="publish" slot-scope="props">
            <!--<a v-if="can('status')" href="#"
               :class="'custom-actions btn btn-sm ' + statuses[props.rowData.status]['color']"
               @click.prevent="publishItem(props.rowData, props.rowIndex)">
                <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
            </a>-->
            <span :class="'btn btn-sm ' + statuses[props.rowData.status]['color']"
                  :title="statuses[props.rowData.status]['title']">
                    <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
            </span>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import GuarantyDetailRow from './DetailRow';

    Vue.component('guaranty-detail-row', GuarantyDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                statuses: {
                    'p': {color: 'btn-success', icon: 'fa-check-circle', title: 'منتشر شده'},
                    'u': {color: 'btn-danger', icon: 'fa-times-circle', title: 'عدم انتشار'},
                    'a': {color: 'btn-secondary', icon: 'fa-archive', title: 'آرشیو'},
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
                        name: '__slot:image',
                        title: '',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:name',
                        title: 'نام گارانتی',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'company_name',
                        title: 'نام شرکت',
                        sortField: 'company_name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:website',
                        title: 'وب سایت',
                        sortField: 'website',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center en',
                    },
                    {
                        name: '__slot:email',
                        title: 'ایمیل',
                        sortField: 'email',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center en',
                    },
                    {
                        name: 'score',
                        title: 'امتیاز',
                        sortField: 'score',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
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
                                {text: 'منتشر نشده', value: 'u'},
                                {text: 'آرشیو', value: 'a'}
                            ];
                        }
                    },
                ],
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
                return this.$root.siteUrl + 'admin/guaranties';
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
