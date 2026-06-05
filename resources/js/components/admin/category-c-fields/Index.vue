<template>
    <div>
        <modal-select-c-field
                layout="custom"
                id="id"
                :depend-category-id="categoryId"
                :all-units="allUnits"
                :all-categories="allCategories"
                :all-subcategories="allSubcategories"
                @change="insertItem"
                :user="user">
            <button class="btn btn-primary" type="button"
                    data-toggle="modal" data-target="#box-modal-select-c-field">افزودن
            </button>
        </modal-select-c-field>

        <my-list
                :use-state="false"
                :init-data="initData"
                model="CategoryCField"
                :api-url="apiUrl"
                :fields="fields"
                :user="user"
                :append-params="appendParams"
                :default-custom-actions="[]"
                :sort-order="[{field: 'ordering', sortField: 'ordering', direction: 'asc'}]"
                :filters="filters"
                detail-row-component="category-c-field-detail-row">

            <template slot="ordering" slot-scope="props">
                <input type="number" min="0" class="form-control" :value="props.rowData.ordering"
                       @change="updateItem(props.rowData, props.rowIndex, $event)"/>
            </template>

            <template slot="status" slot-scope="props">
                <span :title="statuses[props.rowData.c_field.status]['title']"
                      :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.c_field.status]['color']">
                    <i :class="'fa ' + statuses[props.rowData.c_field.status]['icon']"></i>
                </span>
            </template>

            <template slot="custom-actions" slot-scope="props">
                <button v-if="can('delete')"
                        title="حذف"
                        class="btn btn-sm btn-danger"
                        @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-trash"></i></button>
            </template>

        </my-list>

        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
    </div>
</template>

<script>
    import Vue from 'vue'
    import CategoryCFieldDetailRow from './DetailRow';
    Vue.component('category-c-field-detail-row', CategoryCFieldDetailRow);

    import ModalSelectCField from "./../c-fields/ModalSelectCField";

    export default {
        components: { ModalSelectCField },
        data: function () {
            let self = this;

            return {
                loadingAjax: false,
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
                        name: 'c_field.label',
                        title: 'نام فیلد',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'c_field.unit',
                        title: 'واحد',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:ordering',
                        title: 'ترتیب',
                        sortField: 'ordering',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                        width: '150px',
                    },
                    {
                        name: '__slot:status',
                        title: 'وضعیت',
                        titleClass: 'text-left',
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
                        name: 'cfield_id',
                        title: 'شناسه',
                        sortField: 'cfield_id',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
                appendParams: {status: '', 'category_id': self.categoryId},
                filters: [],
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
            'category-id': {
                type: String,
                required: true,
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
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/category-c-fields';
            },
        },
        methods: {
            can: function (action, model) {
                return this.$children[1].can(action, model);
            },
            publishItem: function (data, index) {
                return this.$children[1].publishItem(data, index);
            },
            insertItem(val) {
                let self = this;

                axios['post'](self.apiUrl,
                    {
                        cfield_id: val,
                        ordering: 0,
                        category_id: self.categoryId,
                    })
                    .then(function (response) {
                        self.$children[1].refresh();
                    })
                    .catch(function (error) {
                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
            updateItem: function (data, index, e) {
                let self = this;

                data.ordering = e.target.value;

                axios['put'](self.apiUrl + '/' + data.cfield_id,
                    {
                        ordering: data.ordering,
                        category_id: self.categoryId,
                    })
                    .then(function (response) {
                        //
                    })
                    .catch(function (error) {
                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
            deleteItem: function (data, index) {
                let self = this;

                self.$swal({
                    title: 'حذف شود؟ آیا مطمئن هستید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، حذف کن!',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {

                    if (result.value) {
                        self.loadingAjax = true;

                        axios['delete'](self.apiUrl + '/' + data.cfield_id, {
                            data:
                                {
                                    category_id: data.category_id
                                }
                        })
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.$children[1].refresh();
                                self.$root.toastr.success('با موفقیت حذف شد.');
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            });
                    }
                });
            },
        },
        created() {
            //window.TP = this;
        }
    }
</script>

<style scoped>

</style>
