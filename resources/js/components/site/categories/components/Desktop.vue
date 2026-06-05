<template>
  <div class="desktop-filter">
    <!--filter-header-->
    <div class="d-flex align-items-center justify-content-between filter-header w-100">
      <div class="d-flex align-items-center justify-content-center">
        <span class="m-0">
          <i class="it it-filter"></i>
        </span>
        <span class="ml-2">فیلتر ها</span>
      </div>
      <div class="text-primary-1" style="font-weight: 500" role="button" @click="onReset()">
        حذف همه ی فیلتر ها
      </div>
    </div>

    <!--filter-hr-->
    <div class="w-100 filter-hr">
      <div class="w-100"></div>
    </div>

    <!--categories-->
    <div class="border-bottom" v-if="category.children_count">
      <div @click="toggle.categories = !toggle.categories"
           class="d-flex justify-content-between align-items-center pt-3 pb-3 cursor-pointer">
        <span class="font-weight-bold">دسته بندی ها</span>
        <span style="font-size: 10px;transition: all 0.5s ease;" :class="{ rotate: toggle.categories }"><i
            class="it it-arrow-down"></i></span>
      </div>
      <VueSlideToggle :open="toggle.categories" :duration="500">
        <category-tree
            v-if="visibleCategories.length"
            :categories="visibleCategories"
            :selected-category="category"
            :selected-id="category.id"
            :is-root="true"
            :layer="0"
            @select="onSelectCategory"
        />
      </VueSlideToggle>
    </div>

    <!--brands-->
    <div class="border-bottom" v-if="brands.length">
      <div @click="toggle.brands = !toggle.brands"
           class="d-flex justify-content-between align-items-center pt-3 pb-3 cursor-pointer">
        <span class="font-weight-bold">برند</span>
        <span style="font-size: 10px; transition: all 0.5s ease;" :class="{ rotate: toggle.brands }"><i
            class="it it-arrow-down"></i></span>
      </div>
      <VueSlideToggle :open="toggle.brands" :duration="500">
        <brands-filter v-model="params.brand_ids" :brands="brands"/>
      </VueSlideToggle>
    </div>

    <!--existence-->
    <div class="border-bottom">
      <div class="pt-3 pb-3 d-flex align-items-center justify-content-between">
        <span class="text-secondary font-weight-bold">فقط کالاهای موجود</span>
        <my-single-scroll-check :value="params.existence" v-model="params.existence"/>
      </div>
    </div>

    <!--price-range-->
    <div class="border-bottom">
      <div @click="toggle.price = !toggle.price"
           class="d-flex justify-content-between align-items-center pt-3 pb-3 cursor-pointer">
        <span class="font-weight-bold">حدود قیمت مدنظر</span>
        <span style="font-size: 10px; transition: all 0.5s ease;" :class="{ rotate: toggle.price }"><i
            class="it it-arrow-down"></i></span>
      </div>
      <VueSlideToggle :open="toggle.price" :duration="500">
        <price-picker-parent
            @onInputClick="params.existence = true"
            @onRangeDown="params.existence = true"
            :disabled="params.existence"
            :value="params.price"
            v-model="params.price"
            :min-allowed="price.min"
            :max-allowed="price.max"
            :step="10"
        />
      </VueSlideToggle>
    </div>

    <!--attributes-->
    <div v-if="attributes.length" class="w-100">
      <template v-for="attr in attributes">
        <template v-if="attr.gCFieldId">
          <label class="w-100 pr-3 pl-3 font-weight-bold">{{ attr.label }}</label>
          <template v-for="attribute in attr.data">
            <component
                :is="attribute.type"
                style="padding: 7px 0;"
                class="border-bottom  w-100"
                :data="attribute"
                :params="params"
                @onChange="(v) => onAttrChange(v, attribute.cgcId, attribute.type)"
            />
          </template>
        </template>
        <template v-else>
          <component
              :is="attr.type"
              style="padding: 7px 0;"
              class="border-bottom  w-100"
              :data="attr"
              :params="params"
              @onChange="(v) => onAttrChange(v, attr.cgcId, attr.type)"
          />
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

export default {
  data() {
    return {
      toggle: {
        brands: true,
        price: true,
        categories: true,
      },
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
  methods: {
    onReset() {
      this.$emit('reset');
    },
    onSelectCategory(v) {
      this.$emit('select-category', v);
    },
    onAttrChange(v, id, type) {
      this.$emit('attr-change', v, id, type);
    }
  }
};
</script>

<style scoped>
.rotate {
  transform: rotate(180deg);
}
</style>
