<template>
  <div>
    <boolean
        @onSave="$emit('onSave')"
        @onBoolean="(v) => {$emit('on-data',{name:'boolean',data: v})}"
        :user="user"
        :table-id="tableId"
        :product-id="productId"
        :rowData="rowData"
        v-if="rowData.c_type === 'boolean'"
        @refresh="$emit('refresh')"
        @destroy="onDestroy()"
        :uniqueId="$root.uniqueId(3)"
    ></boolean>
    <string
        @onString="(v) => {$emit('on-data',{name:'string',data: v})}"
        :user="user"
        :table-id="tableId"
        :product-id="productId"
        :rowData="rowData"
        v-else-if="rowData.c_type === 'string'"
        @refresh="$emit('refresh')"
        @destroy="onDestroy()"
    ></string>
    <numeric
        @onNumeric="(v) => {$emit('on-data',{name:'numeric',data: v})}"
        :user="user"
        :table-id="tableId"
        :product-id="productId"
        :rowData="rowData"
        v-else
        @refresh="$emit('refresh')"
        @destroy="onDestroy()"
    ></numeric>
  </div>

</template>

<script>
import Boolean from "./components/Boolean";
import String from "./components/String";
import Numeric from "./components/Numeric";
import AxiosMixin from "../../../common/axiosMixin";
/***********/
export default {
  mixins: [AxiosMixin],
  components: {Boolean, String, Numeric},
  name: "CFieldValueManagement",
  props: ['rowData', 'productId', 'tableId', 'user'],
  data() {
    return {}
  },
  methods: {
    async onDestroy() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'product/c-field/destroy', 'post',
          {
            cfield_g_cfield_id: this.rowData.id,
            product_id: this.productId,
          }
      )
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت حذف شد!');
        this.$emit('refresh');
      } else {
        this.onError(result.response)
      }
    },
  },
  mounted() {
  }
}
</script>

<style scoped>

</style>
