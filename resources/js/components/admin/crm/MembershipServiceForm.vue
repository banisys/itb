<template>
    <modal
            id="admin-crm-membership-service-form-modal"
            :title="store ? store.store_name : ''"
            z-index="1060"
            css-class="shadow"
            position="modal-dialog-centered"
            @confirm="confirm"
            @show="refresh"
    >
        <div class="form-row">
            <!-- type -->
            <div class="form-group col-12">
                <label for="type"><strong>نوع قرارداد<span class="text-danger"> *</span></strong></label>
                <select v-model="type" id="type" class="form-control">
                    <option value="new">جدید</option>
                    <option value="renew">تمدیدی</option>
                </select>
            </div>

            <!-- amount -->
            <div class="form-group col-12">
                <label for="amount"><strong>مبلغ قرارداد<span class="text-danger"> *</span></strong></label>
                <my-money-input-new class="form-control" v-model="amount" id="amount"></my-money-input-new>
            </div>

            <!-- start_at -->
            <div class="form-group col-12">
                <label for="start_at"><strong>تاریخ شروع<span class="text-danger"> *</span></strong></label>
                <date-picker v-model="start_at" type="datetime" id="start_at"
                             input-class="form-control en" :jumpMinute="5" round-minute></date-picker>
            </div>

            <!-- end_at -->
            <div class="form-group col-12">
                <label for="end_at"><strong>تاریخ پایان<span class="text-danger"> *</span></strong></label>
                <div class="form-row">
                    <div class="col-3">
                        <input class="form-control" type="number" min="0" @keydown.enter.prevent="calculateEndAt" v-model="days">
                    </div>
                    <div class="col-1 text-center">
                        <button class="btn btn-sm btn-secondary" style="margin-top:5px;" @click.prevent="calculateEndAt">
                            <i class="fa fa-chevron-left fa-lg"></i>
                        </button>
                    </div>
                    <div class="col-8">
                        <date-picker v-model="end_at" type="datetime" id="end_at"
                                     input-class="form-control en" :jumpMinute="5" round-minute></date-picker>
                    </div>
                </div>
            </div>

            <!-- prices_count -->
            <div class="form-group col-12">
                <label for="prices_count"><strong>تعداد کالا<span class="text-danger"> *</span></strong></label>
                <input min="0" placeholder="تعداد کالا" id="prices_count" type="number" v-model="prices_count" class="form-control">
            </div>
        </div>
    </modal>
</template>

<script>
    import Vue from 'vue'
    import VueJalaliMoment from "vue-jalali-moment";
    import Modal from "../../Modal";
    import SellerPricesEdit from "../../seller/prices/Edit";
    import MyMoneyInputNew from "../../MyMoneyInputNew";

    Vue.use(VueJalaliMoment);

    export default {
        name: 'admin-crm-membership-service-form',
        components: {
            MyMoneyInputNew,
            SellerPricesEdit,
            Modal,
            datePicker: () => import('vue-persian-datetime-picker'),
        },
        data() {
            let self = this;

            return {
                type: '',
                start_at: '',
                end_at: '',
                prices_count: '300',
                days: '10',
                amount: '',
            };
        },
        props: {
            'service': {
                required: true,
            },
            'store': {
                required: true,
            },
            'services': {
                type: Array,
                default() {
                    return [];
                }
            }
        },
        computed: {},
        watch: {
            start_at(val) {
                if (this.start_at && this.days) {
                    this.calculateEndAt();
                }
            },
            /*amount(val) {
                if (!val) {
                    //this.amount = '';
                } else {
                    Vue.nextTick(() => this.amount = val.amount);
                }
            },*/
        },
        methods: {
            confirm(callback) {
                let self = this;

                if (self.service) {
                    // exist
                    axios['put'](self.$root.siteUrl + 'admin/membership-services/' + self.service.id,
                        {
                            type: self.type,
                            start_at: self.start_at,
                            end_at: self.end_at,
                            prices_count: self.prices_count,
                            user_id: self.store.user_id,
                            amount: self.amount,
                        })
                        .then(function (response) {
                            self.$emit('callback');
                            self.$root.toastr.success(response.data.message);
                            if (callback) {
                                callback();
                            }
                        })
                        .catch(function (error) {
                            if (error.response) {
                                if (error.response.data && error.response.data.message) {
                                    self.$root.toastr.error(error.response.data.message);
                                } else {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            }
                        });
                } else {
                    // new
                    axios['post'](self.$root.siteUrl + 'admin/membership-services',
                        {
                            type: self.type,
                            start_at: self.start_at,
                            end_at: self.end_at,
                            prices_count: self.prices_count,
                            user_id: self.store.user_id,
                            amount: self.amount,
                        })
                        .then(function (response) {
                            self.$emit('callback');
                            self.$root.toastr.success(response.data.message);
                            if (callback) {
                                callback();
                            }
                        })
                        .catch(function (error) {
                            if (error.response) {
                                if (error.response.data && error.response.data.message) {
                                    self.$root.toastr.error(error.response.data.message);
                                } else {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            }
                        });
                }
            },
            calculateEndAt() {
                let self = this;

                let start_at = self.start_at;
                if (self.service) {
                    start_at = self.end_at;
                }

                axios['post'](self.$root.siteUrl + 'admin/calculate-end-at',
                    {start_at: start_at, days: self.days})
                    .then(function (response) {
                        self.end_at = response.data.end_at;
                    })
                    .catch(function (error) {
                        if (error.response) {
                            if (error.response.data && error.response.data.message) {
                                self.$root.toastr.error(error.response.data.message);
                            } else {
                                self.$root.toastr.error(error.response.statusText);
                            }
                        }
                    });
            },
            refresh() {
                let self = this;

                self.prices_count = '300';
                self.days = '10';

                if (self.service) {
                    self.days = '';
                    self.start_at = self.service.start_at.substr(0, 16);
                    self.prices_count = self.service.prices_count;
                    self.end_at = self.service.end_at.substr(0, 16);
                    self.type = self.service.type;
                    self.amount = self.service.amount;
                } else {
                    let now = new Date();
                    self.start_at = Vue.moment(now.getFullYear() + "/" + (now.getMonth() + 1) + "/" + now.getDate(),
                        'YYYY/M/D').locale('fa').format('YYYY/MM/DD') + ' ' + now.getHours() + ':' + now.getMinutes();
                    self.type = '';
                    self.getStartAt();


                    if (self.services.length > 0) {
                        self.type = 'renew';
                    } else {
                        self.type = 'new';
                    }
                }
            },
            getStartAt() {
                let self = this;

                axios['post'](self.$root.siteUrl + 'admin/crm/' + self.store.id + '/membership-service-get-start-at',
                    {start_at: self.start_at, days: self.days})
                    .then(function (response) {
                        self.start_at = response.data.start_at;
                    })
                    .catch(function (error) {

                    });
            }
        },
        mounted() {
            //window.F = this;
        }
    }
</script>
