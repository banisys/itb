<template>
    <my-list
            :init-data="initData"
            model="Page"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update']"
            search
            :filters="filters"
            detail-row-component="page-detail-row">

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

    import PageDetailRow from './DetailRow';

    Vue.component('page-detail-row', PageDetailRow);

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
                        title: 'نوع صفحه',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'label',
                        title: 'نام صفحه',
                        sortField: 'label',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'title',
                        title: 'عنوان صفحه',
                        sortField: 'title',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'page_title',
                        title: 'عنوان مرورگر',
                        sortField: 'page_title',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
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
                appendParams: {status: '', type: ''},
                filters: [
                    {
                        name: 'status',
                        label: 'وضعیت انتشار',
                        options: function () {
                            return [
                                {text: 'منتشر شده', value: 'p'},
                                {text: 'منتشر نشده', value: 'u'}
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
                return this.$root.siteUrl + 'admin/pages';
            }
        },
        methods: {
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
            clearCache: function (data, index) {
                let self = this;

                self.$swal({
                    title: 'کش این صفحه حدف خواهد شد. این عملیات ممکن است زمان بر باشد. آیا ادامه می دهید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، شروع کن!',
                    cancelButtonText: 'انصراف',
                }).then(function () {
                    axios['post'](self.$root.siteUrl + 'admin/cachekeys/' + data.id)
                        .then(function (response) {
                            self.$root.toastr.success(response.data.success);
                        })
                        .catch(function (error) {
                            if (error.response) {
                                self.$root.toastr.error(error.response.data);
                            }
                        });
                });
            }
        },
    }
</script>

<style scoped>

</style>
