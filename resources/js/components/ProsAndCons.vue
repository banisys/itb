<template>
  <div class="row mt-5">
    <div class="col-sm-6 pros-cons-box position-relative" v-if="intProsAndCons.pros.length">
      <div class="pros-cons-box-container">
        <div class="position-absolute p-c-title-box p-title-box">
        <span>
          نقاط قوت
        </span>
        </div>
        <ul>
          <li class="d-flex pr-3 pl-3" v-for="pro in intProsAndCons.pros">
            <div class="p-c-icon">
              <span class="it it-check"></span>
            </div>
            <div class="p-c-text">
              {{ pro.reason }}
            </div>
          </li>
        </ul>
      </div>
    </div>
    <div class="col-sm-6 pros-cons-box position-relative" v-if="intProsAndCons.cons.length">
      <div class="pros-cons-box-container">
        <div class="position-absolute p-c-title-box c-title-box">
        <span>
          نقاط ضعف
        </span>
        </div>
        <ul>
          <li class="d-flex pr-3 pl-3" v-for="con in intProsAndCons.cons">
            <div class="p-c-icon">
              <span class="it it-close"></span>
            </div>
            <div class="p-c-text">
              {{ con.reason }}
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "ProsAndCons",
  data() {
    return {
      intProsAndCons: {
        pros: [],
        cons: [],
      }
    }
  },
  props: {
    prosAndCons: {
      type: String,
      default() {
        return '';
      }
    },
  },
  mounted() {
    if (this.prosAndCons) {
      this.intProsAndCons = JSON.parse(this.prosAndCons);
    }
  },
}
</script>

<style lang="scss" scoped>
.pros-cons-box-container {
  border: solid 1px #d6d6d6;
  border-radius: 20px;

  .p-c-title-box {
    border-radius: 20px;
    width: 90%;
    left: 0;
    right: 0;
    margin: auto;
    top: -25px;
    text-align: center;
    height: 50px;
    line-height: 50px;

    span {
      font-size: 16px;
      font-weight: 500;
    }
  }

  .p-title-box {
    color: #217f39;
    background-color: #f2fde4;
  }

  .c-title-box {
    color: #c8041c;
    background-color: #fff6f6;
  }

  ul {
    padding: 0;
    list-style-type: none;
    border-radius: 10px;
    background-color: #fff;
    margin-top: 40px;

    li {
      padding: 5px 0;

      .p-c-icon {
        width: 50px;
      }

      .p-c-text {
        width: calc(100% - 50px);
      }
    }
  }
}
</style>