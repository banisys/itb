<template>
  <div class="rounded numeric-box str-box position-relative"
       style="width: 400px; background-color: rgba(0, 0, 0, 0.03)">
    <div class="d-flex align-items-center justify-content-between">
      <div class="d-flex justify-content-between align-items-center" style="width: 310px">
        <template v-if="rowData.string_values_type === 'JG' || rowData.string_values_type === 'D&G'">
          <div :style="[rowData.string_values_type === 'D&G' ? {minWidth:'150px'} : {minWidth:'200px',width:'100%'}]">
            <input :dir="[rtlStatus ? 'rtl' : 'ltr']" @change="onChange" type="text" v-model="params.string_value"
                   class="form-control">
          </div>
        </template>
        <template v-if="rowData.string_values_type === 'D&G'">
          &nbsp;
          &nbsp;
        </template>
        <template v-if="rowData.string_values_type === 'JD' || rowData.string_values_type === 'D&G'">
          <div :style="[rowData.string_values_type === 'D&G' ? {minWidth:'150px'} : {minWidth:'200px',width:'100%'}]">
            <!--------------------------string-multiple-------------------------->
            <template v-if="rowData.string_multiple">
              <vue-multi-select
                  @close="onMultiClose"
                  class="form-select w-100 vue-multi-select text-left"
                  ref="multiSelect"
                  v-model="multiSelectVal"
                  :options="options"
                  :btnLabel="btnLabel"
                  :selectOptions="selectOptions"/>
            </template>
            <!--------------------------string-multiple-------------------------->
            <template v-else>
              <select value="null" v-model="selectVal" placeholder="متن دلخواه" class="form-control">
                <option value="null"
                        v-if="rowData.string_values_type === 'D&G'" disabled>متن دلخواه
                </option>
                <option value="null" v-else disabled>انتخاب مقدار</option>
                <option :value="item.id" v-for="item in rowData.values">
                  {{ item.value }}
                </option>
              </select>
            </template>
          </div>
        </template>
      </div>
      <div class="custom-control custom-checkbox" v-if="!params.c_field_value_ids.length && rowData.string_values_type !== 'JD'">
        <input
            v-model="rtlStatus"
            :id="'string-value-rtl-' + rowData.cfield_id + '-' + rowData.g_cfield_id"
            type="checkbox"
            value="1"
            class="custom-control-input"
            tabindex="-1"
        >
        <label
            :for="'string-value-rtl-' + rowData.cfield_id + '-' + rowData.g_cfield_id"
            class="custom-control-label">
          &nbsp;
          RTL
          &nbsp;
        </label>
      </div>
    </div>
    <div class="invalid-feedback d-block mt-1"
         v-if="errors.hasError('c_field_value_id') || errors.hasError('string_value')">
      <template v-if="errors.hasError('c_field_value_id')">
        {{ errors.first('c_field_value_id') }}
      </template>
      <template v-if="errors.hasError('string_value')">
        <template v-if="errors.hasError('c_field_value_id')">
          /
        </template>
        {{ errors.first('string_value') }}
      </template>
    </div>
  </div>
</template>

<script>
import axiosMixin from "../../../../common/axiosMixin";
import vueMultiSelect from "vue-multi-select";
import VueLazyRenderer from 'vue-lazy-renderer';

export default {
  components: {vueMultiSelect, VueLazyRenderer},
  mixins: [axiosMixin],
  data() {
    return {
      /*********************vue-multi-select********************/
      btnLabel: values => `انتخاب شده (${values.length})`,
      name: 'لیست واحد ها',
      values: [],
      options: {
        multi: true,
        groups: false,
      },
      /*********************vue-multi-select********************/
      multiSelectVal: [],
      rtlStatus: 0,
      selectVal: 'null',
      params: {
        product_id: null,
        c_field_value_ids: [],
        string_value: null,
        cfield_g_cfield_id: null,
        rtl: 0,
      },
    }
  },
  name: "string",
  methods: {
    onMultiClose() {
      this.params.string_value = null;
      this.$emit('onString', this.params)
    },
    checked() {
      if (this.rowData.string_values_type === 'JG') {
        this.rtlStatus = this.rowData.string_value_rtl;
      } else {
        if (this.rowData.string_values_type === 'D&G' && this.params.c_field_value_ids.length === 1) {
          let obj = this.$root.searchArrObj('id', parseInt(this.params.c_field_value_ids[0]), this.rowData.values);
          if (obj !== undefined) {
            this.rtlStatus = obj.rtl;
          }
        } else {
          this.rtlStatus = this.rowData.string_value_rtl;
        }
      }
    },
    onChange() {
      if (this.rowData.string_values_type === 'D&G' && this.stringValue) {
        this.selectVal = 'null';
        this.multiSelectVal = [];
        this.params.c_field_value_ids = [];
      }
      this.$emit('onString', this.params)
    },
    setParamsCFieldIds(v) {
      let arr = [];
      if (v && v.length) {
        v.forEach((i) => {
          if (typeof i.value !== "undefined") {
            arr.push(i.value);
          }
        })
      }
      this.params.c_field_value_ids = arr;
    },
    onSetData(v) {
      this.params.product_id = this.productId;
      this.params.string_value = v.string_value;
      this.params.cfield_g_cfield_id = v.id;
      /***********************************************/
      if (v.c_field_value_ids) {
        if (!v.string_multiple) {
          if (!v.c_field_value_ids.includes(",")) {
            this.selectVal = parseInt(v.c_field_value_ids);
            this.params.c_field_value_ids = [v.c_field_value_ids];
          }
        } else {
          let ids = v.c_field_value_ids.split(",");
          let multiSelectVal = [];
          ids.forEach((id) => {
            let obj = this.$root.searchArrObj('id', parseInt(id), v.values);
            if (obj !== undefined) {
              multiSelectVal.push({
                'name': obj.value,
                'value': obj.id,
              });
            }
          });
          this.multiSelectVal = multiSelectVal;
          this.params.c_field_value_ids = ids;
          //this.setParamsCFieldIds(ids);
        }
      } else {
        this.multiSelectVal = [];
        this.params.c_field_value_ids = [];
        this.selectVal = "null";
      }
      this.checked();
    }
  },
  props: ['rowData', 'productId', 'tableId'],
  computed: {
    selectOptions() {
      let options = [];
      let values = this.rowData.values;
      values.forEach((val) => {
        if (val.value && val.id) {
          options.push({
            name: val.value,
            value: val.id
          });
        }
      });
      return options;
    },
    stringValue() {
      return this.params.string_value;
    },
    cFieldValueId() {
      return this.params.c_field_value_id;
    }
  },
  watch: {
    multiSelectVal: {
      handler(v) {
        this.setParamsCFieldIds(v);
      },
      deep: true
    },
    rtlStatus: {
      handler(v) {
        this.params.rtl = v;
        if (this.params.string_value) {
          this.$emit('onString', this.params)
        }
      }
    },
    selectVal: {
      handler(v) {
        if (v && v !== 'null') {
          this.params.c_field_value_ids = [v];
          this.params.string_value = '';
          this.$emit('onString', this.params)
        }
      },
    },
    cFieldValueId: {
      handler(v) {
        if (this.rowData.string_values_type === 'D&G' && v) {
          this.params.string_value = null;
        }
        if (v) {
          this.$emit('onString', this.params)
        }
      }
    },
    rowData: {
      handler(v) {
        this.onSetData(v)
        // this.params.c_field_value_id = v.c_field_value_id;
        // this.params.string_value = v.string_value;
        // this.params.cfield_g_cfield_id = v.id;
        // if (v.c_field_value_id) {
        //   this.selectVal = v.c_field_value_id;
        // }
        // this.checked();
      },
      deep: true
    }
  },
  mounted() {
    if (this.productId) {
      this.onSetData(this.rowData)
    }
  },
}
</script>

<style lang="scss" scoped>
.custom-control {
  width: 50px;
  margin: 0;
  padding: 0;
}

.str-box {
  padding: 5px 10px 5px 5px;
}
</style>
<style lang="scss" scoped>
.g-cfields {
  table {
    padding: 0 0 30px 0;
  }

  .select .checkboxLayer {
    right: 150px;
    width: max-content;
    bottom: -25px;
  }

  .select .helperContainer {
    display: none;
  }

  .select .checkBoxContainer {
    max-height: 100px;
    padding-bottom: 5px;
  }

  .selectList {
    padding: 0 15px 0 0;
  }

  .select > button {
    height: 37px;
  }
}
</style>
