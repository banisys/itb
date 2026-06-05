<template>
    <div class="col-12 pt-3"  style="background-color: rgb(240,240,240)">
      <div class="row text-right" dir="rtl">
        <div class="col-lg-4">
          <div class="form-group">
            <label>website-type</label>
            <select v-model="form.is_csr" class="form-control">
              <option value="false">ssr</option>
              <option value="true">csr</option>
            </select>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>useragent</label>
            <input v-model="form.user_agent" class="form-control ltr" type="text">
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>window-width</label>
            <input v-model="form.window_width" class="form-control ltr" type="text">
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>window-height</label>
            <input v-model="form.window_height" class="form-control ltr" type="text">
          </div>
        </div>
        <div class="col-lg-4 text-right">
          <div class="form-group">
            <label>waited-xpath</label>
            <input v-model="form.waited_xpath" class="form-control ltr" type="text">
          </div>
        </div>
        <div class="col-lg-4 text-right">
          <div class="form-group">
            <label>timeout</label>
            <input v-model="form.timeout" class="form-control ltr" type="text">
          </div>
        </div>
        <div class="col-lg-12 text-right">
          <div class="form-group">
            <label>script</label>
            <input v-model="form.script" class="form-control ltr" type="text">
          </div>
        </div>
      </div>
    </div>
</template>

<script>
export default {
  name: "DriverSettings",
  props: ['errors', 'value'],
  data() {
    return {
      form: {
        is_csr: false,
        headless: false,
        user_agent: "",
        window_width: 1920,
        window_height: 1080,
        waited_xpath: "",
        timeout: 200,
        currency: 'toman',
        script: ""
      }
    }
  },
  methods: {
    onSync(v) {
      if(v){
        Object.assign(this.form, v)
      }
    }
  },
  watch: {
    value: {
      deep: true,
      handler(v) {
        Object.assign(this.form, v)
      }
    },
    form: {
      deep: true,
      handler(v) {
        this.$emit('change', v);
      }
    }
  },
}
</script>

<style lang="scss" scoped>
label {
  font-weight: bold;
}
</style>