<template>
  <div class="mt-3">
    <form @submit.prevent="onSubmit()">
      <div class="col-sm-12">
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>دسته بندی های کروسل پین شده</label>
              <vue-multi-select
                  class="form-select w-100 vue-multi-select text-left"
                  ref="multiSelect"
                  v-model="form.pinned_selected_categories"
                  search
                  :options="options"
                  :btnLabel="btnLabel"
                  :selectOptions="data">
                <template v-slot:option="{option}">
                  <input type="checkbox" :checked="option.selected"/>
                  <span>{{ option.name }}</span>
                </template>
              </vue-multi-select>
              <template v-if="errors.hasError('pinned_selected_categories')">
                <div class="invalid-feedback mb-1 d-block">
                  {{ errors.first('pinned_selected_categories') }}
                </div>
              </template>
            </div>
          </div>
          <div class="col-sm-6">
            <label>دسته بندی های کروسل پین نشده</label>
            <vue-multi-select
                class="form-select w-100 vue-multi-select text-left"
                ref="multiSelect"
                v-model="form.unpinned_selected_categories"
                search
                :options="options"
                :btnLabel="btnLabel"
                :selectOptions="data">
              <template v-slot:option="{option}">
                <input type="checkbox" :checked="option.selected"/>
                <span>{{ option.name }}</span>
              </template>
            </vue-multi-select>
            <template v-if="errors.hasError('unpinned_selected_categories')">
              <div class="invalid-feedback mb-1 d-block">
                {{ errors.first('unpinned_selected_categories') }}
              </div>
            </template>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>تعداد کروسل های پین شده (قبل از load-more)</label>
              <input placeholder="تعداد کروسل های پین شده (قبل از load-more)" v-model="form.pinned_count"
                     type="number"
                     class="form-control">
              <template v-if="errors.hasError('pinned_count')">
                <div class="invalid-feedback mb-1 d-block">
                  {{ errors.first('pinned_count') }}
                </div>
              </template>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label>تعداد کروسل های پین نشده (قبل از load-more)</label>
              <input placeholder="تعداد کروسل های پین نشده (قبل از load-more)" v-model="form.unpinned_count"
                     type="number"
                     class="form-control">
              <template v-if="errors.hasError('unpinned_count')">
                <div class="invalid-feedback mb-1 d-block">
                  {{ errors.first('unpinned_count') }}
                </div>
              </template>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group">
              <label>تعداد محصولات نمایشی در هر کروسل پین شده</label>
              <input placeholder="تعداد محصولات نمایشی در هر کروسل" v-model="form.pinned_items_count"
                     type="number"
                     class="form-control">
              <template v-if="errors.hasError('pinned_items_count')">
                <div class="invalid-feedback mb-1 d-block">
                  {{ errors.first('pinned_items_count') }}
                </div>
              </template>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group">
              <label>تعداد محصولات نمایشی در هر کروسل پین نشده</label>
              <input placeholder="تعداد محصولات نمایشی در هر کروسل" v-model="form.unpinned_items_count"
                     type="number"
                     class="form-control">
              <template v-if="errors.hasError('unpinned_items_count')">
                <div class="invalid-feedback mb-1 d-block">
                  {{ errors.first('unpinned_items_count') }}
                </div>
              </template>
            </div>
          </div>
        </div>
        <div class="row" v-if="form.pinned_selected_categories.length">
          <div class="col-sm-12 mb-3">
            <label>ترتیب بندی و نامگذاری کروسل های پین شده</label>
            <div class="row" v-for="(value  , index) in form.pinned_selected_categories"
                 :class="{ 'mt-3' : index > 0 }">
              <div class="col-sm-4">
                <input :value="value.name" type="text" class="form-control" disabled/>
              </div>
              <div class="col-sm-4">
                <input class="form-control" placeholder="عنوان نمایشی" type="text" v-model="value.label"/>
              </div>
              <div class="col-sm-4">
                <input class="form-control" placeholder="ترتیب بندی" type="number" v-model="value.ordering">
              </div>
            </div>
          </div>
        </div>
        <div class="row" v-if="form.unpinned_selected_categories.length">
          <div class="col-sm-12 mb-3">
            <label>ترتیب بندی و نامگذاری کروسل های پین نشده</label>
            <div class="row" v-for="(value  , index) in form.unpinned_selected_categories"
                 :class="{ 'mt-3' : index > 0 }">
              <div class="col-sm-4">
                <input :value="value.name" type="text" class="form-control" disabled/>
              </div>
              <div class="col-sm-4">
                <input class="form-control" placeholder="عنوان نمایشی" type="text" v-model="value.label"/>
              </div>
              <div class="col-sm-4">
                <input class="form-control" placeholder="ترتیب بندی" type="number" v-model="value.ordering">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12">
        <button type="button" class="btn btn-secondary mr-2"
                data-dismiss="modal">
          انصراف
        </button>

        <button @click="onCarouselDestroy()" type="button" class="btn btn-danger mr-2"
                data-dismiss="modal">
          <span class="fa fa-trash"></span>
        </button>

        <button type="submit" class="btn btn-success">
          ذخیره
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import axiosMixin from "../../../common/axiosMixin";
import mySelect from "../../../common/mySelect";
import vueMultiSelect from 'vue-multi-select';
export default {
  name: "popularProducts",
  components: {mySelect, vueMultiSelect},
  mixins: [axiosMixin],
  props: ['subcategories'],
  data() {
    return {
      form: {
        pinned_selected_categories: [],
        unpinned_selected_categories: [],
        pinned_items_count: null,
        unpinned_items_count: null,
        pinned_count: null,
        unpinned_count: null,
      },
      btnLabel: values => `دسته بندی های انتخاب شده (${values.length})`,
      name: 'لیست دسته بندی ها',
      data: [
        {
          name: 'دسته بندی ها',
          list: [],
        }],
      options: {
        multi: true,
        groups: true,
      },
    }
  },
  methods: {
    async getSettings() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'widget-settings' + '/popular-products', 'get')
      if (result.status === 200) {
        let content = result.response.data;
        if (content) {
          this.form.pinned_count = content.pinned_count;
          this.form.unpinned_count = content.unpinned_count;
          this.form.unpinned_items_count = content.unpinned_items_count;
          this.form.pinned_items_count = content.pinned_items_count;
          await this.modifyOptions(content);
          this.data[0].list = this.subcategories;

          this.form.pinned_selected_categories = content.pinned_selected_categories;
          this.form.unpinned_selected_categories = content.unpinned_selected_categories;

        } else {

          this.form.pinned_selected_categories = [];
          this.form.unpinned_selected_categories = [];

          this.form.pinned_count = null;
          this.form.unpinned_count = null;
          this.form.unpinned_items_count = null;
          this.form.pinned_items_count = null;
          this.data[0].list = this.subcategories;
        }
      } else {
        this.onError(result.response)
      }
    },

    async onSubmit() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'widget-settings' + '/popular-products', 'put', this.form)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$emit('close');
        await this.getSettings();
      } else {
        this.onError(result.response)
      }
    },
    modifyOptions(content) {
      content.pinned_selected_categories.forEach((v) => {
        let obj = this.$root.searchArrObj('id', v.id, this.subcategories)
        obj.ordering = v.ordering;
        obj.name = v.name;
        obj.label = v.label;
      });
      content.unpinned_selected_categories.forEach((v) => {
        let obj = this.$root.searchArrObj('id', v.id, this.subcategories)
        obj.ordering = v.ordering;
        obj.name = v.name;
        obj.label = v.label;
      })
    },

    /**************************************/
    async onCarouselDestroy() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'widget-settings' + '/popular-products/destroy', 'post')
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت حذف شد!');
        this.$emit('close');
        await this.getSettings();
      } else {
        this.onError(result.response)
      }
    },
  },
  mounted() {
    this.getSettings();
  }
}
</script>
