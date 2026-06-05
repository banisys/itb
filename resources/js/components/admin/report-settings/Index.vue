<template>
  <div>
    <div class="card">
      <div v-if="can('create')" class="card-header">
        <button @click="createItem" class="btn btn-primary float-left">ایجاد تنظیمات جدید</button>

      </div>
      <div class="card-body">
        <div class="col-xl-12 col-lg-6 col-md-6 col-sm-12">
          <div class="form-group row">
            <label for="unit" class="col-form-label"><strong>واحد</strong></label>
            <div class="col-sm-3">
              <select @change="getSettings" v-model="getSettingUnit" class="form-control">
                <option value="">انتخاب کنید</option>
                <option value="t">فنی</option>
                <option value="s">فروش</option>
                <option value="f">مالی</option>
              </select>
            </div>
            <template v-if="selectionSettings.length > 1">
              <label for="cause" class="col-form-label"><strong>تنظیمات</strong></label>
              <div class="col-sm-3">
                <select @change="getSettings" v-model="getSettingId" class="form-control">
                  <option value="">انتخاب کنید</option>
                  <option v-for="(set,setIndex) in selectionSettings" v-model="getSettingId" :value="set.id">{{set.label}}</option>
                </select>
              </div>
            </template>
          </div>
        </div>
        <div class="row m-0" v-if="settings.length">
          <div v-for="(setting,sIndex) in settings" class="col-lg-4 col-md-6 col-xs-12 col-sm-12">
            <div class="card p-0">
              <div class="card-header">
                <span>{{setting.label}}</span>
                <button @click="deleteItem(setting.id)"
                        title="حذف تنظیمات"
                        class="btn btn-sm btn-danger float-right">
                  <i class="fa fa-trash"></i>
                </button>
              </div>
              <div class="card-body p-0">
                <div class="col-12">
                  <div class="form-group row">
                    <label for="title" class="col-form-label col-12"><strong>عنوان <span
                        class="text-danger">*</span></strong></label>
                    <div class="col-12">
                      <input class="form-control" placeholder="عنوان؟" v-model="setting.title" />
                    </div>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group row">
                    <label for="label" class="col-form-label col-12"><strong>لیبل <span
                        class="text-danger">*</span></strong></label>
                    <div class="col-12">
                      <input class="form-control" placeholder="لیبل؟" v-model="setting.label" />
                    </div>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group row">
                    <label for="value" class="col-form-label col-12"><strong>مقدار</strong></label>
                    <div class="col-12 form-group">
                      <my-multi-select
                          v-if="setting.objects.length"
                          :disabled="0"
                          :item-label="setting.selection.split(',')[1]"
                          id="value"
                          :selected="setting.value_objects"
                          :options="setting.objects"
                          placeholder="انتخاب کنید"
                          no-options="نتیجه ای یافت نشد."
                          no-result="نتیجه ای یافت نشد."
                          :placeholder-toggleable="true"
                          @optionSelected="(e) => addValue(e,setting)"
                          @optionRemoved="(e) => removeValue(e,setting)">
                      </my-multi-select>
                      <template v-else-if="setting.type === 'a'">
                        <div class="row m-0 mb-2" v-if="setting.items.length" v-for="(item,index) in setting.items">
                          <input class="col-5 form-control"
                                 :value="Object.keys(item)"
                                 @change="(e) => changeValue(e,setting,index,true)"
                          />
                          <span class="m-auto">=></span>
                          <input class="col-5 form-control"
                               :value="Object.values(item)"
                               @change="(e) => changeValue(e,setting,index,false)"
                          />
                        </div>
                        <button
                            class="btn btn-sm rounded"
                            :class="showNewInput ? 'btn-danger' : 'btn-primary'"
                            title="افزودن"
                            @click="() => showNewInput = !showNewInput"
                        ><i :class="showNewInput ? 'fa fa-minus' : 'fa fa-plus'"></i></button>
                        <div v-if="showNewInput" class="row m-0 mt-1">
                          <input class="col-5 form-control" v-model="input.key" />
                          <span class="m-auto">=></span>
                          <input class="col-5 form-control" v-model="input.val" @keyup.enter="addToItems(setting)" />
                        </div>
                      </template>
                      <input v-else class="form-control" placeholder="مقدار؟" v-model="setting.value" />
                    </div>
                  </div>
                </div>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                  <div class="form-group row">
                    <label for="cause" class="col-12 col-form-label"><strong>توضیحات</strong></label>
                    <div class="col-12">
                      <textarea
                          class="form-control"
                          rows="3"
                          style="resize: none"
                          placeholder="توضیحات؟"
                          v-model="setting.description"
                      />
                    </div>
                  </div>
                </div>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-2 text-right">
                  <button @click="storeItem(setting)"
                          title="ذخیره"
                          class="btn btn-sm btn-primary">
                    بروز رسانی
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <custom-modal
        id="settingModel"
        confirm-button-icon="true"
        confirmButtonLabel="ذخیره"
        cancel-button-label="انصراف"
        :show-cancel-button="true"
        title="ایجاد"
        @confirm="storeItem()"
    >
      <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group row">
            <label for="title" class="col-sm-3 col-form-label"><strong>عنوان <span
                class="text-danger">*</span></strong></label>
            <div class="col-sm-9">
              <input class="form-control" placeholder="عنوان؟" v-model="formData.title" />
            </div>
          </div>
        </div>
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group row">
            <label for="label" class="col-sm-3 col-form-label"><strong>موضوع</strong></label>
            <div class="col-sm-9">
              <input class="form-control" placeholder="موضوع؟" v-model="formData.label" />
            </div>
          </div>
        </div>
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group row">
            <label for="cause" class="col-sm-3 col-form-label"><strong>نوع تنظیمات <span
                class="text-danger">*</span></strong></label>
            <div class="col-sm-9">
              <select v-model="formData.type" id="type" class="form-control">
                <option value="">انتخاب کنید</option>
                <option value="o">آبجکت</option>
                <option value="a">آرایه</option>
                <option value="s">رشته</option>
              </select>
            </div>
          </div>
        </div>
        <div v-if="formData.type === 'o'" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label"><strong>Model</strong></label>
            <div class="col-sm-9">
              <input class="form-control ltr" placeholder="model?" v-model="formData.model" />
            </div>
          </div>
        </div>
        <div v-if="formData.type === 'o'" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label"><strong>Selection</strong></label>
            <div class="col-sm-9">
              <input class="form-control ltr" placeholder="selection?" v-model="formData.selection" />
            </div>
          </div>
        </div>
        <div v-if="formData.type === 'o'" class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label"><strong>Where</strong></label>
            <div class="col-sm-9">
              <input class="form-control ltr" placeholder="where?" v-model="formData.where" />
            </div>
          </div>
        </div>
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group row">
            <label for="cause" class="col-sm-3 col-form-label"><strong>واحد <span
                class="text-danger">*</span></strong></label>
            <div class="col-sm-9">
              <select v-model="formData.unit" id="unit" class="form-control">
                <option value="">انتخاب کنید</option>
                <option value="t">فنی</option>
                <option value="s">فروش</option>
                <option value="f">مالی</option>
              </select>
            </div>
          </div>
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label"><strong>مقدار<span
                class="text-danger">*</span></strong></label>
            <div class="col-sm-9">
              <input class="form-control ltr" placeholder="مقدار؟" v-model="formData.value" />
            </div>
          </div>
        </div>
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group row">
            <label for="value" class="col-sm-3 col-form-label"><strong>وضعیت انتشار</strong></label>
            <div class="col-sm-9">
              <div class="row no-gutters">
                <div class="col-sm-6">
                  <div class="custom-control custom-radio">
                    <input type="radio" v-model="formData.status" id="status-p" value="1"
                           class="custom-control-input" :checked="formData.status" />
                    <label for="status-p" class="custom-control-label">فعال</label>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="custom-control custom-radio">
                    <input type="radio" v-model="formData.status" id="status-u" value="0"
                           class="custom-control-input" :checked="!formData.status" />
                    <label for="status-u" class="custom-control-label">غیر فعال</label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
          <div class="form-group row">
            <label for="cause" class="col-sm-3 col-form-label"><strong>توضیحات</strong></label>
            <div class="col-sm-9">
              <textarea class="form-control" rows="3" style="resize: none" placeholder="توضیحات؟" v-model="formData.description" />
            </div>
          </div>
        </div>
      </div>
    </custom-modal>
  </div>
</template>

<script>
import Vue from 'vue';
import CustomModal from '../../Modal'
import ReportSettingDetailRow from './DetailRow';
import MyMultiSelect from "../../myMultiSelect";
Vue.component('report-settings-detail-row', ReportSettingDetailRow);
export default {
  name: "ReportSettings",
  components: {CustomModal,ReportSettingDetailRow,MyMultiSelect},
  data() {
    let self = this;

    return {
      loadingAjax: false,
      model: 'ReportSetting',
      selected: [],
      formData: {
        title: '',
        model: '',
        selection: '',
        description: '',
        label: '',
        value: '',
        unit: '',
        type: '',
        status: true,
        where: ''
      },
      statuses: {
        1: {color: 'btn-success', icon: 'fa-check-circle'},
        0: {color: 'btn-danger', icon: 'fa-times-circle'},
      },
      units: {
        't': 'فنی',
        's': 'فروش',
        'f': 'مالی'
      },
      actions: {
        'update': {'class': 'btn-primary', 'icon': 'fa-pencil','title': 'ویرایش'},
        'delete': {'class': 'btn-danger', 'icon': 'fa-trash','title': 'حذف'},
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
          name: 'title',
          title: 'عنوان',
          sortField: 'title',
          titleClass: 'text-left',
          dataClass: 'text-left',
        },
        {
          name: 'label',
          title: 'موضوع',
          sortField: 'label',
          titleClass: 'text-left',
          dataClass: 'text-left',
        },
        {
          name: '__slot:unit',
          title: 'بخش',
          sortField: 'unit',
          titleClass: 'text-left',
          dataClass: 'text-left',
        },
        {
          name: 'updated_at',
          title: 'آخرین بروزرسانی',
          sortField: 'updated_at',
          titleClass: 'text-center',
          dataClass: 'text-center num-fa',
        },
        {
          name: '__slot:status',
          title: 'وضعیت انتشار',
          sortField: 'status',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-left',
          dataClass: 'text-right nowrap',
          width: '1%',
        },

        {
          name: 'id',
          title: 'شناسه',
          sortField: 'id',
          titleClass: 'text-center',
          dataClass: 'text-center num-fa',
          width: '80px',
        },
      ],
      filters: [
        {
          name: 'unit',
          label: 'بخش',
          options() {
            return [
              {text: 'فنی', value: 't'},
              {text: 'فروش', value: 's'},
              {text: 'مالی', value: 'f'},
            ];
          }
        },
        {
          name: 'status',
          label: 'وضعیت انتشار',
          options: function () {
            return [
              {text: 'منتشر شده', value: 1},
              {text: 'منتشر نشده', value: 0}
            ];
          }
        },
      ],
      appendParams: {q: '', unit: '',status : ''},
      getSettingUnit: '',
      getSettingId: '',
      settings: [],
      selectionSettings: [],
      showNewInput: false,
      input: {key: '', val: ''}
    };
  },
  props: {
    user: {
      type: Object,
      required: true
    }
  },

  methods: {
    addToItems(setting){
      setting.value = setting.value + ',' + this.input.key + ':' + this.input.val
      this.storeItem(setting)

    },
    changeValue(e,setting,i,key){
      setting.value.split(',').map((s,index) => {
        if (index === i){
          if (key){
            setting.value = setting.value.replace(s,e.target.value + ":" + s.split(':')[1])
          }else{
            setting.value = setting.value.replace(s,s.split(':')[0] + ":" +e.target.value)
          }
        }
      })
    },
    addValue(e,setting) {
      setting.value += ',' + e.id
    },
    removeValue(e,setting) {
      let str = e.id
      if (setting.value.search(',' + e.id)){
        str = ',' + e.id
      }
      setting.value = setting.value.replace(str,'')
    },
    can: function (action) {
      let self = this;

      if (!self.user)
        return false;
      if (!self.user.role.permissions[self.model])
        return false;

      if (!self.user.role.permissions[self.model][action])
        return false;

      return true;
    },
    getSettings(){
      let self = this
      if (self.getSettingUnit){
        let url = self.apiUrl(true)
        axios['get'](url,{params: { unit: self.getSettingUnit,id: self.getSettingId}})
            .then((response) => {
              self.settings = response.data.settings
              self.selectionSettings = response.data.selectionSettings
            }).catch((error) => {
          if (error.response) {
            if (error.response.data.errors){
              let errors = '';
              for (const [key, value] of Object.entries(error.response.data.errors)) {
                errors += '<li>' + value + '</li>'
              }
              self.$root.toastr.error(errors);
            }else{
              self.$root.toastr.error(error.response.data.message);
            }
          }
        })
      }else{
        self.settings = []
      }

    },
    handleAction(action,id){
        switch (action) {
          case 'create':
            this.createItem()
            break;
          case 'update':
            this.editItem(id)
            break;
          case 'delete':
            this.deleteItem(id)
            break;
        }
    },
    resetFormData() {
      this.formData = {
        title: '',
        model: '',
        description: '',
        label: '',
        value: '',
        unit: '',
        type: '',
        status: true,
        value_objects: []
      }
    },
    async createItem() {
      let self = this
      await self.resetFormData()
      let modal = self.getVueComponentById(self, 'settingModel');
      if (modal && modal.show) {
        modal.show();
      }
    },
    getVueComponentById(obj, id) {
      let self = this;

      if (obj && obj.id === id) {
        return obj;
      }

      if (obj.$children) {
        for (var i in obj.$children) {
          var found = self.getVueComponentById(obj.$children[i], id);
          if (found) {
            return found;
          }
        }
      }
      return null;
    },
    storeItem(setting = null) {
      let self = this
      let url = self.apiUrl();
      let data = self.formData
      if (setting){
        data = setting
        url = self.apiUrl() + '/' + setting.id
        data._method = 'put'
      }
      axios['post'](url,data)
          .then(function (response) {
            self.loadingAjax = false;

            self.getSettings()
            if (setting){
              self.$root.toastr.success('تنظیمات مورد نظر با موفقیت ویرایش شد');
            }else{
              setTimeout(() => {
                $('#settingModel').modal('hide');
              },200)
            }
          })
          .catch(function (error) {
            self.loadingAjax = false;
            if (error.response.data.errors){
              let errors = '';
              for (const [key, value] of Object.entries(error.response.data.errors)) {
                errors += '<li>' + value + '</li>'
              }
              self.$root.toastr.error(errors);
            }else{
              self.$root.toastr.error(error.response.data.message);
            }
          });
    },
    deleteItem(selectedId) {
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
          axios['delete'](self.apiUrl() + '/' + selectedId)
              .then(function (response) {
                self.getSettings()
                self.loadingAjax = false;
                self.$root.toastr.success(response.data.message);
              })
              .catch(function (error) {
                self.loadingAjax = false;

                if (error.response) {
                  self.$root.toastr.error(error.response.data.message);
                }
              });
        }
      });
    },
    apiUrl(ajax = false){
      if (ajax){
        return this.$root.siteUrl + 'admin/report-settings?ctrl=ajax';
      }else{
        return this.$root.siteUrl + 'admin/report-settings';
      }
    }
  },
}
</script>

<style scoped>
.show-list-div {
  height: max-content;
  background: lightgrey;
}
  .ltr{
    direction: ltr;
  }
</style>
