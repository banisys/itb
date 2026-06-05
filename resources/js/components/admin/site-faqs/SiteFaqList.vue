<template>
  <div>
    <my-list
        :init-data="initData"
        id="site-faq-list"
        ref="SiteFaqList"
        model="SiteFaq"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :hidden-params-bar="hiddenShowParams"
        :default-custom-actions="['view']"
        search
        :per-pages="[10, 20, 50]"
        table-class="table-responsive table-sm table-hover"
        :filters="filters"
        detail-row-component="site-faq-detail-row"
    >
      <template slot="filters" class="filters">

        <date-picker
            v-model="startDateTime"
            display-format="jYYYY/jM/jD HH:mm"
            label="از تاریخ"
            format="jYYYY/jM/jD HH:mm"
            type="datetime"
            clearable
            :jumpMinute="5" round-minute
            @input="updateDate('start')"
        />
        <date-picker
            v-model="endDateTime"
            display-format="jYYYY/jM/jD HH:mm"
            label="تا تاریخ"
            format="jYYYY/jM/jD HH:mm"
            type="datetime"
            clearable
            :jumpMinute="5" round-minute
            @input="updateDate('end')"
        />
      </template>
      <template slot="publish" slot-scope="props">
        <template  v-if="can('status')">
          <a v-for="(stat,key) in statuses" href="#"
             :title="stat.title"
             :class="'custom-actions d-inline-block mr-1 btn btn-sm ' + (props.rowData.status == key ? stat.selectedColor : stat.color)"
             @click.prevent="publishItem(props.rowData, props.rowIndex,key)">
            <i :class="'fa ' + stat.icon"></i>
          </a>
        </template>
        <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
              <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
        </span>
      </template>
      <template slot="edit" slot-scope="props">
        <button v-if="can('update')"
                title="ویرایش پرسش"
                class="custom-actions btn btn-sm btn-primary"
                @click.prevent="editItem(props.rowData, props.rowIndex)">
          <i class="it it-edit-icon"></i>
        </button>
      </template>
      <template slot="top">
        <a v-if="can('create', 'SiteFaq')" class="btn btn-primary" @click="showSiteFaqModal('new')">ایجاد پرسش جدید</a>
      </template>
      <template slot="creator" slot-scope="props">
        <template v-if="props.rowData.creator">
          {{props.rowData.creator.name}}
        </template>
      </template>
      <div slot="top" v-if="loadingAjax" class="loading-ajax">...</div>
    </my-list>
    <div id="site-faq-modal" class="modal fade" tabindex="-1" role="dialog"
         aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{faqId ? 'ویرایش پرسش' : 'پرسش جدید'}}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body table-primary">
            <div class="container p-2">
                <div class="col-lg-6 col-md-6 col-tm-12 pr-0 mb-3">
                  <label for="subject">موضوع پیام</label>
                  <v-select
                      v-model="selectedSubject"
                      :options="subjects"
                      class="form-select bg-white"
                      :searchable="false"
                      :placeholder="subjectPlaceholder"
                      value="value"
                      label="text"
                      dir="rtl">
                  </v-select>
              </div>
              <div class="form-group">
                <div class="row">
                  <div class="col-12 mb-3">
                    <label for="question">شرح سوال: </label>
                    <textarea class="form-control bg-light-gray"
                        style="resize: none;height: 75px"
                        v-model="question"
                        placeholder="شرح پرسش را اینجا بنویسید...">
                    </textarea>
                  </div>
                </div>
              </div>
            </div>
            <div class="container">
                <div class="row">
                  <div class="col-12 mb-3">
                    <label for="question">شرح پاسخ: </label>
                    <textarea class="form-control bg-light-gray"
                        style="resize: none;height: 150px"
                        v-model="answer"
                        placeholder="پاسخ پرسش را اینجا بنویسید...">
                    </textarea>
                  </div>
                </div>
            </div>
            <!-- list-view -->
          </div>
          <div class="modal-footer">
            <button class="btn btn-primary" @click="sendSiteFaq()">ارسال</button>
            <button class="btn btn-danger" @click="closeModal()">انصراف</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Vue from 'vue';
import SiteFaqDetailRow from './SiteFaqDetailRow';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
Vue.component('site-faq-detail-row', SiteFaqDetailRow);
export default {
  components: {datePicker: () => import('vue-persian-datetime-picker'),vSelect},
  name: "SiteFaqList",
  data: function() {
    let self = this;
    return {
      faq: '',
      question: '',
      answer: '',
      faqId: '',
      selectedSubject:'',
      subjectPlaceholder : "انتخاب موضوع",
      mounted: false,
      hiddenShowParams: ['start_date_time','end_date_time'],
      startDateTime: '',
      endDateTime: '',
      init: false,
      loadingAjax: false,
      statuses: {
        'p': {selectedColor: 'btn-success',title: 'منتشر شده',color: 'btn-outline-success', icon: 'fa-check-circle'},
        'u': {selectedColor: 'btn-warning',title: 'منتظر بررسی',color: 'btn-outline-warning', icon: 'fa-clock-o'},
        's': {selectedColor: 'btn-danger',title: 'رد شده',color: 'btn-outline-danger', icon: 'fa-times-circle'},
      },
      fields: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center num-fa',
          width: '1%',
        },
        {
          name: '__slot:creator',
          title: 'کاربر',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center num-fa'
        },
        {
          name: 'subject.text',
          title: 'موضوع پرسش',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center num-fa'
        },
        {
          name: 'created_at',
          title: 'تاریخ پرسش',
          sortField: 'created_at',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center num-fa en',
        },
        {
          name: '__slot:publish',
          title: 'انتشار',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
          width: '10%',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-left',
          dataClass: 'text-center nowrap',
          width: '1%',
        },
        {
          name: '__slot:edit',
          title: 'ویرایش',
          titleClass: 'text-left',
          dataClass: 'text-center nowrap',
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
      css: {
        table: {
          tableClass: 'table',
          ascendingIcon: 'fa fa-sort-asc',
          descendingIcon: 'fa fa-sort-desc'
        },
        pagination: {
          wrapperClass: 'pagination',
          activeClass: 'active',
          disabledClass: 'disabled',
          pageClass: 'page',
          linkClass: 'link',
          icons: {
            first: 'fa fa-angle-double-right',
            prev: 'fa fa-angle-right',
            next: 'fa fa-angle-left',
            last: 'fa fa-angle-double-left',
          },
        },
        icons: {
          first: 'glyphicon glyphicon-step-backward',
          prev: 'glyphicon glyphicon-chevron-left',
          next: 'glyphicon glyphicon-chevron-right',
          last: 'glyphicon glyphicon-step-forward',
        },
      },
      appendParams: {per_page: 10, q: '',start_date_time: '',end_date_time: '',subject_id: '',status : ''},
      paginationData: null,
      selectedCount: 0,
      filters: [
        {
          name: 'status',
          label: 'وضعیت انتشار',
          options: function () {
            return [
              {text: 'منتشر شده', value: 'p'},
              {text: 'رد شده', value: 's'},
              {text: 'منتظر بررسی', value: 'u'},
            ];
          }
        },
        {
          name: 'subject_id',
          label: 'موضوع پیام',
          options: function () {
            return self.subjects;
          },
        },
      ],
    };
  },
  props: {
    'init-data': {
      type: Object,
    },
    'user': {
      type: Object,
      required: true
    },
    'subjects': {
      type: Array,
      required: true
    },
  },
  methods : {
    updateDate(type){
      if (type === 'start'){
        this.appendParams.start_date_time = this.startDateTime
      }else{
        this.appendParams.end_date_time = this.endDateTime
      }
      this.$refs.SiteFaqList.$refs.vuetable.refresh()
    },
    sendSiteFaq(){
      let self = this;
      let data = {
        subject_id: this.selectedSubject ? this.selectedSubject.value : null,
        question: this.question,
        answer: this.answer,
        faqId: this.faqId
      }
      axios['post'](self.$root.siteUrl + 'admin/site-faqs-store', data).then(res => {
        self.success = true;
        let msg = 'پرسش و پاسخ مورد نظر با موفقیت ایجاد شد.';
        if(this.faqId){
          msg = 'پرسش و پاسخ مورد نظر با موفقیت ویرایش شد.';
        }
        self.$swal(msg, '', 'success');
        this.$refs.SiteFaqList.$refs.vuetable.refresh()
        $('#site-faq-modal').modal('hide');
      }).catch(function (error) {
        let msg = '';
        let errors = [];
        if (error.response && error.response.data && error.response.data.errors) {
          for (let attr in error.response.data.errors) {
            errors.push(error.response.data.errors[attr]);
          }
          msg = errors.join('<br />');
        }

        self.$swal('', msg, 'error');
      })
    },
    resetModalData(data) {
      this.selectedSubject = (data !== null  ? data.subject : null);
      this.question = (data !== null ? data.question : null);
      this.answer = (data !== null ? data.answer : null);
      this.faqId = (data !== null ? data.id : null);
    },
    editItem (data, index) {
      this.resetModalData(data);
      this.showSiteFaqModal();
    },
    closeModal(){
      $('#site-faq-modal').modal('hide');
    },
    publishItem: function (data, index,key) {
      let self = this;
      let params = {
        'status': key
      }
      axios['post'](self.$root.siteUrl + 'admin/site-faqs/' + data.id + '/publish', params).then(res => {
        self.$root.toastr.success('بروزرسانی با موفقیت انجام شد.');
        this.$refs.SiteFaqList.$refs.vuetable.refresh()
      }).catch(function (error) {
        let msg = '';
        let errors = [];
        if (error.response && error.response.data && error.response.data.errors) {
          for (let attr in error.response.data.errors) {
            errors.push(error.response.data.errors[attr]);
          }
          msg = errors.join('<br />');
        }
        self.$swal('', msg, 'error');
      })
      // return this.$children[0].publishItem(data, index);
    },
    can: function (action, model) {
      if (this.$children[0]) {
        return this.$children[0].can(action, model);
      }

      return false;
    },
    showSiteFaqModal(type) {
      if (type == 'new'){
        this.resetModalData(null)
        $('#site-faq-modal').modal();
      }else {
        $('#site-faq-modal').modal();
      }
    }

  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/site-faqs';
    }
  },
  mounted() {

  }
}
</script>
