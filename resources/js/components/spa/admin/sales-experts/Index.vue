<template>
    <div>
        <h1>کارشناسان فروش</h1>

        <div class="card">
            <div class="card-body">
                <my-list
                    :api-url="apiUrl"
                    :api-token="$root.api_token"
                    :fields="fields"
                    search
                    table-class="table table-responsive table-hover table-sm"
                    @load-error="$root.fireError"
                    :filters="filters"
                    :append-params="appendParams"
                    :show-top-pagination="false"
                    :detail-row-component="getDetailRow()">

                    <template slot="name" slot-scope="props">
                        <span :class="[actives[props.rowData.active]['color']]"
                              :title="actives[props.rowData.active]['title']">
                            <i :class="'fa ' + actives[props.rowData.active]['icon']"></i>
                        </span>
                        {{ props.rowData.name }}
                    </template>

                    <template slot="performance" slot-scope="props">
                        <template v-if="props.rowData.performance && props.rowData.performance.value">
                            {{ props.rowData.performance.value.toLocaleString() }}
                        </template>
                        <template v-else>
                            -
                        </template>

                        <button class="btn btn-primary btn-sm float-right" @click.prevent="viewPerformances(props.rowData, props.rowIndex)">
                            <i class="fa fa-eye"></i>
                        </button>
                    </template>

                    <template slot="turnover" slot-scope="props">
                        <template v-if="props.rowData.turnover && props.rowData.turnover.turnover">
                            {{ props.rowData.turnover.turnover.toLocaleString() }}
                        </template>
                        <template v-else>
                            -
                        </template>

                        <button class="btn btn-info btn-sm float-right" @click.prevent="viewTurnovers(props.rowData, props.rowIndex)">
                            <i class="fa fa-eye"></i>
                        </button>
                    </template>

                    <template slot="custom-actions" class="custom-actions" slot-scope="props">
                        <button v-if="$root.can('assign', 'Seller')" :disabled="do_assign_state"
                                class="btn btn-sm btn-dark" title="انتقال فروشگاه ها به پنل سایر کارشناسان"
                                @click.prevent="assignToSalesExperts(props.rowData, props.rowIndex)">
                            <i class="fa fa-random"></i></button>
                    </template>
                </my-list>
            </div>
        </div>

        <!-- assignToSalesExpertsModal -->
        <div class="modal fade" id="assignToSalesExpertsModal" tabindex="-1" role="dialog" aria-hidden="true"
             aria-labelledby="assignToSalesExpertsModalLabel">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="connectionProductModalLabel">
                            انتقال فروشگاه ها به پنل سایر کارشناسان
                        </h5>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">در صورت شروع انتقال، امکان برگشت عملیات وجود ندارد!</div>
                        <div v-if="activeSalesExpert && assign_to_sales_experts_show" class="row">
                            <div class="col-5">
                                <h5>مبدا</h5>
                                <hr />
                                <div>
                                    <div class="form-group form-row">
                                        <label class="col-5">کارشناس</label>
                                        <div class="col-7 font-weight-bold">{{ activeSalesExpert.name }}</div>
                                    </div>
                                    <div class="form-group form-row">
                                        <label class="col-5">تعداد فروشگاه ها</label>
                                        <div class="col-7 font-weight-bold">{{ activeSalesExpert.stores_count }}</div>
                                    </div>
                                    <div class="form-group form-row">
                                        <label class="col-5">قرارداد فعال</label>
                                        <div class="col-7 font-weight-bold">{{ activeSalesExpert.active_stores_count }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 text-center">
                                <i class="fa fa-arrow-left fa-lg"></i>
                            </div>
                            <div v-if="getVueTable()" class="col-5">
                                <h5>مقصد</h5>
                                <hr />
                                <div>
                                    <template v-for="salesExpert in $children[0].$refs.vuetable.tableData">
                                        <div v-if="salesExpert.id !== activeSalesExpert.id" class="custom-control custom-checkbox form-group">
                                            <input :id="'sales-expert-' + salesExpert.id" name="sales_expert_ids[]"
                                                   :disabled="do_assign_state"
                                                   type="checkbox" :value="salesExpert.id" class="custom-control-input" v-model="sales_expert_ids">
                                            <label :for="'sales-expert-' + salesExpert.id" class="custom-control-label">
                                                {{ salesExpert.name }}
                                            </label>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" data-dismiss="modal">
                            بستن
                            <i class="fa fa-close"></i>
                        </button>
                        <button class="btn btn-primary" @click.prevent="doAssign(0)" data-dismiss="modal"
                                :disabled="!sales_expert_ids.length || do_assign_state">
                            شروع انتقال
                            <i class="fa fa-random"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import Vue from 'vue';

    import PerformanceDetailRow from './PerformanceDetailRow';
    Vue.component('performance-detail-row', PerformanceDetailRow);

    import TurnoverDetailRow from './TurnoverDetailRow';
    Vue.component('turnover-detail-row', TurnoverDetailRow);

    export default {
        name: 'spa-admin-sales-experts-index',
        data() {
            let self = this;

            return {
                actives: {
                    '2': {color: 'text-warning', icon: 'fa-clock-o', title: 'ایمیل فعال سازی'},
                    '1': {color: 'text-success', icon: 'fa-check-circle', title: 'فعال'},
                    '0': {color: 'text-danger', icon: 'fa-times-circle', title: 'محدود شده'},
                },
                detailRow: 'performance-detail-row',
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:name',
                        title: 'نام',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:performance',
                        title: 'پرفورمنس امروز',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'turnover.target',
                        title: 'تارگت ماه گذشته',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        callback(val) {
                            return val ? val.toLocaleString() : '-';
                        }
                    },
                    {
                        name: '__slot:turnover',
                        title: 'کارکرد ماه گذشته',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'turnover.percent',
                        title: 'درصد کارکرد ماه گذشته',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        callback(val) {
                            return val ? val.toLocaleString() : '-';
                        }
                    },
                    {
                        name: 'stores_count',
                        title: 'تعداد فروشگاه ها',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        callback(val) {
                            return val ? val.toLocaleString() : val;
                        }
                    },
                    {
                        name: 'active_stores_count',
                        title: 'قرارداد فعال',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        callback(val) {
                            return val ? val.toLocaleString() : val;
                        }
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
                filters: [],
                appendParams: {},
                activeSalesExpert: null,
                sales_expert_ids: [],
                do_assign_state: false,
                assign_to_sales_experts_show : false,
            };
        },
        computed: {
            apiUrl() {
                return this.$root.app_url + '/api/admin/sales-experts'
            }
        },
        methods: {
            getDetailRow() {
                return this.detailRow;
            },
            getVueTable() {
                if (this.$children[0] && this.$children[0].$refs) {
                    return  this.$children[0].$refs.vuetable;
                }

                return null;
            },
            viewPerformances(data, index) {
                this.detailRow = 'performance-detail-row';

                let vuetable = this.getVueTable();
                if (vuetable) {
                    vuetable.toggleDetailRow(data.id);
                }
            },
            viewTurnovers(data, index) {
                this.detailRow = 'turnover-detail-row';

                let vuetable = this.getVueTable();
                if (vuetable) {
                    vuetable.toggleDetailRow(data.id);
                }
            },
            assignToSalesExperts(data, index) {
                this.activeSalesExpert = data;
                $('#assignToSalesExpertsModal').modal();
                this.assign_to_sales_experts_show = true;
            },
            refreshAssignToSalesExpertsModal() {
                /*let self = this;

                self.assign_to_sales_experts_show = false;
                window.setTimeout(function () {
                    self.assign_to_sales_experts_show = true;
                }, 0);
                 */
            },
            doAssign(count) {
                let self = this;

                self.$root.loading = true;
                self.do_assign_state = true;
                axios.post('api/admin/sales-experts/' + self.activeSalesExpert.id + '/transfer',
                    {sales_expert_ids: self.sales_expert_ids})
                    .then((response) => {
                        self.$root.loading = false;
                        self.getVueTable().refresh();
                        //self.refreshAssignToSalesExpertsModal();
                        //console.log(response.data.last_page);
                        //console.log(response.data);
                        count = count + parseInt(response.data.count);
                        if (parseInt(response.data.count) > 0) {
                            self.$root.toastr.success(count + ' فروشگاه منتقل شد!');
                            //console.log(count);
                            self.doAssign(count);
                        } else {
                            self.do_assign_state = false;
                            self.$root.toastr.success('عملیات انتقال بطور کامل انجام شد!');
                        }
                    })
                    .catch((error) => {
                        self.$root.fireError(error);
                        self.do_assign_state = false;
                    });
            },
        },
        created() {
            window.SE = this;
        }
    }
</script>
