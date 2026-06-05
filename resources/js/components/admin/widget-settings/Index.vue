<template>
  <div class="p-3">
    <div
        class="modal fade"
        :id="`widgetSettingsManagement`"
        tabindex="-1"
        role="dialog"
        :aria-labelledby="`widgetSettingsManagementLabel`"
        aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" :id="`widgetSettingsManagementLabel`">
              <template v-if="currentData">
                {{ currentData.title }}
              </template>
            </h5>
          </div>
          <div class="modal-body mx-auto w-100">
            <div class="w-100">
              <template v-if="currentData">
                <popular-products
                    :title="data['title']"
                    :subcategories="data['subcategories']"
                    @close="onClose"
                    v-if="currentData.popupKey === 'popular-products'"
                ></popular-products>
                <image-shortcuts-category-brand
                    :title="data['title']"
                    :brands="data['brands']"
                    :subcategories="data['subcategories']"
                    @close="onClose"
                    v-if="currentData.popupKey === 'image-shortcuts-category-brand'"
                >
                </image-shortcuts-category-brand>

                <mobile-slider-menu
                    :allcategories="allcategories"
                    v-if="currentData.popupKey === 'mobile-slider-menu'"
                >
                </mobile-slider-menu>

              </template>
            </div>
          </div>
        </div>
      </div>
    </div>
    <button :style="{backgroundColor: section.backgroundColor}" @click="handleOpen(section)" v-for="section in sections"
            class="btn text-white mr-3">
      {{ section.title }}
    </button>
  </div>
</template>

<script>
import mySelect from "../../common/mySelect";
import axiosMixin from "../../common/axiosMixin";
import popularProducts from "./components/PopularProducts";
import ImageShortcutsCategoryBrand from './components/ImageShortcutsCategoryBrand/Index';
import MobileSliderMenu from "./components/MobileSliderMenu";

export default {
  mixins: [axiosMixin],
  name: 'widget-settings-management',
  components: {mySelect, popularProducts, ImageShortcutsCategoryBrand, MobileSliderMenu},
  data: function () {
    return {
      currentData: null,
      /********************************/
      sections:
          [
            {
              title: 'کروسل محبوب ترین محصول ها',
              backgroundColor: '#007db4',
              popupKey: 'popular-products'
            },
            {
              title: 'میانبرهای تصویری - دسته بندی - برند',
              backgroundColor: '#0097d9',
              popupKey: 'image-shortcuts-category-brand'
            },
            {
              title: 'منوی دسته ها در حالت موبایل - صفحه اصلی',
              backgroundColor: '#3bc3ff',
              popupKey: 'mobile-slider-menu'
            },
          ],
    };
  },
  methods: {
    onClose() {
      $('#widgetSettingsManagement').modal('hide');
    },
    handleOpen(section) {
      this.currentData = section;
      $('#widgetSettingsManagement').modal('show');
    },
    /************************/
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
    async getUnits() {
      try {
        let response = await axios.get(this.$root.siteUrl + 'admin/units');
        this.numericUnits = response.data;
      } catch (err) {
        if (err && err.status === 422) {
          const errors = err.data.errors;
          this.errors.setErrors(errors);
        } else if (err.status === 403) {
          this.$root.$data.toastr.error(err.data.message);
        } else {
          this.$root.$data.toastr.error('خطای غیر منتظره!');
        }
      }
    },
  },
  props: ['data', 'allcategories'],
  mounted() {
    console.log(this.data)
    //this.getUnits();
  }
}
</script>

<style scoped>
.form-control {
  min-height: 45px;
}

.vue-multi-select > .btn-select > .buttonLabel {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.vue-multi-select > .btn-select {
  width: 100%;
  text-align: right !important;
  height: 45px;
}

.vue-multi-select > .checkboxLayer {
  right: 0;
}

.line > .clearButton {
  left: 0;
  right: unset !important;
  background-color: red !important;
  color: white !important;
  font-size: 18px;
}

.inputFilter {
  min-height: 29px;
  padding-right: 15px;
}

.inputFilter::placeholder {
  opacity: 0 !important;
}
</style>
