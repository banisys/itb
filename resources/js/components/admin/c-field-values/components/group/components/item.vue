<template>
  <div class="d-flex justify-content-center align-items-center c-field-value-groups">
    <input class="form-control" :disabled="!$root.can('update', 'Unit')" v-model="name"/>
    <a v-if="can('update','Unit')" @click="onUpdate(rowData.id)"
       class="btn btn-sm btn-success mr-2 ml-2">
      <span class="fa fa-save"></span>
    </a>
    <a v-if="can('delete','Unit')" class="btn btn-sm btn-danger mr-2 ml-2"
       @click="onDelete(rowData.id,'unit')">
      <span class="fa fa-trash"></span>
    </a>
  </div>
</template>

<script>
import axiosMixin from "../../../../../common/axiosMixin";
import errorbag from "../../../../../../errorbag";

export default {
  data() {
    return {
      errors: new errorbag(),
      loading: true,
      name: null,
    }
  },
  mixins: [axiosMixin],
  props: ['rowData', 'user'],
  name: "item",
  methods: {
    async onUpdate(id) {
      this.loading = true;
      try {
        await axios.put('admin/c-field-value-groups/' + id, {'name': this.name});
        this.loading = false;
        this.$root.$data.toastr.success('مقدار با موفقیت ویرایش شد!');
        this.$emit('refresh');
      } catch (error) {
        this.loading = false;
        this.$refs.myList.refresh();
        if (error.response.status === 403 || error.response.status === 500) {
          this.$root.$data.toastr.error(error.response.data.message);
        } else if (error.response.status === 422) {
          const errors = error.response.data.errors;
          this.$root.$data.toastr.error(errors.name.join(" و "));
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
      }
    },

    async onDelete(id) {
      this.loading = true;
      try {
        await axios.delete('admin/c-field-value-groups/' + id);
        this.loading = false;
        this.$root.$data.toastr.success('مقدار با موفقیت حذف شد!');
        this.$emit('refresh');
      } catch (error) {
        this.loading = false;
        this.$emit('refresh');
        if (error.response.status === 403 || error.response.status === 500) {
          this.$root.$data.toastr.error(error.response.data.message);
        } else {
          this.$root.$data.toastr.error('خطا در انجام عملیات!');
        }
      }
    },

    can: function (action, model) {
      return this.$root.can(action, model, this.user);
    },
  },
  watch: {
    rowData: {
      handler(v) {
        this.name = v.name;
      },
      deep: true
    }
  },
  mounted() {
    this.name = this.rowData.name;
  }
}
</script>
<style scoped>
.c-field-value-groups {
  width: 350px;
  margin: auto;
}
</style>
