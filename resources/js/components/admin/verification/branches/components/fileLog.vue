<template>
  <div>
    <div class="row" v-if="log">
      <div class="col-12 pb-3 border-bottom mb-3">
        <div class="map-container m-auto position-relative">
          <a target="_blank" :href="log.original_image">
            <img style="height: 300px;width: auto" :src="log.document_image" alt="آخرین مدرک ارسال شده"/>
          </a>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="text-left title-box mt-3 d-flex align-items-center justify-content-start border p-2">
              <span class="font-weight-bold"> آدرس وارد شده:&nbsp; </span>
              <template v-if="log.extras[0]">
                {{ log.extras[0].value }}
              </template>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="text-left title-box mt-3 d-flex align-items-center justify-content-start border p-2">
              <span class="font-weight-bold"> توضیحات ادمین:&nbsp; </span>
              <template v-if="!log.description">
                وارد نشده !
              </template>
              <template v-else>
                {{ log.description }}
              </template>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="text-left title-box mt-3 d-flex align-items-center justify-content-start border p-2">
              <span class="font-weight-bold">
                 تاریخ ویرایش:
                &nbsp; </span>
              {{ log.created_at }}
            </div>
          </div>
          <div class="col-sm-6">
            <div class="text-left title-box mt-3 d-flex align-items-center justify-content-start border p-2">
              <span class="font-weight-bold">      وضعیت:&nbsp; </span>
              {{ dStatuses[log.status]['title'] }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      dStatuses: {
        p: {color: 'text-warning', icon: 'fa-clock-o', title: 'در دست بررسی'},
        r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شده'},
        a: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شده'},
        e: {color: 'text-danger', icon: 'fa-times-circle', title: 'منقضی شده'},
      },
    }
  },
  props: ['log'],
  name: "log",
  mounted() {
    //console.log(this.log)
  }
}
</script>

<style scoped>

</style>