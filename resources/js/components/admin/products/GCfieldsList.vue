<template>
  <div>

    <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>



    <div>
      <button v-if="$root.can('update', 'Product', user)" class="btn btn-dark float-right"
        @click.prevent="tableG.refresh()">
        <i class="fa fa-refresh"></i>
      </button>

      <button v-if="$root.can('update', 'Product', user) && $root.can('read-by-bot', 'CField', user)"
        title="بازخوانی اتریبیوت ها توسط ربات از سایت منبع" @click.prevent="readByBbot"
        class="btn btn-primary float-right mr-1">
        <i class="it it-robot"></i>
      </button>

      <button class="btn ml-2" style="background-color: mediumpurple; color: white;" @click.prevent="toggleModal">
        <span class="it it-bot-icon-75"></span>
        هوش مصنوعی
      </button>

      <div class="clearfix"></div>
    </div>

    <my-list :api-url="apiUrlG" :fields="fieldsG" :user="user" :default-custom-actions="[]"
      table-class="table-div table-g-cfield" :show-top-pagination="false" :show-bottom-pagination="false"
      :append-params="{ category_id: categoryId }" :use-state="false" @onLoaded="onGLoaded" :show-params-bar="false">
      <template slot="card" slot-scope="props">
        <div class="card">
          <div class="card-header">
            <strong>
              {{ props.rowData.label }}
              <template v-if="props.rowData.nickname">
                ({{ props.rowData.nickname }})
              </template>
            </strong>
          </div>

          <div class="g-cfields">
            <my-list :ref="'ctable-' + props.rowData.id"
              :api-url="$root.siteUrl + 'admin/g-cfields/' + props.rowData.id + '/product-cfields'" :fields="fieldsC"
              :user="user" :append-params="{ product_id: productId }" :default-custom-actions="[]"
              table-class="table-hover table-sm" :show-top-pagination="false" :show-bottom-pagination="false"
              :use-state="false" :row-class="rowClass"
              :sort-order="[{ field: 'ordering', sortField: 'ordering', direction: 'asc' }]" :show-params-bar="false"
              @onLoaded="onLoaded" @row-clicked="(data, index) => onRowClicked(data, index, props.rowData.id)">

              <template slot="key" slot-scope="props">
                <div class="nowrap">{{ props.rowData.cfield.label }}</div>
                <div class="text-sm text-secondary text-key" :title="props.rowData.cfield.name">
                  {{ props.rowData.cfield.name.substr(0, 40) }}
                </div>
              </template>
              <template slot="attr-type" slot-scope="props">
                <template v-if="props.rowData.c_type === 'string'">
                  رشته ای
                </template>
                <template v-else-if="props.rowData.c_type === 'numeric'">
                  عددی
                </template>
                <template v-else>
                  بولین
                </template>
              </template>
              <template slot="value-management" slot-scope="innerProps">
                <c-field-management @on-data="(v) => onNewSave(v, props.rowData.id)" :user="user"
                  :table-id="props.rowData.id" :product-id="productId" :row-data="innerProps.rowData"
                  @refresh="$refs['ctable-' + props.rowData.id].refresh()"></c-field-management>
              </template>

              <!------------------------------------------------------------------------------------------->
              <template slot="value" slot-scope="innerProps">

                <simple-string-input :c-key="'value'" @on-data="(v) => onNewSave(v, props.rowData.id)" :user="user"
                  :table-id="props.rowData.id" :product-id="productId" :row-data="innerProps.rowData" />
                <!--
                <input type="text"
                       class="form-control"
                       :value="props.rowData.value"
                       :dir="props.rowData.value_rtl === 1 ? '' : 'ltr'"
                       @change="onOldSave(props.rowData.id, $event, 'value')"
                />
                -->


              </template>

              <!--              <template slot="value_rtl" slot-scope="props">-->
              <!--                <div class="custom-control custom-checkbox">-->
              <!--                  <input-->
              <!--                      :id="'value-rtl-' + props.rowData.cfield_id + '-' + props.rowData.g_cfield_id"-->
              <!--                      :checked="props.rowData.value_rtl === 1"-->
              <!--                      type="checkbox"-->
              <!--                      value="1"-->
              <!--                      class="custom-control-input"-->
              <!--                      tabindex="-1"-->

              <!--                      @change="onOldSave(props.rowData.id, $event, 'value_rtl')"-->
              <!--                  >-->
              <!--                  <label-->
              <!--                      :for="'value-rtl-' + props.rowData.cfield_id + '-' + props.rowData.g_cfield_id"-->
              <!--                      class="custom-control-label"></label>-->
              <!--                </div>-->
              <!--              </template>-->

              <template slot="shortvalue" slot-scope="innerProps">

                <simple-string-input v-if="innerProps.rowData.icon || innerProps.rowData.shortname"
                  :c-key="'shortvalue'" @on-data="(v) => onNewSave(v, props.rowData.id)" :user="user"
                  :table-id="props.rowData.id" :product-id="productId" :row-data="innerProps.rowData" />
                <!--
                <input type="text" :value="props.rowData.shortvalue" class="form-control"
                       :dir="props.rowData.shortvalue_rtl === 1 ? '' : 'ltr'"
                       tabindex="-1"
                       :placeholder="props.rowData.shortname"

                       @change="onOldSave(props.rowData.id, $event, 'shortvalue')"
                >
                -->
              </template>

              <!--              <template slot="shortvalue_rtl" slot-scope="props">-->
              <!--                <div class="custom-control custom-checkbox">-->
              <!--                  <input-->
              <!--                      :id="'shortvalue-rtl-' + props.rowData.cfield_id + '-' + props.rowData.g_cfield_id"-->
              <!--                      :checked="props.rowData.shortvalue_rtl === 1" type="checkbox" value="1"-->
              <!--                      class="custom-control-input" tabindex="-1"-->
              <!--                      @change="onOldSave(props.rowData.id, $event, 'shortvalue_rtl')"-->
              <!--                  >-->
              <!--                  <label-->
              <!--                      :for="'shortvalue-rtl-' + props.rowData.cfield_id + '-' + props.rowData.g_cfield_id"-->
              <!--                      class="custom-control-label"></label>-->
              <!--                </div>-->
              <!--              </template>-->
              <!------------------------------------------------------------------------------------------->
              <template slot="actions" slot-scope="innerProps">
                <div class="d-flex justify-content-around align-items-center pl-1 pr-1" style="min-width: 80px;">
                  <button type="button" class="btn btn-sm btn-danger"
                    @click="onDestroy(innerProps.rowData.id, props.rowData.id)">
                    <span class="fa fa-close"></span>
                  </button>
                </div>
              </template>
            </my-list>
          </div>

        </div>
      </template>
    </my-list>

    <b-modal class="b-modal" ref="bModal" ok-disabled id="b-modal" size="xl">

      <template #modal-title>
        <h5 class="modal-title">دریافت اطلاعات محصول</h5>
      </template>

      <template>

        <div class="row">

          <div class="col-6">
            <div class="form-check">
              <input class="form-check-input" type="radio" name="inlineRadioOptions" id="predefined" value="predefined"
                v-model="formData.resource" :disabled="!crawlResource.website ? true : false" @change="changeResource">
              <label class="form-check-label" for="predefined">
                {{ crawlResource.website ? `منبع: ${crawlResource.website}` : 'منبع تعریف نشده است' }}
              </label>
            </div>
          </div>

          <div class="col-6">
            <div class="form-group">
              <label>لینک محصول</label>
              <input type="text" class="form-control ltr" v-model="formData.productLink">
            </div>
          </div>


        </div>




      </template>

      <template #modal-footer>
        <div class="w-100">
          <button @click.prevent="replace" class="btn btn-info ml-3">جایگزاری</button>
          <button @click.prevent="onSubmit" class="btn btn-success">دریافت</button>
        </div>
      </template>
    </b-modal>

  </div>
</template>

<script>
import cFieldManagement from "./c-field-management/Index"
import axiosMixin from "../../common/axiosMixin"
import simpleStringInput from "./c-field-management/SimpleStringInput"
import { BModal } from 'bootstrap-vue'

export default {
  name: 'admin-product-g-cfields-list',
  mixins: [axiosMixin],
  components: { cFieldManagement, simpleStringInput, BModal },
  data() {
    let self = this;
    return {
      tablesCount: 0,
      tablesLoadedCount: 0,
      fullyLoaded: false,
      cFieldGCFieldId: null,
      tableId: null,
      saveKey: null,
      values: [],
      fieldsG: [
        {
          name: '__slot:card',
          dataClass: 'p-2',
        },
      ],
      fieldsC: [
        {
          name: '__slot:key',
          width: '160px',
        },
        {
          name: '__slot:attr-type',
          title: 'نوع اتریبیوت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
          width: '50px',
        },
        {
          name: '__slot:value-management',
          width: '150px',
          title: 'مقدار اصولی',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:value',
          title: 'مقدار',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
          width: '300px'
        },
        /*
      {
        name: '__slot:value_rtl',
        title: 'RTL',
        titleClass: 'text-center',
        dataClass: 'text-center',
        width: '1%',
      },
        */
        {
          name: '__slot:shortvalue',
          title: 'مقدار کوتاه',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
          width: '200px'
        },
        // {
        //   name: '__slot:shortvalue_rtl',
        //   title: 'rtl',
        //   titleClass: 'text-center',
        //   dataClass: 'text-center',
        //   width: '1%',
        // },
        {
          name: '__slot:actions',
          title: 'عملیات',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
      ],
      formData: {
        resource: '',
        productLink: ''
      },
      crawlResource: {},
      aiData: {},
    }
  },
  props: {
    user: {
      type: Object,
      required: true
    },
    productId: {
      type: Number,
      required: true
    },
    categoryId: {
      type: Number,
      required: true
    },
  },
  computed: {
    apiUrlG: function () {
      return this.$root.siteUrl + 'admin/g-cfields';
    },
    tableG() {
      return this.$children[0] ? this.$children[0].$refs.vuetable : null;
    },
  },
  methods: {
    onRowClicked(data, index, tableId) {
      this.cFieldGCFieldId = data.id;
      this.tableId = tableId;
    },
    onLoaded() {
      this.tablesLoadedCount = this.tablesLoadedCount += 1;
      if (this.tablesLoadedCount === this.tablesCount) {
        this.fullyLoaded = true;
      }
    },
    onNewSave(v, tableId) {
      this.saveKey = v.data.cfield_g_cfield_id + '-' + tableId;
      let field_name = v.name;
      let key = v.data.cfield_g_cfield_id + field_name
      let obj = this.$root.searchArrObj('key', key, this.values);
      if (typeof obj !== "undefined") {
        obj.value = v.data;
      } else {
        this.values.push({
          key: key,
          name: field_name,
          value: v.data
        })
      }
      if (this.fullyLoaded) {
        this.onSave(v.data.cfield_g_cfield_id);
      }
    },

    onOldSave(c_field_g_c_field_id, el, field_name) {
      let key = c_field_g_c_field_id + field_name;
      let val = el.target.value;
      if (field_name === 'value_rtl' || field_name === 'shortvalue_rtl') {
        val = el.target.checked ? 1 : 0;
      }
      let obj = this.$root.searchArrObj('key', key, this.values);
      if (typeof obj !== "undefined") {
        obj.value = val;
      } else {
        this.values.push({
          key: key,
          name: field_name,
          value: val
        })
      }
      this.onSave(c_field_g_c_field_id);
    },

    async onSave(c_field_g_c_field_id, tableId) {
      let ref;
      if (tableId) {
        ref = 'ctable-' + tableId;
      } else {
        ref = 'ctable-' + this.tableId;
      }
      let keys = [
        c_field_g_c_field_id + 'shortvalue_rtl',
        c_field_g_c_field_id + 'shortvalue',
        c_field_g_c_field_id + 'value_rtl',
        c_field_g_c_field_id + 'value',
        c_field_g_c_field_id + 'numeric',
        c_field_g_c_field_id + 'string',
        c_field_g_c_field_id + 'boolean',
      ];
      let values = [];
      keys.forEach((v) => {
        let obj = this.$root.searchArrObj('key', v, this.values);
        if (typeof obj !== "undefined") {
          values.push(obj);
        }
      })
      if (!values.length) {
        return
      }
      this.$root.loading = true;
      let data = {
        values: values,
        product_id: this.productId,
        c_field_g_c_field_id: c_field_g_c_field_id
      };
      let result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'product/c-field', 'post', data)
      if (result.status === 200) {
        this.$root.loading = false;
        //this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        //this.$refs[ref].refresh();
      } else {
        this.$refs[ref].refresh();
        this.$root.loading = false;
        this.onError(result.response)
      }
    },

    async onDestroy(c_field_g_c_field_id, table_id) {
      let data = {
        product_id: this.productId,
        c_field_g_c_field_id: c_field_g_c_field_id
      },
        result = await this.onAxios(this.$root.siteUrl + 'admin/' + 'product/c-field/destroy', 'post', data)
      this.$refs['ctable-' + table_id].refresh()
      if (result.status === 200) {
        this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
        this.$emit('refresh');
      } else {
        this.onError(result.response)
      }
    },
    onGLoaded() {
      this.tablesCount = this.tableG.tableData.length;
      let self = this;
      self.tableG.tableData.forEach(function (el) {
        self.$refs['ctable-' + el.id].refresh();
      });
    },

    rowClass(data) {
      if (data.icon || data.shortname) {
        return '';
      }
      return '';
    },
    readByBbot() {
      let self = this;

      self.$swal({
        title: 'اتریبیوت ها از سایت منبع بازخوانی خواهد شد. ادامه می دهید؟',
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'بله، بازخوانی کن!',
        cancelButtonText: 'انصراف',
      }).then(function (result) {
        if (result.value) {
          self.$root.loading = true;

          axios['post'](self.$root.siteUrl + 'admin/products/' + self.productId + '/read-attributes-by-bot')
            .then(function (response) {
              self.$root.loading = false;
              self.tableG.refresh();
              window.setTimeout(function () {
                self.$root.toastr.success(response.data.message);
              }, 1000);
            })
            .catch(function (error) {
              self.$root.fireError(error);
            });
        }
      });
    },
    toggleModal() {
      this.$refs.bModal.show()
      this.fetchCrawlResource()
    },
    onSubmit() {
      let _this = this
      axios.get('/admin/crawl-request/step-two', {
        params: {
          ...this.formData,
          category_id: this.categoryId,
          product_id: this.productId
        },
      }).then(res => {

        _this.aiData = res.data

        console.log(res.data);

      })
    },
    changeResource(e) {
      this.formData.productLink = e.target.value === 'seller_website' ? this.product.source_link : ''
    },
    fetchCrawlResource() {
      axios.get(`/admin/sb-products/crawl-resource/${this.categoryId}`).then(res => {
        this.crawlResource = res.data
        console.log(res.data)
      })
    },
  },
  mounted() {
    this.tableG.refresh();
  },
  watch: {
    /*
    tableId: {
      handler(newValue, oldValue) {
        if (oldValue) {
          if (this.cFieldGCFieldId) {
            this.onSave(this.cFieldGCFieldId, oldValue);
          }
          let ref = 'ctable-' + oldValue;
          this.$refs[ref].refresh();
        }
      },
      deep: true
    },
    cFieldGCFieldId: {
      handler(newValue, oldValue) {
        if (oldValue) {
          this.onSave(oldValue, this.tableId);
        }
      },
      deep: true
    },
    saveKey: {
      handler(newValue, oldValue) {
        if (this.fullyLoaded) {

        }
      }
    }
    */
  }
}
</script>

<style lang="scss">
.text-key {
  max-width: 130px;
}

.table-hover tbody tr:hover {
  background-color: unset;
}
</style>

<style>
#b-modal___BV_modal_backdrop_ {
  opacity: .6;
}

.form-check-inline {
  display: inline-block;
}

#b-modal___BV_modal_backdrop_ {
  opacity: .6;
}
</style>
