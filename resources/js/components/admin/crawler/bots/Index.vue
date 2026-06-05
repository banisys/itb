<template>
  <div>
    <detail-editor
        ref="detailEditor"
        :user="user"
        @done="() => {$refs.myList.refresh}"
    />
    <my-list
        api-url="/api/v1/crawler/bots"
        :fields="fields"
        table-class="table-responsive table-sm table-hover"
        detail-row-component="bot-detail-row"
        :api-token="apiToken"
        :default-custom-actions="['view']"
        :user="user"
        model="CrawlerBot"
        ref="myList"
        :show-params-bar="false"
        :per-pages="[{text:'نمایش تا 10 نتیجه',value:10},{text:'نمایش تا 30 نتیجه',value:30},{text:'نمایش تا 90 نتیجه',value:90},{text:'نمایش تا 270 نتیجه',value:270}]"
        :sorting-options="options"
        :append-params="appendParams"
    >
      <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">
        <div class="row">
          <div class="col-sm-6 mt-2 mb-2">
            <div class="d-flex justify-content-between align-items-center w-100">
              <input v-on:keyup.enter="onSearch" v-model="appendParams.q" type="text" style="min-height: 45px"
                     class="form-control w-100"
                     placeholder="جستجو">
              <button @click="onSearch" class="btn btn-primary m-0 mr-2">
                <span class="fa fa-search"></span>
              </button>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-6 mt-2 mb-1">
            <my-select
                :disabled-title="'سلکت غیر فعال است!'"
                :vSelectData="reformatVSelectData('فیلتر وضعیت ربات',filters.statuses)"
                @change="v => onFilter(v,{name:'status'})"
            />
          </div>
          <div class="col-sm-6 mt-2 mb-1">
            <my-select
                :disabled-title="'سلکت غیر فعال است!'"
                :vSelectData="reformatVSelectData('فیلتر مرحله',filters.stages)"
                @change="v => onFilter(v,{name:'stage'})"
            />
          </div>
        </div>
      </template>
      <template slot="stage" slot-scope="props">
        <span :class="'custom-actions btn btn-sm disabled ' + stages[props.rowData.stage]['color']"
              :title="stages[props.rowData.stage]['title']">
          <i :class="'fa ' + stages[props.rowData.stage]['icon']"></i>
        </span>
      </template>
      <template slot="status" slot-scope="props">
        <span :class="'custom-actions btn btn-sm disabled ' + status[props.rowData.status]['color']"
              :title="status[props.rowData.status]['title']">
          <i :class="'fa ' + status[props.rowData.status]['icon']"></i>
        </span>
      </template>
      <template slot="custom-actions" class="custom-actions" slot-scope="props">
        <a :href="`/admin/crawler/categories/${props.rowData.id}`" target="_blank" class="btn btn-sm btn-info">
          دسته ها
        </a>
        <a class="btn btn-sm btn-success" title="ویرایش" @click="$refs.detailEditor.onEdit(props.rowData)">
          <i class="fa fa-pencil"></i>
        </a>
        <a class="btn btn-sm btn-danger" title="حذف" @click="$refs.detailEditor.onDelete(props.rowData.id)">
          <i class="fa fa-trash"></i>
        </a>
      </template>
    </my-list>
  </div>
</template>

<script>
import Vue from 'vue'
import BotDetailRow from './components/DetailRow'
Vue.component('bot-detail-row', BotDetailRow)
import myList from "../../../../components/common/myList";
import ModalSelectSeller from "./../../sellers/ModalSelectSeller"
import mySelect from "../../../../components/common/mySelect";
import {BModal} from 'bootstrap-vue'
import DetailEditor from "./components/DetailEditor";
export default {
  components: {
    DetailEditor,
    BModal,
    mySelect,
    myList,
    ModalSelectSeller
  },
  data: () => ({
    filters: {
      statuses: [
        {
          name: 'فعال',
          value: 'active',
        },
        {
          name: 'غیرفعال',
          value: 'inactive',
        },
      ],
      stages: [
        {
          name: 'فعال',
          value: 'stopped',
        },
        {
          name: 'درحال انجام',
          value: 'in_progress',
        },
        {
          name: 'غیرفعال',
          value: 'finished',
        },
      ],
    },
    appendParams: {
      q: '', per_page: 10
    },
    options: [
      {
        value: 'id|desc',
        text: ' شناسه ' + '<span class="fa fa-arrow-down"></span>',
        sortingOrder: {"sortField": "id", "direction": "desc", "field": "id"}
      },
      {
        value: 'id|asc',
        text: ' شناسه ' + '<span class="fa fa-arrow-up"></span>',
        sortingOrder: {"sortField": "id", "direction": "asc", "field": "id"}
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
        sortField: 'id',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: 'seller.store_name',
        title: 'فروشگاه',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
      },
      {
        name: 'seller.user.name',
        title: 'فروشنده',
        titleClass: 'text-center nowrap',
        dataClass: 'text-center',
      },
      {
        name: '__slot:stage',
        title: 'مرحله',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
      {
        name: '__slot:status',
        title: 'وضعیت',
        titleClass: 'text-center',
        dataClass: 'text-center',

      },
      {
        name: 'created_at',
        title: 'تاریخ ساخت',
        titleClass: 'text-center',
        dataClass: 'text-center',
        width: '200px',
      },
      {
        name: 'updated_at',
        title: 'تاریخ ویرایش',
        titleClass: 'text-center',
        dataClass: 'text-center',
        width: '200px',
      },
      {
        name: '__slot:custom-actions',
        title: 'عملیات',
        titleClass: 'text-center',
        dataClass: 'text-center nowrap',
        width: '1%',
      },
    ],
    stages: {
      'stopped': {color: 'btn-danger', icon: 'fa-times-circle', title: 'متوقف شده'},
      'in_progress': {color: 'btn-warning', icon: 'fa-clock-o', title: 'در حال انجام'},
      'finished': {color: 'btn-success', icon: 'fa-check-circle', title: 'تمام شده'},
    },
    status: {
      'inactive': {color: 'btn-danger', icon: 'fa-times-circle', title: 'غیر فعال'},
      'active': {color: 'btn-success', icon: 'fa-check-circle', title: 'فعال'},
    },
    selectedBotId: null
  }),
  props: ['user'],
  methods: {
    reformatVSelectData(placeholder, data, type, clearable) {
      const vSelectData = {
        placeholder: '',
        clearable: clearable,
        multiple: type,
        searchable: false,
        showWithPlaceholder: true,
        components: {
          mySelect,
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
    can(action, model) {
      return this.$root.can(action, model, this.user);
    },
  },
  computed: {
    apiToken() {
      return this.$root.getCookies().token
    }
  },
}
</script>

<style lang="scss" scoped>
label {
  font-weight: bold;
}
</style>
<style>
.modal-backdrop {
  opacity: 0.5;
}
.vuetable-empty-result{
  text-align: center!important;
}
</style>