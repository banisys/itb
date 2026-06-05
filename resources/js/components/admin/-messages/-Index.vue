<template>
    <div>
        <!-- filter-bar -->
        <div class="filter-bar">
            <div class="form-inline">

                <div class="input-group">
                    <input type="text" v-model="moreParams.q" class="form-control" placeholder="موضوع، متن، آی پی فرستنده">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button" @click="doFilter">جستجو</button>
                        <button class="btn btn-outline-secondary" type="button" @click="resetFilter">پاک سازی</button>
                    </div>
                </div>

                <!-- batch actions -->
                <batch-actions :disabled="!selectedCount" :actions="batchActions"></batch-actions>
                <!-- batch actions -->
            </div>
        </div>
        <!-- filter-bar -->

        <!-- list-view -->
        <vuetable ref="vuetable"
                  :api-url="apiUrl"
                  :fields="fields"
                  pagination-path=""
                  :css="css.table"
                  :sort-order="sortOrder"
                  :multi-sort="true"
                  detail-row-component="message-detail-row"
                  :append-params="moreParams"
                  :data="paginationData"
                  @vuetable:checkbox-toggled-all="onSelectData"
                  @vuetable:checkbox-toggled="onSelectData"
                  @vuetable:loaded="onLoaded"
                  @vuetable:loading="onLoadingData"
                  @vuetable:pagination-data="onPaginationData">

            <div slot="created_at" slot-scope="props" :title="props.rowData.created_at_fa.substr(11, 8)">
                <a v-if="$root.can('update', 'Comment')" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">
                    {{ props.rowData.created_at_fa.substr(0, 10) }}
                </a>
                <slot v-else>{{ props.rowData.created_at_fa.substr(0, 10) }}</slot>
            </div>

            <div slot="text" slot-scope="props">
                <slot v-if="props.rowData.reply">
                    {{ props.rowData.reply.substr(0, 50) }}
                </slot>
                <slot v-else>
                    {{ props.rowData.text.substr(0, 50) }}
                </slot>
            </div>

            <div slot="custom-actions" class="custom-actions" slot-scope="props">
                <button v-if="$root.can('view', 'Message')" class="btn btn-sm btn-primary" @click="viewItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-eye"></i></button>
                <button v-if="$root.can('update', 'Message')" class="btn btn-sm btn-primary" @click="editItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-pencil"></i></button>
                <button v-if="$root.can('delete', 'Message')" class="btn btn-sm btn-danger" @click="destroyItem(props.rowData, props.rowIndex)">
                    <i class="fa fa-trash"></i></button>
            </div>

            <div slot="tableFooter" class="vuetable-pagination">
                <vuetable-pagination ref="pagination"
                                     :css="css.pagination"
                                     @vuetable-pagination:change-page="onChangePage"
                ></vuetable-pagination>
                <vuetable-pagination-info ref="paginationInfo"
                                          info-class="pagination-info"
                ></vuetable-pagination-info>

            </div>
        </vuetable>
        <!-- list-view -->

        <div v-if="loadingAjax" class="loading-ajax">در حال دریافت اطلاعات...</div>
    </div>
</template>

<script>
    import Vue from 'vue';

    import MessageDetailRow from './DetailRow';
    Vue.component('message-detail-row', MessageDetailRow);

    export default {
        components: {

        },
        data: function () {
            let self = this;

            return {
                init: false,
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
                        name: '__checkbox',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:created_at',
                        title: 'تاریخ',
                        sortField: 'created_at',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'subject',
                        title: 'موضوع',
                        sortField: 'subject',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:text',
                        title: 'متن',
                        sortField: 'text',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'sender.name',
                        title: 'فرستنده',
                        sortField: 'sender.name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'receiver.name',
                        title: 'گیرنده',
                        sortField: 'receiver.name',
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
                        name: '__slot:custom-actions',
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
                css: {
                    table: {
                        tableClass: 'table',
                        ascendingIcon: 'fa fa-sort-asc',
                        descendingIcon: 'fa fa-sort-desc'
                    },
                    pagination: {
                        wrapperClass: 'pagination',
                        activeClass: 'active',
                        disabledClass: 'disabled',
                        pageClass: 'page',
                        linkClass: 'link',
                        icons: {
                            first: 'fa fa-angle-double-right',
                            prev: 'fa fa-angle-right',
                            next: 'fa fa-angle-left',
                            last: 'fa fa-angle-double-left',
                        },
                    },
                    icons: {
                        first: 'glyphicon glyphicon-step-backward',
                        prev: 'glyphicon glyphicon-chevron-left',
                        next: 'glyphicon glyphicon-chevron-right',
                        last: 'glyphicon glyphicon-step-forward',
                    },
                },
                sortOrder: [
                    {field: 'id', sortField: 'id', direction: 'asc'}
                ],
                moreParams: {per_page: 10, q: '', status: '', user_sender_id: '', user_receiver_id: ''},
                paginationData: null,
                selectedCount: 0,
                batchActions: [
                    {
                        name: 'bDestroy',
                        label: 'حذف',
                        callback: self.bDestroy
                    },
                ],
            };
        },
        props: {
            data: Object,
            user: Object,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/messages';
            }
        },
        methods: {
            onPaginationData(paginationData) {
                let self = this;

                self.$refs.pagination.setPaginationData(paginationData);
                self.$refs.paginationInfo.setPaginationData(paginationData);
            },
            onChangePage(page) {
                this.$refs.vuetable.changePage(page)
            },
            onLoadingData: function () {
                if (this.init)
                    this.loadingAjax = true;

                this.init = true;
            },
            onLoaded: function () {
                this.loadingAjax = false;
                window.scrollTo(0, 0);
            },
            onSelectData: function (isChecked, dataItem) {
                this.selectedCount = this.$refs.vuetable.selectedTo.length;
            },
            doFilter: function () {
                let self = this;

                self.$refs.vuetable.refresh();
            },
            resetFilter: function () {
                this.$root.resetFilter(this);
            },
            viewItem: function (data, index) {
                this.$root.viewItem(this, data, index);
            },
            editItem: function (data, index) {
                this.$root.editItem(this, data, index);
            },
            destroyItem: function (data, index) {
                this.$root.destroyItem(this, data, index);
            },
            bDestroy: function (bclear) {
                this.$root.bDestroy(this, bclear);
            },
        },
        mounted: function () {
            this.$root.onPageMounted(this);
        },
        created: function () {
            this.$root.onPageCreated(this);
        },
    }
</script>

<style scoped>

</style>
