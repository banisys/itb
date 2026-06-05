<template>
  <div class="p-2 rounded numeric-box" style="width: 400px; background-color: rgba(0, 0, 0, 0.03)">
    <div class="d-flex justify-content-center align-items-center">
      <div class="d-flex justify-content-between align-items-center" style="width: 380px">
        <div style="width: 200px">
          <input type="number" @blur="onChange" v-model="params.unit_value" step=".0001"
                 class="form-control"/>
        </div>
        &nbsp;
        <div style="width: 200px">
          <select v-model="params.unit_id" class="form-control">
            <option value=""></option>
            <optgroup v-for="unitGroup in unitGroups" :label="unitGroup.name">
              <option :value="unit.id" v-for="unit in unitGroup.units">{{ unit.symbol }}</option>
            </optgroup>
          </select>
        </div>
      </div>
      <!--
<div class="d-flex justify-content-around align-items-center pl-1 pr-1" style="min-width: 80px;">
  <button type="button" class="btn btn-sm btn-primary" @click="onUnitSubmit()">
    <span class="fa fa-save"></span>
  </button>
  <button type="button" class="btn btn-sm btn-danger" @click="$emit('destroy')">
    <span class="fa fa-close"></span>
  </button>
</div>
-->
    </div>
    <div class="invalid-feedback d-block mt-1" v-if="errors.hasError('unit_value') || errors.hasError('unit_id')">
      <template v-if="errors.hasError('unit_id')">
        {{ errors.first('unit_id') }}
      </template>
      <template v-if="errors.hasError('unit_value')">
        <template v-if="errors.hasError('unit_id')">
          /
        </template>
        {{ errors.first('unit_value') }}
      </template>
    </div>
  </div>
</template>

<script>
import axiosMixin from "../../../../common/axiosMixin";

export default {
  props: ['rowData', 'productId', 'tableId'],
  mixins: [axiosMixin],
  name: "Mixin",
  data() {
    return {
      unitGroups: [],
      params: {
        product_id: null,
        unit_id: null,
        unit_value: null,
        g_cfield_id: null,
        cfield_id: null,
      },
    }
  },
  methods: {
    async onUnitSubmit() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'product/c-field/unit/value', 'post', this.params)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$emit('refresh');
      } else {
        this.onError(result.response)
      }
    },

    reformatVSelectData(placeholder, data, type, format) {
      const vSelectData = {
        placeholder: '',
        clearable: true,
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

    searchArrObj(key, val, arr) {
      for (let i = 0; i < arr.length; i++) {
        if (arr[i][key] === val) {
          return arr[i];
        }
      }
    },

    getUnitIndicator(data) {
      if (this.units) {
        if (data.indicator_unit_id && data.unit_group_id) {
          return this.searchArrObj('id', data.indicator_unit_id, this.searchArrObj('id', data.unit_group_id, this.units).units).name;
        } else {
          return 'ثبت نشده!';
        }
      }
      // data.indicator_unit_id

    },

    onChange() {
      if (this.unitId) {
        this.$emit('onNumeric', this.params)
      }
    },
  },
  computed: {
    unitId() {
      return this.params.unit_id;
    },
  },
  watch: {
    unitId: {
      handler() {
        if (this.params.unit_value) {
          this.$emit('onNumeric', this.params)
        }
      }
    },
    params: {
      handler(v) {
        //console.log(v)
        //this.$emit('onNumeric', v)
      },
      deep: true
    },
    rowData: {
      handler(v) {
        this.params.cfield_g_cfield_id = v.id;
        this.params.cfield_id = v.cfield_id;
        this.params.g_cfield_id = v.g_cfield_id;
        this.params.unit_id = v.unit_id;
        if (!this.params.unit_id && this.unitGroups.length === 1) {
          if (this.unitGroups[0].units.length === 1) {
            this.params.unit_id = this.unitGroups[0].units[0].id;
          }
        }
        if (v.unit_value) {
          this.params.unit_value = parseFloat(v.unit_value.toString());
        } else {
          this.params.unit_value = v.unit_value;
        }
      },
      deep: true
    }
  },
  mounted() {
    this.unitGroups = this.rowData.unit_groups;
    if (this.productId) {
      this.params.cfield_g_cfield_id = this.rowData.id;
      this.params.product_id = this.productId;
      this.params.cfield_id = this.rowData.cfield_id;
      this.params.g_cfield_id = this.rowData.g_cfield_id;
      this.params.unit_id = this.rowData.unit_id;
      if (!this.params.unit_id && this.unitGroups.length === 1) {
        if (this.unitGroups[0].units.length === 1) {
          this.params.unit_id = this.unitGroups[0].units[0].id;
        }
      }
      if (this.rowData.unit_value) {
        this.params.unit_value = parseFloat(this.rowData.unit_value.toString());
      } else {
        this.params.unit_value = this.rowData.unit_value;
      }
    }
  },
}
</script>

<style scoped>
input[type ='number'] {
  direction: ltr;
}

.numeric-box {
  background-color: rgba(0, 0, 0, 0.03)
}

.invalid-feedback {
  text-align: right;
  padding: 0 15px;
}
</style>
