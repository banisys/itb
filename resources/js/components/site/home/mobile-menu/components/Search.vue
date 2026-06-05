<template>
  <div>
    <template v-if="!simple">
      <button class="btn btn-m open-btn" @click="onSearch">
        <i class="it it-search"></i>
      </button>
      <div class="bg-white mobile-search-popup" :style="{height: height + 'px', top: top + '%'}">
        <div class="mobile-search-box">
          <header-box
              @onBack="onBack"
              @searched="onSearched"
              :iconColor="iconColor"
              :backgroundColor="backgroundColor"
              class="search-input"
              :placeholder="placeholder"
              :is-desktop="false"
              @on-back="onBack"
              :simple="simple"
              :general="general"
          />
        </div>
      </div>
    </template>
    <template v-else>
      <header-box
          @onBack="onBack"
          @searched="onSearched"
          :iconColor="iconColor"
          :backgroundColor="backgroundColor"
          class="search-input"
          :placeholder="$store.state.search.placeholder"
          :is-desktop="false"
          @on-back="onBack"
          :simple="simple"
          :general="general"
      />
    </template>
  </div>
</template>

<script>
import headerBox from "../../../search/components/headerBox";

export default {
  name: "search",
  components: {headerBox},
  props: {
    general: {
      type: Boolean,
      default() {
        return true
      }
    },
    simple: {
      type: Boolean,
      default() {
        return false
      }
    },
    placeholder: {
      type: String,
      default() {
        return 'نام محصول یا دسته بندی را وارد کنید'
      }
    },
    backgroundColor: {
      type: String,
      default() {
        return '#f4f4f4'
      }
    },
    iconColor: {
      type: String,
      default() {
        return '#989898'
      }
    },
  },
  data() {
    return {
      height: window.innerHeight,
      top: 100,
    }
  },
  methods: {
    onSearched() {
      this.onBack();
    },
    onBack() {
      this.top = 100;
      $('#app').removeClass('p-fixed')
    },
    onSearch() {
      this.height = window.innerHeight;
      this.top = 0;
      $('#app').addClass('p-fixed')
    }
  }
}
</script>
<style scoped>

</style>
