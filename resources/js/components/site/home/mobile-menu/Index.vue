<template>
  <div class="d-flex justify-content-end mobile-left-menu w-100">
    <search :general="true" :background-color="'white'" :placeholder="'نام محصول یا دسته بندی را وارد کنید'"  :icon-color="'black'"/>
    <user-menu
        :logout="logout"
        :group="group"
        :cache="cache"
        :dashboard="dashboard"
        :name="name"
        :login="login"
        :register="register"
        :reset="reset"
    />
      <a class="btn btn-m open-btn btn-primary text-white" :href="`${this.$root.siteUrl}user/register/seller`">
          <i class="it it-store"></i>
      </a>
  </div>
</template>

<script>
import Search from './components/Search'
import UserMenu from "./components/UserMenu";
export default {
  name: "Index",
  props: ['group','logout','cache','dashboard','name','login','register','reset', 'isWordpress','routeName'],
  components:{Search,UserMenu},
}
</script>

<style scoped>

</style>
