<template>
  <div>
    <strong>
      {{ group.name }}
      <a  :href="'admin/product-variables?productId='+ values[0]['product']['id']" class="btn btn-sm btn-primary">
        <span class="it it-edit-icon"></span>
      </a>
    </strong>
    <div v-for="value in values" class="row">
      <div class="col-6">
        <div class="row">
          <div class="col-11 d-flex align-items-center">
            <div class="p-2 mt-2 border w-100">
              {{ value.product.name }}
            </div>
          </div>
          <div class="col-1 d-flex align-items-center">
            <a v-if="value.product.id !==  id" :href="'admin/products/'+ value.product.id +'/edit'" class="btn btn-sm btn-primary">
              <span class="it it-external-link-outline-icon"></span>
            </a>
          </div>
        </div>
      </div>
      <div class="col-6">
        <div class="row">
          <div class="col-6 d-flex align-items-center">
            <div class="p-2 mt-2 border w-100">
              {{ value.value }}
            </div>
          </div>
          <div class="col-6 d-flex align-items-center">
            <div class="p-2 mt-2 border w-100">
              <template v-if="value.color">
                <div :style="{backgroundColor: value.color}">{{ value.color }}</div>
              </template>
              <template v-else>
                تعریف نشده!
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: ['group', 'values','id'],
  name: "Variable",
  mounted() {
    //console.log(this.products)
  }
}
</script>

<style scoped>

</style>