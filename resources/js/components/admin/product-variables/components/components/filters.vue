<template>
  <div class="rounded bg-white position-relative">

    <div class="row w-100">
      <div class="col-7">
        <header-box/>
      </div>
      <div class="col-5">
        <div class="d-flex w-100">
          <div
              class="col-6 pt-2 pb-2 text-secondary d-flex align-items-center justify-content-between">
            فقط کالاهای قیمت دار
            <my-single-scroll-check :value="params.existence" v-model="params.existence"
                                    @change="onExistence"></my-single-scroll-check>
          </div>
          <div class="col-6">
            <button class="btn text-danger border border-danger" @click="onReset">حذف فیلتر ها</button>
          </div>
        </div>
      </div>
    </div>
    <div
        v-if="filters && !resetMode"
        :class="{'p-0':desktop}"
        class="col-sm-12 filter-body">
      <div class="filter-bar m-0">
        <div class="pr-2 pl-2">
          <div class="form-group row filters-box-container">
            <template v-for="(cOption) in cOptions">
              <template>
                <div class="col-sm-4 mt-3">
                  <label class="d-flex">{{ cOption['label'] }} &nbsp;
                    <div
                        v-if="loadingFiltersMode.includes('general') || loadingFiltersMode.includes(cOption['type'])"
                        class="loader d-inline-block">
                    </div>
                  </label>
                  <my-select
                      :vSelectData="reformatVSelectData(cOption['label'],cOption['options']())"
                      @change="v => onFilter(v,cOption)"
                      :value="params[cOption['name']]"
                      :params="params"
                      :disabled="false"
                      :loading-mode="loadingFiltersMode.includes('general') || loadingFiltersMode.includes(cOption['type'])"
                  />
                </div>
                <template v-if="cOption.relations !== undefined">
                  <template v-for="relation in cOption.relations">
                    <div class="col-sm-4 mt-3">
                      <label class="d-flex">{{ relation['label'] }} &nbsp;
                        <div v-if="
                                                loadingFiltersMode.includes('general') ?
                                                loadingFiltersMode.includes('general') :
                                                relation['type'] === 'category' ?
                                                loadingFiltersMode.includes('parent-category') :
                                                loadingFiltersMode.includes(relation['type'])"
                             class="loader d-inline-block"></div>
                      </label>
                      <my-select
                          :vSelectData="reformatVSelectData(relation['label'],relation['options']())"
                          @change="v => onFilter(v,relation)"
                          :value="params[relation['name']]"
                          :params="params"
                          :disabled="false"
                          :loading-mode="
                                                loadingFiltersMode.includes('general') ?
                                                loadingFiltersMode.includes('general') :
                                                relation['type'] === 'category' ?
                                                loadingFiltersMode.includes('parent-category') :
                                                loadingFiltersMode.includes(relation['type'])"
                      />
                    </div>
                  </template>
                </template>
              </template>
            </template>
          </div>
        </div>
        <div v-if="filters.attributes.length && params.category_id"
             class="form-group row filters-box-container pb-0 mb-0 pr-2 pl-2 num-en">
          <template v-for="attribute in filters.attributes">
            <template v-if="attribute.type === 'numeric'">
              <numeric
                  ref="numeric"
                  @onChange="(v) => onAttrChange(v,attribute.cgcId,'numeric')"
                  :data="attribute"
                  :params="params"
              />
            </template>
            <template v-if="attribute.type === 'string'">
              <string
                  ref="string"
                  @onChange="(v) => onAttrChange(v,attribute.cgcId,'string')"
                  :data="attribute"
                  :params="params"
              />
            </template>
            <template v-if="attribute.type === 'boolean'">
              <boolean
                  ref="boolean"
                  @onChange="(v) => onAttrChange(v,attribute.cgcId,'boolean')"
                  :data="attribute"
                  :params="params"
              />
            </template>
          </template>
        </div>

      </div>
    </div>
  </div>
</template>

<script>
import mySelect from "../../../../common/mySelect";
import myRage from "../../../../common/myRange";
import myRadio from "../../../../common/myRadio";
import mySingleScrollCheck from "../../../../common/mySingleScrollCheck";
import myCheck from "../../../../common/myCheck";
//<========attr
import boolean from "./attributes/boolean";
import string from "./attributes/string";
import numeric from "./attributes/numeric/index";
import headerBox from "./headerBox";
//<========attr
export default {
  name: "filters",
  components: {
    'my-select': mySelect,
    'my-single-scroll-check': mySingleScrollCheck,
    'my-check': myCheck,
    'my-range': myRage,
    'my-radio': myRadio,
    'boolean': boolean,
    'string': string,
    'numeric': numeric,
    'header-box': headerBox
  },
  props: {
    editMode: {
      type: Boolean,
      default() {
        return false
      }
    },
    resetPrice: {
      type: Boolean,
      default() {
        return false
      }
    },
    loadingFiltersMode: {
      type: [Array, Boolean],
      default() {
        return false
      }
    },
    desktop: {
      type: Boolean,
      default() {
        return true
      }
    },
    baseRequestsUrl: {
      type: String,
      required: true
    },
    params: {
      type: Object,
      default() {
        return {}
      }
    },
    filters: {
      price: {
        minPrice: {
          type: Number,
          default() {
            return 0
          }
        },
        maxPrice: {
          type: Number,
          default() {
            return 0
          }
        },
        defaultMinPrice: {
          type: Number,
          default() {
            return 0
          }
        },
        defaultMaxPrice: {
          type: Number,
          default() {
            return 0
          }
        },
      },
      brands: {
        type: Array,
        default() {
          return []
        }
      },
      categories: {
        type: Array,
        default() {
          return []
        }
      },
      subcategories: {
        type: Array,
        default() {
          return []
        }
      },
      attributes: {
        type: Array,
        default() {
          return []
        }
      },
    },
  },
  data: function () {
    let self = this;
    return {
      attributes: [],
      showAttr: false,
      onBrandLoaded: false,
      resetMode: false,
      rPrice: false,
      eventPrefix: 'filters:',
      resetRange: false,
      cOptions: [
        {
          name: 'parent_category_id',
          label: 'دسته بندی',
          type: 'parent-category',
          options: function () {
            return self.filters.categories;
          },
          relations: [
            {
              name: 'category_id',
              label: 'زیر دسته',
              type: 'category',
              options: function () {
                return self.filters.subcategories.filter(function (el) {
                  if (el.parent_id === self.params['parent_category_id']) return el;
                });
              }
            },
            {
              name: 'brand_id',
              label: 'برند',
              type: 'brand',
              options: function () {
                let category_id = self.params['category_id'];
                return self.filters.brands.filter(function (el) {
                  if (el.category_id === category_id) return el;
                });
              }
            }
          ],
        },
      ],
    }
  },
  methods: {
    getRelatedParamsAttrObj(cgcId) {
      function check(e, cgcId) {
        return e.cgc_id === cgcId;
      }

      let index = this.attributes.findIndex(e => check(e, cgcId));
      let obj = this.attributes[index]
      return {
        index: index,
        obj: obj,
      }
    },
    onAttrChange(value, cgcId) {
      let result = this.getRelatedParamsAttrObj(cgcId);
      let obj = result.obj;
      let index = result.index;
      if (obj !== undefined) {
        if (value && value.length) {
          obj.value = value
          this.attributes[index] = obj;
        } else {
          if (index > -1) {
            this.attributes.splice(index, 1);
          }
        }
      } else {
        if (value && value.length) {
          let attr = {
            cgc_id: cgcId,
            value: value
          }
          this.attributes.push(attr)
        }
      }
      this.params['attributes'] = this.attributes;
    },
    ////////////////////////here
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
    rangeChangedValues(e) {
      if (e.minValue && e.maxValue && !this.rPrice) {
        this.params.min_price = e.minValue;
        this.params.max_price = e.maxValue;
      } else {
        this.$emit(this.eventPrefix + 'priceChanged')
        this.rPrice = false;
      }
    },
    onReset() {
      this.$emit(this.eventPrefix + 'onReset')
    },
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
    changed() {
      this.$emit(this.eventPrefix + 'changed')
    },
    onShowAttr() {
      // this.showAttr = this.filters.attributes.find((e) => {
      //   return e.categoriesIds.includes(this.params.category_id)
      // }) === undefined ? false : true;
    },
    onPrice() {
      this.params.existence = true;
      this.$emit(this.eventPrefix + 'onPrice')
    },
    onExistence() {
      this.changed();
    },
    reformatVSelectData(placeholder, data, type) {
      const vSelectData = {
        placeholder: '',
        clearable: true,
        multiple: type,
        searchable: false,
        showWithPlaceholder: false,
        components: {
          mySelect,
          Deselect: {
            render: createElement => createElement('span', {
              attrs: {class: 'it it-close select-close-icon'}
            },),
          },
          // OpenIndicator: {
          //  render: createElement => createElement('span', '🔽'),
          //},
        },
        options: {
          format: {
            optionLabelName: 'text',
            optionValueName: 'value',
          },
          data: [
            {text: 'One', value: 1},
          ]
        },
        pagination: false,// or pagination:false
      };
      vSelectData.placeholder = placeholder;
      vSelectData.options.data = data;
      if (data.length > 15) {
        vSelectData.searchable = true;
      }
      return vSelectData;
    },
  },
  watch: {
    resetPrice: function (data) {
      this.rPrice = data;
    },
    attributes: {
      handler(data) {
        this.onShowAttr();
      },
      deep: true
    }
    /*
    loadingFiltersMode: {
      handler(data) {
        if (!data.length) {
          this.onShowAttr();
        } else if (data.includes('brand')) {
          this.onShowAttr();
        }
      },
      deep: true
    }
    */
  },
  mounted() {
    //this.onShowAttr();
  },
}
</script>

<style lang="scss" scoped>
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
  background-color: #1a73e8 !important;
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
