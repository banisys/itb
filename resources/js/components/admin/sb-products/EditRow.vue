<template>
    <div class="card bg-light detail-row shadow sb-product-edit-row">
        <div class="sb-product-edit-row-mask" @click.prevent="closeRow"></div>

        <!-- guaranty checker in modal window -->
        <div class="modal fade" :id="'SbProductGuarantyCheckerModal-' + rowData.id" tabindex="-1" role="dialog"
             :aria-labelledby="'SbProductGuarantyCheckerModalLabel-' + rowData.id"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" :id="'SbProductGuarantyCheckerModalLabel-' + rowData.id">انتخاب گارانتی</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-sm mb-2">
                            <tr>
                                <td>کالای فروشنده</td>
                                <td class="font-weight-bold">
                                    <span>{{ rowData.title }}</span>
                                    <a :href="rowData.permalink" target="_blank" rel="nofollow noopener noreferrer">
                                        <i class="fa fa-external-link"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>کالای آی تی بازار</td>
                                <td class="font-weight-bold">
                                    <template v-if="product">
                                        <span>{{ product.name }}</span>
                                        <a :href="product.link" target="_blank">
                                            <i class="fa fa-external-link"></i>
                                        </a>
                                    </template>
                                </td>
                            </tr>
                        </table>
                        <div class="rounded table-primary p-3 mb-3">
                            <sb-product-guaranty-checker
                                v-model="guaranty"
                                :sb-product="rowData"
                                :all-guaranties="allGuaranties">
                            </sb-product-guaranty-checker>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" dir="rtl" @click.prevent="joinProduct">
                            <i class="fa fa-chain"></i>
                            تایید
                        </button>
                        <button class="btn btn-danger" dir="rtl" data-dismiss="modal">
                            <i class="fa fa-close"></i>
                            انصراف
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- guaranty checker in modal window -->

        <div class="card-body sb-product-card-body">
            <div v-if="rowData.product_id" class="alert alert-success">
                متصل شد.
            </div>
            <div v-else>

                <div class="alert alert-info mb-2">
                    اگر کالای مشابه در سایت آی تی بازار یافت شد، گارانتی کالا را مشخص کرده و آن را متصل کنید در غیر این صورت کالا را ایجاد
                    کنید!
                </div>
                <div class="text-center">
                    <a :href="$root.siteUrl + 'admin/sb-products/' + rowData.id + '/edit'"
                       class="btn btn-primary btn-lg" target="_blank">
                        <i class="fa fa-plus"></i>
                        ایجاد کالا
                    </a>
                </div>

                <hr/>

                <h4> کالای فروشنده:
                    <span>
            {{ rowData.title }}
          </span>
                    <a :href="rowData.permalink" target="_blank" rel="nofollow noopener noreferrer">
                        <i class="fa fa-external-link"></i>
                    </a>
                </h4>

                <h4 class="text-center">کالاهای مشابه موجود در سایت آی تی بازار</h4>

                <my-list model="Product"
                         :api-url="apiUrl"
                         :fields="fields"
                         :append-params="appendParams"
                         :default-custom-actions="[]"
                         table-class="table-responsive table-hover table-sm admin-products"
                         :filters="filters"
                         :show-bottom-pagination="false"
                         :show-top-pagination="false"
                         :load-on-start="false"
                         :use-state="false"
                >
                    <!--

                    :auto-refresh="false"
                    :hard-refresh-onreset="false"-->

                    <template slot="image" slot-scope="props">
                        <img v-if="props.rowData.image" width="49" height="45"
                             :src="props.rowData.image.url['icon']" class="icon-image" loading="lazy">
                    </template>

                    <template slot="name" slot-scope="props">
                        {{ props.rowData.name }}
                        <a v-if="props.rowData.status === 'p' && props.rowData.link"
                           :href="props.rowData.link" target="_blank"><i class="fa fa-external-link"></i></a>
                    </template>

                    <template slot="custom-actions" slot-scope="props">

                        <button class="btn btn-sm btn-primary" title="به این کالا متصل شود"
                                :disabled="props.rowData.status !== 'p'"
                                @click.prevent="showJoinProductModal(props.rowData)">
                            <i class="fa fa-chain"></i>
                        </button>

                    </template>
                </my-list>
            </div>
        </div>
    </div>
</template>

<script>
import SbProductGuarantyChecker from "./SbProductGuarantyChecker";

export default {
    name: 'sb-product-edit-row',
    components: {SbProductGuarantyChecker},
    data() {
        let self = this;

        return {
            show: false,
            fields: [
                {
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:image',
                    title: '',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:name',
                    title: 'نام کالا',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-left',
                },
                {
                    name: 'title',
                    title: 'نام انگلیسی',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: 'id',
                    title: 'شناسه',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '80px',
                },
            ],
            appendParams: {q: self.rowData.title},
            filters: [],
            allGuaranties: [],
            guaranty: {
                id: '',
                duration: '',
                sb_value: '',
                sb_name: '',
                sb_id: '',
            },
            product: null,
        };
    },
    props: {
        rowData: {
            type: Object,
            required: true
        },
        rowIndex: {
            type: Number
        },
    },
    computed: {
        apiUrl() {
            return this.$root.siteUrl + 'admin/sb-products/' + this.rowData.id + '/check-duplicates';
        },
        parentTable() {
            return this.$parent;
        },
        table() {
            return this.$children[1] ? this.$children[1].$refs.vuetable : null;
        },
        list() {
            return this.$parent && this.$parent.$parent && this.$parent.$parent.$parent ? this.$parent.$parent.$parent : null;
        },
    },
    methods: {
        closeRow() {
            this.parentTable.toggleDetailRow(this.rowData.id);
        },
        joinProduct() {
            let self = this;

            if (self.product) {
                self.$root.loading = true;

                axios['post'](self.$root.siteUrl + 'admin/sb-products/' + self.rowData.id + '/join', {
                    product_id: self.product.id,
                    guaranty_id: self.guaranty.id,
                    guaranty_duration: self.guaranty.duration,
                    sb_name: self.guaranty.sb_name,
                    sb_id: self.guaranty.sb_id,
                })
                    .then(function (response) {
                        self.$root.loading = false;

                        self.closeRow();
                        self.parentTable.reload();
                        $('#SbProductGuarantyCheckerModal-' + self.rowData.id).modal('hide');
                    })
                    .catch(function (error) {
                        self.$root.fireError(error);
                    });
            }
        },
        showJoinProductModal(data) {
            let self = this;

            self.product = data;
            $('#SbProductGuarantyCheckerModal-' + self.rowData.id).modal('show');
        },
    },
    mounted() {
        let self = this;

        self.table.refresh();
        self.allGuaranties = self.list.allGuaranties;
        self.show = true;

        window.RR = this;

    }
}
</script>
