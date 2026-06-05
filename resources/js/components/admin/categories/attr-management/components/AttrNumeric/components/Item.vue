<template>
  <div class="w-100">
    <div v-if="typeof allErrors[unitGroupId] !== 'undefined'" v-for="err in allErrors[unitGroupId]"
         class="alert alert-danger mt-3" role="alert">
      {{ err }}
    </div>
    <div class="row">
      <div class="col-sm-4">
        <div class="form-group">
          <label>
            واحدهای مدنظر:
          </label>
          <vue-multi-select
              class="form-select w-100 vue-multi-select text-left"
              ref="multiSelect"
              v-model="intData.selected_units"
              search
              :options="options"
              :btnLabel="btnLabel"
              :selectOptions="data"/>
        </div>
      </div>
      <div class="col-sm-4">
        <label>
          نمایش با فاصله:
        </label>
        <div class="form-control d-flex align-items-center">
          <div class="form-check">
            <input type="radio" class="form-check-input" :id="'radio1'+ unitGroupId"
                   v-model="intData.unit_with_space"
                   value="1"
                   checked>
            <label class="form-check-label cursor-pointer" :for="'radio1'+ unitGroupId">با فاصله</label>
          </div>
          <div class="form-check">
            <input type="radio" class="form-check-input" :id="'radio2' + unitGroupId"
                   v-model="intData.unit_with_space"
                   value="0">
            <label class="form-check-label cursor-pointer" :for="'radio2' + unitGroupId">بدون فاصله</label>
          </div>
        </div>
      </div>
      <div class="col-sm-4">
        <div class="form-group">
          <label>
            معادل صفر:
          </label>
          <input placeholder="معادل صفر" v-model="intData.unit_zero_equal" type="text"
                 class="form-control">
        </div>
      </div>
    </div>
    <div class="row">
      <template v-if="filterStatus">
        <div class="col-sm-6">
          <div class="form-group">
            <label>
              واحد شاخص:
            </label>
            <my-select
                :value="intData.indicator_unit_id"
                class="input-box w-100"
                :vSelectData="reformatVSelectData('واحد شاخص',intData.selected_units,false,false)"
                @change="v => {intData.indicator_unit_id = v}"
            />
          </div>
        </div>
        <div class="col-sm-6">
          <div class="form-group">
            <label>
              نوع نمایش واحد:
            </label>
            <my-select
                :value="intData.unit_show_type"
                class="input-box w-100"
                :vSelectData="reformatVSelectData('نوع نمایش واحد',showTypes,false,
                    {
                      optionLabelName: 'name',
                      optionValueName: 'value',
                    })"
                @change="v => {intData.unit_show_type = v}"
            />
          </div>
        </div>
        <template v-if="intData.unit_show_type === 'multiple'">
          <div class="show-range-box rounded border">
            <div class="row mt-3">
              <div class="col-sm-12">
                <h5 class="m-0">
                  نوع نمایش واحد، بازه ای با بازه های:
                </h5>
                <br>
              </div>
              <template v-for="(range,index) in intData.ranges">
                <div class="col-sm-12" :class="index > 0 ? 'mt-3' : ''">
                  <div class="row">
                    <div class="col-sm-10">
                      <div class="row">
                        <div class="col-sm-3">
                          <label>
                            از:
                          </label>
                          <input v-model="range.min" placeholder="از" class="form-control" type="number">
                        </div>
                        <div class="col-sm-3">
                          <label>
                            تا:
                          </label>
                          <input v-model="range.max" placeholder="تا" class="form-control" type="number">
                        </div>
                        <div class="col-sm-3">
                          <label>
                            ترتیب بندی:
                          </label>
                          <input v-model="range.ordering" placeholder="ترتیب بندی" class="form-control" type="number">
                        </div>
                        <div class="col-sm-3">
                          <label>
                            واحد مرتبط:
                          </label>
                          <my-select
                              :value="range.unit_id"
                              class="input-box w-100"
                              :vSelectData="reformatVSelectData('واحد مرتبط',intData.selected_units,false,false)"
                              @change="v => {range.unit_id = v}"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-sm-2">
                      <label>
                        حذف:
                      </label>
                      <div class="form-control d-flex justify-content-center align-items-center">
                        <template v-if="!range.default">
                          <button type="button" class="btn btn-danger" @click="onRageDestroy(range)"><span
                              class="fa fa-trash"></span>
                          </button>
                        </template>
                      </div>
                    </div>
                  </div>
                </div>
              </template>
            </div>
            <br>
            <button @click="onAddRage()" type="button" class="btn btn-primary mt-2">اضافه کن</button>
          </div>
        </template>
      </template>
    </div>
  </div>
</template>

<script>
import axiosMixin from "../../../../../../common/axiosMixin";
import mySelect from "../../../../../../common/mySelect";
import vueMultiSelect from 'vue-multi-select';

export default {
  mixins: [axiosMixin],
  components: {mySelect, vueMultiSelect},
  props: {
    'iName': {
      type: String
    },
    'unitGroups': {
      type: Array,
    },
    'units': {
      type: Array,
    },
    'unitGroupId': {
      type: Number,
    },
    'filterStatus': {
      type: [Boolean, Number],
    },
    'allErrors': {
      type: Object,
      default() {
        return {};
      }
    }
  },
  name: "Item",
  data() {
    return {
      show: false,
      intData: {
        unit_group_id: null,
        ranges: [{
          min: null,
          max: null,
          ordering: 0,
          default: true
        }],
        selected_units: [],
        indicator_unit_id: null,
        unit_with_space: null,
        unit_zero_equal: null,
        unit_show_type: null
      },
      /*********************vue-multi-select********************/
      showTypes: [
        {
          value: 'range',
          name: 'رنج اسلایدر'
        },
        {
          value: 'multiple',
          name: 'بازه ای'
        },
        {
          value: 'check_desc',
          name: 'انتخابی نزولی'
        },
        {
          value: 'check_asc',
          name: 'انتخابی صعودی'
        }
      ],
      btnLabel: values => `واحد های انتخاب شده (${values.length})`,
      name: 'لیست واحد ها',
      values: [],
      data: [
        {
          name: 'لیست واحد ها',
          list: [],
        }
      ],
      options: {
        multi: true,
        groups: true,
      },
      /*********************vue-multi-select********************/
    }
  },
  methods: {
    async onSetData() {
      this.data[0].list = this.units;
      if (this.unitGroups.length) {
        let obj = structuredClone(this.$root.searchArrObj('unit_group_id', this.unitGroupId, this.unitGroups))
        if (typeof obj !== 'undefined') {
          let currentUnits = obj.units;
          if (currentUnits.length) {
            let unitIds = [];
            currentUnits.forEach((i) => {
              unitIds.push(i.id);
            });
            if (unitIds.length) {
              this.intData.selected_units = [];
              unitIds.forEach((id) => {
                let obj = this.$root.searchArrObj('id', id, this.units)
                if (typeof obj != 'undefined') {
                  this.intData.selected_units.push(obj);
                }
              })
            }
          }
          this.intData.unit_group_id = obj.unit_group_id;
          this.intData.ranges = obj.ranges
          if (obj.ranges.length === 1) {
            this.intData.ranges[0].default = true;
          }
          this.intData.indicator_unit_id = obj.indicator_unit_id;
          this.intData.unit_with_space = obj.unit_with_space;
          this.intData.unit_zero_equal = obj.unit_zero_equal;
          this.intData.unit_show_type = obj.unit_show_type;
        }
      }
      this.intData.unit_group_id = this.unitGroupId;
    },

    onRageDestroy(range) {
      if (typeof range.id !== "undefined") {
        this.intData.ranges = this.intData.ranges.filter(function (obj) {
          return obj.id !== range.id;
        });
      }
      if (typeof range.uniqueId !== "undefined") {
        this.intData.ranges = this.intData.ranges.filter(function (obj) {
          return obj.uniqueId !== range.uniqueId;
        });
      }
    },

    onAddRage() {
      let obj = {
        min: null,
        max: null,
        ordering: 0,
        uniqueId: this.$root.uniqueId(5),
      };
      if (this.intData.selected_units.length === 1) {
        obj.unit_id = this.intData.selected_units[0].id;
      }
      this.intData.ranges.push(obj);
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
  computed: {
    ranges() {
      return this.intData.ranges;
    },
  },
  watch: {
    //iName unitGroups units unitGroupId filterStatus allErrors
    iName: {
      handler() {
        this.onSetData();
      }
    },
    unitGroups: {
      handler() {
        this.onSetData();
      }
    },
    units: {
      handler() {
        this.onSetData();
      }
    },
    unitGroupId: {
      handler() {
        this.onSetData();
      }
    },
    filterStatus: {
      handler() {
        this.onSetData();
      }
    },





    //onSetData
    ranges: {
      handler(v) {
        if (!v.length) {
          this.onAddRage();
        }
      }
    },
    selectedUnits: {
      handler(su) {
        let ids = [];
        su.forEach((val) => {
          ids.push(val.id);
        });
        if (!ids.includes(this.intData.indicator_unit_id)) {
          this.intData.indicator_unit_id = null;
        }
        this.intData.ranges.forEach((r) => {
          if (!ids.includes(r.unit_id)) {
            r.unit_id = null
          }
        })
      },
      deep: true
    },
    intData: {
      handler(v) {
        this.$emit('onData', v);
      },
      deep: true
    }
  },
  mounted() {
    // setTimeout(() => {}, 100)
    this.onSetData();

  },

}
</script>

<style scoped>
.show-range-box {
  /*border: 1px solid lightsalmon;*/
  padding: 15px 15px 25px 15px;
  margin: 0 !important;
}

.form-control {
  min-height: 45px;
}
</style>
