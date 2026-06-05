<template>
    <div>

        <table class="table table-bordered table-dark" style="width: 100%">
            <tr>
                <th class="text-center">کل کالاهای سایت شما</th>
                <th class="text-center">قابل انتخاب</th>
                <th class="text-center">انتخاب شده</th>
                <th class="text-center">رد دائم</th>
                <th class="text-center">رد موقت</th>
                <th class="text-center">حداکثر کالای مجاز</th>
                <th class="text-center">حداکثر تغییر مجاز</th>
                <th class="text-center">تعداد تغییرات</th>
            </tr>
            <tr>
                <td class="text-center">{{ statistics.all }}</td>
                <td class="text-center">{{ statistics.stateStatusSelectPS }}</td>
                <td class="text-center">{{ statistics.stateStatusSelectS }}</td>
                <td class="text-center">{{ statistics.stateStatusSelectPR }}</td>
                <td class="text-center">{{ statistics.stateStatusSelectTR }}</td>
                <td class="text-center">{{ statistics.max }}</td>
                <td class="text-center">{{ statistics.max_product_changes_count }}</td>
                <td class="text-center">{{ statistics.product_changes_count }}</td>
            </tr>
        </table>

        <div class="alert alert-info">
            <div>فقط کالاهایی را انتخاب کنید که می خواهید ربات آی تی بازار قیمت آن را نمایش دهد. (حداکثر {{ statistics.max }} کالا)</div>
            <ul class="mt-2">
                <li>
                    <span class="badge badge-danger"><i class="fa fa-close"></i>
                    رد دائم
                    </span>
                    کالاهایی که وضعیت آنها با برچسب رد دائم مشخص شده است به دلایلی توسط کارشناس رد شده و قابل قیمت گذاری در سایت آی تی بازار نیست.
                    برای دانستن علت رد شدن ماوس را روی برچسب رد دائم نگهدارید.
                </li>
                <li>
                    <span class="badge badge-warning"><i class="fa fa-close"></i>
                    رد موقت
                    </span>
                    کالاهایی که وضعیت آنها با برچسب رد موقت مشخص شده است به دلایلی توسط کارشناس رد شده و در صورت رفع شدن علت، قابل قیمت گذاری در سایت آی تی بازار خواهد شد.
                    برای دانستن علت رد شدن ماوس را روی برچسب رد موقت نگهدارید.
                </li>
                <li>
                    <label class="custom-switch">
                        <input type="checkbox" disabled checked>
                        <span class="slider"></span>
                    </label>
                    کالاهای که انتخاب کرده اید، توسط ربات در بازه های زمانی منظم کراول شده و قیمت آن در سایت آی تی بازار نمایش داده می شود.
                </li>
            </ul>
        </div>

        <!--
        <template v-if="show && table">
            <button class="btn btn-primary float-right" @click.prevent="bulkSelect"
                    :disabled="$root.loading || !table.selectedTo.length">
                انتخاب شود
                <template v-if="table.selectedTo.length">
                    ({{ table.selectedTo.length }})
                </template>
            </button>
            <button class="btn btn-secondary float-right mr-1" @click.prevent="bulkUnselect"
                    :disabled="$root.loading || !table.selectedTo.length">
                انتخاب نشود
                <template v-if="table.selectedTo.length">
                    ({{ table.selectedTo.length }})
                </template>
            </button>
        </template>
        -->

        <my-list
            :api-url="apiUrl"
            :fields="fields"
            :append-params="appendParams"
            :default-custom-actions="[]"
            search
            @onLoaded="onLoaded"
            table-class="table table-responsive table-sm table-hover sb-products"
            :filters="filters"
            detail-row-component="seller-sb-product-detail-row">

            <template slot="image" slot-scope="props">
                <template v-if="props.rowData.thumbnail_filename">
                    <img width="49" height="45"
                         :src="$root.siteUrl + 'uploadfiles/temp/sb-products/' + props.rowData.id + '/' + props.rowData.thumbnail_filename"
                         class="border"
                         loading="lazy">
                </template>
                <template v-else>
                    <img width="49" height="45" :src="$root.siteUrl + 'dist/images/no-image-i.jpg'" class="icon-image border"/>
                </template>
            </template>

            <template slot="title" slot-scope="props">
                {{ props.rowData.title }}
                <a :href="props.rowData.permalink" target="_blank" rel="nofollow noopener noreferrer">
                    <i class="fa fa-external-link ml-1"></i>
                </a>
            </template>

            <template slot="price" slot-scope="props">
                {{ props.rowData.sale_price.toLocaleString() }}
                <span v-if="props.rowData.regular_price" class="text-danger line-through">
                                        {{ props.rowData.regular_price.toLocaleString() }}
                                    </span>
            </template>

            <template slot="product" slot-scope="props">
                <template v-if="props.rowData.product">
                    {{ props.rowData.product.name }}
                    <a :href="props.rowData.product.link" target="_blank"><i class="fa fa-external-link ml-1"></i></a>
                </template>
            </template>

            <template slot="select" slot-scope="props">
                <template>
                    <label class="custom-switch" :id="'select-' + props.rowData.id"
                           :title="canSelectLabel(props.rowData)">
                        <input type="checkbox" :id="'select-' + props.rowData.id"
                               :checked="checkSelect(props.rowData)"
                               @click.prevent="select($event, props.rowData)" :disabled="props.rowData.status !== 'a'">
                        <span class="slider"></span>
                    </label>
                </template>
            </template>

            <template slot="status" slot-scope="props">
                <template v-if="props.rowData.select === 's' && props.rowData.state === 'j'">
                    <span :class="['badge', states[props.rowData.state]['color']]">
                        <i :class="['fa', states[props.rowData.state]['icon']]"></i>
                        {{ states[props.rowData.state]['title'] }}
                    </span>
                </template>
                <template v-else-if="['pr', 'tr'].indexOf(props.rowData.status) !== -1">
                    <span :class="['badge', statuses[props.rowData.status]['color']]" :title="rejectCauses(props.rowData)">
                        <i :class="['fa', statuses[props.rowData.status]['icon']]"></i>
                        {{ statuses[props.rowData.status]['title'] }}
                    </span>
                </template>
            </template>

            <template slot="filters">
                <div class="input-group">
                    <select title="فیلتر کتگوری" class="form-control" @change="doFilterCategory">
                        <option value="">فیلتر کتگوری</option>
                        <option v-for="category in categories" class="text-truncate"
                                :value="category.value">
                            {{ category.text }}
                        </option>
                    </select>
                </div>
            </template>

        </my-list>
    </div>
</template>

<script>
import Vue from 'vue';

import sellerSbProductDetailRow from './DetailRow';

Vue.component('seller-sb-product-detail-row', sellerSbProductDetailRow);

export default {
    name: 'seller-sb-product-list',
    components: {},
    data: function () {
        let self = this;

        return {
            dirty: null,
            show: false,
            //showSwitch: false,
            statistics: {
                product_changes_count: null,
                max_product_changes_count: null,
                all: null,
                max: null,
                selected: null,
            },
            states: {
                'j': {title: 'منتظر بررسی', color: 'badge-warning', icon: 'fa-clock-o'},
            },
            statuses: {
                'pr': {title: 'رد دائم', color: 'badge-danger', icon: 'fa-close'},
                'tr': {title: 'رد موقت', color: 'badge-warning', icon: 'fa-close'},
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
                    name: '__slot:image',
                    title: '',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: '__slot:title',
                    title: 'عنوان کالای فروشگاه',
                    sortField: 'title',
                    titleClass: 'text-left',
                    dataClass: 'text-left',
                },
                {
                    name: '__slot:price',
                    title: 'قیمت',
                    sortField: 'sale_price',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center en',
                },
                {
                    name: '__slot:product',
                    title: 'کالای آی تی بازار',
                    sortField: 'product_id',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:select',
                    title: 'انتخاب',
                    sortField: 'select',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '60px',
                },
                {
                    name: '__slot:status',
                    title: 'وضعیت',
                    sortField: 'status',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '85px',
                },
                /*
                {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-left',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                */
                {
                    name: 'id',
                    title: 'شناسه',
                    sortField: 'id',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '80px',
                },
            ],
            appendParams: {select: '', status: 'a'},
            filters: [
                {
                    name: 'status',
                    label: 'فیلتر وضعیت',
                    options: function () {
                        return [
                            {text: 'کالاهای قابل انتخاب', value: 'a'},
                            {text: 'کالاهای رد دائم', value: 'pr'},
                            {text: 'کالاهای رد موقت', value: 'tr'},
                        ];
                    }
                },
                {
                    name: 'select',
                    label: 'فیلتر انتخاب',
                    options: function () {
                        return [
                            {text: 'کالاهای انتخاب شده', value: 's'},
                            {text: 'کالاهای انتخاب نشده', value: 'u'},
                        ];
                    }
                },
            ],
        };
    },
    props: {
        categories: {
            type: Array,
            required: true
        },
    },
    methods: {
        doFilterCategory(e) {
            this.appendParams.sb_category_id = e.target.value;
            this.table.refresh();
        },
        canSelectLabel(data) {
            if (data.status === 'tr') {
                return 'این کالا توسط کارشناس پذیرفته نشده و در صورت برطرف شدن علت، قابل انتخاب خواهد بود.';
            } else if (data.status === 'pr') {
                return 'این کالا توسط کارشناس پذیرفته نشده و غیر قابل انتخاب است!';
            } else {
                return '';
            }
        },
        rejectCauses(data) {
            let result = [];

            data.sb_reject_causes.forEach(function (el) {
                result.push(el.text);
            });

            return result.join("\n");
        },
        checkSelect(data) {
            return data.status === 'a' && data.select === 's';
        },
        select(e, data) {
            let self = this;
            let val = e.target.checked ? 's' : 'u';

            axios['post'](self.$root.siteUrl + 'seller/sb-products/' + data.id + '/select', {select: val})
                .then(function (response) {
                    //let now = new Date();
                    //self.dirty = now.getTime();
                    self.table.reload();
                    self.fetchStatistics();
                    //$('select-' + data.id).hide().show();
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                });
        },
        bulkSelect() {
            let self = this;

            let ids = self.table.selectedTo;

            self.$root.loading = true;
            axios['post'](self.$root.siteUrl + 'seller/sb-products/bulk-select', {ids: ids})
                .then(function (response) {
                    self.$root.loading = false;
                    self.table.selectedTo = [];

                    self.list.refresh();
                    self.fetchStatistics();

                    window.setTimeout(function () {
                        self.$root.toastr.success(response.data.message);
                    }, 500);
                });
        },
        bulkUnselect() {
            let self = this;

            let ids = self.table.selectedTo;

            self.$root.loading = true;
            axios['post'](self.$root.siteUrl + 'seller/sb-products/bulk-unselect', {ids: ids})
                .then(function (response) {
                    self.$root.loading = false;
                    self.table.selectedTo = [];

                    self.list.refresh();
                    self.fetchStatistics();

                    window.setTimeout(function () {
                        self.$root.toastr.success(response.data.message);
                    }, 500);
                });
        },
        fetchStatistics() {
            let self = this;

            axios['get'](self.$root.siteUrl + 'seller/sb-products/statistics')
                .then(function (response) {
                    self.statistics = response.data.statistics;
                });
        },
        onLoaded() {
            /*let self = this;
            self.table.hideField(6);

            window.setTimeout(function () {
                self.table.showField(6);
            },);*/
        }
    },
    computed: {
        apiUrl() {
            return this.$root.siteUrl + 'seller/sb-products';
        },
        table() {
            return this.$children[0] ? this.$children[0].$refs.vuetable : null;
        },
        list() {
            return this.$children[0] ? this.$children[0] : null;
        },
    },
    mounted() {
        let self = this;

        this.show = true;
        //this.showSwitch = true;
        this.fetchStatistics();
        //window.T = this;

        /*window.setInterval(function () {
            let now = new Date();
            if (self.dirty && self.dirty <= now.getTime() - 2000) {
                //console.log('refresh on ' + self.dirty);
                self.dirty = null;
                self.list.refresh();
                self.fetchStatistics();
            }
        }, 2000);*/
    }
}
</script>

<style scoped>
.custom-switch {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 24px;
    margin: 0;
    padding: 0;
}

.custom-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.custom-switch .slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: #ccc;
    -webkit-transition: .4s;
    transition: .4s;
}

.custom-switch .slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    -webkit-transition: .4s;
    transition: .4s;
}

.custom-switch input:checked + .slider {
    background-color: #2196F3;
}

.custom-switch input:focus + .slider {
    box-shadow: 0 0 1px #2196F3;
}

.custom-switch input:checked + .slider:before {
    -webkit-transform: translateX(26px);
    -ms-transform: translateX(26px);
    transform: translateX(26px);
}

</style>
