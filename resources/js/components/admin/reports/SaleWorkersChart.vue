<template>
  <div>
    <div class="filter-bar">
      <div class="form-inline">
        <button class="btn btn-secondary" :title="full ? 'حالت عادی' : 'تمام صفحه'" @click="fullScreen">
          <i :class="'fa ' + (full ? 'fa-compress' : 'fa-expand')"></i>
        </button>
        <div class="float-left">
          <button v-for="type in types"
              :class="['btn float-right ml-1', selectedTypes.includes(type) ? 'btn-primary' : 'btn-outline-primary']"
              @click.prevent="filterType(type)">
            {{ contractTypesSelection[type].title }}
          </button>
          <input @change="filterDate()" class="form-control float-right ml-2" placeholder="سال مالی؟" v-model="year" type="number" />
          <button
              :class="['btn float-right ml-1', period === 'm' ? 'btn-primary' : 'btn-outline-primary']"
              @click.prevent="filterDate('m')">
            ماهیانه
          </button>
          <button
              :class="['btn float-right ml-1', period === 's' ? 'btn-primary' : 'btn-outline-primary']"
              @click.prevent="filterDate('s')">
            فصلی
          </button>

          <button
              :class="['btn float-right ml-1', period === 'y' ? 'btn-primary' : 'btn-outline-primary']"
              @click.prevent="filterDate('y')">
            کلی
          </button>
        </div>
        <div class="float-right ml-2">
          <select class="form-control" v-model="sales_expert_id" @change="getData">
            <option value="">کارشناس فروش</option>
            <option
                v-for="user in users"
                :value="user.id"
                :class="!user.active ? 'text-danger' : ''"
            >
              {{user.name}}
            </option>
          </select>
          <select class="form-control" v-model="seller_type" @change="getData">
            <option value="">نوع فروشگاه</option>
            <option value="net_market">فروشگاه اینترنتی</option>
            <option value="physical_market">فروشگاه فیزیکی</option>
          </select>
<!--          <select class="form-control" v-model="category" @change="getData">-->
<!--            <option value="">دسته بندی</option>-->
<!--            <option-->
<!--                v-for="cat in categories"-->
<!--                :value="cat.id"-->
<!--                :class="cat.status !== 'p' ? 'line-through' : ''"-->
<!--            >-->
<!--              {{cat.name}}-->
<!--            </option>-->
<!--          </select>-->
        </div>
      </div>
    </div>
    <div v-if="loading" class="spinner-border m-3">
      <span class="sr-only"></span>
    </div>
    <template v-else>
      <div v-if="items.length && !items[0].season && !items[0].month" class="col-lg-8 col-tm-8 col-md-8 col-sm-12 col-xs-12 table-responsive">
        <table  class="table table-bordered text-center table-striped">
          <thead style="background: rgb(180, 230, 191);">
            <tr>
              <td>عنوان / مقدار</td>
              <td v-for="head in tableHeaders">{{head.label}}</td>
            </tr>
          </thead>
          <tbody class="num-fa">
          <template>
            <tr  v-for="(row,index) in items" :key="index" :class="contractTypes[index].class">
              <td class="vertical-align-middle">{{contractTypes[index].title}}</td>
              <td>{{(row.total_count ? '(' + row.total_count + ') ' : '') + row.total}}</td>
              <td>{{(row.new_count ? '(' + row.new_count + ') ' : '') + row.new}}</td>
              <td>{{(row.not_extended_sales_count ? '(' + row.not_extended_sales_count + ') ' : '') + row.not_extended_sales}}</td>
              <td>{{(row.return_count ? '(' + row.return_count + ') ' : '') + row.return}}</td>
              <td>{{row.ndr}}</td>
            </tr>
          </template>
          </tbody>
        </table>
      </div>
      <div v-else-if="items.length && items[0].season" class="table-responsive">
        <table class="table table-bordered text-center table-striped">
          <thead style="background: rgb(180, 230, 191);">
            <tr>
              <td >نوع / ماه</td>
              <td class="bg-info">فروش</td>
              <td  v-for="session in seasons">{{session}}</td>
            </tr>
          </thead>
          <tbody class="num-fa">
          <template>
            <tr v-for="(t) in contractTypes" :class="t.class">
              <td style="vertical-align: middle;">
                <span class="d-block">{{t.title}}</span>
              </td>
              <td  class="bg-info">
                <span v-for="rowName in rowNames" class="d-block">{{rowName}}</span>
              </td>
              <td  v-for="season in seasons">
                  <template v-for="(item,i) in getSeasonData(season,t)">
                    <template v-for="head in tableHeaders">
                      <div class="align-content-between" v-if="item.key === t.key">
                        <span>{{(item[head.title + '_count'] ? '(' + item[head.title + '_count'] + ') ' : '') +  item[head.title]}}</span>
                      </div>
                    </template>
                  </template>
              </td>
            </tr>
          </template>
          </tbody>
        </table>
      </div>
      <div v-else-if="items.length && items[0].month" class="table-responsive">
        <table class="table table-bordered text-center table-striped">
          <thead style="background: rgb(180, 230, 191);">
          <tr>
            <td>نوع / ماه</td>
            <td class="bg-info">فروش</td>
            <td v-for="month in months">{{month}}</td>
          </tr>
          </thead>
          <tbody class="num-fa">
          <template>
            <tr v-for="(t) in contractTypes" :class="t.class">
              <td style="vertical-align: middle;">
                <span class="d-block">{{t.title}}</span>
              </td>
              <td class="bg-info">
                <span v-for="rowName in rowNames" class="d-block" style="white-space: nowrap;">{{rowName}}</span>
              </td>
              <td v-for="month in months" style="white-space: nowrap;">
                <template v-for="(item,i) in getMonthData(month,t)">
                  <template v-for="head in tableHeaders">
                    <div class="align-content-between" v-if="item.key === t.key">
                      <span>{{(item[head.title + '_count'] ? '(' + item[head.title + '_count'] + ') ' : '') +  item[head.title]}}</span>
                    </div>
                  </template>
                </template>
              </td>
            </tr>
          </template>
          </tbody>
        </table>
      </div>
      <div v-if="items.length && charts" class="row w-100">
        <template v-for="(chart,chartIndex) in charts">
          <sales-chart
            :title="contractTypesSelection[chartIndex].title"
            :wid="items[0].month ? 'full' : 'not full'"
            :datasets="chart"
            :labels="labels"
          ></sales-chart>
        </template>
      </div>
    </template>
  </div>
</template>
<script>
import axios from "axios";
import SalesChart from "./SalesChart";
export default {
  name: "sales-workers-chart",
  components: {SalesChart},
  data(){
    return {
      loading: false,
      full: false,
      period: 's',
      rowNames: ['کل','جدید','تمدید نشده','عودت وجه','NDR'],
      sales_expert_id: '',
      seller_type: '',
      category: '',
      types: ['membership','banner','it_takhfif'],
      selectedTypes: ['banner', 'membership','it_takhfif'],
      seasons: ['بهار','تابستان','پاییز','زمستان'],
      months: ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'],
      tableHeaders: [
          {title: 'total',label: 'کل'},
          {title: 'new',label: 'جدید'},
          {title: 'not_extended_sales',label: 'تمدید نشده'},
          {title: 'return',label: 'عودت وجه'},
          {title: 'ndr',label: 'NDR'}
      ],
      year: '',
      items: [],
      charts: [],
      labels: [],
      contractTypesSelection: {
        membership : {title: 'پنل' ,class: '',key: 0},
        banner: {title: 'بنر',class: '',key: 1},
        it_takhfif: {title: 'آی تی تخفیف',class: '',key: 2},
      },
      contractTypes: {
        0 : {key: 'membership',title: 'پنل' ,class: ''},
        1 : {key: 'banner',title: 'بنر',class: ''},
        2 : {key: 'it_takhfif',title: 'آی تی تخفیف',class: ''},
        3 : {key: 'totals',title: 'مجموع و میانگین',class: 'bg-warning-light'}
      },
    }
  },
  props: {
    user: {
      type: Object,
      required: true
    },
    users: {
      type: Array,
      required: false,
      default: () => {
        return []
      }
    },
    categories: {
      type: Array,
      required: false,
      default: () => {
        return []
      }
    }
  },
  mounted() {
    this.getData()

  },
  methods: {
    fullScreen(){
      this.full = !this.full
      $('.admin-sidebar').toggleClass("d-none")
      $('.admin-content').toggleClass("col-xl-10 col-lg-10 col-md-9 col-sm-12")
    },
    getSeasonData(s){
      return this.items.filter(se => se.season === s).length ? this.items.filter(se => se.season === s)[0].items : []
    },
    getMonthData(m){
      return this.items.filter(se => se.month === m).length ? this.items.filter(se => se.month === m)[0].items : []
    },
    async getData(p){
      let self = this;
      self.loading = true
      self.showChart = false
      if (!self.selectedTypes.length){
        self.$root.toastr.error('لطفا یک نوع قرارداد را انتخاب کنید')
        self.loading = false
        self.items = []
        return
      }
      let params = {
        period: self.period,
        year: self.year,
        types: self.selectedTypes,
        sales_expert_id : self.sales_expert_id,
        seller_type: self.seller_type,
        category: self.category
      }
      if (p) params = {...params,...p}
      await axios.get(this.apiUrl,{params})
          .then(async (res) => {
            self.charts = res.data.charts
            self.labels = res.data.labels
            self.showChart = true
            self.items = res.data.items
            self.period = res.data.period
            self.year = res.data.year
            self.loading = false
          }).catch((e) => {
            self.items = []
            let err = e.response.data ? e.response.data.message : 'مشکلی در ارتباط با سرور وجود دارد'
            self.$root.toastr.error(err)
            self.loading = false
          })
    },
     filterDate(d) {
      if (d === 'm' && this.period !== 'm' && !this.full) this.fullScreen()
      this.period = d;
      this.getData()
    },
    filterType(t) {
      const self = this
      if (self.selectedTypes.includes(t)){
        self.selectedTypes = self.selectedTypes.filter(tt => tt !== t)
        delete self.contractTypes[self.contractTypesSelection[t].key];
      }else{
        self.selectedTypes.push(t)
        const type = self.contractTypesSelection[t]
        self.contractTypes[self.contractTypesSelection[t].key] = {key: t,title: type.title,class: type.title}
      }
      this.getData()
    },
    convertToFarsiDigits(str) {
      let search = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"];
      let replace = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹",];

      return str.replaceArray(search, replace);
    },
  },
  computed: {
    apiUrl() {
        return this.$root.siteUrl + 'admin/reports/sales-chart?ctrl=ajax';
    }
  },
}
</script>

