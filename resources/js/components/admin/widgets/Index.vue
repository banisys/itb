<template>
    <my-list
            :init-data="initData"
            model="Widget"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="widget-detail-row">

        <template slot="title" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.title }}
            </a>
            <template v-else>{{ props.rowData.title }}</template>
        </template>

        <template slot="note" slot-scope="props">
            {{ props.rowData.module.note }}
        </template>

        <template slot="position" slot-scope="props">
            {{ props.rowData.module.moduleposition.name + ' (' + props.rowData.module.moduleposition.label + ')' }}
        </template>

        <template slot="type" slot-scope="props">
            {{ props.rowData.widgettype.label }}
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

    import WidgetDetailRow from './DetailRow';

    Vue.component('widget-detail-row', WidgetDetailRow);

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
                        name: '__slot:title',
                        title: 'عنوان ویجت',
                        sortField: 'title',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:note',
                        title: 'توضیحات ادمین',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:position',
                        title: 'موقعیت',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:type',
                        title: 'نوع',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'module.ordering',
                        title: 'ترتیب',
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
                appendParams: {status: '', moduleposition_id: '', widgettype_id: '', role_id: ''},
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
                        name: 'widgettype_id',
                        label: 'همه انواع ویجت',
                        options: function () {
                            return self.allwidgettypes;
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
            'allmodulepositions': {
                type: Array,
                default() {
                    return [];
                }
            },
            'allwidgettypes': {
                type: Array,
                default() {
                    return [];
                }
            },
            'allroles': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/widgets';
            }
        },
        methods: {
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
        },
        created: function () {
            //window.T = this;
        }
    }
</script>

<style scoped>

</style>
