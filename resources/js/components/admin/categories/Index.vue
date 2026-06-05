<template>
  <my-list
      :init-data="initData"
      model="Category"
      :api-url="apiUrl"
      :fields="fields"
      :user="user"
      :append-params="appendParams"
      :default-custom-actions="['view', 'update', 'delete']"
      search
      :filters="filters"
      detail-row-component="category-detail-row">

    <template slot="image" slot-scope="props">
      <img v-if="props.rowData.image" :src="props.rowData.image.url['icon']" class="icon-image"/>
    </template>

    <template slot="name" slot-scope="props">
      <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
        {{ props.rowData.name }}
      </a>
      <template v-else>{{ props.rowData.name }}</template>
    </template>

    <template slot="name" slot-scope="props">
      <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
        {{ props.rowData.name }}
      </a>
      <template v-else>{{ props.rowData.name }}</template>
    </template>

    <template slot="showing_group_base_filters" slot-scope="props">
      <template v-if="props.rowData.showing_group_base_filters">
        <span class="fa fa-check text-success"></span>
      </template>
      <template v-else>
        <span class="fa fa-close text-danger"></span>
      </template>
    </template>

    <template slot="children_count" slot-scope="props">
      <a v-if="can('_list')" href="#"
         :class="'custom-actions btn btn-sm btn-secondary'"
         @click.prevent="viewChildren(props.rowData, props.rowIndex)">
        {{ props.rowData.children_count }}
      </a>
      <template v-else>
        {{ props.rowData.children_count }}
      </template>
    </template>

    <template slot="publish" slot-scope="props">
      <a v-if="can('status')" href="#"
         :class="'custom-actions btn btn-sm ' + statuses[props.rowData.status]['color']"
         @click.prevent="publishItem(props.rowData, props.rowIndex)">
        <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
      </a>
      <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
                    <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
                </span>
    </template>

  </my-list>
</template>

<script>
import Vue from 'vue';

import CategoryDetailRow from './DetailRow';

Vue.component('category-detail-row', CategoryDetailRow);

export default {
  components: {},
  data: function () {
    let self = this;

    return {
      statuses: {
        'p': {color: 'btn-success', icon: 'fa-check-circle'},
        'u': {color: 'btn-danger', icon: 'fa-times-circle'},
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
          name: '__slot:image',
          title: '',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:name',
          title: 'نام دسته بندی',
          sortField: 'name',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: 'page_title',
          title: 'عنوان صفحه',
          sortField: 'page_title',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: '__slot:showing_group_base_filters',
          title: 'سیستم جدید اتریبیوت',
          sortField: 'showing_group_base_filters',
          titleClass: 'text-left nowrap text-center',
          dataClass: 'text-center',
        },
        {
          name: 'ordering',
          title: 'ترتیب',
          sortField: 'ordering',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
          width: '80px',
        },
        {
          name: '__slot:children_count',
          title: 'زیر دسته ها',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center nowrap',
          sortField: 'children_count',
          width: '100px',
        },
        {
          name: '__slot:publish',
          title: 'انتشار',
          titleClass: 'text-left nowrap',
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
      appendParams: {parent_id: '', status: ''},
      filters: [
        {
          name: 'status',
          label: 'وضعیت انتشار',
          options: function () {
            return [{text: 'منتشر شده', value: 'p'}, {text: 'منتشر نشده', value: 'u'}];
          }
        },
        {
          name: 'parent_id',
          label: 'همه دسته ها',
          disabled: true,
          options: function () {
            return self.allparents;
          }
        },
      ],
    };
  },
  props: {
    initData: {
      type: Object,
    },
    user: {
      type: Object,
      required: true
    },
    allparents: {
      type: Array,
      default() {
        return [];
      }
    },
  },
  methods: {
    can: function (action, model) {
      return this.$children[0].can(action, model);
    },
    publishItem: function (data, index) {
      return this.$children[0].publishItem(data, index);
    },
    viewChildren: function (data, index) {
      let self = this;

      self.appendParams.parent_id = data.id;

      self.$children[0].setState();
      self.$children[0].getState();
    },
  },
  computed: {
    apiUrl: function () {
      //window.TEST = this;
      return this.$root.siteUrl + 'admin/categories';
    },
  },
  mounted() {


  }
}
</script>
