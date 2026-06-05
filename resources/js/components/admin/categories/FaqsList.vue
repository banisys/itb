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
        detail-row-component="admin-category-faq-detail-row"
        :filters="filters">

        <div slot="top"><button class="btn btn-info" @click.prevent="create">پرسش و پاسخ جدید</button></div>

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

    import AdminCategoryFaqDetailRow from './FaqDetailRow';
    Vue.component('admin-category-faq-detail-row', AdminCategoryFaqDetailRow);

    export default {
        name: 'admin-categories-faqs-list',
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
            'category-id': {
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
            create() {
                let self = this;

                axios['post'](self.apiUrl, {'category_id': self.categoryId})
                    .then(function (response) {
                        let vuetable = self.$children[0].$refs.vuetable;
                        if (vuetable) {
                            vuetable.toggleDetailRow(response.data.faq.id);
                        }

                        self.refresh();

                        self.scrollToForm('#form-' + response.data.faq.id);
                    })
                    .catch(function (error) {

                    });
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
            this.appendParams.category_id = this.categoryId;
        }
    }
</script>

<style lang="css" scoped>
    .faq-answer {
        color: #aeb3b7 !important;
        font-style: italic;
    }
</style>
