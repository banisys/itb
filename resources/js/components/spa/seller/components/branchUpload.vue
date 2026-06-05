<template>
  <div class="main-container">
    <div
        class="modal fade"
        :id="`uploadModal-${branchId}`"
        tabindex="-1"
        role="dialog"
        :aria-labelledby="`uploadModal-${branchId}Label`"
        aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content overflow-auto">
          <div class="modal-header">
            <h5 class="modal-title" :id="`uploadModal-${branchId}Label`">بارگذاری مدرک</h5>
          </div>
          <div class="modal-body mx-auto w-100">
            <vue-cropper
                class="cropper"
                v-if="documentSelected"
                ref="cropper"
                alt="تصویر مدرک"
                :autoCrop="true"
                :autoCropArea="1"
                :zoomable="false"
                :zoomOnTouch="false"
                :zoomOnWheel="false"
                :movable="false"
                @ready=""
                @cropstart="$root.cropstart(that)"
                @cropend="$root.cropend(that)">
            </vue-cropper>
            <div class="w-100 text-center" v-else>
              <img class="mb-3" src="/images/placeholder.png" width="200" height="200" :alt="label">
            </div>
            <div class="w-100 text-center mb-3">
              <label class="btn btn-blue mb-0">
                <i class="fa fa-plus"></i>
                انتخاب تصویر
                <input class="d-none" type="file" accept="image/jpeg,image/png"
                       @change="previewImage">
              </label>
              <button
                  v-if="documentSelected"
                  class="btn btn-info"
                  @click.prevent="$root.rotate(-90, that)">
                چرخش
                <i class="fa fa-rotate-left"></i>
              </button>
            </div>
            <textarea
                class="form-control document-extra-input"
                name="address"
                v-model="address"
                placeholder="نشانی"
                rows="2">
            </textarea>
            <div class="invalid-feedback mb-1" v-if="validationErrors.length">
              <div v-for="error in validationErrors">
                {{ error }}
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="isOpen = false"
                    data-dismiss="modal">
              انصراف
            </button>
            <button type="button" class="btn btn-blue" @click.prevent="uploadImage()">بارگذاری
            </button>
          </div>
        </div>
      </div>
    </div>
    <template v-if="!justActions">
      <div class="document-card rounded overflow-hidden border">
        <div class="rounded-top p-2 bg-secondary document-card-header" v-html="label"></div>
        <div class="pr-3 pl-3 pt-0">
          <div class="mb-3 document-card-image">
            <div v-if="loading" class="image-loading spinner-border text-danger"
                 role="status">
              <span class="sr-only">در حال بارگذاری...</span>
            </div>
            <template v-else>
              <img :src="image" class="w-100" :alt="label">
            </template>
            <!------------------------>
            <template v-if="confirmationStatus">
              <div class="document-image-overlay">
                <div v-if="confirmationStatus === 'a'">
                  تائید شده !
                </div>
                <div v-else-if="confirmationStatus === 'e'">
                  منقضی شده
                </div>
                <i v-if="confirmationStatus === 'r' || confirmationStatus === 'e'"
                   class="fa fa-times text-danger float-right p-2"></i>
                <i v-else-if="confirmationStatus === 'a'"
                   class="fa fa-check text-success float-right p-2"></i>

                <div class="rejected-box" v-if="confirmationStatus === 'r' || confirmationStatus === 'e'">
                  رد شد !
                </div>
              </div>
            </template>
            <!------------------------>
          </div>
          <!------------here------------>
          <button
              @click="handleOpen(`#uploadModal-${branchId}`)"
              class="btn btn-blue w-100 mb-2"
              type="button"
              v-if="!confirmationStatus">
            <i class="fa fa-upload"></i> بارگذاری
          </button>
          <label v-else-if="confirmationStatus === 'p'"
                 class="badge badge-warning w-100 to-be-confirmed">
            در دست بررسی
          </label>
          <label v-else-if="confirmationStatus === 'a'"
                 class="badge badge-success w-100 to-be-confirmed text-white">
            <i class="it it-warranty"></i> تائید شده
          </label>
          <button
              v-else
              @click="handleOpen(`#uploadModal-${branchId}`)"
              class="btn btn-blue w-100 mb-2"
              type="button">
            <i class="fa fa-upload"></i> بارگذاری مجدد
          </button>
          <ul class="list-unstyled text-left p-0 mb-2 document-card-attentions" slot="attentions">
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> حداکثر حجم مجاز 1 مگابایت می باشد.</small>
            </li>
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> یک مدرک جهت احراز آدرس پستی (دقیق)</small>
            </li>
            <li>
              <i class="fa fa-info text-primary fa-sm"></i>
              <small class="text-secondary"> تصویر باید رنگی باشد.</small>
            </li>
          </ul>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import 'cropperjs/dist/cropper.css';
import VueCropper from 'vue-cropperjs';

export default {
  name: 'document-uploads',
  props: ['type', 'justActions', 'label', 'require', 'document', 'branchId'],
  components: {VueCropper},
  data() {
    return {
      address: null,
      that: this,
      validationErrors: [],
      isOpen: false,
      loading: false,
      image: '/images/placeholder.png',
      confirmationStatus: null,
      documentSelected: false,
    }
  },
  methods: {
    handleOpen(id) {
      this.isOpen = true;
      $(id).modal('show');
    },

    uploadImage() {
      if (typeof this.$refs.cropper === "undefined") {
        this.$root.toastr.error('فیلد تصویر نمی تواند خالی باشد !');
        return false;
      }
      if (!this.address) {
        this.$root.toastr.error('فیلد آدرس نمی تواند خالی باشد !');
        return false;
      }
      let output = this.$refs.cropper.getCroppedCanvas().toDataURL();
      this.validationErrors = [];
      if (this.$refs.cropper !== undefined && !this.validationErrors.length) {
        this.$swal({
          type: "question",
          title: 'توجه',
          text: 'پس از بارگذاری تصویر، تا زمانیکه در حالت « در دست بررسی » است نمیتوان آن را تغییر داد. آیا اطمینان دارید؟',
          showCancelButton: true,
          cancelButtonText: 'خیر',
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'بله'
        }).then((result) => {
          if (result.value) {
            this.loading = true;
            this.$emit('loading', true);
            this.isOpen = false
            $('#uploadModal-' + this.branchId).modal('hide');
            let data = {
              type: this.type,
              address: this.address,
              branch_id: this.branchId
            };
            data[this.type] = output;
            axios.post('seller-documents', data)
                .then((r) => {
                  this.$emit('loading', false);
                  this.$refs.cropper.destroy();
                  this.documentSelected = false;
                  this.extraInput = [];
                  this.$emit('uploaded')
                  //setTimeout(() => {this.$emit('onAfterUpload', this, 'refreshPage');}, 1000);
                })
                .catch((error) => {
                  this.$root.fireError(error);
                  setTimeout(() => {
                    this.isOpen = true
                    $(`#uploadModal-${this.branchId}`).modal('show');
                  }, 500);
                })
                .then(() => {
                  this.$emit('loading', false);
                  this.loading = false;
                });
          }
        });
      } else {
        let title = '';
        if (this.validationErrors.length) {
          title = this.validationErrors.join(" و ");
        }
        if (this.$refs.cropper === undefined) {
          title = ' تصویری انتخاب نشده است! ' + title;
        }
        this.isOpen = true
        this.$swal({
          type: "warning",
          title: title,
          text: 'لطفا به ارور ها توجه کرده و مجددا امتحان کنید!',
          showCancelButton: false,
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'متوجه شدم!'
        })
      }
    },

    previewImage(event) {
      let thisPreview = this;
      let image = event.target;
      if (image.files && image.files[0]) {

        if (image.files[0].size > 1024000) {
          thisPreview.$root.toastr.error('حجم تصویر نباید بیش از 1 مگابایت باشد.');
        } else if (
            image.files[0].type != 'image/png' &&
            image.files[0].type != 'image/x-png' &&
            image.files[0].type != 'image/jpeg' &&
            image.files[0].type != 'image/jpg'
        ) {
          thisPreview.$root.toastr.error('لطفا تصاویری با پسوند jpg و یا png انتخاب نمائید.');
        } else {
          $('#uploadModal-' + thisPreview.branchId).modal('show');
          thisPreview.documentSelected = true;
          let reader = new FileReader();
          reader.onload = e => {
            let temp = new Image();
            temp.src = e.target.result;
            temp.onload = () => {
              thisPreview.$refs.cropper.replace(e.target.result);
            }
          };

          reader.readAsDataURL(image.files[0]);
          image.value = null;
        }
      }
    },
  },

  watch: {
    document: {
      handler(document) {
        if (document) {
          this.confirmationStatus = document.status;
          this.address = document.address;
          this.image = document.image;
        }
      }
    }
  },
  mounted() {
    $(`#uploadModal-${this.branchId}`).on('click', () => {
      this.isOpen = !!$(`#uploadModal-${this.branchId}`).hasClass('show');
    });
    if (this.document) {
      this.confirmationStatus = this.document.status;
      this.address = this.document.address;
      this.image = this.document.image;
    }
  },
}
</script>

<style type="text/css" scoped>
.cropper {
  width: 95%;
}

.btn-blue {
  background-color: #1a73e8 !important;
  border-color: #1a73e8 !important;
  color: white;
}

.main-container {
  height: 100%;
}

[id^="uploadModal"] .modal-footer > button {
  margin: 0 !important;
  margin-left: 3px !important;
  margin-right: 3px !important;
  direction: rtl;
}

[id^="uploadModal"] .modal-footer > button:nth-of-type(2) {
  margin-right: auto !important;
  direction: rtl;
}

.font-size-10 {
  font-size: 10px;
}

.font-size-12 {
  font-size: 12px;
}

.font-size-13 {
  font-size: 13px;
}

.document-card {
  /*border: 1px solid #a8a8a8;*/
  border-top-right-radius: 8px;
  border-top-left-radius: 8px;
  min-height: max-content;
  height: 100%;
}

.document-card-header {
  font-size: 14px;
  font-weight: bold;
  background-color: #fff !important;
  height: max-content;
  text-align: center;
  /*border-top-right-radius: 5px;*/
  /*border-top-left-radius: 5px;*/
  color: #6c757d;
  /*display: flex;*/
  /*align-items: center;*/
  /*justify-content: center;*/
}

@media (min-width: 992px) and (max-width: 1199px) {
  .document-card-header {
    font-size: 11px;
  }
}

.document-card-image {
  position: relative;
  height: 200px;
  border-radius: 5px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.document-card-image img {
  position: absolute;
  width: 100%;
  height: 100%;
  padding: 1px;
  border-radius: 5px;
}

.multiple-image {
  width: 50% !important;
  height: 50% !important;
}

.document-card-image .multiple-image:nth-of-type(1) {
  border-top-left-radius: 0 !important;
  border-bottom-left-radius: 0 !important;
  border-bottom-right-radius: 0 !important;
  top: 1px;
  right: 1px;
  padding-left: 0.5px;
}

.document-card-image .multiple-image:nth-of-type(2) {
  border-top-right-radius: 0 !important;
  border-bottom-left-radius: 0 !important;
  border-bottom-right-radius: 0 !important;
  top: 1px;
  left: 1px;
  padding-right: 0.5px;
}

.document-card-image .multiple-image:nth-of-type(3) {
  border-top-right-radius: 0 !important;
  border-top-left-radius: 0 !important;
  border-bottom-left-radius: 0 !important;
  bottom: 1px;
  right: 1px;
  padding-left: 0.5px;
}

.document-card-image .multiple-image:nth-of-type(4) {
  border-top-right-radius: 0 !important;
  border-top-left-radius: 0 !important;
  border-bottom-right-radius: 0 !important;
  bottom: 1px;
  left: 1px;
  padding-right: 0.5px;
}

.document-card-image .document-image-overlay {
  background: #0007;
  width: 100%;
  height: 100%;
  position: absolute;
  color: #fff;
  border-radius: 5px;
}

.document-card-image .document-image-overlay-small {
  width: 49.2%;
  height: 49%;
  text-align: center;
  font-size: 12px;
}

.document-card-image .document-image-overlay-small-1 {
  border-top-left-radius: 0 !important;
  border-bottom-left-radius: 0 !important;
  border-bottom-right-radius: 0 !important;
  top: 2px;
  right: 2px;
}

.document-card-image .document-image-overlay-small-2 {
  border-top-right-radius: 0 !important;
  border-bottom-left-radius: 0 !important;
  border-bottom-right-radius: 0 !important;
  top: 2px;
  left: 2px;
}

.document-card-image .document-image-overlay-small-3 {
  border-top-right-radius: 0 !important;
  border-top-left-radius: 0 !important;
  border-bottom-left-radius: 0 !important;
  bottom: 2px;
  right: 2px;
}

.document-card-image .document-image-overlay-small-4 {
  border-top-right-radius: 0 !important;
  border-top-left-radius: 0 !important;
  border-bottom-right-radius: 0 !important;
  bottom: 2px;
  left: 2px;
}

.document-card-image .document-image-overlay span {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}

.croppie-container {
  overflow: hidden;
}

.to-be-confirmed {
  line-height: 2.07;
  color: #515151;
  font-size: 0.9rem;
  font-weight: 400;
}

.to-be-confirmed.badge-warning {
  background-color: #e4e4e4;
}
</style>
