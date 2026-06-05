<template>
    <my-list
            :show-params-bar="false"
            :init-data="null"
            model="Violation"
            :api-url="apiUrl"
            :fields="fields"
            :append-params="appendParams"
            :filters="filters"
            :use-state="false"
            load-on-start
            table-class="table-responsive table-sm"
            :show-top-pagination="false"
            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

        <template slot="top">
            <seller-prices-edit :price="selectedPrice" :id="'SellerPricesEdit' + num"></seller-prices-edit>
        </template>

        <template slot="product" slot-scope="props">
            {{ props.rowData.price.product.name }}
            <a :href="props.rowData.price.product.link" target="_blank"><i class="fa fa-external-link"></i></a>
        </template>

        <template slot="price_status" slot-scope="props">
            <span :title="priceStatuses[(props.rowData.price.status)]['title']"
                  :class="[priceStatuses[(props.rowData.price.status)]['color']]">
                <i :class="['fa', 'fa-lg', priceStatuses[(props.rowData.price.status)]['icon']]"></i>
            </span>
        </template>

        <template slot="created_at" slot-scope="props">
            <span v-if="props.rowData.created_at" class="en" dir="ltr">
                {{ props.rowData.created_at }}
            </span>
        </template>

        <template slot="suspend_end_at" slot-scope="props">
            <span v-if="props.rowData.suspend_end_at" class="en" dir="ltr">
                {{ props.rowData.suspend_end_at }}
            </span>
        </template>

        <template slot="custom-actions" class="custom-actions" slot-scope="props">
            <button v-if="props.rowData.price.status !== 's'"
                    class="btn btn-sm btn-primary" title="ویرایش قیمت"
                    @click.prevent="editPrice(props.rowData, props.rowIndex)">
                <i class="fa fa-pencil"></i></button>
        </template>
    </my-list>
</template>

<script>
    //
    import SellerPricesEdit from "../prices/Edit";
    export default {
        name: 'seller-violation-list',
        components: {SellerPricesEdit},
        data() {
            let self = this;

            return {
                selectedPrice: null,
                priceStatuses: {
                    'u': {color: 'text-danger', icon: 'fa-times-circle', title: 'عدم انتشار'},
                    'p': {color: 'text-success', icon: 'fa-check-circle', title: 'منتشر شده'},
                    's': {color: 'text-warning', icon: 'fa-minus-circle', title: 'معلق'},
                },
                causes: {
                    'fake_down': {title: 'پایین تر از قیمت قابل تحویل'},
                    'fake_up': {title: 'بالاتر از قیمت واقعی'},
                    'stoke': {title: 'کالای کارکرده'},
                    'different': {title: 'برند متفاوت'},
                    'guaranty': {title: 'عدم تطابق گارانتی'},
                    'notexists': {title: 'عدم موجودی'},
                    'notupdate': {title: 'عدم تطابق قیمت با سایت'},
                    'notsame': {title: 'عدم تحویل کالا با قیمت اعلام شده'},
                    'conflict_technical_specifications': {title: 'عدم تطابق مشخصات فنی'},
                    'wronglink': {title: 'لینک اشتباه'},
                    'fake': {title: 'قیمت غیر واقعی'},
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
                        name: '__slot:product',
                        title: 'کالا',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'amount',
                        title: 'قیمت ثبت شده توسط شما',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        callback(val) {
                            return val.toLocaleString();
                        },
                        width: '1%',
                    },
                    {
                        name: '__slot:price_status',
                        title: 'وضعیت',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:created_at',
                        title: 'شروع تعلیق',
                        sortField: 'created_at',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:suspend_end_at',
                        title: 'پایان تعلیق',
                        sortField: 'suspend_end_at',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: 'cause',
                        title: 'علت',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        sortField: 'cause',
                        callback(val) {
                            return self.causes[val] ? self.causes[val]['title'] : '';
                        },
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                ],
                appendParams: {num: ''},
                filters: [],
            };
        },
        props: {
            'num': {
                type: Number,
                required: true,
            }
        },
        methods: {
            editPrice (data, index) {
                this.selectedPrice = data.price;
                $('#SellerPricesEdit' + this.num).modal();
            }
        },
        computed: {
            apiUrl () {
                return this.$root.siteUrl + 'seller/violations';
            },
        },
        created () {
            //window.TE = this;
            this.appendParams.num = this.num;
        }
    }
</script>
