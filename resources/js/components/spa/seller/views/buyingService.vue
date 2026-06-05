<template>
  <div class="buying-service">
    <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'خرید سرویس'">
      <template slot="side">
        <a href="basket" class="btn btn-outline-danger position-relative">
          <span class="badge badge-danger badge-pill badge-sm badge-right-corner">{{
            this.$store.state.seller_orders.length }}</span>
          <span class="mr-1">
            <i class="it it-bag"></i>
          </span>
          <span>سبد خرید</span>
        </a>
      </template>
    </panel-header>
    <div class="pt-3">
      <div class="main-service-div">
        <template v-if="services.length">
          <div class="row m-2 mt-4" v-for="(service, serviceKey) in services">
            <div class="price-content-box m-2 w-100">
              <span class="header-text-size title-class">{{ service.title }}</span>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6" v-for="box in service.items">
              {{box.card_background}}
              <div class=" mt-3 mb-3 price-box"
                   :style="`background: ${box.card_background ?? service.card_background ?? '#f8f8f8'};border-color: ${box.card_border_color ?? service.card_border_color ?? ''}`">
                <div class="price-content-box text-center">
                  {{ box.title }}
                </div>
                <div class="const-height">
                  <div v-if="box.show_amount">
                    <div class="price-content-box price-content-box-flex">
                      <span class="text-gray">مدت</span>
                      <span>
                      {{ box.days_count }}
                      روز
                    </span>
                    </div>
                    <div class="price-content-box price-content-box-flex">
                      <span class="text-gray">تعداد</span>
                      <span v-if="box.prices_count <= 1000">
                      {{ box.prices_count }}
                      عدد
                    </span>
                      <span v-else>
                      نامحدود
                    </span>
                    </div>

                    <div class="price-amount-box mt-4">
                      {{ box.price ? box.price.toLocaleString() : 0 }}
                      <span class="pr-1">
                      تومان
                    </span>
                    </div>
                  </div>
                  <div v-else-if="!box.show_amount && box.price === 0" class="price-content-box mt-4 p-1">
                    <div class="input-group w-100 m-0">
                      <input type="text" class="form-control border-0 mr-1 num-fa form-input font-lg"
                             placeholder="10,000,000" autocomplete="off" dir="ltr" v-model="amount">
                      <hr class="vertical-divider">
                      <div class="input-group-append">
                      <span class="p-1 text-gray custom-font-sm">
                        تومان
                      </span>
                      </div>
                    </div>
                  </div>
                  <div v-else class="h-100 position-relative">
                    <div class="price-content-box mt-4 price-content-box-flex">
                      <span class="text-gray font-sm">تماس بگیرید</span>
                      <span style="direction: ltr">
                      021-43000031
                    </span>
                    </div>

                    <div v-if="box.price" class="price-amount-box mt-4 position-absolute w-100" style="bottom: 0">
                      {{ box.price ? box.price.toLocaleString() : 0 }}
                      <span class="pr-1">
                      تومان
                    </span>
                    </div>
                  </div>
                </div>
                <div class="price-amount-box mt-2">
                  <div class="btn-ripple pricing-btn-box" :style="`
                      background: ${box.status === 's' ? '#dfdfdf' : '#ffffff'};
                      color: ${box.status === 's' ? '#999999' : (box.card_button_color ?? service.card_button_color ?? '#000000')}
                    `" @click="box.status !== 's' ? onPayment(service.id, box.id, box.type) : ''" v-wave>

                    {{ box.price === 0 ? `پرداخت` : `انتخاب سرویس ${translateType(box.service.type)}` }}

                  </div>
                </div>
              </div>

              <!--            <div v-if="box.description.length"-->
              <!--                 :data-toggle="`collapse${box.id}`"-->
              <!--                 :data-target="`#collapse${box.id}`"-->
              <!--                 aria-expanded="false"-->
              <!--                 :aria-controls="`collapse${box.id}`"-->
              <!--            >-->
              <!--              توضیحات-->
              <!--            </div>-->

            </div>
            <div v-if="service.options && service.options.length" class="accordion dsc w-100">
              <div class="shadow-sm mb-3 rounded">
                <div :id="`option${service.id}`" class="description-div">
                  <button class="btn btn-lg btn-block text-left" type="button" data-toggle="collapse"
                          :data-target="`#collapse-${service.id}`" :aria-controls="`collapse-${service.id}`">
                  <span>
                    <span class="font-sm font-weight-bold">توضیحات</span>
                    <!--                        <i class="fa float-right fa-minus"></i>-->
                  </span>


                  </button>
                </div>

                <div :id="`collapse-${service.id}`" class="description-collapse "
                     :aria-labelledby="`option${service.id}`">
                  <div>
                    <div v-for="(option) in service.options">
                      <div class="collapse-option">

                        <span v-if="option.title" class="border-right pr-2 pl-0">{{ option.title }}</span>
                        <span v-else class="green-color"> <i :class="'fa fa-lg ' + option.icon"></i></span>
                        <div class="pl-2 pr-0">{{ option.description }}</div>
                      </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div v-if="serviceKey < services.length - 1" role="separator" class="divider"></div>
          </div>
        </template>
        <div v-else class="alert alert-primary mt-4 text-center">
          سرویس پیدا نشد!
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import panelHeader from "../components/panelHeader";
import axios from "axios";
export default {
  name: "buying-service",
  data() {
    return {
      services: [],
      amount: ''
    }
  },
  components: {
    panelHeader
  },
  methods: {
    async onPayment(serviceId = null, itemId = null, type = null) {
      if (type === 'input' && [0, ''].includes(this.amount)) {
        this.$root.toastr.error('مبلغ مورد نظر را وارد کنید!')
      } else {
        if (type !== 'input') {
          const serviceSelected = this.services.filter(s => s.id === serviceId)
          if (serviceSelected.length) {
            const itemSelected = serviceSelected[0].items.filter(i => i.id === itemId)
            if (itemSelected.length) {
              const existsOrder = this.$store.state.seller_orders.filter(o => o.id === itemSelected[0].id)
              if (!existsOrder.length) {
                this.$store.state.seller_orders.push(itemSelected[0])
                localStorage.setItem('seller_orders', JSON.stringify(this.$store.state.seller_orders))
                this.$root.toastr.success('سرویس مورد نظر با موفقیت به سبد خرید شما اضافه شد.');
              } else {
                this.$root.toastr.error('سرویس مورد نظر در سبد خرید شما وجود دارد. برای پرداخت و فعال سازی روی دگمه سبد خرید کلیک کنید.');
              }
            }
          }
        } else {
          this.$store.state.seller_orders.push({ title: "مبلغ", price: parseInt(this.amount) })
          localStorage.setItem('seller_orders', JSON.stringify(this.$store.state.seller_orders))
          this.$root.toastr.success('مبلغ مورد نظر با موفقیت به سبد خرید شما اضافه شد.');
        }
      }



    },
    async getPageData() {
      try {
        this.$root.$data.generalLoadingMode = true;
        let response = await axios.get('get-seller-membership-services');
        this.services = Object.values(response.data.services);
        this.banks_accounts = response.data.banks_accounts;
        this.$root.$data.generalLoadingMode = false;
      } catch (e) {
        this.$root.checkAuthorized(e);
      }

    },
    translateType(type) {
      switch (type) {
        case 'panel':
          return 'پنل'
          break;
        case 'banner':
          return 'بنر'
          break;  
        case 'ittakhfif':
          return 'آی تی تخفیف'
          break;          
        case 'slider':
          return 'اسلایدر'           
      }
    }
  },
  mounted() {
    this.getPageData();
  },
  props: {
    currentRouteData: {
      type: Object,
      default() {
        return null;
      },
    },
  },
}
</script>

<style lang="scss" scoped>
.main-service-div {
  height: 700px;
  overflow-y: auto;
}

.main-service-div::-webkit-scrollbar {
  padding: 0.5rem;
  width: 5px;
  background-color: #F5F5F5;
}


.main-service-div::-webkit-scrollbar-track {
  box-shadow: inset 0 0 3px #8A8A8A;
  border-radius: 10px;
}

.main-service-div::-webkit-scrollbar-thumb {
  background-color: #8A8A8A;
  outline: 1px solid slategrey;
  border-radius: 10px;
}

.collapse-option {
  height: max-content;
  display: flex;
  line-height: 20px;
  margin-bottom: 1rem;
}

.description-collapse {
  padding: 1rem;
  border-bottom-left-radius: 10px;
  border-bottom-right-radius: 10px;
}

.description-div {
  background: #DFDFDF;
  border-top-left-radius: 10px;
  border-top-right-radius: 10px;
}

.title-class {
  text-align: center;
  margin: auto;
  padding: 0.5rem;
  width: 320px;
  display: block;
  background: #373737;
  color: white;
  border-radius: 8px;
}

.custom-font-sm {
  font-size: 0.8rem;
  line-height: 35px;
}

.font-lg {
  font-size: 1.2rem;
}

.min-width-100 {
  min-width: 100px;
}

.payment-box {
  border: 1px solid #e5e5e5;
  display: flex;
  justify-content: space-between;
  padding: 0.25rem;
  border-radius: 8px;
  margin-bottom: 0.5rem;
  cursor: pointer;
}

.payment-box:hover {
  background: #f8f8f8;
}

.payment-box.active {
  border-color: #000000;
}

.discount-button {
  cursor: pointer;
  font-weight: bold;
  padding: 0.5rem 1rem;
}

.discount-button:hover {
  background: #f8f8f8;
}

.vertical-divider {
  height: 25px;
  width: 1px;
  margin: 0.5rem;
  background: #f2f2f2;
}

.text-red {
  color: red;
}

.text-blue {
  color: #1a73e8;
}

.font-sm {
  font-size: 15px;
  font-weight: normal;
  color: #000000;
}

.this-modal-title {
  margin: auto;
}

.this-close {
  margin: 0 0.5rem;
  padding: 0;
}

.it-cancel:before {
  color: #000000;
}

.modal-header {
  text-align: right;
}

.margin-left-auto {
  margin-left: auto;
}

.text-gray {
  color: grey;
}

.const-height {
  height: 160px;
}

.header-text-size {
  font-size: 1rem;
  font-weight: bold;
}

.divider {
  width: 100%;
  height: 1px;
  margin: 0;
  border: solid 1px #f5f5f5;

}

.bg-grey {
  background-color: #f8f8f8;
}

.price-box {
  margin: auto;
  max-width: 308px;
  width: 100%;
  padding: 16px;
  border-radius: 20px;
  box-shadow: 0 3px 10px 0 rgba(0, 0, 0, 0.05);
  border: solid 2px #f1f1f1;

  .pricing-btn-box {
    cursor: pointer;
    margin: auto;
    text-align: center;
    font-size: 16px;
    font-weight: bold;
    font-stretch: normal;
    font-style: normal;
    letter-spacing: -0.48px;
    color: #fff;
    max-width: 150px;
    width: 100%;
    height: 34px;
    line-height: 34px;
    border-radius: 10px;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.16);
    background-color: #1a73e8;
  }

  .price-title-box {
    padding: 10px 0;
    font-size: 17px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.78;
    text-align: center;
    letter-spacing: -0.51px;
  }

  .price-content-box {
    border-radius: 5px;
    margin-bottom: 0.5rem;
    background: #fff;
    padding: 0.5rem;
    font-size: 16px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.78;
    letter-spacing: normal;
  }

  .price-content-box-flex {
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .price-amount-box {
    text-align: center;
    font-size: 21px;
    font-weight: 500;
    line-height: 2;
    justify-content: center;
    padding: 0;

    span {
      font-size: 20px;
    }
  }
}

.price-input-box {
  width: 100%;
  padding: 38px 0 !important;
}

.gray-color {
  color: #585858;
  border-bottom: 1px solid #585858;
}

.red-color {
  color: #ce1d24;
  text-align: center;
}

@media(max-width: 991px) {
  .price-input-box {
    padding: 21px 0 0 0 !important
  }

  .service-details-container {
    padding-top: 0px;
    display: flex;
    justify-content: space-between;
  }
}
</style>
