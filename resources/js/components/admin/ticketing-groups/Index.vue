<template>
  <div>
    <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>
    <h5 class="modal-title mb-3">مدیریت گروه بندی کاربر ها</h5>
    <button class="btn btn-success" @click="onCreate()">ساخت گروه جدید</button>
    <div
        class="modal fade"
        :id="`ticketModal`"
        tabindex="-1"
        role="dialog"
        :aria-labelledby="`ticketModalLabel`"
        aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content overflow-auto">
          <div class="modal-header">
            <h5 class="modal-title" :id="`ticketModalLabel`">
              ساخت گروه جدید
            </h5>
          </div>
          <div class="modal-body mx-auto w-100">
            <div class="row">
              <div class="col-sm-6">
                <div class="form-group">
                  <label>نام گروه</label>
                  <input v-model="formData.name" class="form-control"
                         placeholder="نام گروه را وارد کنید.." type="text">
                  <template v-if="errors.hasError('name')">
                    <div class="invalid-feedback mb-1 d-block">
                      {{ errors.first('name') }}
                    </div>
                  </template>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group">
                  <label>اعضای گروه</label>

                  <vue-multi-select
                      class="form-select w-100 vue-multi-select text-left"
                      ref="multiSelect"
                      @input="updateValueAction"
                      :value="values"
                      search
                      :options="options"
                      :btnLabel="btnLabel"
                      :selectOptions="data">
                    <template v-slot:option="{option}">
                      <input type="checkbox" :checked="option.selected"/>
                      <span>{{ option.name }}</span>
                    </template>
                  </vue-multi-select>
                  <template v-if="errors.hasError('ids')">
                    <div class="invalid-feedback mb-1 d-block">
                      {{ errors.first('ids') }}
                    </div>
                  </template>
                </div>
              </div>
            </div>
            <div>
              <div class="col-sm-12 selected-users-box p-3">
                <ul class="list-group">
                  <li :class="index > 0 ? 'mt-3' : ''" class="list-group-item" v-for="(value , index) in values">
                    {{ value.name }}
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <div>
              <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">
                انصراف
              </button>
              <button @click="onSubmit" type="submit" class="btn btn-success">
                ساخت
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!------------------------------------->
    <my-list
        ref="myList"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
    >
      <template slot="custom-actions" slot-scope="props">
        <button v-if="$root.can('update', 'TicketingGroup', user)" class="btn btn-sm btn-primary"
                title="ویرایش قرارداد" @click.prevent="onEdit(props.rowData, props.rowIndex)">
          <i class="fa fa-pencil"></i>
        </button>
        <button v-if="$root.can('delete', 'TicketingGroup', user)" class="btn btn-sm btn-danger"
                title="حذف قرارداد" @click.prevent="onDelete(props.rowData, props.rowIndex)">
          <i class="fa fa-trash"></i>
        </button>
      </template>
    </my-list>
    <!------------------------------------->
  </div>
</template>

<script>
import errorbag from "../../../errorbag";
import axiosMixin from "../../common/axiosMixin";
import vueMultiSelect from 'vue-multi-select';

export default {
  components: {vueMultiSelect},
  mixins: [axiosMixin],
  name: "Index",
  props: ['user', 'users'],
  data: function () {
    return {
      btnLabel: values => `ادمین های انتخاب شده (${values.length})`,
      data: [{
        name: 'لیست ادمین ها',
        list: [],
      }],
      options: {
        multi: true,
        groups: true,
      },
      values: [],
      mode: 'create',
      form: {
        name: [],
        string_values_type: '',
      },
      errors: new errorbag,
      loading: false,
      formData: {
        ids: [],
        name: null
      },
      currentRowData: null,
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: 'name',
          title: 'نام گروه',
          sortField: 'id',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'admins_count',
          title: 'تعداد ادمین ها',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'tickets_count',
          title: 'تعداد تیکت ها',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-center',
          dataClass: 'text-center nowrap',
          width: '1%',
        },
      ],
      appendParams: {},
    };
  },
  methods: {
    updateValueAction(v) {
      this.values = v;
    },
    handleOpen(id) {
      $(id).modal('show');
    },

    onData(rowData) {
      this.values = [];
      rowData.users.forEach((user) => {
        this.values.push({
          value: user.value,
          name: user.name,
          sales_expert: null
        });
      });
      this.formData.name = rowData.name;
    },

    onEdit(rowData, rowIndex) {
      this.onData(rowData);
      this.mode = 'update';
      this.formData.name = rowData.name;
      this.handleOpen(`#ticketModal`);
      this.currentRowData = rowData;
    },
    onDelete(rowData, rowIndex) {
      this.$swal({
        title: 'آیا مایل به حذف گروه بندی هستید؟',
        html: 'حذف گروه بندی تنها در صورتی امکانپذیر است که هیچ تیکتی توسط مدیران گروه رد و بدل نشده باشد! <br/><br/><span class="font-weight-bolder">آیا مطمئن هستید؟</span><br>',
          icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'بله، ادامه می دهم',
        cancelButtonText: 'انصراف',
      }).then(async (result) => {
        if (result.value) {
          let result = await this.onAxios(this.$root.siteUrl + 'admin/ticketing-group/' + rowData.id, 'delete',);
          if (result.status === 200) {
            this.$root.$data.toastr.success('گروه مدیران با موفقیت حذف شد!');
            this.$refs.myList.$refs.vuetable.reload();
          } else {
            this.onError(result.response)
          }
        }
      }).catch(() => {

      });
    },
    //vue-multi-select <== here
    async onSubmit() {
      let url;
      if (this.mode === 'create') {
        if (!this.$root.can('create', 'TicketingGroup', this.user)) {
          return;
        }
        url = 'ticketing-group/store';
      } else {
        if (!this.$root.can('update', 'TicketingGroup', this.user)) {
          return;
        }
        url = `ticketing-group/${this.currentRowData.id}/edit`;
      }
      this.formData.ids = [];
      this.values.forEach((v) => {
        this.formData.ids.push(v.value)
      });
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + url, 'post', this.formData)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$refs.myList.$refs.vuetable.reload();
        $(`#ticketModal`).modal('hide');
      } else {
        this.onError(result.response)
        this.onData(this.currentRowData);
      }
    },
    onCreate() {
      this.mode = 'create';
      this.formData.name = null;
      this.formData.ids = [];
      this.values = [];
      this.handleOpen(`#ticketModal`)
    },
    /*********************/

    onticketType(data) {
      this.$emit('on-ticket-type', data);
      // this.handleOpen('#ticketModal');
    },
  },
  watch: {
    values: {
      handler(v) {
        console.log(v)
      }
    }
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/ticketing-groups';
    },
  },
  mounted() {
    this.data[0].list = this.users;
  }
}
</script>
<style lang="scss" scoped>
.selected-users-box {
  height: 310px;
  background-color: lightgray;
  overflow-y: auto;
}
</style>
