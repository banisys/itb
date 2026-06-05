<script>
import mixin from "../units/components/mixin";
import mySelect from "../../common/mySelect";

export default {
  components: {mySelect},
  mixins: [mixin],
  name: "Mixin",
  data() {
    return {
      currentTableId: null,
      units: {},
      currentRowData: null,
      rItems: [],
      items: [],
      groups: [],
      currentParams: {
        product_id: null,
        unit_id: null,
        main_value: null,
      },
      unitsParams: [
        {
          product_id: null,
          unit_id: null,
          main_value: null,
        }
      ],
    }
  },
  methods: {
    onUnitSelect(v, productId) {
      let obj = this.searchArrObj('product_id', productId, this.unitsParams)
      if (typeof obj !== "undefined") {
        this.currentParams = obj;
        this.currentParams.unit_id = v.target.value;
      } else {
        this.currentParams = {
          product_id: productId,
          unit_id: v.target.value,
          main_value: null,
        }
        this.unitsParams.push(this.currentParams);
      }
    },
    onUnitInput(v, productId) {
      let obj = this.searchArrObj('product_id', productId, this.unitsParams)
      if (typeof obj !== "undefined") {
        this.currentParams = obj;
        this.currentParams.main_value = v.target.value;
      } else {
        this.currentParams = {
          product_id: productId,
          unit_id: null,
          main_value: v.target.value,
        }
        this.unitsParams.push(this.currentParams);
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
    /*************************/
    async onUnitSubmit(tableId, productId) {
      //let obj = this.searchArrObj('product_id', productId, this.unitsParams)
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'product/c-field/unit/value', 'post', this.currentParams)
      return false


      if (typeof obj !== "undefined") {
        let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'product/c-field/unit/value', 'post', obj)
        if (result.status === 200) {
          this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
          //this.$refs['ctable-' + tableId].refresh();
        } else {
          this.onError(result.response)
        }
      }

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
    }
  },
  mounted() {

  }
}
</script>
