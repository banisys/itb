<template>
  <div>
    <div class="hppb-box" :style="{height: mBHeight + 'px'}">
      <!--overflow-hidden-->
      <div class="hppb-line mb-3" v-if="intItems.length"></div>
      <template v-if="intItems.length" v-for="(item,index) in intItems">
        <h2 class="mb-3 hppb-h2">
          محبوب ترین ها در
          <a :href="'https://www.itbazar.com/sc_'+item['id']+'.aspx'">
            {{ item['name'] }}
          </a>
        </h2>
        <div class="w-100" style="height: 290px;">
          <carousel
              :rtl="true"
              :per-page="5"
              :per-page-custom="[]"
              :paginationEnabled="false"
              navigationEnabled
              :navigationClickTargetSize="0"
          >
            <slide v-for="(item, index) in item['products']" :key="index">
              <div class="hc-product-box text-center" dir="rtl">
                <a :href="item['link']">
                  <picture>
                    <source
                        :srcset="item['image']['url']['small_webp'] + ' , ' + item['image']['url']['small_webp_1_5x'] + '1.5x'+' , ' + item['image']['url']['small_webp_2x'] + '2x'"
                        type="image/webp">
                    <source
                        :srcset="item['image']['url']['small'] + ' , ' + item['image']['url']['small_1_5x']+  '1.5x'+' , '  +item['image']['url']['small_2x'] + '2x'"
                        type="image/jpg">

                    <img :src="item['image']['url']['small']" :title="item['name']"
                         :alt="item['name']"
                         :srcset="item.image.url.small + ' 1x, ' +
                         item.image.url.small_2x + ' 2x'"
                         class="product-image"
                         width="164"
                         height="150"
                    />
                  </picture>
                </a>
                <div class="hc-product-name">
                  <a :href="item['link']">
                    {{ item['name'] }}
                  </a>
                </div>
                <div class="col-sm-12 text-center  pt-2 pb-2 price-box num-fa">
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
                    <div class="d-flex align-items-center justify-content-center" v-if="item.sellers_count">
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
          </carousel>
        </div>
        <div v-if="intItems.length > index + 1" class="hppb-line"></div>
      </template>
    </div>
    <div class="w-100 text-center">
      <button class="load-more-btn" @click="onLoadMore()">
        <template v-if="loadMore">
          نمایش بیشتر
          <span class="it it-arrow-down"></span>
        </template>
        <template v-else>
          نمایش کمتر
          <span class="it it-arrow-up"></span>
        </template>
      </button>
    </div>
  </div>
</template>

<script>
import Carousel from "../../vue-carousel/Carousel";
import Slide from "../../vue-carousel/Slide";

export default {
  data() {
    return {
      position: 0,
      intItems: [],
      loadMore: true,
      mBHeight: 0, //more box height
    }
  },
  components: {
    Carousel,
    Slide
  },
  name: "Index",
  props: ['items', 'setting', 'desktop'],
  methods: {
    getItems(unpinnedCount) {
      let from = (this.position + 1) * unpinnedCount - (unpinnedCount + 1);
      let to = (this.position + 1) * unpinnedCount;
      return this.items.filter((value, index) => {
        return index > from && index < to;
      });
    },
    onLoadMore() {
      if (this.loadMore) {
        let unpinnedCount = parseInt(this.setting['unpinned_count']);
        let items = this.getItems(unpinnedCount);
        this.intItems = this.intItems.concat(items);
        this.position = this.position += 1;
        if (!this.getItems(unpinnedCount).length) {
          this.loadMore = false;
        }
        this.mBHeight = (this.intItems.length * 330) + ((this.intItems.length) * 25);
      } else {
        this.position = 0;
        this.loadMore = true;
        this.mBHeight = 0;
        setTimeout(() => {
          this.intItems = [];
        }, 1000);
      }
    }
  },
}
</script>

<style lang="scss" scoped>
.hppb-line {
  margin-bottom: 20px;
}

.load-more-btn {
  width: 145px;
  height: 35px;
  margin: auto;
  padding: 5px 18px;
  border-radius: 10px;
  border: solid 1px #dfdfdf;
  background-color: #fff;
  font-size: 14px;
  line-height: 1.71;
  text-align: center;
  color: #1a73e8;

  span {
    font-size: 10px;
    margin: 0 10px 0 0;
    padding: 0;
  }
}
</style>
