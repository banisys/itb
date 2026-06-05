<template>
  <div
    @mousedown="onMouseDown"
    @mouseup="onMouseUp"
    :style="[$root.$data.desktop ? {backgroundColor:data.desktop_image_file.bc_advice, cursor: 'pointer'} : {backgroundColor:data.mobile_image_file.bc_advice, cursor: 'pointer'}]"
    class="position-relative d-block js-slide">
    <!--
    <div class="img-cover position-absolute"
         @mousedown="(e) => start(e)"
         @mouseup="(e) => end(e)"
    >
        <input type="hidden" :value="data.link + ',' + data.link_target" name="link">
    </div>
    -->
    <picture class="slider-picture">
      <!-------------------------mobile------------------------->
      <template v-if="!$root.$data.desktop">
        <template v-if="$root.$data.windowInnerWidth > 359">
          <source v-for="mobileSize in mobileSizes"
                  :media="mediaGenerator(mobileSize)"
                  :srcset="srcSetGenerator(data,mobileSize,'webp','mobile')"
                  type="image/webp"
          />
          <source v-for="mobileSize in mobileSizes"
                  :media="mediaGenerator(mobileSize)"
                  :srcset="srcSetGenerator(data,mobileSize,'jpeg','mobile')"
                  type="image/jpeg"
          />
          <template v-if="width && height">
            <img class="slider-img" :src="srcGenerator(data,'mobile')"
                 :alt="data.alt"
                 :width="width"
                 :height="height"
            >
          </template>
          <template v-else>
            <img class="slider-img" :src="srcGenerator(data,'mobile')"
                 :alt="data.alt"
            >
          </template>
        </template>
        <template v-else>
          <img class="slider-img img-resize" :src="data.direction + data.mobile_image_file.main"
               :alt="data.alt">
        </template>
      </template>
      <!-------------------------mobile------------------------->
      <!-------------------------desktop------------------------->
      <template v-else>
        <source v-for="desktopSize in desktopSizes"
                :media="mediaGenerator(desktopSize)"
                :srcset="srcSetGenerator(data,desktopSize,'webp','desktop')"
                type="image/webp"
        />
        <source v-for="desktopSize in desktopSizes"
                :media="mediaGenerator(desktopSize)"
                :srcset="srcSetGenerator(data,desktopSize,'jpeg','desktop')"
                type="image/jpeg"
        />
        <template v-if="width && height">
          <img class="slider-img" :src="srcGenerator(data,'desktop')"
               :alt="data.alt"
               :width="width"
               :height="height"
          >
        </template>
        <template v-else>
          <img class="slider-img" :src="srcGenerator(data,'desktop')"
               :alt="data.alt"
          >
        </template>
      </template>
      <!-------------------------desktop------------------------->
    </picture>
    <!--<a
        :href="data.link"
        :target="[!data.link_target || data.link_target === 'null' ? '_parent' : data.link_target]"
        :rel="data.rel"
        :title="data.title"
    >


    </a>-->
  </div>
</template>

<script>
export default {
  name: "slide",
  props: ['data'],
  data() {
    return {
      width: null,
      height: null,
      windowInnerWidth: null,
      mobileSizes: [
        {
          minWidth: 768,
          maxWidth: 991,
          imgWidth: 655,
          key: 'md'
        },
        {
          minWidth: 576,
          maxWidth: 767,
          imgWidth: 490,
          key: 'sm'
        },
        {
          minWidth: 360,
          maxWidth: 575,
          imgWidth: 300,
          key: 'tm'
        },
        {
          minWidth: null,
          maxWidth: 359,
          imgWidth: null,
          key: 'xs'
        },
      ],
      desktopSizes: [
        {
          minWidth: 992,
          maxWidth: 1199,
          imgWidth: 992,
          key: 'lg'
        },
        {
          minWidth: 1200,
          maxWidth: 1299,
          imgWidth: 1200,
          key: 'xl'
        },
        {
          minWidth: 1300,
          maxWidth: 1499,
          imgWidth: 1300,
          key: 'el'
        },
        {
          minWidth: 1500,
          maxWidth: null,
          imgWidth: 1500,
          key: 'xx'
        }
      ],
      milliSeconds: 0,
      mousedown: false,
      timer: null,
      DX: null,
      DY: null,
    }
  },
  methods: {
    onMouseDown(event) {
      this.DX = event.screenX;
      this.DY = event.screenY;
    },
    onMouseUp(event) {
      if (null === this.DX || null === this.DY) {
        return;
      }

      let DX = event.screenX;
      let DY = event.screenY;

      let delta = Math.sqrt(Math.pow(DX - this.DX, 2) + Math.pow(DY - this.DY, 2));

      this.DX = null;
      this.DY = null;

      if (delta <= 1) {
        if ('#' !== this.data.link ) {
          window.open(this.data.link, ((!this.data.link_target || this.data.link_target === 'null') ? '_parent' : this.data.link_target), 'noopener');
        }
      }
    },
    //<================================
    mediaGenerator(size) {
      let media;
      if (size.minWidth && size.maxWidth) {
        media = `(min-width:${size.minWidth}px) and (max-width:${size.maxWidth}px)`
      } else if (size.minWidth) {
        media = `(min-width:${size.minWidth}px)`
      } else {
        media = `(max-width:${size.maxWidth}px)`
      }
      return media;
    },
    srcSetGenerator(data, size, type, device) {
      let direction = data.direction;
      let images;
      if (device === 'mobile') {
        images = data.mobile_image_file.alternatives[size['key']];
      } else {
        images = data.desktop_image_file.alternatives[size['key']];
      }
      let srcSet = '';
      if (typeof images == "object") {
        Object.entries(images).reverse().forEach((v) => {
          let arr = v[0].split('_');
          if (type === 'jpeg') {
            if (arr.length === 1) {
              srcSet = srcSet + direction + v[1] + ' ' + v[0] + ', '
            }
          } else {
            if (arr.includes('webp')) {
              if (arr.length === 2) {
                srcSet = srcSet + direction + v[1] + ' ' + arr[0] + ', '
              }
            }
          }
        });
      }
      return srcSet;
    },
    srcGenerator(data, device) {
      let direction = data.direction;
      let images;
      let sizes;
      let windowInnerWidth = this.$root.windowInnerWidth;
      if (device === 'mobile') {
        sizes = this.mobileSizes;
      } else {
        sizes = this.desktopSizes;
      }
      let currentSize;
      sizes.forEach((size) => {
        if (size.minWidth && size.maxWidth) {
          if (windowInnerWidth >= size.minWidth && windowInnerWidth <= size.maxWidth) {
            currentSize = size;
          }
        } else if (size.minWidth) {
          if (windowInnerWidth >= size.minWidth) {
            currentSize = size;
          }
        } else {
          if (windowInnerWidth <= size.maxWidth) {
            currentSize = size;
          }
        }
        if (typeof currentSize !== "undefined") {
          if (device === 'mobile') {
            images = data.mobile_image_file.alternatives[currentSize['key']];
          } else {
            images = data.desktop_image_file.alternatives[currentSize['key']];
          }
        }
      });
      if (typeof images !== "undefined") {
        return direction + images['1x']
      } else {
        return '';
      }
    },
    //<================================
    start(e) {
      if (!this.mousedown && e.buttons === 1) {
        this.mousedown = true;
        this.timer = setInterval(() => {
          this.milliSeconds = this.milliSeconds += 1;
        }, 1);
      }
    },
    end() {
      if (this.mousedown) {
        if (this.milliSeconds < 60) {
          window.open(this.data.link, !this.data.link_target || this.data.link_target === 'null' ? '_parent' : this.data.link_target);
        }
        this.mousedown = false;
        this.milliSeconds = 0;
        clearInterval(this.timer);
      }
    },
  },
  mounted() {
    this.windowInnerWidth = this.$root.$data.windowInnerWidth;
  },
  watch: {
    windowInnerWidth: {
      handler(v) {
        let sizes;
        let ratio;
        if (!this.$root.$data.desktop) {
          sizes = this.mobileSizes;
          ratio = 500 / 796
        } else {
          sizes = this.desktopSizes;
          ratio = 750 / 2500
        }
        sizes.forEach((v) => {
          if (v.minWidth && !v.maxWidth) {
            if (this.windowInnerWidth >= v.minWidth) {
              this.width = v.imgWidth;
            }
          } else if (!v.minWidth && v.maxWidth) {
            if (this.windowInnerWidth <= v.maxWidth) {
              this.width = v.imgWidth;
            }
          } else {
            if (this.windowInnerWidth >= v.minWidth && this.windowInnerWidth <= v.maxWidth) {
              this.width = v.imgWidth;
            }
          }
        })
        if (this.width) {
          this.height = (this.width * ratio).toFixed();
        }
      }
    },
    '$root.$data.windowInnerWidth':
      {
        handler(v) {
          this.windowInnerWidth = v;
        }
        ,
        deep: true
      }
    ,
    milliSeconds: {
      handler(v) {
        if (v > 150) {
          clearInterval(this.timer);
          this.milliSeconds = 0;
        }
      }
      ,
      deep: true
    }
  }
}
</script>

<style lang="scss" scoped>
.img-resize {
  width: 100%;
}

.img-cover {
  left: 0;
  right: 0;
  top: 0;
  bottom: 0;
  z-index: 10;
  cursor: pointer;
}

.slider-picture {
  img {
    //height: 370px;
    //width: auto;
  }
}

/**responsive**/

@media (min-width: 768px) and (max-width: 991px) {
  .slider-picture {
    img {
      //height: 270px;
    }
  }
}

@media (max-width: 767px) {
  .slider-picture {
    img {
      //height: 226px;
    }
  }
}

@media(min-width: 576px) and (max-width: 767px) {
  .slider-picture {
    img {
      //height: 226px;
    }
  }
}

@media(max-width: 576px) {
  .slider-picture {
    img {
      //height: 226px;
    }
  }
}


//XX => min-width: 1500px
//                     EL => (min-width: 1300px) and (max-width: 1499px)
//XL => (min-width: 1200px) and (max-width: 1299px)
//LG => (min-width: 992px) and (max-width: 1199px)
//MD => (min-width: 768px) and (max-width: 991px)
//SM => (min-width: 576px) and (max-width: 767px)
//TM => (min-width: 360px) and (max-width: 575px)
//XS => (max-width: 359px)
</style>