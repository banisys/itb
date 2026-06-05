<template>
  <div class="rounded bg-white position-relative w-100">
    <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>
    <Desktop
        v-if="desktop"
        :category="category"
        :mode="mode"
        :visible-categories="visibleCategories"
        :brands="brands"
        :params="params"
        :price="price"
        :attributes="attributes"
        @reset="onReset"
        @select-category="onSelectCategory"
        @attr-change="onAttrChange"
    />
    <Mobile
        v-else
        :category="category"
        :mode="mode"
        :default-sort="defaultSort"
        :visible-categories="visibleCategories"
        :brands="brands"
        :params="params"
        :price="price"
        :attributes="attributes"
        @reset="onReset"
        @select-category="onSelectCategory"
        @attr-change="onAttrChange"
    />

    <!--    &lt;!&ndash;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;filter-header&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&ndash;&gt;-->
    <!--    <div class="d-flex align-items-center justify-content-between filter-header w-100">-->
    <!--      <div class="d-flex align-items-center justify-content-center"-->
    <!--           :style="[!desktop ? {cursor:'pointer'}:'']"-->
    <!--           @click="$emit('close')">-->
    <!--        <span class="m-0">-->
    <!--          <i class="it it-filter"></i>-->
    <!--        </span>-->
    <!--        <span class="ml-2">فیلتر ها</span>-->
    <!--      </div>-->
    <!--      <div class="text-primary-1" style="font-weight: 500" role="button" @click="onReset()">-->
    <!--        حذف همه ی فیلتر ها-->
    <!--      </div>-->
    <!--    </div>-->
    <!--    &lt;!&ndash;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;filter-hr&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&ndash;&gt;-->
    <!--    <div class="w-100 filter-hr">-->
    <!--      <div class="w-100"></div>-->
    <!--    </div>-->
    <!--    &lt;!&ndash;cats-ok&ndash;&gt;-->
    <!--    <div class="border-bottom" v-if="category.children_count">-->
    <!--      <div @click="toggle.categories = !toggle.categories"-->
    <!--           class="d-flex justify-content-between align-items-center pt-3 pb-3 cursor-pointer">-->
    <!--        <span class="font-weight-bold">دسته بندی ها</span>-->
    <!--        <span style="font-size: 10px;transition: all 0.5s ease;" :class="{ rotate: toggle.categories }"><i-->
    <!--            class="it it-arrow-down"></i></span>-->
    <!--      </div>-->
    <!--      <VueSlideToggle :open="toggle.categories" :duration="500">-->
    <!--        <category-tree-->
    <!--            v-if="visibleCategories.length"-->
    <!--            :categories="visibleCategories"-->
    <!--            :selected-category="category"-->
    <!--            :selected-id="category.id"-->
    <!--            :is-root="true"-->
    <!--            :layer="0"-->
    <!--            @select="onSelectCategory"-->
    <!--        />-->
    <!--      </VueSlideToggle>-->
    <!--    </div>-->
    <!--    &lt;!&ndash;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;handle-with-js-&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&#45;&ndash;&gt;-->
    <!--    &lt;!&ndash;brands-ok&ndash;&gt;-->
    <!--    <div class="border-bottom" v-if="brands.length">-->
    <!--      <div @click="toggle.brands = !toggle.brands"-->
    <!--           class="d-flex justify-content-between align-items-center pt-3 pb-3 cursor-pointer">-->
    <!--        <span class="font-weight-bold">برند</span>-->
    <!--        <span style="font-size: 10px; transition: all 0.5s ease;" :class="{ rotate: toggle.brands }">-->
    <!--        <i class="it it-arrow-down"></i>-->
    <!--      </span>-->
    <!--      </div>-->
    <!--      <VueSlideToggle :open="toggle.brands" :duration="500">-->
    <!--        <brands-filter-->
    <!--            v-model="params.brand_ids"-->
    <!--            :brands="brands"-->
    <!--        />-->
    <!--      </VueSlideToggle>-->
    <!--    </div>-->
    <!--    &lt;!&ndash;existence-ok&ndash;&gt;-->
    <!--    <div class="border-bottom">-->
    <!--      <div-->
    <!--          class="pt-3 pb-3 d-flex align-items-center justify-content-between">-->
    <!--        <span class="text-secondary font-weight-bold">فقط کالاهای موجود</span>-->
    <!--        <my-single-scroll-check :value="params.existence" v-model="params.existence"></my-single-scroll-check>-->
    <!--      </div>-->
    <!--    </div>-->
    <!--    &lt;!&ndash;price-range-slider-ok&ndash;&gt;-->
    <!--    <div class="border-bottom">-->
    <!--      <div @click="toggle.price = !toggle.price"-->
    <!--           class="d-flex justify-content-between align-items-center pt-3 pb-3 cursor-pointer">-->
    <!--        <span class="font-weight-bold">  حدود قیمت مدنظر</span>-->
    <!--        <span style="font-size: 10px; transition: all 0.5s ease;" :class="{ rotate: toggle.price }">-->
    <!--        <i class="it it-arrow-down"></i>-->
    <!--      </span>-->
    <!--      </div>-->
    <!--      <VueSlideToggle :open="toggle.price" :duration="500">-->
    <!--        <price-picker-parent-->
    <!--            @onInputClick="params.existence = true"-->
    <!--            @onRangeDown="params.existence = true"-->
    <!--            :disabled="params.existence"-->
    <!--            :value="params.price"-->
    <!--            v-model="params.price"-->
    <!--            :min-allowed="price.min"-->
    <!--            :max-allowed="price.max"-->
    <!--            :step="10"-->
    <!--        />-->
    <!--      </VueSlideToggle>-->
    <!--    </div>-->
    <!--    &lt;!&ndash;attrs..&ndash;&gt;-->
    <!--    <div v-if="attributes.length"-->
    <!--         class="form-group row filters-box-container pb-0 mb-0 pr-2 pl-2 num-en">-->
    <!--      <template v-for="attr in attributes">-->
    <!--        <template v-if="attr.gCFieldId && typeof attr.gCFieldId !== 'undefined'">-->
    <!--          <label class="w-100 pr-3 pl-3 font-weight-bold">-->
    <!--            {{ attr.label }}-->
    <!--          </label>-->
    <!--          <template v-for="attribute in attr.data">-->
    <!--            <template v-if="attribute.type === 'numeric'">-->
    <!--              <numeric-->
    <!--                  style="padding: 7px 0;"-->
    <!--                  class="border-bottom"-->
    <!--                  ref="numeric"-->
    <!--                  @onChange="(v) => onAttrChange(v,attribute.cgcId,'numeric')"-->
    <!--                  :data="attribute"-->
    <!--                  :params="params"-->
    <!--              />-->
    <!--            </template>-->
    <!--            <template v-if="attribute.type === 'string'">-->
    <!--              <string-->
    <!--                  style="padding: 7px 0;"-->
    <!--                  class="border-bottom"-->
    <!--                  ref="string"-->
    <!--                  @onChange="(v) => onAttrChange(v,attribute.cgcId,'string')"-->
    <!--                  :data="attribute"-->
    <!--                  :params="params"-->
    <!--              />-->
    <!--            </template>-->
    <!--            <template v-if="attribute.type === 'boolean'">-->
    <!--              <boolean-->
    <!--                  style="padding: 7px 0;"-->
    <!--                  class="border-bottom"-->
    <!--                  ref="boolean"-->
    <!--                  @onChange="(v) => onAttrChange(v,attribute.cgcId,'boolean')"-->
    <!--                  :data="attribute"-->
    <!--                  :params="params"-->
    <!--              />-->
    <!--            </template>-->
    <!--          </template>-->
    <!--        </template>-->
    <!--        <template v-else>-->
    <!--          <template v-if="attr.type === 'numeric'">-->
    <!--            <numeric-->
    <!--                style="padding: 7px 0;"-->
    <!--                class="border-bottom"-->
    <!--                ref="numeric"-->
    <!--                @onChange="(v) => onAttrChange(v,attr.cgcId,'numeric')"-->
    <!--                :data="attr"-->
    <!--                :params="params"-->
    <!--            />-->
    <!--          </template>-->
    <!--          <template v-if="attr.type === 'string'">-->
    <!--            <string-->
    <!--                style="padding: 7px 0;"-->
    <!--                class="border-bottom"-->
    <!--                ref="string"-->
    <!--                @onChange="(v) => onAttrChange(v,attr.cgcId,'string')"-->
    <!--                :data="attr"-->
    <!--                :params="params"-->
    <!--            />-->
    <!--          </template>-->
    <!--          <template v-if="attr.type === 'boolean'">-->
    <!--            <boolean-->
    <!--                style="padding: 7px 0;"-->
    <!--                class="border-bottom"-->
    <!--                ref="boolean"-->
    <!--                @onChange="(v) => onAttrChange(v,attr.cgcId,'boolean')"-->
    <!--                :data="attr"-->
    <!--                :params="params"-->
    <!--            />-->
    <!--          </template>-->
    <!--        </template>-->
    <!--      </template>-->
    <!--    </div>-->


  </div>

</template>

<script>
//<========attr
// import boolean from "./components/components/attributes/boolean";
// import string from "./components/components/attributes/string";
// import numeric from "./components/components/attributes/numeric/index";
// import mySingleScrollCheck from "@/js/components/common/mySingleScrollCheck.vue";
//<========attr
// import {VueSlideToggle} from "vue-slide-toggle";
// import CategoryTree from "@/js/components/site/categories/components/components/CategoryTreeFilter.vue";
// import BrandsFilter from "@/js/components/site/categories/components/components/BrandsFilter.vue";
// import PricePickerParent from "@/js/components/site/categories/components/components/PricePickerParent.vue";
import Desktop from "@/js/components/site/categories/components/Desktop.vue";
import Mobile from "@/js/components/site/categories/components/Mobile.vue";

export default {
  name: "filters",
  components: {
    Desktop,
    Mobile,
    // 'vue-slide-toggle': VueSlideToggle,
    // 'price-picker-parent': PricePickerParent,
    // 'brands-filter': BrandsFilter,
    // 'category-tree': CategoryTree,
    // 'my-single-scroll-check': mySingleScrollCheck,
    // 'boolean': boolean,
    // 'string': string,
    // 'numeric': numeric,
  },
  props: {
    mode: {
      type: String,
      default() {
        return 'sql'
      },
      required: true,
    },
    category: {
      type: Object,
      default() {
        return {}
      },
      required: true,
    },
    categories: {
      type: Array,
      default() {
        return {}
      },
      required: true,
    },
    attributes: {
      type: Array,
      default() {
        return []
      },
    },
    brands: {
      type: Array,
      default() {
        return {}
      },
      required: true,
    },
    desktop: {
      type: Boolean,
      default() {
        return true
      }
    },
    price: {
      min: {
        type: Number,
        default() {
          return 0
        }
      },
      max: {
        type: Number,
        default() {
          return 0
        }
      },
    },
    defaultSort: {
      type: String,
      default() {
        return 'sellers-count'
      }
    },
  },
  data: function () {
    let self = this;
    return {
      params: self.dParams(),
      mounted: false,
      pageChanged: false,
      //<======================
      eventPrefix: 'filters:',
    }
  },
  methods: {
    updateParamsFromUrl() {
      const urlParams = new URLSearchParams(window.location.search);

      // برندها
      const brands = urlParams.get('brands');
      this.params.brand_ids = brands ? brands.split(',').map(Number) : [];

      // قیمت
      const min = urlParams.get('min');
      const max = urlParams.get('max');
      this.params.price = {
        min: min ? Number(min) : this.price.min,
        max: max ? Number(max) : this.price.max,
      };

      // وجود فیلتر قیمت یعنی existence فعاله
      this.params.existence = !!(min || max);

      // مرتب‌سازی و جستجو و صفحه
      const sort = urlParams.get('sort');
      const page = urlParams.get('page');
      const q = urlParams.get('q');

      this.params.sort = sort || this.defaultSort;
      this.params.page = page ? Number(page) : 1;
      this.params.q = q || '';

      // ویژگی‌ها (attributes)
      const attributes = [];
      for (const [key, value] of urlParams.entries()) {
        if (!key.startsWith('attr_')) continue;

        const cgc_id = Number(key.replace('attr_', ''));
        const values = value.split(',').map(v => {
          // فرمت بازه‌ای مثل: unit_37:0-5
          const match = v.match(/^unit_(\d+):(\d+)-(\d+)$/);
          if (match) {
            return {
              unit_id: match[1],
              unit_min_value: match[2],
              unit_max_value: match[3],
            };
          }

          // در غیر این صورت مقدار ساده
          return isNaN(v) ? v : Number(v);
        });

        attributes.push({cgc_id, value: values});
      }

      this.params.attributes = attributes;
    },

    updateUrl() {
      const newParams = this.params;
      const query = {};

      // --- برندها ---
      if (Array.isArray(newParams.brand_ids) && newParams.brand_ids.length) {
        query.brands = newParams.brand_ids.join(',');
      }

      // --- قیمت ---
      if (newParams.existence) {
        if (newParams.price?.min) query.min = newParams.price.min;
        if (newParams.price?.max) query.max = newParams.price.max;
      }

      // --- مرتب‌سازی ---
      if (newParams.sort && newParams.sort !== this.defaultSort) {
        query.sort = newParams.sort;
      }

      // --- جستجو ---
      if (newParams.q) {
        query.q = newParams.q;
      }

      // --- صفحه ---
      if (newParams.page && newParams.page > 1) {
        query.page = newParams.page;
      }
// --- ویژگی‌ها (attributes) ---
      // ویژگی‌ها (attributes)
      console.log(this.params.attributes)
      if (Array.isArray(newParams.attributes) && newParams.attributes.length) {
        newParams.attributes.forEach(({cgc_id, value}) => {

          if (!value?.length) return;
          console.log('value')
          const formatted = value.map(v => {
            if (typeof v === 'object' && v.unit_id) {
              // ساختار بازه‌ای
              return `unit_${v.unit_id}:${v.unit_min_value || 0}-${v.unit_max_value || 0}`;
            }
            return v; // مقدار ساده
          }).join(',');

          query[`attr_${cgc_id}`] = formatted;
        });
      }


      // --- ساخت query string ---
      const qs = Object.entries(query)
          .map(([key, value]) => `${key}=${encodeURI(value)}`)
          .join('&');

      const newUrl = `${window.location.pathname}${qs ? '?' + qs : ''}`;
      const currentUrl = window.location.href.replace(window.location.origin, '');

      // --- فقط در صورت تغییر URL ---
      if (newUrl !== currentUrl) {
        window.history.pushState({}, '', newUrl);
        this.updateSortLinks?.();
      }
    },

    updateSortLinks() {
      const links = document.querySelectorAll('.sorting-items-container a');
      const baseUrl = window.location.pathname;
      const currentParams = new URLSearchParams(window.location.search);
      // هر لینک sort رو بازسازی کن
      links.forEach(link => {
        const url = new URL(link.href);
        const sortValue = url.searchParams.get('sort');

        // کپی از پارامترهای فعلی بساز
        const newParams = new URLSearchParams(currentParams);
        newParams.set('sort', sortValue);

        // آدرس جدید بساز
        link.href = `${baseUrl}?${newParams.toString()}`;
      });
    },
    updateActiveSortLink(currentUrl) {
      const urlParams = new URL(currentUrl).searchParams;
      let currentSort = urlParams.get('sort');

      if (currentSort === null) {
        currentSort = this.defaultSort;
      }

      // حذف کلاس فعال از همه لینک‌ها
      document.querySelectorAll('.sorting-items-container a').forEach(a => {
        a.classList.remove('text-danger');
        a.classList.add('text-secondary');

        const linkSort = new URL(a.href).searchParams.get('sort');
        if (linkSort === currentSort) {
          a.classList.remove('text-secondary');
          a.classList.add('text-danger');
        }
      });
    },
    loadProductsFromCurrentPage(url) {
      window.scrollTo({top: 0, behavior: 'smooth'});
      this.$root.loading = true
      axios.get(url, {headers: {'Accept': 'application/json'}})
          .then(response => {
            this.$store.state.products.onAjax = true
            const data = response.data;
            this.$store.dispatch('products/setProductsFromSSR', data.products.data);
            const paginationContainer = document.querySelector('#pagination-container');
            if (paginationContainer) {
              if (data.pagination_html.trim() !== '') {
                document.querySelector('#pagination-container').innerHTML = response.data.pagination_html;
              } else {
                document.querySelector('#pagination-container').innerHTML = '';
              }
            }
            const countBox = document.querySelector('.items-count-box');
            if (countBox) {
              countBox.innerHTML = `${data.total.toLocaleString('fa-IR')} مورد یافت شد`;
            }
            this.updateActiveSortLink(url);
          })
          .catch(error => console.error('Error loading products:', error)).finally(() => {
        this.$root.loading = false
      });
    },
    dParams() {
      return {
        sort: this.defaultSort,
        attributes: [],
        brand_ids: [],
        existence: false,
        q: '',
        price: {
          min: this.price.min,
          max: this.price.max,
        },
        page: 1,
        isPopState: false,
        debounceTimer: null
      }
    },
    onReset() {
      this.params = this.dParams()
    },
    onSelectCategory(cat) {
      window.location.href = cat.link;
    },
    // setPageData(results, filters) {
    //   if (results) {
    //     this.currentData = results.products;
    //
    //     let urls = []
    //     for (let i = 0; i < 4; i++) {
    //       urls.push(`${this.$store.state.siteUrl}p_${results.products.data[i]?.id}.aspx`)
    //     }
    //
    //     this.$root.prerender(urls)
    //   }
    //   if (filters.status) {
    //     if (this.loadingFiltersMode.includes('parent-category') || this.loadingFiltersMode.includes('general')) {
    //       this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'parent-category');
    //       this.priceChangers = this.removeArrayByValue(this.priceChangers, 'parent-category');
    //       this.currentFilters.categories = filters.categories;
    //       this.currentFilters.subcategories = filters.subcategories;
    //       this.setNewPriceData(filters.price);
    //     }
    //     if (this.loadingFiltersMode.includes('attribute') || this.loadingFiltersMode.includes('general')) {
    //       this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'attribute');
    //       this.priceChangers = this.removeArrayByValue(this.priceChangers, 'attribute');
    //       /*******0020******/
    //       this.currentattributes = attributes;
    //       /*******0020******/
    //       this.setNewPriceData(filters.price);
    //     }
    //     if (this.loadingFiltersMode.includes('brand') || this.loadingFiltersMode.includes('general')) {
    //       this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'brand');
    //       this.priceChangers = this.removeArrayByValue(this.priceChangers, 'brand');
    //       //this.currentattributes = attributes;
    //       this.currentFilters.brands = filters.brands;
    //       this.setNewPriceData(filters.price);
    //     }
    //     if (this.loadingFiltersMode.includes('price')) {
    //       this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'price');
    //       this.setNewPriceData(filters.price);
    //     }
    //     this.loadingFiltersMode = this.removeArrayByValue(this.loadingFiltersMode, 'general');
    //   }
    // },
    // getFilters(type) {
    //
    //   let url = window.location.href;
    //
    //   axios.get(url, {
    //     params: {type: type, wants_filters: true}
    //   }).then(response => {
    //     this.attributes = response.data.attributes;
    //   });
    //
    //   // try {
    //   //   this.mainParams.type = type;
    //   //   //if (!this.priceChangers.includes(this.mainParams.type) && this.mainParams.type !== 'price') {this.priceChangers.push(this.mainParams.type);}
    //   //   //if (!this.loadingFiltersMode.includes(this.mainParams.type)) {this.loadingFiltersMode.push(this.mainParams.type);}
    //   //    axios.get(this.$store.state.siteUrl + 'api/search/filters/public?page=' + this.mainParams.page, {
    //   //     params: this.mainParams
    //   //   }).then(response => {
    //   //     //response.data.filters
    //   //     this.setPageData(null, response.data);
    //   //     this.setUrlParams();
    //   //   });
    //   // } catch (error) {
    //   //   this.loadingFiltersMode = [];
    //   //   if (error.response.status === 429) {
    //   //     this.$root.toastr.error('درخواست بیش از حد مجاز!')
    //   //   } else {
    //   //     this.$root.toastr.error('خطای غیر منتظره!')
    //   //   }
    //   // }
    // },
    onQ(q) {
      this.params.q = q.replace(/\s+/g, ' ').trim();
    },

    getRelatedParamsAttrObj(cgcId) {
      const attrs = this.params.attributes || [];
      const index = attrs.findIndex(e => e.cgc_id === cgcId || e.cgcId === cgcId);
      const obj = index > -1 ? attrs[index] : undefined;
      return {index, obj};
    },

    onAttrChange(value, cgcId, type) {
      if (!Array.isArray(this.params.attributes)) {
        this.params.attributes = [];
      }
      const {index, obj} = this.getRelatedParamsAttrObj(cgcId);
      const hasValue = Array.isArray(value) ? value.length > 0 : !!value;
      if (obj) {
        if (hasValue) {
          obj.value = value;
          this.params.attributes[index] = obj;
        } else {
          this.params.attributes.splice(index, 1);
        }
      } else if (hasValue) {
        this.params.attributes.push({
          cgc_id: cgcId,
          value: value,
        });
      }
    },


    /**
     resetParams(name) {
     if (name === 'parent_category_id') {
     this.params['category_id'] = '';
     this.params['brand_id'] = '';
     this.params['attributes'] = [];
     } else if (name === 'category_id') {
     this.params['attributes'] = [];
     this.params['brand_id'] = '';
     }
     },
     **/
    /**
     onFilter(v, filter) {
     if (!v) {
     this.$emit(this.eventPrefix + 'onClear', filter.type)
     }
     if (filter !== undefined) {
     this.params[filter.name] = v;
     this.resetParams(filter.name);
     }
     this.changed();
     },
     **/
    // changed() {
    //   this.$emit(this.eventPrefix + 'changed')
    // },
    // onShowAttr() {
    //   // this.showAttr = this.attributes.find((e) => {
    //   //   return e.categoriesIds.includes(this.params.category_id)
    //   // }) === undefined ? false : true;
    // },
    // onExistence() {
    //   this.changed();
    // },
  },
  computed: {
    visibleCategories() {
      return this.categories
    },
  },


  watch: {
    '$store.state.search.changed': function () {
      this.onQ(this.$store.state.search.params.q)
    },
    params: {
      deep: true,
      handler(v) {
        console.log('deep changed', v)
        if (!this.pageChanged) {
          this.params.page = 1;
        } else {
          this.pageChanged = false
        }
        if (this.isPopState) {
          this.isPopState = false;
          return;
        }
        // ✅ debounce برای لود معمولی
        clearTimeout(this.debounceTimer);
        this.debounceTimer = setTimeout(() => {
          this.updateUrl();
          if (this.mounted) {
            const url = window.location.href;
            this.loadProductsFromCurrentPage(url);
          }
        }, 400);
      }
    }
  },
  beforeMount() {
    //<==URL Parameter Handler
    this.updateParamsFromUrl();
    window.addEventListener('popstate', () => {
      clearTimeout(this.debounceTimer);
      this.isPopState = true;
      const url = window.location.href;
      this.updateParamsFromUrl();
      this.loadProductsFromCurrentPage(url);
    });
  },
  mounted() {


    console.log(this.params.attributes)
    console.log(this.attributes)


    //this.getFilters('general')

    this.$store.state.search.placeholder = `جستجو در ${this.category.name}`;
    this.$store.state.search.mode = this.mode;
    this.$store.state.search.suggestions = false;
    this.$store.state.search.migration = false;
    //<==AJAX Pagination - Sorting / Setup
    setTimeout(() => {
      this.mounted = true;
      document.addEventListener('click', e => {
        const link = e.target.closest('#pagination-container a, .sorting-items-container a');
        if (!link) return;
        e.preventDefault();
        link.blur();
        if (link.closest('#pagination-container')) {
          const url = new URL(link.href);
          const page = url.searchParams.get('page') || 1;
          this.pageChanged = true
          this.params.page = Number(page);
          return;
        }
        if (link.closest('.sorting-items-container')) {
          const url = new URL(link.href);
          const sortParam = url.searchParams.get('sort');
          if (sortParam) {
            this.params.sort = sortParam;
          }
        }
      });
    }, 500);
  },
}
</script>

<style lang="scss" scoped>
.filter-hr {
  padding: 10px 0 0 0;

  div {
    border-top: 1px solid rgb(230, 230, 230);
  }
}

.rotate {
  transform: rotate(180deg) !important;
}

//.border-bottom {
//  border-bottom: 1px solid rgb(250,250,250) !important;
//}

//<========================
.loader {
  border: 5px solid #f3f3f3;
  border-radius: 50%;
  border-top: 5px solid #3498db;
  width: 20px;
  height: 20px;
  -webkit-animation: spin 1s linear infinite; /* Safari */
  animation: spin 0.5s linear infinite;
}

/* Safari */
@-webkit-keyframes spin {
  0% {
    -webkit-transform: rotate(0deg);
  }
  100% {
    -webkit-transform: rotate(360deg);
  }
}

@keyframes spin {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}

.blue-btn {
  background-color: #007bff !important;
  color: white;
}

.disable-box {
  position: relative;

  .cover {
    cursor: not-allowed;
    z-index: 50;
    position: absolute;
    background-color: black;
    opacity: 0.1;
    top: -2px;
    bottom: -2px;
    left: 0px;
    right: 0px;
  }
}
</style>
