<template>
  <div class="seller-panel mb-3">
    <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'اطلاعات فروشگاه'"/>
    <!---------------------cropper---------------------->
    <my-modal
        :modal-key="'my-cropper-modal'"
        :open="showCropperModal"
        :showType="'slideDown'">
      <div class="col-xl-8 col-sm-12 bg-white m-auto rounded"
           v-if="onCropperMounting"
      >
        <pop-up-header-box
            style="border-bottom: 1px solid lightgray;"
            @close="showCropperModal=false;"
            title="ویرایش لوگو"
        />
        <div class="pt-3 pb-3 position-relative">
          <my-cropper
              class="w-100 d-flex flex-column align-items-center justify-content-between"
              ref="myCropper"
              :options="options"
              @on-cropper-change="onCropperChange"
              @on-image-loaded="onImageLoaded"
          >
            <template slot="onStart" slot-scope="{loadImage}">
              <div class="w-100 text-center mt-5 mb-5">
                <div class="m-auto select-image-box" @click="$refs.file.click()" v-wave>
                  <input class="d-none" type="file" ref="file" @change="loadImage($event)"
                         accept="image/jpeg,image/png">
                  <span class="it it-upload-docs i-icon"></span>
                  <span class="i-text">انتخاب تصویر</span>
                </div>
              </div>
            </template>
            <template slot="onContinue" slot-scope="{loadImage}">
              <div class="w-100 text-center mt-3 mb-3">
                <button class="btn blue-btn" @click="$refs.file.click()" v-wave>
                  <input class="d-none" type="file" ref="file" @change="loadImage($event)"
                         accept="image/jpeg,image/png">
                  <i class="fa fa-plus"></i>
                  انتخاب تصویر
                </button>
                <button class="btn green-btn" @click="$refs.myCropper.$refs.cropper.rotate(90)">
                  <i class="fa fa-rotate-left"></i>
                  چرخش
                </button>
                <button class="btn green-btn" @click="$refs.myCropper.$refs.cropper.flip(true,false)">
                  <div class="d-flex justify-content-center align-items-center">
                    <span style="transform: rotate(180deg)" class="it it-arrow-left"></span>
                    |
                    <span class="it it-arrow-left"></span>
                  </div>
                </button>
              </div>
              <div class="w-100 text-right mb-0">
                <button
                    @click="showCropperModal=false;previewImage=null"
                    type="button" class="btn btn-secondary"
                    data-dismiss="modal">
                  انصراف
                </button>
                <button @click="uploadImage()" type="button" class="btn blue-btn">بارگذاری</button>
              </div>
            </template>
          </my-cropper>
          <!--          <img v-if="previewImage"-->
          <!--               style="left: 0; top:17px;border-radius: 50%"-->
          <!--               class="position-absolute"-->
          <!--               width="100"-->
          <!--               height="100"-->
          <!--               :src="previewImage"/>-->
        </div>
      </div>
    </my-modal>
    <!---------------------cropper---------------------->
    <my-modal
        :modal-key="'documents-message-modal'"
        :open="alert.show"
        :show-type="'normal'"
    >
      <message-box
          :show-confirm="true"
          :show-cancel="true"
          :confirm-btn-txt="'صفحه ی بارگذاری مدارک'"
          :cancel-btn-txt="'انصراف'"
          :message-type="alert.type"
          :message="alert.message"
          :message-key="'text'"
          :message-align="'justify'"
          @confirmed="alert.show = !alert.show ; $router.push('documents')"
          @canceled="alert.show = !alert.show"
      />
    </my-modal>
    <!---------------------cropper---------------------->
    <store-branches
    ref="storeBranches"
    />
    <!---------------------branches---------------------->
    <div class="row">
      <div class="col-xx-3 col-el-3 col-xl-4 mt-3">
        <div class="profile-card w-100 h-100 rounded overflow-hidden">
          <div
              :style="details && details.logo_src ? {backgroundImage: 'url('+details.logo_src+')'} : {backgroundImage: 'url(' + require('../assets/images/no-panel-image.png') + ')'}"
              class="img-container overflow-hidden d-flex justify-content-center align-items-center position-relative w-100 bg-gray-1">
          </div>
          <div class="cover-box w-100"></div>
          <div class="logo-image position-absolute">
            <img
                :src="[details && details.logo_src ? details.logo_src : require('../assets/images/no-panel-image.png')]"
                width="70" height="70">
            <div v-if="details"
                 @click="showCropperModal = true;onCropperMounting=true"
                 class="cursor-pointer btn-box blue-color position-absolute"
                 v-wave
            >
              <i class="it it-edit-icon"></i>
            </div>
          </div>
          <div class="waiting-logo-msg" v-if="details && details.logo_status==='p'">
            در دست بررسی!
          </div>
          <div class="profile-card-title text-center">
            <template v-if="details && details.store_name">
              {{ details.store_name }}
            </template>
          </div>
          <template v-if="details && details.social_networks">
            <div class="social-networks d-flex justify-content-center mt-3">
              <a target="_blank" v-if="details.social_networks.linkedin"
                 :href="details.social_networks.linkedin"
                 class="it it-linkedin m-2 cursor-pointer"></a>
              <a target="_blank" v-if="details.social_networks.telegram"
                 :href="details.social_networks.telegram"
                 class="it it-telegram m-2 cursor-pointer"></a>
              <a target="_blank" v-if="details.social_networks.instagram"
                 :href="details.social_networks.instagram"
                 class="it it-instagram m-2 cursor-pointer"></a>
              <a target="_blank" v-if="details.social_networks.website"
                 :href="details.social_networks.website"
                 class="it it-website m-2 cursor-pointer"></a>
            </div>
          </template>
          <template>
            <div class="map-container rounded overflow-hidden ml-auto mr-auto mt-4 mb-4 position-relative">
              <div class="geo-waiting-logo-msg"
                   v-if="details && geoDisabled && details.lat && details.lon && details.lat_lon_status==='p'">
                در دست بررسی !
              </div>
              <div v-if="geoDisabled" class="position-absolute map-cover-box"></div>
              <transition name="fade">
                <template v-if="geoDisabled">
                  <div
                      class="position-absolute map-title-box d-flex justify-content-center align-items-center">
                    <div class="btn blue-btn" @click="onLocation()" v-wave>
                      ویرایش لوکیشن
                    </div>
                  </div>
                </template>
                <template v-else>
                  <div v-if="!this.geoChanged"
                       class="position-absolute light-shadow bg-white map-title-box d-flex justify-content-center align-items-center">
                    محل فروشگاه
                  </div>
                  <div v-else
                       class="position-absolute map-title-box d-flex justify-content-center align-items-center">
                    <div @click="geoDisabled = true;resetGeo()"
                         class="btn-box blue-color position-absolute cursor-pointer"
                         v-wave
                    >
                      <i class="it it-close red-color"></i>
                    </div>
                    <div class="btn blue-btn" @click="geoDisabled = true;onData('geo')" v-wave>
                      ذخیره ی لوکیشن
                    </div>
                  </div>
                </template>
              </transition>
              <transition name="fade">
                <my-map
                    :height="400"
                    :width="300"
                    @drag="onDrag"
                    ref="myMap"
                    v-if="details && details.lat && details.lon"
                    class="position-relative map"
                    :markerDraggable="true"
                    :lat="details.lat ? details.lat : 35.6833306"
                    :lon="details.lon ? details.lon : 51.333332"
                    :zoom="details.zoom? details.zoom : 15"/>
              </transition>
            </div>
          </template>
          <div class="w-100 text-center">
            <button @click="$refs.storeBranches.show()" class="btn border-0 m-auto bg-white shadow-btn branch-btn" v-wave>
              ثبت و ویرایش شعبه ها
            </button>
          </div>
        </div>
      </div>
      <div class="col-xx-9 col-el-9 col-xl-8 mt-3 profile-details" v-if="fields">
        <div class="row" v-for="field in fields">
          <div :class="item.class" v-for="item in field">
            <div class="form-group">
              <label class="custom-label">
                {{ item.label }}
              </label>
              <br>
              <template v-if="!item.editable">
                <div class="form-control d-flex align-items-center radio-box">
                  <template v-if="details && details[item.key]">
                                        <span class="w-100" :class="!item.ltr ? 'text-left' : 'text-right'"
                                              :dir="item.ltr ? 'ltr' : 'rtl'">
                                                {{ details[item.key] }}
                                        </span>
                  </template>
                  <template v-else>
                    ثبت نشده!
                  </template>
                </div>
              </template>
              <template v-else>
                <div class="form-control d-flex align-items-center radio-box bg-white border">
                  <template v-if="item['type'] === 'switch'">
                    <my-single-scroll-check
                        v-if="details"
                        :value="details[item.key]"
                        :check-key="'my-single-scroll-check'"
                        v-model="details[item.key]"
                        @change="onData">
                    </my-single-scroll-check>
                    &nbsp;
                    <template v-if="details && details[item.key]">
                      در حالت فعال
                    </template>
                    <template v-else>
                      در حالت غیرفعال
                    </template>
                  </template>
                </div>
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import panelHeader from "../components/panelHeader";
import myMap from "../../../MyMap";
import mySingleScrollCheck from "../../../common/mySingleScrollCheck";
import messageBox from "../components/messageBox";
/************************cropper************************/
import myCropper from "../../../common/myCropper";
import myModal from "../components/myModal";
import popUpHeaderBox from "../components/popUpHeaderBox"
import storeBranches from "../components/storeBranches";
/************************cropper************************/
export default {
  data() {
    return {
      alert: {
        show: false,
        type: '',
        message: ''
      },

      /************************cropper************************/
      onCropperMounting: false,
      showCropperModal: false,
      previewImage: null,
      options: {
        cropperHeight: 250,
        src: null,
        isCircle: true,
        debounce: false, //=> Related to the changes of real time
        stencilProps: {
          //aspectRatio: 3 / 4,
          movable: true,
          resizable: true,
          //minAspectRatio: 3/4,
          //maxAspectRatio: 4/6
        },
        //defaultBoundaries:'fill',
        //priority:'visibleArea',
        //defaultVisibleArea:{width: 80,height:50,left:0,top:0,}
        //canvas:{height:256,width:256} //=> Related to size of final result
        //defaultPosition:{left:100,top:100},
        //defaultSize:{width:100,height:100}
      },
      fileUploading: false,
      /************************cropper************************/
      mobile_public: 0,
      dLat: null,
      dLon: null,
      geoDisabled: true,
      resetGeoKey: false,
      fields: [
        [
          {
            label: 'تلفن',
            class: 'col-sm-6',
            editable: false,
            key: 'tel',
            ltr: true
          },
          {
            label: 'ایمیل مدیر',
            class: 'col-sm-6',
            editable: false,
            key: 'manager_email',
            ltr: true
          },
        ],
        [
          {
            label: 'موبایل',
            class: 'col-sm-6',
            editable: false,
            key: 'mobile',
            ltr: true
          },
          {
            label: 'نمایش شماره موبایل برای عموم',
            class: 'col-sm-6',
            editable: true,
            key: 'mobile_public',
            type: 'switch',
            ltr: false
          },
        ],
        [
          {
            label: 'فکس',
            class: 'col-sm-6',
            editable: false,
            key: 'fax',
            ltr: true
          },
          {
            label: 'شهر',
            class: 'col-sm-6',
            editable: false,
            key: 'city_name',
            ltr: false
          },
        ],
        [
          {
            label: 'وبسایت',
            class: 'col-sm-6',
            editable: false,
            key: 'website',
            ltr: true
          },
          {
            label: 'تلگرام',
            class: 'col-sm-6',
            editable: false,
            key: 'telegram',
            ltr: true
          },
        ],
        [
          {
            label: 'لینکداین',
            class: 'col-sm-6',
            editable: false,
            key: 'linkedin',
            ltr: true
          },
          {
            label: 'اینستاگرام',
            class: 'col-sm-6',
            editable: false,
            key: 'instagram',
            ltr: true
          },
        ],
        [
          {
            label: 'آدرس',
            class: 'col-sm-12',
            editable: false,
            key: 'address',
            ltr: false
          },
          {
            label: 'شرح فعالیت',
            class: 'col-sm-12 text-box',
            editable: false,
            key: 'activity_description',
            ltr: false
          }
        ]
      ],
      details: null,
      geoChanged: false,
    }
  },
  name: "profile",
  components: {panelHeader, myMap, mySingleScrollCheck, myCropper, myModal, popUpHeaderBox, messageBox, storeBranches},
  methods: {
    onLocation() {
      if (!this.details.address_status) {
        this.alert = {
            icon: 'info',
          message: 'ثبت و ویرایش موقعیت مکانی تنها پس از تایید مدارک پستی امکان پذیر خواهد بود، برای بارگذاری مدارک به صفحه ی بارگذاری مدارک مراجعه کنید.',
          show: true,
        };
      } else {
        this.geoDisabled = false;
      }
    },
    /************************cropper************************/
    uploadImage() {
      if (!this.fileUploading) {
        this.$swal({
          type: "question",
          title: 'لوگوی جدید پس از تایید منتشر خواهد شد!',
          text: 'آیا مایل به آپلود لوگوی جدید هستید؟',
          showCancelButton: true,
          cancelButtonText: 'خیر',
          confirmButtonColor: '#3085d6',
          confirmButtonText: 'بله'
        }).then(async (result) => {
          if (result.value) {
            await this.onAxios();
            await this.getPageData();
          }
        });
      } else {
        this.$root.$data.toastr.warning('سیستم در حال آپلود تصویر می باشد لطفا منتظر باشید!');
      }
    },
    async onAxios() {
      this.$root.$data.generalLoadingMode = true;
      this.fileUploading = true;
      let $data = {logo_image: this.$refs.myCropper.getImageFileBase64Data()[0]};
      try {
        await axios.post('update-store-infos', $data);
        this.$root.$data.generalLoadingMode = false;
        this.fileUploading = false;
        this.$root.$data.toastr.success('فایل با موفقیت آپلود شد!');
      } catch (error) {
        this.$root.$data.generalLoadingMode = false;
        this.fileUploading = false;
        this.$root.checkAuthorized(error);
        if (error.response.status === 403 || error.response.status === 500) {
          this.showCropperModal = true;
          this.$root.$data.toastr.error(error.response.data.message);
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
      }
    },
    onCropperChange(canvas, coordinates) {
      //this.previewImage = canvas.toDataURL();
    },
    onImageLoaded(v) {
      this.options.src = v;
    },
    /************************cropper************************/
    resetGeo() {
      //this.resetGeoKey = true;
      this.geoChanged = false;
      this.details.lat = this.dLat;
      this.details.lon = this.dLon;
      this.$refs.myMap.reformat(this.details.lat, this.details.lon, true)
    },
    onDrag(lat, lon) {
      //this.details.lat = lat;this.details.lon = lon;
      this.geoChanged = true;
    },
    async onData(from) {
      try {
        if (from === 'geo') {
          let mapDetails = this.$refs.myMap.getMapDetails();
          this.details.lat = mapDetails.lat;
          this.details.lon = mapDetails.lon;
          this.details.zoom = mapDetails.zoom;
          this.details.from = 'geo';
          this.geoChanged = false;
        }
        this.$root.$data.generalLoadingMode = true;
        let response = await axios.post('update-store-infos', this.details);
        this.$root.$data.toastr.success(response.data.message);
        await this.getPageData();
        this.$root.$data.generalLoadingMode = false;
      } catch (e) {
        this.$root.checkAuthorized(e);
      }

    },
    async getPageData() {
      try {
        this.$root.$data.generalLoadingMode = true;
        let response = await axios.get('get-store-infos');
        this.details = response.data.details;
        this.dLat = this.details.lat;
        this.dLon = this.details.lon;
        this.$root.$data.generalLoadingMode = false;
      } catch (e) {
        this.$root.checkAuthorized(e);
      }
    },
  },
  props: {
    currentRouteData: {
      type: Object,
      default() {
        return null;
      },
    },
  },
  mounted() {
    this.getPageData();
  }
}
</script>

<style lang="scss" scoped>
.branch-btn{
  width: 85%;
  height: 45px;
}
.shadow-btn{
  box-shadow: 0 2px 5px 0 rgba(0, 0, 0, 0.15);
}
/****cropper****/
.select-image-box {
  cursor: pointer;
  -webkit-touch-callout: none;
  -webkit-user-select: none;
  -khtml-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
  width: 250px;
  display: flex;
  flex-direction: column;
  padding: 50px;
  border-radius: 50%;
  box-shadow: 0 2px 5px 0 rgba(0, 0, 0, 0.15);
  height: 250px;

  .i-icon {
    font-size: 90px;
    color: rgb(26, 115, 232)
  }

  .i-text {
    font-size: 20px;
    font-weight: bolder;
    margin-top: 30px;
    color: rgb(26, 115, 232);
  }
}

/****cropper****/
.map-cover-box {
  z-index: 10;
  background-color: black;
  opacity: 0.2;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
}

.text-box {
  .form-group {
    margin: 0;
  }
}

.waiting-logo-msg {
  width: max-content;
  position: absolute;
  top: 0;
  background-color: #fff9ee;
  padding: 10px;
  border-radius: 5px;
}

.geo-waiting-logo-msg {
  width: max-content;
  position: absolute;
  bottom: 15px;
  right: 0;
  left: 0;
  margin: auto;
  background-color: #fff9ee;
  padding: 10px;
  border-radius: 0.25rem !important;
  z-index: 20;
}

.fade-enter-active, .fade-leave-active {
  transition: opacity .5s
}

.fade-enter, .fade-leave-to /* .fade-leave-active below version 2.1.8 */
{
  opacity: 0
}

.cover-box {
  background-color: #f8f8f8;
  height: 35px;
  z-index: 0;
  position: relative;
}

.form-control {
  border: unset;
  min-height: 45px;
  height: max-content;
  background-color: #f8f8f8;
}

.map-container {
  width: 85%;
  height: 300px;

  .map {
    z-index: 1;
  }

  .map-title-box {
    width: max-content;

    .btn-box {
      right: -37px;
      border-radius: 50%;
    }

    z-index: 100;
    height: 35px;
    padding: 4px 15px;
    border-radius: 5px;
    left: 0;
    right: 0;
    margin: auto;
    top: 15px;
  }
}

@media (min-width: 1200px) {
  .profile-details {
    padding-right: 0;
  }
}


.profile-card {
  min-height: 250px;
  height: max-content;
  //box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.16);
  background-color: #f8f8f8;

  .img-container {
    font-size: 200px;
    background-color: white;
    height: 150px;
    background-size: cover;
    background-repeat: no-repeat;
    filter: blur(8px);
    -webkit-filter: blur(8px);
    background-position: center;
  }

  .logo-image {
    .btn-box {
      border-radius: 50%;
      top: 20px;
      right: -80px;
    }

    img {
      border-radius: 50%;
    }

    font-size: 40px;
    width: 70px;
    height: 70px;
    color: grey;
    box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.16);
    left: 0;
    right: 0;
    margin: auto;
    top: 115px;
    border-radius: 50%;
  }

  .profile-card-title {
    font-size: 16px;
    margin-top: 15px;
    font-weight: 600;
    color: #585858;
  }

  .profile-card-description {
    font-size: 14px;
    font-weight: 400;
    color: #8b8b8b;;
  }

  .social-networks {
    color: #8b8b8b;;
    text-align: center;
  }
}
</style>