<template>
  <div>
    <button type="button" class="btn btn-sm btn-primary" @click="onManagement()">
      مدیریت واحد ها
    </button>
    <div
        class="modal fade"
        :id="`unitForm`"
        tabindex="-1"
        role="dialog"
        :aria-labelledby="`unitFormLabel`"
        aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content overflow-auto">
          <form @submit.prevent="onSubmit()">
            <div class="modal-header">
              <h5 class="modal-title" :id="`unitFormLabel`">
                مدیریت واحد ها در اتریبیوت
                {{ rowData.cfield.label }}
              </h5>
            </div>
            <div class="modal-body mx-auto w-100">
              <div class="row">
                <div class="col-sm-6">
                  <div class="form-group">
                    <input class="form-control"
                           placeholder="نام واحد جدید را وارد کنید.." v-model="data.name"
                           type="text">
                    <template v-if="errors.hasError('name')">
                      <div class="invalid-feedback mb-1 d-block">
                        {{ errors.first('name') }}
                      </div>
                    </template>
                  </div>
                </div>
                <div class="col-sm-6">
                  <input class="form-control"
                         placeholder="نماد واحد جدید را وارد کنید.." v-model="data.symbol"
                         type="text">
                  <template v-if="errors.hasError('symbol')">
                    <div class="invalid-feedback mb-1 d-block">
                      {{ errors.first('symbol') }}
                    </div>
                  </template>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <div>
                <button type="button" class="btn btn-secondary ml-2"
                        data-dismiss="modal">
                  انصراف
                </button>
                <button type="submit" class="btn btn-success">
                  ذخیره
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!--
    <div class="row">
      <div class="col-sm-6 d-flex align-items-center">
        <span>گروه:</span>
        <select v-model="data.unit_group_id" @change="onUnit('group')" class="form-control">
          <option value=""></option>
          <option v-for="group in groups" :value="group.id">{{ group.name }}</option>
        </select>
      </div>
      <div class="col-sm-6 d-flex align-items-center">
        <span>واحد:</span>
        <select v-model="data.unit_id" @change="onUnit('group')" class="form-control">
          <option value=""></option>
          <option v-for="item in rItems" :value="item.id">{{ item.name }}</option>
        </select>
      </div>
    </div>
    -->
  </div>

</template>

<script>
import mixin from "../units/components/mixin";
export default {
  name: "UnitsManagement",
  mixins: [mixin],
  // components: {mySelect},
  props: ['rowData', 'units'],
  data() {
    return {
      rItems: [],
      items: [],
      groups: [],
      /*********units*********/
      data: {unit_group_id: null, unit_id: null},

      // async getUnits(type) {
      //   try {
      //     let result = await axios.get(this.$root.siteUrl + 'admin/units');
      //   } catch (err) {
      //     if (err && err.status === 422) {
      //       const errors = err.data.errors;
      //       this.errors.setErrors(errors);
      //     } else if (err.status === 403) {
      //       this.$root.$data.toastr.error(err.data.message);
      //     } else {
      //       this.$root.$data.toastr.error('خطای غیر منتظره!');
      //     }
      //   }
      // },
      /*
      uOptions: [
        {
          name: 'unit_group_id',
          label: 'دسته بندی',
          disabledTitle: 'نتیجه ای پیدا نشد!',
          options: function () {
            return self.units.groups;
          },
          relations: [
            {
              name: 'unit_id',
              label: 'زیر دسته',
              disabledTitle: 'ابتدا نوع اتریبیوت را انتخاب کنید!',
              options: function () {
                return self.units.items.filter(function (el) {
                  if (el.unit_group_id === self.appendParams['unit_group_id']) return el;
                });
              }
            },
          ],
        },
      ],
      */
      /*********units*********/
    }
  },
  methods: {
    onManagement() {
      console.log(this.rowData.cfield.label)

        this.handleOpen('#unitForm')
    },

    /*********************************/
    onSubmit() {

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
          // OpenIndicator: {
          //  render: createElement => createElement('span', '🔽'),
          //},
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
    onUnit(t) {
      if (t === 'group') {
        if (!this.data.unit_group_id) {
          this.data.unit_id = null;
          this.rItems = [];
        } else {
          this.rItems = this.$root.searchArrObj('id', this.data.unit_group_id, this.items).items;
        }
      }
    }
    // async getUnits(type) {
    //   let url;
    //   if (type === 'groups') {
    //     url = 'units-groups'
    //   } else {
    //     url = 'units-groups-items/' + this.appendParams.unit_group_id;
    //   }
    //   let result = await this.onAxios(this.$root.siteUrl + 'admin/' + url, 'get');
    //   if (result.status === 200) {
    //     if (result.response.data.total) {
    //       if (type === 'groups') {
    //         this.units.groups = result.response.data.data;
    //       } else {
    //         this.units.items = result.response.data.data;
    //       }
    //     }
    //   } else {
    //     this.onError(result.response)
    //   }
    // },
    // onUnit(v, type) {
    //   if (type === 'group') {
    //     this.appendParams.unit_group_id = v;
    //     if (v) {
    //       this.getUnits('items', v)
    //     } else {
    //       this.appendParams.unit_id = null;
    //       this.units.items = [];
    //     }
    //   } else {
    //     this.appendParams.unit_id = v;
    //   }
    //   // console.log()
    //   // let self = this;
    //   // if (filter !== undefined && filter.relations !== undefined) {
    //   //   filter.relations.forEach(function (relation) {
    //   //     self.data[relation.name] = '';
    //   //   });
    //   // }
    //   // if (filter !== undefined) {
    //   //   this.resetParams(filter.name);
    //   // }
    //   // this.data[filter.name] = v;
    //   // console.log('here')
    // },


  },
  mounted() {
    if (this.units) {
      for (const [key, value] of Object.entries(this.units)) {
        this.groups.push(value)
        let id = value.id;
        this.items.push({id: id, items: value.units})
      }
    }
    // console.log(this.rowData)
  }
}
</script>

<style scoped>

</style>
