<template>
  <div v-if="currentUnitType">
    <h5 class="modal-title mb-3">مدیریت واحد های
      ({{ currentUnitType.name }})
    </h5>
    <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>
    <button class="btn btn-success" v-if="can('create', 'Unit')" @click="onCreate()">ساخت واحد جدید</button>
    <button class="btn btn-secondary" @click="$emit('on-close')">برگشت به مدیریت گروه بندی ها</button>
    <div
        class="modal fade"
        :id="`unitModalForm`"
        tabindex="-1"
        role="dialog"
        :aria-labelledby="`unitModalFormLabel`"
        aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content overflow-auto">
          <form @submit.prevent="onSubmit()">
            <div class="modal-header">
              <h5 class="modal-title" :id="`unitModalFormLabel`">
                <template v-if="mode === 'create'">
                  ساخت واحد جدید
                </template>
                <template v-else>
                  ویرایش واحد ساخته شده
                </template>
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
              <div class="row">
                <div class="col-sm-12">
                  <input class="form-control"
                         step=".0000000000000001"
                         placeholder="ضریب نسبت به شاخص را وارد کنید.."
                         v-model="data.factor"
                         type="number">
                  <template v-if="errors.hasError('factor')">
                    <div class="invalid-feedback mb-1 d-block">
                      {{ errors.first('factor') }}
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
                  <template v-if="mode === 'create'">
                    ساخت
                  </template>
                  <template v-else>
                    ویرایش
                  </template>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
    <my-list
        ref="myList"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams">
      <template slot="custom-actions" slot-scope="props">
        <a v-if="can('update','Unit')" class="btn btn-sm fa"
           :class="[!props.rowData.indicator ? 'btn-danger' : 'btn-success']"
           @click="onIndicator(props.rowData.id)">
          شاخص
          <span class="fa" :class="[!props.rowData.indicator ? 'fa-close' : 'fa-check']"></span>
        </a>
        <a v-if="can('update','Unit')" class="btn btn-sm btn-primary" @click="onUpdate(props.rowData)">
          <span class="fa fa-pencil"></span>
        </a>
        <a v-if="can('delete','Unit')" class="btn btn-sm btn-danger"
           @click="onDelete(props.rowData.id,'unit')">
          <span class="fa fa-trash"></span>
        </a>
      </template>
      <span class="font-weight-bolder">آیا مطمئن هستید؟</span><br>
    </my-list>
  </div>
</template>

<script>
import mixin from "./mixin";

export default {
  props: ['currentUnitType'],
  data() {
    return {
      //'name', 'symbol', 'indicator', 'factor', 'unit_group_id'
      mode: 'create',
      data: {
        id: null,
        name: null,
        symbol: null,
        factor: null,
        unit_group_id: null
      },
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: 'id',
          title: 'شناسه',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: 'name',
          title: 'نام واحد',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
          sortField: 'id',
        },
        {
          name: 'symbol',
          title: 'نماد واحد',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        // {
        //     name: 'indicator',
        //     title: 'واحد شاخص',
        //     titleClass: 'text-center nowrap',
        //     dataClass: 'text-center',
        // },
        {
          name: 'factor',
          title: 'ضریب نسبت به شاخص',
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
      appendParams: {unit: ''},
    }
  },
  mixins: [mixin],
  name: "units",
  methods: {
    async onSubmit() {
      let url;
      if (this.mode === 'create') {
        if (!this.can('create', 'Unit')) {
          return;
        }
        url = 'units-group-item-store';
      } else {
        if (!this.can('update', 'Unit')) {
          return;
        }
        url = 'units-group-item-update';
      }
      this.data.unit_group_id = this.currentUnitType.id;
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + url, 'post', this.data)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$refs.myList.$refs.vuetable.reload();
        $(`#unitModalForm`).modal('hide');
      } else {
        this.onError(result.response)
      }
    },

    onIndicator(id) {
      this.$swal({
        title: 'در صورت تغییر شاخص تمام نسبت ها تغییر خواهد کرد!',
        html: '<span class="font-weight-bolder">آیا مطمئن هستید؟</span>',
          icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'بله، ادامه می دهم',
        cancelButtonText: 'انصراف',
      }).then(async (result) => {
        if (result.value) {
          let result = await this.onAxios(this.$root.siteUrl + 'admin/units-change-group-indicator/' + this.currentUnitType.id + '/' + id, 'post', {});
          if (result.status === 200) {
            this.$root.$data.toastr.success('شاخص با موفقیت تغییر داده شد!');
            this.$refs.myList.$refs.vuetable.reload();
          } else {
            this.onError(result.response)
          }
        }
      }).catch(() => {

      });
    },

    async onDelete(id, type) {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/units-group-item-destroy', 'post', {
        id: id,
        type: type
      });
      if (result.status === 200) {
        this.$root.$data.toastr.success('واحد انتخابی با موفقیت حذف شد!');
        this.$refs.myList.$refs.vuetable.reload();
      } else {
        this.onError(result.response)
      }
    },
    onCreate() {
      this.mode = 'create';
      this.data.name = null;
      this.data.factor = null;
      this.data.symbol = null;
      this.data.unit_group_id = null;
      this.handleOpen(`#unitModalForm`);
    },
    onUpdate(data) {
      this.mode = 'update';
      this.data.name = data.name;
      this.data.factor = data.factor;
      this.data.symbol = data.symbol;
      this.data.unit_group_id = data.unit_group_id;
      this.data.id = data.id;
      this.handleOpen(`#unitModalForm`);
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/units-groups-items/' + this.currentUnitType.id;
    },
  },
}
</script>

<style scoped>

</style>
