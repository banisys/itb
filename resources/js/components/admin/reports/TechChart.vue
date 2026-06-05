<template>
  <div class="text-center">
    <div v-if="loading" class="spinner-border m-3">
      <span class="sr-only"></span>
    </div>
    <template v-else>
      <div v-if="rows.length" class="row mt-2" style="margin-right: 0;margin-left: 0">
        <h1 class="col-form-label w-100 pr-2 text-center mb-3 h1">
          وضعیت عملکرد {{user.text ? user.text : 'من'}}
        </h1>
        <div class="col-lg-6 col-tm-6 col-md-6 col-sm-12 col-xs-12">
          <line-chart
              v-if="showChart"
              :chart-data="chartData"
              :options="chartOptions"
          ></line-chart>
        </div>
        <div class="col-lg-6 col-tm-6 col-md-6 col-sm-12 col-xs-12 table-responsive">
          <table class="table table-bordered text-center table-striped">
            <thead>
            <tr>
              <td colspan="1" class="bg-dark"></td>
              <td colspan="3" style="background: #b4e6bf">کالای سنتی</td>
              <td colspan="4" style="background: #4ad1d1">کالای رباتی</td>
            </tr>
            <tr>
              <td>{{!date ? 'ماه' : 'روز'}}</td>
              <td>ساخت</td>
              <td>ویرایش</td>
              <td>اتصال</td>
              <td>رد موقت</td>
              <td>رد دائم</td>
              <td>اتصال</td>
              <td>ایجاد</td>
            </tr>
            </thead>
            <tbody class="num-fa">
            <template>
              <tr  v-for="(row,index) in rows">
                <td>{{row.j_date}}</td>
                <td>{{row.m_created}}</td>
                <td>{{row.m_updated}}</td>
                <td>{{row.m_pricing}}</td>
                <td>{{row.b_temporary_rejection}}</td>
                <td>{{row.b_permanent_rejection}}</td>
                <td>{{row.b_joined}}</td>
                <td>{{row.b_created}}</td>
              </tr>
              <tr class="bg-warning-light">
                <td>مجموع</td>
                <td>{{totals.m_created ? totals.m_created : 0}}</td>
                <td>{{totals.m_updated ? totals.m_updated : 0}}</td>
                <td>{{totals.m_pricing ? totals.m_pricing : 0}}</td>
                <td>{{totals.b_temporary_rejection ? totals.b_temporary_rejection : 0}}</td>
                <td>{{totals.b_permanent_rejection ? totals.b_permanent_rejection : 0}}</td>
                <td>{{totals.b_joined ? totals.b_joined : 0}}</td>
                <td>{{totals.b_created ? totals.b_created : 0}}</td>
              </tr>
              <tr class="bg-primary">
                <td colspan="7">مجموع امتیازات</td>
                <td>{{totalScore}}</td>
              </tr>
            </template>
            </tbody>
          </table>
        </div>
        <hr />
      </div>
      <div v-else-if="my && rows.length" class="text-lg-center p-5">
        <p>در این بازه فعالیتی نداشتم</p>
      </div>
    </template>
  </div>
</template>

<script>
import LineChart from '../../LineChart';
import axios from 'axios';

export default {
  components: {LineChart},
  name: "tech-chart",
  computed: {
    apiUrl() {
        return this.$root.siteUrl + 'admin/reports/tech-workers-chart?ctrl=ajax';
    }
  },
  data(){
    let self = this;
    return {
      loading: false,
      botData: [],
      manData: [],
      rows: [],
      totals: [],
      totalScore: 0,
      chartData: {
        labels: [],
        datasets: []
      },
      showChart: false,
      chartOptions: {
        tooltips: {
          intersect: false,
          enabled: true,
          callbacks: {
            title: ((tooltipItems, data) => {
              return self.convertToFarsiDigits(tooltipItems[0].xLabel);
            }),
            labelColor: function (tooltipItem, chart) {
              let col = chart.config.data.datasets[tooltipItem.datasetIndex].borderColor;

              return {
                borderColor: col,
                backgroundColor: col
              };
            },
          }
        },
        title: {
          display: true,
          text: 'نمودار عملکرد ' + (this.user.text ? this.user.text : 'من')
        },
        responsive: true,
        maintainAspectRatio: false,
        animation: {
          duration: 10
        },
        scales: {
          xAxes: [{
            gridLines: {
              borderDash: [2, 2],
              color: "#dddddd"
            },
            ticks: {
              fontSize: 13,
              fontStyle: 'bold',
              callback: function (value, index, values) {
                return self.convertToFarsiDigits(value);
              }
            }
          }],
          yAxes: [{
            gridLines: {
              borderDash: [2, 2],
              color: "#dddddd"
            },
            ticks: {
              fontSize: 13,
              fontStyle: 'bold',
              precision: 0,
              callback: function (value, index, values) {
                return self.convertToFarsiDigits(value.toLocaleString());
              }
            }
          }]
        },
      },
    }
  },
  mounted() {
    this.getData()
  },
  props: {
    user: {
      type: Object,
      required: true
    },
    date: {
      type: String,
      required: true
    },
    my: {
      type: Boolean,
      required: false
    }
  },
  watch: {
    date: function (){
      this.getData()
    }
  },
  methods: {
    getData(){
      let self = this;
      self.loading = true
      self.showChart = false
      axios.get(this.apiUrl,{params: {user_id: self.user.value, date: self.date}})
        .then(async (res) => {
          self.totalScore = res.data.totalScore
          self.totals = res.data.totals
          self.rows = res.data.rows
          self.chartData.labels = res.data.labels.reverse()
          self.chartData.datasets = res.data.datasets.reverse()
          self.showChart = true
        }).catch((e) => {
          this.$root.toastr.error('مشکلی در ارتباط با سرور وجود دارد')
        })
        setTimeout(() => {
          self.loading = false
        },500)
    },
    convertToFarsiDigits(str) {
      let search = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"];
      let replace = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹",];

      return str.replaceArray(search, replace);
    },
  }
}
</script>

<style scoped>
  hr {
    height: 2px;
    width: 100%;
    color: #5eb572;
  }
  .table tr td, .table tr th{
    border: 1px solid lightgrey !important;
  }
  .table th, .table td {
    padding: 0.25rem;
  }
</style>