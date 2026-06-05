<template>
  <div class="sorting-items-container">
    <label v-for="item in visibleItems" :key="item.value"
           class="pl-3 pr-3 pt-2 pb-2 cursor-pointer d-flex align-items-center m-0">
      <input
          type="radio"
          name="sorting"
          :value="item.value"
          v-model="currentSort"
          @change="emitSort"
      />
      <span class="ml-2" :class="currentSort === item.value ? 'text-danger' : ''">
        {{ item.label }}
      </span>
    </label>
  </div>
</template>

<script>
export default {
  props: {
    value: String,  // v-model
    mode: String,
  },
  data() {
    return {
      items: [
        {value: 'cheapest', label: 'ارزان‌ترین'},
        {value: 'costliest', label: 'گران‌ترین'},
        {value: 'latest', label: 'آخرین بروزرسانی'},
        // {value: 'sellers-count', label: 'تعداد فروشگاه‌ها'},
        {value: 'most-relevant', label: 'مرتبط‌ترین', elasticOnly: true},
      ],
      currentSort: '',   // مقدار فعلی رادیو
    }
  },
  computed: {
    visibleItems() {
      return this.items.filter(i =>
          !i.elasticOnly || (i.elasticOnly && this.mode === 'elastic')
      );
    }
  },
  watch: {
    // وقتی prop value تغییر کنه، currentSort هم آپدیت بشه
    value: {
      immediate: true,
      handler(val) {
        this.currentSort = val;
      }
    }
  },
  methods: {
    emitSort() {
      this.$emit('input', this.currentSort);  // v-model
      this.$emit('change', this.currentSort);
    }
  }
};
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}
</style>
