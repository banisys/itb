<template>
  <div>
    <div class="bg-white shadow-sm rounded">
      <div class="p-3">
        <div class="text-center g-s">
          <div class="text-sm">
            {{ title }}
          </div>
          <div class="g-sc num-fa text-secondary">
            {{ Math.ceil(changeableScore) }}
          </div>
          <div class="mb-2"
               @mouseleave="onRatingLeave()"
               style="min-height: 27px;" dir="rtl">
            <star-rating
                :rtl="true"
                class="star-rating-box justify-content-center"
                :animate="true"
                :star-size="25"
                :read-only="false"
                :active-color="[
                                   '#ce1d24',
                                   '#ff9e00',
                                   '#e9bc00',
                                   '#66b31d',
                                   '#0c812a',
                                   ]"
                :active-border-color="
                               [
                                   '#F6546A',
                                   '#a8c3c0'
                                   ]"
                :border-width="4"
                :star-points="[23,2, 14,17, 0,19, 10,34, 7,50, 23,43, 38,50, 36,34, 46,19, 31,17]"
                :clearable="false"
                :rounded-corners="true"
                :show-rating="false"
                :increment="1"
                :fixed-points="2"

                v-model="changeableScore"
                @current-rating="showCurrentRating"
                @rating-selected="setCurrentSelectedRating"
            ></star-rating>
          </div>
          <div class="g-s-c text-secondary">
            <i class="it it-user-rate mr-1"></i> <span
              class="num-fa">{{ intCount }}</span> رای
          </div>
        </div>
        <div class="g-c mt-3 mb-3">

          <div class="scores-chart num-fa">
            <div class="bar-cont">
              <span class="label">5</span><span class="bar p" :style="{width: `${intPercents[5]}%`}"></span>
            </div>
            <div class="bar-cont">
              <span class="label">4</span><span class="bar g" :style="{width: `${intPercents[4]}%`}"></span>
            </div>
            <div class="bar-cont">
              <span class="label">3</span><span class="bar m" :style="{width: `${intPercents[3]}%`}"></span>
            </div>
            <div class="bar-cont">
              <span class="label">2</span><span class="bar b" :style="{width:  `${intPercents[2]}%`}"></span>
            </div>
            <div class="bar-cont">
              <span class="label">1</span><span class="bar w" :style="{width:  `${intPercents[1]}%`}"></span>
            </div>
          </div>


        </div>
        <div class="clearfix"></div>
      </div>
    </div>
  </div>
</template>

<script>
import StarRating from "vue-star-rating";

export default {
  props: ['title', 'score', 'count', 'percents', 'apiUrl'],
  components: {StarRating},
  name: "Score",
  data() {
    return {
      intMainScore: 0,
      changeableScore: 0,
      intPercents: [],
      intCount: 0
    }
  },
  methods: {
    onRatingLeave() {
      this.changeableScore = this.intMainScore
    },
    showCurrentRating(v) {
      this.changeableScore = v;
    },
    setCurrentSelectedRating(v) {
      if(v === 0){
        return false
      }
      this.$root.loading = true;
      axios['post'](this.apiUrl, {score: v})
          .then((response) => {
            this.$root.toastr.success('امتیاز شما با موفقیت ثبت و اعمال شد!');
            setTimeout(() => {
              this.intMainScore = response.data.score;
              this.changeableScore = response.data.score;
              this.intPercents = response.data.percents;
              this.intCount = response.data.count;
            },500)
          })
          .catch((error) => {
            this.$root.fireError(error);
          }).finally(() => {
        this.$root.loading = false;
      });
    },
  },
  mounted() {
    this.intMainScore = this.score;
    this.changeableScore = this.score;
    this.intPercents = this.percents;
    this.intCount = this.count
  },
}
</script>

<style scoped>

</style>