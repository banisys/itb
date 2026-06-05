<template>
    <my-list
        :init-data="null"
        model="Faq"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="['delete']"
        table-class="table-responsive"
        :load-on-start="false"
        :use-state="false"
        :show-top-pagination="false"
        :show-params-bar="false"
        detail-row-component="admin-product-faq-detail-row"
        :filters="filters">

        <div slot="top"><button class="btn btn-info" @click.prevent="addFaq">پرسش و پاسخ جدید</button></div>

        <template slot="question" slot-scope="props">
            <div>{{ props.rowData.question }}</div>
            <div class="faq-answer">{{ props.rowData.answer }}</div>
        </template>

        <template slot="custom-actions" slot-scope="props">
            <button v-if="$root.can('update', 'Faq', user)" class="btn btn-sm btn-primary" title="ویرایش"
                    @click.prevent="edit(props.rowData, props.rowIndex)">
                <i class="fa fa-pencil"></i></button>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import AdminProductFaqDetailRow from './FaqDetailRow';
    Vue.component('admin-product-faq-detail-row', AdminProductFaqDetailRow);

    export default {
        name: 'admin-products-faqs-list',
        components: {},
        data() {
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
                        name: '__slot:question',
                        title: '',
                        titleClass: 'text-left',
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
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
                appendParams: {'product_id': ''},
                filters: [],
            };
        },
        props: {
            'user': {
                type: Object,
                required: true
            },
            'product-id': {
                type: Number,
                required: true
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/faqs';
            },
        },
        methods: {
            refresh() {
                let vuetable = this.$children[0].$refs.vuetable;
                if (vuetable) {
                    vuetable.refresh();
                }
            },
            load() {
                if (this.loaded === false) {
                    this.refresh();
                    this.loaded = true;
                }
            },
            edit(data, index) {
                let vuetable = this.$children[0].$refs.vuetable;
                if (vuetable) {
                    vuetable.toggleDetailRow(data.id);
                }
            },
            addFaq() {
              const tableData = this.$children[0].$refs.vuetable.tableData
              const tableDataLastItem = tableData[
                  Object.keys(tableData)[Object.keys(tableData).length - 1
                      ]]

              if(tableDataLastItem?.id === 0) return

              window.productId = this.productId
              this.$children[0].$refs.vuetable.tableData.push({'id' : 0})
              let vuetable = this.$children[0].$refs.vuetable
              if (vuetable) vuetable.toggleDetailRow(0)
              this.scrollToForm('#form-' + 0)

            },
            scrollToForm(formSelector) {
                let self = this;
                let jel = $(formSelector);

                if (jel.length > 0) {
                    $("HTML, BODY").animate({
                        scrollTop: jel.offset().top,
                    }, 500);
                } else {
                    window.setTimeout(function () {
                        self.scrollToForm(formSelector);
                    }, 200);
                }
            },
        },
        mounted() {
            window.faqslist = this;
            this.appendParams.product_id = this.productId;
        }
    }
</script>

<style scoped>
    .faq-answer {
        color: #aeb3b7 !important;
        font-style: italic;
    }
</style>
