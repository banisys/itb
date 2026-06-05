<template>
  <div class="modal"
       id="branchFull"
       tabindex="-1"
       role="dialog"
       aria-labelledby="branchFullLabel"
       aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="branchFullLabel">
            <template v-if="currentRowData ">
              <i class="fa fa-file"></i>
              مشاهده تغییرات در
              {{ currentRowData.store_name }}
              <a href="#" @click.prevent="filterById(currentRowData.seller_id)">
                <i class="fa fa-external-link"></i>
              </a>
            </template>
          </h5>
        </div>
        <div class="modal-body text-center">
          <div v-if="branchFullLoading === true"
               class="image-loading spinner-border text-danger"
               role="status">
            <span class="sr-only">در حال بارگذاری...</span>
          </div>
          <ul class="nav nav-pills pb-3 border-bottom" id="pills-tab" role="tablist">
            <li class="nav-item position-relative">
              <a class="nav-link active" id="pills-home-tab" data-toggle="pill" href="#pills-info" role="tab"
                 aria-controls="pills-home" aria-selected="true">ثبت و ویرایش اطلاعات</a>
            </li>
            <li class="nav-item position-relative">
              <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-location-logs" role="tab"
                 aria-controls="pills-profile" aria-selected="false">لاگ لوکیشن</a>
            </li>
            <li class="nav-item position-relative">
              <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-files-logs" role="tab"
                 aria-controls="pills-profile" aria-selected="false">لاگ فایل</a>
            </li>
          </ul>
          <div class="tab-content p-3" id="pills-tabContent">
            <div class="tab-pane fade active show" id="pills-info" role="tabpanel" aria-labelledby="pills-info">
              <template v-if="currentRowData ">
                <div class="locations">
                  <div class="row">
                    <div class="col-6">
                      <label>
                         لوکیشن ثبت شده
                      </label>
                      <div v-if="currentRowData.lat && currentRowData.lon"
                           class="map-container m-auto">
                        <my-map
                            :height="300"
                            ref="myMap"
                            class="position-relative map"
                            :markerDraggable="true"
                            :lat="currentRowData.lat ? currentRowData.lat : 35.6833306"
                            :lon="currentRowData.lon ? currentRowData.lon : 51.333332"
                            :zoom="currentRowData.zoom ? currentRowData.zoom : 15"/>
                      </div>
                      <template v-else>
                        ثبت نشده !
                      </template>
                      <div class="text-left title-box mt-3 d-flex align-items-center justify-content-start border p-2">
                        <span class="font-weight-bold"> عنوان وارد شده:&nbsp; </span>
                        {{ currentRowData.title }}
                      </div>
                    </div>
                    <div class="col-6">
                      <label>
                         مدرک ارسال شده
                      </label>
                      <div v-if="currentRowData.document_image"
                           class="map-container m-auto">
                        <a target="_blank" :href="currentRowData.original_image"><img style="height: 300px;width: auto"
                                                                                      :src="currentRowData.document_image"
                                                                                      alt=" مدرک ارسال شده"/></a>
                      </div>
                      <template v-else>
                        ثبت نشده !
                      </template>
                      <div class="text-left title-box mt-3 d-flex align-items-center justify-content-start border p-2">
                        <span class="font-weight-bold"> آدرس وارد شده: &nbsp;</span>
                        {{ currentRowData.document_address }}
                      </div>
                    </div>
                  </div>
                </div>
              </template>
            </div>
            <div class="tab-pane fade" id="pills-location-logs" role="tabpanel" aria-labelledby="pills-location-logs">
              <template v-if="currentRowData && currentRowData.logs">
                <template v-for="log in currentRowData.logs">
                  <location-log ref="logs" :log="log"/>
                </template>
              </template>
            </div>
            <div class="tab-pane fade" id="pills-files-logs" role="tabpanel" aria-labelledby="pills-files-logs">
              <template v-if="currentRowData && currentRowData.documents">
                <template v-for="log in currentRowData.documents">
                  <file-log
                      :log="log"
                  />
                </template>
              </template>
            </div>

          </div>
        </div>
        <div class="modal-footer" dir="rtl">
          <div class="w-100">
            <template v-if="currentRowData">
              <div class="checkbox">
                <select class="form-control bg-danger text-white h-100"
                        @change.prevent="reject">
                  <option value="">رد مدرک به علت ...؟</option>
                  <option v-for="rejectReason in rejectReasons" :value="rejectReason">
                    {{ rejectReason }}
                  </option>
                </select>
              </div>
              <button class="btn btn-success mt-3" @click.prevent="approve">
                تایید شعبه
              </button>
              <button type="button"
                      class="btn btn-secondary mt-3"
                      data-dismiss="modal">ببند
              </button>
            </template>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import mixin from "./mixin"
import myMap from "../../../../MyMap";
import locationLog from "./locationLog";
import fileLog from "./fileLog";

export default {
  mixins: [mixin],
  name: "modal",
  components: {myMap, locationLog, fileLog},
  data() {
    return {
      showType: 'default',
      currentRowData: null,
      branchFullLoading: false,
      rejectReasons: [
        'واضح نبودن تصویر مدرک',
        'رنگی نبودن تصویر مدرک',
        'ناقص بودن تصویر مدرک',
        'تصویر مدرک نامرتبط',
        'تصویر مدرک فاقد اعتبار',
        'عدم تطابق تصویر مدرک همراه با آدرس وارد شده',
        'عدم وجود آدرس دقیق در تصویر مدرک',
        'عدم تطابق نام مجموعه با مدرک ارائه شده',
        'دقیق نبودن موقعیت در نقشه',
        'عدم تطابق موقعیت در نقشه با تصویر مدرک',
      ],
    }
  },
  methods: {
    reject(e) {
      let el = e.target;
      let rejectReason = el.value;
      el.value = '';
      this.$swal({
        title: 'توجه!',
        text: 'از رد شعبه انتخاب شده اطمینان دارید؟',
        type: 'question',
        showCancelButton: true,
        confirmButtonText: 'بله',
        cancelButtonText: 'خیر',
      }).then((result) => {
        if (result.value) {
          this.branchFullLoading = true;
          axios['patch'](this.apiUrl + '/reject', {
            branch_id: this.currentRowData.id,
            seller_id: this.currentRowData.seller_id,
            reject_reason: rejectReason,
          }).then((response) => {

            //this.$children[0].getState();
            //this.$root.toastr.success(response.data.message);
            //this.$emit('count', response.data.logs_count);

          }).catch((error) => {
            if (error.response) {
              this.$root.toastr.error(error.response.statusText);
            }
          }).then(() => {
            this.branchFullLoading = false;
            $('#branchFull').modal('hide');
            this.$emit('refresh')
          });
        }
      }).catch(() => {
        //this.$children[0].$refs.vuetable.selectedTo = [];
      });
    },
    approve() {
      this.$swal({
        title: 'توجه!',
        text: 'از تائید شعبه اطمینان دارید؟',
        type: 'question',
        showCancelButton: true,
        confirmButtonText: 'بله',
        cancelButtonText: 'خیر',
      }).then((result) => {
        if (result.value) {
          this.branchFullLoading = true;
          let currentMapData = this.$refs.myMap.getMapDetails();
          let dataToSend = {
            branch_id: this.currentRowData.id,
            final_lat: currentMapData.lat,
            final_lon: currentMapData.lon,
            final_zoom: currentMapData.zoom,
            seller_id: this.currentRowData.seller_id,
          };
          axios['patch'](this.apiUrl + '/approve', dataToSend)
              .then((response) => {
                this.branchFullLoading = false;
                $('#branchFull').modal('hide');
                this.$emit('refresh')
              })
              .catch((error) => {
                if (error.response) {
                  this.$root.fireError(error);
                }
              })
              .then(() => {
                this.branchFullLoading = false;
              });
        }
      }).catch(() => {
        //  this.$children[0].$refs.vuetable.selectedTo = [];
      });
    },
    show(data) {
      this.currentRowData = data;
      $('#branchFull').modal('show');
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/branches';
    },
  },
}
</script>

<style lang="scss" scoped>
.title-box {
  min-height: 30px;
}
</style>