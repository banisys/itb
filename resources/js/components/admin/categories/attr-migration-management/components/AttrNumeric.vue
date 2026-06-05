<template>
  <div class="mt-3">
    <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>
    <form @submit.prevent="onSubmit()">
      <div class="col-sm-12">
        <div class="row">
          <div class="col-sm-6">
            <div class="form-group m-0">
              <my-select
                  class="input-box w-100"
                  :vSelectData="reformatVSelectData('تبدیل واحد به',values,false,false)"
                  @change="v => onUnit(v)"
              />
              <template v-if="errors.hasError('unit_id')">
                <div class="invalid-feedback mb-1 d-block">
                  {{ errors.first('unit_id') }}
                </div>
              </template>
            </div>
          </div>
          <div class="col-sm-6">
            <div class="form-group m-0">
              <input placeholder="معادل رشته ای" v-model="form.string_equivalent" type="text"
                     class="form-control">
              <template v-if="errors.hasError('string_equivalent')">
                <div class="invalid-feedback mb-1 d-block">
                  {{ errors.first('string_equivalent') }}
                </div>
              </template>
            </div>
          </div>
        </div>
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
  name: "AttrNumeric",
  components: {mySelect},
  props: ['currentRowData', 'numericUnits'],
  mixins: [axiosMixin],
  data() {
    return {
      values: [{name: '0', id: 1}],
      currentTableId: null,
      loading: false,
      units: {},
      form: {
        string_equivalent: null,
        c_field_g_c_field_id: null,
        unit_id: null,
      },
      /*****************************************/
    }
  },
  methods: {
    onUnitData() {
      this.values = this.currentRowData.units;
      this.form.c_field_g_c_field_id = this.currentRowData.id;
      this.errors.clearAll();
    },
    async onSubmit() {
      this.form.type = 'numeric';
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
    onUnit(v) {
      this.form.unit_id = v;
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
  watch: {
    currentRowData: {
      handler() {
        this.onUnitData()
      },
      deep: true
    },
  },
  mounted() {
    this.onUnitData();
  }
}
</script>

<style scoped>
.box-logs {
  max-height: 150px;
  overflow: scroll;
  margin: 20px 0;
}

.form-control {
  min-height: 45px;
}
</style>
