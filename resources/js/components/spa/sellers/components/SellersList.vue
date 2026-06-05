<template>
  <div class="scroll-box mt-0 mt-xl-3" style="overflow: auto;direction: ltr;border-bottom: 1px solid #cfcfcf; ">
    <div class="sellers-container-box" style="direction: rtl;">
      <template v-for="seller in sellers">
        <seller-item :data="seller" :user="user"></seller-item>
      </template>
      <div class="w-100 text-center d-flex justify-content-center align-items-center"
        style="height: 50px;line-height: 50px">
        <div class="loader" v-if="loading"></div>
      </div>
    </div>
  </div>
</template>

<script>
import SellerItem from "./SellerItem.vue";
import SellersDataMixin from "./SellersDataMixin.vue";
import store from "@/js/store/store";

export default {
  props: ['user'],
  data() {
    return {
      type: 'list',
    }
  },
  mixins: [SellersDataMixin],
  name: "SellersPage",
  components: { SellerItem },
  mounted() {
    $('.scroll-box').scroll(() => {
      if (!($('.sellers-container-box').outerHeight() - ($('.scroll-box').scrollTop() + $('.scroll-box').height()))) {
        this.loading = true;
        this.page += 1;
        this.getData(store.state.filter)
     
      }
    })
  }
}
</script>

<style lang="scss">
.scroll-box {
  height: 583px;
}

@media (max-width: 1199px) {
  .scroll-box {
    height: 670px;
  }
}

.loader {
  border: 4px solid #f3f3f3;
  /* Light grey */
  border-top: 4px solid #3498db;
  /* Blue */
  border-radius: 50%;
  width: 30px;
  height: 30px;
  animation: spin 0.5s linear infinite;
}

@keyframes spin {
  0% {
    transform: rotate(0deg);
  }

  100% {
    transform: rotate(360deg);
  }
}
</style>