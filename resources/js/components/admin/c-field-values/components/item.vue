<template>
  <div class="d-flex justify-content-center align-items-center c-field-value-item">
    <div class="row w-100">
      <div class="col-sm-4">
        <input :disabled="!$root.can('update', 'Unit')" :dir="direction" class="form-control" v-model="value"/>
      </div>
      <div class="col-sm-4">
        <template v-if="$root.can('update', 'Unit')">

          <vue-multi-select
              class="form-select w-100 vue-multi-select text-left"
              ref="multiSelect"
              v-model="multiSelectVal"
              :options="options"
              :btnLabel="btnLabel"
              :selectOptions="selectOptions"/>

        </template>


        <!--        <select :disabled="!$root.can('update', 'Unit')" v-model="cFieldValueGroupId"-->
        <!--                :style="[cFieldValueGroupId === 'null' ? {backgroundColor:'aliceblue'} : {}]"-->
        <!--                class="form-control ml-2">-->
        <!--          <option value="null">بدون گروه</option>-->
        <!--          <option :value="group.id" v-for="group in groups">{{ group.name }}</option>-->
        <!--        </select>-->


      </div>
      <div class="col-sm-2 d-flex align-items-center">
        <div class="form-control d-flex justify-content-start align-items-center">
          <div class="form-check">
            <input :disabled="!$root.can('update', 'Unit')" v-model="direction" :value="'rtl'" class="form-check-input"
                   type="radio"
                   :id="'radio1'+'-'+rowIndex">
            <label class="form-check-label" :for="'radio1'+'-'+rowIndex">
              RTL
            </label>
          </div>
          <div class="form-check">
            <input :disabled="!$root.can('update', 'Unit')" v-model="direction" :value="'ltr'" class="form-check-input"
                   type="radio"
                   :id="'radio2'+'-'+rowIndex">
            <label class="form-check-label" :for="'radio2'+'-'+rowIndex">
              LTR
            </label>
          </div>
        </div>
        <div class="invalid-feedback d-block mt-1" v-if="errors.hasError('direction')">
          <template v-if="errors.hasError('direction')">
            {{ errors.first('direction') }}
          </template>
        </div>
      </div>
      <div class="col-sm-2">
        <a v-if="can('update','Unit')" @click="onUpdate(rowData.id)"
           class="btn btn-sm btn-success mr-2 ml-2">
          <span class="fa fa-save"></span>
        </a>
        <a v-if="can('delete','Unit')" class="btn btn-sm btn-danger mr-2 ml-2"
           @click="onDelete(rowData.id,'unit')">
          <span class="fa fa-trash"></span>
        </a>
      </div>
    </div>
  </div>
</template>

<script>
import axiosMixin from "../../../common/axiosMixin";
import errorbag from "../../../../errorbag";
import vueMultiSelect from "vue-multi-select";

export default {
  components: {vueMultiSelect},
  data() {
    return {

      /*********************vue-multi-select********************/
      multiSelectVal: [],
      btnLabel: values => `انتخاب شده (${values.length})`,
      name: 'لیست واحد ها',
      values: [],
      options: {
        multi: true,
        groups: false,
      },
      cFieldValueGroupIds: [],
      /*********************vue-multi-select********************/

      direction: 'rtl',
      errors: new errorbag(),
      loading: true,
      value: null,
      cFieldValueGroupId: 'null'
    }
  },
  mixins: [axiosMixin],
  props: ['rowData', 'rowIndex', 'user', 'groups'],
  name: "item",
  methods: {
    onSetData(v) {
      this.value = v.value;
      this.direction = v.rtl ? 'rtl' : 'ltr'
      //this.cFieldValueGroupId = !v.c_field_value_group_id ? 'null' : v.c_field_value_group_id;
      let groups = [];
      let ids = [];
      let values = v.groups;
      values.forEach((val) => {
        if (val.name && val.id) {
          ids.push(val.id);
          groups.push({
            name: val.name,
            value: val.id
          });
        }
      });
      this.multiSelectVal = groups;
      this.cFieldValueGroupIds = ids;
    },

    async onUpdate(id) {
      this.loading = true;
      try {
        await axios.put('admin/c-field-values/' + id,
            {
              'value': this.value,
              'c_field_value_group_ids': this.cFieldValueGroupIds,
              'rtl': this.direction === 'rtl',
            });
        this.loading = false;
        this.$root.$data.toastr.success('مقدار با موفقیت ویرایش شد!');
        this.$emit('refresh');
      } catch (error) {
        this.loading = false;
        if (error.response.status === 403 || error.response.status === 500) {
          this.$root.$data.toastr.error(error.response.data.message);
        } else if (error.response.status === 422) {
          const errors = error.response.data.errors;
          this.$root.$data.toastr.error(errors.value.join(" و "));
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
        this.$emit('refresh');
      }
    },

    async onDelete(id) {
      this.loading = true;
      try {
        await axios.delete('admin/c-field-values/' + id);
        this.loading = false;
        this.$root.$data.toastr.success('مقدار با موفقیت حذف شد!');
        this.$emit('refresh');
      } catch (error) {
        this.loading = false;
        this.$emit('refresh');
        if (error.response.status === 403 || error.response.status === 500) {
          this.$root.$data.toastr.error(error.response.data.message);
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
      }
    },

    can: function (action, model) {
      return this.$root.can(action, model, this.user);
    },
  },
  watch: {
    multiSelectVal: {
      handler(v) {
        let arr = [];
        if (v && v.length) {
          v.forEach((i) => {
            if (typeof i.value !== "undefined") {
              arr.push(i.value);
            }
          })
        }
        this.cFieldValueGroupIds = arr;
      },
      deep: true
    },
    groups: {
      handler(v) {
        console.log(v)
      },
    },
    rowData: {
      handler(v) {
        this.onSetData(v);
      },
      deep: true
    }
  },
  mounted() {
    this.onSetData(this.rowData);
  },
  computed: {
    selectOptions() {
      let options = [];
      let values = this.groups;
      values.forEach((val) => {
        if (val.name && val.id) {
          options.push({
            name: val.name,
            value: val.id
          });
        }
      });
      return options;
    },
  }
}
</script>
<style scoped>
.c-field-value-item {
  margin: auto;
}
</style>
