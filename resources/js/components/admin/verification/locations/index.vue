<template>
  <div>
    <my-list table-class="table-responsive table-hover table-sm"
             model="Document"
             :api-url="apiUrl"
             :fields="fields"
             :user="user"
             :search="false"
             :append-params="appendParams"
             :default-custom-actions="['delete']"
             :filters="filters"
             :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">
      <template slot="top">
        <div class="modal"
             id="locationFull"
             tabindex="-1"
             role="dialog"
             aria-labelledby="locationFullLabel"
             aria-hidden="true">
          <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="locationFullLabel">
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
                <template v-if="currentRowData ">
                  <div v-if="locationFullLoading === true"
                       class="image-loading spinner-border text-danger"
                       role="status">
                    <span class="sr-only">در حال بارگذاری...</span>
                  </div>
                  <div class="locations">
                    <div class="row">
                      <div class="col-6">
                        <label>
                          لوکیشن فعلی(تایید شده)
                        </label>
                        <my-map
                            :height="300"
                            v-if="currentRowData && currentRowData.current_lat && currentRowData.current_lon"
                            ref="myMapCurrent"
                            class="position-relative map"
                            :markerDraggable="false"
                            :lat="currentRowData.current_lat ? currentRowData.current_lat : 35.6833306"
                            :lon="currentRowData.current_lon ? currentRowData.current_lon : 51.333332"
                            :zoom="currentRowData.current_zoom ? currentRowData.current_zoom : 15">
                        </my-map>
                        <template v-else>
                          ثبت نشده !
                        </template>
                      </div>
                      <div class="col-6">
                        <label>
                          لوکیشن تغییر کرده(لاگ کاربر)
                        </label>
                        <div class="position-relative">
                          <div v-if="geoChanged" @click="resetGeo()"
                               class="btn btn-danger reset-btn position-absolute">
                            برگشت به موقعیت قبلی
                          </div>
                          <my-map
                              :height="300"
                              ref="myMapChanged"
                              @drag="onDrag"
                              class="position-relative map"
                              :markerDraggable="true"
                              :lat="currentRowData.changed_lat ? currentRowData.changed_lat : 35.6833306"
                              :lon="currentRowData.changed_lon ? currentRowData.changed_lon : 51.333332"
                              :zoom="currentRowData.changed_zoom ? currentRowData.changed_zoom : 15">
                          </my-map>
                        </div>
                      </div>
                    </div>
                    <div class="row mt-4">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <div class="input-group-text">
                            <label class="d-flex m-0">
                              آدرس تایید شده:
                            </label>
                          </div>
                        </div>
                        <div class="form-control text-left d-flex align-items-center">
                          <template v-if="currentRowData.address_status">
                            <i :class="'fa ' + statuses[currentRowData.address_status]['icon'] + ' ' + statuses[currentRowData.address_status]['color']"></i>
                            <span :class="'small ' + statuses[currentRowData.address_status]['color']">
                            &nbsp;
                              {{ statuses[currentRowData.address_status]['title'] }}</span>
                            &nbsp;
                            -
                            &nbsp;
                            <span>{{ currentRowData.document_address }}</span>
                          </template>
                          <template v-else>
                            بدون آدرس معتبر!
                          </template>
                        </div>
                      </div>
                    </div>
                  </div>
                </template>
              </div>
              <div class="modal-footer">
                <template v-if="currentRowData ">
                  <select class="form-control bg-danger text-white h-100"
                          @change.prevent="rejectLocation">
                    <option value="">رد مدرک به علت ...؟</option>
                    <option v-for="rejectReason in rejectReasons" :value="rejectReason">
                      {{ rejectReason }}
                    </option>
                  </select>
                  <button class="btn btn-success" @click.prevent="approveLocation">
                    تایید و جایگزین با موقعیت فعلی
                  </button>
                  <button type="button"
                          class="btn btn-secondary"
                          data-dismiss="modal">ببند
                  </button>
                </template>
              </div>
            </div>
          </div>
        </div>
      </template>
      <template slot="filters">
        <modal-select-seller
            :modal-key="'location-key'"
            placeholder=""
            button-caption="فیلتر فروشگاه"
            :user="user"
            :selected="null"
            @change="doFilterUser">
        </modal-select-seller>
      </template>
      <template slot="store_name" slot-scope="props">
        <a href="#" @click.prevent="filterById(props.rowData.seller_id)">
          <i class="fa fa-external-link"></i>
        </a>
        {{ props.rowData.store_name }}
      </template>
      <template slot="location_changes" slot-scope="props">
        <a href="#"
           data-toggle="modal"
           data-target="#locationFull"
           @click.prevent="showChanges(props.rowData)"
        >
          مشاهده تغییرات
          <i class="fa fa-eye"></i>
        </a>
      </template>
      <div slot="location_status" slot-scope="props" :title="statuses[props.rowData.location_status]['title']">
        <i :class="'fa ' + statuses[props.rowData.location_status]['icon'] + ' ' + statuses[props.rowData.location_status]['color']"></i>
        <p :class="'small ' + statuses[props.rowData.location_status]['color']">
          {{ statuses[props.rowData.location_status]['title'] }}</p>
      </div>
      <div slot="address_status" slot-scope="props"
           :title="props.rowData.address_status ? statuses[props.rowData.address_status]['title'] : 'بدون آدرس معتبر'">
        <template v-if="props.rowData.address_status">
          <i :class="'fa ' + statuses[props.rowData.address_status]['icon'] + ' ' + statuses[props.rowData.address_status]['color']"></i>
          <p :class="'small ' + statuses[props.rowData.address_status]['color']">
            {{ statuses[props.rowData.address_status]['title'] }}</p>
        </template>
        <template v-else>
          بدون آدرس معتبر!
        </template>
      </div>
      <div slot="description" slot-scope="props">
                <span>{{
                    props.rowData.description && props.rowData.location_status == 'r' ? props.rowData.description : ' - '
                  }}</span>
      </div>
      <div class="ltr" slot="created_at" slot-scope="props" :title="props.rowData.created_at">
        <p class="rtl">{{ props.rowData.created_at }}</p>
      </div>
      <div class="ltr" slot="checked_at" slot-scope="props" :title="props.rowData.checked_at">
        <p class="rtl">{{ props.rowData.checked_at }}</p>
      </div>
    </my-list>
  </div>
</template>

<script>
import ModalSelectSeller from "./../../sellers/ModalSelectSeller";

import myMap from "../../../MyMap";

export default {
  name: 'documents',
  components: {ModalSelectSeller, myMap},
  data: function () {
    return {
      geoChanged: false,
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
          width: '1%',
        },
        {
          name: '__slot:store_name',
          title: 'نام فروشگاه',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },

        {
          name: '__slot:location_changes',
          title: 'تغییرات لوکیشن',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:location_status',
          title: 'وضعیت لوکیشن',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center align-middle',
          width: '120px',
        },
        {
          name: '__slot:description',
          title: 'دلیل رد شدن',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:address_status',
          title: 'وضعیت آدرس',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:created_at',
          title: 'تاریخ ارسال',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center align-middle',
          width: '120px',
          sortField: 'created_at',
        },

        {
          name: '__slot:checked_at',
          title: 'تاریخ بررسی',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center align-middle',
          width: '120px',
          sortField: 'checked_at',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-center',
          dataClass: 'text-center nowrap align-middle',
          width: '10%',
        },],
      currentRowData: null,
      changeAddress: false,
      locationFull: '#',
      locationFullLoading: true,
      rejectReasons: [
        'دقیق نبودن موقعیت در نقشه',
        'عدم تطابق با آدرس پروفایل',
      ],
      statuses: {
        p: {color: 'text-warning', icon: 'fa-clock-o', title: 'در دست بررسی'},
        r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شده'},
        a: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شده'},
        e: {color: 'text-danger', icon: 'fa-times-circle', title: 'منقضی شده'},
      },
      appendParams: {
        user_id: '',
        description: '',
        location_status: '',
        address_status: ''
      },
      filters: [
        {
          name: 'location_status',
          label: 'وضعیت لوکیشن',
          options: function () {
            return [
              {text: 'لوکیشن در دست بررسی', value: 'p'},
              {text: 'لوکیشن رد شده', value: 'r'},
              {text: 'تایید شده', value: 'a'},
            ];
          }
        },
        {
          name: 'address_status',
          label: 'وضعیت آدرس',
          options: function () {
            return [
              {text: 'آدرس در دست بررسی', value: 'p'},
              {text: 'آدرس رد شده', value: 'r'},
              {text: 'تایید شده', value: 'a'},
            ];
          }
        },
        {
          name: 'description',
          label: 'ملاحظات',
          options: function () {
            return [
              {text: 'دقیق نبودن موقعیت در نقشه', value: 'دقیق نبودن موقعیت در نقشه'},
              {text: 'عدم تطابق با آدرس پروفایل', value: 'عدم تطابق با آدرس پروفایل'},
            ];
          }
        }],
    };
  },
  props: {
    'user': {
      type: Object,
      required: true
    },
  },
  methods: {
    resetGeo() {
      this.currentRowData.final_lat = this.currentRowData.changed_lat;
      this.currentRowData.final_lon = this.currentRowData.changed_lon;
      this.geoChanged = false;
      this.$refs.myMapChanged.reformat(this.currentRowData.final_lat, this.currentRowData.final_lon, true)
      if (typeof this.$refs.myMapCurrent !== "undefined" && this.currentRowData.current_lat && this.currentRowData.current_lon) {
        this.$refs.myMapCurrent.reformat(this.currentRowData.current_lat, this.currentRowData.current_lon, true)
      }
    },
    onDrag(lat, lon) {
      this.currentRowData.final_lat = lat;
      this.currentRowData.final_lon = lon;
      this.geoChanged = true;
    },
    showChanges(rD) {
      $('#locationFull').on('show.bs.modal', () => {
        this.locationFullLoading = false;
        this.currentRowData = rD;
        setTimeout(() => {
          this.resetGeo();
        }, 1000);
      });
    },
    filterById(seller_id) {
      let key = this.$root.app_url + '/admin/crm';

      let st = localStorage.getItem(key);
      st = JSON.parse(st);
      if (st && st.appendParams) {
        for (let attr in st.appendParams) {
          if (st.appendParams.hasOwnProperty(attr)) {
            st.appendParams[attr] = '';
          }
        }
      } else {
        st = {
          appendParams: {},
          currentPage: 1,
          sortOrder: {}
        };
      }

      st.appendParams.q = 'id:' + seller_id;
      localStorage.setItem(key, JSON.stringify(st));

      window.open(key);
    },
    doFilterUser: function (user) {
      this.appendParams.user_id = user;
      this.$children[0].onFilter();
    },
    rejectLocation(e) {
      let el = e.target;
      let rejectReason = el.value;
      el.value = '';
      this.$swal({
        title: 'توجه!',
        text: 'از رد مدارک انتخاب شده اطمینان دارید؟',
        type: 'question',
        showCancelButton: true,
        confirmButtonText: 'بله',
        cancelButtonText: 'خیر',
      }).then((result) => {
        if (result.value) {
          this.locationFullLoading = true;
          axios['patch'](this.apiUrl + '/reject', {
            log_id: this.currentRowData.id,
            seller_id: this.currentRowData.seller_id,
            reject_reason: rejectReason,
          })
              .then((response) => {
                this.$children[0].getState();
                this.$root.toastr.success(response.data.message);
                this.$emit('count', response.data.logs_count);
              })
              .catch((error) => {
                if (error.response) {
                  this.$root.toastr.error(error.response.statusText);
                }
              })
              .then(() => {
                this.locationFullLoading = false;
                $('#locationFull').modal('hide');
              });
        }
      }).catch(() => {
        //self.$children[0].$refs.vuetable.selectedTo = [];
      });
    },
    approveLocation() {
      this.$swal({
        title: 'توجه!',
        text: 'از تائید موقعیت مکانی انتخاب شده اطمینان دارید؟',
        type: 'question',
        showCancelButton: true,
        confirmButtonText: 'بله',
        cancelButtonText: 'خیر',
      }).then((result) => {
        if (result.value) {
          this.locationFullLoading = true;
          let currentMapData = this.$refs.myMapChanged.getMapDetails();
          let dataToSend = {
            log_id: this.currentRowData.id,
            final_lat: currentMapData.lat,
            final_lon: currentMapData.lon,
            final_zoom: currentMapData.zoom,
            seller_id: this.currentRowData.seller_id,
          };
          axios['patch'](this.apiUrl + '/approve', dataToSend)
              .then((response) => {
                this.$children[0].getState();
                this.$root.toastr.success(response.data.message);
                this.$children[0].$refs.vuetable.selectedTo = [];
                $('#locationFull').modal('hide');
                this.$emit('count', response.data.logs_count);
              })
              .catch((error) => {
                if (error.response) {
                  this.$root.fireError(error);
                }
              })
              .then(() => {
                this.locationFullLoading = false;
              });
        }
      }).catch(() => {
        //  this.$children[0].$refs.vuetable.selectedTo = [];
      });
    },
    can: function (action, model, user) {
      return this.$root.can(action, model, user);
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/locations';
    },
  },
}
</script>

<style scoped>
.modal-content {
  min-height: 250px;
}

.reset-btn {
  z-index: 500;
  left: 0;
  right: 0;
  width: max-content;
  margin: auto;
  top: 15px;
}

textarea {
  height: 45px;
}

.modal-footer select {
  width: 25%;
  margin-right: 5px !important;
}

.modal-footer .btn-success {
  margin: 0 !important;
}

.range-with-value {
  position: relative;
  margin-top: 35px;
}

.range-with-value > output:nth-of-type(1) {
  font-size: 12px;
  color: #999;
  right: 0;
  position: absolute;
  top: 20px;
}

.range-with-value > output:nth-of-type(2) {
  font-size: 12px;
  color: #999;
  left: 0;
  position: absolute;
  top: 20px;
}

.range-with-value > label {
  font-size: 13px;
  color: #333;
  right: 48.5%;
  position: absolute;
  bottom: 25px;
  margin: 0;
}
</style>
