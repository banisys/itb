<template>
  <div class="card bg-secondary detail-row">
    <div class="card-body">
      <div class="row">

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="inline field row no-gutters">
            <label class="col-2">سلکتور دسته بندی ها</label>
            <span class="col-10 ltr">
              {{ rowData.params.category_selector }}
            </span>
          </div>
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="inline field row no-gutters">
            <label class="col-2">سلکتور محصولات</label>
            <span class="col-10">
              <table class="detail-row-table my-3 ltr text-right">
                <tr>
                  <th>box</th>
                  <th>{{ rowData.params.product_selectors['box'] }}</th>
                </tr>
                <tr>
                  <th>image</th>
                  <th>{{ rowData.params.product_selectors['image'] }}</th>
                </tr>
                <tr>
                  <th>link</th>
                  <th>{{ rowData.params.product_selectors['link'] }}</th>
                </tr>
                <tr>
                  <th>name</th>
                  <th>{{ rowData.params.product_selectors['name'] }}</th>
                </tr>
              </table>
            </span>
          </div>
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="inline field row no-gutters">
            <label class="col-2">الگوی صفحه بندی</label>
            <span class="col-10 ltr">
              {{ rowData.params.pagination_pattern }}
            </span>
          </div>
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="inline field row no-gutters">
            <label class="col-2">واحد پول</label>
            <span class="col-10">
              {{ rowData.params.currency }}
            </span>
          </div>
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="inline field row no-gutters">
            <label class="col-2">csr</label>
            <span class="col-10">
              {{ rowData.params.is_csr }}
            </span>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'bot-detail-row',
  props: {
    'row-data': {
      type: Object,
      required: true
    },
    'row-index': {
      type: Number
    }
  },
}
</script>

<style>
.detail-row-table {
  color: white;
}
</style>
