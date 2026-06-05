<template>
  <div class="card bg-info detail-row">
    <div class="card-body">
      <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
          <div class="inline field row no-gutters">
            <label class="col-4 text-primary-2">شرح پرسش: </label>
            <span class="col-8 text-white">{{ rowData.question }}</span>
          </div>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
          <div class="inline field row no-gutters">
            <label class="col-4 text-primary-2">شرح پاسخ: </label>
            <span class="col-8 text-white">{{ rowData.answer }}</span>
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
}
</script>

<style scoped>

</style>