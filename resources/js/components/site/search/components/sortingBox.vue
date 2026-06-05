<template>
  <div>
    <div class="sorting-modal">
      <div class="sorting-modal-content">
        <div class="sorting-box-sorting-modal-content rounded sorting-box col-12 pt-0 pb-0">
          <div class="row">
            <div @click="iOpen = !iOpen" class="d-inline-block  pb-3 pt-3 col-12" style="cursor: pointer">
              <div class="d-flex align-items-center justify-content-start">
                <i class="it it-close"></i>
                &nbsp;
                <span>مرتب سازی</span>
              </div>
            </div>
            <ul class="col-12 sorting-list">
              <template v-if="params.q">
                <li
                    @click="$emit('onSort','most_relevant')"
                    class="pt-3 pb-3 border-top d-flex align-items-center justify-content-between">
                  مرتبط‌ترین
                  <span
                      :class="[sortingType === 'most_relevant' ? 'selected' : '']"
                  ></span>
                </li>
              </template>
              <li
                  @click="$emit('onSort','newest')"
                  class="pt-3 pb-3 border-bottom border-top d-flex align-items-center justify-content-between">
                جدیدترین
                <span
                    :class="[sortingType === 'newest' ? 'selected' : '']"
                ></span>
              </li>
              <li
                  @click="$emit('onSort','oldest')"
                  class="pt-3 pb-3 border-bottom  d-flex align-items-center justify-content-between">
                قدیمی ترین
                <span
                    :class="[sortingType === 'oldest' ? 'selected' : '']"
                ></span>
              </li>
              <li
                  @click="$emit('onSort','cheapest')"
                  class="pt-3 pb-3 border-bottom  d-flex align-items-center justify-content-between">
                ارزان ترین
                <span
                    :class="[sortingType === 'cheapest' ? 'selected' : '']"
                ></span>
              </li>
              <li
                  @click="$emit('onSort','costliest')"
                  class="pt-3  d-flex align-items-center justify-content-between">
                گران ترین
                <span
                    :class="[sortingType === 'costliest' ? 'selected' : '']"
                ></span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

export default {
  name: "sortingBox",
  data() {
    return {
      iOpen: false,
    }
  },
  props: {
    params: {
      type: Object,
      default() {
        return {}
      }
    },
    open: {
      type: Boolean,
      default() {
        return false;
      }
    },
    loadingMode: {
      type: Boolean,
      default() {
        return false;
      }
    },
    sortingType: {
      type: String,
      default() {
        return '';
      }
    },
  },
  watch: {
    open: function (v) {
      this.iOpen = v;
      this.slideToggle()
    },
    iOpen: function (v) {
      this.slideToggle()
    }
  },
  methods: {
    slideToggle() {
      let $body = $('body');
      let v = this.iOpen;
      if (v) {
        $('.sorting-modal').fadeIn(250);
        $body.addClass('overflow-hidden');
      } else {
        $('.sorting-modal').fadeOut(250);
        this.$emit('closed');
        $body.removeClass('overflow-hidden');
      }
    }
  },
  mounted() {
    this.iOpen = this.open;
    this.slideToggle()
  }
}
</script>

<style lang="scss" scoped>
.no-scroll {
  overflow: hidden;
}

.sorting-modal {
  z-index: 10000;
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  display: none;
  overflow: auto;
}

.sorting-modal-content {
  overflow-x: hidden;
  overflow-y: auto;
  position: absolute;
  background-color: rgba(0, 0, 0, .5);
  border-radius: 5px;
  width: 80%;
  left: 0;
  right: 0;
  top: 30px;
}

.sorting-modal-content {
  top: 0;
  bottom: 0;
  max-width: unset;
  width: 100%;
  height: 100%;
}

.sorting-box-sorting-modal-content {
  background-color: #fefefe;
  margin: auto;
  padding: 20px;
  border: 1px solid #888;
  position: fixed;
  bottom: 0;
  transition: 0.3s;
}

.sorting-list {
  li {
    cursor: pointer;
  }

  list-style-type: none;
}

.sorting-box {
  border-top-right-radius: 10px;
  border-top-left-radius: 10px;
  background-color: white;
}

.selected {
  width: 5px;
  height: 5px;
  background-color: #ce1d24;
  border-radius: 50%;
}
</style>