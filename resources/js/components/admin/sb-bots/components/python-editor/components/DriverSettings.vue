<template>
  <div class="row">
    <div class="col-12">
      <div class="row text-right" dir="rtl">
        <div class="col-lg-4">
          <div class="form-group">
            <label>website-type</label>
            <select v-model="form.is_csr" class="form-control">
              <option value="false">ssr</option>
              <option value="true">csr</option>
            </select>
            <template v-if="errors.hasError('period')">
              <div class="invalid-feedback mb-1">
                {{ errors.first('period') }}
              </div>
            </template>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="form-group">
            <label>useragent</label>
            <input v-model="form.user_agent" class="form-control ltr" type="text">
            <template v-if="errors.hasError('period')">
              <div class="invalid-feedback mb-1">
                {{ errors.first('period') }}
              </div>
            </template>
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
        script:''
      }
    }
  },
  watch: {
    form: {
      deep: true,
      handler(v) {
        this.$emit('change', v);
      }
    }
  },
  mounted() {
    Object.assign(this.form, this.value)
  }
}
</script>

<style lang="scss" scoped>
label {
  font-weight: bold;
}
</style>