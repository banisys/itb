<template>
  <div>
    <div class="col-sm-12">
      <div class="row">
        <div class="col-sm-12">
          <input type="text" v-model="search" class="form-control mb-2" placeholder="جستجو..">
          <div class="w-100 border c-box rounded">
            <div class="c-item" @click="addToList(subcategory)" v-for="subcategory in filtered_subcategories">
              {{ subcategory.name }}
            </div>
          </div>
          <template v-if="errors.hasError('selected_categories')">
            <div class="invalid-feedback mb-1 d-block">
              {{ errors.first('selected_categories') }}
            </div>
          </template>
        </div>
      </div>
      <div class="row" v-if="selected_categories && selected_categories.length">
        <div class="col-sm-12">
          <template v-for="(selected  , index) in selected_categories">
            <item
                @refresh="getSettings"
                @onRemove="(v) => onRemove(v)"
                :content="content"
                :cKey="index"
                :brands="relatedBrands(selected.id)"
                :value="selected"/>
          </template>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axiosMixin from "../../../../common/axiosMixin";
import vueMultiSelect from 'vue-multi-select';
import Item from "./components/Item";

export default {
  name: "ImageShortcutsCategoryBrand",
  components: {vueMultiSelect, Item},
  mixins: [axiosMixin],
  props: ['subcategories', 'brands'],
  data() {
    return {
      filtered_subcategories: null,
      search: null,
      values: [],
      content: [],
      selected_categories: [],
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
    onRemove(v) {
      this.selected_categories = this.selected_categories.filter((obj) => {
        return obj.id !== v;
      })
    },
    addToList(subcategory) {
      let obj = this.$root.searchArrObj('id', subcategory.id, this.selected_categories, true);
      if (obj === undefined) {
        this.selected_categories.push(subcategory);
        //this.$root.toastr.success('با موفقیت اضافه شد!')
      } else {
        this.$root.toastr.warning('در لیست میانبر ها موجود است!')
      }
    },
    relatedBrands(category_id) {
      return this.brands.filter((brand) => {
        return brand.category_id === category_id
      });
    },
    async getSettings() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'widget-settings' + '/image-shortcuts-category-brand', 'get')
      if (result.status === 200) {
        this.content = result.response.data;
        if (this.content) {
          this.data[0].list = this.subcategories;
          await this.modifyOptions(this.content);
        } else {
          this.selected_categories = [];
          this.data[0].list = this.subcategories;
        }
      } else {
        this.onError(result.response)
      }
    },
    //<=========================================
    // async onSubmit() {
    //   console.log(this.form)
    //   return false;
    //   let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'widget-settings' + '/popular-products', 'put', this.form)
    //   if (result.status === 200) {
    //     this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
    //     this.$emit('close');
    //     await this.getSettings();
    //   } else {
    //     this.onError(result.response)
    //   }
    // },
    modifyOptions(content) {
      this.selected_categories = [];
      content.forEach(async (v) => {
        let obj = await this.$root.searchArrObj('id', parseInt(v.category_id), this.subcategories)
        if (obj !== undefined) {
          this.selected_categories.push(obj)
        }
      })
    },
  },

  mounted() {
    this.getSettings();
    this.filtered_subcategories = this.subcategories;
  },
  watch: {
    search: {
      handler(v) {
        this.filtered_subcategories = this.subcategories.filter((obj) => {
          return obj.name.includes(v);
        });
      }
    },
  }
}
</script>
<style lang="scss" scoped>
.c-item {
  min-height: 35px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 15px;

  &:hover {
    background-color: rgb(204, 116, 0);
    color: white;
    cursor: pointer;
  }
}

.c-box {
  background-color: #f4f4f4;
  padding: 5px 5px;
  height: 150px;
  overflow: scroll;
}
</style>
<style>
.dropify-box {
  min-height: 150px;
}
</style>
