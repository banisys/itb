<template>
  <div class="p-2 rounded numeric-box" style="width: 400px; background-color: rgba(0, 0, 0, 0.03)">
    <div class="d-flex justify-content-center align-items-center">
      <div class="d-flex justify-content-between align-items-center" style="width: 380px">
        <div style="min-width:200px ; width:100%">
          <div class="form-control d-flex justify-content-start align-items-center">
            <div class="form-check">
              <input v-model="booleanStatus" :value="'one'" class="form-check-input" type="radio"
                     :id="'radio1' + uniqueId">
              <label class="form-check-label" :for="'radio1' + uniqueId">
                {{ rowData.boolean_one_equal }}
              </label>
            </div>
            <div class="form-check">
              <input v-model="booleanStatus" :value="'zero'" class="form-check-input" type="radio"
                     :id="'radio2' + uniqueId">
              <label class="form-check-label" :for="'radio2' + uniqueId">
                {{ rowData.boolean_zero_equal }}
              </label>
            </div>
          </div>
        </div>
      </div>
      <!--
      <div class="d-flex justify-content-around align-items-center pl-1 pr-1" style="min-width: 80px;">
        <button type="button" class="btn btn-sm btn-primary" @click="onBooleanSubmit()">
          <span class="fa fa-save"></span>
        </button>
        <button type="button" class="btn btn-sm btn-danger" @click="$emit('destroy')">
          <span class="fa fa-close"></span>
        </button>
      </div>
      -->
    </div>
    <div class="invalid-feedback d-block mt-1" v-if="errors.hasError('boolean_status')">
      <template v-if="errors.hasError('boolean_status')">
        {{ errors.first('boolean_status') }}
      </template>
    </div>
  </div>
</template>

<script>
import axiosMixin from "../../../../common/axiosMixin";

export default {
  mixins: [axiosMixin],
  data() {
    return {
      booleanStatus: null,
      params: {
        boolean_status: null,
        product_id: null,
        cfield_g_cfield_id: null,
      },
    }
  },
  name: "string",
  methods: {
    async onBooleanSubmit() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'product/c-field/boolean-status', 'post', this.params)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$emit('refresh');
      } else {
        this.onError(result.response)
      }
    },
  },
  props: ['rowData', 'productId', 'tableId', 'uniqueId'],
  computed: {
    stringValue() {
      return this.params.string_value;
    },
    cFieldValueId() {
      return this.params.c_field_value_id;
    }
  },
  watch: {
    booleanStatus: {
      handler(v) {
        if (v === 'one') {
          this.params.boolean_status = 1;
        } else if (v === 'zero') {
          this.params.boolean_status = 0;
        } else {
          this.params.boolean_status = null
        }
      }
    },
    stringValue: {
      handler(v) {
        if (this.rowData.string_values_type === 'D&G' && v) {
          this.params.c_field_value_id = null;
        }
      }
    },
    cFieldValueId: {
      handler(v) {
        if (this.rowData.string_values_type === 'D&G' && v) {
          this.params.string_value = null;
        }
      }
    },
    params: {
      handler(v) {
        this.$emit('onBoolean', v);
        this.$emit('onSave')
      },
      deep: true
    },
    rowData: {
      handler(v) {
        this.params.c_field_value_id = v.c_field_value_id;
        this.params.string_value = v.string_value;
        this.params.cfield_g_cfield_id = v.id;
        if (typeof v.boolean_status === "number") {
          if (!v.boolean_status) {
            this.booleanStatus = 'zero';
          } else {
            this.booleanStatus = 'one';
          }
        } else {
          this.booleanStatus = null
        }
      },
      deep: true
    }
  },
  mounted() {
    if (this.productId) {
      this.params.product_id = this.productId;
      this.params.c_field_value_id = this.rowData.c_field_value_id;
      this.params.string_value = this.rowData.string_value;
      this.params.cfield_g_cfield_id = this.rowData.id;
      if (typeof this.rowData.boolean_status === "number") {
        if (!this.rowData.boolean_status) {
          this.booleanStatus = 'zero';
        } else {
          this.booleanStatus = 'one';
        }
      }
    }
  },
}
</script>

<style scoped>

</style>
