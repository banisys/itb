<template>
  <div>
    <my-list
        :init-data="initData"
        id="top-banner"
        ref="TopBannerList"
        model="TopBanner"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :hidden-params-bar="hiddenShowParams"
        :default-custom-actions="['view','update','delete']"
        search
        :per-pages="[10, 20, 50]"
        table-class="table-responsive table-sm table-hover"
        :filters="filters"
        detail-row-component="top-banner-detail-row"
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
      <template slot="desktop_image" slot-scope="props">
        <img v-if="props.rowData.desktop_jpg_url" class="top-banner-img"
             :src="baseImageUrl + props.rowData.id + '/' +  props.rowData.desktop_jpg_url"
        />
      </template>
      <template slot="mobile_image" slot-scope="props">
        <img v-if="props.rowData.mobile_jpg_url" class="top-banner-img"
             :src="baseImageUrl + props.rowData.id + '/' +  props.rowData.mobile_jpg_url"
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
      <template slot="creator" slot-scope="props">
        <template v-if="props.rowData.creator">
          {{props.rowData.creator.name}}
        </template>
      </template>
      <div slot="top" v-if="loadingAjax" class="loading-ajax">...</div>
    </my-list>
  </div>
</template>
<style>
 .top-banner-img {
   max-width: 150px;
   max-height: 100px;
 }
</style>
<script>
import Vue from 'vue';
import TopBannerDetailRow from './DetailRow';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
Vue.component('top-banner-detail-row', TopBannerDetailRow);
export default {
  components: {datePicker: () => import('vue-persian-datetime-picker'),vSelect},
  name: "SiteFaqList",
  data: function() {
    let self = this;
    return {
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
          name: 'title',
          title: 'عنوان',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center num-fa'
        },
        {
          name: '__slot:desktop_image',
          title: 'تصویر دسکتاپ',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center num-fa'
        },
        {
          name: '__slot:mobile_image',
          title: 'تصویر موبایل',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center num-fa'
        },
        {
          name: 'created_at',
          title: 'تاریخ ایجاد',
          sortField: 'created_at',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center num-fa en',
          width: '10%',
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
      appendParams: {per_page: 10, q: '',start_date_time: '',end_date_time: '',status : ''},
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
  },
  methods : {
    updateDate(type){
      if (type === 'start'){
        this.appendParams.start_date_time = this.startDateTime
      }else{
        this.appendParams.end_date_time = this.endDateTime
      }
      this.$refs.TopBannerList.$refs.vuetable.refresh()
    },
    publishItem: function (data, index,key) {
      let self = this;
      let params = {
        'status': key
      }
      axios['post'](self.$root.siteUrl + 'admin/top-banners/' + data.id + '/publish', params).then(res => {
        self.$root.toastr.success('بروزرسانی با موفقیت انجام شد.');
        this.$refs.TopBannerList.$refs.vuetable.refresh()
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
    }
  },
  computed: {
    apiUrl: function () {
      return this.$root.siteUrl + 'admin/top-banners';
    },
    baseImageUrl: function (){
      return this.$root.siteUrl + 'storage/top-banners/'
    }
  },
  mounted() {

  }
}
</script>
