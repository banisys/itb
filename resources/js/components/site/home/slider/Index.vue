<template>
  <div v-if="hData && hData.length" class="position-relative">
    <hooper
      :play-speed="6000"
      :transition="900"
      mouse-drag
      touch-drag
      :wheel-control="false"
      center-mode
      infinite-scroll
      rtl
      class="slider-container"
      auto-play
      :items-to-show="!$root.$data.desktop ? 1.15 : 1"
    >
      <slide
        v-for="(item,index) in hData"
        :key="index"
      >
        <my-slide
          class="overflow-hidden"
          :style="[!$root.$data.desktop ? {margin: '0 5px',borderRadius:'15px'} : {}]"
          :data="item"
        />
      </slide>
      <div v-if="$root.$data.desktop" class="hooper-addons-box container bg-info position-absolute"
           slot="hooper-addons">
        <hooper-pagination></hooper-pagination>
        <hooper-navigation></hooper-navigation>
      </div>
    </hooper>
  </div>
</template>

<script>
import Mixin from "../Mixin";
import mySlide from "./components/MySlide";
import {
  Hooper,
  Slide,
  Pagination as HooperPagination,
  Navigation as HooperNavigation
} from 'hooper';

export default {
  components: {
    Hooper,
    mySlide,
    HooperPagination,
    HooperNavigation,
    Slide
  },
  data() {
    let self = this;
    return {
      apiUrl: self.$root.siteUrl + 'api/slider',
      milliSeconds: 0,
      touchdown: false,
      timer: null,
    }
  },
  mixins: [Mixin],
  name: "Slider",
  props: ['data'],
  methods: {
    onTouchstartStart(target) {
      if (!target.firstChild || !target.firstChild.value) {
        return false
      }
      if (!this.touchdown) {
        this.touchdown = true;
        this.timer = setInterval(() => {
          this.milliSeconds = this.milliSeconds += 1;
        }, 1);
      }

      //console.log(target);
    },
    onTouchEnd(target) {
      if (!target.firstChild || !target.firstChild.value) {
        return false
      }
      let data = target.firstChild.value.split(',');
      if (this.touchdown) {
        if (this.milliSeconds < 30) {
          window.open(data[0], !data[1] || data[1] === 'null' ? '_parent' : data[1]);
        }
        this.touchdown = false;
        this.milliSeconds = 0;
        clearInterval(this.timer);
      }
    },
  },
  mounted() {
    /*$(document).on('touchstart', (e) => {
        this.onTouchstartStart(e.target);
    }).on('touchend', (e) => {
        this.onTouchEnd(e.target);
    });*/
  },
}
</script>

<style lang="scss">
.hooper-indicator {
  transition: all 0.5s ease;
  height: 8px;
  width: 8px;
  margin: 0 5px;
}

.hooper-indicator.is-active {
  width: 30px;
}

.hooper-indicator:hover, .hooper-indicator.is-active {
  background-color: white;
}

.hooper-addons-box {
  left: 0;
  right: 0;
}

.hooper-pagination {
  bottom: 20px;
  right: 0;
}

.hooper-navigation {
  width: 30px;
  position: absolute;
  right: 0;
  height: 30px;
  bottom: 60px;
  display: none;
}

.hooper-prev, .hooper-next {
  padding: 0;
  width: 30px;
  height: 30px;
  background-color: white;
  border-radius: 50%;
}

.hooper-navigation.is-rtl .hooper-next {
  right: 40px;
}

.hooper-pagination {
  transform: unset;
  padding: 0;
}

.slider-box:hover .hooper-navigation {
  display: block;
}

.slider-container {
  height: max-content;
}

@import 'hooper/dist/hooper.css';
</style>
