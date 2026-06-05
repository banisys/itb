<template>
  <div :class="[showMoreState === true ? 'my-expand' : 'my-collapse']">
    <h1 class="box-title mt-3">
      آی تی بازار | ذره بین مقایسه قیمت فروشگاه ها
    </h1>


    <template v-if="showableSellers.length">
      <div v-for="(seller, index) in showableSellers"
           :class="['shadow-sm', 'bg-white', 'rounded', 'seller-products', (index > 0 ? 'mt-4' : '')]">
        <div>
          <div class="border-bottom p-2">
            <div class="box-title m-0 pull-right">
              <a v-if="seller" :href="seller.link"
                 class="text-primary">
                <i class="it it-store"></i>
                {{ seller.store_name }}
              </a>
            </div>

            <div class="pull-left font-weight-bold pr-2 more-products">
              <a :href="seller.link_prices"
                 :title="'قیمت کالاهای ' + seller.store_name">
                محصولات بیشتر
                <i class="it it-arrow-left fa-sm"></i>
              </a>
            </div>

            <div class="pull-left text-sm text-secondary num-fa pr-2 box-info">
              <i class="it it-time text-primary"></i>
              {{ seller.updated_diff }}
            </div>

            <div class="pull-left text-sm text-secondary num-fa pr-2 box-info">
              <a v-if="seller.user && seller.user.city" :href="seller.user.city.link"
                 :title="'بازار موبایل و کامپیوتر ' + seller.user.city.name"
              >
                <i class="it it-location text-primary"></i>
                {{ seller.user.city.name }}
              </a>
            </div>

            <div class="clearfix"></div>
          </div>

          <div class="row no-gutters">
            <div v-for="price in seller.prices" class="col text-center pt-2 pr-2 pl-2 pb-4">
              <a v-if="price.product" :href="price.product.link" :title="price.product.name">
                <picture>
                  <source :srcset="makeSourceset(price.product.image, 'small_webp')" type="image/webp">
                  <source :srcset="makeSourceset(price.product.image, 'small')" type="image/jpg">

                  <img v-if="price.product.image" :src="price.product.image.url['small']"
                       loading="lazy"
                       :alt="price.product.name"
                       :title="price.product.name"
                       width="164" height="150">
                </picture>
              </a>
              <div class="title mt-2 mb-2">
                <a v-if="price.product" :href="price.product.link">
                  {{ price.product.name }}
                </a>
              </div>
              <div class="price text-lg">
                                <span class="amount num-fa text-black font-weight-bold">
                                    {{ price.amount.toLocaleString() }}
                                </span>
                <span class="currency text-secondary">تومان</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>

    <div class="text-center">
            <span class="btn btn-more bg-white shadow text-primary"
                  @click="showMore(!showMoreState)" @keyup.enter="showMore(!showMoreState)" @keyup.space="showMore(!showMoreState)">

                <template v-if="showMoreState === true">
                    نمایش کمتر
                    <i :class="['it', 'it-arrow-up']"></i>
                </template>
                <template v-else>
                    نمایش بیشتر
                    <i :class="['it', 'it-arrow-down']"></i>
                </template>
            </span>
    </div>
  </div>
</template>
<script>
export default {
  name: "sellers-products-updates",
  data: function () {
    let self = this;

    return {
      showMoreState: false,
      showableSellers: [],
    };
  },
  props: {
    sellers: {
      type: Array,
      required: true,
    },
  },
  methods: {
    showMore(state) {
      let self = this;

      self.showMoreState = state;

      if (self.showMoreState === true) {
        //self.sellers.forEach(function (el) {
        //self.showableSellers.push(el);
        //});
        self.showableSellers = self.sellers;
      } else {
        window.setTimeout(function () {
          self.showableSellers = self.sellers.slice(0, 3);
        }, 0);
      }
    },
    makeSourceset(image, size) {
      return image ? image.url[size] + ', ' + image.url[size + '_1_5x'] + ' 1.5x, ' + image.url[size + '_2x'] + ' 2x' : '';
    }
  },
  mounted() {
    //window.T = this;
    this.showMore(false);
  }
}
</script>
<style scoped>
#sellers-products-updates .my-collapse, #sellers-products-updates .my-expand {
  overflow: hidden;
  transition: height 1s ease;
  padding-bottom: 20px;
}

#sellers-products-updates .my-collapse {
  height: 1102px;
}

#sellers-products-updates .my-expand {
  height: 2787px;
}

@media (min-width: 1500px) {
  #sellers-products-updates .col:nth-child(5n) {
    border-left: none;
  }
}
</style>
