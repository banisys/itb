<template>
    <div class="col-12 mt-3 rounded content3-form p-0">
      <div class="row justify-content-between mb-0">
        <div class="col-lg-5 col-md-12 col-sm-12 col-xs-12 m-auto">
          <img class="contact-form-img" :src="$root.siteUrl + 'dist/images/contact-us-vector.svg'" alt="فرم پرسش">
        </div>
        <div class="col-lg-7 col-md-12 col-sm-12 col-xs-12 pb-3">
          <div class="col-12 pr-0">
            <label for="contact_email">ایمیل</label>
            <input type="email" class="form-control" v-model="contact_email" :disabled="!!email" placeholder="لطفا ایمیل خود را وارد نمائید">
          </div>
          <div class="col-12 pr-0">
            <label for="tel">تلفن تماس</label>
            <input type="number" class="form-control" v-model="tel" :disabled="!!mobile" placeholder="شماره تماس را وارد نمائید">
          </div>
          <div class="form-group col-12 p-0">
            <div class="col-12 p-0 mb-3">
              <label for="text">متن پیام</label>
              <textarea class="form-control num-fa" v-model="text" placeholder="پیام خود را حداکثر در 300 حرف بنویسید"></textarea>
            </div>
            <div class="form-group col-12 text-right p-0">
              <button class="btn btn-primary contact-form-button m-0 float-right" @click="submitForm">ارسال</button>
            </div>
          </div>
        </div>
      </div>
    </div>
</template>

<script>
export default {
  name: "ContactUsForm",
  props: {
    'email': {
      type: String,
      required: true
    },
    'mobile': {
      type: String,
      required: true
    },
  },
  data(){
    return{
      text: '',
      tel: '',
      contact_email: '',
    }
  },
  mounted() {
    this.contact_email = this.email;
    this.tel = this.mobile;
  },
  methods: {
    handleUpdate(event, index) {
      console.log(event)
    },
    submitForm(){
      let self = this;
      let data = {
        question: this.text,
        email: this.contact_email,
        tel: this.tel
      }
      axios['post'](self.$root.siteUrl + 'storeFaq', data).then(res => {
        self.success = true;
        this.text = null;
        if(!this.email) this.contact_email = ''
        if(!this.mobile) this.tel = '';
        self.$swal('پیام شما با موفقیت برای ثبت شد.', '', 'success');

      }).catch(function (error) {
        let msg = '';
        let errors = [];
        if (error.response && error.response.data && error.response.data.errors) {
          for (let attr in error.response.data.errors) {
            errors.push(error.response.data.errors[attr]);
          }

          msg = errors.join('<br />');
        }

        self.$swal('', msg, 'error');
      })
    }

  }
}
</script>