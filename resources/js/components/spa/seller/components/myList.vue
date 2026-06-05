<template>
  <div>
    <slot
        :onSearch="onSearch"
        :resetFilter="resetFilter"
        :onFilter="onFilter"
        :doSort="doSort"
        :sortingOrder="sortingOrder"
        :sortingReformatVSelectData="sortingReformatVSelectData"
        name="top"></slot>
    <div class="row selected-filters-box" v-if="showParamsBar">
      <template v-for="(value, param) in appendParams">
        <template v-if="['per_page', 'q'].indexOf(param) === -1 && value !== ''">
          <div class="col-xx-2 col-xl-3 col-md-4 col-tm-12 mt-3 pb-1 filter-selected-params-container"
               v-if="value">
            <div class="filter-selected-params-box d-flex justify-content-between align-items-center"
                 @click.prevent="removeParam(param)">
              <div>
                {{ getFilterLabel(param) }}:

                {{ getValueLabel(param, value) }}
              </div>
              <div class="it it-cancel1 red-color d-flex"></div>
            </div>
          </div>
        </template>
      </template>
    </div><!--optional-->
    <div class="row" v-if="showSorting || perPages">
      <template
          v-if="perPages && perPagesPositions.includes('top')">
        <div class="mt-3 col-xx-3 col-xl-4 col-md-6 col-tm-12">
          <div>
            <my-select
                :vSelectData="sortingReformatVSelectData('صفحات',perPages,false,false)"
                @change="onPage"
                :value="appendParams.per_page"
                :params="appendParams"
            />
          </div>
        </div>
      </template>
      <template
          v-if="showSorting && sortingPositions.includes('top')">
        <div class="mt-3 col-xx-3 col-xl-4 col-md-6 col-tm-12" v-if="showSorting">
          <my-select
              :vSelectData="sortingReformatVSelectData('ترتیب بندی',sortingOptions,false,false)"
              @change="doSort"
              :value="sortingOrder[0].sortField + '|' + sortingOrder[0].direction"
          />
        </div>
      </template>
    </div><!--optional-->
    <div class="table-responsive mt-3">
      <vuetable ref="vuetable"
                id='vuetable'
                :class="'m-0 ' +  customTableClass"
                :load-on-start="loadOnStart"
                :no-data-template="loadingAjax ? 'در حال بارگذاری...' : 'هیچ موردی یافت نشد!'"
                :api-url="apiUrl"
                :fields="fields"
                :css="css.table"
                :http-options="{headers: {'X-q-With': 'XMLHttpRequest', Authorization: 'Bearer ' + apiToken}}"
                :sort-order="sortingOrder"
                pagination-path=""
                :multi-sort="false"
                :tableHeight="tableHeight"
                :append-params="appendParams"
                @vuetable:row-clicked="onRowClicked"
                @vuetable:loaded="onLoaded"
                @vuetable:loading="onLoadingData"
                @vuetable:pagination-data="onPaginationData"
                @vuetable:checkbox-toggled-all="onSelectData"
                @vuetable:checkbox-toggled="onSelectData"
                @vuetable:load-error="onLoadError"
                :row-class="rowClass"
                :detail-row-component="detailRowComponent"
                :data="readyData"
                :api-mode="apiMode"
      >
        <template v-for="(field, fieldIndex) in fields" v-if="isSpecialField(field.name)"
                  :slot="extractArgs(field.name)" slot-scope="props">
          <template v-if="extractArgs(field.name) === 'custom-actions'">
            <div class="custom-actions">
              <slot :name="extractArgs(field.name)"
                    :row-data="props.rowData" :row-index="props.rowIndex"
              ></slot>
              <template v-for="action in defaultCustomActions">
                <button v-if="can(action)"
                        :title="actions[action]['title']"
                        :class="'btn btn-sm ' + actions[action]['class']"
                        @click.prevent="actions[action]['callback'](props.rowData, props.rowIndex)">
                  <i :class="'fa ' + actions[action]['icon']"></i></button>
              </template>
            </div>
          </template>
          <template v-else>
            <slot :name="extractArgs(field.name)"
                  :row-data="props.rowData" :row-index="props.rowIndex"
            ></slot>
          </template>
        </template>
      </vuetable><!--fixed-->
    </div>
    <template v-if="perPages && perPagesPositions.includes('bottom')">
      <div class="row">
        <div class="mt-3 col-xx-3 col-xl-4 col-md-6 col-tm-12">
          <my-select
              :vSelectData="sortingReformatVSelectData('صفحات',perPages,false,false)"
              @change="onPage"
              :value="appendParams.per_page"
              :params="appendParams"
          />
        </div>
      </div><!--optional-->
    </template>
    <template v-if="apiMode">
      <pagination
          :class="currentData.last_page === 1 ? 'pt-1 pb-2' : ''"
          ref="pagination"
          @pagination:change-page="onChangePage"
          :onEachSide="onEachSide"
          :append-params="appendParams"
          :css="css.pagination"
          :paginationData="currentData"
      ></pagination> <!--fixed-->
    </template>
    <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div> <!--fixed-->
  </div>
</template>

<script>
import Vue from 'vue';
import Vuetable from 'vuetable-2/src/components/Vuetable';
import VuetablePaginationInfo from 'vuetable-2/src/components/VuetablePaginationInfo';
import pagination from "../../../common/pagination";
import mySelect from "../../../common/mySelect";

export default {
  components: {
    Vuetable,
    pagination,
    VuetablePaginationInfo,
    mySelect,
  },
  data: function () {
    let self = this;
    return {
      silent: false,
      loadingAjax: false,
      selectedCount: 0,
      actions: {
        'view': {'class': 'btn-dark', 'icon': 'fa-eye', callback: self.viewItem, 'title': 'جزئیات'},
        'update': {'class': 'btn-success', 'icon': 'fa-pencil', callback: self.editItem, 'title': 'ویرایش'},
        'delete': {'class': 'btn-danger', 'icon': 'fa-trash', callback: self.deleteItem, 'title': 'حذف'},
      },
      css: {
        table: {
          tableTheadClass: '',
          tableTheadTrClass: '',
          tableTbodyClass: '',
          tableWrapper: '',
          tableHeaderClass: '',
          tableBodyClass: '',
          tableClass: 'table rounded overflow-hidden table-sm prices-table',
          loadingClass: '',
          ascendingClass: '',
          descendingClass: '',
          sortableIcon: '',
          handleIcon: '',

          ascendingIcon: 'it it-arrow-down-fill position-absolute sort-icon-up',
          descendingIcon: 'it it-arrow-down-fill rotate position-absolute sort-icon-down'
        },
        pagination: {
          containerBoxClass: 'pagination-container pt-2 pb-3',
          wrapperMainBoxClass: '',
          wrapperInfoBoxClass: '',
          mainBoxClass: 'pagination-main-box',
          infoBoxClass: 'pagination-info-box',
          activeClass: 'active-pagination-number-box',
          disabledClass: 'disabled-pagination-arrow-box',
          pageClass: 'pagination-number-box pagination-btn',
          linkClass: 'pagination-arrow-box pagination-btn',
          icons: {prev: 'fa fa-angle-right', next: 'fa fa-angle-left',},
        },
      },
      sortingOrder: [
        {field: 'id', sortField: 'id', direction: 'asc'}
      ],
      currentData: {},
      //moreParams: {per_page: 20, q: ''},
      //showOptions: true,//
    };
  },
  props: {
    readyData: {
      type: [Array, Object],
      default: null
    },
    apiMode: {
      type: Boolean,
      default: true
    },
    sortingPositions: {
      type: Array,
      default() {
        return ['top', 'bottom'];
      }
    },
    perPagesPositions: {
      type: Array,
      default() {
        return ['top', 'bottom'];
      }
    },

    showSorting: {
      type: Boolean,
      default() {
        return true;
      }
    },
    perPages: {
      type: Array,
      default() {
        return null;
      }
    },
    sortingOptions: {
      type: Array,
      default() {
        return [];
      }
    },
    id: {
      type: String,
      default() {
        return 'list';
      }
    },
    showParamsBar: {
      type: Boolean,
      default() {
        return true;
      }
    },
    apiUrl: {
      type: String,
      required: false
    },
    apiToken: {
      type: String,
      default() {
        return '';
      }
    },
    fields: {
      type: Array,
      required: true
    },
    'no-data-template': {
      type: String,
      default() {
        return '<span class="pt-4">هیچ موردی یافت نشد!</span>'
      }
    },
    'sort-order': {
      type: Array,
      default() {
        return [{field: 'id', sortField: 'id', direction: 'asc'}];
      }
    },
    sortFields: {
      type: Array,
      default() {
        return [];
      }
    },
    detailRowComponent: {
      type: String
    },
    appendParams: {
      type: Object,
      default() {
        return {per_page: 20, q: ''}
      }
    },
    filters: {
      type: Array,
      default() {
        return [];
      }
    },
    initData: {
      type: Object,
    },
    useState: {
      type: Boolean,
      default() {
        return true;
      }
    },
    loadOnStart: {
      type: Boolean,
      default() {
        return false;
      }
    },
    tableHeight: {
      type: String,
      default: null
    },
    rowClass: {
      type: [String, Function],
      default: ''
    },
    tableClass: {
      type: String,
      default: ''
    },
    'list-class': {
      type: String,
      default() {
        return '';
      }
    },
    'custom-table-class': {
      type: String,
      default() {
        return '';
      }
    },
    'batch-actions': {
      type: Array,
      default() {
        return [];
      }
    },
    showTopPagination: {
      type: Boolean,
      default() {
        return true;
      }
    },
    showBottomPagination: {
      type: Boolean,
      default() {
        return true;
      }
    },
    'user': Object,
    'default-custom-actions': {
      type: Array,
      default() {
        return [];
      }
    },
    'model': String,
    'search': Boolean,
    'search-label': {
      type: String,
      default() {
        return 'جستجو';
      }
    },
    'page-number': {
      type: Boolean,
      default() {
        return true;
      }
    },
    'auto-refresh': {
      type: Boolean,
      default() {
        return true;
      }
    },
    'hard-refresh-onreset': {
      type: Boolean,
      default() {
        return true;
      }
    }
  },
  computed: {
    onEachSide() {
      if (this.$root.$data.desktop) {
        return 2
      } else {
        return 1
      }
    },
  },
  methods: {
    resetChecked() {
      let ids = this.$refs.vuetable.selectedTo;
      if (ids.length) {
        $('.vuetable-th-checkbox-id').find('input').click();
      }
      //console.log($('.vuetable-th-checkbox-id').find('input').attr('checked'))
      // $('.vuetable-th-checkbox-id').find('input').click();
    },

    sortingReformatVSelectData(placeholder, data, type, clearable) {
      const vSelectData = {
        placeholder: '',
        clearable: clearable,
        multiple: type,
        searchable: false,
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
            optionLabelName: 'text',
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
    resetParams(name) {
      if (name === 'parent_category_id') {
        this.appendParams['category_id'] = '';
        this.appendParams['brand_id'] = '';
      } else if (name === 'category_id') {
        this.appendParams['brand_id'] = '';
      }
    },
    normalizeFields() {
      this.$refs.vuetable.normalizeFields();
    },
    //////////own
    refresh(callback, silent) {
      if (typeof (silent) === 'boolean') {
        this.silent = silent;
      }
      //console.log(this.app);
      this.$refs.vuetable.reload();
      if (typeof callback === 'function') {
        callback();
      }
    },
    extractName(string) {
      return string.split(':')[0].trim();
    },
    isSpecialField(fieldName) {
      return fieldName.slice(0, 2) === '__';
    },
    extractArgs(string) {
      return string.split(':')[1]
    },
    onLoadingData: function () {
      let self = this;

      if (!self.silent) {
        self.loadingAjax = true;
        self.$emit('loading');
      }
    },
    onLoaded: function () {
      this.loadingAjax = false;
      // Set last state for using on page refresh
      if (this.useState)
        this.setState();
      if (this.$root.initTooltips) {
        this.$root.initTooltips();
      }
      this.silent = false;
      this.$emit('onLoaded');
    },
    onRowClicked: function (data, index) {
      let self = this;
      self.$emit('row-clicked', data, index);
    },
    onPaginationData(paginationData) {
      this.currentData = paginationData;
      this.$emit('currentData', paginationData)
      // this.$refs.pagination.setPaginationData(paginationData);
      // this.$refs.pagination.setPaginationData(paginationData);
    },
    onChangePage(page) {
      let self = this;

      if (page && page.target) {
        page = page.target.value;
      }

      self.$refs.vuetable.changePage(page);
    },
    can: function (action, model) {
      let self = this;

      if (model === undefined)
        model = self.model;

      if (!self.user)
        return false;

      if (!self.user.role.permissions[model])
        return false;

      if (!self.user.role.permissions[model][action])
        return false;

      return true;
    },
    resetFilter: function () {
      let self = this;
      for (let attr in self.appendParams) {
        if (self.appendParams.hasOwnProperty(attr)) {
          self.appendParams[attr] = '';
        }
      }
      self.$refs.vuetable.refresh();
      self.$emit('on-reset');
    },
    onFilter(v, filter) {
      let self = this;
      if (filter !== undefined && filter.relations !== undefined) {
        filter.relations.forEach(function (relation) {
          self.appendParams[relation.name] = '';
        });
      }
      if (filter !== undefined) {
        this.resetParams(filter.name);
      }
      this.appendParams[filter.name] = v;
      self.doFilter(filter);
      if (self.autoRefresh) {
        self.$refs.vuetable.refresh();
      } else {
        self.$refs.vuetable.setData({});
      }
      self.$emit('on-filter', filter);
    },
    onSearch() {
      let self = this;
      self.resetChecked();
      self.doFilter();
      self.$refs.vuetable.refresh();
    },
    onPage(v) {
      this.appendParams['per_page'] = v;

      let self = this;

      self.doFilter();
      self.$refs.vuetable.refresh();
    },
    doFilter: function (filter) {
      let self = this;

      if (filter !== undefined && filter.relations !== undefined) {
        filter.relations.forEach(function (relation) {
          self.appendParams[relation.name] = '';
        });

        self.$emit('onRelatingFilter', filter.name);


        //window.setTimeout(function () {
        // self.reRenderFilterOptions();
        //}, 1000);
      }
    },
    /*onRelatingFilter: function (name, value) {
        this.$emit('onRelatingFilter', name, value);
    },*/
    viewItem: function (id) {
      this.$refs.vuetable.toggleDetailRow(id);
    },
    editItem: function (data, index) {
      window.location = this.apiUrl + '/' + data.id + '/edit';
    },
    deleteItem: function (data, index) {
      let self = this;

      self.$swal({
        title: 'حذف شود؟ آیا مطمئن هستید؟',
          icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، حذف کن!',
        cancelButtonText: 'انصراف',
      }).then(function (result) {
        if (result.value) {
          self.loadingAjax = true;

          axios['delete'](self.apiUrl + '/' + data.id)
              .then(function (response) {
                self.loadingAjax = false;

                self.getState();
                self.$root.toastr.success('با موفقیت حذف شد.');
              })
              .catch((error) => {
                this.$root.checkAuthorized(error);
                self.loadingAjax = false;

                if (error.response) {
                  self.$root.toastr.error(error.response.statusText);
                }
              });
        }
      });
    },
    publishItem: function (data, index) {
      let self = this;
      self.loadingAjax = true;
      axios['post']('publish-seller-price/' + data.id,)
          .then(function (response) {
            self.loadingAjax = false;
            self.getState();
            self.$root.toastr.success(response.data.message);
          })
          .catch((error) => {
            this.$root.checkAuthorized(error);
            self.loadingAjax = false;
            if (error.response) {
              if (error.response.status === 403) {
                  let msg = error.response.data ? error.response.data.message : 'یک خطای نامشخص رخ داد. لطفا دوباره سعی کنید!';
                self.$root.toastr.error(msg);
              } else {
                self.$root.toastr.error(error.response.statusText);
              }
            }
          });


    },
    reRenderFilterOptions: function () {
      //console.log('reRenderFilterOptions');
      //this.showOptions = false;
      //this.showOptions = true;
    },
    setState: function () {
      let self = this;
      let state = {
        appendParams: self.appendParams,
        currentPage: self.$refs.vuetable.currentPage,
        sortOrder: self.$refs.vuetable.sortOrder,
      };
      localStorage.setItem(self.apiUrl, JSON.stringify(state));
      /*console.log('setState');
      console.log(self.apiUrl);
      console.log(state);*/
    },
    getState: function () {

      let self = this;
      //localStorage.removeItem(self.apiUrl)
      let state = JSON.parse(localStorage.getItem(self.apiUrl));

      if (state) {
        for (let attr in self.appendParams) {
          if (state.appendParams.hasOwnProperty(attr)) {
            self.appendParams[attr] = state.appendParams[attr];
          }
        }

        for (let attr in self.sortOrder) {
          if (state.sortOrder.hasOwnProperty(attr)) {
            self.sortOrder[attr] = state.sortOrder[attr];
          }
        }

        Vue.nextTick(function () {
          //self.$refs.vuetable.refresh();

          self.$refs.vuetable.currentPage = state.currentPage;
          self.$refs.vuetable.loadData();
        });
      } else {
        Vue.nextTick(() => self.$refs.vuetable.refresh());
      }
    },
    doSort: function (e) {
      this.resetChecked();
      if (e) {
        let obj = this.$root.searchArrObj('value', e, this.sortingOptions)
        this.sortingOrder = [obj.sortingOrder];
      } else {
        this.sortingOrder = [{"field": 'id', "sortField": 'id', "direction": 'asc'}];
      }
      setTimeout(() => {
        this.$refs.vuetable.refresh();
      }, 50)
    },
    onSelectData: function (isChecked, dataItem) {
      this.selectedCount = this.$refs.vuetable.selectedTo.length;
      this.$emit('onSelectData', isChecked, dataItem);
    },
    getFilterLabel(param) {
      let result = this.filters.find(function (el) {
        return el.name === param;
      });

      if (result) {
        return result.label;
      } else {
        for (let i = 0; i < this.filters.length; i++) {
          if (this.filters[i].relations) {
            result = this.filters[i].relations.find(function (el) {
              return el.name === param;
            });
          }
        }
      }
      if (result) {
        return result.label;
      }


      let ret = {
        'user_id': 'کاربر',
        'product_id': 'کالا',
        'sb_category_id': 'کتگوری فروشگاه',
        'store_id': 'فروشگاه',
      };
      return ret[param];
    },
    getValueLabel(param, value) {
      //console.log(param);
      //console.log(value);
      let ret;
      let result = this.filters.find(function (el) {
        return el.name === param;
      });

      if (result) {
        ret = result.options().find(function (el) {
          return el.value === value;
        });

        if (ret) {
          return ret.text;
        }
      } else {
        for (let i = 0; i < this.filters.length; i++) {
          if (this.filters[i].relations) {
            result = this.filters[i].relations.find(function (el) {
              return el.name === param;
            });
          }
        }

        if (result) {
          ret = result.options().find(function (el) {
            return el.value === value;
          });

          if (ret) {
            return ret.text;
          }
        }
      }

      if (['user_id', 'sb_category_id', 'store_id'].indexOf(param) !== -1) {
        return 'id: ' + value;
      }

      return value;
    },
    removeParam(param) {
      let self = this;
      self.appendParams[param] = '';
      if (param !== undefined) {
        this.resetParams(param);
      }
      if (self.autoRefresh) {
        this.$refs.vuetable.refresh();
      } else {
        self.$refs.vuetable.setData({});
      }

      self.$emit('on-remove-param', param);
    },
    onLoadError(error) {
      this.$emit('load-error', error);
    },
  },
  mounted: function () {
    let self = this;
    let ls = JSON.parse(localStorage.getItem(self.apiUrl));
    if (self.initData) {
      self.$refs.vuetable.setData(self.initData);
    }
    setTimeout(() => {
      $('.sortable').click(() => {
        this.resetChecked()
      })
    }, 100)
  },
  created: function () {
    let self = this;

    if (self.sortOrder)
      self.sortingOrder = self.sortOrder;

    if (self.appendParams) {
      self.appendParams['q'] = self.appendParams['q'] ? self.appendParams['q'] : '';
      self.appendParams['per_page'] = self.appendParams['per_page'] ? self.appendParams['per_page'] : 20;
    }

    // Load last state
    if (self.useState)
      self.getState();

    self.$root.user = self.user;

    self.$root[self.id] = this;

    //window.P = self;
  },
  watch: {
    appendParams: {
      handler: function (v) {
        this.resetChecked();
      },
      deep: true
    }
  }
}
</script>

<style lang="scss" scoped>
.filter-selected-params-box {
  width: 100%;
  color: black;
  height: 40px;
  border-radius: 5px;
  box-shadow: 0 2px 5px 0 rgba(0, 0, 0, 0.15);
  cursor: pointer;

  div {
    padding: 0 10px 0 0;
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap;
    height: 40px;
    line-height: 40px;

    &:nth-child(1) {
      width: 100%;
    }

    &:nth-child(2) {
      width: max-content;
      padding: 0 8px 0 10px;
      font-size: 18px;
      border-right: solid 1px lightgray;
      height: 20px;
      line-height: 17px;
    }
  }
}

@media(max-width: 767px) {
  .filter-selected-params-box {
    width: max-content;
  }
  .filter-selected-params-container {
    flex: unset;
    width: max-content;
    display: inline-block;

    &:nth-child(1) {
      padding-right: 5px;
    }

    &:last-child {
      padding-left: 5px;
    }
  }
  .selected-filters-box {
    overflow: hidden;
    overflow-x: auto;
    //height: 65px;
    flex-wrap: initial;
    align-items: center;
    margin: 0 -5px 0 -5px;
  }
}
</style>

