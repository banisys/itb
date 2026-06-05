<template>
  <div>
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
        :filters="filters"
        :sort-order="[{sortField: 'id', direction: 'desc', field: 'id'}]"
        detail-row-component="prices-list-detail-row"
        :sorting-options="options"
    >
      <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">
        <div class="row">
          <div class="mt-3 col-xx-8 col-md-6 col-tm-12">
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
          <div class="mt-3 col-xx-4 col-md-6 col-tm-12">
            <my-select
                :vSelectData="reformatVSelectData('انتخاب ارسال کننده',groups)"
                :value="appendParams.group"
                @change="v => onSelect(v)"
            />
          </div>
        </div>
      </template>

      <template slot="message" slot-scope="props">
        <div class="d-flex flex-column">
          <div class="w-100 details-msg mobile-txt txt-bold d-flex">
            <div class="mobile-audience-name">
              {{ props.rowData.audience_name }}
              <div class="date-box" dir="ltr">
                {{ props.rowData.updated_at }}
              </div>
            </div>
            <div class="mobile-remove-btn">
              <div @click="onRemove(props.rowData.id)" class="btn-box red-color m-auto remove-el" title="حذف" v-wave>
                <i class="it it-trash-icon remove-el"></i>
              </div>
            </div>
          </div>
          <div class="w-100 details-msg mobile-txt position-relative ex-details-msg">
            <span class="position-absolute">
               {{ props.rowData.subject }}
            </span>
          </div>
          <div class="w-100 details-msg mobile-txt position-relative ex-details-msg">
            <span class="position-absolute">
               {{ props.rowData.last_text }}
            </span>
          </div>
        </div>
      </template>

      <template slot="custom-actions" slot-scope="props">
        <!--            <arrow-button-->
        <!--                :current-data-id="props.rowData.id"-->
        <!--                @clicked="onRowData(props.rowData)"></arrow-button>-->
      </template>

      <template slot="subject" slot-scope="props">
        <div class="position-relative w-100 dot-box">
          <span class="position-absolute">{{ props.rowData.subject }}</span>
        </div>
      </template>
      <template slot="last_text" slot-scope="props">
        <div class="position-relative w-100 dot-box">
          <span class="position-absolute">{{ props.rowData.last_text }}</span>
        </div>
      </template>


      <template slot="audience_type" slot-scope="props">
        <template v-if="props.rowData.audience_type === 'seller'">
          فروشنده
        </template>
        <template v-else>
          کاربر عادی
        </template>
      </template>
      <template slot="updated_at" slot-scope="props">
        <span dir="ltr">
          {{ props.rowData.updated_at }}
        </span>
      </template>
      <template slot="action" slot-scope="props">
        <div @click="onRemove(props.rowData.id)" class="btn-box red-color m-auto remove-el" title="حذف" v-wave>
          <i class="it it-trash-icon remove-el"></i>
        </div>
      </template>
    </my-list>
  </div>
</template>

<script>
import myList from '../components/myList'
import mySelect from "../../../common/mySelect";
import messagingBox from "../views/messagingBox";
import axios from "axios";
// import arrowButton from "./arrowButton";
export default {
  name: 'generalMessages',
  components: {
    myList,
    mySelect,
    messagingBox,
    // arrowButton
  },
  data: function () {
    let self = this;
    return {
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
        {text: 'کاربر عادی', value: 'user'},
        {text: 'فروشنده', value: 'seller'},
      ],
      appendParams: {
        per_page: 10,
        group: null,
        type: 'general',
      },
      /*****************/
      pricing_infos: [],
      desktop: '',
      apiToken: localStorage.getItem('token'),

      loadingAjax: false,
      statuses: {
        'p': {color: 'green-color', icon: 'it-check_circle_outline', title: 'فعال'},
        'u': {color: 'red-color', icon: ' it-cancel1', title: 'غیر فعال'},
        's': {color: 'yellow-color', icon: 'it-remove_circle_outline', title: 'معلق'},
      },
      filters: [
        {
          name: 'status',
          label: 'وضعیت انتشار',
          disabledTitle: 'نتیجه ای پیدا نشد!',
          options: function () {
            return [
              {text: 'فعال', value: 'p'},
              {text: 'غیر فعال', value: 'u'},
              {text: 'معلق', value: 's'},
            ];
          }
        },
        {
          name: 'bot_status',
          label: 'وضعیت ربات',
          disabledTitle: 'نتیجه ای پیدا نشد!',
          options: function () {
            return [
              {text: 'تایید شده', value: 'a'},
              {text: 'منتظر بررسی', value: 'p'},
              {text: 'رد شده', value: 'r'},
            ];
          }
        },
        {
          name: 'parent_category_id',
          label: 'دسته بندی',
          disabledTitle: 'نتیجه ای پیدا نشد!',
          options: function () {
            return self.currentFilters.categories;
          },
          relations: [
            {
              name: 'category_id',
              label: 'زیر دسته',
              disabledTitle: 'ابتدا دسته بندی را انتخاب کنید!',
              options: function () {
                return self.currentFilters.subcategories.filter(function (el) {
                  if (el.parent_id === self.appendParams['parent_category_id']) return el;
                });
              }
            },
            {
              name: 'brand_id',
              label: 'برند',
              disabledTitle: 'ابتدا زیر دسته را انتخاب کنید!',
              options: function () {
                let category_id = self.appendParams['category_id'];
                return self.currentFilters.brands.filter(function (el) {
                  if (el.category_id === category_id) return el;
                });
              }
            }
          ],
        },
        {
          name: 'num_violations',
          label: 'وضعیت تخلف',
          disabledTitle: 'نتیجه ای پیدا نشد!',
          options: function () {
            return [
              {text: 'بدون تخلف', value: '0'},
              {text: 'یک بار', value: '1'},
              {text: 'دو بار', value: '2'},
              {text: 'سه بار', value: '3'},
              {text: 'چهار بار', value: '4'},
            ];
          }
        },
        {
          name: 'last_updated_by',
          label: 'بروزرسانی توسط',
          disabledTitle: 'نتیجه ای پیدا نشد!',
          options: function () {
            return [
              {text: 'ربات', value: 'BOT'},
              {text: 'کاربر', value: 'MAN'},
            ];
          }
        },
      ],
    };
  },
  computed: {
    fields: function () {
      if (this.desktop) {
        return [
          {
            name: 'audience_name',
            title: 'مخاطب',
            titleClass: 'text-center title-box border-0  p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          {
            name: '__slot:subject',
            title: 'موضوع',
            titleClass: 'text-center title-box border-0  p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
            width: '20%'
          },
          {
            name: '__slot:last_text',
            title: 'آخرین پیام چت',
            titleClass: 'text-center title-box border-0  p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
            width: '20%'
          },
          {
            name: '__slot:audience_type',
            title: 'نوع مخاطب',
            titleClass: 'text-center title-box border-0 text-nowrap p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          {
            name: '__slot:updated_at',
            title: 'زمان ارسال',
            titleClass: 'text-center title-box border-0 text-nowrap p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          {
            name: '__slot:action',
            title: 'عملیات',
            titleClass: 'text-center title-box border-0 text-nowrap p-3 position-relative',
            dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
          },
        ];
      } else {
        return [
          // {
          //   name: 'audience_name',
          //   title: 'مخاطب',
          //   titleClass: 'text-left title-box border-0  p-3 position-relative',
          //   dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
          // },
          {
            name: '__slot:message',
            title: 'پیام',
            titleClass: 'text-left title-box border-0  p-3 position-relative d-none',
            dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
          },
          /*
        {
          name: '__slot:last_text',
          title: 'آخرین پیام چت',
          titleClass: 'text-left title-box border-0  p-3 position-relative',
          dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
        },
        {
          name: '__slot:audience_type',
          title: 'نوع مخاطب',
          titleClass: 'text-center title-box border-0 text-nowrap p-3 position-relative',
          dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
        },
        {
          name: '__slot:updated_at',
          title: 'زمان ارسال',
          titleClass: 'text-center title-box border-0 text-nowrap p-3 position-relative',
          dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
        },
          */
        ];
      }
    },
    apiUrl: function () {
      return this.$store.state.siteUrl + 'api/seller-dashboard/messages/' + 'general';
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
      return data.status === 'r' ? 'read-tr' : 'unread-tr'
    },
    onMessage(id) {
      this.$router.push('/seller/messaging/' + id);
    },
    /***************/
    onSelect(v) {
      this.appendParams.group = v;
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
    this.desktop = this.$root.$data.desktop;
  },
}
</script>

<style lang="scss" scoped>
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
  width: calc(100% - 45px);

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

.last_text {
  max-width: 100px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.unread {
  font-weight: bold;
}
</style>
<style lang="scss">
.txt-bold {
  font-weight: bold;
}

.read-tr {
  background-color: aliceblue;
}

@media (min-width: 1200px) {
  .unread-tr {
    font-weight: bold;
  }
}


//XX => min-width: 1500px
//                     EL => (min-width: 1300px) and (max-width: 1499px)
//XL => (min-width: 1200px) and (max-width: 1299px)
//LG => (min-width: 992px) and (max-width: 1199px)
//MD => (min-width: 768px) and (max-width: 991px)
//SM => (min-width: 576px) and (max-width: 767px)
//TM => (min-width: 360px) and (max-width: 575px)
//XS => (max-width: 359px)‏


table {
  tbody {
    tr {
      cursor: pointer;
      transition: all 1s ease;

      &:hover {
        background-color: #eeeeee;
      }
    }
  }
}
</style>
