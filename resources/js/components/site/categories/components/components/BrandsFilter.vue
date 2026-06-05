<template>
  <div class="filters-box">
    <!-- جستجو -->
    <div class="search-inner d-flex">
      <div class="filters-icon-box d-flex justify-content-center align-items-center font-weight-bold">
        <i class="it it-search"></i>
      </div>
      <input
          v-model="searchQuery"
          class="search-input font-weight-bold form-control border-0 p-0"
          placeholder="جستجو برند"
          @input="filterBrands"
      />
    </div>
    <ul class="brand-list">
      <li
          v-for="brand in filteredBrands"
          :key="brand.id"
          class="brand-item d-flex align-items-center"
      >
        <input
            type="checkbox"
            :id="'brand-' + brand.id"
            :value="brand.id"
            v-model="localSelected"
            class="brand-checkbox"
        />
        <label :for="'brand-' + brand.id" class="brand-label w-100 cursor-pointer">
          <span class="d-flex justify-content-between justify-content-center w-100">
            <span>{{ brand.page_title }}</span> <span style="color: grey">{{ brand.name }}</span>
          </span>
        </label>
      </li>
    </ul>
  </div>
</template>

<script>
export default {
  components: {},
  name: "brands",
  props: {
    brands: {type: Array, required: true},
    value: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      searchQuery: "",
      filteredBrands: [],
      localSelected: [],
    };
  },
  watch: {
    // فقط وقتی مقدار واقعاً فرق کنه بروزرسانی کن
    value: {
      immediate: true,
      handler(val) {
        if (JSON.stringify(val) !== JSON.stringify(this.localSelected)) {
          this.localSelected = [...val];
        }
      }
    },
    localSelected(val) {
      if (JSON.stringify(val) !== JSON.stringify(this.value)) {
        this.$emit("input", val);
      }
    }
  },
  methods: {
    filterBrands() {
      const q = this.searchQuery.trim().toLowerCase();
      this.filteredBrands = this.brands.filter(b => (b.name.toLowerCase().includes(q)) || b.page_title.toLowerCase().includes(q));
    },
  },
  mounted() {
    this.filteredBrands = this.brands;
  },
};
</script>

<style lang="scss" scoped>
.filters-box {
  max-height: 275px;
  color: grey;
}

.search-inner {
  background-color: rgb(250, 250, 250);
  border-radius: 6px;
  margin-bottom: 10px;
}

.filters-icon-box {
  padding: 0 10px 0 5px;
  font-size: 12px;
  color: grey;
}

.search-input {
  height: 40px;
  width: 100%;
  font-size: 12px;
  background-color: transparent;
  color: grey;
  outline: none !important;
  box-shadow: none !important;
}

.search-input::placeholder {
  color: grey;
  opacity: 0.8;
}

.search-input:focus {
  outline: none !important;
  box-shadow: none !important;
}

.brand-list {
  list-style-type: none;
  padding: 0;
  margin: 0;
  overflow: auto;
  max-height: 225px;
}

.brand-item {
  background-color: white;
  padding: 10px 8px;
  border-radius: 6px;
  //margin-bottom: 5px;
  &:last-child {
    margin-bottom: 10px;
  }
}

.brand-item:hover {
  background-color: #f1f1f1;
  cursor: pointer;
}

.brand-checkbox {
  margin-left: 6px;
}

.brand-label {
  font-size: 13px;
  color: #333;
  margin: 0;
}

.brand-checkbox {
  appearance: none;
  -webkit-appearance: none;
  width: 20px;
  height: 20px;
  border: 2px solid #ccc;
  border-radius: 4px;
  margin-left: 6px;
  position: relative;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
}

.brand-checkbox:hover {
  border-color: #999;
}

.brand-checkbox:checked {
  background-color: #007bff;
  border-color: #007bff;
}

.brand-checkbox:checked::after {
  content: '';
  position: absolute;
  top: 2px;
  left: 5px;
  width: 6px;
  height: 10px;
  border: solid #fff;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
}
</style>
