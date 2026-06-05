<template>
  <div>
    <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>
    <h5 class="modal-title mb-3">
      تیکت های پشتیبانی
      <span v-if="unreadTicketsCount" class="position-absolute static-num">{{ unreadTicketsCount }}</span>
    </h5>
    <messaging-box
        @refresh="$refs.myList.refresh()"
        ref="messagingBox"
        :departments="departments"
        :current-ticket="currentTicket"
    />
    <!------------------------------------->
    <my-list
        @onLoaded="onTableLoaded"
        @row-clicked="onRowClicked"
        ref="myList"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :row-class="'tr-hover'"
        search
        :filters="filters"
    >

      <template slot="filters">
        <modal-select-seller
            :modal-key="'logo-key'"
            placeholder=""
            button-caption="فیلتر فروشگاه"
            :user="user"
            :selected="null"
            @change="doFilterUser">
        </modal-select-seller>
      </template>


      <template slot="owner" slot-scope="props">
        {{ props.rowData.owner.name }}
        <template v-if="props.rowData.owner_type === 'seller'">
          {{ props.rowData.store_info.store_name }}
        </template>
      </template>
      <template slot="owner-type" slot-scope="props">
        <template v-if="props.rowData.owner_type === 'seller'">
          فروشنده
        </template>
        <template v-else>
          کاربر عادی
        </template>
      </template>
      <template slot="latest-text" slot-scope="props">
        <div class="latest-text" v-html="props.rowData.latest_text">
        </div>
      </template>
      <template slot="ticket-status" slot-scope="props">
        <div v-if="typeof statuses[props.rowData.status] !== 'undefined'" class="ticket-status-box"
             :style="{border:'1px solid '+statuses[props.rowData.status]['color'] , color: statuses[props.rowData.status]['color']}">
          {{ statuses[props.rowData.status]['text'] }}
        </div>
      </template>
      <template slot="score" slot-scope="props">
        <template v-if="props.rowData.score">
          <span :style="{color: score[props.rowData.score]['color']}">
            {{ score[props.rowData.score]['text'] }}
          </span>
        </template>
        <template v-else>
          -
        </template>
      </template>

      <template slot="custom-actions" slot-scope="props">
        <button v-if="$root.can('delete', 'Ticket', user)" class="btn btn-sm btn-danger"
                title="حذف قرارداد" @click.prevent="onDelete(props.rowData, props.rowIndex)">
          <i class="fa fa-trash"></i>
        </button>
        <span v-else>
          -
        </span>
      </template>
    </my-list>
    <!------------------------------------->
  </div>
</template>

<script>
import errorbag from "../../../errorbag";
import axiosMixin from "../../common/axiosMixin";
import MessagingBox from "./components/MessagingBox";
import mySelect from "../../common/mySelect";
import ModalSelectSeller from "../sellers/ModalSelectSeller";
export default {
  components: {MessagingBox, mySelect, ModalSelectSeller},
  mixins: [axiosMixin],
  name: "AdminTicketsIndex",
  props: ['user', 'users', 'departments'],
  data: function () {
    return {
      unreadTicketsCount: 0,
      score: {
        1: {
          text: 'افتضاح',
          color: '#ce1d24'
        },
        2: {
          text: 'بد',
          color: '#ff9e00'
        },
        3: {
          text: 'متوسط',
          color: '#e9bc00'
        },
        4: {
          text: 'خوب',
          color: '#66b31d'
        },
        5: {
          text: 'عالی',
          color: '#0c812a'
        }
      },
      filters: [
        {
          name: 'refer_type',
          label: 'وضعیت ارجاع',
          options: () => {
            return [
              {text: 'ارجاع داده شده', value: 'referred'},
              {text: 'ارجاع داده نشده', value: 'not_referred'},
            ];
          }
        },
        /*
      {
        name: 'user_type',
        label: 'نوع کاربر',
        options: function () {
          return [
            {text: 'فروشنده', value: 'seller'},
            {text: 'کاربر سایت', value: 'user'},
          ];
        }
      },
        */
        {
          name: 'department_id',
          label: 'دپارتمان',
          options: () => {
            return this.departments;
          }
        },
        {
          name: 'status',
          label: 'وضعیت تیکت',
          options: function () {
            return [
              {text: 'در انتظار پاسخ', value: 'wa'},
              {text: 'در حال بررسی', value: 'ui'},
              {text: 'پاسخ مشتری', value: 'cr'},
              {text: 'پاسخ داده شده', value: 'a'},
              {text: 'بسته شده', value: 'c'},
            ];
          }
        },
        {
          name: 'score',
          label: 'رضایت کاربر',
          options: function () {
            return [

              {text: 'افتضاح', value: '1'},
              {text: 'بد', value: '2'},
              {text: 'متوسط', value: '3'},
              {text: 'خوب', value: '4'},
              {text: 'عالی', value: '5'},
            ];
          }
        },
      ],
      /********************/
      statuses: {
        wa: {
          explain: 'waiting for an answer',
          color: '#ff333b',
          text: 'در انتظار پاسخ'
        },
        ui:
            {
              explain: 'under investigation',
              color: '#f67d04',
              text: 'در حال بررسی'
            },
        cr:
            {
              explain: 'customer response',
              color: '#0282b2',
              text: 'پاسخ مشتری'
            },
        a:
            {
              explain: 'answered',
              color: '#02a52c',
              text: 'پاسخ داده شده'
            },
        c:
            {
              explain: 'closed',
              color: '#8b8b8b',
              text: 'بسته شده'
            },
      },
      errors: new errorbag,
      loading: false,
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: 'code',
          title: 'کد تیکت',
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
          sortField: 'id',
        },
        {
          name: '__slot:owner',
          title: 'فرستنده',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:owner-type',
          title: 'نوع فرستنده',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'subject',
          title: 'موضوع',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'department',
          title: 'دپارتمان',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:latest-text',
          title: 'آخرین پیام تیکت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'created_at',
          title: 'تاریخ ایجاد تیکت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'updated_at',
          title: 'تاریخ ویرایش تیکت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'latest_message_created_at',
          title: ' تاریخ آخرین پیام تیکت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:ticket-status',
          title: 'وضعیت تیکت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:score',
          title: 'رضایت کاربر',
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
      appendParams: {
        status: '',
        user_type: '',
        department_id: '',
        refer_type: '',
        score: ''
      },
      currentTicket: null,
    };
  },
  methods: {
    onDelete(rowData, rowIndex) {
      this.$swal({
        title: 'آیا مایل به حذف تیکت هستید؟',
        html: 'در صورتی که تیکت حذف شود، تمام متعلقات تیکت، اعم از پیام ها و تاریخچه نیز پاک می شود! <br/><br/><span class="font-weight-bolder">آیا مطمئن هستید؟</span><br>',
          icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'بله، ادامه می دهم',
        cancelButtonText: 'انصراف',
      }).then(async (result) => {
        if (result.value) {
          let result = await this.onAxios(this.$root.siteUrl + 'admin/ticket/' + rowData.id, 'delete',);
          if (result.status === 200) {
            this.$root.$data.toastr.success('تیکت با موفقیت حذف شد!');
            this.$refs.myList.$refs.vuetable.reload();
          } else {
            this.onError(result.response)
          }
        }
      }).catch(() => {

      });
    },

    onTableLoaded(){
      this.unreadTicketsCount = this.$refs.myList.$refs.vuetable.tablePagination.unreadTicketsCount;
    },

    doFilterUser: function (user) {
      this.appendParams.user_id = user;
      this.$refs.myList.onFilter();
    },

    onRowClicked(data,index) {
      if(index.target.nodeName !== 'BUTTON' && index.target.nodeName !== 'I'){
        this.currentTicket = data;
        this.$refs.messagingBox.show()
        setTimeout(() => {
          this.$refs.messagingBox.onMessages();
        }, 200)
      }
    },

    onCreate() {
      this.mode = 'create';
      this.formData.name = null;
      this.formData.ids = [];
      this.$refs.messagingBox.show()
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/tickets';
    },
  },
}
</script>
<style lang="scss" scoped>
.modal-title{
  width: max-content;
  position: relative;
  .static-num{
    left: -30px;
    top: -10px;
  }
}

.latest-text {
  text-overflow: ellipsis;
  overflow: hidden;
  width: 160px;
  height: 25px;
  white-space: nowrap;
  margin: auto;
}

</style>
<style scoped>
.tr-hover:hover {
  background-color: aliceblue;
  cursor: pointer;
}

.form-control {
  min-height: 45px;
}

.vue-multi-select > .btn-select > .buttonLabel {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.vue-multi-select > .btn-select {
  width: 100%;
  text-align: right !important;
  height: 45px;
}

.vue-multi-select > .checkboxLayer {
  right: 0;
}

.inputFilter {
  min-height: 29px;
  padding-right: 15px;
}

.inputFilter::placeholder {
  opacity: 0 !important;
}

.line > .clearButton {
  left: 0;
  right: unset !important;
  background-color: red !important;
  color: white !important;
  font-size: 18px;
}
</style>
