<template>
  <div>
    <div class="p-3 bg-white rounded">
      <h5 class="text-center alert alert-info">اتریبیوت ها</h5>
      <div class="row">
        <div class="col-12">
          <div class="inline field row no-gutters">
            <label class="col-4">اتریبیوت ها</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6">
                  <input type="radio" name="attrs_id" :value="product1.id" :id="`attrs${product1.id}`" v-model="formData.attrs_id"/>
                  &nbsp;
                  <label :for="`attrs${product1.id}`">
                    اتریبیوت های محصول با آیدی {{ product1.id }}
                  </label>
                </div>
                <div class="col-6">
                  <input type="radio" name="attrs_id" :value="product2.id" :id="`attrs${product2.id}`" v-model="formData.attrs_id"/>
                  &nbsp;
                  <label :for="`attrs${product2.id}`">
                    اتریبیوت های محصول با آیدی {{ product2.id }}
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Mixin from "./Mixin";
export default {
  mixins: [Mixin],
  name: "Attrs",
  data() {
    return {
      formData: {
        attrs_id: null,
      }
    }
  },
  methods: {
    onSetData(v) {
      this.formData.attrs_id = v.id
    }
  },
}
</script>

<style scoped>

</style>