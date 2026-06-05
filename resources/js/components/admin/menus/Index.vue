<template>
    <my-list v-if="user"
            :init-data="initData"
            :model="model"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :filters="filters"
            detail-row-component="menu-detail-row">

        <template slot="top">
            <a v-if="can('create')" class="btn btn-primary" :href="apiUrl + '/' + appendParams.parent_id + '/create'">ایجاد منوی جدید</a>
            <hr />
            <template v-for="(item, index) in breadCrumbs()">
                <button class="btn btn-link" @click.prevent="showChildren(item)">
                    {{ item.name }}
                </button>
                <i v-if="index < breadCrumbs().length - 1" class="fa fa-chevron-left text-secondary fa-sm"></i>
            </template>

            <hr />
        </template>

        <template slot="children" slot-scope="props">
            <button v-if="props.rowData.children_count" class="btn btn-link btn-primary btn-sm" @click.prevent="showChildren(props.rowData, props.rowIndex)">
                <i class="fa fa-bars text-white"></i>
            </button>
        </template>

        <template slot="name" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.name }}
            </a>
            <template v-else>{{ props.rowData.name }}</template>
        </template>

        <template slot="publish" slot-scope="props">
            <a v-if="can('status')" href="#"
               :class="['custom-actions', 'btn', 'btn-sm', statuses[props.rowData.status]['color']]"
               @click.prevent="publishItem(props.rowData, props.rowIndex)">
                <i :class="['fa', statuses[props.rowData.status]['icon']]"></i>
            </a>
            <span v-else :class="['custom-actions', 'btn', 'btn-sm', 'disabled', statuses[props.rowData.status]['color']]">
                <i :class="['fa', statuses[props.rowData.status]['icon']]"></i>
            </span>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';
    import MenuDetailRow from './DetailRow';
    Vue.component('menu-detail-row', MenuDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                model: 'Menu',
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
                        name: '__slot:children',
                        title: 'آیتم ها',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:name',
                        title: 'نام',
                        sortField: 'name',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'link',
                        title: 'لینک',
                        sortField: 'link',
                        titleClass: 'text-left',
                        dataClass: 'text-right en',
                    },
                    {
                        name: 'comment',
                        title: 'توضیحات',
                        sortField: 'comment',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'ordering',
                        title: 'ترتیب',
                        sortField: 'ordering',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:publish',
                        title: 'انتشار',
                        sortField: 'ordering',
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
                appendParams: {status: '', parent_id: ''},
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
            'all-parents': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/menus';
            },
        },
        methods: {
            refresh () {
                this.$children[0].$refs.vuetable.refresh();
            },
            can(action, model) {
                model = model || this.model;
                return this.$root.can(action, model, this.user);
            },
            publishItem(data, index) {
                return this.$children[0].publishItem(data, index);
            },
            showChildren(data, index) {
                this.appendParams.parent_id = data.id;
                this.refresh();
            },
            breadCrumbs() {
                let found;
                let result = [];
                let arr = this.allParents;
                let id = this.appendParams.parent_id;

                found = arr.find(function(el) {
                    if (el.id === id) return el;
                });

                if (found) {
                    result.push(found);

                    if (found.parent_id) {
                        id = found.parent_id;

                        found = arr.find(function(el) {
                            if (el.id === id) return el;
                        });

                        if (found) {
                            result.push(found);
                        }
                    }
                }

                result.push({id: '', name: 'منوها'});

                return result.reverse();
            }
        },
        mounted () {
            //window.M = this;
        }
    }
</script>

<style scoped>

</style>
