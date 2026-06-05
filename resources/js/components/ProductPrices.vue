<template>
  <div>
    <slot name="actions"
          :sortFunc="sortFunc"
          :intSortField="intSortField"
          :timeDifferenceCalculator="timeDifferenceCalculator"
          :reformatNumericText="reformatNumericText"
          :reportPrice="reportPrice"
          :editPrice="editPrice"
          :suspend="suspend"
    ></slot>


    <!--  <div :id="`${type}-sellers`" ref="test" v-if="prices.length" class="bg-white rounded mb-3 product-prices">-->
    <!--    <div class="scroll-anchor">-->
    <!--      <span :id="type + 'PricesAnchor'" class="anchor-point"></span>-->
    <!--    </div>-->
    <!--    <div class="product-prices-header p-3">-->
    <!--      <div class="row">-->
    <!--        <div class="col-xx-7 col-el-7 col-xl-7 col-lg-6 col-md-12 col-12">-->
    <!--          <h2 class="product-box-title" :id="type + 'Prices'">-->
    <!--            <i class="it it-store mr-1 text-danger"></i>-->
    <!--            <template v-if="type === 'online'">-->
    <!--              فروشگاه های اینترنتی-->
    <!--            </template>-->
    <!--            <template v-else>-->
    <!--              فروشگاه های فیزیکی-->
    <!--            </template>-->
    <!--            <span class="text-secondary"> {{ productName }}</span>-->
    <!--          </h2>-->
    <!--        </div>-->
    <!--        <div class="product-box-sorting col-xx-5 col-el-5 clo-xl-5 col-lg-6 col-md-12 col-12">-->
    <!--          <div>-->
    <!--            <label>مرتب سازی:</label>-->
    <!--            <button-->
    <!--                :class="['btn btn-sm', (sort_field === 'updated_timestamp') ? 'btn-primary' : 'btn-outline-primary']"-->
    <!--                @click.prevent="sortFunc('updated_timestamp', 'desc')">آخرین بروزرسانی-->
    <!--            </button>-->
    <!--            <button-->
    <!--                :class="['btn btn-sm', (sort_field === 'amount' && direction === 'asc') ? 'btn-primary' : 'btn-outline-primary']"-->
    <!--                @click.prevent="sortFunc('amount', 'asc')">ارزان ترین-->
    <!--            </button>-->
    <!--            <button-->
    <!--                :class="['btn btn-sm but-expensive', (sort_field === 'amount' && direction === 'desc') ? 'btn-primary' : 'btn-outline-primary']"-->
    <!--                @click.prevent="sortFunc('amount', 'desc')">گران ترین-->
    <!--            </button>-->
    <!--            <button-->
    <!--                :class="['btn btn-sm', (sort_field === 'verified') ? 'btn-primary' : 'btn-outline-primary']"-->
    <!--                @click.prevent="sortFunc('verified', 'desc')">احراز هویت شده-->
    <!--            </button>-->
    <!--          </div>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--    <template v-for="(price,index) in prices">-->
    <!--      <div class="product-price">-->
    <!--        <div v-if="isDesktop" class="row no-gutters">-->
    <!--          <div class="col-xx-9 col-el-9 col-xl-9 col-lg-9 col-md-12 col-12 p-3">-->
    <!--            <div class="w-100 row">-->
    <!--              <div class="col-lg-6 text-lg product-price-store-name d-flex">-->
    <!--                <a :href="price.store_link" target="_blank" class="text-black">-->
    <!--                  {{ price.store }}-->
    <!--                </a>-->
    <!--                <div class="product-location-box text-truncate d-flex align-items-center">-->
    <!--                  <i class="it it-location"></i>-->
    <!--                  <span class="text-secondary ml-1">-->
    <!--                                        {{ price.city }}-->
    <!--                                    </span>-->
    <!--                </div>-->
    <!--                <button class="btn btn-sm mobile-btn-report  ml-1"-->
    <!--                        @click.prevent="$root.reportPrice(price.id, canReport)">-->
    <!--                  <i class="it it-flag"></i>-->
    <!--                  &nbsp;-->
    <!--                  گزارش-->
    <!--                </button>-->
    <!--              </div>-->
    <!--              <div class="col-lg-6">-->
    <!--                <div class="mt-2 change-price-time price-time-alert text-left">-->
    <!--                  <span v-if="price.valid_status === 'expired' || price.valid_status === 'expiring'"-->
    <!--                        class="it mr-1 it-alert"></span>-->
    <!--                  <template v-if="price.valid_status === 'expired'">-->
    <!--                    از بروزرسانی قیمت این فروشگاه بیشتر از 30 روز گذشته است.-->
    <!--                  </template>-->
    <!--                  <template v-else-if="price.valid_status === 'expiring'">-->
    <!--                    قیمت یا موجودی این فروشنده ممکن است به‌روز نباشد.-->
    <!--                  </template>-->
    <!--                </div>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="w-100 row">-->
    <!--              <div class="col-lg-6">-->
    <!--                <div-->
    <!--                    class="w-100 d-flex justify-content-start align-items-center text-secondary desktop-price-marked-container">-->
    <!--                  <div class="experience-box num-fa"-->
    <!--                       v-html="reformatNumericText(price.seller_registered_at)">-->
    <!--                  </div>-->
    <!--                  <div class="d-flex justify-content-start align-items-end">-->
    <!--                    &nbsp;-->
    <!--                    <div class="verified-box" v-if="price.verified">-->
    <!--                      <i class="it it-verified text-primary" title="احراز هویت شده"></i>-->
    <!--                      احراز هویت شده-->
    <!--                    </div>-->
    <!--                  </div>-->
    <!--                </div>-->
    <!--              </div>-->
    <!--              <div class="col-lg-6">-->


    <!--              </div>-->

    <!--            </div>-->
    <!--            <div class="w-100 row product-price-store-details">-->
    <!--              <div class="col-xx-6">-->
    <!--                <div class="text-secondary" style="line-height: 50px">-->
    <!--                  <div class="guaranty-description-box guaranty-box">{{ price.description }}</div>-->
    <!--                </div>-->
    <!--              </div>-->
    <!--              <div class="col-xx-6 d-flex guaranty-box justify-content-start align-items-center">-->
    <!--                <template v-if="price.guaranty_duration">-->
    <!--                  {{ price.guaranty_duration }} ماه گارانتی-->
    <!--                  {{ price.guaranty }}-->
    <!--                </template>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--          </div>-->
    <!--          <div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-6 col-12 p-3"-->
    <!--               style="display: flex;flex-direction: column;justify-content: space-between">-->
    <!--            <div class="num-fa text-right product-store-price-amount">-->
    <!--              <template v-if="price.valid_status === 'expired'">-->
    <!--                <div class="num-fa text-right product-store-price-amount">-->
    <!--                  ناموجود-->
    <!--                  (-->
    <!--                  <span style="color: lightgrey">-->
    <!--                <span class="text-el font-weight-bold">{{ price.amount.toLocaleString() }}</span>-->
    <!--                <span class="ml-1">تومان</span>-->
    <!--                </span>-->
    <!--                  )-->
    <!--                </div>-->
    <!--              </template>-->
    <!--              <template v-else>-->
    <!--                <span class="text-el font-weight-bold">{{ price.amount.toLocaleString() }}</span>-->
    <!--                <span class="ml-1">تومان</span>-->
    <!--              </template>-->
    <!--            </div>-->
    <!--            <div class="d-flex justify-content-end align-items-center product-store-price-details">-->
    <!--              <button v-if="canEdit" class="btn btn-sm but-edit" @click.prevent="editPrice(price)">-->
    <!--                <i class="it it-pencil" title="ویرایش"></i>-->
    <!--              </button>-->
    <!--              <button v-if="canSuspend" class="btn btn-sm but-suspend"-->
    <!--                      @click.prevent="suspend(price.id, price.store, productName)">-->
    <!--                <i class="it it-remove_circle_outline" title="تعلیق"></i>-->
    <!--              </button>-->
    <!--              <div class="d-flex justify-content-end align-items-end">-->
    <!--                <div class="change-price-time">-->
    <!--                  <div>-->
    <!--                    تغییر قیمت:-->
    <!--                  </div>-->
    <!--                  <div>-->
    <!--                    <i class="it it-clock mr-1"> </i>-->
    <!--                    <span class="num-fa" :class="price.valid_status ? '' :'product-price-not-updated' ">-->
    <!--                      {{ timeDifferenceCalculator(price.main_updated_at, realTime) }}-->
    <!--                    </span>-->
    <!--                  </div>-->
    <!--                </div>-->
    <!--                <a-->
    <!--                    :href="price.buy_link"-->
    <!--                    :class="['btn m-0 btn-outline-primary', (type === 'online' ? 'btn-blue' : 'btn-green')]"-->
    <!--                    target="_blank" :rel="price.bot ? 'nofollow noopener' : ''"-->
    <!--                    :title="(type === 'online' ? 'مشاهده پیشنهاد' : 'تماس با فروشگاه') + ' ' + price.store">-->
    <!--                  <template v-if="type === 'online'">مشاهده پیشنهاد</template>-->
    <!--                  <template v-else>اطلاعات فروشگاه</template>-->
    <!--                </a>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--          </div>-->
    <!--        </div>-->
    <!--        <div v-else>-->
    <!--          <div class="mobile-price-box d-flex flex-column justify-content-between align-items-center">-->
    <!--            <div class="section-1 w-100 mt-3">-->
    <!--              <div class="text-lg product-price-store-name d-flex w-100 position-relative">-->
    <!--                <a :href="price.store_link" target="_blank" class="text-black">-->
    <!--                  {{ price.store }}-->
    <!--                </a>-->
    <!--                <button class="btn btn-sm mobile-btn-report position-absolute"-->
    <!--                        @click.prevent="$root.reportPrice(price.id, canReport)">-->
    <!--                  <i class="it it-flag"></i>-->
    <!--                  &nbsp;-->
    <!--                  گزارش-->
    <!--                </button>-->
    <!--              </div>-->
    <!--              <div class="mobile-price-details-box">-->
    <!--                <div class="experience-box d-inline-block num-fa  m-2"-->
    <!--                     v-html="reformatNumericText(price.seller_registered_at)">-->
    <!--                </div>-->
    <!--                <div v-if="price.verified" class="verified-box d-inline-block m-2">-->
    <!--                  <i class="it it-verified text-primary" title="احراز هویت شده"></i>-->
    <!--                  احراز هویت شده-->
    <!--                </div>-->
    <!--                <div class="product-location-box  d-inline-flex align-items-center d-inline-block  m-2">-->
    <!--                  <i class="it it-location"></i>-->
    <!--                  <span class="text-secondary ml-1">-->
    <!--                    {{ price.city }}-->
    <!--                  </span>-->
    <!--                </div>-->
    <!--                <div-->
    <!--                    v-if="price.guaranty_duration"-->
    <!--                    class="d-inline-block text-secondary mobile-guaranty-box num-fa d-inline-flex align-items-center m-2"-->
    <!--                >-->
    <!--                  {{ price.guaranty_duration }}-->
    <!--                  {{ price.guaranty }}-->
    <!--                </div>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div v-if="price.description" class="section-4 w-100 text-center">-->
    <!--              {{ price.description }}-->
    <!--            </div>-->
    <!--            <div class="section-2 w-100 text-center" v-if="price.valid_status !== 'valid'">-->
    <!--              <div class="change-price-time price-time-alert text-center m-0">-->
    <!--                  <span v-if="price.valid_status === 'expired' || price.valid_status === 'expiring'"-->
    <!--                        class="it mr-1 it-alert"></span>-->
    <!--                <template v-if="price.valid_status === 'expired'">-->
    <!--                  از بروزرسانی قیمت این فروشگاه بیشتر از 30 روز گذشته است.-->
    <!--                </template>-->
    <!--                <template v-else-if="price.valid_status === 'expiring'">-->
    <!--                  قیمت یا موجودی این فروشنده ممکن است به‌روز نباشد.-->
    <!--                </template>-->
    <!--              </div>-->
    <!--            </div>-->
    <!--            <div class="section-3 w-100 text-center">-->
    <!--              <div class="num-fa text-center product-store-price-amount mobile-product-store-price-amount">-->
    <!--                <template v-if="price.valid_status === 'expired'">-->
    <!--                  ناموجود-->
    <!--                  (-->
    <!--                  <span style="color: lightgrey">-->
    <!--                <span class="text-el font-weight-bold">{{ price.amount.toLocaleString() }}</span>-->
    <!--                <span class="ml-1">تومان</span>-->
    <!--                </span>-->
    <!--                  )-->
    <!--                </template>-->
    <!--                <template v-else>-->
    <!--                  <span class="text-el font-weight-bold">{{ price.amount.toLocaleString() }}</span>-->
    <!--                  <span class="ml-1">تومان</span>-->
    <!--                </template>-->
    <!--              </div>-->
    <!--              <a-->
    <!--                  :href="price.buy_link"-->
    <!--                  :class="['btn mt-2 mb-1 btn-primary text-white', (type === 'online' ? 'btn-blue' : 'btn-green')]"-->
    <!--                  target="_blank" :rel="price.bot ? 'nofollow noopener' : ''"-->
    <!--                  :title="(type === 'online' ? 'مشاهده پیشنهاد' : 'تماس با فروشگاه') + ' ' + price.store">-->
    <!--                <template v-if="type === 'online'">مشاهده پیشنهاد</template>-->
    <!--                <template v-else>اطلاعات فروشگاه</template>-->
    <!--              </a>-->
    <!--              <div class="num-fa change-price-time m-auto d-flex align-items-center">-->
    <!--                تغییر قیمت:-->
    <!--                {{ timeDifferenceCalculator(price.main_updated_at, realTime) }}-->
    <!--              </div>-->
    <!--            </div>-->
    <!--          </div>-->
    <!--        </div>-->
    <!--      </div>-->
    <!--      <div v-if="index + 1 < prices.length" class="line-box"></div>-->
    <!--    </template>-->
    <!--  </div>-->
  </div>
</template>
<script>
import SuspendPrice from "./SuspendPrice";
import TimeDifferenceCalculatorMixin from "@/js/components/common/TimeDifferenceCalculatorMixin";

export default {
  mixins: [TimeDifferenceCalculatorMixin],
  name: "product-prices",
  components: {SuspendPrice},
  data() {
    return {
      intSortField: '',
      loaded: false,
    };
  },
  props: {
    sortField: {
      type: String,
    },
    realTime: {
      type: [String, Boolean],
      default() {
        return false
      }
    },
    canSuspend: {
      type: Boolean,
      default() {
        false;
      }
    },
    canEdit: {
      type: Boolean,
      default() {
        false;
      }
    },
  },
  methods: {
    reportPrice(id, canReport) {
      this.$root.reportPrice(id, canReport);
    },
    reformatNumericText(txt) {
      let str = '';
      txt.split(' ').forEach((v) => {
        isNaN(v) ? str = str + ' ' + v : str = str + ' ' + `<span class="red-color">${v}</span>`
      })
      return str;
    },
    timeDifferenceCalculator(f, t) {
      return this.parseDates(f, t, 2, ['ثانیه']);
    },
    fetch() {
      this.loaded = true;
    },
    sortFunc(type, attribute, order) {
      this.intSortField = `${type}-${attribute}-${order}`;
      const products = Array.from(document.querySelectorAll(`.${type}-product-price`));
      products.sort((a, b) => {
        let aValue = a.getAttribute(attribute);
        let bValue = b.getAttribute(attribute);
        if (attribute === 'data-amount') {
          aValue = parseFloat(aValue);
          bValue = parseFloat(bValue);
          return (order === 'asc' ? aValue - bValue : bValue - aValue);
        } else if (attribute === 'data-updated-timestamp') {
          aValue = parseInt(aValue, 10);
          bValue = parseInt(bValue, 10);
          console.log(aValue)
          return (order === 'asc' ? aValue - bValue : bValue - aValue);
        } else if (attribute === 'data-verified') {
          aValue = parseInt(aValue, 10);
          bValue = parseInt(bValue, 10);
          return (order === 'asc' ? aValue - bValue : bValue - aValue);
        }
      });
      const container = document.querySelector(`#${type}-product-prices`);
      container.innerHTML = '';
      products.forEach((product, index) => {
        container.appendChild(product);
        if (index < products.length - 1) {
          const lineBox = document.createElement('div');
          lineBox.className = 'line-box';
          container.appendChild(lineBox);
        }
      });
    },
    sort(sort_field, direction) {
      // this.sort_field = sort_field;
      // this.direction = direction;
      // direction = direction || 'asc';
      // if (direction === 'asc') {
      //     this.$root[this.type + '_prices'].sort((a, b) => (a[sort_field] > b[sort_field]) ? 1 : ((b[sort_field] > a[sort_field]) ? -1 : 0));
      // } else {
      //     this.$root[this.type + '_prices'].sort((a, b) => (a[sort_field] < b[sort_field]) ? 1 : ((b[sort_field] < a[sort_field]) ? -1 : 0));
      // }
    },
    suspend(id, store, product, callback) {
      let self = this;

      $('#suspendPriceModal').on('show.bs.modal', function (e) {
        self.$root.suspendPrice.refresh(id, store, product);
      }).on('hidden.bs.modal', function (e) {
        //
      }).modal();
    },
    editPrice(price) {
      let self = this;

      let btnSave = '<button class="btn btn-primary btn-lg" id="save"><i class="fa fa-save"></i> ذخیره</button>';
      let btnRemove = '<button class="btn btn-danger btn-lg mr-1" id="remove"><i class="fa fa-trash"></i> حذف</button>';
      let btnCancel = '<button class="btn btn-secondary btn-lg mr-1" id="cancel">انصراف</button>';

      self.$swal({
        title: 'قیمت گذاری کالا',
        text: 'قیمت را به تومان وارد کنید.',
        input: 'number',
        inputValue: price.amount,
        showConfirmButton: false,
        footer: btnSave + btnRemove + btnCancel,
        didOpen: () => {
          const content = self.$swal.getFooter();
          const $ = content.querySelector.bind(content);

          const save = $('#save');
          const remove = $('#remove');
          const cancel = $('#cancel');

          save.addEventListener('click', (e) => {
            let items = [{
              id: price.id,
              amount: self.$swal.getInput().value,
            }];
            axios['post'](self.$root.siteUrl + 'admin/prices/b-update', {items: items})
                .then(function (response) {
                  self.$root.toastr.success(response.data.success);
                  self.$swal.close();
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
          });

          remove.addEventListener('click', () => {
            axios['delete'](self.$root.siteUrl + 'admin/prices/' + price.id)
                .then(function (response) {
                  self.$root.toastr.success(response.data.success);
                  self.$swal.close();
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
          });

          cancel.addEventListener('click', () => {
            self.$swal.close();
          });
        },
      });
    }
  },
  mounted() {
    this.intSortField = this.sortField;
    console.log(this.sortField)
  }
}
</script>
<style lang="scss" scoped>
.desktop-price-marked-container {
  height: 50px;
}

.mobile-price-box {
  .section-1 {
    height: max-content;
  }

  .section-2 {
    height: 80px;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .section-3 {
    height: 120px;
  }

  .section-4 {
    height: 80px;
    display: flex;
    justify-content: center;
    align-items: center;
  }
}

.mobile-price-details-box {
  margin: 0 -10px;
}

.mobile-guaranty-box {
  width: max-content;
  font-size: 12px;
  height: 30px;
  border-radius: 5px;
  //border: solid 1px #f5f5f5;
  font-weight: 500;
  background-color: #f1f1f1;
  padding: 2px 5px 2px 5px;
}

.mobile-btn-report {
  left: 0;
  margin: 0;
  width: max-content;
  height: 30px;
  border-radius: 5px;
  border: solid 1px #f1f1f1;
  background-color: #fff;
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 12px;

  .it-flag {
    color: #c8041c;
  }
}

.line-box {
  width: 96%;
}

@media (min-width: 992px) {
  .line-box {
    width: 98%;
  }
}


.guaranty-box {
  font-size: 12px;
  font-weight: 500;
  color: #585858;
}

.guaranty-description-box {
  min-height: 30px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.align-items-end {
  align-items: end !important;
}

.but-report {
  height: 25px;
}

.product-price {
  line-height: unset;
}

.product-price-store-name, .product-store-price-amount, .product-price-store-details, .product-store-price-details {
  height: 40px;
}

.product-store-price-amount {
  white-space: nowrap;
}

.mobile-product-store-price-amount {
  height: max-content;
}

.product-store-price-details {
  margin-top: 15px;
}

.mobile-price-box {
  min-height: 320px;
  height: max-content;
  padding: 5px 15px;
}

//********************************
.change-price-time {
  width: max-content;
  height: 38px;
  font-size: 12px;
  font-weight: 500;
  line-height: 1.67;
  text-align: center;
  color: #585858;
  margin-left: 20px;
}

.price-time-alert {
  color: #c8041c;
  height: 20px;
  line-height: 20px
}

.product-location-box {
  width: max-content;
  height: 30px;
  padding: 2px 5px 2px 5px;
  border-radius: 5px;
  //border: solid 1px #f1f1f1;
  background-color: #f1f1f1;
  font-size: 12px;
  font-weight: 500;
  line-height: 1.5;
  text-align: center;
  color: #585858;
  margin-right: 5px;
}

.verified-box {
  width: max-content;
  height: 30px;
  border-radius: 5px;
  //border: solid 1px #f1f1f1;
  background-color: rgba(0, 123, 255, 5%) !important;
  font-size: 14px;
  line-height: 1.5;
  letter-spacing: normal;
  text-align: center;
  color: #373737;
  padding: 0 13px;
}

.experience-box {
  width: max-content;
  height: 30px;
  padding: 4px 13px;
  border-radius: 5px;
  background-color: #ebfef0;
  font-size: 14px;
  font-weight: 500;
  line-height: 1.55;
  letter-spacing: normal;
  text-align: center;
  color: #585858;
}

.product-prices-header {
  box-shadow: 0 5px 15px 0 rgba(0, 0, 0, 0.1);
}

.product-prices-header .btn-primary {
  border-color: #c8041c;
  background-color: #c8041c;
}

.product-box-sorting {
  button {
    height: 35px;
    border-radius: 5px;
  }
}

.product-prices-header .btn-outline-primary {
  border-color: #bababa;
  background-color: #ffffff;
  color: #666666;
}

.product-prices-header .btn-primary:hover, .product-prices-header .btn-outline-primary:hover {
  border-color: #c8041c;
  background-color: #c8041c;
  color: #ffffff;
}

.btn-primary:focus, .btn-primary.focus {
  color: #fff;
  background-color: #c8041c;
  border: unset;
  box-shadow: unset;
}
</style>
<style>
.red-color {
  color: #c8041c;
}
</style>