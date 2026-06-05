<template>
  <div>
    <div>
      <div class="filter-bar">
        <div class="form-inline">
          <div class="float-left">
            <button :class="['btn float-left ml-1', date === '' ? 'btn-primary' : 'btn-outline-primary']"
                    @click.prevent="filterDate('')">
              همه
            </button>
            <button
                :class="['btn float-right ml-1', date === 'lm' ? 'btn-primary' : 'btn-outline-primary']"
                @click.prevent="filterDate('lm')">
              ماه گذشته
            </button>
            <button
                :class="['btn float-right ml-1', date === 'tm' ? 'btn-primary' : 'btn-outline-primary']"
                @click.prevent="filterDate('tm')">
              این ماه
            </button>
            <button
                :class="['btn float-right ml-1', date === 'lw' ? 'btn-primary' : 'btn-outline-primary']"
                @click.prevent="filterDate('lw')">
              هفته گذشته
            </button>
            <button
                :class="['btn float-right ml-1', date === 'tw' ? 'btn-primary' : 'btn-outline-primary']"
                @click.prevent="filterDate('tw')">
              این هفته
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="card">
        <template v-if="allUsers" v-for="(user) in allUsers">
            <tech-chart
                :key="user.id"
                :user="user"
                :date="date"
                :my="my"
            ></tech-chart>
        </template>
    </div>
  </div>
</template>

<script>
import TechChart from "./TechChart";
export default {
  name: 'admin-report-tech-workers-chart',
  components: {TechChart},
  props: {
    user: {
      type: Object,
      required: true
    },
    allUsers: {
      type: Array | Object,
      required: false
    },
    my: {
      type: Boolean,
      required: false
    }
  },
  data(){
    return {
      loadingAjax: false,
      date: 'tw',
    }
  },
  methods: {
    async filterDate(d) {
      this.date = d;
    },
    convertToFarsiDigits(str) {
      let search = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"];
      let replace = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹",];

      return str.replaceArray(search, replace);
    },
  },
  computed: {
    apiUrl() {
      if (this.my){
        return this.$root.siteUrl + 'admin/reports/tech-workers-my-chart?ctrl=ajax';
      }else{
        return this.$root.siteUrl + 'admin/reports/tech-workers-chart?ctrl=ajax';
      }
    }
  },
}
</script>

<style scoped>
</style>