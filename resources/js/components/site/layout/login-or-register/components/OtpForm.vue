<template>
  <div v-if="show" class="m-auto" style="width: 280px;">
      <div class="d-block otp-container text-center">
        <div class="d-flex justify-content-between align-items-center w-100 pl-1 pr-1">
          <div>مهلت شما تا تکمیل فرایند:</div>
          <div class="num-fa">
            <template v-if="timerPassedTime">
              <span>{{ timerPassedTime }}</span>
              <span class="it it-time ml-1"></span>
            </template>
          </div>
        </div>
        <div class="otp-input-container m-auto" dir="ltr">
          <otp-input
              class="d-flex justify-content-center mt-1"
              ref="otpInput"
              input-classes="m-1 text-center form-control rounded"
              separator=""
              :num-inputs="4"
              :should-auto-focus="true"
              :is-input-num="true"
              @on-change="handleOnChange"
              @on-complete="$emit('onOk',code)"
          />
        </div>
        <div class="mt-2 pl-1 pr-1 w-100 d-flex justify-content-between align-items-center" dir="rtl">
          <a class="text-decoration-none ms-3 txt-disabled" @click="sendOtp">
            <span class="cursor-pointer" :class="[!timerFinished && timerPassedTime ? 'txt-disabled' : 'text-primary']">ارسال مجدد کد</span>
          </a>
          <a class="cursor-pointer text-decoration-none ms-3"  :class="[changeTextTimerDisabled && !timerFinished && timerPassedTime ? 'txt-disabled' : 'text-primary']" @click="change()">
            {{ changeText }}
            <!--
            <template v-if="changeTextTimerDisabled && !timerFinished && timerPassedTime">
              <code class="num-fa">
                تا

                {{ timerPassedTime }}

                دقیقه
              </code>
            </template>
            -->
          </a>

        </div>
      </div>
      <div class="w-100 text-center mt-5">
        <button :disabled="!code || code && code.length !== 6" type="button" class="btn text-white otp-btn"
                @click.prevent="$emit('onOk',code)">تایید
        </button>
      </div>
  </div>
</template>

<script>
import {timer} from "./Timer";
import OtpInput from "@bachdgvn/vue-otp-input";
import VueCropper from "vue-cropperjs";

export default {
  props: ['errors', 'show', 'changeText', 'changeTextTimerDisabled'],
  data() {
    return {
      code: null,
      timerPassed: null,
      status: '',
    }
  },
  mixins: [timer],
  components: {
    VueCropper,
    OtpInput,
  },
  methods: {
    change() {
      if (this.changeTextTimerDisabled && this.timerFinished || !this.changeTextTimerDisabled) {
        this.$emit('change')
      }
    },
    start(seconds) {
      this.code = null;
      this.$refs.otpInput.clearInput();
      this.timerFinished = true;
      this.$emit('errors', []);
      if (seconds) {
        this.timerFinished = false;
        this.clearTimer();
        this.timerPassedTime = '00:00';
        this.startTimer(seconds);
      }
      $('#otpModal').modal('show');
    },
    handleOnChange(value) {
      this.code = value;
    },
    sendOtp() {
      if (this.timerFinished) {
        this.$emit('resend')
      }
    },
  },
  name: "OtpModal",
  watch: {
    timerPassedTime: {
      handler(v) {
        this.$emit('timer', v)
      }
    }
  }
}
</script>

<style lang="scss" scoped>
.txt-disabled{
  color: gray;
}

//.otp-input-container {
//  height: 45px;
//  width: 250px;
//}

/*************/
.otp-input {
  display: flex;
  justify-content: center;
  width: 40px;
  height: 40px;
  padding: 5px;
  margin: 0 10px;
  font-size: 20px;
  border-radius: 4px;
  text-align: center;

  &.error {
    border: 1px solid red !important;
  }
}

.otp-input::-webkit-inner-spin-button,
.otp-input::-webkit-outer-spin-button {
  -webkit-appearance: none;
  margin: 0;
}
</style>
