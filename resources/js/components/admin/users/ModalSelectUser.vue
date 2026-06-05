<template>
  <div :class="layout === 'custom' ? '' : 'input-group'">

    <template v-if="layout === 'custom'">
      <slot></slot>
    </template>
    <template v-else>
      <div class="input-group-prepend">
        <button class="btn btn-primary" type="button"
                data-toggle="modal" :data-target="'#box-' + prefix + tag">انتخاب
        </button>
      </div>
      <input :value="itemSelected ? itemSelected.name : ''"
             type="text" disabled="disabled" class="form-control" :title="placeholder"
             :placeholder="placeholder"/>
      <input type="hidden" :name="id" :value="itemSelected ? itemSelected.id : ''"/>
    </template>

    <!-- Modal -->
    <div class="modal fade" :id="'box-' + prefix + tag" tabindex="-1" role="dialog"
         :aria-labelledby="'label-' + prefix + tag"
         aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" :id="'label-' + prefix + tag">{{
                placeholder ? placeholder : 'جستجو و انتخاب کاربر'
              }}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <!-- list-view -->
            <my-list
                :user="user"
                :initData="initData"
                model="User"
                :api-url="apiUrl"
                :fields="fields"
                :append-params="appendParams"
                :default-custom-actions="['view']"
                search
                :filters="filters"
                :detail-row-component="tag + '-detail-row'">

              <template slot="name" slot-scope="props">
                {{ props.rowData.name }}
              </template>

              <template slot="gender" slot-scope="props">
                                <span v-if="props.rowData.gender"
                                      :class="['btn btn-sm disabled', genders[props.rowData.gender]['color']]">
                                    <i :class="['fa', genders[props.rowData.gender]['icon']]"></i>
                                </span>
              </template>

              <template slot="custom-actions" class="custom-actions" slot-scope="props">
                <button class="btn btn-sm btn-primary" :data-dismiss="[closeOnSelect ? 'modal' : '']"
                        @click.prevent="selectItem(props.rowData, props.rowIndex)">
                  <i class="fa fa-plus"></i> انتخاب
                </button>
              </template>

              <template slot="active" slot-scope="props">
                <template v-if="props.rowData.active !== 2">
                                    <span
                                        :class="'custom-actions btn btn-sm disabled ' + actives[props.rowData.active]['color']"
                                        :title="actives[props.rowData.active]['title']">
                                            <i :class="'fa ' + actives[props.rowData.active]['icon']"></i>
                                    </span>
                </template>
                <template v-else>
                                    <span
                                        :class="'custom-actions btn btn-sm disabled ' + actives[props.rowData.active]['color']"
                                        :title="actives[props.rowData.active]['title']">
                                        <i :class="'fa ' + actives[props.rowData.active]['icon']"></i>
                                    </span>
                </template>
              </template>

            </my-list>
            <!-- list-view -->
          </div>
        </div>
      </div>
    </div>
    <!-- modal -->

  </div>
</template>

<script>
import ModalSelectUserDetailRow from './ModalSelectUserDetailRow';
Vue.component('modal-select-user-detail-row', ModalSelectUserDetailRow);
export default {
  components: {},
  data: function () {
    return {
      actives: {
        '2': {color: 'btn-warning', icon: 'fa-clock-o', title: 'ایمیل فعال سازی'},
        '1': {color: 'btn-success', icon: 'fa-check-circle', title: 'فعال'},
        '0': {color: 'btn-danger', icon: 'fa-times-circle', title: 'محدود شده'},
      },
      genders: {
        'male': {color: 'btn-primary', icon: 'fa-male', title: 'مرد'},
        'female': {color: 'btn-danger', icon: 'fa-female', title: 'زن'},
      },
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
          name: '__slot:name',
          title: 'نام',
          sortField: 'fname',
          titleClass: 'text-left',
          dataClass: 'text-left',
        },
        {
          name: 'email',
          title: 'ایمیل',
          sortField: 'email',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:gender',
          title: 'جنسیت',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
        },
        {
          name: '__slot:active',
          title: 'وضعیت',
          titleClass: 'text-left nowrap',
          dataClass: 'text-center',
          width: '70px',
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
      appendParams: {active: '', gender: '', state_id: '', city_id: '', role_id: ''},
    };
  },
  props: {
    'roleId': {
      type: Number,
      default() {
        return 0;
      }
    },
    'layout': {
      type: String,
      default() {
        return ''; // could be "custom"
      }
    },
    'id': {
      type: String,
      default() {
        return '';
      }
    },
    'initData': {
      type: Object,
    },
    'user': {
      type: Object,
      required: true,
    },
    'placeholder': {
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
    'allRoles': {
      type: Array,
      default() {
        return [];
      }
    },
    'closeOnSelect': {
      type: Boolean,
      default() {
        return true;
      }
    },
    'prefix': {
      type: String,
      default() {
        return '';
      }
    }
  },
  watch: {
    itemSelected: function () {
      this.$emit('change', this.itemSelected.id, this.itemSelected);
    }
  },
  computed: {
    filters() {
      return [
        {
          name: 'active',
          label: 'اکانت',
          options: () => {
            return [
              {text: 'محدود شده', value: 0},
              {text: 'فعال', value: 1},
              {text: 'ایمیل فعال سازی', value: 2},
            ];
          }
        },
        {
          name: 'gender',
          label: 'جنسیت',
          options: () => {
            return [
              {text: 'مرد', value: 'male'},
              {text: 'زن', value: 'female'}
            ];
          }
        },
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
        {
          name: 'role_id',
          label: 'گروه کاربری',
          options: () => {
            return this.allRoles;
          },
        }
      ];
    },
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/users';
    },
    tag() {
      return this.$vnode.componentOptions.tag;
    }
  },
  methods: {
    selectItem: function (data, index) {
      this.itemSelected = data;
    },
  },
  mounted() {
    if (this.roleId) {
      this.appendParams.role_id = this.roleId;
    }
  }
}
</script>
