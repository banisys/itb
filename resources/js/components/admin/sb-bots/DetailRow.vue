<template>
    <div class="card bg-dark detail-row">

        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <table class="table table-bordered table-sm bg-light" style="width: 100%">
                        <tr>
                            <th class="text-center">Version</th>
                            <th class="text-center">Last Crawl</th>
                            <th class="text-center">E. Code</th>
                            <th class="text-center">E. Message</th>
                            <th class="text-center">P. Page</th>
                            <th class="text-center">C. Page</th>
                            <th></th>
                        </tr>
                        <tr>
                            <td class="text-center">{{ rowData.plugin_version }}</td>
                            <td class="text-center" dir="ltr">{{ rowData.crawl_last_date }}</td>
                            <td class="text-center">{{ rowData.crawl_last_status }}</td>
                            <td class="text-center">{{ rowData.crawl_last_message }}</td>
                            <td class="text-center">{{ rowData.crawl_per_page }}</td>
                            <td class="text-center">{{ rowData.crawl_current_page }}</td>
                            <td>
                                <template v-if="rowData.crawl_last_status || rowData.crawl_last_message">
                                    <button class="btn btn-sm btn-warning" @click.prevent="clearError"
                                        title="پاک کردن خطا و ادامه ی کراولینگ">
                                        <i class="fa fa-refresh"></i>
                                    </button>
                                </template>
                            </td>
                        </tr>
                    </table>
                    <table class="table table-bordered table-sm bg-light" style="width: 100%">
                        <tr>
                            <th class="text-center">کل کالاها</th>
                            <th class="text-center">تعداد کالاها</th>
                            <th class="text-center">امکان سنجی</th>
                            <th class="text-center">رد دائم</th>
                            <th class="text-center">رد موقت</th>
                            <th class="text-center">پذیرفته شده</th>
                            <th class="text-center" title="منتظر انتخاب توسط فروشنده">منتظر انتخاب</th>
                            <th class="text-center" title="منتظر ساخت یا اتصال">منتظر ساخت</th>
                            <th class="text-center">آماده شده</th>
                            <th class="text-center" title="عدم انتخاب توسط فروشنده">عدم انتخاب</th>
                        </tr>
                        <tr>
                            <td class="text-center">
                                    <span class="badge badge-dark badge-sm">
                                        {{ statisticsData.total }}
                                    </span>
                            </td>
                            <td class="text-center">
                                    <span class="badge badge-primary badge-sm">
                                        {{ statisticsData.all }}
                                    </span>
                            </td>
                            <td class="text-center">
                                    <span class="badge badge-secondary badge-sm">
                                        {{ statisticsData.stateStatusSelectP }}
                                    </span>
                            </td>
                            <td class="text-center">
                                    <span class="badge badge-danger badge-sm">
                                        {{ statisticsData.stateStatusSelectPR }}
                                    </span>
                            </td>
                            <td class="text-center">
                                    <span class="badge badge-warning badge-sm">
                                        {{ statisticsData.stateStatusSelectTR }}
                                    </span>
                            </td>
                            <td class="text-center">
                                    <span class="badge badge-success badge-sm">
                                        {{ statisticsData.stateStatusSelectA }}
                                    </span>
                            </td>
                            <td class="text-center">
                                    <span class="badge badge-primary badge-sm">
                                        {{ statisticsData.stateStatusSelectPS }}
                                    </span>
                            </td>
                            <td class="text-center">
                                    <span class="badge badge-primary badge-sm">
                                    {{ statisticsData.stateStatusSelectJ }}
                                    </span>
                            </td>
                            <td class="text-center">
                                    <span class="badge badge-primary badge-sm">
                                        {{ statisticsData.stateStatusSelectF }}
                                    </span>
                            </td>
                            <td class="text-center">
                                    <span class="badge badge-primary badge-sm">
                                        {{ statisticsData.stateStatusSelectU }}
                                    </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'sb-bot-detail-row',
    data() {
        return {
            statisticsData: {
                total: '',
                all: '',
                stateStatusSelectA: '',
                stateStatusSelectF: '',
                stateStatusSelectP: '',
                stateStatusSelectPR: '',
                stateStatusSelectPS: '',
                stateStatusSelectS: '',
                stateStatusSelectTR: '',
                stateStatusSelectU: '',
                stateStatusSelectJ: '',
            }
        };
    },
    props: {
        rowData: {
            type: Object,
            required: true
        },
        rowIndex: {
            type: Number
        }
    },
    computed: {
        apiUrl() {
            return this.$parent.$parent.$parent.apiUrl;
        },
        table() {
            return this.$parent.$parent.$parent.table;
        },
    },
    methods: {
        clearError() {
            let self = this;
            self.$root.loading = true;

            axios['post'](self.apiUrl + '/clear-error', {id: this.rowData.id})
                .then(function (response) {
                    self.$root.loading = false;
                    self.table.refresh();

                    window.setTimeout(function () {
                        self.$root.toastr.success(response.data.message);
                    }, 500);
                })
                .catch(function (error) {
                    self.table.refresh();
                    self.$root.fireError(error);
                });
        },
        statistics() {
            let self = this;

            axios['get'](self.$root.siteUrl + 'admin/sb-products/statistics?store_id=' + self.rowData.user_id)
                .then(function (response) {
                    self.statisticsData = response.data.data;
                });
        },
    },
    mounted() {
        this.statistics();
    }
}
</script>
