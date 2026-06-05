<template>
    <my-vuetable
            :api-url="apiUrl"
            :fields="fields"
            :sort-order="sortOrder"
            :append-params="moreParams"
            :default-custom-actions="['view', 'update', 'delete']"
            detail-row-component="product-detail-row"
    >
        <template slot="image" slot-scope="props">
            <img v-if="props.rowData.image" :src="props.rowData.image.url['icon']" class="icon-image" />
        </template>


        <!--<template slot="custom-actions" slot-scope="props">
            <div class="custom-actions">
                <button class="btn btn-sm btn-primary"
                        @click="onAction('view-item', props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i>
                </button>
                <button class="btn btn-sm btn-primary"
                        @click="onAction('edit-item', props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i>
                </button>
                <button class="btn btn-sm btn-danger"
                        @click="onAction('delete-item', props.rowData, props.rowIndex)">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </template>-->

    </my-vuetable>
</template>
<script>
    import Vue from 'vue'
    //import FieldDefs from './components/FieldDefs.js'
    import MyVuetable from './../../../components/test/MyVuetable';
    //import DetailRow from './components/DetailRow'
    //Vue.component('my-detail-row', DetailRow)

    import ProductDetailRow from './DetailRow';
    Vue.component('product-detail-row', ProductDetailRow);

    export default {
        name: 'app',
        components: {
            MyVuetable
        },
        data () {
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
                        title: 'نام محصول',
                        sortField: 'name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'created_at_fa',
                        title: 'تاریخ ایجاد',
                        sortField: 'created_at',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center en',
                    },
                    {
                        name: 'clicks',
                        title: 'تعداد بازدید',
                        sortField: 'clicks',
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
                        name: '__component:custom-actions',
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
                sortOrder: [
                    {
                        field: 'id',
                        sortField: 'id',
                        direction: 'asc'
                    }
                ],
                moreParams: {}
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/products';
            },
        },
        methods: {
            onAction (action, data, index) {
                //console.log(this.$refs.vuetable.toggleDetailRow(data.id));
            },
        },
        created: function () {
            window.OK = this;
        }
    }
</script>

<style>

</style>
