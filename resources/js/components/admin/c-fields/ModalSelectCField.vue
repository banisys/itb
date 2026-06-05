<template>
    <div :class="layout === 'custom' ? '' : 'input-group'">

        <template v-if="layout === 'custom'">
            <slot></slot>
        </template>
        <template v-else>
            <div class="input-group-prepend">
                <button class="btn btn-primary" type="button"
                        data-toggle="modal" :data-target="'#box-' + tag">انتخاب
                </button>
            </div>
            <input :value="itemSelected ? itemSelected.fname + ' ' + itemSelected.lname : ''"
                   :title="itemSelected ? itemSelected.fname + ' ' + itemSelected.lname : ''"
                   type="text" disabled="disabled" class="form-control"
                   :placeholder="placeholder"/>
            <input type="hidden" :name="id" :value="itemSelected ? itemSelected[id] : ''"/>
        </template>

        <!-- Modal -->
        <div class="modal fade" :id="'box-' + tag" tabindex="-1" role="dialog"
             :aria-labelledby="'label-' + tag"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" :id="'label-' + tag">جستجو و انتخاب فیلد سفارشی</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- list-view -->
                        <my-list
                                :user="user"
                                :init-data="initData"
                                model="CField"
                                :api-url="apiUrl"
                                :fields="fields"
                                :append-params="appendParams"
                                :default-custom-actions="['view']"
                                search
                                :filters="filters"
                                :detail-row-component="tag + '-detail-row'">

                            <template slot="status" slot-scope="props">
                                <span :title="statuses[props.rowData.status]['title']"
                                      :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
                                    <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
                                </span>
                            </template>

                            <template slot="custom-actions" class="custom-actions" slot-scope="props">
                                <button class="btn btn-sm btn-primary" data-dismiss="modal"
                                        :disabled="props.rowData.disabled === 1"
                                        @click.prevent="selectItem(props.rowData, props.rowIndex)">
                                    <i class="fa fa-plus"></i> انتخاب
                                </button>
                            </template>

                        </my-list>
                        <!-- list-view -->
                    </div>
                </div>
            </div>
        </div>
        <!-- modal -->

    </div>
</template>

<script>
    import Vue from 'vue';
    import ModalSelectCFieldDetailRow from './ModalSelectCFieldDetailRow';

    Vue.component('modal-select-c-field-detail-row', ModalSelectCFieldDetailRow);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                itemSelected: null,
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
                        name: 'label',
                        title: 'نام فیلد',
                        sortField: 'label',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'unit',
                        title: 'واحد',
                        sortField: 'unit',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:status',
                        title: 'وضعیت',
                        sortField: 'status',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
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
                appendParams: {status: '', unit: '', parent_category_id: '', category_id: '',
                    depend_category_id: ''},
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
                        name: 'unit',
                        label: 'واحد',
                        options: function () {
                            return self.allUnits;
                        }
                    },
                    {
                        name: 'parent_category_id',
                        label: 'همه دسته ها',
                        options: function () {
                            return self.allCategories;
                        },
                        relations: [
                            {
                                name: 'category_id',
                                label: 'همه زیردسته ها',
                                options: function () {
                                    return self.allSubcategories.filter(function (el) {
                                        if (el.parent_id === self.appendParams['parent_category_id']) return el;
                                    });
                                }
                            },
                        ],
                    },
                ],
            };
        },
        props: {
            'layout': {
                type: String,
                default() {
                    return ''; // could be "custom"
                }
            },
            'id': {
                type: String,
                default() {
                    return '';
                }
            },
            'init-data': {
                type: Object,
            },
            'user': {
                type: Object,
                required: true,
            },
            'placeholder': {
                type: String,
                default() {
                    return '';
                }
            },
            'all-units': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-categories': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-subcategories': {
                type: Array,
                default() {
                    return [];
                }
            },
            'depend-category-id': {
                type: String,
                default() {
                    return '';
                }
            }
        },
        watch: {
            itemSelected: function () {
                let self = this;

                this.$emit('change', this.itemSelected.id);
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/c-fields';
            },
            tag() {
                return this.$vnode.componentOptions.tag;
            }
        },
        methods: {
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
            selectItem: function (data, index) {
                this.itemSelected = data;
            },
        },
        mounted() {
            let self = this;

            self.appendParams.depend_category_id = self.dependCategoryId;

            $('#box-modal-select-c-field').on('show.bs.modal', function (e) {
                self.$children[0].refresh();
            });
        }
    }
</script>
