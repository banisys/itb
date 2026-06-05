<template>
  <form @submit.prevent="onSubmit" class="w-100">
    <div class="input-group w-100 panel-search-box m-0" :style="{backgroundColor: backgroundColor}">
      <input
          @blur="isInputActive = false"
          @focus="isInputActive = true"
          type="text"
          class="form-control"
          v-model="q"
          :placeholder="placeholder"
          name="q">
      <div class="input-group-append">
        <button class="btn" type="submit" @click="onSubmit">
          <i class="it it-search" :style="{color:iconColor}"></i>
        </button>
      </div>
    </div>
  </form>
</template>

<script>
export default {
  name: "search-header-box",
  data() {
    return {
      q: null,
      isInputActive: false,
      baseRequestsUrl: window.location.origin,
    }
  },
  props: {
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
  computed: {},
  methods: {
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
      if (this.checkStringCorrectness()) {
        this.$store.state.q = this.q;
        this.$store.state.changed = !this.$store.state.changed;
      }
    },
  },
  watch: {},
  mounted() {
    const url = new URL(window.location);
    if (url.searchParams.has('q')) {
      let q = url.searchParams.get('q');
      this.q = q;
      this.$store.state.q = q;
    }
  }
}
</script>

<style lang="scss" scoped>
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
</style>