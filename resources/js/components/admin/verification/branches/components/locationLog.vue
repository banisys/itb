<template>
  <div>
    <div class="row" v-if="log">
      <div class="col-12 pb-3 border-bottom mb-3">
        <div class="map-container m-auto position-relative">
          <div class="position-absolute map-cover"></div>
          <my-map
              :height="300"
              ref="myMap"
              class="position-relative map"
              :markerDraggable="false"
              :lat="log.lat ? log.lat : 35.6833306"
              :lon="log.lon ? log.lon : 51.333332"
              :zoom="log.zoom ? log.zoom : 15"/>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="text-left title-box mt-3 d-flex align-items-center justify-content-start border p-2">
              <span class="font-weight-bold"> عنوان وارد شده:&nbsp; </span>
              {{ log.title }}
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
              {{ bStatuses[log.status]['title'] }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import myMap from "../../../../MyMap";

export default {
  data() {
    return {
      bStatuses: {
        w: {color: 'text-warning', icon: 'fa-clock-o', title: 'در انتظار آپلود مدرک'},
        r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شده'},
        a: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شده'},
        s: {color: 'text-warning', icon: 'fa-times-circle', title: 'در دست بررسی'},
      },
    }
  },
  components: {myMap},
  props: ['log'],
  name: "log",
  mounted() {
    console.log(this.log)
  }
}
</script>

<style scoped>
.map-cover {
  top: 0;
  right: 0;
  left: 0;
  bottom: 0;
  z-index: 10;
}
</style>