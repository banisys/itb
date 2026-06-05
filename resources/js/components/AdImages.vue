<template>
  <div class="ad-images" dir="ltr" style="direction: ltr">
    <carousel v-if="images.length"
              ref="carousel"
              class="ad-images-main"
              :pagination-enabled="false"
              :per-page-custom="[[1500, 1], [1300, 1], [1200, 1], [992, 1], [768, 1], [576, 1], [360, 1], [200, 1]]">
      <picture @click.prevent="showModalBox()">
        <source type="image/webp"
                :srcset="images[0].webp.small + ' 2x, ' + images[0].webp.tiny + ' 1x'"
                :alt="images[0].alt"
                :title="images[0].title"
                :width="width"
                :height="height">
        <source type="image/jpeg"
                :srcset="images[0].jpg.small + ' 2x, ' + images[0].jpg.tiny + ' 1x'"
                :alt="images[0].alt"
                :title="images[0].title"
                :width="width"
                :height="height">
        <img :src="images[0].jpg.original"
             alt="تصویر آگهی"
             :width="width"
             :height="height"
             loading="lazy">
      </picture>
    </carousel>
  </div>
</template>

<script>
import { Carousel, Slide } from 'vue-carousel';
export default {
  name: "ad-images",
  components: {Carousel, Slide},
  data() {
    return {};
  },
  props: {
    images: {
      type: Array,
    },
    width: {
      type: String,
      default () {
        return '180';
      }
    },
    height: {
      type: String,
      default () {
        return '180';
      }
    },
    title: {
      type: String,
      default () {
        return '';
      }
    }
  },
  methods: {
    showModalBox() {
      $('#ad-images-modal-box').modal('show');
      this.$emit('imageSelected');
    }
  },
}
</script>

<style scoped>
.ad-images-main img {
  cursor: zoom-in;
}
</style>