<template>
  <div>
    <my-list
        :init-data="initData"
        id="contact-faq-list"
        ref="ContactFaqList"
        model="ContactFaq"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :hidden-params-bar="hiddenShowParams"
        :default-custom-actions="['view', 'delete']"
        search
        :per-pages="[10, 20, 50]"
        table-class="table-responsive table-sm table-hover"
        :filters="filters"
        detail-row-component="contact-faq-detail-row"
        @row-clicked="showDetailRow"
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
      <template slot="checked" slot-scope="props">
        <template  v-if="can('status')">
          <a :class="'custom-actions d-inline-block mr-1 btn btn-sm '+ (props.rowData.status ? 'btn-success' : 'btn-danger')"
             @click.prevent="publishItem(props.rowData, props.rowIndex,props.rowData.status ? 0 : 1)"
          >
            <i :class="'fa ' + (props.rowData.status ? 'fa-check-circle' : 'fa-times-circle')"></i>
          </a>
        </template>
        <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
              <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
        </span>
      </template>
      <template slot="contact_questioner" slot-scope="props">
        <template v-if="props.rowData.questioner">
          {{props.rowData.questioner.name}}
        </template>
      </template>
      <template slot="contact_questioner" slot-scope="props">
        <template v-if="props.rowData.questioner">
          {{props.rowData.questioner.name}}
        </template>
      </template>
      <template slot="contact_questioner" slot-scope="props">
        <template v-if="props.rowData.questioner">
          {{props.rowData.questioner.name}}
        </template>
      </template>
      <div slot="top" v-if="loadingAjax" class="loading-ajax">...</div>
    </my-list>
  </div>
</template>

<script>
import Vue from 'vue';
import ContactFaqDetailRow from './ContactFaqDetailRow';
Vue.component('contact-faq-detail-row', ContactFaqDetailRow);
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
export default {
  components: {datePicker: () => import('vue-persian-datetime-picker'),vSelect},
  name: "ContactFaqList",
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
      fields: [
        // {
        //   name: '__sequence',
        //   title: 'ردیف',
        //   titleClass: 'text-center',
        //   dataClass: 'text-center num-fa',
        //   width: '1%',
        // },
        {
          name: '__slot:contact_questioner',
          title: 'پرسش از',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center num-fa'
        },
        {
          name: 'tel',
          title: 'شماره تماس',
          sortField: 'tel',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center num-fa'
        },
        {
          name: 'email',
          title: 'ایمیل',
          sortField: 'email',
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
          name: '__slot:checked',
          title: 'وضعیت بررسی',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
          width: '5%',
        },
        {
          name: '__slot:custom-actions',
          title: 'عملیات',
          titleClass: 'text-left',
          dataClass: 'text-center nowrap',
          width: '5%',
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
      appendParams: {per_page: 10, q: '',start_date_time: '',end_date_time: '',status : ''},
      paginationData: null,
      selectedCount: 0,
      filters: [
        {
          name: 'status',
          label: 'وضعیت بررسی',
          options: function () {
            return [
              {text: 'بررسی شده', value: 1},
              {text: 'بررسی نشده', value: 0},
            ];
          }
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
    showDetailRow(row){
      if (!row.status){
        this.publishItem(row,null,1)
      }
    },
    updateDate(type){
      if (type === 'start'){
        this.appendParams.start_date_time = this.startDateTime
      }else{
        this.appendParams.end_date_time = this.endDateTime
      }
      this.$refs.ContactFaqList.$refs.vuetable.refresh()
    },
    removeParam(val){
      this.selectedCategories = this.selectedCategories.filter(c => c.value !== val)
      this.category_ids = this.category_ids.filter(c => c !== val)
    },
    getVueTable() {
      if (this.$children[0] && this.$children[0].$refs) {
        return this.$children[0].$refs.vuetable;
      }

      return null;
    },
    publishItem: function (data, index,key) {
      let self = this;
      let params = {
        'status': key
      }
      axios['post'](self.$root.siteUrl + 'admin/contact-faqs/' + data.id + '/publish', params).then(res => {
        if (index){
          self.$root.toastr.success('بروزرسانی با موفقیت انجام شد.');
        }
        this.$refs.ContactFaqList.$refs.vuetable.refresh()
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

  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/contact-faqs';
    }
  },
}
</script>

<style scoped>

</style>
