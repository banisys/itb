<template>
  <div>
    <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>

    <template v-if="result">
      <div :class="['form-group', 'alert', 'alert-' + result.type]">{{ result.message }}</div>
    </template>

    <template v-if="!verified">
      <div class="form-group input-group">
        <template v-if="type === 'mobile'">
          <input type="text" required="required" v-model="code" inputmode="numeric"
                 :placeholder="placeholder()" class="form-control text-center form-control-lg" autocomplete="off"
                 style="letter-spacing: 5px;" :maxlength="maxlength()" @keypress.enter.prevent="verify()">
        </template>
        <template v-else>
          <input type="text" required="required" v-model="code"
                 :placeholder="placeholder()" class="form-control text-center form-control-lg" autocomplete="off"
                 style="letter-spacing: 5px;" :maxlength="maxlength()" @keypress.enter.prevent="verify()">
        </template>


        <div class="input-group-append">
          <button type="button" class="btn btn-primary pl-5 pr-5 btn-lg" @click.prevent="verify()" :disabled="$root.loading">
            تایید
          </button>
        </div>
      </div>
    </template>

    <div class="form-group input-group">
      <input type="text" v-model="val" class="form-control text-center font-weight-bold"
             :placeholder="type === 'mobile' ? 'موبایل (مثال: *********09)' : 'ایمیل'"
             :disabled="!enabled">

      <div class="input-group-append" style="max-width: 60%">
        <button type="button" :title="buttonLabel"
                v-if="!verified"
                @click.prevent="resend()"
                class="btn btn-secondary text-truncate" :disabled="$root.loading || seconds > 0">
          <template v-if="seconds > 0">
            ( {{ seconds }} )
          </template>

          {{ buttonLabel }}

        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'verifications',
  data() {
    return {
      result: null,
      seconds: 0,
      code: '',
      counter: null,
      val: null,
      verified: false,
    }
  },
  props: {
    type: {
      type: String,
      default() {
        return 'mobile';
      }
    },
    buttonLabel: {
      type: String,
      default() {
        return 'Submit';
      }
    },
    verifyUrl: {
      type: String,
      required: true,
    },
    resendUrl: {
      type: String,
      required: true,
    },
    value: {
      type: String,
      required: true,
    },
    secondsToResend: {
      type: Number,
      default() {
        return 0;
      }
    },
    enabled: {
      type: Boolean,
      default() {
        return false;
      }
    }
  },
  computed: {},
  watch: {},
  methods: {
    placeholder() {
      return this.type === 'mobile' ? '****' : '************';
    },
    maxlength() {
      return this.type === 'mobile' ? 4 : 12;
    },
    startCounter() {
      let self = this;
      self.counter = window.setInterval(function () {
        if (self.seconds > 0) {
          self.seconds--;
        } else {
          clearInterval(self.counter);
        }
      }, 1000);
    },
    verify() {
      let self = this;

      let data = {type: self.type, code: self.code};
      data[self.type] = self.val;

      self.$root.loading = true;
      axios['post'](self.verifyUrl, data)
          .then(function (response) {
            self.$root.loading = false;
            //console.log(response);

            self.$root.toastr.success(response.data.message);

            window.setTimeout(function () {
              window.location = window.location;
            }, 500);
          })
          .catch(function (error) {
            self.code = '';
            self.$root.fireError(error);
          });
    },
    resend() {
      let self = this;

      let data = {type: self.type};
      data[self.type] = self.val;

      self.$root.loading = true;
      axios['post'](self.resendUrl, data)
          .then(function (response) {
            self.$root.loading = false;
            self.verified = response.data.verified;
            self.seconds = response.data.seconds;
            self.startCounter();

            self.$root.toastr.success(response.data.message);
          })
          .catch(function (error) {
            self.$root.fireError(error);
          });
    },
  },
  mounted() {
    let self = this;
    self.val = self.value;
    self.seconds = self.secondsToResend;
    self.startCounter();

    console.log('p');

    window[this.type] = this;
  }
}
</script>
