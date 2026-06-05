<template>
  <div class="card bg-info detail-row">
    <div class="card-body">
      <div class="row">
        <div class="col-12">
          <div class="inline field row no-gutters">

          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    rowData: {
      type: Object,
      required: true
    },
    rowIndex: {
      type: Number
    }
  },

  mounted() {
    // console.log(this.rowData,this.rowIndex)
    this.$emit('publish',this.rowData,this.rowIndex,1)
  }
}
</script>

<style scoped>

</style>