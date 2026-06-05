<template>
  <div>
    <variable-editor
        :el-class="'variable-editor-2'"
        ref="variableEditor"
        @onEdited="onEdited"
    />
    <my-list
        ref="myList"
        model="product"
        :show-params-bar="false"
        :show-sorting="false"
        :api-url="apiUrl"
        :fields="fields"
        :append-params="appendParams"
        table-class="table"
        search
        @row-clicked="onRowClicked"
        :rowClass="'cursor-pointer row-hover'"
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
        </div>
      </template>
      <template slot="variables" slot-scope="props">
        <template v-if="props.rowData.variables.length">
          <span v-for="(variable,index) in props.rowData.variables">
            {{ variable.value }}
            <template v-if="index + 1 !== props.rowData.variables.length">
            -
            </template>
          </span>
        </template>
      </template>
      <template slot="products" slot-scope="props">
        <template v-if="props.rowData.variables.length">
          <span class="disabled-action" v-for="(variable,index) in props.rowData.variables">
            <a target="_blank" class="disabled-action" :href="'admin/products/'+ variable.product.id +'/edit'"
               :title="variable.product.name">{{ variable.product.id }}</a>
            <template v-if="index + 1 !== props.rowData.variables.length">
            -
            </template>
          </span>
        </template>
      </template>
      <template slot="custom-actions" slot-scope="props">
        <button class="btn btn-sm btn-danger disabled-action" @click="onDestroy(props.rowData.id)">
          <span class="it it-trash-icon disabled-action"></span>
        </button>
      </template>
    </my-list>
  </div>
</template>

<script>
import myList from "../../../spa/seller/components/myList";
import variableEditor from "../components/components/variableEditor"

export default {
  data() {
    return {
      appendParams: {q: ''},
      fields: [
        {
          name: 'id',
          width: '50px',
          title: 'شناسه',
          titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
          dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
        },
        {
          name: 'name',
          title: 'نام متغیر',
          titleClass: 'text-left title-box border-0 text-nowrap p-3  position-relative',
          dataClass: 'text-left border-top border-bottom-0 align-middle pt-2 pb-2',
        },
        {
          name: 'created_at',
          title: 'تاریخ ساخت',
          titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
          dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
        },
        {
          name: '__slot:variables',
          title: 'مقدار متغیرها',
          titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
          dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2',
        },
        {
          name: '__slot:products',
          title: 'آیدی محصولات',
          titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
          dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2 disabled-action',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-center title-box border-0 text-nowrap p-3  position-relative',
          dataClass: 'text-center border-top border-bottom-0 align-middle pt-2 pb-2 disabled-action',
        },
      ],
    }
  },
  methods: {
    onEdited() {
      this.$refs.variableEditor.onClose();
      this.$refs.myList.refresh();
    },
    onDestroy(pvg_id) {
      this.$swal({
        title: 'آیا از حذف متغیر مطمئن هاستید؟',
          icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'حذف کن',
        cancelButtonText: 'انصراف',
      }).then((result) => {
        if (result.value) {
          this.$root.loading = true;
          let url = this.$root.siteUrl + 'admin' + '/product-variables/' + pvg_id;
          axios['delete'](url, this.merge)
              .then((r) => {
                this.$root.loading = false;
                this.$root.toastr.success('با موفقیت حذف شد !');
                this.$refs.myList.refresh();
              })
              .catch((e) => {
                this.$root.fireError(e);
              });
        }
      });
    },
    onRowClicked(data, index) {
      if (index.target.classList.contains('disabled-action')) {
        return false;
      }
      let selectedItems = [];
      data.variables.forEach((variable) => {
        variable.previous = true;
        variable.product.value = variable.value;
        variable.product.color = variable.color;
        selectedItems.push({
          value: variable.value,
          name: variable.product.name,
          id: variable.product.id,
          color: variable.color,
        });
      })
      this.$refs.variableEditor.onModal({
        name: data.name,
        id: data.id
      }, selectedItems);
    }
  },
  props: ['productId'],
  name: "VariableList",
  components: {
    myList,
    variableEditor
  },
  computed: {
    apiUrl() {
      return this.$store.state.siteUrl + 'admin/product-variables';
    },
  },
  watch: {
    productId: {
      handler(v) {
        this.appendParams.q = 'id:' + v;
      }
    }
  },
}
</script>
<style>
.row-hover:hover {
  background-color: #f1f1f1;
}
</style>
<style lang="scss" scoped>
.panel-search-box {
  height: 46px;
  border-radius: 5px;
  //background-color: #f1f1f1;
  width: 66%;
  background-color: rgb(244, 244, 244);

  input {
    height: 46px;
    border: unset;
    background-color: transparent;
  }

  .it-search {
    transform: rotateY(180deg);
    font-size: 15px;
    font-weight: bolder;
    //color: #989898;
  }
}
</style>