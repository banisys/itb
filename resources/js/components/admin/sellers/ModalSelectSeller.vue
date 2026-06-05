<template>
  <div class="input-group">
    <div class="input-group-prepend">
      <button
          @click="handleButtonClick"
          class="btn btn-primary" :disabled="enable === true ? false : selected !== null" type="button"
          data-toggle="modal">
        {{ buttonCaption }}
      </button>
    </div>
    <input :value="itemSelected ? itemSelected.store_name : ''" :title="itemSelected ? itemSelected.store_name : ''"
           type="text" disabled="disabled" :class="['form-control', cssClass]"
           :placeholder="placeholder"/>
    <input type="hidden" name="user_id" :value="itemSelected ? itemSelected.user_id : ''"/>


    <template v-if="!bModal">
      <div class="modal fade" :id="'selectSellerModal' + modalKey" tabindex="-1" role="dialog"
           :aria-labelledby="'selectSellerModalLabel' + modalKey"
           aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" :id="'selectSellerModalLabel' + modalKey">جستجو و انتخاب فروشگاه</h5>
              <button type="button" class="close" aria-label="Close"
                      @click="modalClose">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <sellers-list
                  @select-item="selectItem"
                  :user="user"
              />
            </div>
          </div>
        </div>
      </div>
    </template>
    <template v-else>
      <b-modal
          ref="selectSellersBModal"
          ok-disabled
          id="select-sellers-b-modal"
          hide-footer
          size="lg"
      >
        <template #modal-title>
          انتخاب فروشگاه
        </template>
        <sellers-list
            @select-item="selectItem"
            :user="user"
        />
      </b-modal>
    </template>
  </div>
</template>

<script>
import Vue from 'vue';

import ModalSellerDetailRow from './components/ModalDetailRow';

Vue.component('modal-seller-detail-row', ModalSellerDetailRow);
import SellersList from './components/SellersList'
import {BModal} from 'bootstrap-vue'

export default {
  components: {SellersList, BModal},
  data: function () {
    let self = this;

    return {
      itemSelected: null,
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
  methods: {
    handleButtonClick() {
      if (this.bModal) {
        this.$refs.selectSellersBModal.show();
      } else {
        $(`#selectSellerModal${this.modalKey}`).modal('show');
      }
    },
    selectItem(data, index) {
      this.itemSelected = data
      if (this.bModal) {
        this.$refs.selectSellersBModal.hide()
      } else {
        this.modalClose()
      }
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
