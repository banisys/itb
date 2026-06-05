<template>
  <div>
    <div class="p-3 bg-white rounded">
      <h5 class="text-center alert alert-info">نقاط ضعف و قوت</h5>
      <div class="row">
        <div class="col-12">
          <div class="inline field row no-gutters">
            <label class="col-4">نقاط ضعف و قوت</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6">
                  <template v-if="product1.pros_and_cons.length">
                    <template v-for="pro_and_con in product1.pros_and_cons">
                      <div class="d-flex">
                        <input type="checkbox" :id="'pro-and-con'+pro_and_con.id" :value="pro_and_con.id"
                               v-model="formData.pro_and_con_ids">
                        &nbsp;
                        &nbsp;
                        <label :for="'pro-and-con'+pro_and_con.id">{{ pro_and_con.reason }}</label>
                      </div>
                    </template>
                  </template>
                  <template v-else>
                    ندارد !
                  </template>
                </div>
                <div class="col-6">
                  <template v-if="product2.pros_and_cons.length">
                    <template v-for="pro_and_con in product2.pros_and_cons">
                      <div class="d-flex">
                        <input type="checkbox" :id="'pro-and-con'+pro_and_con.id" :value="pro_and_con.id"
                               v-model="formData.pro_and_con_ids">
                        &nbsp;
                        &nbsp;
                        <label :for="'pro-and-con'+pro_and_con.id">{{ pro_and_con.reason }}</label>
                      </div>
                    </template>
                  </template>
                  <template v-else>
                    ندارد !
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
  name: "ProsAndCons",
  data() {
    return {
      formData: {
        pro_and_con_ids: []
      }
    }
  },
  methods: {
    onSetData(v) {
      if (v.pros_and_cons.length) {
        v.pros_and_cons.forEach((v) => {
          this.formData.pro_and_con_ids.push(v.id)
        })
      }
    }
  },
}
</script>

<style scoped>

</style>