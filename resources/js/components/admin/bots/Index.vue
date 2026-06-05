<template>
  <my-list
      :init-data="initData"
      model="Bot"
      :api-url="apiUrl"
      :fields="fields"
      :user="user"
      :append-params="appendParams"
      :default-custom-actions="['view', 'update', 'delete']"
      search
      table-class="table-responsive table-hover table-sm"
      :filters="filters"
      detail-row-component="bot-detail-row">

    <template slot="store" slot-scope="props">
      <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
        {{ props.rowData.user.seller.store_name }}
      </a>
      <slot v-else>{{ props.rowData.user.seller.store_name }}</slot>
      <a v-if="props.rowData.user.seller.link" :href="props.rowData.user.seller.link" target="_blank"><i
          class="fa fa-external-link"></i></a>
    </template>

    <template slot="created_at" slot-scope="props">
      <span class="en" :title="props.rowData.created_at.substr(11)">{{ props.rowData.created_at.substr(0, 10) }}</span>
    </template>

    <template slot="website" slot-scope="props">
      <a v-if="props.rowData.user.seller.website" :href="props.rowData.user.seller.website" target="_blank"
         rel="nofollow noopener noreferrer">
        {{ props.rowData.user.seller.website }} <i class="fa fa-external-link"></i>
      </a>
    </template>

    <template slot="plugin" slot-scope="props">
      <a v-if="props.rowData.user.seller.website"
         :href="props.rowData.user.seller.website + '/wp-content/plugins/itbazar-products-exporter/readme.txt'" target="_blank"
         rel="nofollow noopener noreferrer">
        <i class="fa fa-external-link"></i>
      </a>
    </template>

    <template slot="cms" slot-scope="props">
      <span :title="cmses[props.rowData.cms]['title']">
          <i :class="cmses[props.rowData.cms]['icon']"></i>
      </span>
    </template>

    <template slot="status" slot-scope="props">
      <span :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']"
            :title="statuses[props.rowData.status]['title']">
          <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
      </span>
    </template>

    <template slot="active" slot-scope="props">
            <span :class="'custom-actions btn btn-sm disabled ' + actives[props.rowData.active]['color']"
                  :title="actives[props.rowData.active]['title']">
                <i :class="'fa ' + actives[props.rowData.active]['icon']"></i>
            </span>
    </template>

    <template slot="custom-actions" class="custom-actions" slot-scope="props">
      <button v-if="can('_list', 'Price')" class="btn btn-sm btn-primary" title="قیمت محصولات"
              @click.prevent="viewPrices(props.rowData, props.rowIndex)">
        <i class="fa fa-cubes"></i></button>
    </template>

  </my-list>
</template>

<script>
import Vue from 'vue';

import BotDetailRow from './DetailRow';

Vue.component('bot-detail-row', BotDetailRow);

export default {
  components: {},
  data: function () {
    let self = this;

    return {
      statuses: {
        'p': {color: 'btn-warning', icon: 'fa-clock-o', title: 'منتظر تایید'},
        'a': {color: 'btn-success', icon: 'fa-check-circle', title: 'تایید شده'},
        'r': {color: 'btn-danger', icon: 'fa-times-circle', title: 'رد شده'},
      },
      actives: {
        '1': {color: 'btn-success', icon: 'fa-check-circle', title: 'فعال'},
        '0': {color: 'btn-danger', icon: 'fa-times-circle', title: 'غیر فعال'},
      },
      cmses: {
        'wordpress': {color: 'btn-dark', icon: 'fa fa-wordpress fa-lg', title: 'وردپرس'},
        'other': {color: 'btn-secondary', icon: 'fa fa-question fa-lg', title: 'سایر'},
        'opencart': {color: 'btn-dark', icon: 'fa fa-opencart fa-lg', title: 'اوپن کارت'},
        'prestashop': {color: 'btn-dark', icon: 'fa fa-linux fa-lg', title: 'پرستا شاپ'},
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
          name: '__checkbox',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:store',
          title: 'فروشگاه',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: 'user.name',
          title: 'فروشنده',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:created_at',
          title: 'تاریخ',
          titleClass: 'text-left',
          sortField: 'created_at',
          dataClass: 'text-center nowrap',
        },
        {
          name: 'currency',
          title: 'واحد پول',
          sortField: 'currency',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
          callback: function (val) {
            switch (val) {
              case 'r':
                return 'ریال';
              case 't':
                return 'تومان';
              default:
                return '';
            }
          }
        },
        {
          name: 'period',
          title: 'دوره زمانی',
          sortField: 'period',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:website',
          title: 'وب سایت',
          titleClass: 'text-left nowrap',
          dataClass: 'text-right en',
        },
        {
          name: 'selector',
          title: 'سلکتور قیمت',
          sortField: 'selector',
          titleClass: 'text-left',
          dataClass: 'text-center en',
        },
        {
          name: '__slot:plugin',
          title: 'پلاگین',
          sortField: 'plugin',
          titleClass: 'text-left',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:cms',
          title: 'CMS',
          sortField: 'cms',
          titleClass: 'text-left',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:status',
          title: 'تایید ربات',
          sortField: 'status',
          titleClass: 'text-left',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:active',
          title: 'وضعیت عملیاتی',
          sortField: 'active',
          titleClass: 'text-left',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-left',
          dataClass: 'text-center nowrap',
          width: '1%',
        },
        {
          name: 'id',
          title: 'شناسه',
          sortField: 'id',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '80px',
        },
      ],
      appendParams: {status: '', currency: '', user_id: '', active: '', cms: ''},
      filters: [
        {
          name: 'status',
          label: 'وضعیت تایید ربات',
          options: function () {
            return [
              {text: 'منتظر تایید', value: 'p'},
              {text: 'تایید شده', value: 'a'},
              {text: 'رد شده', value: 'r'},
            ];
          }
        },
        {
          name: 'active',
          label: 'وضعیت عملیاتی',
          options: function () {
            return [
              {text: 'فعال', value: '1'},
              {text: 'غیر فعال', value: '0'},
            ];
          }
        },
        {
          name: 'currency',
          label: 'همه واحد های پول',
          options: function () {
            return [
              {text: 'ریال', value: 'r'},
              {text: 'تومان', value: 't'},
            ];
          }
        },
        {
          name: 'cms',
          label: 'CMS',
          options: function () {
            return [
              {text: 'وردپرس', value: 'wordpress'},
              {text: 'اوپن کارت', value: 'opencart'},
              {text: 'پرستا شاپ', value: 'prestashop'},
              {text: 'سایر', value: 'other'},
            ];
          }
        },
      ],
    }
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
    can: function (action, model) {
      return this.$children[0].can(action, model);
    },
    viewPrices: function (data, index) {
      let self = this;
      let key = 'admin/prices';

      let state = {
        'appendParams': {'user_id': data.user_id},
        'currentPage': 1,
        'sortOrder': [],
      };

      localStorage.setItem(self.$root.siteUrl + key, JSON.stringify(state));

      window.location = self.$root.siteUrl + key;
    },
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/bots';
    },
  },
  created: function () {
    console.log(this.user);
  }
}
</script>
