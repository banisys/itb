<template>
  <div class="mt-3">
    <form @submit.prevent="onSubmit()">
      <div class="col-sm-12">
        <div class="row">
          <div class="col-sm-6">
            <vue-multi-select
                class="form-select w-100 vue-multi-select text-left"
                ref="multiSelect"
                v-model="values"
                search
                :options="options"
                :btnLabel="btnLabel"
                :selectOptions="data">
              <template v-slot:option="{option}">
                <input type="checkbox" :checked="option.selected"/>
                <span>{{ option.name }}</span>
              </template>
            </vue-multi-select>
            <template v-if="errors.hasError('group_ids')">
              <div class="invalid-feedback mb-1 d-block">
                {{ errors.first('group_ids') }}
              </div>
            </template>
          </div>
          <div class="col-sm-6">
            <div class="form-control d-flex align-items-center">
              استفاده در فیلتر:
              &nbsp;
              <my-single-scroll-check
                  :value="intFilterStatus"
                  v-model="intFilterStatus"
              />
            </div>
          </div>
        </div>

        <div class="w-100 mt-3 p-3 border" v-if="values.length" v-for="(value,index) in values">
          <h5 class="mb-3">
            گروه بندی
            {{ value.name }}
          </h5>
          <VueLazyRenderer>
            <item
                :iName="value.name"
                @onData="v => onData(v)"
                :units="value.units"
                :unitGroupId="value.id"
                :unitGroups="currentRowData.unit_groups"
                :allErrors="allErrors"
                :filter-status="intFilterStatus"
            ></item>
          </VueLazyRenderer>
        </div>

        <!--------------------------hello-------------------------->
      </div>
      <div class="col-sm-12 mt-3 text-right">
        <button id="attrManagementBtn" v-if="$root.can('update', 'GCfield')" type="button"
                class="btn btn-secondary mr-2"
                data-dismiss="modal">
          انصراف
        </button>
        <!--
        <button @click="onUnitDestroy()" type="button" class="btn btn-danger mr-2"
                data-dismiss="modal">
          <span class="fa fa-trash"></span>
        </button>
        -->
        <button v-if="$root.can('update', 'GCfield')" type="button" @click="onSubmit" class="btn btn-success">
          ذخیره
        </button>
      </div>
    </form>
  </div>
</template>

<script>
/****************************/
import Item from "./components/Item";
/****************************/
import axiosMixin from "../../../../../common/axiosMixin";
import vueMultiSelect from 'vue-multi-select';
import VueLazyRenderer from 'vue-lazy-renderer';
import mySingleScrollCheck from "../../../../../common/mySingleScrollCheck";

export default {
  name: "AttrNumeric",
  components: {Item, vueMultiSelect, VueLazyRenderer, mySingleScrollCheck},
  props: ['currentRowData', 'numericUnits'],
  mixins: [axiosMixin],
  data() {
    return {
      intFilterStatus: false,
      allErrors: {},
      currentData: [],
      /*********************vue-multi-select********************/
      btnLabel: values => `گروه واحد های انتخاب شده (${values.length})`,
      name: 'لیست واحد ها',
      values: [],
      data: [
        {
          name: 'لیست واحد ها',
          list: [],
        }
      ],
      options: {
        multi: true,
        groups: true,
      },
      unitGroups: {},
      /*********************vue-multi-select********************/
      /**************************/
    }
  },
  methods: {
    onData(v) {
      let obj = this.$root.searchArrObj('unit_group_id', v.unit_group_id, this.currentData);
      if (typeof obj == "undefined") {
        this.currentData.push(v);
      } else {
        obj.indicator_unit_id = v.indicator_unit_id
        obj.ranges = v.ranges
        obj.selected_units = v.selected_units
        obj.unit_group_id = v.unit_group_id
        obj.unit_show_type = v.unit_show_type
        obj.unit_with_space = v.unit_with_space
        obj.unit_zero_equal = v.unit_zero_equal
      }
    },

    async onSubmit() {
      this.allErrors = {};
      let form = {
        data: this.currentData,
        c_field_g_c_field_id: this.currentRowData.id,
        filter_status: this.intFilterStatus,
      };
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'c-fields/units/relations', 'post', form)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        if (result.response.data.errors) {
          this.$root.$data.toastr.error(result.response.data.errors);
        }
        this.$emit('refresh');
      } else if (result.status === 422) {
        this.allErrors = result.response.data;
      } else {
        this.onError(result.response)
      }
    },

    setData() {
      this.intFilterStatus = this.currentRowData.filter_status;
      this.values = [];//ok
      this.allErrors = {};//ok
      this.unitGroups = this.numericUnits;//ok
      this.data[0].list = this.unitGroups;//ok
      let currentUnitGroups = this.currentRowData.unit_groups;
      if (currentUnitGroups.length) {
        let groupIds = [];
        currentUnitGroups.forEach((i) => {
          groupIds.push(i.unit_group_id);
        });
        if (groupIds.length) {
          groupIds.forEach((id) => {
            let obj = this.$root.searchArrObj('id', id, this.unitGroups)
            if (typeof obj != 'undefined') {
              this.values.push(obj);
            }
          })
        }
      } else {
        this.values = [];
      }
    },


    /**************************************/
    getUnitIndicator(data) {
      if (this.units) {
        if (data.indicator_unit_id && data.unit_group_id) {
          return this.$root.searchArrObj('id', data.indicator_unit_id, this.$root.searchArrObj('id', data.unit_group_id, this.units).units).name;
        } else {
          return null;
        }
      }
      // data.indicator_unit_id
    },
    async onUnitDestroy() {
      this.form.unit_group_id = this.currentRowData.unit_group_id;
      this.form.indicator_unit_id = this.currentRowData.indicator_unit_id;
      this.form.c_field_g_c_field_id = this.currentRowData.id;
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'c-fields/units/relations/destroy', 'post', this.form)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ثبت شد!');
        if (result.response.data.errors) {
          this.$root.$data.toastr.error(result.response.data.errors);
        }
        this.$emit('refresh')
      } else {
        this.onError(result.response)
      }
    },
    /************here***********/
  },
  watch: {
    currentData: {
      handler(v) {
      },
      deep: true
    },
    currentRowData: {
      handler() {
        this.setData()
      },
      deep: true
    },
    values: {
      handler(v) {
        let ids = [];
        v.forEach((i) => {
          ids.push(i.id);
        });
        this.currentData = this.currentData.filter((c) => {
          return ids.includes(c.unit_group_id);
        });
      },
      deep: true
    }
  },
  mounted() {
    this.setData()
  }
}
</script>

<style scoped>
.form-control{
  min-height: 45px;
}
</style>
