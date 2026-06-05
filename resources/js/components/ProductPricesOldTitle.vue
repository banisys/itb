<template>
  <div v-if="$root.lazy1_loaded && $root.old" class="shadow-sm">
    <div class="alert alert-info">
      کاربر گرامی در 15 روز گذشته هیچ فروشگاهی روی کالای {{ productName }} قیمت گذاری نکرده است.
    </div>
    <div v-if="$root.online_prices.length || $root.offline_prices.length" class="font-weight-bold p-2 old-prices-title collapsed"
         data-toggle="collapse"
         data-target="#prices-collapseOne" aria-expanded="false" aria-controls="collapseOne">


      <span>قیمت {{ productName }} ( قدیمی تر از 15 روز )</span>
      <i class="it it-circle pl-2"></i>
    </div>
  </div>
</template>
<script>
export default {
  name: "product-prices-old-title",
  props: {
    productName: {
      type: String,
      required: true,
    }
  }
}
</script>
<style scoped>

</style>
