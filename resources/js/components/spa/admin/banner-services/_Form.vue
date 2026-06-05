<template>
    <div class="card">
        <div class="card-body">
            <spa-admin-sellers-info v-if="store" :store="formData.store"></spa-admin-sellers-info>

            <my-tabs :tabs="tabs">

                <template slot="details">
                    <div class="form-row">
                        <!-- type -->
                        <div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                            <label for="type"><strong>نوع قرارداد <span class="text-danger">*</span></strong></label>
                            <select id="type" class="form-control" v-model="item.type">
                                <option></option>
                                <option value="new">جدید</option>
                                <option value="renew">تمدیدی</option>
                            </select>
                        </div>

                        <!-- duration -->
                        <div class="form-group col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12">
                            <label for="duration"><strong>مدت قرارداد (روز)</strong></label>
                            <input id="duration" class="form-control" disabled v-model="item.duration"/>
                        </div>

                        <!-- amount -->
                        <div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                            <label for="amount"><strong>مبلغ قرارداد (تومان) <span class="text-danger">*</span></strong></label>
                            <my-money-input id="amount" name="amount" class="form-control" @change="onChangeAmount"
                                            :value="item.amount.toString()"></my-money-input>
                        </div>
                    </div>

                  <!-- start_at and end_at charging -->
                  <div class="form-row" style="background: lightgrey;border: 1px solid lightgrey;border-radius: 5px">
                    <div  class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 p-2">
                      <date-start-end @change="onChangeDateStartEnd"
                                      start_title="start_at"
                                      end_title="end_at"
                                      :start_at="item.start_at"
                                      :end_at="item.end_at"
                                      :days="item.duration.toString()"
                      ></date-start-end>
                    </div>
                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 p-2">
                      <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                        <label><strong>تاریخ عقد قرارداد</strong></label>
                        <date-picker
                            v-model="item.service_date"
                            type="datetime"
                            input-class="form-control en text-center"
                        >
                        </date-picker>
                      </div>
                    </div>
                  </div>
                  <div v-if="item.id" class="form-row w-100">
                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 p-2">
                      <label><strong>وضعیت قرارداد</strong></label>
                      <div class="itb-radio-1">
                        <div v-for="s in statuses">
                          <input
                              v-model="item.status"
                              :id="s.key"
                              type="radio"
                              name="status"
                              :value="s.value"
                              :checked="item.status === s.value"
                          >
                          <label :for="s.key" :class="s.color">{{s.name}}</label>
                        </div>
                      </div>
                    </div>
                    <div v-if="item.status !== 'a'" class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 p-2">
                      <div class="form-group row m-0">
                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12 pr-0">
                          <label for="end_at">تاریخ <strong>{{statuses[item.status].short_name}}</strong> </label>
                          <date-picker
                              v-model="item.terminated_date"
                              type="datetime"
                              input-class="form-control en text-center"
                          >
                          </date-picker>
                        </div>
                        <div v-if="causes.length" class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                          <label for="terminate_cause_id">علت <strong>{{statuses[item.status].short_name}}</strong> </label>
                          <select id="terminate_cause_id" class="form-control" v-model="item.terminate_cause_id" >
                            <option v-for="cause in causes" :value="cause.id"> {{cause.title}}</option>
                          </select>
                        </div>
                        <div v-if="item.status !== 'a'" class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                          <label for="end_at">مبلغ <strong>{{statuses[item.status].short_name}}</strong> </label>
                          <input id="return_amount" class="form-control" v-model="item.return_amount"/>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div v-if="item.id" class="form-row w-100">
                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 p-2">
                      <label><strong>محاسبه در عملکرد کارشناس فروش</strong></label>
                      <div class="itb-radio-1">
                        <div v-for="c in calculate_statuses">
                          <input v-model="item.is_deduction_sales_expert"
                                 :id="c.key"
                                 type="radio"
                                 name="is_deduction_sales_expert"
                                 :value="c.value"
                                 :checked="item.is_deduction_sales_expert === c.value"
                          >
                          <label :for="c.key" :class="c.color">{{c.name}}</label>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-row">
                    <label class="d-block w-100"><strong>توضیحات</strong></label>
                    <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 ">
                      <textarea
                          rows="5"
                          style="resize: none;background: #f3f3f3"
                          class="form-control bg-gray-1"
                          placeholder="توضیحات تکمیلی قرارداد"
                          v-model="item.comment"
                      ></textarea>
                    </div>
                  </div>
                </template>

                <template slot="banners">
                    <template v-if="type === 'edit'">
                        <spa-admin-banner-services-banners-index :banner-service-id="item.id">
                        </spa-admin-banner-services-banners-index>
                    </template>
                    <template v-else>
                        <div class="alert alert-warning">برای افزودن بنر، ابتدا قرارداد را ذخیره کنید!</div>
                    </template>
                </template>

            </my-tabs>
        </div>
        <div class="card-footer">
            <div class="row no-gutters form-buttons">
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                    <button class="btn btn-primary" @click.prevent="save('apply')" :disabled="$root.loading">
                        <i class="fa fa-save"></i> ذخیره
                    </button>
                </div>
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                    <button class="btn btn-info" @click.prevent="save('save-close')" :disabled="$root.loading">
                        <i class="fa fa-save"></i> ذخیره و بستن
                    </button>
                </div>
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                    <button class="btn btn-danger" @click.prevent="cancel"><i class="fa fa-close"></i> انصراف</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import MyMoneyInput from "../../../MyMoneyInput";
    import DateStartEnd from "../../../DateStartEnd";
    import MyTabs from "../../../MyTabs";
    import SpaAdminBannerServicesBannersIndex from "./banners/_Index";
    import SpaAdminSellersInfo from "../sellers/_Info";
    import datePicker from 'vue-persian-datetime-picker';

    export default {
        name: 'spa-admin-banner-services-form',
        components: {SpaAdminSellersInfo, SpaAdminBannerServicesBannersIndex, MyTabs, MyMoneyInput, DateStartEnd,datePicker},
        data() {
            let self = this;

            return {
                calculate_statuses: {

                  0: {name: 'بلی', color: 'radio-green', value: '1',key: 'is_deduction_sales_expert-1'},
                  1: {name: 'خیر', color: 'radio-red', value: '0',key: 'is_deduction_sales_expert-0'},
                },
                statuses: {
                  a: {name: 'تایید شده',short_name: 'تایید', color: 'radio-green', value: 'a',key: 'status-a'},
                  t: {name: 'فسخ شده',short_name: 'فسخ', color: '', value: 't',key: 'status-t'},
                },
                item: {
                    type: '',
                    amount: 0,
                    duration: 0,
                    start_at: '',
                    end_at: '',
                    service_date: '',
                    terminated_date: '',
                    return_amount: '',
                    is_deduction_sales_expert: false,
                    comment: ''
                },
                tabs: [
                    {name: 'details', label: 'جزئیات', active: true},
                    {name: 'banners', label: 'بنرها', 'label-after': self.getModulesCountHtml()},
                ],
            };
        },
        props: {
            formData: {
                type: Object,
                default() {
                    return {};
                }
            },
            type: {
                type: String,
                default() {
                    return 'create';
                }
            },
            causes: {
              type: Array,
              default() {
                return [];
              }
            },
        },
        methods: {
            getModulesCountHtml() {
                let cnt = 0;
                if (this.formData.item) {
                    cnt = this.formData.item.modules_count;
                }
                return '<span class="badge badge-pill badge-danger">' + cnt + '</span>';
            },
            onChangeDateStartEnd(e) {
                this.item.start_at = e.start_at;
                this.item.end_at = e.end_at;
            },
            onChangeAmount(e) {
                this.item.amount = e.target.value;
            },
            save(save) {
                switch (this.type) {
                    case 'create':
                        this.store(save);
                        break;
                    case 'edit':
                        this.update(save);
                        break;
                }
            },
            store(save) {
                let self = this;

                self.$root.loading = true;
                axios.post('api/admin/banner-services/' + self.formData.store.id, self.item)
                    .then((response) => {
                        self.$root.loading = false;

                        switch (save) {
                            case 'apply':
                                self.$router.push({name: 'banner-services.edit', params: {id: response.data.item.id}});
                                break;
                            case 'save-close':
                                self.$router.push({name: 'banner-services.index', params: {store_id: response.data.item.user_id}});
                                break;
                        }

                        self.$root.toastr.success(response.data.message);
                    })
                    .catch((error) => {
                        self.$root.fireError(error);
                    });
            },
            update(save) {
                let self = this;

                self.$root.loading = true;
                axios.put('api/admin/banner-services/' + self.formData.item.id, self.item)
                    .then((response) => {
                        self.$root.loading = false;

                        switch (save) {
                            case 'apply':
                                // self.$router.push({name: 'banner-services.edit', params: {id: response.data.item.id}});
                                break;
                            case 'save-close':
                                self.$router.push({name: 'banner-services.index', params: {store_id: response.data.item.user_id}});
                                break;
                        }

                        self.$root.toastr.success(response.data.message);
                    })
                    .catch((error) => {
                        self.$root.fireError(error);
                    });
            },
            cancel() {
                this.$router.push({name: 'banner-services.index', params: {store_id: this.formData.store.id}});
            }
        },
        created() {
            //window.M = this;
            if (this.formData.item) {
                this.item = this.formData.item;
            }
        },
    }
</script>
