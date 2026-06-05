<template>
  <div class="main-container">
    <div
        class="modal fade"
        :id="`uploadModal-${type}`"
        tabindex="-1"
        role="dialog"
        :aria-labelledby="`uploadModal-${type}Label`"
        aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content overflow-auto">
          <div class="modal-header">
            <h5 class="modal-title" :id="`uploadModal-${type}Label`">بارگذاری مدرک</h5>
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

            <slot name="extraInputWrap">
              <slot :validationErrors="validationErrors" :extraInput="extraInput"></slot>
            </slot>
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
            <div v-if="documentLoading == true" class="image-loading spinner-border text-danger"
                 role="status">
              <span class="sr-only">در حال بارگذاری...</span>
            </div>
            <template v-else>
              <template v-if="imageCount == 4">
                <img class="multiple-image" :src="intImage[0]" :alt="label + ' 1'">
                <img class="multiple-image" :src="intImage[1]" :alt="label + ' 2'">
                <img class="multiple-image" :src="intImage[2]" :alt="label + ' 3'">
                <img class="multiple-image" :src="intImage[3]" :alt="label + ' 4'">
              </template>
              <img v-else :src="intImage[0]" class="w-100" :alt="label">
            </template>

            <template v-for="(hCS, hCSI) in intConfirmationStatus" v-if="documentLoading !== true">
              <template v-if="hCS == 'r' || hCS == 'a' || hCS == 'e'">
                <template v-if="imageCount == 4">
                  <div
                      :class="'document-image-overlay document-image-overlay-small document-image-overlay-small-' + (hCSI+1)">
                                    <span>{{
                                        hCS == 'a' && intDescription[hCSI] == null ? 'تائید شد!' : intDescription[hCSI]
                                      }}</span>
                    <i v-if="hCS == 'r'"
                       class="fa fa-times text-danger float-right p-2"></i>
                    <i v-else-if="hCS == 'a'"
                       class="fa fa-check text-success float-right p-2"></i>
                  </div>
                </template>
                <template v-else>
                  <div class="document-image-overlay">
                                    <span v-if="hCS == 'a'">{{
                                        intDescription[0] == null ? 'تائید شد!' : intDescription[0]
                                      }}</span>
                    <span v-else-if="hCS == 'e'">{{ 'منقضی شد' }}</span>
                    <i v-if="hCS == 'r' || hCS == 'e'"
                       class="fa fa-times text-danger float-right p-2"></i>
                    <i v-else-if="hCS == 'a'"
                       class="fa fa-check text-success float-right p-2"></i>

                    <div class="rejected-box" v-if="hCS === 'r' || hCS === 'e'">
                      رد شد !
                    </div>
                  </div>
                </template>
              </template>
            </template>
          </div>
          <!------------here------------>
          <button
              @click="handleOpen(`#uploadModal-${type}`)"
              class="btn btn-blue w-100 mb-2"
              type="button"
              v-if="intConfirmationStatus[0] == ''">
            <i class="fa fa-upload"></i> بارگذاری
          </button>
          <label v-else-if="isPending(intConfirmationStatus) == true"
                 class="badge badge-warning w-100 to-be-confirmed">
            در دست بررسی
          </label>
          <label v-else-if="isApproved(intConfirmationStatus) == true"
                 class="badge badge-success w-100 to-be-confirmed text-white">
            <i class="it it-warranty"></i> تائید شد
          </label>
          <button
              v-else
              @click="handleOpen(`#uploadModal-${type}`)"
              class="btn btn-blue w-100 mb-2"
              type="button">
            <i class="fa fa-upload"></i> بارگذاری مجدد
          </button>
          <!------------here------------>
          <slot name="attentions"></slot>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import VueCropper from 'vue-cropperjs';
import 'cropperjs/dist/cropper.css';

export default {
  name: 'document-uploads',
  props: [
    'image', 'label', 'type', 'confirmation-status',
    'description', 'image-count', 'old-extra-input',
    'request-to', 'extra-input-ref', 'justActions', 'fileBasic', 'require', 'onUploadAlertText', 'onUploadAlertTitle'
  ],
  components: {VueCropper},
  data() {
    return {
      validationErrors: [],
      isOpen: false,
      that: this,
      intImage: [
        '/images/placeholder.png', '/images/placeholder.png',
        '/images/placeholder.png', '/images/placeholder.png',
      ],
      intConfirmationStatus: [''],
      documentSelected: false,
      documentLoading: false,
      intDescription: [],
      extraInput: {
        oldExtraInput: this.oldExtraInput
      },
    }
  },
  watch: {
    isOpen(e) {
      console.log(e)
      if (e) {
        $('.top-main').css({zIndex: 999})
        $('.floating-bar').css({zIndex: 999})
      } else {
        setTimeout(() => {
          $('.top-main').css({zIndex: 9999})
          $('.floating-bar').css({zIndex: 10000})
        }, 500)
      }
    }
  },
  methods: {
    handleOpen(id) {
      this.isOpen = true;
      $(id).modal('show');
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
          $('#uploadModal-' + thisPreview.type).modal('show');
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
    uploadImage() {
      this.validationErrors = [];
      let dataToSend = [];
      let values = [];
      for (let [key, value] of Object.entries(this.extraInput)) {
        if (key !== 'oldExtraInput') {
          dataToSend.push({[key]: value});
          values.push(key)
        }
      }
      if (typeof this.require !== 'undefined') {
        this.require.forEach((v) => {
          if (!values.includes(v.name)) {
            this.validationErrors.push(v.failed)
          }
        });
      }
      let thisPreview = this;
      if (thisPreview.$refs.cropper !== undefined && !this.validationErrors.length) {
        this.$swal({
          type: "question",
          title: this.onUploadAlertTitle ? this.onUploadAlertTitle : 'توجه',
          text: this.onUploadAlertText ? this.onUploadAlertText : 'پس از بارگذاری تصویر، تا زمانیکه در حالت «در دست بررسی» است نمیتوان آن را تغییر داد. آیا اطمینان دارید؟',
          showCancelButton: true,
          cancelButtonText: 'خیر',
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'بله'
        }).then((result) => {
          if (result.value) {
            thisPreview.documentLoading = true;
            this.$emit('loading', true);
            this.isOpen = false
            $('#uploadModal-' + thisPreview.type).modal('hide');
            //
            // let dataToSend = [];
            // for (let [key, value] of Object.entries(thisPreview.extraInput)) {
            //     if (key !== 'oldExtraInput') {
            //         dataToSend.push({[key]: value});
            //     }
            // }
            //
            let userId = $('[name="user_id"]').length ? $('[name="user_id"]').val() : null;
            let output = thisPreview.$refs.cropper.getCroppedCanvas().toDataURL();
            ///
            if (dataToSend.length) {
              dataToSend = dataToSend[0];
              dataToSend.type = thisPreview.type;
              dataToSend[thisPreview.type] = output;
              dataToSend.user_id = userId;
            } else {
              dataToSend = {
                type: thisPreview.type,
                [thisPreview.type]: output,
                user_id: userId,
              };
            }
            axios.post(this.requestTo, dataToSend)
                .then((response) => {
                  this.$emit('loading', false);
                  let putIn = thisPreview.intConfirmationStatus.length;
                  if (thisPreview.type == 'agency') {
                    for (let hCS = 0; hCS < thisPreview.intConfirmationStatus.length; hCS++) {
                      if (thisPreview.intConfirmationStatus[hCS] == '' || thisPreview.intConfirmationStatus[hCS] == 'r') {
                        putIn = hCS;
                        break;
                      }
                    }
                  } else {
                    putIn = 0;
                  }
                  thisPreview.$set(thisPreview.intConfirmationStatus, putIn, 'p');
                  thisPreview.$set(thisPreview.intImage, putIn, output);
                  thisPreview.$refs.cropper.destroy();
                  thisPreview.documentSelected = false;
                  thisPreview.extraInput = [];
                  this.$emit('uploaded')
                  setTimeout(function () {
                    thisPreview.$emit('onAfterUpload', thisPreview, 'refreshPage');
                  }, 1000);
                })
                .catch((error) => {
                  thisPreview.$root.fireError(error);
                  setTimeout(() => {
                    this.isOpen = true
                    $(`#uploadModal-${thisPreview.type}`).modal('show');
                  }, 500);
                })
                .then(() => {
                  this.$emit('loading', false);
                  thisPreview.documentLoading = false;
                });
          }
        });
      } else {
        let title = '';
        if (this.validationErrors.length) {
          title = this.validationErrors.join(" و ");
        }
        if (thisPreview.$refs.cropper === undefined) {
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
    refreshPage() {
      if (
          ($('.document-card-image img[src^="http"], .document-card-image img[src^="data:image"]').length == 2) &&
          ($('.is-valid').length == 2)
      ) {
        location.href = location.href;
      }
    },
    isPending(statuses) {
      if (this.type == 'agency') {
        let pendings = 0;
        for (let s = 0; s < 4; s++) {
          if (statuses[s] == '' || statuses[s] == undefined || statuses[s] == 'r') {
            return false;
          } else if (statuses[s] == 'p') {
            pendings++;
          }
        }
        if (pendings > 0) {
          return true;
        }
      } else {
        for (let s = 0; s <= 3; s++) {
          if (statuses[s] == 'p') {
            return true;
          }
        }
      }
      return false;
    },
    isApproved(statuses) {
      if (this.type == 'agency') {
        for (let s = 0; s < 4; s++) {
          if (statuses[s] == '' || statuses[s] == undefined || statuses[s] == 'r') {
            return false;
          }
        }
        return true;
      }
      return false;
    }
  },
  mounted() {
    $(`#uploadModal-${this.type}`).on('click', () => {
      this.isOpen = !!$(`#uploadModal-${this.type}`).hasClass('show');
    });
    this.$el.classList.remove('d-none');
    // if (this.oldExtraInput !== undefined) {
    //     for (let [key, value] of Object.entries(this.oldExtraInput)) {
    //         this.extraInput[key] = value;
    //     }
    // }
    if (this.image === false) {
      this.$set(this.intImage, 0, '/images/placeholder.png');
    } else {
      for (let i = 0; i < this.imageCount; i++) {
        if (this.image[i] !== undefined) {
          this.$set(this.intImage, i, this.image[i]['image']);
          this.$set(this.intConfirmationStatus, i, this.image[i]['status']);
          if (this.image[i]['description'] != null) {
            this.$set(this.intDescription, i, this.image[i]['description']);
          }
        } else {
          this.$set(this.intImage, i, '/images/placeholder.png');
          this.$set(this.intConfirmationStatus, i, '');
          this.$set(this.intDescription, i, null);
        }
      }
    }
  },
  beforeDestroy() {
    $('#uploadModal-' + this.type).modal('hide');
  }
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
