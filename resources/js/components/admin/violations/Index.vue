<template>
    <my-list
            :init-data="initData"
            model="Violation"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['delete']"
            table-class="table-responsive table-sm table-hover"
            search
            search-label="توضیحات"
            :filters="filters"
            detail-row-component="violation-detail-row"
            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">


        <template slot="suspender" slot-scope="props">
            <template v-if="props.rowData.price && props.rowData.price.user_actions.length">
                {{ props.rowData.price.user_actions[0].user.name }}
            </template>
        </template>

        <template v-if="props.rowData.price" slot="store_name" slot-scope="props">
            {{ props.rowData.price.user.seller.store_name }}
            <a v-if="props.rowData.price.user.seller.link" :href="props.rowData.price.user.seller.link" target="_blank"><i
                    class="fa fa-external-link"></i></a>
        </template>

        <template v-if="props.rowData.price"  slot="product" slot-scope="props">
            {{ props.rowData.price.product.name }}
            <a :href="props.rowData.price.product.link" target="_blank"><i class="fa fa-external-link"></i></a>
        </template>

        <template v-if="props.rowData.price"  slot="price_status" slot-scope="props">
            <span :title="priceStatuses[(props.rowData.price.status)]['title']"
                  :class="[priceStatuses[(props.rowData.price.status)]['color']]">
                <i :class="['fa', 'fa-lg', priceStatuses[(props.rowData.price.status)]['icon']]"></i>
            </span>
        </template>

        <template slot="created_at" slot-scope="props">
            <span v-if="props.rowData.created_at" class="en" dir="ltr" :title="props.rowData.created_at">
                {{ props.rowData.created_at.substr(0, 10) }}
            </span>
        </template>

        <template slot="suspend_end_at" slot-scope="props">
            <span v-if="props.rowData.suspend_end_at" class="en" dir="ltr" :title="props.rowData.suspend_end_at">
                {{ props.rowData.suspend_end_at.substr(0, 10) }}
            </span>
        </template>

        <template slot="notify" slot-scope="props">
            <span :title="notifies[(props.rowData.notify)]['title']"
                  :class="[notifies[(props.rowData.notify)]['color']]">
                <i :class="['fa', 'fa-lg', notifies[(props.rowData.notify)]['icon']]"></i>
            </span>
        </template>

        <template slot="filters">
            <modal-select-seller
                    :user="user"
                    :selected="null"
                    @change="doFilterUser"
            >
            </modal-select-seller>
            <modal-select-product
                    placeholder="کالا را انتخاب کنید"
                    :user="user"
                    :selected="null"
                    @change="doFilterProduct"
            >
            </modal-select-product>
        </template>

    </my-list>


</template>

<script>
    //
    import Vue from 'vue';

    import ViolationDetailRow from './DetailRow';
    Vue.component('violation-detail-row', ViolationDetailRow);

    import ModalSelectSeller from "./../sellers/ModalSelectSeller";
    import ModalSelectProduct from "./../products/ModalSelectProduct";

    export default {
        components: {ModalSelectSeller, ModalSelectProduct},
        data () {
            let self = this;

            return {
                notifies: {
                    '0': {color: 'text-danger', icon: 'fa-times-circle', title: 'اطلاع رسانی نشده'},
                    '1': {color: 'text-success', icon: 'fa-check-circle', title: 'اطلاع رسانی شده'},
                },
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
                    /*{
                        name: '__checkbox',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },*/
                    {
                        name: '__slot:suspender',
                        title: 'آخرین تعلیق کننده',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:store_name',
                        title: 'فروشگاه',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:product',
                        title: 'کالا',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'amount',
                        title: 'قیمت تخلف',
                        sortField: 'amount',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        callback(val) {
                            return val ? val.toLocaleString() : '';
                        },
                        width: '1%',
                    },
                    {
                        name: 'price.amount',
                        title: 'قیمت فعلی',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        callback(val) {
                            return  val ? val.toLocaleString(): '';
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
                        name: 'num',
                        title: 'چندمین بار؟',
                        sortField: 'num',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:created_at',
                        title: 'شروع تعلیق',
                        sortField: 'created_at',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:suspend_end_at',
                        title: 'پایان تعلیق',
                        sortField: 'suspend_end_at',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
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
                        name: '__slot:notify',
                        title: 'اطلاع رسانی؟',
                        sortField: 'notify',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-center',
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
                appendParams: {
                    user_id: '', product_id: '', notify: '', num: '', price_status: '', cause: '',
                },
                filters: [
                    {
                        name: 'notify',
                        label: 'وضعیت اطلاع رسانی',
                        options: function () {
                            return [
                                {text: 'اطلاع رسانی شده', value: '1'},
                                {text: 'اطلاع رسانی نشده', value: '0'},
                            ];
                        }
                    },
                    {
                        name: 'num',
                        label: 'چندمین بار',
                        options: function () {
                            return [
                                {text: 'بار اول', value: '1'},
                                {text: 'بار دوم', value: '2'},
                                {text: 'بار سوم', value: '3'},
                            ];
                        }
                    },
                    {
                        name: 'price_status',
                        label: 'وضعیت قیمت',
                        options: function () {
                            return [
                                {text: 'منتشر شده', value: 'p'},
                                {text: 'عدم انتشار', value: 'u'},
                                {text: 'معلق', value: 's'},
                            ];
                        }
                    },
                    {
                        name: 'cause',
                        label: 'علت',
                        options: function () {
                            return [
                                {text: 'پایین تر از قیمت قابل تحویل', value: 'fake_down'},
                                {text: 'بالاتر از قیمت واقعی', value: 'fake_up'},
                                {text: 'کالای کارکرده', value: 'stoke'},
                                {text: 'برند متفاوت', value: 'different'},
                                {text: 'عدم تطابق اطلاعات گارانتی', value: 'guaranty'},
                                {text: 'عدم موجودی', value: 'notexists'},
                                {text: 'عدم تطابق قیمت با سایت', value: 'notupdate'},
                                {text: 'عدم تحویل کالا با قیمت اعلام شده', value: 'notsame'},
                                {text: 'عدم تطابق مشخصات فنی', value: 'conflict_technical_specifications'},
                                {text: 'لینک اشتباه', value: 'wronglink'},
                                {text: 'قیمت غیر واقعی', value: 'fake'},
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
        },
        methods: {
            can (action, model) {
                if (this.$children[0]) {
                    return this.$children[0].can(action, model);
                }

                return false;
            },
            doFilterUser (val) {
                this.appendParams.user_id = val;
                this.$children[0].onFilter();
            },
            doFilterProduct (val) {
                this.appendParams.product_id = val;
                this.$children[0].onFilter();
            },
        },
        computed: {
            apiUrl () {
                //window.V = this;
                return this.$root.siteUrl + 'admin/violations';

            },
        },

    }
</script>
