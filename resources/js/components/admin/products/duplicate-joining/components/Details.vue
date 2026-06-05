<template>
  <div>
    <div class="p-3 bg-white rounded">
      <h5 class="text-center alert alert-info">جزئیات</h5>
      <div class="row">
        <div class="col-12" v-if="product1.name !== product2.name">
          <div class="inline field row no-gutters border rounded p-2 mb-2">
            <label class="col-4">نام کالا</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6">
                  <input type="radio" name="name" :value="product1.name"
                         :id="product1.name+product1.id"
                         v-model="formData.name"/>
                  &nbsp;
                  <label :for="product1.name+product1.id">{{ product1.name }}</label>
                </div>
                <div class="col-6">
                  <input type="radio" name="name" :value="product2.name"
                         :id="product2.name+product2.id"
                         v-model="formData.name"/>
                  &nbsp;
                  <label :for="product2.name+product2.id">{{ product2.name }}</label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12" v-if="product1.title !== product2.title">
          <div class="inline field row no-gutters border rounded p-2 mb-2">
            <label class="col-4">عنوان کالا</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6">
                  <input type="radio" name="title" :value="product1.title"
                         :id="product1.title+product1.id"
                         v-model="formData.title"/>
                  &nbsp;
                  <label :for="product1.title+product1.id">{{ product1.title }}</label>
                </div>
                <div class="col-6">
                  <input type="radio" name="title" :value="product2.title"
                         :id="product2.title+product2.id"
                         v-model="formData.title"/>
                  &nbsp;
                  <label :for="product2.title+product2.id">{{ product2.title }}</label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12" v-if="product1.category_id !== product2.category_id">
          <div class="inline field row no-gutters border rounded p-2 mb-2">
            <label class="col-4">دسته بندی</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6">
                  <input type="radio" name="category" :value="product1.category.id"
                         :id="product1.category.id+product1.id"
                         v-model="formData.category_id"/>
                  &nbsp;
                  <label :for="product1.category.id+product1.id">{{ product1.category.name }}</label>
                </div>
                <div class="col-6">
                  <input type="radio" name="category" :value="product2.category.id"
                         :id="product2.category.id+product2.id"
                         v-model="formData.category_id"/>
                  &nbsp;
                  <label :for="product2.category.id+product2.id">{{ product2.category.name }}</label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12" v-if="product1.brand_id !== product2.brand_id">
          <div class="inline field row no-gutters border rounded p-2 mb-2">
            <label class="col-4">برند</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6">
                  <input type="radio" name="brand" :value="product1.brand.id"
                         :id="product1.brand.id+product1.id"
                         v-model="formData.brand_id"/>
                  &nbsp;
                  <label :for="product1.brand.id+product1.id">{{ product1.brand.name }}</label>
                </div>
                <div class="col-6">
                  <input type="radio" name="brand" :value="product2.brand.id"
                         :id="product2.brand.id+product2.id"
                         v-model="formData.brand_id"/>
                  &nbsp;
                  <label :for="product2.brand.id+product2.id">{{ product2.brand.name }}</label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12" v-if="product1.status !== product2.status">
          <div class="inline field row no-gutters border rounded p-2 mb-2">
            <label class="col-4">وضعیت</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6">
                  <input type="radio" name="status" :value="product1.status"
                         :id="product1.status+product1.id"
                         v-model="formData.status"/>
                  &nbsp;
                  <label :for="product1.status+product1.id">{{ product1.status }}</label>
                </div>
                <div class="col-6">
                  <input type="radio" name="status" :value="product2.status"
                         :id="product2.status+product2.id"
                         v-model="formData.status"/>
                  &nbsp;
                  <label :for="product2.status+product2.id">{{ product2.status }}</label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12" v-if="product1.part_number !== product2.part_number">
          <div class="inline field row no-gutters border rounded p-2 mb-2">
            <label class="col-4">پارت نامبر</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6">
                  <input type="radio" name="part_number" :value="product1.part_number"
                         :id="product1.part_number+product1.id"
                         v-model="formData.part_number"/>
                  &nbsp;
                  <label :for="product1.part_number+product1.id">
                    {{ product1.part_number ? product1.part_number : 'ندارد' }}</label>
                </div>
                <div class="col-6">
                  <input type="radio" name="part_number" :value="product2.part_number"
                         :id="product2.part_number+product2.id"
                         v-model="formData.part_number"/>
                  &nbsp;
                  <label :for="product2.part_number+product2.id">{{
                      product2.part_number ? product2.part_number : 'ندارد'
                    }}</label>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12" v-if="product1.source_link !== product2.source_link">
          <div class="inline field row no-gutters border rounded p-2 mb-2">
            <label class="col-4">لینک منبع</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6 d-flex">
                  <input type="radio" name="source_link" :value="product1.source_link"
                         :id="product1.source_link+product1.id"
                         v-model="formData.source_link"/>
                  &nbsp;
                  <label :for="product1.source_link+product1.id">
                    {{ product1.source_link ? product1.source_link : 'ندارد' }}
                  </label>
                </div>
                <div class="col-6 d-flex">
                  <input type="radio" name="source_link" :value="product2.source_link"
                         :id="product2.source_link+product2.id"
                         v-model="formData.source_link"/>
                  &nbsp;
                  <label :for="product2.source_link+product2.id">
                    {{ product2.source_link ? product2.source_link : 'ندارد' }}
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
  name: "Details",
  data() {
    return {
      formData: {
        name: null,
        title: null,
        category_id: null,
        brand_id: null,
        status: null,
        part_number: null,
        source_link: null
      }
    }
  },
  methods: {
    onSetData(v) {
      this.formData.name = v.name
      this.formData.title = v.title
      this.formData.category_id = v.category_id
      this.formData.brand_id = v.brand_id
      this.formData.status = v.status
      this.formData.part_number = v.part_number
      this.formData.source_link = v.source_link
    }
  },

}
</script>

<style scoped>
label {
  margin: 0;
}
</style>