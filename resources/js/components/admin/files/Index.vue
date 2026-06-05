<template>
  <div class="row">

    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12" style="border-bottom:1px dashed #cccccc;">
      <template v-if="fileableType === 'seller'">

        <div class="form-group row">
          <label for="file_logo" class="col-sm-2 col-form-label"><strong>آپلود لوگو</strong></label>
          <div class="col-sm-10">
            <div class="input-group">
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="file_logo"
                       @change="onChange" :disabled="!canUpload(1)">
                <label class="custom-file-label" for="file">{{ filename_logo }}</label>
              </div>
              <div class="input-group-append">
                <button class="btn btn-success" :disabled="!canUpload(1)" type="button" @click.prevent="upload(1)">
                  آپلود
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="form-group row">
          <label for="file_user_avatar" class="col-sm-2 col-form-label"><strong>آپلود آواتار کاربر</strong></label>
          <div class="col-sm-10">
            <div class="input-group">
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="file_user_avatar"
                       @change="onChange" :disabled="!canUpload(0)">
                <label class="custom-file-label" for="file">{{ filename_user_avatar }}</label>
              </div>
              <div class="input-group-append">
                <button class="btn btn-success" :disabled="!canUpload(0)" type="button" @click.prevent="upload(0)">
                  آپلود
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="form-group row">
          <label for="file_manager_avatar" class="col-sm-2 col-form-label"><strong>آپلود آواتار مدیر</strong></label>
          <div class="col-sm-10">
            <div class="input-group">
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="file_manager_avatar"
                       @change="onChange" :disabled="!canUpload(2)">
                <label class="custom-file-label" for="file">{{ filename_manager_avatar }}</label>
              </div>
              <div class="input-group-append">
                <button class="btn btn-success" :disabled="!canUpload(2)" type="button" @click.prevent="upload(2)">
                  آپلود
                </button>
              </div>
            </div>
          </div>
        </div>

      </template>

      <template v-else>
        <div class="form-group row">
          <label for="file" class="col-sm-2 col-form-label"><strong>آپلود تصویر</strong></label>
          <div class="col-sm-10">
            <div class="input-group">
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="file"
                       @change="onChange" :disabled="!canUpload()">
                <label class="custom-file-label" for="file">{{ filename }}</label>
              </div>
              <div class="input-group-append">
                <button class="btn btn-success" :disabled="!canUpload()" type="button" @click.prevent="upload">
                  آپلود
                </button>
              </div>
            </div>
          </div>
        </div>
      </template>
    </div>

    <div class="col-xl-8 col-lg-7 col-md-6 col-sm-6" style="border-left:1px dashed #cccccc;padding-top:20px;">
      <my-list
          :show-params-bar="false"
          :show-top-pagination="false"
          :sort-order="[{field: 'ordering', sortField: 'ordering', direction: 'asc'}]"
          :init-data="initData"
          model="File"
          load-on-start
          :api-url="apiUrl"
          :fields="fields"
          :user="user"
          :use-state="false"
          :append-params="appendParams"
          :filters="filters"
          row-class="col-xl-3 col-lg-3 col-md-4 col-sm-6"
          table-class="table-div"
          @row-clicked="onRowClicked"
          search
          detail-row-component="file-detail-row">

        <template slot="image" slot-scope="props">
          <div :class="'media-center-item' + ((active && active.id === props.rowData.id) ? ' active' : '')"
               :style="'background-image:url(' + props.rowData.url['small'] + ');'">
            <button v-if="can('delete')" title="حذف" class="btn btn-sm btn-danger"
                    @click.prevent="deleteItem(props.rowData, props.rowIndex)"><i class="fa fa-trash"></i>
            </button>
          </div>
        </template>

      </my-list>
    </div>
    <div class="col-xl-4 col-lg-5 col-md-6 col-sm-6" style="padding-top:20px;">
      <div v-if="active">
        <div>
          <span><strong>نام فایل:</strong></span>
          <span class="en" dir="ltr">{{ active.path }}</span>
        </div>
        <div>
          <span><strong>آدرس:</strong></span>
          <a :href="active.url['original']" class="en" dir="ltr" target="_blank">
            {{ active.url['original'] }}
          </a>
        </div>
        <div>
          <span><strong>تاریخ بارگذاری:</strong></span>
          <span class="en" dir="ltr">{{ active.created_at }}</span>
        </div>
        <hr/>
      </div>
      <div>
        <div class="form-group row">
          <label for="link" class="col-sm-4 col-form-label"><strong>لینک تصویر</strong></label>
          <div class="col-sm-8">
            <input v-model="form.link" type="text" placeholder="لینک تصویر" id="link" class="form-control en"
                   :disabled="active === null"/>
          </div>
        </div>
      </div>
      <div>
        <div class="form-group row">
          <label for="link_target" class="col-sm-4 col-form-label"><strong>نوع بازشدن لینک</strong></label>
          <div class="col-sm-8">
            <select v-model="form.link_target" placeholder="نوع بازشدن لینک" id="link_target" class="form-control"
                    :disabled="active === null">
              <option value="">عادی</option>
              <option value="_blank">در تب جدید</option>
            </select>
          </div>
        </div>
      </div>
      <div>
        <div class="form-group row">
          <label for="alt" class="col-sm-4 col-form-label"><strong>متن جایگزین</strong></label>
          <div class="col-sm-8">
            <input v-model="form.alt" type="text" placeholder="متن جایگزین" id="alt" class="form-control"
                   :disabled="active === null"/>
          </div>
        </div>
      </div>
      <div>
        <div class="form-group row">
          <label for="title" class="col-sm-4 col-form-label"><strong>عنوان</strong></label>
          <div class="col-sm-8">
            <input v-model="form.title" type="text" placeholder="عنوان" id="title" class="form-control"
                   :disabled="active === null"/>
          </div>
        </div>
      </div>

      <div v-if="['seller', 'guaranty'].indexOf(fileableType) === -1">
        <div class="form-group row">
          <label for="ordering" class="col-sm-4 col-form-label"><strong>ترتیب</strong></label>
          <div class="col-sm-8">
            <input v-model="form.ordering" type="number" min="0" placeholder="ترتیب" id="ordering" class="form-control"
                   :disabled="active === null"/>
          </div>
        </div>
      </div>

      <div>
        <div class="form-group row">
          <label for="rel" class="col-sm-4 col-form-label"><strong>روبوتها</strong></label>
          <div class="col-sm-8">
            <select v-model="form.rel" placeholder="روبوتها" id="rel" class="form-control"
                    :disabled="active === null">
              <option value=""></option>
              <option value="nofollow">nofollow</option>
              <option value="noopener">noopener</option>
              <option value="nofollow noopener">nofollow noopener</option>
            </select>
          </div>
        </div>
      </div>
      <div>
        <div class="form-group row">
          <label for="title" class="col-sm-4 col-form-label"><strong>رنگ حاشیه</strong></label>
          <div class="col-sm-8">
            <input v-model="form.rgb" type="text" placeholder="رنگ حاشیه" id="rgb" class="form-control"
                   :disabled="active === null"/>
          </div>
        </div>
      </div>

      <div>
        <div class="form-group row">
          <div class="col-sm-4"></div>
          <div class="col-sm-8">
            <button :disabled="active === null" class="btn btn-success btn-sm" @click.prevent="update">بروزرسانی
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
  </div>
</template>

<script>
import Vue from 'vue';

import FileDetailRow from './DetailRow';

Vue.component('file-detail-row', FileDetailRow);

export default {
  components: {
    datePicker: () => import('vue-persian-datetime-picker'),
  },
  data: function () {
    let self = this;

    return {
      loadingAjax: false,
      active: null,
      show: false,
      filename: '',
      filename_logo: '',
      filename_user_avatar: '',
      filename_manager_avatar: '',
      fields: [
        {
          name: '__slot:image',
          title: '',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
          width: '1%',
        },
      ],
      appendParams: {fileable_type: self.fileableType, fileable_id: self.fileableId},
      filters: [],
      form: {
        link: '',
        link_target: '',
        alt: '',
        title: '',
        ordering: 0,
        rel: '',
        rgb:'',
      },
    };
  },
  props: {
    'init-data': {
      type: Object,
    },
    'user': {
      type: Object,
      required: true
    },
    'fileable-type': {
      type: String,
      default() {
        return 'content';
      }
    },
    'fileable-id': {
      type: String,
      default() {
        return '';
      }
    },
    'count': {
      type: String,
      default() {
        return '0';
      }
    },
  },
  watch: {
    active: function () {
      let self = this;

      if (self.active === null) {
        self.form.link = '';
        self.form.link_target = '';
        self.form.alt = '';
        self.form.title = '';
        self.form.ordering = 0;
        self.form.rel = '';
        self.form.rgb = '';
      } else {
        self.form.link = self.active.link ? self.active.link : '';
        self.form.link_target = self.active.link_target ? self.active.link_target : '';
        self.form.alt = self.active.alt ? self.active.alt : '';
        self.form.title = self.active.title ? self.active.title : '';
        self.form.ordering = self.active.ordering ? self.active.ordering : 0;
        self.form.rel = self.active.rel ? self.active.rel : '';
        self.form.rgb = self.active.rgb ? self.active.rgb : '';
      }
    }
  },
  methods: {
    can: function (action, model) {
      return this.$children[0].can(action, model);
    },
    refresh: function () {
      this.$children[0].$refs.vuetable.refresh();
      this.active = null;
    },
    upload: function (ordering) {
      let length = this.$children[0].$refs.vuetable.tableData.length;
      let ordering1 = 0;
      if (this.fileableType === 'product' && length) {
        ordering1 = this.$children[0].$refs.vuetable.tableData[length - 1].ordering + 1;
      }


      let self = this;
      let element;

      if (!self.canUpload(ordering))
        return;


      switch (ordering) {
        case 1:
          element = jQuery('input[type="file"]#file_logo')[0];
          break;
        case 0:
          element = jQuery('input[type="file"]#file_user_avatar')[0];
          break;
        case 2:
          element = jQuery('input[type="file"]#file_manager_avatar')[0];
          break;
        default:
          element = jQuery('input[type="file"]')[0];
      }

      if (!element.files[0])
        return;


      let data = new FormData();
      data.append('fileable_id', self.fileableId);
      data.append('fileable_type', self.fileableType);
      data.append('image', element.files[0]);
      data.append('link', self.form.link);
      data.append('link_target', self.form.link_target);
      data.append('alt', self.form.alt);
      data.append('title', self.form.title);
      data.append('rel', self.form.rel);
      data.append('rgb', self.form.rgb);
      //console.log(data);

      if (this.fileableType === 'product') {
        data.append('ordering', ordering1);
      } else {
        if (ordering !== undefined)
          data.append('ordering', ordering);
        else
          data.append('ordering', self.form.ordering);
      }


      self.loadingAjax = true;
      axios['post'](self.apiUrl, data)
          .then(function (response) {
            self.loadingAjax = false;

            self.refresh();
          })
          .catch(function (error) {
            self.loadingAjax = false;

            self.$root.toastr.error(error.response.data.message);
          });
    },
    onChange: function (e) {
      let id = e.target.id;
      id = id.replace('file', '');
      console.log(id);

      if (e.target.files[0])
        this['filename' + id] = e.target.files[0].name;
    },
    editItem: function (data, index) {
      //window.location = this.apiUrl + '/' + data.id + '/edit';
    },
    deleteItem: function (data, index) {
      let self = this;

      self.$swal({
        title: 'حذف شود؟ آیا مطمئن هستید؟',
          icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، حذف کن!',
        cancelButtonText: 'انصراف',
      }).then(function (result) {
        if (result.value) {
          self.loadingAjax = true;

          axios['delete'](self.apiUrl + '/' + data.id)
              .then(function (response) {
                self.loadingAjax = false;

                self.refresh();
                self.$root.toastr.success('با موفقیت حذف شد.');
              })
              .catch(function (error) {
                self.loadingAjax = false;

                if (error.response) {
                  self.$root.toastr.error(error.response.data);
                }
              });
        }
      });
    },
    canUpload: function (ordering) {
      let self = this;
      let result = true;

      if (self.$children[0] && self.$children[0].$refs.vuetable.tableData) {
        if (ordering === undefined) {
          result = self.$children[0].$refs.vuetable.tableData.length < parseInt(self.count);
        } else {
          let cnt = 0;

          self.$children[0].$refs.vuetable.tableData.forEach(function (el) {
            if (el.ordering === ordering) cnt++;
          });

          result = cnt < parseInt(self.count);
        }
      }

                return parseInt(self.count) === 0 ? true : result;
            },
            onRowClicked: function (data, index) {
                let self = this;
                self.active = data;
            },
            update: function () {
                let self = this;
                if (self.active === null)
                    return false;

                self.loadingAjax = true;
                let data = self.form;
                axios['put'](self.apiUrl + '/' + self.active.id, data)
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.refresh();
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;
                        self.$root.toastr.error(error.response.data.message);
                    });
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/files';
            },
        },
        mounted: function () {
            //window.TT = this;
        }
    }
</script>
