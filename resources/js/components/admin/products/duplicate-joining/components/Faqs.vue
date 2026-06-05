<template>
  <div>
    <div class="p-3 bg-white rounded">
      <h5 class="text-center alert alert-info">پرسش و پاسخ</h5>
      <div class="row">
        <div class="col-12">
          <div class="inline field row no-gutters">
            <label class="col-4">پرسش و پاسخ</label>
            <div class="col-8">
              <div class="row">
                <div class="col-6">
                  <template v-if="product1.faqs.length">
                    <template v-for="faq in product1.faqs">
                      <div class="d-flex">
                        <input type="checkbox" :id="'faq'+faq.id" :value="faq.id"
                               v-model="formData.faq_ids">
                        &nbsp;
                        &nbsp;
                        <label :for="'faq'+faq.id">
                          {{ faq.question }}
                          <br>
                          <span class="faq-answer">
                            {{ faq.answer }}
                          </span>
                        </label>
                      </div>
                    </template>
                  </template>
                  <template v-else>
                    ثبت نشده !
                  </template>
                </div>
                <div class="col-6">
                  <template v-if="product2.faqs.length">
                    <template v-for="faq in product2.faqs">
                      <div class="d-flex">
                        <input type="checkbox" :id="'faq'+faq.id" :value="faq.id"
                               v-model="formData.faq_ids">
                        &nbsp;
                        &nbsp;
                        <label :for="'faq'+faq.id">
                          {{ faq.question }}
                          <br>
                          <span class="faq-answer">
                            {{ faq.answer }}
                          </span>
                        </label>
                      </div>
                    </template>
                  </template>
                  <template v-else>
                    ثبت نشده !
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
  name: "Faq",
  data() {
    return {
      formData: {
        faq_ids: []
      }
    }
  },
  methods: {
    onSetData(v) {
      if (v.faqs.length) {
        v.faqs.forEach((v) => {
          this.formData.faq_ids.push(v.id)
        })
      }
    }
  },
}
</script>

<style scoped>
.faq-answer {
  color: #aeb3b7 !important;
  font-style: italic;
}
</style>