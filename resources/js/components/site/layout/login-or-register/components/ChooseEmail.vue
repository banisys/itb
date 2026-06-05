<template>
  <div v-if="show" class="m-auto" style="width: 280px;">
    <div class="d-flex justify-content-between align-items-center w-100 pl-1 pr-1">
      <div>مهلت شما تا تکمیل فرایند:</div>
      <div class="num-fa">
        <template v-if="timer">
          <span>{{ timer }}</span>
          <span class="it it-time ml-1"></span>
        </template>
      </div>
    </div>
    <div class="d-block text-center emails-box">
      <template v-for="email in emails">
        <div class="d-flex align-items-center justify-content-between mt-2">
          <div class="text-right" style="width: calc(100% - 20px)">
            <label dir="ltr" class="m-0" :for="email.id">{{ email.email }}</label>
          </div>
          <div style="width: 20px">
            <input class="m-0" type="radio" :id="email.id" :value="email.id" v-model="selected"/>
          </div>
        </div>
      </template>
    </div>
    <div class="w-100 text-center d-flex mt-5">
      <button  @click.prevent="$emit('onCancel',selected)" type="button" class="btn text-white otp-btn mr-2">
                هیچکدام
      </button>
      <button :disabled="!selected" type="button" class="btn text-white otp-btn"
              @click.prevent="$emit('onOk',selected)">
        ارسال کد تایید
      </button>
    </div>
  </div>
</template>

<script>
export default {
  props: ['emails', 'show', 'timer'],
  data() {
    return {
      selected: null
    }
  },
  name: "verifyEmailModal"
}
</script>

<style lang="scss" scoped>
.emails-box {
  margin-top: 30px;
}

.btn-secondary{
  background-color: #6c757d;
}
</style>
