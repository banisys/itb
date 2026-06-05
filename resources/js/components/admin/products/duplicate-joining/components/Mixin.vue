<template>

</template>

<script>
export default {
  props: ['product1', 'product2'],
  name: "Mixin",
  watch: {
    formData: {
      handler(v) {
        this.$emit('onData', v)
      },
      deep: true
    },
    product1(v) {
      this.onSetData(v)
    }
  },
  mounted() {
    this.onSetData(this.product1)
  }
}
</script>

<style scoped>

</style>