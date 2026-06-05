<template>
  <div class="mobile-filter">
    <!--sorting-->
    <VueSlideToggle :open="toggle.sorting" :duration="200">
      <div class="mobile-filter-box">
        <div class="mobile-filter-box__header">
          <!--<div class="mobile-filter-box__drag-line"></div>-->
          <div class="mobile-filter-box__title">ترتیب بندی</div>
          <div class="mobile-filter-box__close" @click="toggle.sorting = false">
            <span class="it it-close"></span>
          </div>
        </div>
        <sort-options
            v-model="params.sort"
            :mode="mode"
        />
      </div>
    </VueSlideToggle>

    <!--categories-->
    <VueSlideToggle v-if="category.children_count" :open="toggle.categories" :duration="200">
      <div class="mobile-filter-box">
        <div class="mobile-filter-box__header">
          <!--<div class="mobile-filter-box__drag-line"></div>-->
          <div class="mobile-filter-box__title">دسته بندی</div>
          <div class="mobile-filter-box__close" @click="toggle.price = false">
            <span class="it it-close"></span>
          </div>
        </div>
        <category-tree
            v-if="visibleCategories.length"
            :categories="visibleCategories"
            :selected-category="category"
            :selected-id="category.id"
            :is-root="true"
            :layer="0"
            style="padding: 8px !important;"
            @select="onSelectCategory"
        />
      </div>
    </VueSlideToggle>

    <!--brands-->
    <VueSlideToggle :open="toggle.brands" :duration="200">
      <div class="mobile-filter-box">
        <div class="mobile-filter-box__header">
          <!--<div class="mobile-filter-box__drag-line"></div>-->
          <div class="mobile-filter-box__title">برند</div>
          <div class="mobile-filter-box__close" @click="toggle.brands = false">
            <span class="it it-close"></span>
          </div>
        </div>
        <brands-filter style="padding: 8px !important;" v-model="params.brand_ids" :brands="brands"/>
      </div>
    </VueSlideToggle>

    <!--price-range-->
    <VueSlideToggle :open="toggle.price" :duration="200">
      <div class="mobile-filter-box">
        <div class="mobile-filter-box__header">
          <!--<div class="mobile-filter-box__drag-line"></div>-->
          <div class="mobile-filter-box__title">قیمت</div>
          <div class="mobile-filter-box__close" @click="toggle.price = false">
            <span class="it it-close"></span>
          </div>
        </div>
        <price-picker-parent
            style="padding: 8px !important;"
            @onInputClick="params.existence = true"
            @onRangeDown="params.existence = true"
            :disabled="params.existence"
            :value="params.price"
            v-model="params.price"
            :min-allowed="price.min"
            :max-allowed="price.max"
            :step="10"
        />
      </div>
    </VueSlideToggle>

    <!--attributes-->
    <template v-if="intAttributes.length">
      <template v-for="attr in intAttributes">
        <template v-if="attr.gCFieldId">
          <template v-for="attribute in attr.data">
            <VueSlideToggle :open="attribute.toggle" :duration="200">
              <div class="mobile-filter-box">
                <div class="mobile-filter-box__header">
                  <div class="mobile-filter-box__title">{{ attribute.label }}</div>
                  <div class="mobile-filter-box__close" @click="attribute.toggle = false">
                    <span class="it it-close"></span>
                  </div>
                </div>
                <component
                    :is="attribute.type"
                    style="padding: 0 8px 8px 8px;"
                    class="border-bottom"
                    :data="attribute"
                    :params="params"
                    :simple="true"
                    @onChange="(v) => onAttrChange(v, attribute.cgcId, attribute.type)"
                />
              </div>
            </VueSlideToggle>
          </template>
        </template>
        <template v-else>
          <VueSlideToggle :open="attr.toggle" :duration="200">
            <div class="mobile-filter-box">
              <div class="mobile-filter-box__header">
                <div class="mobile-filter-box__title">{{ attr.label }}</div>
                <div class="mobile-filter-box__close" @click="attr.toggle = false">
                  <span class="it it-close"></span>
                </div>
              </div>
              <component
                  :is="attr.type"
                  style="padding: 0 8px 8px 8px;"
                  class="border-bottom"
                  :data="attr"
                  :params="params"
                  :simple="true"
                  @onChange="(v) => onAttrChange(v, attr.cgcId, attr.type)"
              />
            </div>
          </VueSlideToggle>
        </template>
      </template>
    </template>

    <div class="w-100 d-flex align-items-center pr-2 pl-2 bg-white mobile-filters-box overflow-auto">
      <!--sorting-->
      <div class="filter-slider-button cursor-pointer d-flex justify-content-center align-items-center"
           @click="toggleSorting">
        <span v-if="isDefaultSort">مرتب سازی</span>
        <span v-else class="d-flex align-items-center">{{ sortLabel(params.sort) }}</span>
        <template v-if="!isDefaultSort">
          <span class="num-fa red-color text-small ml-1" @click.stop="clear('section', 'sort')"><i
              class="it it-close"></i></span>
        </template>
        <span class="ml-1 arrow-box" :class="{ rotate: toggle.brands }" v-show="isDefaultSort"><i
            class="it it-arrow-up"></i></span>
      </div>


      <!--categories-->
      <div class="filter-slider-button cursor-pointer d-flex justify-content-center align-items-center"
           v-if="category.children_count"
           @click="open('section', 'categories')">
        دسته بندی
        <span class="ml-1 arrow-box" :class="{ rotate: toggle.categories }"><i
            class="it it-arrow-up"></i></span>
      </div>

      <!--brands-->
      <div class="filter-slider-button cursor-pointer d-flex justify-content-center align-items-center"
           @click="open('section', 'brands')">
        <span>برند</span>
        <template v-if="params.brand_ids.length">
          <span class="ml-1 num-fa" v-if="params.brand_ids.length > 1">{{ params.brand_ids.length }}</span>
          <span class="num-fa red-color text-small ml-1" @click.stop="clear('section', 'brands')"><i
              class="it it-close"></i></span>
        </template>
        <span class="ml-1 arrow-box" :class="{ rotate: toggle.brands }" v-show="!params.brand_ids.length"><i
            class="it it-arrow-up"></i></span>
      </div>

      <!--existence-->
      <div class="filter-slider-button cursor-pointer d-flex justify-content-center align-items-center bg-white">
        <span class="font-weight-bold mr-2">فقط کالاهای موجود</span>
        <my-single-scroll-check :value="params.existence" v-model="params.existence"/>
      </div>

      <!-- price-range -->
      <div class="filter-slider-button cursor-pointer d-flex justify-content-center align-items-center"
           @click="open('section', 'price')">
        <span>قیمت</span>
        <template v-if="params.existence">
          <span class="num-fa red-color text-small ml-1" @click.stop="clear('section', 'price')"><i
              class="it it-close"></i></span>
        </template>
        <span class="ml-1 arrow-box" :class="{ rotate: toggle.price }" v-show="!params.existence"><i
            class="it it-arrow-up"></i></span>
      </div>

      <!--attributes-->
      <template v-if="intAttributes.length">
        <template v-for="attr in intAttributes">
          <template v-if="attr.gCFieldId">
            <label class="w-100 pr-3 pl-3 font-weight-bold">{{ attr.label }}</label>
            <template v-for="attribute in attr.data">
              <div class="filter-slider-button cursor-pointer d-flex justify-content-center align-items-center"
                   @click="open('attribute', attribute)">
                <span>{{ attribute.label }}</span>
                <template v-if="getAttributeSelectedCount(attribute) > 0">
                  <span class="ml-1 num-fa" v-if="getAttributeSelectedCount(attribute) > 1">{{
                      getAttributeSelectedCount(attribute)
                    }}</span>
                  <span class="num-fa red-color text-small ml-1" @click.stop="clear('attribute', attribute)"><i
                      class="it it-close"></i></span>
                </template>
                <span class="ml-1 arrow-box" :class="{ rotate: attribute.toggle }"
                      v-show="getAttributeSelectedCount(attribute) === 0"><i
                    class="it it-arrow-up"></i></span>
              </div>
            </template>
          </template>
          <template v-else>
            <div class="filter-slider-button cursor-pointer d-flex justify-content-center align-items-center"
                 @click="open('attribute', attr)">
              <span>{{ attr.label }}</span>
              <template v-if="getAttributeSelectedCount(attr) > 0">
                <span class="ml-1 num-fa" v-if="getAttributeSelectedCount(attr) > 1">{{
                    getAttributeSelectedCount(attr)
                  }}</span>
                <span class="num-fa red-color text-small ml-1" @click.stop="clear('attribute', attr)"><i
                    class="it it-close"></i></span>
              </template>
              <span class="ml-1 arrow-box" :class="{ rotate: attr.toggle }"
                    v-show="getAttributeSelectedCount(attr) === 0"><i
                  class="it it-arrow-up"></i></span>
            </div>
          </template>
        </template>
      </template>
    </div>
  </div>
</template>

<script>
//<========attr
import boolean from "./components/attributes/boolean";
import string from "./components/attributes/string";
import numeric from "./components/attributes/numeric/index";
import mySingleScrollCheck from "@/js/components/common/mySingleScrollCheck.vue";
//<========attr
import {VueSlideToggle} from "vue-slide-toggle";
import CategoryTree from "@/js/components/site/categories/components/components/CategoryTreeFilter.vue";
import BrandsFilter from "@/js/components/site/categories/components/components/BrandsFilter.vue";
import PricePickerParent from "@/js/components/site/categories/components/components/PricePickerParent.vue";
import SortOptions from "@/js/components/site/categories/components/components/SortOptions.vue";

export default {
  data() {
    return {
      toggle: {
        brands: false,
        price: false,
        categories: false,
        sorting: false
      },
      intAttributes: [],
    }
  },
  components: {
    'vue-slide-toggle': VueSlideToggle,
    'price-picker-parent': PricePickerParent,
    'brands-filter': BrandsFilter,
    'category-tree': CategoryTree,
    'my-single-scroll-check': mySingleScrollCheck,
    'boolean': boolean,
    'string': string,
    'numeric': numeric,
    'sort-options': SortOptions,
  },
  name: "DesktopFilter",
  props: [
    "category",
    "visibleCategories",
    "brands",
    "params",
    "price",
    "attributes",
    "mode",
    "defaultSort",
  ],
  computed: {
    isDefaultSort() {
      return this.params.sort === this.defaultSort;
    }
  },
  methods: {
    toggleSorting() {
      this.toggle.sorting = !this.toggle.sorting;
    },
    resetSort() {
      this.params.sort = this.defaultSort;
    },
    sortLabel(value) {
      const labels = {
        'cheapest': 'ارزان‌ترین',
        'costliest': 'گران‌ترین',
        'latest': 'آخرین بروزرسانی',
        'sellers-count': 'تعداد فروشگاه‌ها',
        'most-relevant': 'مرتبط‌ترین'
      };
      return labels[value] || 'مرتب سازی';
    },
    getAttributeSelectedCount(attribute) {
      // پیدا کردن اتریبیوت انتخاب شده در params
      const selectedAttr = this.params.attributes.find(p => p.cgc_id === attribute.cgcId);

      if (!selectedAttr) return 0;

      // برای اتریبیوت‌های boolean
      if (attribute.type === 'boolean') {
        return selectedAttr.value.length;
      }

      // برای اتریبیوت‌های string (مولتیپل سلکشن)
      if (attribute.type === 'string' && Array.isArray(selectedAttr.value)) {
        return selectedAttr.value.length;
      }

      // برای اتریبیوت‌های numeric (رنج‌های انتخاب شده)
      if (attribute.type === 'numeric' && Array.isArray(selectedAttr.value)) {
        return selectedAttr.value.length;
      }

      return 0;
    },

    // clear(type, item) {
    //   if (type === 'section') {
    //     if (item === 'brands') {
    //       this.params.brand_ids = [];
    //     }
    //     if (item === 'price') {
    //       this.params.existence = false;
    //     }
    //   }
    //
    //   if (type === 'attribute') {
    //     // پیدا کردن ایندکس اتریبیوت در params و حذف آن
    //     const index = this.params.findIndex(p => p.cgc_id === item.cgcId);
    //     if (index !== -1) {
    //       this.params.splice(index, 1);
    //     }
    //   }
    // },

    // open(type, item) {
    //   // منطق باز کردن بخش‌ها
    //   if (type === 'attribute') {
    //     item.toggle = !item.toggle;
    //   }
    //   // ... سایر منطق‌های open
    // },


    clear(type, item) {
      if (type === 'section') {
        if (item === 'brands') this.params.brand_ids = [];
        if (item === 'price') this.params.existence = false;
        if (item === 'sort') this.params.sort = this.defaultSort;
        return;
      }

      if (type === 'attribute') {
        // پیدا کردن ایندکس اتریبیوت در params و حذف آن
        const index = this.params.attributes.findIndex(p => p.cgc_id === item.cgcId);
        if (index !== -1) {
          this.params.attributes.splice(index, 1);
        }
      }
    },

    onReset() {
      this.$emit('reset');
    },

    onSelectCategory(v) {
      this.$emit('select-category', v);
    },

    onAttrChange(v, id, type) {
      this.$emit('attr-change', v, id, type);
    },

    /** بسته‌شدن تمام سکشن‌ها و اتریبیوت‌ها */
    closeAll() {
      this.intAttributes.forEach(a => (a.toggle = false));
      Object.keys(this.toggle).forEach(k => (this.toggle[k] = false));
    },

    getAttrCount(attr) {
      if (!attr) return 0;

      // اگر children داشته باشد
      if (attr.children && Array.isArray(attr.children))
        return attr.children.length;

      // اگر options داشته باشد
      if (attr.options && Array.isArray(attr.options))
        return attr.options.length;

      // اگر data داشته باشد (گروهی)
      if (attr.data && Array.isArray(attr.data))
        return attr.data.length;

      return 0;
    },

    /** باز کردن یا بستن یک اتریبیوت */
    openAttribute(attr) {
      const wasOpen = attr.toggle;
      this.closeAll();

      // با تاخیر برای انیمیشن
      setTimeout(() => {
        attr.toggle = !wasOpen;
      }, 100);
    },

    /** باز کردن یا بستن سکشن یا اتریبیوت عمومی */
    open(type, item) {
      const wasOpen =
          type === 'attribute'
              ? item.toggle
              : this.toggle[item];

      this.closeAll();

      setTimeout(() => {
        if (type === 'attribute') item.toggle = !wasOpen;
        else if (type === 'section') this.toggle[item] = !wasOpen;
      }, 100);
    }
  },
  mounted() {
    this.intAttributes = this.attributes.map(a => {
      let child = null;
      if (Array.isArray(a.options)) {
        child = a.options.map(o => ({
          ...o,
          toggle: false
        }));
      }
      return {
        ...a,
        toggle: false,
        children: child
      };
    });
  }

};
</script>

<style lang="scss" scoped>
.red-color {
  color: #c8041c;
}

.active-dot {
  width: 5px;
  height: 5px;
  background-color: #c8041c;
  border-radius: 50%;
}

.rotate {
  transform: rotate(180deg);
}

.mobile-filter {
  min-height: 50px;
  height: max-content;
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  z-index: 1000;
  //background: #fff;

}

.filter-slider-button {
  width: max-content;
  padding: 5px;
  background-color: rgb(240, 240, 240);
  border-radius: 5px;
  font-size: 12px;
  font-weight: bold;
  margin: 0 5px;
  text-wrap: nowrap;

  .it-arrow-up {
    font-size: 6px !important;
    color: grey;
  }
}

.rotate {
  transform: rotate(180deg);
}

.mobile-filters-box {
  height: 50px;
  box-shadow: 0 -6px 16px rgba(0, 0, 0, 0.06);
}

.mobile-filter-box {
  padding: 0 5px;
  border-top-left-radius: 15px;
  border-top-right-radius: 15px;
  background: #fff;
  box-shadow: 0 -6px 16px rgba(0, 0, 0, 0.2);
}

.mobile-filter-box__header {
  width: 100%;
  height: 50px;
  padding: 8px;
  display: flex;
  align-items: center;
  position: relative;
}

.mobile-filter-box__drag-line {
  position: absolute;
  top: 5px;
  left: 0;
  right: 0;
  width: 62px;
  height: 8px;
  background: rgba(0, 0, 0, 0.5);
  border-radius: 4px;
  margin: 0 auto;
}

.mobile-filter-box__title {
  width: calc(100% - 25px);
  font-size: 15px;
  font-weight: bold;
  color: rgb(115, 115, 115);
}

.mobile-filter-box__close {
  width: 20px;
  height: 25px;
  display: flex;
  justify-content: end;
  align-items: center;
  font-size: 11px;
  cursor: pointer;
}

.text-small {
  font-size: 8px;
}

.arrow-box {
  font-size: 10px;
  transition: all 0.5s ease;
}
</style>
