<template>
  <div class="p-3 c-field-values">
    <div
        class="modal fade"
        :id="`attrGroupManagement`"
        tabindex="-1"
        role="dialog"
        :aria-labelledby="`attrGroupManagementLabel`"
        aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="`attrGroupManagementLabel`">
              مدیریت گروه بندی در اتریبیوت ها
            </h5>
          </div>
          <div class="modal-body mx-auto w-100">
            <group @refresh="onRefresh" :user="user"/>
          </div>
        </div>
      </div>
    </div>
    <!-------------------------------------------------------------------------------->
    <div v-if="$root.can('create', 'Unit')" class="d-flex justify-content-start align-items-center pb-3 border-bottom">
      <button class="btn btn-primary" @click="onGroupManagement">مدیریت گروه بندی ها</button>
    </div>
    <div v-if="$root.can('create', 'Unit')" class="mt-3 pb-5 border-bottom">
      <div class="row">
        <div class="col-sm-4">
          <input type="text" v-model="value" class="form-control" placeholder="مقدار را وارد کنید..">
          <template v-if="errors.hasError('value')">
            <div class="invalid-feedback mb-1 d-block position-absolute">
              {{ errors.first('value') }}
            </div>
          </template>
        </div>
        <div class="col-sm-4">
          <vue-multi-select
              class="form-select w-100 vue-multi-select text-left"
              ref="multiSelect"
              v-model="multiSelectVal"
              :options="options"
              :btnLabel="btnLabel"
              :selectOptions="selectOptions"/>
          <!--
          <my-select
              :value="cFieldValueGroupId"
              class="input-box w-100"
              :vSelectData="reformatVSelectData('گروه را انتخاب کنید..',intGroups,false,
                                        {
                                          optionLabelName: 'name',
                                          optionValueName: 'id',
                                        },false)"
              @change="v => onCFieldValueGroup(v)"
          />
          -->
        </div>
        <div class="col-sm-2">
          <div class="form-control d-flex justify-content-start align-items-center">
            <div class="form-check">
              <input v-model="direction" :value="'rtl'" class="form-check-input" type="radio"
                     :id="'radio1'">
              <label class="form-check-label" :for="'radio1'">
                RTL
              </label>
            </div>
            <div class="form-check">
              <input v-model="direction" :value="'ltr'" class="form-check-input" type="radio"
                     :id="'radio2'">
              <label class="form-check-label" :for="'radio2'">
                LTR
              </label>
            </div>
          </div>
          <div class="invalid-feedback d-block mt-1 position-absolute" v-if="errors.hasError('direction')">
            <template v-if="errors.hasError('direction')">
              {{ errors.first('direction') }}
            </template>
          </div>
        </div>
        <div class="col-sm-2 d-flex align-items-center">
          <button @click="onSubmit()" class="btn btn-primary">اضافه کن</button>
        </div>
      </div>
    </div>
    <my-list
        class="mt-3"
        ref="myList"
        :api-url="apiUrl"
        :fields="fields"
        :append-params="params"
        :user="user"
        :search="true"
        :show-params-bar="false"
    >
      <template slot="filters">
        <my-select
            :value="params.c_field_value_group_id"
            class="input-box w-25 ml-4"
            :vSelectData="reformatVSelectData('گروه را انتخاب کنید..',intGroups,false,
                                        {
                                          optionLabelName: 'name',
                                          optionValueName: 'id',
                                        },false)"
            @change="v => onGroupFilter(v)"
        />
      </template>
      <template slot-scope="props" slot="value">
        <item
            :groups="intGroups"
            @refresh="$refs.myList.refresh()"
            :user='user'
            :row-data="props.rowData"
            :row-index="props.rowIndex"/>
      </template>
    </my-list>
  </div>
</template>

<script>
import item from "./components/item";
import errorbag from "../../../errorbag";
import mySelect from "../../common/mySelect";
import VueMultiSelect from 'vue-multi-select'
import group from "./components/group/index";

export default {
  name: "c-field-values-management",
  components: {item, mySelect,group,VueMultiSelect},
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
      intGroups: [],
      cFieldValueGroupId: null,
      params: {q: '', c_field_value_group_id: null},
      errors: new errorbag(),
      loading: true,
      value: null,
      filters: [
        {
          name: 'c_field_value_group_id',
          label: 'فیلتر گروهی',
          options: () => {
            let data = [];
            this.intGroups.forEach((v) => {
              data.push({
                'text': v.name,
                'value': v.id
              })
            })
            return data;
          }
        },
      ],
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: 'id',
          title: 'شناسه',
          titleClass: 'text-center',
          dataClass: 'text-center',
          sortField: 'id',
          width: '10%'
        },
        {
          name: '__slot:value',
          title: 'مدیریت مقدار اتریبیوت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
          width: '100%',
        },
      ],
    }
  },
  methods: {
    onGroupFilter(v) {
      this.params.c_field_value_group_id = v;
      this.$refs.myList.refresh();
    },
    onRefresh(v) {
      this.intGroups = v;
      this.$refs.myList.refresh();
    },
    onGroupManagement() {
      $('#attrGroupManagement').modal('show');
    },
    onCFieldValueGroup(v) {
      this.cFieldValueGroupId = v;
    },
    reformatVSelectData(placeholder, data, type) {
      const vSelectData = {
        placeholder: '',
        clearable: true,
        multiple: type,
        searchable: false,
        showWithPlaceholder: false,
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
            {name: 'One', id: 1},
          ]
        },
        pagination: false,// or pagination:false
      };
      vSelectData.placeholder = placeholder;
      vSelectData.options.data = data;
      if (data.length > 15) {
        vSelectData.searchable = true;
      }
      return vSelectData;
    },
    async onSubmit() {
      this.errors.clearAll();
      this.loading = true;
      try {
        await axios.post('admin/c-field-values', {
          'value': this.value,
          'c_field_value_group_ids': this.cFieldValueGroupIds,
          'rtl': this.direction === 'rtl',
        });
        this.loading = false;
        this.$root.$data.toastr.success('مقدار با موفقیت ذخیره شد!');
        this.$refs.myList.refresh();
      } catch (error) {
        this.loading = false;
        if (error.response.status === 403 || error.response.status === 500) {
          this.$root.$data.toastr.error(error.response.data.message);
        } else if (error.response.status === 422) {
          const errors = error.response.data.errors;
          this.errors.setErrors(errors);
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
      }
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
  },
  props: {
    'user': {
      type: Object,
      required: true
    },
    'groups': {
      type: Array,
      default() {
        return [];
      }
    },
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

    apiUrl: function () {
      return this.$root.siteUrl + 'admin/c-field-values/';
    },
  },
  mounted() {
    this.intGroups = this.groups;
  }
}
</script>

<style lang="scss" scoped>
.c-field-values {
  table {
    padding: 0 0 30px 0;
  }

  .select .checkboxLayer {
    right: 0;
    width: max-content;
    top: 50px;
  }

  .select .helperContainer {
    display: none;
  }

  .select .checkBoxContainer {
    max-height: 300px;
    padding-bottom: 5px;
  }

  .selectList {
    padding: 0 15px 0 0;
  }

  .c-field-value-item {
    .select .checkboxLayer {
      right: 135px;
      top: -35px;
    }

    .select .checkBoxContainer {
      max-height: 100px;
    }
  }
}

.form-control {
  min-height: 45px;
}
</style>
