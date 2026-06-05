<template>
  <div class="products-list w-100">
    <my-list
        :readyData="readyData"
        ref="myList"
        model="product"
        :fields="fields"
        search
        table-class="table-responsive table-sm table-hover"
        :show-params-bar="false"
        :show-sorting="false"
        :api-mode="false"
        @row-clicked="onRowClicked"
        :rowClass="rowClass"
    >
      <template
          slot="product_image"
          slot-scope="props"
      >
        <img :src="props.rowData.image ? props.rowData.image.url['icon_webp'] : ''"
             :alt="props.rowData.image ? (props.rowData.image.alt ? props.rowData.image.alt : props.rowData.name) : ''"
             :title="props.rowData.image ? (props.rowData.title ? props.rowData.image.title : props.rowData.title) : ''"
             class="thumb">
      </template>
      <template slot="product_name" slot-scope="props">
        {{ props.rowData.name }}
      </template>
      <div slot="amount" slot-scope="props">
        <template v-if="props.rowData.amount">
          {{ props.rowData.amount.toLocaleString() }}
          <span class="text-secondary h6 small">تومان</span>
        </template>
        <template v-else>
          ناموجود
        </template>
      </div>
      <template slot="custom_actions" slot-scope="props">
        <button v-if="props.rowData.variable_group"
                class="btn btn-sm btn-primary">
          <span class="fa fa-edit"></span>
        </button>
        <button v-else
                class="btn btn-sm btn-success">
          <span class="fa fa-plus"></span>
        </button>
      </template>
    </my-list>
  </div>
</template>

<script>
import myList from "../../../../spa/seller/components/myList";

export default {
  name: 'productsList',
  components: {
    myList,
  },
  data: function () {
    let self = this;
    return {
      loadingAjax: false,
    };
  },
  props: {
    readyData: {
      type: [Array, Object],
      default: null
    },
  },
  methods: {
    rowClass(data) {
      let el_class = 'cursor-pointer row-hover';
      if (data.variable_group) {
        return el_class + ' ' + 'colored-row';
      } else {
        return el_class;
      }
    },
    onRowClicked(data, index) {
      this.$emit('onRowClicked', data)
    },
    selected() {
      let ids = this.$refs.myList.$refs.vuetable.selectedTo;
      if (ids.length === 0) {
        this.$swal({
          title: 'خطا!',
          text: 'ابتدا، یک یا چند قیمت را انتخاب کنید.',
            icon: 'error',
          showCancelButton: false,
          confirmButtonText: 'متوجه شدم!',
        });
        return false;
      } else {
        let found = null;
        let items = [];
        ids.forEach((id) => {
          found = this.$refs.myList.$refs.vuetable.tableData.find((el) => {
            if (el.id === id) return el;
          });
          if (found) {
            items.push({id: found.id, name: found.name, image: found.image});
          }
        });
        return items;
      }
    },

  },
  computed: {
    fields: function () {
      return [
        {
          name: '__slot:product_image',
          width: '50px',
          title: 'کالا',
          titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
          dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
        },
        {
          name: '__slot:product_name',
          title: '',
          titleClass: 'text-left title-box border-0 text-nowrap p-3  position-relative',
          dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
        },
        {
          name: '__slot:custom_actions',
          width: '100px',
          title: 'عملیات',
          titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
          dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
        },
      ];
    },
  },
  watch: {},
  mounted() {
    console.log(this.readyData)
  },
}
</script>

<style>
.row-hover:hover {
  background-color: #f1f1f1;
}
/**---------------------check!--------------------**/
.form-select .vs__dropdown-menu {
  z-index: 1000;
  position: absolute;
  max-height: 150px !important;
}

.colored-row {
  background-color: #f8f8f8;
}
</style>

<style lang="scss" scoped>
.filters-container {
  //margin-bottom: 40px;
  margin-bottom: 30px;
}

.filters-btn-container {
  margin: 0;
  left: 0;
  right: 0;
  position: absolute;
  bottom: 0;
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: white;
  padding-top: 10px;
  padding-bottom: 10px;
  //box-shadow: 0 -1px 2px 0 rgba(0, 0, 0, 0.12);
  z-index: 50;
  //position: fixed;
  .store-btn {
    //margin: auto;
    margin-bottom: 15px;
  }
}

@media(max-width: 575px) {
  .filters-container {
    margin-bottom: 40px;
  }
  .filters-btn-container {
    position: fixed;
    box-shadow: 0 -1px 2px 0 rgba(0, 0, 0, 0.12);

    .store-btn {
      margin: auto;
    }
  }
}


.custom-actions {
  width: max-content;
}

.filters-box {
  background-color: white;
  padding: 0 10px 30px 10px;
  border-radius: 5px;
  margin: auto;
}

.btn-box {
  cursor: pointer
}


.warning-box {
  height: 100%;
  width: 100%;
  border-radius: 5px;
  background-color: #fffcee;
  padding: 0 10px;
  font-size: 14px;
  font-weight: normal;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.79;
  letter-spacing: normal;
  text-align: right;
  color: #000;
  overflow-x: auto;

  ul {
    min-width: max-content;
    list-style-type: none;
    padding: 0;
    margin: 0;

    li {
      width: 100%;
    }
  }
}

.links-box {
  padding-right: 15px;
  transition: all 0.5s ease;

  span {
    cursor: pointer;

    &:hover {
      color: #d10808;
    }
  }
}

/********* here ***********/

.price-icon-bot {
  font-size: 17px;
}

/**********************/
.rotate {
  transform: rotate(180deg);
}

.arrow-down-btn {
  transition: all 0.5s ease;
}

.modal {
  width: 300px;
  padding: 30px;
  box-sizing: border-box;
  background-color: #fff;
  font-size: 20px;
  text-align: center;
}

.padding-left-0 {
  padding-left: 0 !important;
}

.padding-right-0 {
  padding-right: 0 !important;
}

.pre-white-space {
  white-space: pre;
}

.amount-box {
  font-size: 18px;
}

.sellers-box, .title-box, .amount-box {
  font-size: 15px;
  font-weight: 500;
  font-stretch: normal;
  font-style: normal;
  letter-spacing: normal;
  text-align: right;
}

.sellers-box {
  color: #3d3c3c;
}


.it-arrow-left {
  font-size: 8px;
  color: #3d3c3c;
}
</style>