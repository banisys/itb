<template>
  <div class="custom-actions">

    <button :class="['btn float-right ml-1', appendParams.date === '' ? 'btn-primary' : 'btn-outline-primary']"
            @click.prevent="filterDate('')">
      همه
    </button>
    <button :class="['btn float-right ml-1', appendParams.date === 'lm' ? 'btn-primary' : 'btn-outline-primary']"
            @click.prevent="filterDate('lm')">
      ماه گذشته
    </button>
    <button :class="['btn float-right ml-1', appendParams.date === 'tm' ? 'btn-primary' : 'btn-outline-primary']"
            @click.prevent="filterDate('tm')">
      این ماه
    </button>
    <button :class="['btn float-right ml-1', appendParams.date === 'lw' ? 'btn-primary' : 'btn-outline-primary']"
            @click.prevent="filterDate('lw')">
      هفته گذشته
    </button>
    <button :class="['btn float-right ml-1', appendParams.date === 'tw' ? 'btn-primary' : 'btn-outline-primary']"
            @click.prevent="filterDate('tw')">
      این هفته
    </button>
    <button :class="['btn float-right ml-1', appendParams.date === 'y' ? 'btn-primary' : 'btn-outline-primary']"
            @click.prevent="filterDate('y')">
      دیروز
    </button>
    <button :class="['btn float-right ml-1', appendParams.date === 't' ? 'btn-primary' : 'btn-outline-primary']"
            @click.prevent="filterDate('t')">
      امروز
    </button>

    <my-list
        model="StoreRelation"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="[]"
        search
        table-class="table-responsive table-hover table-sm"
        :filters="filters"
        show-top-pagination
        detail-row-component="store-relation-detail-row"
        :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

      <template slot="expert" slot-scope="props">
        {{ props.rowData.admin.name }}
      </template>

      <template v-if="props.rowData.store" slot="store" slot-scope="props">
        <button @click.prevent="$root.viewStoreInCrm(props.rowData.store.seller.id)" class="btn btn-sm text-primary"
                title="مشاهده در CRM">
          <i class="fa fa fa-external-link"></i>
        </button>
        {{ props.rowData.store.seller.store_name }}
      </template>

      <template slot="date" slot-scope="props">
        {{ props.rowData.created_at }}
      </template>

      <template slot="text" slot-scope="props">
        {{ props.rowData.text }}
      </template>

    </my-list>
  </div>
</template>

<script>
import Vue from 'vue';

import StoreRelationDetailRow from './DetailRow';

Vue.component('store-relation-detail-row', StoreRelationDetailRow);

export default {
  components: {},
  name: 'admin-store-relation-list',
  data: function () {
    let self = this;

    return {
      show: false,
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        /*{
            name: '__checkbox',
            titleClass: 'text-center',
            dataClass: 'text-center',
            width: '1%',
        },*/
        {
          name: '__slot:expert',
          title: 'کارشناس فروش',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: '__slot:store',
          title: 'فروشگاه',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: '__slot:date',
          title: 'تاریخ',
          titleClass: 'text-center',
          dataClass: 'text-center en',
        },
        {
          name: '__slot:text',
          titleClass: 'text-center',
          title: '',
          dataClass: 'text-left',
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
      appendParams: {date: 't', admin_id: ''},
      filters: [
        {
          name: 'date',
          label: 'بازه زمانی',
          hide: true,
          options() {
            return [
              {text: 'امروز', value: 't'},
              {text: 'دیروز', value: 'y'},
              {text: 'این هفته', value: 'tw'},
              {text: 'هفته گذشته', value: 'lw'},
              {text: 'این ماه', value: 'tm'},
              {text: 'ماه گذشته', value: 'lm'},
              {text: 'همه', value: ''},
            ];
          }
        },
        {
          name: 'admin_id',
          label: 'کارشناس فروش',
          hide: self.$root.can('onlyown', 'Crm', self.user),
          options: function () {
            return self.allSalesExperts;
          }
        },
      ],
    };
  },
  props: {
    user: {
      type: Object,
      required: true
    },
    allSalesExperts: {
      type: Array,
      default() {
        return [];
      }
    },
  },
  computed: {
    apiUrl() {
      return this.$root.siteUrl + 'admin/store-relations';
    },
    table() {
      return this.$children[0] ? this.$children[0].$refs.vuetable : null;
    },
    list() {
      return this.$children[0];
    },
  },
  methods: {
    filterDate(d) {
      let self = this;

      self.appendParams.date = d;
      self.table.refresh();
    }
  },
  mounted() {
    let self = this;
    self.show = true;

    window.setInterval(function () {
      self.list.refresh(null, true);
    }, 5000);

    //window.S = this;
  }
}
</script>
<style scoped>
.loading-ajax {
  display: none;
}
</style>
