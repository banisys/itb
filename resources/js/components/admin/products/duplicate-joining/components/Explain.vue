<template>
  <div class="p-3 bg-white rounded">
    <h5 class="text-center alert alert-info">توضیحات</h5>
    <div class="row">
      <div class="col-12">
        <div class="inline field row no-gutters border rounded p-2 mb-2">
          <label class="col-4">توضیحات صفحه محصول</label>
          <div class="col-8">
            <div class="row">
              <div class="col-6">
                <input type="radio" name="product-description" :value="product1.product_description.id"
                       :id="product1.product_description.id"
                       v-model="formData.product_description_id"/>
                &nbsp;
                <label :for="product1.product_description.id">
                  <template v-if="product1.product_description.description">
                    <button @click="onDescriptionShow(1)" class="btn btn-sm btn-primary">
                      <span class="fa fa-eye"></span>
                      مشاهده توضیحات
                    </button>
                  </template>
                  <template v-else>
                    بدون محتوا
                  </template>
                </label>
              </div>
              <div class="col-6">
                <input type="radio" name="product-description" :value="product2.product_description.id"
                       :id="product2.product_description.id"
                       v-model="formData.product_description_id"/>
                &nbsp;
                <label :for="product2.product_description.id">
                  <template v-if="product2.product_description.description">
                    <button @click="onDescriptionShow(2)" class="btn btn-sm btn-primary">
                      <span class="fa fa-eye"></span>
                      مشاهده توضیحات
                    </button>
                  </template>
                  <template v-else>
                    بدون محتوا
                  </template>
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12" v-if="product1.page_title !== product2.page_title">
        <div class="inline field row no-gutters border rounded p-2 mb-2">
          <label class="col-4">عنوان صفحه محصول</label>
          <div class="col-8">
            <div class="row">
              <div class="col-6">
                <input type="radio" name="page-title" :value="product1.page_title"
                       :id="product1.page_title"
                       v-model="formData.page_title"/>
                &nbsp;
                <label :for="product1.page_title">
                  {{ product1.page_title }}
                </label>
              </div>
              <div class="col-6">
                <input type="radio" name="page-title" :value="product2.page_title"
                       :id="product2.page_title"
                       v-model="formData.page_title"/>
                &nbsp;
                <label :for="product2.page_title">
                  {{ product2.page_title }}
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12" v-if="product1.meta_description !== product2.meta_description">
        <div class="inline field row no-gutters border rounded p-2 mb-2">
          <label class="col-4">توضیحات متا</label>
          <div class="col-8">
            <div class="row">
              <div class="col-6">
                <div class="d-flex">
                  <input type="radio" name="meta-description" :value="product1.meta_description"
                         :id="product1.meta_description"
                         v-model="formData.meta_description"/>
                  &nbsp;
                  <label :for="product1.meta_description">
                    {{ product1.meta_description }}
                  </label>
                </div>
              </div>
              <div class="col-6">
                <div class="d-flex">
                  <input type="radio" name="meta-description" :value="product2.meta_description"
                         :id="product2.meta_description"
                         v-model="formData.meta_description"/>
                  &nbsp;
                  <label :for="product2.meta_description">
                    {{ product2.meta_description }}
                  </label>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12" v-if="product1.robots !== product2.robots">
        <div class="inline field row no-gutters border rounded p-2 mb-2">
          <label class="col-4">به موتورهای جستجو اجازه داده شود تا این کالا را ایندکس کنند.</label>
          <div class="col-8">
            <div class="row">
              <div class="col-6">
                <input type="radio" name="robots" :value="product1.robots"
                       :id="product1.robots"
                       v-model="formData.robots"/>
                &nbsp;
                <label :for="product1.robots">
                  {{ product1.robots }}
                </label>
              </div>
              <div class="col-6">
                <input type="radio" name="robots" :value="product2.robots"
                       :id="product2.robots"
                       v-model="formData.robots"/>
                &nbsp;
                <label :for="product2.robots">
                  {{ product2.robots }}
                </label>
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
  name: "Explain",
  data() {
    return {
      formData: {
        product_description_id: null,
        page_title: null,
        meta_description: null,
        robots: null
      }
    }
  },
  methods: {
    onDescriptionShow(num) {
      let description = num === 1 ? this.product1.product_description.description : this.product2.product_description.description;
      this.$swal({
        width: '80%',
        type: 'question',
        html: description ? description : 'توضیحات ندارد!',
        showCancelButton: false,
        showConfirmButton: false,
      })
    },
    onSetData(v) {
      this.formData.product_description_id = v.product_description.id;
      this.formData.page_title = v.page_title;
      this.formData.meta_description = v.meta_description;
      this.formData.robots = v.robots;
    }
  },
}
</script>

<style scoped>
label {
  margin: 0;
}
</style>