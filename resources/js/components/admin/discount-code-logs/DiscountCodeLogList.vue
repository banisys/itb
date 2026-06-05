<template>
  <div>
    <my-list
        :init-data="initData"
        id="discount-code-log-list"
        ref="DiscountCodeLog"
        model="DiscountCode"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="['view', 'delete']"
        search
        :per-pages="[10, 20, 50]"
        table-class="table-responsive table-sm table-hover"
        :filters="filters"
        detail-row-component="discount-code-log-detail-row"
    >
      <template slot="code" slot-scope="props">
        {{props.rowData.discount_code.code}}
      </template>
      <template slot="amount" slot-scope="props">
        {{ props.rowData.discount_code.amount.toLocaleString('fa-IR') }}

      </template>
      <template slot="type" slot-scope="props">
        {{ types.find(t => t.value === props.rowData.discount_code.type).text }}

      </template>
      <template slot="user" slot-scope="props">
        {{ props.rowData.user ? props.rowData.user.name : ''}}
      </template>
      <template slot="created_at" slot-scope="props">

        {{ getDate(props.rowData.created_at) }}
      </template>
      <div slot="top" v-if="loadingAjax" class="loading-ajax">...</div>
    </my-list>
  </div>
</template>

<script>
import Vue from 'vue';
import DiscountCodeLogDetailRow from "@/js/components/admin/discount-code-logs/DiscountCodeLogDetailRow.vue";
Vue.component('discount-code-log-detail-row', DiscountCodeLogDetailRow);
export default {
  components: {},
  name: "admin-discount-code-log-list",
  data: function() {
    let self = this;
    return {
      mounted: false,
      init: false,
      loadingAjax: false,
      types: [
        {value: 'a',text: 'ریالی'},
        {value: 'p',text: 'درصدی'},
      ],
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center num-fa',
          width: '1%',
        },
        {
          name: 'user_id',
          title: 'شناسه کاربر',
          sortField: 'user_id',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: '__slot:user',
          title: 'کاربر',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: '__slot:code',
          title: 'کد تخفیف',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: '__slot:amount',
          title: 'مقدار',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: '__slot:type',
          title: 'نوع (% - $)',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: '__slot:created_at',
          title: 'تاریخ استفاده',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: 'id',
          title: 'شناسه',
          sortField: 'id',
          titleClass: 'text-center',
          dataClass: 'text-center num-fa',
          width: '80px',
        },
      ],
      css: {
        table: {
          tableClass: 'table',
          ascendingIcon: 'fa fa-sort-asc',
          descendingIcon: 'fa fa-sort-desc'
        },
        pagination: {
          wrapperClass: 'pagination',
          activeClass: 'active',
          disabledClass: 'disabled',
          pageClass: 'page',
          linkClass: 'link',
          icons: {
            first: 'fa fa-angle-double-right',
            prev: 'fa fa-angle-right',
            next: 'fa fa-angle-left',
            last: 'fa fa-angle-double-left',
          },
        },
        icons: {
          first: 'glyphicon glyphicon-step-backward',
          prev: 'glyphicon glyphicon-chevron-left',
          next: 'glyphicon glyphicon-chevron-right',
          last: 'glyphicon glyphicon-step-forward',
        },
      },
      appendParams: {per_page: 10, q: '',status : ''},
      paginationData: null,
      selectedCount: 0,
      filters: [

      ],
    };
  },
  props: {
    'init-data': {
      type: Object,
    },
    'user': {
      type: Object,
      required: true
    }
  },
  methods : {
    getDate(date){
      return (new Date(date)).toLocaleDateString('fa-IR',{
        year: 'numeric',
        month: '2-digit',
        day:'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
      })
    },
    getVueTable() {
      if (this.$children[0] && this.$children[0].$refs) {
        return this.$children[0].$refs.vuetable;
      }

      return null;
    },
    can: function (action, model) {
      if (this.$children[0]) {
        return this.$children[0].can(action, model);
      }

      return false;
    },


  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/discount-code-logs';
    }
  },
}
</script>

<style scoped>

</style>
