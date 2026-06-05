<template>
  <div>
    <div class="row">
      <div class="col-sm-6">
        <h3 v-if="productId">نقاط قوت</h3>
        <div v-for="(pro, index) in prosList" :key="pro.uniqueId">
          <div class="d-flex align-items-center justify-content-center mt-2 mb-2">
            <input
                class="form-control"
                type="text"
                v-model="pro.reason"
                placeholder="قوت"
                @blur="emitChanges"
            />
            &nbsp;
            <button
                type="button"
                @click="removePro(index)"
                class="btn btn-danger"
            >
              <span class="fa fa-close"></span>
            </button>
          </div>
        </div>
        <button type="button" @click="addPro" class="btn btn-primary mt-2 mb-2">
          افزودن قوت
        </button>
      </div>

      <div class="col-sm-6">
        <h3 v-if="productId">نقاط ضعف</h3>
        <div v-for="(con, index) in consList" :key="con.uniqueId">
          <div class="d-flex align-items-center justify-content-center mt-2 mb-2">
            <input
                class="form-control"
                type="text"
                v-model="con.reason"
                placeholder="ضعف"
                @blur="emitChanges"
            />
            &nbsp;
            <button
                type="button"
                @click="removeCon(index)"
                class="btn btn-danger"
            >
              <span class="fa fa-close"></span>
            </button>
          </div>
        </div>
        <button type="button" @click="addCon" class="btn btn-primary mt-2 mb-2">
          افزودن ضعف
        </button>
      </div>

      <div class="col-sm-12 border-top mt-3" v-if="productId">
        <button @click="onStore" type="button" class="btn btn-success mt-2 mb-2">
          ذخیره
        </button>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "ProsAndCons",
  props: {
    productId: {
      type: [Number, String],
      default: null
    },
    value: {
      type: Object,
      default: () => ({ pros: [], cons: [] })
    }
  },
  data() {
    return {
      prosList: [],
      consList: []
    };
  },
  computed: {
    isInternalMode() {
      return !!this.productId;
    }
  },
  watch: {
    value: {
      immediate: true,
      deep: true,
      handler(val) {
        if (!this.isInternalMode) {
          this.prosList = this.normalize(val.pros);
          this.consList = this.normalize(val.cons);
        }
      }
    }
  },
  methods: {
    normalize(list) {
      return (list || []).map(item =>
          typeof item === "string"
              ? { uniqueId: this.$root.uniqueId(5), reason: item }
              : item
      );
    },
    emitChanges() {
      this.$emit("input", {
        pros: this.prosList.map(p => p.reason),
        cons: this.consList.map(c => c.reason)
      });
    },
    addPro() {
      if (this.prosList.length >= 10) return;
      this.prosList.push({ uniqueId: this.$root.uniqueId(5), reason: "" });
      this.emitChanges();
    },
    addCon() {
      if (this.consList.length >= 10) return;
      this.consList.push({ uniqueId: this.$root.uniqueId(5), reason: "" });
      this.emitChanges();
    },
    removePro(index) {
      this.prosList.splice(index, 1);
      this.emitChanges();
    },
    removeCon(index) {
      this.consList.splice(index, 1);
      this.emitChanges();
    },
    onStore() {
      this.$root.loading = true;
      axios
          .post(
              `${this.$root.siteUrl}admin/product/${this.productId}/update-pros-and-cons`,
              {
                pros: this.prosList,
                cons: this.consList
              }
          )
          .then(() => {
            this.$root.toastr.success("با موفقیت ویرایش شد!");
          })
          .catch(error => {
            this.$root.toastr.error(JSON.stringify(error.response.data.errors));
          })
          .finally(() => {
            this.$root.loading = false;
          });
    },
    fetchData() {
      this.$root.loading = true;
      axios
          .get(`${this.$root.siteUrl}admin/product/${this.productId}/pros-and-cons`)
          .then(response => {
            this.consList = this.normalize(response.data.cons);
            this.prosList = this.normalize(response.data.pros);
          })
          .catch(() => {})
          .finally(() => {
            this.$root.loading = false;
          });
    }
  },
  mounted() {
    if (this.isInternalMode) {
      this.fetchData();
    }
  }
};
</script>

<style scoped></style>
