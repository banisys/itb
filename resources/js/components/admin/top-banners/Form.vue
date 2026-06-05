<template>
  <div class="card">
    <div class="card-body">
      <div class="col-12">
        <div class="row">
          <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="form-group">
              <label for="title" class="col-form-label">
                <strong>عنوان
                <span class="text-danger">*</span></strong></label>
              <div class="input-group">
                  <input type="text" id="title" class="form-control" v-model="item.title">
              </div>
            </div>
          </div>
          <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <label for="status" class=" col-form-label"><strong>وضعیت</strong></label>
            <select id="status" name="status" v-model="item.status" class="form-control">
              <option value="">وضعیت</option>
              <option value="s">رد شده</option>
              <option value="p">تایید شده</option>
              <option value="u">بررسی نشده</option>
            </select>
          </div>
        </div>
      </div>
      <div class="col-12">
        <div class="row">
          <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="form-group">
              <label for="link" class="col-form-label">
                <strong>لینک
                  <span class="text-danger">*</span></strong></label>
              <div class="input-group">
                <input type="text" id="link" class="form-control" v-model="item.link">
              </div>
            </div>
          </div>
          <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="form-group">
              <label for="alt" class="col-form-label">
                <strong>متن جایگزین
                  <span class="text-danger">*</span></strong></label>
              <div class="input-group">
                <input type="text" id="alt" class="form-control" v-model="item.alt">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12">
        <div class="row">
          <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <div class="form-group">
              <label for="link" class="col-form-label">
                <strong>رنگ پس زمینه</strong></label>
              <div class="input-group">
                <input type="text" id="back_color" class="form-control" v-model="item.back_color">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12">
        <div class="row">
          <!-- desktop image -->
          <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <label for="desktop_image" class="col-form-label"><strong>تصویر JPG دسکتاپ</strong></label>
            <div class="input-group">
              <div class="custom-file">
                <input type="file" id="desktop_image" class="custom-file-input" @change="onChangeImageInput('d')">
                <label for="desktop_image" class="custom-file-label en">{{ image_desktop_file_name }}</label>
              </div>
              <div class="input-group-append">
                <button type="button" class="btn btn-danger" :disabled="!image_desktop_file_name" @click.prevent="resetSelectImage">
                  <i class="fa fa-close"></i> پاکسازی
                </button>
              </div>
            </div>
            <div class="image_preview text-center">
              <img v-if="!image_desktop_file_src && item && item.desktop_jpg_url" :src="baseImageUrl + item.desktop_jpg_url" />
              <img v-else-if="image_desktop_file_src" :src="image_desktop_file_src" />
              <template v-else></template>
            </div>
          </div>
          <!-- mobile image -->
          <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
            <label for="mobile_image" class="col-form-label"><strong>تصویر JPG موبایل</strong></label>
            <div class="input-group">
              <div class="custom-file">
                <input type="file" id="mobile_image" class="custom-file-input" @change="onChangeImageInput('m')">
                <label for="mobile_image" class="custom-file-label en">{{ image_mobile_file_name }}</label>
              </div>
              <div class="input-group-append">
                <button type="button" class="btn btn-danger" :disabled="!image_mobile_file_name" @click.prevent="resetSelectImage">
                  <i class="fa fa-close"></i> پاکسازی
                </button>
              </div>
            </div>
            <div class="image_preview text-center">
              <img v-if="!image_mobile_file_src && item && item.mobile_jpg_url" :src="baseImageUrl + item.mobile_jpg_url" />
              <img v-else-if="image_mobile_file_src" :src="image_mobile_file_src" />
              <template v-else></template>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <div class="row no-gutters form-buttons">
        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
          <button class="btn btn-primary" @click.prevent="save('apply')"
                  :disabled="$root.loading">
            <i class="fa fa-save"></i> ذخیره</button>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
          <button class="btn btn-info" @click.prevent="save('save-close')"
                  :disabled="$root.loading">
            <i class="fa fa-save"></i> ذخیره و بستن</button>
        </div>
        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
          <button class="btn btn-danger" @click.prevent="cancel"><i class="fa fa-close"></i> انصراف</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'
export default {
  name: "admin-top-banner-form",
  props: {
    formData: {
      type: Object,
      default() {
        return {};
      }
    },
    type: {
      type: String,
      default() {
        return 'create';
      }
    }
  },
  data(){
    return {
      image_desktop_file_name: '',
      image_desktop_file_src: null,
      image_mobile_file_name: '',
      image_mobile_file_src: null,
      item: {
        title: '',
        status: false,
        link: '',
        alt: '',
        back_color: ''
      },
    }
  },
  methods: {
    onChangeImageInput(type) {
      let self = this;
      let img = '';
      if (type === 'd'){
        img = '#desktop_image';
      }else if(type === 'm'){
        img = '#mobile_image';
      }
      let element = $('input[type="file"]'+img)[0];
      if (element.files[0]) {
        if (type === 'd'){
          self.image_desktop_file_name = element.files[0].name;
        }else if(type === 'm'){
          self.image_mobile_file_name = element.files[0].name;
        }

        let reader = new FileReader();
        reader.onload = function (e) {
          if (element.files[0].type === 'video/mp4') {
            if (type === 'd'){
              self.video_desktop_file_name = e.target.result;
            }else if(type === 'm'){
              self.video_mobile_file_name = e.target.result;
            }
          } else {
            if (type === 'd'){
              self.image_desktop_file_src = e.target.result;
            }else if(type === 'm'){
              self.image_mobile_file_src = e.target.result;
            }
          }
        };
        reader.readAsDataURL(element.files[0]);
      }
    },
    resetSelectImage(type) {
      let img = ''
      if (type === 'd'){
        img = '#desktop_image';
      }else if(type === 'm'){
        img = '#mobile_image';
      }
      $('input[type="file"]'+img)[0].value = '';
      if (type === 'd'){
        this.image_desktop_file_src = null;
        this.image_desktop_file_name = '';
      }else if(type === 'm'){
        this.image_mobile_file_src = null;
        this.image_mobile_file_name = '';
      }

    },
    save(save) {
      switch (this.type) {
        case 'create':
          this.store(save);
          break;
        case 'edit':
          this.update(save);
          break;
      }
    },
    store(save){
      let self = this;
      let formdata = new FormData();
      let mobile_elem = $('input[type="file"]#mobile_image')[0];
      let desktop_elem = $('input[type="file"]#desktop_image')[0];
      formdata.append('mobile_jpg', mobile_elem.files[0]);
      formdata.append('desktop_jpg', desktop_elem.files[0]);
      formdata.append('data', JSON.stringify(self.item));
      self.$root.loading = true;
      axios.post(self.apiUrl, formdata)
          .then((response) => {
            self.$root.loading = false;
            switch (save) {
              case 'apply':
                window.location.href = 'admin/top-banners/'+ response.data.item.id+ '/edit'
                break;
              case 'save-close':
                window.location.href = 'admin/top-banners'
                break;
            }
          })
          .catch((error) => {
            self.$root.fireError(error);
          });
      // post with _method = put means put. this is a patch for using put method with FormData
      self.$root.loading = true;
    },
    update(save) {
      let self = this;
      let formdata = new FormData();
      let mobile_elem = $('input[type="file"]#mobile_image')[0];
      let desktop_elem = $('input[type="file"]#desktop_image')[0];
      formdata.append('mobile_jpg', mobile_elem.files[0]);
      formdata.append('desktop_jpg', desktop_elem.files[0]);
      formdata.append("_method", "PUT");
      formdata.append('data', JSON.stringify(self.item));
      axios.post(self.apiUrl + "/" + self.item.id, formdata)
          .then((response) => {
            self.$root.loading = false;
            switch (save) {
              case 'apply':
                window.location.href = 'admin/top-banners/'+ response.data.item.id+ '/edit'
                break;
              case 'save-close':
                window.location.href = 'admin/top-banners'
                break;
            }
          })
          .catch((error) => {
            self.$root.fireError(error);
          });
      // post with _method = put means put. this is a patch for using put method with FormData
      self.$root.loading = true;
      // post with _method = put means put. this is a patch for using put method with FormData
      self.$root.loading = true;
    }
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/top-banners';
    },
    baseImageUrl: function (){
      return this.$root.siteUrl + 'storage/top-banners/' + this.item.id + '/'
    }
  },
  mounted() {
    console.log(this.type)
    if (this.formData) {
      this.item = this.formData;
    }
  }
}
</script>

<style scoped>
  .image_preview {
    max-width: 100%;
    overflow: hidden;
    margin-top: 15px;
  }
  .image_preview img {
    max-width: 100%;
    margin: auto;
  }
</style>