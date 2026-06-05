<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
            <div class="row">
                <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">تعداد کل کالاهای سایت</label>
                        <span class="col-8">{{ rowData.total }}</span>
                    </div>
                </div>
                <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">کالاهای خوانده شده توسط کراولر</label>
                        <span class="col-8">{{ rowData.sb_products_count }}</span>
                    </div>
                </div>
                <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">تعداد کالای انتخاب شده</label>
                        <span class="col-8">{{ rowData.sb_products_selected_count }}</span>
                    </div>
                </div>
                <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">تعداد کالای آماده شده</label>
                        <span class="col-8">{{ rowData.sb_products_ready_count }}</span>
                    </div>
                </div>
                <div class="col-12">
                    <table class="table table-bordered table-sm table-hover bg-light" width="100%">
                        <tr>
                            <th class="text-center">ورژن پلاگین</th>
                            <th class="text-center">تاریخ</th>
                            <th class="text-center">کد خطا</th>
                            <th class="text-center">پیغام خطا</th>
                            <th></th>
                        </tr>
                        <tr>
                            <td class="text-center">{{ rowData.plugin_version }}</td>
                            <td class="text-center" dir="ltr">{{ rowData.crawl_last_date_fa }}</td>
                            <td class="text-center">{{ rowData.crawl_last_status }}</td>
                            <td class="text-center">{{ rowData.crawl_last_message }}</td>
                            <td>
                                <template v-if="rowData.crawl_last_status">
                                    <button class="btn btn-sm btn-warning" @click.prevent="clearError">
                                        <i class="fa fa-refresh"></i>
                                    </button>
                                </template>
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
        }
    }
}
</script>
