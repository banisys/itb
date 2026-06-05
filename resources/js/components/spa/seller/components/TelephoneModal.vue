<template>
  <my-modal
      :modal-key="'extra-telephone-modal'"
      :open="show"
      :showType="'slideDown'">
    <div class="col-xl-8 col-sm-12 bg-white m-auto rounded">
      <pop-up-header-box
          style="border-bottom: 1px solid lightgray;"
          @close="() => show = false"
          title="افزودن شماره موبایل"
      />
      <div class="pt-3 pb-3 position-relative">

      </div>
    </div>
  </my-modal>
</template>

<script>
import myModal from "./myModal";
export default {
  data(){
    return {
      show: false,
    }
  },
  components: {myModal},
  props: ['telephones'],
  name: "TelephoneModal"
}
</script>

<style scoped>

</style>
