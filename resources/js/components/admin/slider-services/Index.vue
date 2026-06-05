<template>
  <div>
    <button class="btn btn-primary mb-3" @click="handleOpen('create')">افزودن قرارداد جدید</button>
    <div
        class="modal fade"
        :id="`slidersManagement`"
        tabindex="-1"
        role="dialog"
        :aria-labelledby="`slidersManagementLabel`"
        aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              مدیریت اسلایدر
            </h5>
          </div>
          <div class="modal-body mx-auto w-100">
            <div class="w-100">
              <management @close="onClose" :user="user" :current-data="currentData"></management>
            </div>
          </div>
        </div>
      </div>
    </div>
    <my-list
        ref="myList"
        :init-data="initData"
        model="SliderService"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :filters="filters">
      <template slot="store_name" slot-scope="props">
        <template v-if="user.seller">
          <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
            {{ user.seller.store_name }}
          </a>
          <template v-else>{{ user.seller.store_name }}</template>
          <a v-if="user.seller.link" :href="user.seller.link" target="_blank">
            <i class="fa fa-external-link"></i>
          </a>
        </template>
        <template v-else>
          {{ user.name }}
        </template>
      </template>
      <template slot="custom-actions" slot-scope="props">
        <button class="btn btn-sm btn-primary" @click="onEdit(props.rowData)">
          <span class="fa fa-edit"></span>
        </button>
        <button class="btn btn-sm btn-danger" @click="onDestroy(props.rowData)">
          <span class="fa fa-trash"></span>
        </button>
      </template>
      <template slot="active" slot-scope="props">
        <div
            :class="'disabled custom-actions btn btn-sm disabled ' + actives[props.rowData.active]['color']"
            :title="actives[props.rowData.active]['title']"
        >
          <i :class="'fa ' + actives[props.rowData.active]['icon']"></i>
        </div>
      </template>
      <template slot="amount" slot-scope="props">
        {{ props.rowData.amount.toLocaleString() }}
      </template>
      <template slot="mobile-content" slot-scope="props">

        <img width="100"

             :src="[props.rowData.content && props.rowData.content.mobile_image_file ? props.rowData.content.direction + props.rowData.content.mobile_image_file.main : '']"

             alt="mobile image file"/>

      </template>
      <template slot="desktop-content" slot-scope="props">
        <img width="100" :src="[props.rowData.content && props.rowData.content.mobile_image_file ? props.rowData.content.direction + props.rowData.content.desktop_image_file.main : '']"
             alt="desktop image file"/>
      </template>
    </my-list>
  </div>
</template>

<script>
import Management from "./components/Management";
import axiosMixin from "../../common/axiosMixin";

export default {
  name: 'admin-slider-service-management',
  mixins: [axiosMixin],
  components: {
    Management
  },
  data: function () {
    return {
      actives: {
        1: {color: 'btn-success', icon: 'fa-check-circle', title: 'فعال'},
        0: {color: 'btn-danger', icon: 'fa-times-circle', title: 'غیر فعال'},
      },
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center vertical-align-middle',
          dataClass: 'text-center vertical-align-middle',
          width: '1%',
        },
        {
          name: 'id',
          title: 'شناسه',
          sortField: 'id',
          titleClass: 'text-center vertical-align-middle',
          dataClass: 'text-center vertical-align-middle',
        },
        {
          name: '__slot:mobile-content',
          title: 'نمایه موبایل',
          titleClass: 'text-center vertical-align-middle',
          dataClass: 'text-center vertical-align-middle',
        },
        {
          name: '__slot:desktop-content',
          title: 'نمایه دسکتاپ',
          titleClass: 'text-center vertical-align-middle',
          dataClass: 'text-center vertical-align-middle',
        },
        {
          name: '__slot:store_name',
          title: 'فروشگاه',
          titleClass: 'text-center vertical-align-middle',
          dataClass: 'text-center vertical-align-middle',
        },
        {
          name: 'start_at',
          title: 'تاریخ شروع',
          sortField: 'start_at',
          titleClass: 'text-center vertical-align-middle',
          dataClass: 'text-center vertical-align-middle',
        },
        {
          name: 'end_at',
          title: 'تاریخ انقضا',
          sortField: 'end_at',
          titleClass: 'text-center vertical-align-middle',
          dataClass: 'text-center vertical-align-middle',
        },
        {
          name: '__slot:amount',
          title: 'مبلغ قرارداد',
          sortField: 'amount',
          titleClass: 'text-center vertical-align-middle',
          dataClass: 'text-center vertical-align-middle',
        },
        {
          name: '__slot:active',
          title: 'وضعیت',
          titleClass: 'text-center vertical-align-middle',
          dataClass: 'text-center vertical-align-middle',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-center vertical-align-middle',
          dataClass: 'text-center vertical-align-middle',
        },
      ],
      appendParams: {active: ''},
      filters: [
        // {
        //   name: 'active',
        //   label: 'سرویس',
        //   options: function () {
        //     return [
        //       {text: 'فعال', value: 1},
        //       {text: 'غیر فعال', value: 0},
        //       //{text: 'بدون سرویس', value: 'na'},
        //       {text: 'یک هفته مانده به انقضا', value: '1w'},
        //       {text: 'دو هفته مانده به انقضا', value: '2w'},
        //       {text: 'یک ماه مانده به انقضا', value: '1m'},
        //       {text: 'یک هفته گذشته از انقضا', value: '-1w'},
        //       {text: 'دو هفته گذشته از انقضا', value: '-2w'},
        //       {text: 'یک ماه گذشته از انقضا', value: '-1m'},
        //     ];
        //   }
        // },
      ],
      /****************/
      currentData: null,
      /***********************/

      // user_id 	title 	start_at 	end_at 	type 	active 	amount 	ordering 	created_at 	updated_at
    };
  },
  props: {
    'init-data': {
      type: Object,
    },
    'user': {
      type: Object,
      required: true
    },
  },
  methods: {
    onClose() {
      $('#slidersManagement').modal('hide');
      this.$refs.myList.$refs.vuetable.reload();
    },
    onEdit(data) {
      this.currentData = data;
      console.log(data)
      this.handleOpen('update');
    },
    async onDestroy(data) {
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'slider-services/' + data.id + '/destroy', 'post')
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت حذف شد!');
        this.$refs.myList.$refs.vuetable.refresh();
      } else {
        this.onError(result.response)
      }
    },
    handleOpen(type) {
      if (type === 'create') {
        this.currentData = null
      }
      $('#slidersManagement').modal('show');
    },
    can: function (action, model) {
      return this.$root.can(action, model);
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/slider-services/' + this.user.id;
    },
  },
  created: function () {
    //window.B = this;
  }
}
</script>

<style>
.vertical-align-middle{
  vertical-align: middle !important;
}
</style>
