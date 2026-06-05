<template>
  <div>
    <div class="p-3 bg-white rounded">
      <h5 class="text-center alert alert-info">تصاویر</h5>
      <div class="row">
        <div class="col-12">
          <div class="inline field row no-gutters">
            <label class="col-4">تصاویر</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6">
                  <template v-for="image in product1.images">
                    <div class="d-flex">
                      <input type="checkbox" :id="'image'+image.id" :value="image.id" v-model="formData.image_ids">
                      <label :for="'image'+image.id"><img :src="image.url.small" alt=""></label>
                    </div>
                  </template>
                </div>
                <div class="col-6">
                  <template v-for="image in product2.images">
                    <div class="d-flex">
                      <input type="checkbox" :id="'image'+image.id" :value="image.id" v-model="formData.image_ids">
                      <label :for="'image'+image.id"><img :src="image.url.small" alt=""></label>
                    </div>
                  </template>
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
  data() {
    return {
      formData: {
        image_ids: []
      }
    }
  },
  methods: {
    onSetData(v) {
      if (v.images.length) {
        v.images.forEach((v) => {
          this.formData.image_ids.push(v.id)
        })
      }
    }
  },
  name: "Faq"
}
</script>

<style scoped>

</style>