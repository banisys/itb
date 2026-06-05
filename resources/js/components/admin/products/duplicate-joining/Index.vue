<template>
  <div>
    <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>
    <div class="p-3 mb-4 bg-white rounded">
      <div class="row">
        <div class="col-4">
          <input v-model="productId1" placeholder="لطفا آیدی محصول یک (شاخص) را وارد کنید"
                 class="form-control" type="text">
        </div>
        <div class="col-4">
          <input v-model="productId2" placeholder="لطفا آیدی محصول دو را وارد کنید" class="form-control"
                 type="text">
        </div>
        <div class="col-4">
          <button @click="onData" class="btn btn-primary">پیدا کن</button>
        </div>
      </div>
    </div>
    <template v-if="product1 && product2">
      <Details class="mb-4" @onData="(v) => {formData.details = v}" :product2="product2" :product1="product1"></Details>
      <Explain class="mb-4" @onData="(v) => {formData.explain = v}" :product2="product2" :product1="product1"></Explain>
      <Attrs class="mb-4" @onData="(v) => {formData.attrs = v}" :product2="product2" :product1="product1"></Attrs>
      <Images class="mb-4" @onData="(v) => {formData.images = v}" :product2="product2" :product1="product1"></Images>
      <ProsAndCons class="mb-4" @onData="(v) => {formData.pros_and_cons = v}"
                   v-if="product1.pros_and_cons.length ||  product2.pros_and_cons.length" :product2="product2"
                   :product1="product1"></ProsAndCons>
      <Faqs class="mb-4" @onData="(v) => {formData.faq = v}" v-if="product1.faqs.length ||  product2.faqs.length"
            :product2="product2" :product1="product1"></Faqs>
      <div class="p-3 mb-4 bg-white rounded">
        <button class="btn btn-primary" @click="onMerge()">مرج شود</button>
      </div>
    </template>
  </div>
</template>

<script>
import Details from "./components/Details.vue";
import Explain from "./components/Explain.vue";
import Attrs from "./components/Attrs";
import Images from "./components/Images";
import ProsAndCons from "./components/ProsAndCons";
import Faqs from "./components/Faqs";

export default {
  name: "Index",
  components: {Details, Explain, Attrs, Images, ProsAndCons, Faqs},
  data() {
    return {
      formData: {
        details: null,
        explain: null,
        attrs: null,
        images: null,
        pros_and_cons: null,
        faq: null
      },
      productId1: null,
      productId2: null,
      product1: null,
      product2: null,
      loading: false
    }
  },
  methods: {
    onMerge() {
      this.$swal({
        title: 'مرج شود؟ آیا مطمئن هستید؟',
        text: 'در صورت مرج شدن محصول غیر شاخص حذف شده و محصول شاخص مرتبط با دیتاهای انتخابی ویرایش می شود.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'بله، مرج کن!',
        cancelButtonText: 'انصراف',
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          this.formData.product_id_1 = this.productId1;
          this.formData.product_id_2 = this.productId2;
          axios.post(this.apiUrl, this.formData)
              .then((response) => {
                this.$root.toastr.success('محصول ها با موفقیت ادغام شدند!');
                this.productId1 = null;
                this.productId2 = null;
                this.product1 = null;
                this.product2 = null;
              })
              .catch((error) => {
                this.$root.fireError(error);
              }).finally(() => {
            this.loading = false;
          });
        }
      });
    },
    onData() {
      axios['get'](`${this.apiUrl}?product_id_1=${this.productId1}&product_id_2=${this.productId2}`)
          .then((response) => {
            this.product1 = response.data.product1;
            this.product2 = response.data.product2;
          })
          .catch((error) => {
            this.$root.fireError(error);
          }).finally(() => {
        this.loading = false;
      });
    }
  },
  watch: {
    formData: {
      handler(v) {
        // console.log(v)
      },
      deep: true
    },
  },
  computed: {
    apiUrl() {
      return this.$root.siteUrl + 'admin/products/duplicate-joining';
    },
  },
}
</script>

<style scoped>

</style>