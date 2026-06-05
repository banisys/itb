<template>
    <my-list
            model="BannerService"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            :filters="filters"
            detail-row-component="bannerservice-detail-row">

        <template slot="image" slot-scope="props">
            <img v-if="props.rowData.module && props.rowData.module.images && props.rowData.module.images[0]" :src="props.rowData.module.images[0].url['original']" class="icon-image"/>
        </template>

        <template slot="title" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.title }}
            </a>
            <template v-else>{{ props.rowData.title }}</template>
        </template>

        <template slot="note" slot-scope="props">
            {{ props.rowData.module.note }}
        </template>

        <template slot="store_name" slot-scope="props">
            {{ props.rowData.user.seller.store_name }}
            <a v-if="props.rowData.user.seller.link" :href="props.rowData.user.seller.link" target="_blank"><i class="fa fa-external-link"></i></a>
        </template>
        <template slot="sales_expert" slot-scope="props">
          {{ props.rowData.sales_expert ? props.rowData.sales_expert.name : '' }}
        </template>
        <template slot="position" slot-scope="props">
            {{ props.rowData.module.moduleposition.name + ' (' + props.rowData.module.moduleposition.label + ')' }}
        </template>

        <template slot="publish" slot-scope="props">
            <a v-if="can('status')" href="#"
               :class="'custom-actions btn btn-sm ' + statuses[props.rowData.module.status]['color']"
               @click.prevent="publishItem(props.rowData, props.rowIndex)">
                <i :class="'fa ' + statuses[props.rowData.module.status]['icon']"></i>
            </a>
            <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.module.status]['color']">
                    <i :class="'fa ' + statuses[props.rowData.module.status]['icon']"></i>
                </span>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import BannerserviceDetailRow from './DetailRow';

    Vue.component('bannerservice-detail-row', BannerserviceDetailRow);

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
                        name: '__slot:image',
                        title: '',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:title',
                        title: 'عنوان',
                        sortField: 'title',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:note',
                        title: 'توضیحات ادمین',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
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
                        name: '__slot:position',
                        title: 'موقعیت',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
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
                        name: 'module.ordering',
                        title: 'ترتیب',
                        titleClass: 'text-left',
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
                appendParams: {status: '', role_id: '', moduleposition_id: ''},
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
                    {
                        name: 'moduleposition_id',
                        label: 'همه موقعیت ها',
                        options: function () {
                            return self.allmodulepositions;
                        }
                    },
                    {
                        name: 'role_id',
                        label: 'همه گروه های کاربری',
                        options: function () {
                            return self.allroles;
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
            'allroles': {
                type: Array,
                default() {
                    return [];
                }
            },
            'allmodulepositions': {
                type: Array,
                default() {
                    return [];
                }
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
                return this.$root.siteUrl + 'admin/banner-services';
            },
        },
        created: function () {
            //window.B = this;
        }
    }
</script>
