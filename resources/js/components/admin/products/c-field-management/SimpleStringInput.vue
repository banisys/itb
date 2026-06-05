<template>
  <div>
    <div class="rounded numeric-box str-box position-relative"
         :style="[cKey === 'value' ? {minWidth:'340px'} : {minWidth:'150px'}]"
         style="background-color: rgba(0, 0, 0, 0.03)">
      <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex justify-content-between align-items-center"
             :style="[cKey === 'value' ? {minWidth:'300px'} : {minWidth:'160px'}]">
          <div :style="[cKey === 'value' ? {width:'300px'} : {width:'155px'}]">
            <input
                :placeholder="rowData.shortname"
                :dir="[rtlStatus ? 'rtl' : 'ltr']" @change="onChange" type="text" v-model="params.value"
                   class="form-control">
          </div>
        </div>
        <div class="custom-control custom-checkbox">
          <input
              v-model="rtlStatus"
              :id="cKey + '-rtl-' + rowData.cfield_id + '-' + rowData.g_cfield_id"
              type="checkbox"
              value="1"
              class="custom-control-input"
              tabindex="-1"
          >
          <label
              :for="cKey + '-rtl-' + rowData.cfield_id + '-' + rowData.g_cfield_id"
              class="custom-control-label">
            &nbsp;
            RTL
            &nbsp;
          </label>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      rtlStatus: 0,
      params: {
        product_id: null,
        value: null,
        cfield_g_cfield_id: null,
        rtl: 0,
      },
    }
  },
  name: "string",
  methods: {
    checked() {
      this.rtlStatus = this.cKey === 'value' ? this.rowData.value_rtl : this.rowData.shortvalue_rtl;
    },
    onChange() {
      this.$emit('on-data', {name: this.cKey, data: this.params})
    },
  },
  props: ['rowData', 'productId', 'tableId', 'cKey'],
  computed: {
    stringValue() {
      return this.params.value;
    },
    cFieldValueId() {
      return this.params.c_field_value_id;
    }
  },
  watch: {
    rtlStatus: {
      handler(v) {
        this.params.rtl = v;
        if (this.params.value) {
          this.$emit('on-data', {name: this.cKey, data: this.params})
        }
      }
    },
    rowData: {
      handler(v) {
        this.params.value = this.cKey === 'value' ? v.value : v.shortvalue;
        this.params.cfield_g_cfield_id = v.id;
        this.checked();
      },
      deep: true
    }
  },
  mounted() {
    if (this.productId) {
      this.params.product_id = this.productId;
      this.params.cfield_g_cfield_id = this.rowData.id;
      this.params.value = this.cKey === 'value' ? this.rowData.value : this.rowData.shortvalue;
      this.checked();
    }
  },
}
</script>

<style scoped>
.custom-control {
  width: 50px;
  margin: 0 15px 0 0;
  padding: 0;
}

.str-box {
  padding: 5px 10px 5px 5px;
}
</style>