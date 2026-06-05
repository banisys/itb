<template>
  <div class="ita-mobile-box">
    <div class="w-100 d-flex justify-content-center align-items-center">
      <a :href="item.link_image" target="_blank" rel="nofollow noopener sponsored">
        <picture>
          <source :srcset="makeSourceSet(item.image['webp'])" type="image/webp">
          <source :srcset="makeSourceSet(item.image['jpg'])" type="image/jpeg">
          <img :src="item.image['jpg']['1x']"
               :alt="item.alt"
               :title="item.title"
               class="image img-itaakhfif"
               height="140"
               width="140"
          >
        </picture>
      </a>
    </div>
    <div class="w-100 mt-2">
      <a :href="item.link_owner" target="_blank" rel="nofollow noopener sponsored"
         @click.prevent="onClick(item, 'Green')"
         @mouseup="onMouseup($event, item, 'Green')"
         @mousedown="onMouseDown">
        <div class="ita-txt-container mt-2">
          <h3 class="font-13 text-center w-100">{{ item.title }}</h3>
        </div>
      </a>
    </div>
    <div class="w-100 text-center mt-4">
      <div class="num-fa price-2 mb-0">
        <span class="text-lg font-weight-bold">{{ item.price_with_discount.toLocaleString() }}</span>
        <span class="text-sm">تومان</span>
      </div>
    </div>
    <div class="text-secondary text-center w-100 ita-txt-container">
      لحظاتی پیش در سیستان و بلوچستان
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
.ita-txt-container {
  font-size: 10px;
  font-weight: 500;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.6;
  letter-spacing: normal;
  text-align: center;
  color: #757575;
  h3{
    font-size: 12px;
    font-weight: 500;
    color: #000;
  }
}
.text-sm{
  font-size: 11px;
  font-weight: normal;
  color: #585858;
}
</style>
