<template>
  <div class="p-3 border mt-3">
    <div class="row">
      <div class="col-sm-3">
        <input :value="value.name" type="text" class="form-control" disabled/>
      </div>
      <div class="col-sm-3">
        <my-select
            :value="form.brand_id"
            class="input-box w-100"
            :vSelectData="reformatVSelectData('برند',brands,false,
                                        {
                                          optionLabelName: 'name',
                                          optionValueName: 'value',
                                        },true)"
            @change="v => onBrand(v)"
        />
        <template v-if="errors.hasError('brand_id')">
          <div class="invalid-feedback mb-1 d-block">
            {{ errors.first('brand_id') }}
          </div>
        </template>
      </div>
      <div class="col-sm-3">
        <input class="form-control" placeholder="رنگ نمایشی" type="color" v-model="form.color"/>
        <template v-if="errors.hasError('color')">
          <div class="invalid-feedback mb-1 d-block">
            {{ errors.first('color') }}
          </div>
        </template>
      </div>
      <div class="col-sm-3">
        <input class="form-control" placeholder="ترتیب بندی" type="number" v-model="form.ordering">
        <template v-if="errors.hasError('ordering')">
          <div class="invalid-feedback mb-1 d-block">
            {{ errors.first('ordering') }}
          </div>
        </template>
      </div>
      <div class="col-sm-12">
        <div class="row">
          <div class="col-sm-6 mt-3 dropify-box">
            <label>آپلود تصویر(موبایل)</label>
            <input type="file" class="dropify" :class="'mobile_image_file' + cKey"
                   data-show-loader="false"/>
            <template v-if="errors.hasError('mobile_image_file')">
              <div class="invalid-feedback mb-1 d-block">
                {{ errors.first('mobile_image_file') }}
              </div>
            </template>
          </div>
          <div class="col-sm-6 mt-3 dropify-box">
            <label>آپلود تصویر(دسکتاپ)</label>
            <!--------------->
            <input type="file" class="dropify" :class="'desktop_image_file' + cKey"
                   data-show-loader="false"/>
            <!--------------->
            <template v-if="errors.hasError('desktop_image_file')">
              <div class="invalid-feedback mb-1 d-block">
                {{ errors.first('desktop_image_file') }}
              </div>
            </template>
          </div>
        </div>
      </div>
      <div class="col-sm-12 mt-3">
        <button type="button" @click="onSubmit()" class="btn btn-success">
          ذخیره
        </button>
        <button @click="onCarouselDestroy()" type="button" class="btn btn-danger mr-2">
          <span class="fa fa-trash"></span>
        </button>
      </div>
    </div>
  </div>
</template>
<script>
import axiosMixin from "../../../../../common/axiosMixin";
import mySelect from "../../../../../common/mySelect";

export default {
  data() {
    return {
      hasImage: false,
      // mDUrl: null,
      // dDUrl: null,
      form: {
        mobile_image_file: null,
        desktop_image_file: null,
        color: null,
        name: null,
        ordering: null,
        brand_id: null,
        category_id: null
      },
    }
  },
  props: ['value', 'brands', 'cKey', 'content'],
  mixins: [axiosMixin],
  components: {mySelect,},
  name: "Item",
  methods: {
    async onSubmit() {
      let mobileImageFile = $('.mobile_image_file' + this.cKey)[0].files[0];
      let desktopImageFile = $('.desktop_image_file' + this.cKey)[0].files[0];
      let messages = [];
      if (!this.hasImage) {
        if (typeof mobileImageFile === "undefined" || typeof desktopImageFile === 'undefined') {
          messages.push('انتخاب تصاویر الزامی است!');
        }
      }
      if (typeof this.form.color === 'undefined') {
        messages.push('انتخاب رنگ الزامی است!');
      }
      if (typeof this.form.ordering === 'undefined') {
        this.form.ordering = 0;
      }
      if (messages.length) {
        this.$root.toastr.warning(messages.join(' '))
        return false
      }
      let formData = new FormData();
      formData.append('_method', 'put');
      formData.append('mobile_image_file', mobileImageFile);
      formData.append('desktop_image_file', desktopImageFile);
      formData.append('color', this.form.color); //ok
      formData.append('brand_id', this.form.brand_id); //ok
      formData.append('category_id', this.value.id); //ok
      formData.append('ordering', this.form.ordering); //ok
      let result = await
          this.onAxios(
              `${this.$root.siteUrl}admin/widget-settings/image-shortcuts-category-brand`,
              'post',
              formData,
              {
                headers: {
                  'Content-Type': 'multipart/form-data'
                }
              }
          )
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.hasImage = true;
        //this.$emit('close');
        //await this.getSettings();
      } else {
        this.onError(result.response)
      }
    },
    /************************************/
    async onCarouselDestroy() {
      if (!this.hasImage) {
        this.$emit('onRemove', this.form.category_id);
      } else {
        let result = await this.onAxios
        (
            this.$root.siteUrl + 'admin/' + 'widget-settings' + '/image-shortcuts-category-brand' + '/destroy',
            'post',
            {
              category_id: this.form.category_id,
            }
        )
        if (result.status === 200) {
          this.$root.$data.toastr.success('اطلاعات با موفقیت حذف شد!');
          //this.$emit('onRemove', this.form.category_id);
          this.$emit('refresh')
          //await this.getSettings();
        } else {
          this.onError(result.response)
        }
      }
    },
    async onBrand(v) {
      this.form.brand_id = v;
    },
    reformatVSelectData(placeholder, data, type, format, clearable) {
      let intClearable = true;
      if (typeof clearable !== undefined) {
        intClearable = clearable;
      }
      const vSelectData = {
        placeholder: '',
        clearable: intClearable,
        multiple: type,
        searchable: false,
        showWithPlaceholder: true,
        components: {
          Deselect: {
            render: createElement => createElement('span', {
              attrs: {class: 'it it-close select-close-icon'}
            },),
          },
        },
        options: {
          format: {
            optionLabelName: 'name',
            optionValueName: 'id',
          },
          data: [
            {name: '1', id: 1},
          ]
        },
        pagination: false,
      };
      vSelectData.placeholder = placeholder;
      vSelectData.options.data = data;
      if (data.length > 15) {
        vSelectData.searchable = true;
      }
      if (format) {
        vSelectData.options.format = format;
      }
      return vSelectData;
    },
  },
  mounted() {
    this.form.category_id = this.value.id;
    if (this.content.length) {
      let obj = this.$root.searchArrObj('category_id', this.value.id, this.content, true);
      if (typeof obj !== "undefined") {
        this.form.ordering = obj.ordering;
        this.form.brand_id = parseInt(obj.brand_id);
        this.form.color = obj.color;
        //this.dDUrl = obj['desktop_image_file']['url'];
        //this.mDUrl = obj['mobile_image_file']['url'];
        this.hasImage = true;
        $('.mobile_image_file' + this.cKey).attr("data-default-file", obj['direction'] + obj['mobile_image_file']['main']);
        $('.desktop_image_file' + this.cKey).attr("data-default-file", obj['direction'] + obj['desktop_image_file']['main']);
      }
    }
    setTimeout(() => {
      $('.dropify').dropify();
    }, 500)
  }
}
</script>
<style lang="scss" scoped>
@import "dropify/dist/css/dropify.css";
</style>
<style>
.dropify-wrapper .dropify-message span.file-icon p {
  font-size: 18px;
}
</style>
