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
      <template slot="top" slot-scope="props">
        <div class="modal"
             id="logoFull"
             tabindex="-1"
             role="dialog"
             aria-labelledby="logoFullLabel"
             aria-hidden="true">
          <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="logoFullLabel">
                  <i class="fa fa-file"></i>
                  <template v-if="currentRowData">
                    مشاهده تغییرات در
                    {{ currentRowData.seller_store_name }}
                    <a href="#" @click.prevent="filterById(currentRowData.seller_id)">
                      <i class="fa fa-external-link"></i>
                    </a>
                  </template>
                </h5>
              </div>
              <div class="modal-body text-center">
                <div v-if="logoFullLoading === true"
                     class="image-loading spinner-border text-danger"
                     role="status">
                  <span class="sr-only">در حال بارگذاری...</span>
                </div>
                <vue-cropper class="cropper"
                             ref="cropper"
                             alt="مدرک"
                             :autoCrop="true"
                             :autoCropArea="1"
                             :wheelZoomRatio="0.4"
                             @ready="logoFullLoading = false"
                             @cropstart="cropstart"
                             @cropend="cropend"
                             @rotate="onImageEdit"
                             @rotateTo="onImageEdit"
                             @zoom="onImageEdit"
                             @cropmove="onImageEdit"
                             @crop="onImageEdit">
                </vue-cropper>
              </div>
              <div class="modal-footer">
                <select class="form-control bg-danger text-white h-100"
                        @change.prevent="rejectDocument">
                  <option value="">رد مدرک به علت ...؟</option>
                  <option v-for="rejectReason in rejectReasons" :value="rejectReason">
                    {{ rejectReason }}
                  </option>
                </select>
                <button class="btn btn-success" @click.prevent="approveLogo">تائید و جایگزینی با
                  لوگوی اصلی!
                </button>
                <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">ببند
                </button>
              </div>
            </div>
          </div>
        </div>
      </template>
      <template slot="filters">
        <modal-select-seller
            :modal-key="'logo-key'"
            placeholder=""
            button-caption="فیلتر فروشگاه"
            :user="user"
            :selected="null"
            @change="doFilterUser">
        </modal-select-seller>
      </template>
      <template slot="seller_store_name" slot-scope="props">
        <a href="#" @click.prevent="filterById(props.rowData.seller_id)">
          <i class="fa fa-external-link"></i>
        </a>
        {{ props.rowData.seller_store_name }}
      </template>
      <template slot="seller_website" slot-scope="props">
        <a target="_blank" :href="props.rowData.seller_website" rel="nofollow noopener noreferrer">
          <i class="fa fa-external-link"></i>
        </a>
        {{ props.rowData.seller_website }}
      </template>
      <div slot="uploaded" slot-scope="props">
        <a href="#">
          <img :src="props.rowData.files.uploaded"
               data-toggle="modal"
               data-target="#logoFull"
               @click.prevent="showImage(props.rowData)"
               alt="مدرک">
        </a>
      </div>
      <div slot="approved" slot-scope="props">
        <a href="#" v-if="props.rowData.files.approved">
          <img :src="props.rowData.files.approved" alt="مدرک">
        </a>
        <template v-else>
          ندارد!
        </template>
      </div>
      <div slot="file_status" slot-scope="props" :title="statuses[props.rowData.file_status]['title']">
        <i :class="'fa ' + statuses[props.rowData.file_status]['icon'] + ' ' + statuses[props.rowData.file_status]['color']"></i>
        <p :class="'small ' + statuses[props.rowData.file_status]['color']">
          {{ statuses[props.rowData.file_status]['title'] }}</p>
      </div>
      <div slot="file_description" slot-scope="props">
                <span>{{
                    props.rowData.file_description && props.rowData.file_status == 'r' ? props.rowData.file_description : ' - '
                  }}</span>
      </div>
      <div class="ltr" slot="file_created_at" slot-scope="props" :title="props.rowData.file_created_at">
        <p class="rtl">{{ props.rowData.file_created_at }}</p>
      </div>
      <div class="ltr" slot="file_checked_at" slot-scope="props" :title="props.rowData.file_checked_at">
        <p class="rtl">{{ props.rowData.file_checked_at }}</p>
      </div>
      <!----------------------------------------------------------------->
    </my-list>
  </div>
</template>

<script>
import VueCropper from 'vue-cropperjs';
import 'cropperjs/dist/cropper.css';
import ModalSelectSeller from "./../../sellers/ModalSelectSeller";

export default {
  name: 'documents',
  components: {ModalSelectSeller, VueCropper},
  data: function () {
    return {
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
          width: '1%',
        },
        {
          name: '__slot:seller_store_name',
          title: 'نام فروشگاه',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:seller_website',
          title: 'وبسایت',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },

        {
          name: '__slot:uploaded',
          title: 'لوگوی آپلود شده',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:approved',
          title: 'لوگوی تایید شده',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:file_status',
          title: 'وضعیت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center align-middle',
          width: '120px',
        },
        {
          name: '__slot:file_description',
          title: 'دلیل رد شدن',
          titleClass: 'text-center',
          dataClass: 'text-center align-middle',
        },
        {
          name: '__slot:file_created_at',
          title: 'تاریخ ارسال',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center align-middle',
          width: '120px',
          sortField: 'file_created_at',
        },

        {
          name: '__slot:file_checked_at',
          title: 'تاریخ بررسی',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center align-middle',
          width: '120px',
          sortField: 'file_checked_at',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-center',
          dataClass: 'text-center nowrap align-middle',
          width: '10%',
        },],
      currentRowData: null,
      cropping: false,
      imageEdited: false,
      logoFull: '#',
      logoFullLoading: true,
      rejectReasons: [
        'واضح نبودن تصویر',
        'رنگی نبودن تصویر',
        'ناقص بودن تصویر',
        'تصویر نامرتبط',
        'عدم تطابق نام مجموعه با لوگوی ارائه شده',
      ],
      statuses: {
        p: {color: 'text-warning', icon: 'fa-clock-o', title: 'در دست بررسی'},
        r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شد'},
        a: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شد'},
        e: {color: 'text-danger', icon: 'fa-times-circle', title: 'منقضی شد'},
      },
      appendParams: {status: '', document_type: '', user_id: '', description: ''},
      filters: [{
        name: 'status',
        label: 'وضعیت',
        options: function () {
          return [
            {text: 'در دست بررسی', value: 'p'},
            {text: 'رد شده', value: 'r'},
            {text: 'تایید شده', value: 'a'},
          ];
        }
      }, {
        name: 'description',
        label: 'ملاحظات',
        options: function () {
          return [
            {text: 'واضح نبودن تصویر', value: 'واضح نبودن تصویر'},
            {text: 'رنگی نبودن تصویر', value: 'رنگی نبودن تصویر'},
            {text: 'ناقص بودن تصویر', value: 'ناقص بودن تصویر'},
            {text: 'تصویر نامرتبط', value: 'تصویر نامرتبط'},
            {
              text: 'عدم تطابق نام مجموعه با لوگوی ارائه شده',
              value: 'عدم تطابق نام مجموعه با لوگوی ارائه شده'
            },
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
    showImage(rD) {
      $('#logoFull').on('show.bs.modal', () => {
        this.logoFullLoading = true;
        this.currentRowData = rD;
        this.$refs.cropper.replace(this.currentRowData.files.editable);
      });
    },
    onImageEdit() {
      this.imageEdited = true;
    },
    cropstart() {
      this.onImageEdit();
      this.cropping = true;
    },
    cropend() {
      self = this;
      setTimeout(function () {
        self.onImageEdit();
        self.cropping = false;
      }, 100);
    },
    fitTopLeft(canvasData, containerData) {
      if (canvasData.height + canvasData.top >= containerData.height || canvasData.top < 0) this.$refs.cropper.setCanvasData({top: 0});
      if (canvasData.width + canvasData.left >= containerData.width || canvasData.left < 0) this.$refs.cropper.setCanvasData({left: 0});
    },
    fitImage() {
      let changed = false;
      let canvasData = this.$refs.cropper.getCanvasData();
      let containerData = this.$refs.cropper.getContainerData();
      if (canvasData.height > containerData.height) {
        changed = true;
        canvasData = this.$refs.cropper.setCanvasData({height: containerData.height}).getCanvasData();
        this.fitTopLeft(canvasData, containerData);
        if (canvasData.width > containerData.width) {
          canvasData = this.$refs.cropper.setCanvasData({width: containerData.width}).getCanvasData();
          this.fitTopLeft(canvasData, containerData);
        }
      } else if (canvasData.height < canvasData.width) {
        changed = true;
        if (canvasData.width < containerData.width) {
          canvasData = this.$refs.cropper.setCanvasData({width: containerData.width}).getCanvasData();
          this.fitTopLeft(canvasData, containerData);
        }
      }
      if (canvasData.width > containerData.width) {
        changed = true;
        canvasData = this.$refs.cropper.setCanvasData({width: containerData.width}).getCanvasData();
        this.fitTopLeft(canvasData, containerData);
        if (canvasData.height > containerData.height) {
          canvasData = this.$refs.cropper.setCanvasData({height: containerData.height}).getCanvasData();
          this.fitTopLeft(canvasData, containerData);
        }
      } else if (canvasData.width < canvasData.height) {
        changed = true;
        if (canvasData.height < containerData.height) {
          canvasData = this.$refs.cropper.setCanvasData({height: containerData.height}).getCanvasData();
          this.fitTopLeft(canvasData, containerData);
        }
      }
      if (changed === false) {
        let hZoom = 0;
        let wZoom = 0;
        if (canvasData.naturalHeight > containerData.height) {
          hZoom = containerData.height / canvasData.naturalHeight;
          canvasData = this.$refs.cropper.zoomTo(hZoom).getCanvasData();
          this.fitTopLeft(canvasData, containerData);

          if (canvasData.naturalWidth > containerData.width) {
            wZoom = containerData.width / canvasData.naturalWidth;
            canvasData = this.$refs.cropper.zoomTo(wZoom).getCanvasData();
            this.fitTopLeft(canvasData, containerData);
          }
        }
        if (canvasData.naturalWidth > containerData.width) {
          wZoom = containerData.width / canvasData.naturalWidth;
          canvasData = this.$refs.cropper.zoomTo(wZoom).getCanvasData();
          this.fitTopLeft(canvasData, containerData);

          if (canvasData.naturalHeight > containerData.height) {
            hZoom = containerData.height / canvasData.naturalHeight;
            canvasData = this.$refs.cropper.zoomTo(hZoom).getCanvasData();
            this.fitTopLeft(canvasData, containerData);
          }
        }
      }
      canvasData = this.$refs.cropper.getCanvasData();
      this.$refs.cropper.setCropBoxData(canvasData);
    },
    rotate(angle) {
      this.$refs.cropper.rotate(angle);
      this.fitImage();
    },
    rotateTo(e) {
      this.$refs.cropper.rotateTo(e.target.value);
      this.fitImage();
    },
    reset() {
      this.$refs.cropper.reset();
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
    rejectDocument(e) {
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
          this.logoFullLoading = true;
          axios['patch'](this.apiUrl + '/reject', {
            file_id: this.currentRowData.file_id,
            seller_id: this.currentRowData.seller_id,
            reject_reason: rejectReason,
          })
              .then((response) => {
                this.$children[0].getState();
                this.$root.toastr.success(response.data.message);
              })
              .catch((error) => {
                if (error.response) {
                  this.$root.toastr.error(error.response.statusText);
                }
              })
              .then(() => {
                this.logoFullLoading = false;
                $('#logoFull').modal('hide');
              });
        }
      }).catch(() => {
        //self.$children[0].$refs.vuetable.selectedTo = [];
      });
    },
    approveLogo() {
      this.$swal({
        title: 'توجه!',
        text: 'از تائید مدارک انتخاب شده اطمینان دارید؟',
        type: 'question',
        showCancelButton: true,
        confirmButtonText: 'بله',
        cancelButtonText: 'خیر',
      }).then((result) => {
        if (result.value) {
          this.logoFullLoading = true;
          let dataToSend = {
            seller_id: this.currentRowData.seller_id,
          };
          if (this.imageEdited) {
            dataToSend.editedImage = this.$refs.cropper.getCroppedCanvas().toDataURL("image/jpeg");
          }
          axios['patch'](this.apiUrl + '/approve', dataToSend)
              .then((response) => {
                this.$children[0].getState();
                this.$root.toastr.success(response.data.message);
                this.$children[0].$refs.vuetable.selectedTo = [];
                $('#logoFull').modal('hide');
              })
              .catch((error) => {
                if (error.response) {
                  this.$root.fireError(error);
                }
              })
              .then(() => {
                this.logoFullLoading = false;
              });
        }
      }).catch(() => {
        this.$children[0].$refs.vuetable.selectedTo = [];
      });
    },
    can: function (action, model, user) {
      return this.$root.can(action, model, user);
    },
    publishItem: function (data, index) {
      return this.$children[0].publishItem(data, index);
    },
    hideImage() {
      this.logoFullLoading = true;
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/logos';
    },
  },
  mounted() {
    let self = this;
    $('#logoFull').on('hidden.bs.modal', this.hideImage).on('hide.bs.modal', function () {
      if (self.cropping) return false;
    });
  }
}
</script>

<style scoped>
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
