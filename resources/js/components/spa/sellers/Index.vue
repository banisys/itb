<template>
  <div>
    <h1 class="page-title">
      فروشگاه های بازار کامپیوتر و موبایل
      {{ stateOrCity }}
    </h1>
    <div class="row f-reverse mt-4">
      <div class="col-xx-6 col-el-6 col-xl-4">
        <div class="w-100 bg-white"
             style="height: 700px;border-radius: 5px; overflow: hidden;border-bottom: 1px solid #e5e5e5;">
          <seller-filters cKey="desktop" @onFilter="onFilter" :categories="categories" :states="states" :key="'bbbb'"
                          v-if="flagFilter"
                          class="w-100 mb-2 d-none d-xl-block"/>

          <sellers-list ref="sellersList" :user="user" v-if="!flagDetail"/>
          <seller-detail ref="sellersDetail" :user="user" :finalConnections="detail" :data="detailData"
                         v-if="flagDetail"/>
        </div>
      </div>
      <div class="col-xx-6 col-el-6 col-xl-8">
        <seller-filters ref="sellerFilter" cKey="mobile" style="border-radius: 5px" @onFilter="onFilter"
                        v-if="!flagFilter"
                        :categories="categories" :key="'aaaa'" :states="states"
                        class="w-100 bg-white p-3 mb-3 d-block d-xl-none"/>
        <sellers-map ref="sellersMap" class="mb-3 mb-xl-0"/>
      </div>
    </div>

    <slot></slot>

    <div class="row mt-3 pt-md-5 text-center text-md-left" id="statesList" v-if="statesList">
      <template v-for="state in states">
        <div class="col-12">
          <section>
            <header>
              <h2 class="title" style="background: #f1f1f1;padding: 4px 0;border-radius: 7px;">
                <a style="color: #3a3a3a" :href="`/sellers/${state.alias}`">{{ state.name }}</a>
              </h2>
            </header>

            <div class="p-3">
              <template v-for="city in state.cities">

                <a v-if="city.sellers_count" :href="`/sellers/${state.alias}/${city.alias}`" class="mb-3 ml-2"
                   style="color: black;border: 1px solid #cecece;display: inline-block;text-align: center;border-radius: 10px;padding: 4px 0;">
                  <div
                      style="display: inline-block;border-left: 1px solid #cecece;width: 100px;font-size: 16px;vertical-align: super;">
                    {{ city.name }}
                  </div>
                  <div style="display: inline-block;text-align: center;width: 70px">
                    <p class="m-0" style="color: #c8041c;font-weight: bold"> {{ city.sellers_count }}</p>
                    <p class="m-0" style="font-size: 0.7rem;color: #7d7d7d">فروشگاه</p>
                  </div>
                </a>

              </template>
            </div>

          </section>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
import SellersList from "./components/SellersList.vue"
import SellersMap from "./components/SellersMap.vue"
import SellerFilters from "./components/SellerFilters.vue"
import SellerDetail from "./components/SellerDetail.vue"

export default {
  name: "Index",
  components: {SellerFilters, SellersList, SellersMap, SellerDetail},
  props: ['states', 'categories', 'user', 'metaDescription'],
  data() {
    return {
      stateOrCity: '',
      flagDetail: false,
      detail: null,
      detailData: null,
      statesList: false,
      flagFilter: true
    }
  },
  methods: {
    onFilter(v) {
      this.$refs.sellersList.loading = true
      this.$refs.sellersList.sellers = []
      this.$refs.sellersList.page = 1
      this.$refs.sellersList.getData(v)
      this.$refs.sellersMap.getData(v)
    },
    showDetail(detail, data) {
      this.flagDetail = true

      this.detail = detail
      this.detailData = data
    }
  },

  watch: {
    stateOrCity: {
      handler(n) {
        document.title = 'فروشگاه های بازار کامپیوتر و موبایل ' + n
      }
    }
  },

  mounted() {
    this.flagFilter = window.innerWidth > 1199 ? true : false

    window.onpopstate = () => {
      location.reload()
    }

    $('#loaderContainer').removeClass('d-flex').css("display", "none")
  }
}
</script>

<style scoped>
@media (max-width: 1199px) {
  .f-reverse {
    flex-direction: column-reverse;
    display: flex;
  }
}
</style>