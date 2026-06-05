<template>
    <my-list
            :init-data="null"
            model="Seller"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="[]"
            table-class="table-responsive table-sm table-sales-experts table-hover"
            :load-on-start="false"
            :use-state="false"
            :filters="filters"
            :row-class="rowClass"
            :show-top-pagination="false"
            :show-bottom-pagination="false"
            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

            <template slot="active" slot-scope="props">
                <span v-if="props.rowData.active" class="text-success">
                    <i class="fa fa-check-circle fa-lg"></i>
                </span>
            </template>

            <template slot="sales_expert" slot-scope="props">
                <template v-if="props.rowData.sales_expert">
                    {{ props.rowData.sales_expert.name }}
                </template>
                <template v-else>
                    بدون کارشناس
                </template>
            </template>

            <template slot="from_date" slot-scope="props">
                <span class="en" dir="ltr" >
                    {{ props.rowData.created_at }}
                </span>
            </template>

            <template slot="until_date" slot-scope="props">
                <span class="en" dir="ltr">
                    <template v-if="props.rowData.active">
                        اکنون
                    </template>
                    <template v-else>
                        {{ props.rowData.updated_at }}
                    </template>
                </span>
            </template>


        <div slot="top" v-if="loadingAjax" class="loading-ajax">در حال دریافت اطلاعات...</div>
    </my-list>
</template>

<script>
    export default {
        name: 'admin-sellers-sales-experts-list',
        components: {},
        data: function () {
            let self = this;

            return {
                loaded: false,
                loadingAjax: false,
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:active',
                        width: '1%',
                    },
                    {
                        name: '__slot:sales_expert',
                        title: 'کارشناس فروش',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left nowrap',
                    },
                    {
                        name: '__slot:from_date',
                        title: 'از تاریخ',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:until_date',
                        title: 'تا تاریخ',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                ],
                appendParams: {},
                filters: [],
            };
        },
        props: {
            'user': {
                type: Object,
                required: true
            },
            'seller-id': {
                type: Number,
                required: true
            },
        },
        methods: {
            rowClass (data) {
                return data.active ? 'active' : '';
            },
            refresh() {
                this.$children[0].$refs.vuetable.refresh();
            },
        },
        computed: {
            apiUrl () {
                if (this.$children[0]) {
                    this.$children[0].$refs.vuetable.setData([]);
                }
                //window.OOO1 = this;

                return this.$root.siteUrl + 'admin/sellers/' + this.sellerId + '/sales-experts';
            },
        },
        mounted() {
            //
            window.sellerSalesExpertsList = this;
        }
    }
</script>

<style scoped>

</style>
