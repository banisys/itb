<template>
  <div>
    <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'صندوق پیام'"/>
    <my-list
        @row-clicked="onRowClicked"
        :row-class="rowClass"
        :show-params-bar="false"
        :show-sorting="true"
        ref="myList"
        model="product"
        :api-url="apiUrl"
        :api-token="apiToken"
        :fields="fields"
        :append-params="appendParams"
        :default-custom-actions="['view', 'update', 'delete']"
        search
        :per-pages="[{text:'نمایش تا 10 نتیجه',value:10},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"
        table-class="table-responsive table-sm table-hover"
        :sort-order="[{sortField: 'id', direction: 'desc', field: 'id'}]"
        detail-row-component="prices-list-detail-row"
        :sorting-options="options"
    >
      <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">
        <div class="row">
          <div class="mt-3 col-xx-6 col-md-12 col-tm-12">
            <div class="search-box">
              <div class="input-group panel-search-box m-0">
                <input @keyup.enter="onSearch" placeholder="جستجو" type="text" class="form-control"
                       v-model="appendParams.q"
                       name="q">
                <div class="input-group-append">
                  <button class="btn" type="submit" @click="onSearch">
                    <i class="it it-search"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div class="mt-3 col-xx-2 col-md-6 col-tm-12">
            <div
                @click="showModal = true"
                class="blue-bg-color advanced-search-box d-flex justify-content-between align-items-center overflow-hidden"
                v-wave>
              <div class="advanced-search-text-box d-flex justify-content-center align-items-center text-white">
                ثبت تیکت جدید
              </div>
              <div class="advanced-search-icon-box  d-flex justify-content-center align-items-center">
                <span class="it it-history text-white"></span>
              </div>
            </div>
          </div>
          <div class="mt-3 col-xx-2 col-md-6 col-tm-12">
            <my-select
                :vSelectData="reformatVSelectData('انتخاب دپارتمان',departments)"
                :value="appendParams.department_id"
                @change="v => onSelect(v,'department_id')"
            />
          </div>
          <div class="mt-3 col-xx-2 col-md-6 col-tm-12">
            <my-select
                :vSelectData="reformatVSelectData('وضعیت تیکت',select_statuses)"
                :value="appendParams.status"
                @change="v => onSelect(v,'status')"
            />
          </div>
        </div>
      </template>
      <template slot="subject" slot-scope="props">
        <div class="position-relative w-100 dot-box">
          <span class="position-absolute">{{ props.rowData.subject }}</span>
        </div>
      </template>
      <template slot="latest_text" slot-scope="props">
        <div class="position-relative w-100 dot-box">
          <span class="position-absolute" v-html="props.rowData.latest_text"></span>
        </div>
      </template>
      <template slot="ticket-status" slot-scope="props">
        <div class="ticket-status-box"
             :style="{border:'1px solid '+statuses[props.rowData.status]['color'] , color: statuses[props.rowData.status]['color']}">
          {{ statuses[props.rowData.status]['text'] }}
        </div>
      </template>
      <template slot="message" slot-scope="props">
        <div class="d-flex flex-column">
          <div class="w-100 details-msg mobile-txt position-relative ex-details-msg" style="height: 45px">
             <span class="position-absolute">
               <span class="txt-bold">
                  {{ props.rowData.subject }}
               </span>
                 <span class="date-box" dir="ltr" style="top: 20px">
                  {{ props.rowData.created_at }}
                </span>
             </span>
          </div>
          <div class="w-100 details-msg mobile-txt position-relative ex-details-msg">
            <span class="position-absolute"
                  :style="{color: statuses[props.rowData.status]['color']}">
               {{ props.rowData.department }}

              ({{ statuses[props.rowData.status]['text'] }})
            </span>
          </div>
          <div class="w-100 details-msg mobile-txt position-relative ex-details-msg">
            <span class="position-absolute" v-html="props.rowData.latest_text">
            </span>
          </div>
        </div>
      </template>
      <!--      <template slot="action" slot-scope="props">-->
      <!--        <div @click="onRemove(props.rowData.id)" class="btn-box red-color m-auto remove-el" title="حذف" v-wave>-->
      <!--          <i class="it it-trash-icon remove-el"></i>-->
      <!--        </div>-->
      <!--      </template>-->
    </my-list>
    <my-modal
        :modal-key="'new-ticket-modal'"
        :open="showModal"
        :show-type="'slideDown'"
    >
      <div class="col-xx-6 col-el-8 col-xl-9 col-lg-9 col-sm-10 col-tm-12" id="alert">
        <div class="row pricing-form-box">
          <pop-up-header-box @close="showModal = !showModal" title="ثبت تیکت جدید"/>
          <div class="col-sm-12 pricing-form-box-body">
            <form v-on:submit.prevent="handelSubmit">
              <div class="row">
                <div class="form-group mb-3 col-xl-6 col-sm-12 ">
                  <label class="custom-label">موضوع</label>
                  <input v-model="formData.subject" class="form-control overflow-auto"/>
                </div>
                <div class="form-group mb-3 col-xl-6 col-sm-12 ">
                  <label class="custom-label">دپارتمان</label>
                  <my-select
                      :value="formData.ticketing_group_id"
                      class="input-box w-100"
                      :vSelectData="reformatVSelectData('دپارتمان ها',departments,false,
                      true)"
                      @change="v => {formData.ticketing_group_id  = v}"
                  />
                </div>
              </div>
              <div class="row">
                <div class="form-group col-sm-12 ">
                  <label for="product-price" class="custom-label">
                    متن پیام
                  </label>
                  <textarea v-model="formData.text" rows="5" cols="50" class="form-control"></textarea>
                  <template v-if="errors.hasError('description')">
                    <div class="invalid-feedback mb-1">
                      {{ errors.first('description') }}
                    </div>
                  </template>
                </div>
              </div>
              <div class="row  mt-4">
                <div class="form-group col-md-12 text-right">
                  <button type="submit" class="green-btn store-btn mr-2">
                  <span>
                      ارسال
                  </span>
                  </button>
                  <button @click="showModal = !showModal" type="button" class="cancel-btn" v-wave>انصراف</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </my-modal>
    <!--------------------------------------------------------->
  </div>
</template>

<script>
import popUpHeaderBox from "../components/popUpHeaderBox";
import panelHeader from "../components/panelHeader";
import myList from "../components/myList";
import mySelect from "../../../common/mySelect";
import axios from "axios";
import myModal from "../components/myModal";
import errorbag from "../errorbag";

export default {
  name: 'generalMessages',
  components: {
    popUpHeaderBox,
    panelHeader,
    myList,
    mySelect,
    myModal
    // messagingBox,
    // arrowButton
  },
  data: function () {
    return {
      select_statuses: [
        {
          text: 'در انتظار پاسخ',
          value: 'wa'
        },
        {
          text: 'در حال بررسی',
          value: 'ui'
        },
        {
          text: 'پاسخ مشتری',
          value: 'cr'
        },
        {
          text: 'پاسخ داده شده',
          value: 'a'
        },
        {
          text: 'بسته شده',
          value: 'c'
        }
      ],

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
      departments: [
        {
          text: 'فنی',
          value: '1'
        },
        {
          text: 'مالی',
          value: '2'
        }
      ],
      errors: new errorbag(),
      showModal: false,
      options: [
        {
          value: 'id|desc',
          text: 'قدیمی ترین <span class="it it-back arrow-top"></span',
          sortingOrder: {"sortField": "id", "direction": "desc", "field": "__slot:id"}
        },
        {
          value: 'id|asc',
          text: 'جدیدترین  <span class="it it-back arrow-bottom"></span',
          sortingOrder: {"sortField": "id", "direction": "asc", "field": "__slot:id"}
        },
      ],
      groups: [
        {text: 'دپارتمان 1', value: 'd1'},
        {text: 'دپارتمان 2', value: 'd2'},
      ],
      appendParams: {
        per_page: 10,
        group: null,
      },
      formData: {
        ticketing_group_id: null,
        subject: null,
        text: null
      },
      /*****************/
      desktop: '',
      apiToken: localStorage.getItem('token'),
      loadingAjax: false,
    };
  },
  computed: {
    //messages_count latest_message_created_at
    fields: function () {
      if (this.desktop) {
        return [
          {
            name: 'code',
            title: 'شماره تیکت',
            titleClass: 'text-center title-box border-0  p-3 position-relative num-en',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2 num-en',
          },
          {
            name: '__slot:subject',
            title: 'موضوع',
            titleClass: 'text-center title-box border-0  p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
            width: '20%'
          },
          {
            name: '__slot:latest_text',
            title: 'آخرین پیام گفتگو',
            titleClass: 'text-center title-box border-0  p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
            width: '20%'
          },
          {
            name: 'department',
            title: 'دپارتمان',
            titleClass: 'text-center title-box border-0 text-nowrap p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          {
            name: 'created_at',
            title: 'تاریخ ایجاد',
            titleClass: 'text-center title-box border-0 text-nowrap p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          {
            name: '__slot:ticket-status',
            title: 'وضعیت تیکت',
            titleClass: 'text-center title-box border-0 text-nowrap p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
          },
        ];
      } else {
        return [
          {
            name: '__slot:message',
            title: 'پیام',
            titleClass: 'text-left title-box border-0  p-3 position-relative d-none',
            dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
          },
        ];
      }
    },
    apiUrl: function () {
      return this.$store.state.siteUrl + 'api/seller-dashboard/tickets';
    },
  },
  watch: {
    '$root.$data.desktop': {
      handler: function (val) {
        this.desktop = val;
      },
    },
    desktop() {
      //this.closeRowDetails(500);
      this.$refs.myList.normalizeFields()
      setTimeout(() => {
        this.$refs.myList.normalizeFields()
      }, 50);
    },
  },
  methods: {
    async handelSubmit() {
      this.loadingFiltersMode = true;
      try {
        await axios.post('ticket', this.formData);
        this.$root.$data.generalLoadingMode = false;
        this.formData.text = null;
        this.formData.subject = null;
        this.formData.ticketing_group_id = null;
        this.showModal = false;
        this.$refs.myList.refresh();
      } catch (error) {
        this.$root.$data.generalLoadingMode = false;
        this.$root.checkAuthorized(error);
        if (error.response && error.response.status === 422) {
          const errors = error.response.data.errors;
          this.errors.setErrors(errors);
        } else if (error.response.status === 403 || error.response.status === 500) {
          this.$root.$data.toastr.error(error.response.data.message);
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
      }
    },
    async getDepartments() {
      try {
        this.loadingFiltersMode = true;
        let results = await axios.get('tickets/departments');
        this.departments = results.data;
        this.loadingFiltersMode = false;
      } catch (e) {
        this.$root.checkAuthorized(e);
      }
    },
    onRemove(message_id) {
      this.$swal({
        type: "warning",
        title: 'آیا مایل به حذف پیام های این گفتگو هستید؟',
        text: '',
        showCancelButton: true,
        cancelButtonText: 'خیر',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'بله'
      }).then(async (result) => {
        if (result.value) {
          this.$root.$data.generalLoadingMode = true;
          try {
            await axios.delete('message/' + message_id);
            this.$root.$data.generalLoadingMode = false;
            this.$refs.myList.$refs.vuetable.refresh();
          } catch (error) {
            this.$root.$data.generalLoadingMode = false;
            this.$root.checkAuthorized(error);
            this.$root.$data.toastr.error('خطا در انجام عملیات!');
          }
        }
      });
    },
    onRowClicked(data, index) {
      if (!index.target.classList.contains('remove-el')) {
        this.onMessage(data.id)
      }
    },
    read(rowData) {
      if (rowData.sender_side === 'own') {
        return '';
      } else if (rowData.sender_side === 'other') {
        return rowData.receiver_status === 'u' ? 'unread' : ''
      }
    },
    rowClass(data) {
      return !parseInt(data.seen) && data.status !== 'wa' && data.status !== 'c'  ? 'unread-tr' : 'read-tr'
    },
    onMessage(id) {
      this.$router.push('/seller/ticketing/' + id);
    },
    /***************/
    onSelect(v, type) {
      this.appendParams[type] = v;
      this.$refs.myList.$refs.vuetable.refresh();
    },
    reformatVSelectData(placeholder, data, type, clearable) {
      const vSelectData = {
        placeholder: '',
        clearable: clearable,
        multiple: type,
        searchable: false,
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
            optionLabelName: 'text',
            optionValueName: 'value',
          },
          data: [
            {text: 'One', value: 1},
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
  },
  mounted() {
    this.getDepartments();
    this.desktop = this.$root.$data.desktop;
  },
  props: {
    currentRouteData: {
      type: Object,
      default() {
        return null;
      },
    },
  },
}
</script>

<style lang="scss" scoped>
.cursor-pointer {
  cursor: pointer;
}

.ticket-status-box {
  padding: 5px;
  border-radius: 50px;
  font-size: 12px;
  width: 120px;
  margin: auto;
}

/*******************************/
.dot-box {
  min-height: 25px;

  span {
    line-height: 25px;
    position: absolute;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
  }
}

.ex-details-msg {
  min-height: 25px;

  .ellipsis-box {
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
  }

  span {
    line-height: 25px;
    position: absolute;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
  }
}

.mobile-audience-name {
  .date-box {
    font-weight: normal;
    margin: -5px 0 0 0;
    font-size: 11px;
  }
}

.mobile-remove-btn {
  text-align: left;
  width: 50px;
}

.mobile-txt {
  min-height: 25px;
  line-height: 25px;
  font-size: 12px;
  font-stretch: normal;
  font-style: normal;
  letter-spacing: -0.36px;
  text-align: right;
  color: #585858;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.latest_text {
  max-width: 100px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.unread {
  font-weight: bold;
}

/********************/
.ticket-status {
  width: 100px;
  height: 25px;
  margin: auto;
  border-radius: 50px;
  //border: 1px solid aqua;
  //color: aqua;
}

.form-control {
  min-height: 45px;
}

.invalid-feedback {
  font-size: 14px;
  height: 24px;
  margin: 0;
}

.it-close {
  cursor: pointer;
}

.string-box {
  min-height: 45px !important;
  height: max-content;
  border-radius: 5px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.string-box {
  display: flex;
  align-items: center;
  background-color: #f8f8f8;
  font-size: 15px;
  font-weight: normal;
  font-stretch: normal;
  font-style: normal;
  line-height: 2.5;
  letter-spacing: -0.48px;
  text-align: right;
  color: #585858;
  border: unset !important;
  padding: 0 15px;
}

.custom-label {
  position: relative;
}

label {
  font-size: 16px;
  font-weight: normal;
  font-stretch: normal;
  font-style: normal;
  line-height: normal;
  letter-spacing: normal;
  text-align: right;
  color: #000;
}

button {
  color: white;
  border-radius: 5px;
  padding: 0 30px;
  margin: auto;
  height: 40px;
  line-height: 10px;
  border: 0;
  transition: all 0.2s ease;
}

.pricing-form-box-body {
  padding: 22px 0;
}

.pricing-form-box {
  width: 100%;
  direction: rtl;
  height: max-content;
  padding: 0 10px;
}

#alert {
  z-index: 50;
  border-radius: 5px;
  display: -webkit-box;
  display: -moz-box;
  display: -ms-flexbox;
  display: -webkit-flex;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: white;
  margin: auto;
  min-height: max-content;
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}
</style>
