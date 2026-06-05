<template>
  <div class="itt-slide" dir="rtl">
    <div class="itt-slide-box bg-white">
      <a :href="item.link_owner" target="_blank" rel="nofollow noopener sponsored"
         @click.prevent="onClick(item, 'Green')"
         @mouseup="onMouseup($event, item, 'Green')"
         @mousedown="onMouseDown">
        <div class="itt-title">
          <h3>{{ item.title }}</h3>
        </div>
      </a>
      <div class="w-100 text-center">
        <a :href="item.link_image" target="_blank" rel="nofollow noopener sponsored"
           @click.prevent="onClick(item, 'Image')"
           @mouseup="onMouseup($event, item, 'Image')"
           @mousedown="onMouseDown">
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
                height="110"
                width="147"
            >
          </picture>
        </a>
      </div>
      <div class="num-fa mt-2 text-center">
        <span class="text-changed text-secondary">{{ item.price.toLocaleString() }}</span>
        <span class="itt-percent rounded ml-1">%{{ item.discount_percent }}</span>
      </div>
      <div class="num-fa text-center">
        <span class="text-lg font-weight-bold">{{ item.price_with_discount.toLocaleString() }}</span>
        <span class="text-sm">تومان</span>
      </div>
      <div class="itt-time-percent-bar">
        <div class="itt-time-percent-value"
             :style="'width: ' + item.time_percent + '%'"></div>
      </div>
      <div class="d-flex justify-content-between align-items-center itt-vc-box">
        <div class="text-left itt-vc-container" style="width: 60%">
          <a :href="item.link_owner" target="_blank" rel="nofollow noopener sponsored"
             @click.prevent="onClick(item, 'Orange')"
             @mouseup="onMouseup($event, item, 'Orange')"
             @mousedown="onMouseDown"
             class="itt-store-name">
            <h4 class="mb-0 no-break">
              <i class="it it-store"></i>
              {{ item.store_name }}
            </h4>
          </a>
        </div>
        <div class="text-right text-secondary itt-vc-container" style="width: 40%">
          <template v-if="item.in_stock" class="itt-time num-fa text-sm itt-vc">
            <template v-if="item.time_percent < 100">
              <span class="num-fa" v-if="typeof(item.remain_time) === 'number'">{{
                  item.remain_time
                }} روز باقی مانده</span>
              <span v-else class="p-0 num-fa" dir="ltr">
                <i class="it it-clock ml-1"></i>
                {{ item.remain_time }}
              </span>
            </template>
            <span v-else class="text-danger no-break">اتمام فروش ویژه</span>
          </template>
          <span v-else class="text-danger text-sm no-break">
                       اتمام موجودی
           </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Mixin from "./Mixin";

export default {
  name: "Desktop",
  props: ['item'],
  mixins: [Mixin],
}
</script>

<style lang="scss" scoped>
/*******************/
.img-itTakhfif {
  height: 110px;
  width: auto;
  margin-top: 10px;
}

/*******************/

.itt-slide {
  width: 100%;
  height: max-content;
  padding: 0 5px;

  .itt-slide-box {
    width: 100%;
    height: 100%;
    border-radius: 15px;

    .itt-title {
      height: 40px;

      h3 {
        font-size: 14px;
        font-weight: bold;
        font-stretch: normal;
        font-style: normal;
        line-height: 1.3;
        letter-spacing: normal;
        text-align: center;
        color: #000;
        height: 100%;
        padding: 10px;
      }
    }
  }
}

.itt-percent {
  width: 30px;
  height: 24px;
  font-size: 15px;
  font-weight: 600;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.71;
  letter-spacing: normal;
  text-align: right;
  color: #fff;
  background-color: #04ac2f;
  padding: 0 5px;
}

.itt-vc-box {
  height: 35px;
  padding: 0 15px;
  line-height: 25px;

  .itt-vc-container {
    height: max-content;
    overflow: hidden;

    .itt-store-name {
      h4 {
        font-size: 13px;
        font-weight: bold;
        font-stretch: normal;
        font-style: normal;
        line-height: 1.64;
        letter-spacing: normal;
        color: #1a73e8;

        width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
      }
    }

    .text-danger {
      font-size: 12px !important;
      font-weight: bold;
    }
  }
}
</style>
