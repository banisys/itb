<template>
  <div ref="container" class="w-100">
    <template v-if="!simple">
      <transition name="fade">
        <div v-if="showResult && isDesktop  && q" @click="closeResult" class="backdrop"></div>
      </transition>
      <div style="z-index: 600;"
           class="w-100 click-container position-relative overflow-x-hidden"
           :style="[{borderBottom: isDesktop ? '' : '1px solid rgb(206, 29, 36)'}]"
      >
        <form @submit.prevent="onSubmit">
          <div
              :class="showResult && q ? 'hide-radius':'rounded'" @click="onShowResult"
              class="input-group w-100 panel-search-box m0"
              :style="[{backgroundColor: !showResult || !q ? backgroundColor : 'white'}]">
            <div @click="$emit('onBack')" v-if="!isDesktop"
                 class="search-input-icon bg-white d-flex justify-content-center align-items-center">
              <span class="it it-back"></span>
            </div>
            <input
                @blur="isInputActive = false"
                @focus="isInputActive = true"
                type="text"
                class="form-control"
                v-model="q"
                :placeholder="placeholder"
                autocomplete="off"
                name="q"
                style="font-size: 16px">
            <div class="input-group-append">
              <button class="btn" type="submit" @click="onSubmit">
                <i class="it it-search" :style="{color:iconColor}"></i>
              </button>
            </div>
          </div>
        </form>
        <transition
            v-if="$store.state.search.suggestions || general"
            name="fade"
            @before-enter="beforeEnter"
            @enter="enter"
            @leave="leave"
        >
          <header-box-result
              :q="q"
              style="margin-top: -5px"
              v-if="(showResult || !isDesktop) && q"
              class="position-absolute bg-white result-box"
              :on-change-query="onChangeQuery"
              :icon-color="iconColor"
              :search-result-data="searchResultData"
              :is-desktop="isDesktop"
          />
        </transition>
      </div>
    </template>
    <template v-else>
      <form @submit.prevent="onSubmit">
        <div
            :class="showResult && q ? 'hide-radius':'rounded'" @click="onShowResult"
            class="input-group w-100 panel-search-box m0"
            :style="[{backgroundColor: !showResult || !q ? backgroundColor : 'white'}]">
          <input
              @blur="isInputActive = false"
              @focus="isInputActive = true"
              type="text"
              class="form-control"
              v-model="q"
              :placeholder="placeholder"
              autocomplete="off"
              name="q"
              style="font-size: 16px">
          <div class="input-group-append">
            <button class="btn" type="submit" @click="onSubmit">
              <i class="it it-search" :style="{color:iconColor}"></i>
            </button>
          </div>
        </div>
      </form>
    </template>


  </div>
</template>

<script>
import debounce from "lodash/debounce";
import HeaderBoxResult from "@/js/components/site/search/components/headerBoxResult";
import {VueSlideToggle} from 'vue-slide-toggle'

export default {
  components: {HeaderBoxResult, VueSlideToggle},
  name: "search-header-box",
  data() {
    return {
      debounceTimeout: null,
      showResult: false,
      searchResultData: {},
      q: null,
      isInputActive: false,
      baseRequestsUrl: window.location.origin,
    }
  },
  props: {
    simple: {
      type: Boolean,
      default() {
        return false
      }
    },
    general: {
      type: Boolean,
      default() {
        return true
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
    isDesktop: {
      type: Boolean,
      default() {
        return true
      }
    }
  },
  computed: {},
  methods: {
    handleInput() {
      clearTimeout(this.debounceTimeout);
      this.debounceTimeout = setTimeout(() => {
        if (this.q.trim() !== "") {
          this.searchHandler()
        } else {
          this.suggestions = [];
        }
      }, 600);
    },
    ///////////////////////////////////////
    closeResult() {
      this.showResult = false;
    },
    beforeEnter(el) {
      el.style.opacity = 0;
      el.style.transform = 'translateY(0)'; // حرکت از بالا به پایین هنگام ورود
    },
    enter(el, done) {
      el.offsetHeight; // trigger reflow
      el.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
      el.style.opacity = 1;
      el.style.transform = 'translateY(0)';
      done();
    },
    leave(el, done) {
      el.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
      el.style.opacity = 0;
      el.style.transform = 'translateY(0)'; // حرکت از پایین به بالا هنگام خروج
      setTimeout(() => done(), 500); // تایم‌اوت برای اجرای کامل ترنزیشن
    },
    onOutsideClick(event) {
      const container = this.$refs.container;
      if (container && !container.contains(event.target) && Array.isArray(event.target.classList) && event.target.classList.includes('backdrop')) {
        this.showResult = false;
      }
    },
    onShowResult() {
      console.log('here')
      if ((this.$store.state.search.mode === 'elastic' && this.$store.state.search.suggestions) || (this.$store.state.search.mode === 'elastic' && this.general)) {
        this.showResult = true
      }
    },
    bottom() {
      return bottom
    },
    closeModal() {
      $("#show-search").modal('hide')
    },
    showModalHandler() {
      if (this.isDesktop) {
        this.searchHandler()
        $("#show-search").modal('show')
        this.showModal = true
      }

    },
    async searchHandler() {
      if (!this.q.trim()) {
        this.results = [];
        return;
      }
      const response = await fetch(`${this.$root.siteUrl}api/v1/app/search/autocomplete?q=${encodeURIComponent(this.q)}`);
      const data = await response.json();
      this.searchResultData = data.data
    },
    onChangeQuery(str) {
      this.q = str
    },
    checkStringCorrectness() {
      let txt = this.q;
      if (txt) {
        let length = txt.replace(/\s+/g, ' ').trim().length;
        if (length > 191) {
          this.$root.toastr.info('حداکثر تعداد کاراکتر مجاز برای جستجو 191 کارکتر می باشد!');
          return false;
        }
        return true;
      } else {
        return true;
      }
    },
    onSubmit() {
      if (!this.checkStringCorrectness()) return;

      const goToSearchPage = () => {
        const url = new URL(this.baseRequestsUrl + '/search');
        if (this.q) url.searchParams.set('q', this.q);
        document.location.href = url;
      };

      const onSearchPage = window.location.pathname === '/search';
      const migration = this.$store.state.search.migration;

      // اگر صفحه سرچ نیست و general هست → هدایت به سرچ
      if (!onSearchPage && this.general) {
        return goToSearchPage();
      }

      // اگر در صفحه‌ی سرچ هستیم یا migration فعال نیست → فقط استور آپدیت شود
      if (onSearchPage || !migration) {
        this.$store.state.search.params.q = this.q;
        this.$store.state.search.changed = !this.$store.state.search.changed;
        this.$emit('searched');
        this.showResult = false;
        return;
      }

      // سایر حالت‌ها → هدایت به سرچ
      goToSearchPage();
    }

  },
  watch: {
    q: {
      handler(v) {
        this.handleInput(v)
      },
      immediate: false,
    },
  },
  mounted() {
    const url = new URL(window.location);
    if (url.searchParams.has('q')) {
      let q = url.searchParams.get('q');
      this.q = q;
      this.$store.state.search.params.q = q;
    }
    document.addEventListener('click', this.onOutsideClick);
  },
  beforeDestroy() {
    document.removeEventListener('click', this.onOutsideClick);
  },
}
</script>

<style lang="scss" scoped>

.form-control:focus {
  color: unset;
  background-color: unset;
  border-color: unset;
  outline: 0;
  box-shadow: unset;
}

.hide-radius {
  border-bottom-left-radius: 0 !important;
  border-bottom-right-radius: 0 !important;
}

/* بک‌دراپ */
.backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5); /* رنگ تیره نیمه‌شفاف */
  z-index: 500; /* برای اینکه روی محتوای دیگر قرار بگیرد */
  //opacity: 0;
  transition: opacity 0.5s ease;
}

/* ترنزیشن برای بک‌دراپ */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.5s ease;
}

.fade-enter, .fade-leave-to {
  opacity: 0;
}

.fade-enter-to {
  opacity: 1;
}

/* ترنزیشن Fade */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.fade-enter, .fade-leave-to {
  opacity: 0;
  transform: translateY(0); /* ورود از بالا به پایین */
}

.fade-leave {
  opacity: 0;
  transform: translateY(0); /* خروج از پایین به بالا */
}


.result-box {
  z-index: 50;
  border-bottom-left-radius: 15px;
  border-bottom-right-radius: 15px;
}

.panel-search-box {
  height: 46px;
  border-radius: 5px;
  //background-color: #f1f1f1;
  width: 66%;

  input {
    height: 46px;
    border: unset;
    background-color: transparent;
  }

  .it-search {
    transform: rotateY(180deg);
    font-size: 15px;
    font-weight: bolder;
    //color: #989898;
  }
}

@media (max-width: 768px) {
  .panel-search-box .form-control {
    font-size: 14px !important;
  }

  .panel-search-box .form-control::placeholder {
    font-size: 14px !important;
  }

  /* اگر دکمه یا آیکون هم باید کوچیک‌تر بشه */
  .panel-search-box .it-search {
    font-size: 14px !important;
  }
}

</style>