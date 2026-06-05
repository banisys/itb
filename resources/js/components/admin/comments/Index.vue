<template>
    <my-list
        model="Comment"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="['view', 'delete']"
        table-class="table-responsive table-hover table-sm"
        search
        :filters="filters"
        :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]"
        detail-row-component="comment-detail-row">

        <template slot="created_at_fa_format" slot-scope="props">
            <template v-if="props.rowData.created_at_fa_format">
                <span :title="props.rowData.created_at_fa">{{ props.rowData.created_at_fa_format }}</span>
            </template>
        </template>

        <template slot="publish" slot-scope="props">
            <span :class="statuses[props.rowData.status]['color']" :title="statuses[props.rowData.status]['title']">
                <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
            </span>
        </template>

        <template slot="children_count" slot-scope="props">
            <span class="badge badge-secondary badge-sm">
                {{ props.rowData.children_count }}
            </span>
        </template>

        <template slot="news_count" slot-scope="props">
            <span v-if="props.rowData.news_count" class="badge badge-warning badge-sm font-weight-normal">
                جدید
            </span>
        </template>

        <template slot="text" slot-scope="props">
            <template v-if="$root.can('update', 'Comment', user)">
                <a :href="apiUrl + '/' + props.rowData.id + '/edit'">
                    {{ props.rowData.text ? props.rowData.text.substr(0, 200) : '' }}
                </a>
            </template>
            <template v-else>
                {{ props.rowData.text ? props.rowData.text.substr(0, 200) : '' }}
            </template>
            <template v-if="props.rowData.text && props.rowData.text.substr(0, 200).length !== props.rowData.text.length">
                ...
            </template>

        </template>

        <template slot="product" slot-scope="props">
            <template v-if="props.rowData.commentable">
                <a :href="props.rowData.commentable.link" target="_blank" :title="props.rowData.commentable.name">
                    <img v-if="props.rowData.commentable.image" :src="props.rowData.commentable.image.url['icon']"
                         class="icon-image"/>
                </a>
            </template>
        </template>

        <template slot="name" slot-scope="props">
            <template v-if="props.rowData.user && props.rowData.user.seller">
                <span :title="props.rowData.user.name + ' ( ' + props.rowData.name + ' )'">
                    {{ props.rowData.user.seller.store_name }}
                </span>
            </template>
            <template v-if="props.rowData.user">
                <span :title="props.rowData.name">
                    {{ props.rowData.user.name }}
                </span>
            </template>
            <template v-else>
                {{ props.rowData.name }}
            </template>
        </template>

        <template slot="role" slot-scope="props">
            <template v-if="props.rowData.user && props.rowData.user.role">
                {{ props.rowData.user.role.name }}
            </template>
            <template v-else>
                مهمان
            </template>
        </template>

        <template slot="email" slot-scope="props">
            <template v-if="props.rowData.user">
                <span :title="props.rowData.email">
                    {{ props.rowData.user.email }}
                </span>
            </template>
            <template v-else>
                {{ props.rowData.email }}
            </template>
        </template>

        <template slot="mobile" slot-scope="props">
            <template v-if="props.rowData.user">
                <span>
                    {{ props.rowData.user.mobile }}
                </span>
            </template>
        </template>

        <template slot="website" slot-scope="props">
            <template v-if="props.rowData.user && props.rowData.user.seller && props.rowData.user.seller.website">
                <a :href="props.rowData.user.seller.website" target="_blank" rel="nofollow noopener noreferrer"
                   :title="props.rowData.user.seller.website">
                    <i class="fa fa-globe fa-lg"></i>
                </a>
            </template>
            <template v-else-if="props.rowData.website">
                <a :href="props.rowData.website" target="_blank" rel="nofollow noopener noreferrer"
                   :title="props.rowData.website">
                    <i class="fa fa-globe fa-lg"></i>
                </a>
            </template>
        </template>

        <template slot="custom-actions" class="custom-actions" slot-scope="props">
            <a v-if="$root.can('update', 'Comment', user)"
               :href="apiUrl + '/' + props.rowData.id + '/edit'"
               class="btn btn-sm btn-success text-white" title="ویرایش">
                <i class="fa fa-pencil"></i>
            </a>
        </template>

        <template slot="filters">
            <modal-select-product
                id="product_id"
                :user="user"
                :all-categories="allCategories"
                :all-subcategories="allSubcategories"
                :all-brands="allBrands"
                :placeholder="appendParams.product_id ? 'شناسه کالا: ' + appendParams.product_id : 'کالا را انتخاب کنید!'"
                @change="doFilterProduct">
            </modal-select-product>
        </template>

    </my-list>
</template>

<script>
import Vue from 'vue'
import CommentDetailRow from './DetailRow';

Vue.component('comment-detail-row', CommentDetailRow);

import ModalSelectUser from "./../users/ModalSelectUser";
import ModalSelectProduct from "./../products/ModalSelectProduct";

export default {
    components: {ModalSelectUser, ModalSelectProduct},
    data: function () {
        let self = this;

        return {
            statuses: {
                'p': {color: 'text-success', icon: 'fa-lg fa-check-circle', title: 'منتشر شده'},
                'u': {color: 'text-danger', icon: 'fa-lg fa-times-circle', title: 'عدم انتشار'},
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
                    name: '__slot:created_at_fa_format',
                    title: 'تاریخ',
                    sortField: 'created_at',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center text-secondary',
                    width: '100px',
                },

                {
                    name: '__slot:publish',
                    title: 'انتشار',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:children_count',
                    title: 'پاسخ',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:news_count',
                    title: '',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: 'likes',
                    title: '<i class="fa fa-thumbs-o-up" title="تعداد لایک"></i>',
                    sortField: 'likes',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '50px',
                },
                {
                    name: 'score',
                    title: '<i class="fa fa-star-o" title="امتیاز کاربر به این کالا"></i>',
                    sortField: 'score',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '50px',
                },
                {
                    name: '__slot:text',
                    title: 'متن',
                    sortField: 'text',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-left text-sm',
                },
                {
                    name: '__slot:product',
                    title: 'کالا',
                    sortField: 'commentable_id',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:name',
                    title: 'نام',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:role',
                    title: 'گروه',
                    titleClass: 'text-center',
                    dataClass: 'text-center nowrap text-sm text-secondary',
                },
                {
                    name: '__slot:email',
                    title: 'ایمیل',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:mobile',
                    title: 'موبایل',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:website',
                    title: 'وب سایت',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-left',
                    dataClass: 'text-left nowrap',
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
            appendParams: {status: '', product_id: ''},
            filters: [
                {
                    name: 'status',
                    label: 'وضعیت انتشار',
                    options: function () {
                        return [
                            {text: 'منتشر شده', value: 'p'},
                            {text: 'عدم انتشار', value: 'u'},
                        ];
                    }
                },
            ],
        };
    },
    props: {
        user: {
            type: Object,
            required: true
        },
        allBrands: {
            type: Array,
            default() {
                return [];
            }
        },
        allCategories: {
            type: Array,
            default() {
                return [];
            }
        },
        allSubcategories: {
            type: Array,
            default() {
                return [];
            }
        },
    },
    methods: {
        doFilterProduct(val) {
            this.appendParams.product_id = val;
            this.table.reload();
        },
        doFilterUser(val) {
            this.appendParams.user_id = val;
            this.table.reload();
        },
    },
    computed: {
        apiUrl() {
            return this.$root.siteUrl + 'admin/comments';
        },
        table() {
            return (this.$children[0] && this.$children[0].$refs && this.$children[0].$refs.vuetable) ? this.$children[0].$refs.vuetable : null;
        }
    },
    mounted() {
        //window.C = this;
    }
}
</script>
<style scoped>

</style>
