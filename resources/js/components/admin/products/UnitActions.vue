<template>
  <div style="background-color: antiquewhite"
       class="d-flex justify-content-center align-items-center p-2 pl-0 pr-0 rounded">
    <div class="pl-2" style="min-width: 200px">
      <select v-model="params.unit_id" class="form-control">
        <option value=""></option>
        <option :value="unit.id" v-for="unit in rowData.units">{{ unit.name }}</option>
      </select>
      <template v-if="errors.hasError('unit_id')">
        <div class="invalid-feedback mb-1 d-block">
          {{ errors.first('unit_id') }}
        </div>
      </template>
    </div>
    <div style="min-width: 100px">
      <input type="number" v-model="params.main_value" step=".0001"
             class="form-control"/>
    </div>
    <div class="d-flex justify-content-around align-items-center pl-1 pr-1" style="min-width: 80px;">
      <button type="button" class="btn btn-sm btn-primary" @click="onUnitSubmit()">
        <span class="fa fa-send"></span>
      </button>
      <button type="button" class="btn btn-sm btn-danger" @click="onUnitDestroy()">
        <span class="fa fa-close"></span>
      </button>
    </div>
  </div>
</template>

<script>
import mixin from "../units/components/mixin";
import mySelect from "../../common/mySelect";

export default {
  components: {mySelect},
  mixins: [mixin],
  name: "Mixin",
  data() {
    return {
      params: {
        product_id: null,
        unit_id: null,
        main_value: null,
        g_cfield_id: null,
        cfield_id: null,
      },
    }
  },
  methods: {
    onUnitDestroy() {
      this.$swal({
        type: "question",
        title: 'آیا مایل به حذف مقدار اصلی از اتریبیوت کالای فوق هستید؟',
        text: '',
        showCancelButton: true,
        cancelButtonText: 'خیر',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'بله'
      }).then(async (result) => {
        if (result.value) {
          let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'product/c-field/unit/value/destroy', 'post', this.params)
          if (result.status === 200) {
            this.$root.$data.toastr.success('اطلاعات با موفقیت حذف شد!');
            this.$emit('refresh');
          } else {
            this.onError(result.response)
          }
        }
      });
    },

    async onUnitSubmit() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'product/c-field/unit/value', 'post', this.params)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$emit('refresh');
      } else {
        this.onError(result.response)
      }
    },
    /*************************/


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
    /************here***********/
  },
  watch: {
    currentParams: {
      handler(v) {
        //console.log(v)
      },
      deep: true
    },
    rowData:{
      handler(v) {
        this.params.cfield_id = v.cfield_id;
        this.params.g_cfield_id = v.g_cfield_id;
        this.params.unit_id = v.unit_id;
        this.params.main_value = v.main_value;
      },
      deep: true
    }
  },
  mounted() {
    if (this.productId) {
      this.params.product_id = this.productId;
      this.params.cfield_id = this.rowData.cfield_id;
      this.params.g_cfield_id = this.rowData.g_cfield_id;
      this.params.unit_id = this.rowData.unit_id;
      this.params.main_value = this.rowData.main_value;
    }
  },
  props: ['rowData', 'productId', 'tableId']
}
</script>

<style scoped>

</style>
