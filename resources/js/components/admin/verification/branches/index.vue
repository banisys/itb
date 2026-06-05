<template>
  <div>
    <my-list
        ref="myList"
        table-class="table-responsive table-hover table-sm"
        model="Document"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :search="false"
        :append-params="appendParams"
        :default-custom-actions="['delete']"
        :filters="filters"
        :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]"
    >
      <template slot="top">
        <modal
            @refresh="$refs.myList.refresh()"
            ref="modal"
        />
      </template>
      <template slot="filters">
        <modal-select-seller
            :modal-key="'users-key'"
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
      <div slot="uploaded_document" slot-scope="props">
        <img  @click="onRowClicked(props.rowData)" width="100" height="100" :src="props.rowData.document_image" alt="مدرک آپلود شده">
      </div>
      <div slot="branch_status" slot-scope="props"
           :title="props.rowData.branch_status ? statuses[props.rowData.branch_status]['title'] : 'بدون آدرس معتبر'">
        <template v-if="props.rowData.branch_status">
          <i :class="'fa ' + statuses[props.rowData.branch_status]['icon'] + ' ' + statuses[props.rowData.branch_status]['color']"></i>
          <p :class="'small ' + statuses[props.rowData.branch_status]['color']">
            {{ statuses[props.rowData.branch_status]['title'] }}</p>
        </template>
        <template v-else>
          بدون آدرس معتبر!
        </template>
      </div>
      <div slot="branch_description" slot-scope="props">
                <span>{{
                    props.rowData.branch_description && props.rowData.branch_status === 'r' ? props.rowData.branch_description : ' - '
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
import modal from "./components/modal";
import mixin from "./components/mixin"

export default {
  name: 'documents',
  mixins: [mixin],
  components: {ModalSelectSeller, myMap, modal},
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
          name: '__slot:uploaded_document',
          title: 'مدرک آپلود شده',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:branch_status',
          title: 'وضعیت شعبه',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:branch_description',
          title: 'توضیحات ادمین',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:created_at',
          title: 'تاریخ ارسال',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:checked_at',
          title: 'تاریخ بررسی',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-center',
          dataClass: 'text-center nowrap align-middle',
          width: '10%',
        },
      ],
      currentRowData: null,
      changeAddress: false,
      branchFull: '#',
      branchFullLoading: true,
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
      statuses: {
        w: {color: 'text-warning', icon: 'fa-clock-o', title: 'در انتظار آپلود مدرک'},
        r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شده'},
        a: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شده'},
        s: {color: 'text-warning', icon: 'fa-times-circle', title: 'در دست بررسی'},
      },
      appendParams: {
        user_id: '',
        description: '',
        status: '',
      },
      filters: [
        {
          name: 'status',
          label: 'وضعیت شعبه',
          options: function () {
            return [
              {text: 'لوکیشن در دست بررسی', value: 's'},
              {text: 'لوکیشن رد شده', value: 'r'},
              {text: 'تایید شده', value: 'a'},
            ];
          }
        },
        {
          name: 'description',
          label: 'ملاحظات',
          options: function () {
            return [
              {text: 'واضح نبودن تصویر مدرک', value: 'واضح نبودن تصویر مدرک'},
              {text: 'رنگی نبودن تصویر مدرک', value: 'رنگی نبودن تصویر مدرک'},
              {text: 'ناقص بودن تصویر مدرک', value: 'ناقص بودن تصویر مدرک'},
              {text: 'تصویر مدرک نامرتبط', value: 'تصویر مدرک نامرتبط'},
              {text: 'تصویر مدرک فاقد اعتبار', value: 'تصویر مدرک فاقد اعتبار'},
              {text: 'عدم تطابق تصویر مدرک همراه با آدرس وارد شده', value: 'عدم تطابق تصویر مدرک همراه با آدرس وارد شده'},
              {text: 'عدم وجود آدرس دقیق در تصویر مدرک', value: 'عدم وجود آدرس دقیق در تصویر مدرک'},
              {text: 'عدم تطابق نام مجموعه با مدرک ارائه شده', value: 'عدم تطابق نام مجموعه با مدرک ارائه شده'},
              {text: 'دقیق نبودن موقعیت در نقشه', value: 'دقیق نبودن موقعیت در نقشه'},
              {text: 'عدم تطابق موقعیت در نقشه با تصویر مدرک', value: 'عدم تطابق موقعیت در نقشه با تصویر مدرک'},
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
    onRowClicked(data) {
      this.$refs.modal.show(data);
    },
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
      $('#branchFull').on('show.bs.modal', () => {
        this.branchFullLoading = false;
        this.currentRowData = rD;
        setTimeout(() => {
          this.resetGeo();
        }, 1000);
      });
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
          this.branchFullLoading = true;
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
                this.branchFullLoading = false;
                $('#branchFull').modal('hide');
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
          this.branchFullLoading = true;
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
                $('#branchFull').modal('hide');
                this.$emit('count', response.data.logs_count);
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
    can: function (action, model, user) {
      return this.$root.can(action, model, user);
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/branches';
    },
  },
}
</script>

<style scoped>
.lat-lon-box {
  text-overflow: ellipsis;
  overflow: hidden;
  width: 160px;
  height: 1.2em;
  white-space: nowrap;
}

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