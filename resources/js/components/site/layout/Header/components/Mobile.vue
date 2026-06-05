<template>
  <div class="mb-4" style="height: max-content">
    <div class="top-main shadow-sm">
      <div class="container p-0">
        <div class="row w-100 m-0 position-relative">
          <div class="col-md-4 col-sm-4 col-3">
            <site-categories :mobile="true"></site-categories>
          </div>
          <div class="col-md-4 col-sm-4 col-4">
            <div class="header-logo-tablet-2 text-center">
              <logo/>
            </div>
          </div>
          <div class="col-md-4 col-sm-4 col-5">
            <mobile-menu
                :is-wordpress="isWordpress"
                :group="user ? group : null"
                :logout="user ? $root.siteUrl + group + '/logout' : null"
                :cache="user && group === 'admin' ? '/admin/cachekeys/delete-current' : null"
                :dashboard="user ? '/'+ group : null"
                :name="user ? user['name'] : null"
                :login="'login'"
                :register="'register'"
                :reset="''"
                :route-name="routeName"
            />
          </div>
        </div>
        <div class="col-sm-12 mt-2 mb-2" v-if="routeName === 'site.category.products'">
          <search :background-color="'rgb(240,240,240)'" :simple="true" :general="false"/>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import searchHeaderBox from "@/js/components/site/search/components/headerBox";
import siteCategories from "@/js/components/Categories";
import loginOrRegister from "@/js/components/site/layout/login-or-register/Index";
import logoutSellerMixin from "@/js/components/spa/seller/components/logoutSellerMixin";
import mobileMenu from "@/js/components/site/home/mobile-menu/Index"
import Logo from "../../../../Logo";
import Search from "@/js/components/site/home/mobile-menu/components/Search.vue";

export default {
  components: {Search, Logo, searchHeaderBox, siteCategories, loginOrRegister, logoutSellerMixin, mobileMenu},
  props: ['activeSellersCount', 'user', 'group', 'routeName', 'isWordpress'],
  name: "mobile"
}
</script>