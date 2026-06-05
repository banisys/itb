<template>
  <div>
    <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>
    <h5 class="modal-title mb-3">مدیریت گروه بندی واحد ها</h5>

    <button v-if="can('create', 'Unit')" class="btn btn-success mb-3" @click="onCreate()">sساخت گروه جدdید</button>

    <div
        class="modal fade"
        :id="`unitTypeModal`"
        tabindex="-1"
        role="dialog"
        :aria-labelledby="`unitTypeModalLabel`"
        aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content overflow-auto">
          <form @submit.prevent="onSubmit()">
            <div class="modal-header">
              <h5 class="modal-title" :id="`unitTypeModalLabel`">
                <template v-if="mode === 'create'">
                  ساخت گروه جدید
                </template>
                <template v-else>
                  ویرایش گروه ساخته شده
                </template>
              </h5>
            </div>
            <div class="modal-body mx-auto w-100">
              <div class="form-group">
                <input v-model="data.name" class="form-control"
                       placeholder="نام گروه را وارد کنید.." type="text">
                <template v-if="errors.hasError('name')">
                  <div class="invalid-feedback mb-1 d-block">
                    {{ errors.first('name') }}
                  </div>
                </template>
              </div>
            </div>
            <div class="modal-footer">
              <div>
                <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">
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
        search
        ref="myList"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams">
      <template slot="custom-actions" slot-scope="props">
        <button @click="onUnitType(props.rowData)" class="btn btn-sm btn-success">
          {{ props.rowData.units_count }}
        </button>
        <a v-if="can('update','Unit')" class="btn btn-sm btn-primary" @click="onUpdate(props.rowData)">
          <span class="fa fa-pencil"></span>
        </a>
        <a v-if="can('delete','Unit')" class="btn btn-sm btn-danger"
           @click="onDelete(props.rowData.id,'unit_group')">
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
  name: "groups",
  data: function () {
    return {
      data: {
        id: null,
        name: null
      },
      mode: 'create',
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
          name: 'indicator',
          title: 'واحد شاخص',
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
      appendParams: {unit: '',q:''},
    };
  },
  mixins: [mixin],
  methods: {
    onDelete(id, type) {
      this.$swal({
        title: 'در صورت حذف تمام زیر واحد ها حذف می شوند!',
        html: 'حذف تنها در صورتی امکان پذیر خواهد بود که هیچ یک از زیر واحد ها استفاده نشده باشد. <br/><br/><span class="font-weight-bolder">آیا مطمئن هستید؟</span><br>',
          icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'بله، ادامه می دهم',
        cancelButtonText: 'انصراف',
      }).then(async (result) => {
        if (result.value) {
          let result = await this.onAxios(this.$root.siteUrl + 'admin/units-group-destroy', 'post', {
            id: id,
            type: type
          });
          if (result.status === 200) {
            this.$root.$data.toastr.success('گروه واحدها با موفقیت حذف شد!');
            this.$refs.myList.$refs.vuetable.reload();
          } else {
            this.onError(result.response)
          }
        }
      }).catch(() => {

      });
    },


    async onSubmit() {
      let url;
      if (this.mode === 'create') {
        if (!this.can('create', 'Unit')) {
          return;
        }
        url = 'units-group-store';
      } else {
        if (!this.can('update', 'Unit')) {
          return;
        }
        url = 'units-group-update';
      }
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + url, 'post', this.data)
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$refs.myList.$refs.vuetable.reload();
        $(`#unitTypeModal`).modal('hide');
      } else {
        this.onError(result.response)
      }
    },
    onCreate() {
      this.mode = 'create';
      this.data.name = null;
      this.data.id = null;
      this.handleOpen(`#unitTypeModal`)
    },

    onUpdate(data) {
      this.mode = 'update';
      this.data.id = data.id;
      this.data.name = data.name;
      this.handleOpen(`#unitTypeModal`);
    },
    onUnitType(data) {
      this.$emit('on-unit-type', data);
      // this.handleOpen('#unitModal');
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/units-groups';
    },
  },
}
</script>

<style scoped>

</style>
