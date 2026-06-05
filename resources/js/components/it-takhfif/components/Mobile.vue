<template>
  <div class="itt-mobile-box">
    <div class="w-100">
      <div class="text-left itt-txt-container">
        <a :href="item.link_owner" target="_blank" rel="nofollow noopener sponsored"
           @click.prevent="onClick(item, 'Orange')"
           @mouseup="onMouseup($event, item, 'Orange')"
           @mousedown="onMouseDown"
           class="itt-store-name">
          <h4 class="mb-0 font-13 no-break">
            <i class="it it-store"></i>
            {{ item.store_name }}
          </h4>
        </a>
      </div>
    </div>
    <div class="w-100 d-flex justify-content-center align-items-center">
      <a :href="item.link_image" target="_blank" rel="nofollow noopener sponsored">
        <picture>
          <source :srcset="makeSourceSet(item.image['webp'])" type="image/webp">
          <source :srcset="makeSourceSet(item.image['jpg'])" type="image/jpeg">
          <img
              :srcset="item.image['jpg']['1x'] + ' 1x, ' +
                         item.image['jpg']['2x'] + ' 2x'"
              :src="item.image['jpg']['1x']"
              :alt="item.alt"
              :title="item.title"
              class="image img-itTakhfif"
              height="117"
              width="87"
          >
        </picture>
      </a>
    </div>
    <div class="w-100 mt-2">
      <a :href="item.link_owner" target="_blank" rel="nofollow noopener sponsored"
         @click.prevent="onClick(item, 'Green')"
         @mouseup="onMouseup($event, item, 'Green')"
         @mousedown="onMouseDown">
        <div class="itt-txt-container mt-2">
          <h3 class="font-13 text-center w-100 itt-h2">{{ item.title }}</h3>
        </div>
      </a>
    </div>
    <div class="w-100 text-center">
      <div class="num-fa price-1 mb-0">
        <span class="text-changed text-secondary">{{ item.price.toLocaleString() }}</span>
        <span class="itt-percent rounded ml-1">%{{ item.discount_percent }}</span>
      </div>
      <div class="num-fa price-2 mt-1 mb-1">
        <span class="itt-text-lg font-weight-bold">{{ item.price_with_discount.toLocaleString() }}</span>
        <span class="text-sm">تومان</span>
      </div>
      <div class="itt-time-percent-bar">
        <div class="itt-time-percent-value"
             :style="'width: ' + item.time_percent + '%'"></div>
      </div>
    </div>
    <div class="d-flex justify-content-between">
      <div class="text-secondary text-center w-100 itt-txt-container">
        <template v-if="item.in_stock" class="itt-time num-fa text-sm font-13">
          <template v-if="item.time_percent < 100">
            <span class="num-fa" v-if="typeof(item.remain_time) === 'number'">{{
                item.remain_time
              }} روز باقی مانده</span>
            <span v-else class="pl-0 num-fa" dir="ltr">
                  {{ item.remain_time }}
                   <i class="it it-clock ml-1"></i>
            </span>
          </template>
          <span v-else class="text-danger pl-2 pr-2 no-break w-100">اتمام فروش ویژه</span>
        </template>
        <span v-else class="text-danger text-sm font-13 no-break">
                   اتمام موجودی
                </span>
      </div>
    </div>
  </div>
</template>

<script>
import Mixin from "./Mixin";

export default {
  mixins: [Mixin],
  name: "Mobile",
  props: ['item'],
}
</script>

<style lang="scss" scoped>
/*******************/
.img-itTakhfif {
  height: 90px;
  width: auto;
}

/*******************/
.itt-h2 {
  height: 36px;
  overflow: hidden;
}

a.itt-store-name h4 {
  color: #1966cb;
}

.itt-percent {
  font-size: 0.8rem;
  background-color: #04ac2f;
  color: #fff;
  font-weight: 500;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.71;
  letter-spacing: normal;
  text-align: right;
  padding: 0 5px;
}

.itt-txt-container {
  height: 20px;
  display: flex;
  align-items: center;
  position: relative;

  span {
    font-size: 12px;
    font-weight: bold;
  }
}

.itt-mobile-box {
  padding: 7px 10px;
  height: 265px;
  background-color: white;
  border-radius: 10px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  margin-left: 10px;

  &:last-child {
    margin-left: 0;
  }

  a.itt-store-name h4 {
    font-size: 11px;
    font-weight: bold;
  }

  .font-13 {
    font-size: 12px;
    line-height: 1.5;
  }
}

@media(max-width: 575px) {
  .itt-mobile-box {
    width: 170px;
  }
}

@media (min-width: 576px) and (max-width: 991px) {
  .itt-mobile-box {
    width: 265px;
  }
}
</style>
