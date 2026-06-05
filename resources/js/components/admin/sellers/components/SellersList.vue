<template>
  <my-list
      :user="user"
      :init-data="initData"
      model="Seller"
      :api-url="apiUrl"
      :fields="fields"
      :append-params="appendParams"
      :default-custom-actions="['view']"
      search
      :filters="filters"
      detail-row-component="modal-seller-detail-row"
  >

    <template slot="custom-actions" class="custom-actions" slot-scope="props">
      <button class="btn btn-sm btn-primary" :data-dismiss="[closeOnSelect ? 'modal' : '']"
              @click.prevent="selectItem(props.rowData, props.rowIndex)">
        <i class="fa fa-plus"></i> انتخاب
      </button>
    </template>
  </my-list>
</template>

<script>
import Vue from 'vue';

import ModalSellerDetailRow from './ModalDetailRow';

Vue.component('modal-seller-detail-row', ModalSellerDetailRow);

export default {
  components: {},
  data: function () {
    let self = this;

    return {
      itemSelected: null,
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: 'store_name',
          title: 'فروشگاه',
          sortField: 'store_name',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: 'user.name',
          title: 'فروشنده',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: 'manager_name',
          title: 'مدیر',
          sortField: 'manager_name',
          titleClass: 'text-center',
          dataClass: 'text-center',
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
      appendParams: {
        state_id: '',
        city_id: ''
      },
    };
  },
  props: {
    bModal: {
      type: Boolean,
      default() {
        return false
      }
    },
    modalKey: {
      type: String,
      default() {
        return '-select-seller'
      }
    },
    'init-data': {
      type: Object,
    },
    'user': {
      type: Object,
      required: true,
    },
    'selected': {
      type: Object,
      default() {
        return null;
      }
    },
    'button-caption': {
      type: String,
      default() {
        return 'انتخاب';
      }
    },
    'placeholder': {
      type: String,
      default() {
        return 'فروشگاه را انتخاب کنید!';
      }
    },
    'enable': {
      type: Boolean,
      default() {
        return false;
      }
    },
    'closeOnSelect': {
      type: Boolean,
      default() {
        return false;
      }
    },
    cssClass: {
      type: String,
      default() {
        return '';
      }
    },
    'allStates': {
      type: Array,
      default() {
        return [];
      }
    },
    'allCities': {
      type: Array,
      default() {
        return [];
      }
    },
  },
  watch: {
    itemSelected: {
      handler() {
        this.$emit('change', this.itemSelected.user_id, this.itemSelected);
      }
    }
  },
  computed: {
    filters() {
      return [
        {
          name: 'state_id',
          label: 'استان',
          options: () => {
            return this.allStates;
          },
          relations: [
            {
              name: 'city_id',
              label: 'شهر',
              options: () => {
                return this.allCities.filter((el) => {
                  if (el.state_id === this.appendParams['state_id']) return el;
                });
              }
            },
          ],
        },
      ];
    },
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/sellers';
    },
  },
  methods: {
    selectItem: function (data, index) {
      this.$emit('select-item', data, index);
    },
    modalClose() {
      $(`#selectSellerModal${this.modalKey}`).modal('hide')
    }
  },
  mounted: function () {
    //this.readSelected();
  }
}
</script>
