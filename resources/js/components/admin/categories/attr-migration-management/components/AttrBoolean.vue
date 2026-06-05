<template>
  <div class="mt-3">
    <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>
    <form @submit.prevent="onSubmit()">
      <div class="col-sm-12">
        انتقال بولین از مقادیر قدیمی به بولین
      </div>
      <div class="box-logs">
        <template v-if="currentRowData.attr_logs">
          <ul class="list-group">
            <li v-for="log in JSON.parse(currentRowData.attr_logs)" class="list-group-item">
              {{ log.from }}
              =>
              {{ log.to }}
            </li>
          </ul>
        </template>
      </div>
      <div class="col-sm-12">
        <button type="button" class="btn btn-secondary mr-2"
                data-dismiss="modal">
          انصراف
        </button>
        <button type="submit" class="btn btn-success">
          اعمال
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import axiosMixin from "../../../../common/axiosMixin";
import mySelect from "../../../../common/mySelect";

export default {
  name: "AttrBoolean",
  components: {mySelect},
  props: ['currentRowData'],
  mixins: [axiosMixin],
  data() {
    return {
      values: [],
      currentTableId: null,
      loading: false,
      form: {
        c_field_g_c_field_id: null,
      },
      /*****************************************/
    }
  },
  methods: {
    onBooleanData() {
      this.values = this.currentRowData.values;
      this.form.c_field_g_c_field_id = this.currentRowData.id;
      this.errors.clearAll();
    },
    async onSubmit() {
      this.form.type = 'boolean';
      this.loading = true;
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'c-fields/migrations', 'post', this.form)
      if (result.status === 200) {
        this.loading = false;
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$emit('refresh')
      } else {
        this.loading = false;
        this.onError(result.response)
      }
    },
  },
  watch: {
    currentRowData: {
      handler() {
        this.onBooleanData()
      },
      deep: true
    },
  },
  mounted() {
    this.onBooleanData();
  }
}
</script>

<style scoped>
.box-logs {
  max-height: 150px;
  overflow: scroll;
  margin: 20px 0;
}
</style>
