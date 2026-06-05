<template>
  <div>
    <!--    <editor-->
    <!--        :user="user"-->
    <!--        :all-categories="allCategories"-->
    <!--        :all-brands="allBrands"-->
    <!--        :all-subcategories="allSubcategories"-->
    <!--        ref="editor"/>-->
    <b-modal class="b-modal" ref="bModal" ok-disabled id="b-modal" size="xl">
      <template #modal-title>
        {{ selected.title }}
      </template>
      <div v-if="selected" class="mb-3">
                            <span v-for="text in selected.title.split(' ')" class="btn btn-sm btn-secondary mr-1"
                                  @click.prevent="setQ(text)">
                                {{ text }}
                            </span>
      </div>
      <my-list
          v-if="showList"
          ref="myList"
          model="Product"
          :api-url="$root.siteUrl + 'admin/products'"
          :fields="fields"
          :sorting-options="options"
          :append-params="params"
          :default-custom-actions="[]"
          table-class="table-responsive table-hover table-sm admin-products"
          :filters="filters"
          :load-on-start="false"
          :use-state="false"
          :per-pages="[{ text: 'نمایش تا 10 نتیجه', value: 10 }, { text: 'نمایش تا 30 نتیجه', value: 30 }, { text: 'نمایش تا 90 نتیجه', value: 90 }, { text: 'نمایش تا 270 نتیجه', value: 270 }]"
          search
          :show-sorting="false"
          no-data-template="کالا را جستجو کنید!"
          :show-params-bar="false"
      >
        <template slot="top" slot-scope="{onSearch,resetFilter,onFilter}">
          <div class="row">
            <div class="col-sm-12 mb-3">
              <div class="row">
                <div class="col-sm-6">
                  <div class="d-flex justify-content-between align-items-center w-100">
                    <input v-on:keyup.enter="onSearch" v-model="params.q" type="text"
                           class="form-control w-100 input-search" placeholder="جستجو">
                    <button @click="onSearch" class="btn btn-primary m-0 mr-2 btn-search">
                      <span class="fa fa-search"></span>
                    </button>
                  </div>
                </div>
                <div class="col-sm-2">
                  <button class="btn btn-secondary w-100" @click="engineToggle()" style="height: 45px">
                    {{ params.search_engine === 'elastic_base' ? 'سرچ پیشرفته' : 'سرچ سنتی' }}
                  </button>
                </div>
                <div class="col-sm-2">
                  <button class="btn btn-info w-100" @click="resetFilter" style="height: 45px">پاکسازی</button>
                </div>
                <div class="col-sm-2">
                  <!--                  @click="$refs.editor.onCreate(selected.id)"-->
                  <a
                      target="_blank"
                      style="padding: 10px"
                      :href="$root.siteUrl + 'admin/sb-products/' + selected.id + '/edit'"
                      disabled
                      v-if="selected"
                      class="btn btn-primary w-100"
                      dir="rtl">
                    <i class="fa fa-plus"></i>
                    ایجاد کالا
                  </a>
                </div>
              </div>
            </div>
            <template v-for="filter in filters">
              <div class="col-sm-3 col-lg-4">
                <my-select
                    :disabled-title="filter['disabledTitle']"
                    :vSelectData="reformatVSelectData(filter['label'],filter['options'](),false,true)"
                    @change="v => onFilter(v,filter)"
                    :value="params[filter['name']]"
                    :params="params"
                />
              </div>
              <template v-if="filter.relations !== undefined">
                <template v-for="relation in filter.relations">
                  <div class="col-sm-3  col-lg-4">
                    <my-select
                        :disabled-title="relation['disabledTitle']"
                        :vSelectData="reformatVSelectData(relation['label'],relation['options'](),false,true)"
                        @change="v => onFilter(v,relation)"
                        :value="params[relation['name']]"
                        :params="params"
                    />
                  </div>
                </template>
              </template>
            </template>
          </div>
        </template>
        <template slot="image" slot-scope="props">
          <img v-if="props.rowData.image" width="49" height="45"
               :src="props.rowData.image.url['icon']" class="icon-image" loading="lazy">
        </template>
        <template slot="name" slot-scope="props">
          {{ props.rowData.name }}
          <a v-if="props.rowData.status === 'p' && props.rowData.link"
             :href="props.rowData.link" target="_blank"><i class="fa fa-external-link"></i></a>
          <a v-else :href="$root.siteUrl + 'admin/products/' + props.rowData.id + '/edit'"
             target="_blank">
            <i class="fa fa-pencil"></i>
          </a>
        </template>
        <template slot="status" slot-scope="props">
                                <span :class="statuses[props.rowData.status]['color']">
                                    <i :class="statuses[props.rowData.status]['icon']"></i>
                                    {{ statuses[props.rowData.status]['title'] }}
                                </span>
        </template>
        <template slot="custom-actions" slot-scope="props">
          <button class="btn btn-sm btn-primary" title="به این کالا متصل شود"
                  :disabled="props.rowData.status !== 'p'"
                  @click.prevent="join(selected.id, props.rowData.id)">
            <i class="fa fa-chain"></i>
          </button>
        </template>
      </my-list>
      <template #modal-footer>
        <button class="btn btn-danger" dir="rtl" data-dismiss="modal">
          <i class="fa fa-close"></i>
          انصراف
        </button>
        <a v-if="selected" class="btn btn-primary" dir="rtl" target="_blank"
           :href="$root.siteUrl + 'admin/sb-products/' + selected.id + '/edit'">
          <i class="fa fa-plus"></i>
          ایجاد کالا
        </a>
      </template>
    </b-modal>
  </div>
</template>

<script>

import {BModal} from "bootstrap-vue";
import MyList from "@/js/components/common/myList";
import mySelect from "@/js/components/common/mySelect.vue";
import Editor from "./Editor"

export default {
  props: {
    allBrands: {
      type: Array,
      default() {
        return [];
      }
    },
    allCategories: {
      type: Array,
      default() {
        return [];
      }
    },
    allSubcategories: {
      type: Array,
      default() {
        return [];
      }
    },
    user: {
      type: Object,
      required: true
    },
  },
  components: {mySelect, BModal, MyList, Editor},
  name: 'product-creator',
  data() {
    let self = this;
    return {
      selected: null,
      filters: [
        {
          name: 'parent_category_id',
          label: 'همه دسته ها',
          disabledTitle: 'نتیجه ای پیدا نشد!',
          options() {
            return self.allCategories;
          },
          relations: [
            {
              name: 'category_id',
              label: 'همه زیردسته ها',
              disabledTitle: 'ابتدا دسته بندی را انتخاب کنید!',
              options() {
                return self.allSubcategories.filter((el) => {
                  if (el.parent_id === self.params['parent_category_id']) return el;
                });
              }
            },
            {
              name: 'brand_id',
              label: 'همه برندها',
              disabledTitle: 'ابتدا زیر دسته را انتخاب کنید!',
              options() {
                let category_id = self.params['category_id'];
                if (!category_id)
                  category_id = self.params['parent_category_id'];

                return self.allBrands.filter((el) => {
                  if (el.category_id === category_id) return el;
                });
              }
            }
          ],
        },
      ],
      params: {
        q: '',
        parent_category_id: '',
        category_id: '',
        brand_id: '',
        per_page: 10,
        search_engine: 'elastic_base'
      },
      options: [
        {
          value: 'id|desc',
          text: ' شناسه ' + '<span class="fa fa-arrow-down"></span>',
          sortingOrder: {"sortField": "id", "direction": "desc", "field": "id"}
        },
        {
          value: 'id|asc',
          text: ' شناسه ' + '<span class="fa fa-arrow-up"></span>',
          sortingOrder: {"sortField": "id", "direction": "asc", "field": "id"}
        },
      ],
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center nowrap',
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
          title: 'نام کالا',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: 'title',
          title: 'نام انگلیسی',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:status',
          title: 'وضعیت',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center nowrap',
          width: '1%',
        },
        {
          name: 'id',
          title: 'شناسه',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '80px',
        },
      ],
      statuses: {
        'a': {title: 'آرشیو', icon: 'fa fa-inbox', color: 'badge badge-sm badge-secondary'},
        'u': {title: 'عدم انتشار', icon: 'fa fa-times-circle', color: 'badge badge-sm badge-danger'},
        'p': {title: 'منتشر شده', icon: 'fa fa-check-circle', color: 'badge badge-sm badge-success'},
      },
      showList: false
    }
  },
  methods: {
    engineToggle() {
      if (this.params.search_engine === 'elastic_base') {
        this.params.search_engine = 'sql_base'
      } else {
        this.params.search_engine = 'elastic_base'
      }
    },
    reformatVSelectData(placeholder, data, type, clearable) {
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
    join(sb_product_id, product_id) {
      this.$swal({
        title: 'متصل شود؟ آیا مطمئن هستید؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، متصل کن!',
        cancelButtonText: 'انصراف',
      }).then((result) => {
        if (result.value) {
          this.$root.loading = true;
          axios['post'](this.$root.siteUrl + 'admin/sb-products/' + sb_product_id + '/join', {
            product_id: product_id,
            /*guaranty_id: this.guaranty.id,
            guaranty_duration: this.guaranty.duration,
            sb_name: this.guaranty.sb_name,
            sb_id: this.guaranty.sb_id,*/
          })
              .then((response) => {
                this.$root.loading = false;
                this.$refs.bModal.hide()
                this.$emit('reload')
              })
              .catch((error) => {
                this.$root.fireError(error);
              });
        }
      });
    },
    setQ(text) {
      this.params.q += ' ' + text;
      this.params.q = this.params.q.trim();
    },
    createAndJoin(data, index) {
      this.params.q = '';
      this.selected = data;
      this.$refs.bModal.show();
      this.showList = true;
      setTimeout(() => {
        if (typeof this.$refs.myList !== "undefined") {
          this.$refs.myList.refresh()
        }
      }, 500)
      // // Set create_join_check to true
      // axios['post'](this.$root.siteUrl + 'admin/sb-products/' + data.id + '/create-join-check').then((response) => {
      //   // this.list.refresh();
      // });
    },
  },
  mounted() {
    if (typeof this.$refs.myList !== "undefined") {
      this.$refs.myList.refresh();
    }
  }
}
</script>

<style>
.modal-backdrop {
  opacity: 0.5;
}

.input-search {
  min-height: 45px;
  border-radius: 0 5px 5px 0;
}
</style>