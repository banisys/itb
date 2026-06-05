<template>
  <div class="container">
    <div :class="['row', 'no-gutters', ((items.length === 1) ? 'si' : '')]" style="">
      <template v-for="item in items">
        <div class="col">
          <div class="shadow-sm bg-white rounded ws-item">
            <div class="text-center">
              <div class="image-box">
                <a :href="item.image.link" title="" rel="nofollow noopener" target="_blank">
                  <picture>
                    <template v-if="item.image">
                      <img :src="item.image['url']['mu']" width="199" height="142"/>
                    </template>
                  </picture>
                </a>
              </div>
            </div>
            <div class="title mt-2 mb-2">
              <a :href="item.button1_link" rel="nofollow noopener" target="_blank">
                {{ item.button1 }}
              </a>
            </div>
            <div class="store-name">
              <a :href="item.button2_link" class="text-primary" rel="nofollow noopener" target="_blank">
                <i class="it it-store"></i>
                {{ item.button2 }}
              </a>
            </div>
            <div class="buy-button">
              <a :href="item.button1_link" rel="nofollow noopener" target="_blank"
                 class="btn btn-primary shadow-sm btn-block">
                خرید
                <i class="it it-arrow-left text-sm"></i>
              </a>
            </div>
            <div class="prices num-fa ">
              <div class="text-lg">
                                    <span class="amount text-black font-weight-bold">
                                        {{ item.price_with_discount.toLocaleString() }}
                                    </span>
                <span class="currency text-secondary">تومان</span>
              </div>
              <div class="text-changed text-sm">
                                    <span class="amount text-secondary">
                                        {{ item.price.toLocaleString() }}
                                    </span>
                <span class="currency text-secondary">تومان</span>
              </div>
            </div>
            <div class="time num-fa">
              <template v-if="countMinute(item) || countHour(item) || countDay(item)">
                <i class="it it-time text-secondary"></i>
                <div style="margin-left: 16px;">
                  <div class="value text-black">
                    <span>{{ countMinute(item) }}</span><span class="sep">:</span><span>{{
                      countHour(item)
                    }}</span><span
                      class="sep">:</span><span>{{ countDay(item) }}</span>
                  </div>
                  <div class="label">
                    <span>دقیقه</span>:
                    <span>ساعت</span>:
                    <span>روز</span>
                  </div>
                </div>
              </template>
              <template v-else>
                <span class="ws-end">اتمام فروش ویژه</span>
              </template>
            </div>
            <div class="discount num-fa">
              %{{ discount(item) }}
            </div>
          </div>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
export default {
  name: "wonder-suggestions",
  data() {
    let self = this;

    return {};
  },
  props: {
    items: {
      type: Array,
      required: true,
    },
  },
  methods: {
    discount(item) {
      let result = ((item.price - item.price_with_discount) / item.price) * 100;
      return Math.round(result);
    },
    convertDate2Array(date) {
      let temp = date.split(' ');
      temp[0] = temp[0].split('-');
      temp[1] = temp[1].split(':');

      return [
        parseInt(temp[0][0]),
        parseInt(temp[0][1]) - 1,
        parseInt(temp[0][2]),
        parseInt(temp[1][0]),
        parseInt(temp[1][1]),
        parseInt(temp[1][2])
      ];
    },
    diffInTime(date) {
      date = this.convertDate2Array(date);

      let now = new Date();
      let base = new Date(date[0], date[1], date[2], date[3], date[4], date[5]);

      //console.log(base);

      let diff = base.getTime() - now.getTime();


      return diff > 0 ? diff : 0;
    },
    countDay(item) {
      return Math.floor(this.diffInTime(item.end_at_en) / (1000 * 3600 * 24));
    },
    countHour(item) {
      let diff = this.diffInTime(item.end_at_en) - this.countDay(item) * (1000 * 3600 * 24);
      return Math.floor(diff / (1000 * 3600));
    },
    countMinute(item) {
      let diff = this.diffInTime(item.end_at_en) -
          (this.countDay(item) * (1000 * 3600 * 24) + this.countHour(item) * (1000 * 3600));

      return Math.floor(diff / (1000 * 60));
    },
  },
  mounted() {
    //window.TEST = this;
    //console.log(this.items);
    //console.log('ok');
  }
}
</script>
<style scope>
#wonder-suggestions .time .ws-end {
  width: 100%;
  color: #e3342f;
  font-weight: bold;
}

.ws-item {
  position: relative;
}

#wonder-suggestions .time span {
  display: inline-block;
  width: 24px;
  text-align: center;
  font-size: 14px;
  color: #555555;
}

#wonder-suggestions .time span.sep {
  width: 5px;
}

#wonder-suggestions .time .it-time {
  float: left;
  margin-top: 5px;
}

#wonder-suggestions .time .label span {
  font-size: 70%;
  color: #aaaaaa;
}

#wonder-suggestions .time .label {
  /*color: #ffffff;*/
  display: none;
}

#wonder-suggestions .single .discount {
  position: initial;
  width: 100%;
  border-radius: 5px;
  margin: 43px auto 43px auto;
  text-align: center;
  height: 60px;
  line-height: 65px;
  font-size: 35px;
}

/*
#wonder-suggestions .col:first-child {
    margin-right: 0;
}
*/

#wonder-suggestions .col .title {
  font-weight: bold;
  height: 56px;
  overflow: hidden;
  text-align: center;
  font-size: 18px;
}

#wonder-suggestions .store-name {
  position: absolute;
  top: 8px;
  right: 8px;
  font-weight: 500;
}

#wonder-suggestions .buy-button {
  position: absolute;
  left: 8px;
  bottom: 8px;
  width: 91px;
}

#wonder-suggestions .col {
  margin-right: 15px;
}

#wonder-suggestions .si .col {
  margin: 0 auto 0 auto !important;
}

#wonder-suggestions img {
  max-width: initial;
}

#wonder-suggestions .discount {
  background: #e2352f;
  color: #ffffff;
  font-size: 20px;
  width: 45px;
  height: 45px;
  line-height: 48px;
  position: absolute;
  border-radius: 50%;
  left: 8px;
  font-weight: 500;
  margin: 0;
  top: 8px;
  text-align: center;
  /*box-shadow: 0 0 0.4rem rgba(0, 0, 0, 0.8);*/
}

#wonder-suggestions .prices {
  text-align: center;
  padding-right: 5px;
  margin-bottom: 8px;
  /* border-left: 2px solid #000;
  padding-left: 5px;
  */
}

#wonder-suggestions .currency {
  width: 50px;
  display: inline-block;
  text-align: right;
  padding: 0 8px;
}

#wonder-suggestions .time {
  position: absolute;
  bottom: 0;
  right: 0;
  background: #f1f1f1;
  border-bottom-right-radius: 0.25rem;
  border-top-left-radius: 0.25rem;
  padding: 0 5px;
}

@media (min-width: 1500px) {
  .ws-item {
    padding: 8px;
  }

  #wonder-suggestions {
    font-size: 1rem;
  }

  #wonder-suggestions .prices {
    margin-bottom: 12px;
  }

  #wonder-suggestions .row {
    overflow: hidden;
  }

  #wonder-suggestions .col:first-child {
    margin-right: 130px;
  }

  #wonder-suggestions .col {
    min-width: 397px;
    max-width: 604px;
  }

  #wonder-suggestions .col-1 {
    min-width: 700px;
    max-width: 700px;
    margin: auto;
  }
}

@media (min-width: 1300px) and (max-width: 1499px) {
  .ws-item {
    padding: 8px;
  }

  #wonder-suggestions {
    font-size: 1rem;
  }

  #wonder-suggestions .prices {
    margin-bottom: 12px;
  }

  #wonder-suggestions .row {
    overflow: hidden;
  }

  #wonder-suggestions .col:first-child {
    margin-right: 130px;
  }

  #wonder-suggestions .col {
    min-width: 331px;
    max-width: 504px;
  }

  #wonder-suggestions .col-1 {
    min-width: 700px;
    max-width: 700px;
    margin: auto;
  }
}

@media (min-width: 1200px) and (max-width: 1299px) {
  .ws-item {
    padding: 8px;
  }

  #wonder-suggestions {
    font-size: 1rem;
  }

  #wonder-suggestions .prices {
    margin-bottom: 12px;
  }

  #wonder-suggestions .row {
    overflow: hidden;
  }

  #wonder-suggestions .col:first-child {
    margin-right: 130px;
  }

  #wonder-suggestions .col {
    min-width: 284px;
    max-width: 434px;
  }

  #wonder-suggestions .col-1 {
    min-width: 700px;
    max-width: 700px;
    margin: auto;
  }
}

@media (min-width: 992px) and (max-width: 1199px) {
  .ws-item {
    padding: 8px;
  }

  #wonder-suggestions .prices {
    margin-bottom: 18px;
  }

  #wonder-suggestions {
    font-size: 0.9rem;
  }

  #wonder-suggestions .row {
    overflow: hidden;
  }

  #wonder-suggestions .col:first-child {
    margin-right: 130px;
  }

  #wonder-suggestions .col {
    min-width: 224px;
    max-width: 344px;
  }

  #wonder-suggestions .col-1 {
    min-width: 700px;
    max-width: 700px;
    margin: auto;
  }
}

@media (min-width: 768px) and (max-width: 991px) {
  .ws-item {
    padding: 8px;
  }

  #wonder-suggestions .prices {
    margin-bottom: 18px;
  }

  #wonder-suggestions {
    font-size: 0.9rem;
  }

  #wonder-suggestions .row {
    flex-wrap: nowrap;
    overflow-x: auto;
    overflow-y: hidden;
  }

  #wonder-suggestions .col:first-child {
    margin-right: 130px;
  }

  #wonder-suggestions .col {
    min-width: 270px;
    max-width: 270px;
  }

  #wonder-suggestions .col-1 {
    min-width: 700px;
    max-width: 700px;
    margin: auto;
  }
}

@media (min-width: 576px) and (max-width: 767px) {
  .ws-item {
    padding: 8px;
  }

  #wonder-suggestions .container {
    max-width: 100%;
  }

  #wonder-suggestions .prices {
    margin-bottom: 18px;
  }

  #wonder-suggestions {
    font-size: 0.9rem;
  }

  #wonder-suggestions .row {
    flex-wrap: nowrap;
    overflow-x: auto;
    overflow-y: hidden;
  }

  #wonder-suggestions .col:first-child {
    margin-right: 130px;
  }

  #wonder-suggestions .col {
    min-width: 270px;
    max-width: 270px;
  }

  #wonder-suggestions .col-1 {
    min-width: 700px;
    max-width: 700px;
    margin: auto;
  }
}

@media (max-width: 575px) {
  .ws-item {
    padding: 8px;
  }

  #wonder-suggestions .container {
    max-width: 100%;
  }

  #wonder-suggestions .prices {
    margin-bottom: 18px;
  }

  #wonder-suggestions {
    font-size: 0.8rem;
  }


  #wonder-suggestions .row {
    flex-wrap: nowrap;
    overflow-x: auto;
    overflow-y: hidden;
  }

  #wonder-suggestions .col:first-child {
    margin-right: 130px;
  }

  #wonder-suggestions .col {
    min-width: 213px;
    max-width: 213px;
  }

  #wonder-suggestions .col-1 {
    min-width: 700px;
    max-width: 700px;
    margin: auto;
  }
}

@media (min-width: 360px) and (max-width: 575px) {
  #wonder-suggestions .si .col {
    margin: 0 auto 0 0 !important;
  }

  #wonder-suggestions .container {
    padding: 0 5px;
  }

}


</style>
