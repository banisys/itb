<template>
  <div class="mt-3">
    <div class="col-sm-12">
      <div class="row">
        <div class="col-sm-12">
          <label class="p-0">
            نوع مقادیر رشته ای
            <button type="button" @click="onRefresh()" class="btn btn-sm btn-primary">
              <span class="fa fa-refresh"></span>
            </button>
          </label>
          <div class="d-flex align-items-center mt-2">
            <div class="form-check">
              <input type="radio" class="form-check-input" id="radio1" v-model="form.string_values_type"
                     value="JD"
                     checked>
              <label class="form-check-label cursor-pointer" for="radio1">پیشفرض</label>
            </div>
            <div class="form-check">
              <input type="radio" class="form-check-input" id="radio2" v-model="form.string_values_type"
                     value="D&G">
              <label class="form-check-label cursor-pointer" for="radio2">پیشفرض و آزاد</label>
            </div>
            <div class="form-check">
              <input type="radio" class="form-check-input" id="radio3" v-model="form.string_values_type"
                     value="JG">
              <label class="form-check-label cursor-pointer" for="radio3">آزاد</label>
            </div>
          </div>
          <template v-if="errors.hasError('string_values_type')">
            <div class="invalid-feedback mb-1 d-block">
              {{ errors.first('string_values_type') }}
            </div>
          </template>
        </div>
        <template v-if="form.string_values_type !== 'JG'">
          <div class="col-sm-12 check-box d-flex justify-content-end">
            انتخاب چندگانه (multiple)
            &nbsp;
            <my-single-scroll-check
                @change="(v) => onSelect(v)"
                :value="form.string_multiple"
                v-model="form.string_multiple"
            />
          </div>
          <div class="col-sm-12">
            <div class="row">
              <div class="col-sm-6 mt-3">
                <my-select
                    :value="selectVal"
                    class="input-box w-100"
                    :vSelectData="reformatVSelectData('گروه بندی واحد ها',stringGroups,false,
                    {
                      optionLabelName: 'name',
                      optionValueName: 'id',
                    })"
                    @change="(v) => onGroups(v)"
                />
              </div>
              <div class="col-sm-6 mt-3">
                <vue-multi-select
                    class="form-select w-100 vue-multi-select text-left"
                    ref="multiSelect"
                    v-model="values"
                    search
                    :options="options"
                    :btnLabel="btnLabel"
                    @open="open"
                    @close="close"
                    :filters="filters"
                    :selectOptions="data">
                  <template v-slot:option="{option}">
                    <input type="checkbox" :checked="option.selected"/>
                    <span>{{ option.name }}</span>
                  </template>
                </vue-multi-select>
                <template v-if="errors.hasError('values_ids')">
                  <div class="invalid-feedback mb-1 d-block">
                    {{ errors.first('values_ids') }}
                  </div>
                </template>
              </div>
            </div>
          </div>
        </template>
        <div class="col-sm-12 mt-3">
          <button id="attrManagementBtn" v-if="$root.can('update', 'GCfield')" type="button" class="btn btn-secondary mr-2"
                  data-dismiss="modal">
            انصراف
          </button>
          <!--
          <button @click="onStringDestroy()" type="button" class="btn btn-danger mr-2"
                  data-dismiss="modal">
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
import vueMultiSelect from 'vue-multi-select';
import mySelect from "../../../../common/mySelect";
import mySingleScrollCheck from "../../../../common/mySingleScrollCheck";

export default {
  mixins: [axiosMixin],
  name: "AttrString",
  components: {vueMultiSelect, mySelect, mySingleScrollCheck},
  props: ['currentRowData', 'stringValues', 'stringGroups'],
  data() {
    return {
      checked: false,

      selectVal: null,
      params: {
        all: true,
      },

      filters: [{
        nameAll: 'انتخاب همه',
        nameNotAll: 'حذف انتخاب همه',
        func() {
          return true;
        },
      }],

      values: [],
      btnLabel: values => `واحد های انتخاب شده (${values.length})`,
      name: 'لیست واحد ها',
      values_ids: [{value: '1', id: 1}],
      data: [{
        name: 'لیست واحد ها',
        list: [],
      }],
      options: {
        multi: true,
        groups: true,
      },
      //vue-multi-select
      form: {
        string_multiple: false,
        values_ids: [],
        string_values_type: '',
        c_field_g_c_field_id: null
      },
      stringValuesType: null,
    }
  },
  methods: {
    onSelect(v) {
      //console.log(v)
    },
    onRefresh() {
      this.selectVal = null;
      this.data[0].list = this.stringValues;
      this.setData();
    },
    onGroups(g) {
      console.log(g)
      this.selectVal = g;
      if (g) {
        this.data[0].list = this.stringValues.filter((v) => {
          let obj = this.$root.searchArrObj('id', g, v.groups);
          return typeof obj !== "undefined";
        });
      } else {
        this.data[0].list = this.stringValues;
      }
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
        searchable: true,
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
    async onStringDestroy() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'c-fields/values/relations/destroy', 'post', {c_field_g_c_field_id: this.form.c_field_g_c_field_id})
      if (result.status === 200) {
        this.$emit('refresh')
      } else {
        this.onError(result.response)
      }
    },
    /**********************/
    async onSubmit() {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'c-fields/values/relations', 'post', this.form)
      if (result.status === 200) {
        this.$emit('refresh')
      } else {
        this.onError(result.response)
      }
    },
    //vue-multi-select
    openManually() {
      this.$refs.multiSelect.openMultiSelect();
    },
    open() {
    },
    close() {
    },
    setData() {
      this.form.c_field_g_c_field_id = this.currentRowData.id;
      this.form.string_values_type = this.currentRowData.string_values_type;
      this.values = this.currentRowData.values;
      this.form.string_multiple = this.currentRowData.string_multiple;
      this.values.forEach((v) => {
        v.name = v.value;
      })
    }
  },
  watch: {
    currentRowData: {
      handler() {
        this.setData();
      },
      deep: true
    },
    values: {
      handler(v) {
        this.form.values_ids = [];
        if (v.length) {
          v.forEach((v) => {
            this.form.values_ids.push(v.id)
          });
        }
      },
      deep: true
    }
  },
  mounted() {
    this.data[0].list = this.stringValues;
    this.setData();
  },
}
</script>

<style lang="scss" scoped>
.check-box {
  height: 50px;
  align-items: center;
}

.form-check {
  input {
    cursor: pointer;
  }

  label {
    cursor: pointer;
  }
}
</style>
