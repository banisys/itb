<template>
  <div class="mt-3">
    <div class="col-sm-12">
      <div class="row">
        <div class="col-sm-6">
          <input v-model="form.boolean_one_equal" placeholder="معادل یک" type="text"
                 class="form-control">
          <template v-if="errors.hasError('boolean_one_equal')">
            <div class="invalid-feedback mb-1 d-block">
              {{ errors.first('boolean_one_equal') }}
            </div>
          </template>
        </div>
        <div class="col-sm-6">
          <input v-model="form.boolean_zero_equal" placeholder="معادل صفر" type="text"
                 class="form-control">
          <template v-if="errors.hasError('boolean_zero_equal')">
            <div class="invalid-feedback mb-1 d-block">
              {{ errors.first('boolean_zero_equal') }}
            </div>
          </template>
        </div>
        <div class="col-sm-12 mt-3">
          <button id="attrManagementBtn" v-if="$root.can('update', 'GCfield')" type="button" class="btn btn-secondary mr-2"
                  data-dismiss="modal">
            انصراف
          </button>
          <!--
          <button @click="onBooleanDestroy()" type="button" class="btn btn-danger mr-2" data-dismiss="modal">
                  <span class="fa fa-trash"></span>
          </button>
          -->
          <button v-if="$root.can('update', 'GCfield')" @click="onSubmit()" type="button" class="btn btn-success">
            ذخیره
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axiosMixin from "../../../../common/axiosMixin";

export default {
  mixins: [axiosMixin],
  data() {
    return {
      form: {
        boolean_zero_equal: '',
        boolean_one_equal: '',
        cfield_g_cfield_id: null
      }
    }
  },
  props: ['currentRowData'],
  name: "AttrBoolean",
  methods: {
    async onSubmit() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'c-fields/boolean', 'post', this.form)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$emit('refresh')
      } else {
        this.onError(result.response)
      }
    },
    async onBooleanDestroy() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'c-fields/boolean', 'post', this.form)
      if (result.status === 200) {
        this.$emit('refresh')
      } else {
        this.onError(result.response)
      }
    },
    setData() {
      this.form.cfield_g_cfield_id = this.currentRowData.id;
      this.form.boolean_zero_equal = this.currentRowData.boolean_zero_equal;
      this.form.boolean_one_equal = this.currentRowData.boolean_one_equal;
    }
  },
  watch: {
    currentRowData: {
      handler() {
        this.setData();
      },
      deep: true
    },
  },
  mounted() {
    this.setData();
  }
}
</script>

<style scoped>

</style>
