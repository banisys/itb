<template>
    <my-list
            :show-params-bar="false"
            :init-data="null"
            model="Violation"
            :api-url="apiUrl"
            :fields="fields"
            :append-params="appendParams"
            :default-custom-actions="[]"
            table-class="table-responsive table-sm"
            :load-on-start="false"
            :use-state="false"
            :filters="filters"
            :show-top-pagination="false"
            :show-bottom-pagination="false"
            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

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

        <div slot="top" v-if="loadingAjax" class="loading-ajax">در حال دریافت اطلاعات...</div>
    </my-list>
</template>

<script>
    export default {
        name: 'seller-prices-violations-list',
        components: {},
        data () {
            let self = this;

            return {
                loaded: false,
                loadingAjax: false,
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
                        name: 'amount',
                        title: 'قیمت تخلف (تومان)',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        callback (val) {
                            return val.toLocaleString();
                        },
                        width: '1%',
                    },
                    {
                        name: '__slot:created_at',
                        title: 'تاریخ شروع تعلیق',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:suspend_end_at',
                        title: 'تاریخ پایان تعلیق',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: 'cause',
                        title: 'علت',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                        callback (val) {
                            return self.causes[val] ? self.causes[val]['title'] : '';
                        },
                    },
                ],
                appendParams: {price_id: self.priceId},
                filters: [],
            };
        },
        props: {
            'price-id': {
                type: Number,
                required: true
            },
        },
        computed: {
            apiUrl () {
                return this.$root.siteUrl + 'seller/prices/' + this.priceId + '/violations';
            },
        },
        methods: {
            refresh () {
                this.$children[0].$refs.vuetable.refresh();
            },
            load () {
                if (this.loaded === false) {
                    this.refresh();
                    this.loaded = true;
                }
            }
        },
        mounted () {
            this.load();
            //console.log('ok');
        }
    }
</script>

<style scoped>

</style>
