<template>

  <div v-if="loading" class="spinner-border m-3">
    <span class="sr-only"></span>
  </div>
  <div v-else :class="wid === 'full' ? 'col-12' : 'col-lg-6 col-tm-6 col-md-6 col-sm-12 col-xs-12'">
    <h1 class="col-form-label w-100 pr-2 text-center pb-0 h1 mb-0">فروش {{title}}</h1>
    <line-chart
        v-if="chartData.datasets.length"
        :chart-data="chartData"
        :options="chartOptions"
    ></line-chart>
  </div>
</template>

<script>
import LineChart from '../../LineChart';

export default {
  components: {LineChart},
  name: "sales-chart",
  data(){
    let self = this;
    return {
      loading: false,
      chartData: {
        labels: [],
        datasets: []
      },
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
          display: false,
          // text: this.title ? this.title : ''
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
      }
    }
  },
  mounted(){

    this.chartData.labels = this.labels
    this.chartData.datasets = this.datasets
  },
  props: {
    datasets: {
      type: Array,
      required: true
    },
    labels: {
      type: Array,
      required: true
    },
    title: {
      type: String,
      required: true
    },
    wid: {
      type: String,
      required: true
    }
  },
  methods: {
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