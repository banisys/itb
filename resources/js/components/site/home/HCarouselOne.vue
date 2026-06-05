<template>
  <carousel
      :rtl="true"
      :per-page="5"
      :per-page-custom="[]"
      :paginationEnabled="false"
      navigationEnabled
      :navigationClickTargetSize="0"
  >
    <template v-if="withPrice">
      <slide v-for="item in items" :key="item.id">
        <div class="hc-product-box text-center" dir="rtl">
          <a :href="item.link">
            <picture>
              <source
                  :srcset="item.image.url.small_webp + ', ' + item.image.url.small_webp_1_5x + ' 1.5x, ' + item.image.url.small_webp_2x + ' 2x'"
                  type="image/webp">
              <source
                  :srcset="item.image.url.small + ', ' + item.image.url.small_1_5x +  ' 1.5x, ' + item.image.url.small_2x + ' 2x'"
                  type="image/jpg">

              <img
                  :srcset="item.image.url.small + ' 1x, ' +
                  item.image.url.small_2x + ' 2x'"
                  :src="item.image.url.small" :title="item.name"
                  :alt="item['name']"
                  class="product-image"
                  width="164"
                  height="150"
              />
            </picture>
          </a>
          <div class="hc-product-name">
            <a :href="item.link">
              {{ item.name.length < 45 ? item.name : `${item.name.substring(0, 45)}...` }}
            </a>
          </div>
          <div class="col-sm-12 text-center  pt-2 pb-2 hc-price-box num-fa pt-2 pb-2 mt-3">
            <template v-if="item.amount">
              {{ item.amount.toLocaleString() }}
              <span class="text-secondary h6 small">تومان</span>
            </template>
            <template v-else>
              ناموجود
            </template>
          </div>
          <div class="col-sm-12 text-center text-secondary num-fa">
            <div class="hc-sellers-count-box">
              <div v-if="item.sellers_count" class="d-flex align-items-center justify-content-center">
                <span><i class="it it-store"></i></span>
                &nbsp;
                <span>{{ item.sellers_count }} </span>
                &nbsp;
                <span>فروشگاه</span>
              </div>
            </div>
          </div>
        </div>
      </slide>
    </template>
    <template v-else>
      <slide v-for="item in items" class="tp-slide" :key="item.id">
        <div class="tp-product-box text-center" dir="rtl">
          <a :href="item.link">
            <picture v-if="item.image">
              <source
                  :srcset="item.image.url.small_webp + ', ' + item.image.url.small_webp_1_5x + ' 1.5x, ' + item.image.url.small_webp_2x + ' 2x'"
                  type="image/webp">
              <source
                  :srcset="item.image.url.small + ', ' + item.image.url.small_1_5x + ' 1.5x, ' + item.image.url.small_2x + ' 2x'"
                  type="image/jpg">
              <img :src="item.image.url.small"
                   :title="item.name"
                   :alt="item.name"
                   :srcset="item.image.url.small + ' 1x, ' +
                   item.image.url.small_2x + ' 2x'"
                   class="product-image"
                   width="164"
                   height="150"
              />
            </picture>
          </a>
          <div class="hc-product-name mt-3">
            <a :href="item.link">
              {{ item.name }}
            </a>
          </div>
        </div>
      </slide>
    </template>
  </carousel>
</template>

<script>
import Carousel from "../../vue-carousel/Carousel";
import Slide from "../../vue-carousel/Slide";
import TestMain from "../../test/Main";

export default {
  components: {
    TestMain,
    Carousel,
    Slide,
  },
  name: "Index",
  props: {
    items: {
      type: Array,
      default() {
        return [];
      }
    },
    withPrice: {
      type: Boolean,
      default() {
        return false;
      }
    }
  },
  mounted() {
    //console.log(this.items);
    //$('.home-carousel-one').removeClass('home-carousel-one-overflow')
  },
  created() {

  }
}
</script>

<style lang="scss" scoped>
.sellers-count-box {
  width: 110px;
  height: 25px;
  border-radius: 5px;
  border: solid 1px #f1f1f1;
  background-color: #fff;
  margin: 15px auto 0 auto;
}

.hc-product-box {
  height: 300px;
  width: 228px;
  margin: auto;
  text-align: center;
}

.hc-product-name {
  font-size: 13px;
  font-weight: 500;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.62;
  letter-spacing: normal;
  text-align: center;
  color: #000;
}

.sellers-box {
  height: 25px;
}

.price-box {
  font-size: 16px;
  font-weight: 500;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.5;
  letter-spacing: normal;
  text-align: center;
  color: #000;
  margin-top: 15px;
}

.price-box {
  margin-top: 15px;
}
</style>
