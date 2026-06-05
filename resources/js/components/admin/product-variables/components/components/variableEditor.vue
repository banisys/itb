<template>
  <div
      class="modal fade"
      :id="elClass"
      tabindex="-1"
      role="dialog"
      :aria-labelledby="elClass + `Label`"
      aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content overflow-auto">
        <div class="modal-header">
          <div class="modal-title">
            <button class="btn btn-sm" @click="onClose">
              <span class="it it-close"></span>
            </button>
            ساخت متغیر جدید
          </div>
        </div>
        <div class="modal-body mx-auto w-100">
          <label>
            نام گروه بندی:
          </label>
          <input class="form-control" v-model="formData.group_name" placeholder="نام گروه بندی" type="text"/>
          <div class="d-flex justify-content-between align-items-center mt-3 p-2 va-container" v-for="item in items">
            <div class="d-flex align-items-center va-box">
              {{ item.name }}
            </div>
            <div class="va-box d-flex justify-content-center align-items-center">
              <input v-model="item.color" type="color">
              &nbsp;
              &nbsp;
              <input v-model="item.value" class="form-control" placeholder="مقدار متغیر" type="text"/>
            </div>
          </div>
        </div>
        <div class="modal-footer  w-100">
          <div class="row w-100">
            <button class="btn btn-primary" @click="onSubmit()">
              ویرایش
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "VariableCreator",
  props:['elClass'],
  data() {
    return {
      pvg_id: null,
      formData: {
        group_name: null,
        items: [],
      },
      items: [],
    }
  },
  methods: {
    onSubmit() {
      let url = this.$root.siteUrl + 'admin' + '/product-variables/' + this.pvg_id + '/update';
      this.formData.items = [];
      this.items.forEach((v) => {
        this.formData.items.push({
          id: v.id,
          value: v.value,
          color: v.color
        })
      })
      axios.post(url, this.formData)
          .then((r) => {
            this.$root.toastr.success('با موفقیت اطلاعات داده شده ذخیره شد!');
            this.$emit('onEdited');
          })
          .catch((e) => {
            this.$root.fireError(e);
          });
    },
    onModal(variableGroup, items) {
      $('#' + this.elClass).modal('show');
      this.formData.group_name = variableGroup.name;
      this.items = items;
      this.pvg_id = variableGroup.id;
    },
    onClose() {
      $('#' + this.elClass).modal('hide');
    }
  }
}
</script>

<style scoped>
.va-container {
  background-color: #f1f1f1;
}

.va-box {
  width: 50%;
  height: 37px;
}
</style>