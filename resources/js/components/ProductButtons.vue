<template>
  <div>
    <div id="product-buttons-position"></div>
    <div v-if="$root.lazy1_loaded" id="product-buttons"
         :class="['product-buttons text-center rounded pb-4', ($root.online_prices.length || $root.offline_prices.length ? '' : 'bg-white')]">
      <div class="container p-0">
        <!--:class="[isSticky ? '' : 'p-0']"-->
        <div class="row no-gutters shadow">
          <template v-if="['md', 'sm', 'tm', 'im'].indexOf($root.device()) !== -1">
            <div :class="[currentActive === 'pricesAnchor' ? 'active' : '']"
                 data-target="both-sellers"
                 @click.prevent="go2('pricesAnchor', $event)"
                 class="col btn product-button">
              <i class="it it-store"></i>
              فروشگاه ها
            </div>
          </template>
          <template v-else>
            <div
                data-target="online-sellers"
                @click.prevent="go2('onlinePricesAnchor', $event,!$root.online_prices.length)"
                class="col btn product-button"
                :class="[(!$root.online_prices.length ? 'btn-disabled' : ''),(currentActive === 'onlinePricesAnchor' ? 'active' : '')]">
              فروشگاه های اینترنتی
            </div>
            <div data-target="offline-sellers"
                 @click.prevent="go2('offlinePricesAnchor', $event,!$root.offline_prices.length)"
                 class="col btn product-button"
                 :class="[(!$root.offline_prices.length ? 'btn-disabled' : ''),(currentActive === 'offlinePricesAnchor' ? 'active' : '')]">
              فروشگاه های فیزیکی
            </div>
          </template>
          <div
              data-target="product-description"
              @click.prevent="go2('descriptionAnchor', $event, !hasDescription)"
              class="product-button"
              :class="[(!hasDescription ? 'btn-disabled' : ''),(currentActive === 'descriptionAnchor' ? 'active' : ''),'col btn']">
            <i v-if="['md', 'sm', 'tm', 'im'].indexOf($root.device()) !== -1" class="it it-review"></i>
            نقد و بررسی
          </div>
          <div
              data-target="attributesAnchor"
              @click.prevent="go2('attributesAnchor', $event, !hasAttributes)"
              class="product-button"
              :class="[(!hasAttributes ? 'btn-disabled' : ''),(currentActive === 'attributesAnchor' ? 'active' : ''),'col btn']">
            <i v-if="['md', 'sm', 'tm', 'im'].indexOf($root.device()) !== -1" class="it it-specificities"></i>
            مشخصات فنی
          </div>
          <div data-target="product-comments"
               :class="[(currentActive === 'commentsAnchor' ? 'active' : '')]"
               @click.prevent="go2('commentsAnchor', $event)"
               class="col btn product-button">
            <i v-if="['md', 'sm', 'tm', 'im'].indexOf($root.device()) !== -1" class="it it-user-feedback"></i>
            دیدگاه کاربران

            <span class="badge bg-success" v-if="users_score_count">{{users_score_count}}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "product-buttons",
  components: {},
  data() {
    return {
      lastScrollTop: 0,
      isSticky: false,
      checkScroll: true,
      currentActive: ''
    };
  },
  props: {
    hasDescription: {
      type: Boolean,
      default() {
        return true;
      }
    },
    hasAttributes: {
      type: Boolean,
      default() {
        return true;
      }
    },

    users_score_count: {
      type: Number,
      default() {
        return 0;
      }
    },
  },
  mounted() {
    let self = this;
    //self.checkCurrentActive();
    if (window.matchMedia('(min-width: 992px)').matches) {
      window.addEventListener('scroll', self.handleScroll);
    }
    if (window.matchMedia('(min-width: 992px)').matches) {
      $(window).scroll(() => {
        if (this.checkScroll) {
          let jel = $('#product-buttons');
          let productButtonsPosition = $('#product-buttons-position');
          if (window.pageYOffset >= productButtonsPosition.position().top - jel.height() - (30)) {
            if ($('#online-sellers').length) {
              if (window.pageYOffset >= $('#online-sellers').position().top) {
                if (this.$root.online_prices.length) {
                  this.currentActive = 'onlinePricesAnchor';
                }
              }
            }
            if ($('#offline-sellers').length) {
              if (window.pageYOffset >= $('#offline-sellers').position().top - 100) {
                if (this.$root.online_prices.length) {
                  this.currentActive = 'offlinePricesAnchor';
                }
              }
            }
            if ($('#description').length) {
              if (window.pageYOffset >= $('#description').position().top - jel.height() - 100) {
                if (this.hasDescription) {
                  this.currentActive = 'descriptionAnchor';
                }
              }
            }
            if ($('.product-attributes').length) {
              if (window.pageYOffset >= $('.product-attributes').position().top - jel.height() - 100) {
                if (this.hasAttributes) {
                  this.currentActive = 'attributesAnchor';
                }
              }
            }
            if ($('#product-comments').length) {
              if (window.pageYOffset >= $('#product-comments').position().top - jel.height() - 100) {
                this.currentActive = 'commentsAnchor';
              }
            }
          }
        }
      });
    }
  },
  destroyed() {
    window.removeEventListener('scroll', this.handleScroll);
  },
  watch: {
    hasDescription(){
      this.checkCurrentActive();
    },
    onlinePrices() {
      this.checkCurrentActive();
    },
    offlinePrices() {
      this.checkCurrentActive();
    }
  },
  computed: {
    onlinePrices() {
      return this.$root.online_prices;
    },
    offlinePrices() {
      return this.$root.offline_prices;
    },
  },
  methods: {
    checkCurrentActive() {
      let currentActive = 'onlinePricesAnchor';
      if (!this.$root.online_prices.length) {
        currentActive = 'offlinePricesAnchor';
      }
      if (!this.$root.online_prices.length && !this.$root.offline_prices.length) {
        currentActive = 'descriptionAnchor';
      }
      if (!this.$root.online_prices.length && !this.$root.offline_prices.length && !this.hasDescription) {
        currentActive = 'attributesAnchor';
      }
      if (!this.$root.online_prices.length && !this.$root.offline_prices.length && !this.hasDescription && !this.hasAttributes) {
        currentActive = 'commentsAnchor';
      }
      this.currentActive = currentActive;
    },
    go2(selector, event, disabled) {
      if (disabled) {
        return false;
      }
      this.checkScroll = false;
      this.currentActive = selector;
      let _selector = '#' + selector;
      if (!$(_selector).length) {
        return false;
      }
      let top = $(_selector).offset().top;
      top = top - 55;
      $([document.documentElement, document.body]).animate({scrollTop: top}, 'slow', () => {
        this.checkScroll = true;
      });
    },

    /**************/
    handleScroll(event) {
      let st = $(event.target).scrollTop();
      let jel = $('#product-buttons');
      let productButtonsPosition = $('#product-buttons-position');
      if (window.pageYOffset >= productButtonsPosition.position().top - jel.height() - (40)) {
        jel.addClass('but-sticky');
        this.isSticky = true;
        if (st < this.lastScrollTop) {
          jel.addClass('scrolling-up');
        }
      } else {
        jel.removeClass('but-sticky');
        //$('.top-main, .top-red').show();
        this.isSticky = false;
      }
      this.lastScrollTop = st;
    }
  },
}
</script>
<style scoped>
.product-button {
  background-color: white;
  height: 46px;
  line-height: 26px;
}

.badge {
  color: #fff;
  padding: 6px 7px 2px 7px;
  border-radius: 10px;
  position: absolute;
  right: 10px;
  top: 10px;
}

@media (min-width: 992px) {
  .but-sticky {
    position: fixed;
    top: 75px;
    left: 0;
    width: 100%;
    z-index: 10;
    padding: 0 !important;
    transition: all 0.3s;
  }

  .but-sticky.scrolling-up {
    top: 75px;
  }

  .badge {
    position: initial;
    top: unset;
    left: unset;
  }
}
</style>