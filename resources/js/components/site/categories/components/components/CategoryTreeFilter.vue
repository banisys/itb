<template>
  <ul class="category-tree m-0 p-0">
    <!--
    <div style="font-size: 12px">
      layer:{{ layer }} <br> selected:{{ selectedCategory.name }} <br> current:{{ currentCategory?.name ?? 'خالی' }}
      <br>
      selectedCat_child_count: {{ selectedCategory.children_count }}
      <br>
      selectedCat_layer: {{ selectedCategory.layer }}
    </div>
    -->
    <li v-for="(cat, index) in splitCategories.visible" :key="cat.id">
      <div
          class="category-item border-bottom d-flex justify-content-between"
          :class="{ active: isSelected(cat.id) }"
          @click.stop="selectCategory(cat)"
      >
        <div class="d-flex w-100">
          <template v-if="isRoot">
            <div class="d-flex align-items-center mr-2">
              <span style="font-size: 8px" class="it it-arrow-left"></span>
            </div>
          </template>
          <div class="w-100" style="text-wrap: nowrap;text-overflow: ellipsis;overflow: hidden;">
            <span :title="cat.name"> {{ cat.name }}</span>
          </div>
          <div v-if="isSelected(cat.id)" class="checkmark d-flex align-items-center">✔</div>
        </div>
      </div>
      <ul
          v-if="cat.children && cat.children.length && isExpanded(cat.id)"
          class="m-0"
      >
        <category-tree
            :layer="layer+1"
            :current-category="cat"
            :selected-category="selectedCategory"
            :is-root="false"
            :categories="cat.children"
            :selected-id="selectedId"
            @select="selectCategory"
        />
      </ul>
    </li>
    <!--
    <template v-if="isRoot">
      <li v-if="sortedCategories.length > 1" class="show-more py-2" :class="isRoot ? '' : 'border-bottom'">
        <div class="d-flex justify-content-between cursor-pointer" @click="toggle =!toggle">
          <div
              style="padding-right: 0.5rem !important; padding-left: 10px;text-wrap: nowrap; text-overflow: ellipsis; overflow: hidden;">
            {{ toggle ? 'بستن سایر دسته‌ها' : 'سایر دسته‌های اصلی' }}
          </div>
          <div class="d-flex align-items-center">
            <span style="font-size: 8px" :class="toggle ? 'it it-arrow-up' : 'it it-arrow-down'"></span>
          </div>
        </div>
      </li>
    </template>
    -->
    <template v-if="!isRoot">
      <template
          v-if="(selectedCategory.layer <= 1 && (selectedCategory.layer === 1 && !selectedCategory.children_count)) || !selectedCategory.parent_id">
        <div>
          <!--
          class="scroll-shadow"
          :class="{'scrolling-up': !isScrolledToTop, 'scrolling-down': !isScrolledToBottom}"
          -->
          <div
              style="max-height: 150px;overflow: auto"
          >
            <!--
            class="scroll-shadow-content"
            @scroll="handleScroll"
            ref="scrollableContent"
            -->
            <div v-for="(cat, index) in splitCategories.invisible" :key="cat.id">
              <div
                  class="category-item d-flex justify-content-between"
                  :class="{ active: isSelected(cat.id) ,'border-bottom': index < splitCategories.invisible.length - 1}"
                  @click.stop="selectCategory(cat)"
              >
                <div class="d-flex w-100">
                  <template v-if="isRoot">
                    <div class="d-flex align-items-center mr-2">
                      <span style="font-size: 8px" class="it it-arrow-left"></span>
                    </div>
                  </template>
                  <div class="w-100">
                    <!--              text-wrap: nowrap;text-overflow: ellipsis;overflow: hidden;-->
                    <span :title="cat.name"> {{ cat.name }}</span>
                  </div>
                  <div v-if="isSelected(cat.id)" class="checkmark d-flex align-items-center">✔</div>
                </div>
              </div>
              <ul
                  v-if="cat.children && cat.children.length && isExpanded(cat.id)"
                  class="m-0"
              >
                <category-tree
                    :layer="layer+1"
                    :is-root="false"
                    :selected-category="selectedCategory"
                    :current-category="cat"
                    :categories="cat.children"
                    :selected-id="selectedId"
                    @select="selectCategory"
                />
              </ul>
            </div>
          </div>
        </div>
      </template>
      <template v-else>
        <!--&& (selectedCategory.layer === 1 && !selectedCategory.children_count)) || !selectedCategory.parent_id-->
        <template v-if="layer >= 2">
          <li v-if="sortedCategories.length > 1" class="show-more py-2">
            <div class="d-flex justify-content-between cursor-pointer" @click="toggle =!toggle">
              <div
                  style="padding-right: 0.5rem !important; padding-left: 10px;">
                <!--text-decoration: underline  text-wrap: nowrap; text-overflow: ellipsis; overflow: hidden;  {{ toggle ? ('بستن سایر زیر دسته‌ها ') : (' سایر زیر دسته‌های ' + (currentCategory?.name || '')) }}-->
                {{ toggle ? ('بستن زیر دسته‌ها ') : (' زیر دسته‌ها ') }}
              </div>
              <div class="d-flex align-items-center">
                <span style="font-size: 8px" :class="toggle ? 'it it-arrow-up' : 'it it-arrow-down'"></span>
              </div>
            </div>
          </li>
          <VueSlideToggle :open="toggle" :duration="500">
            <li v-for="(cat, index) in splitCategories.invisible" :key="cat.id">
              <div
                  class="category-item d-flex justify-content-between"
                  :class="{ active: isSelected(cat.id),'border-bottom': index < splitCategories.invisible.length - 1}"
                  @click.stop="selectCategory(cat)"
              >
                <div class="d-flex w-100">
                  <template v-if="isRoot">
                    <div class="d-flex align-items-center mr-2">
                      <span style="font-size: 8px" class="it it-arrow-left"></span>
                    </div>
                  </template>
                  <div class="w-100" style="text-wrap: nowrap;text-overflow: ellipsis;overflow: hidden;">
                    <span :title="cat.name"> {{ cat.name }}</span>
                  </div>
                  <div v-if="isSelected(cat.id)" class="checkmark d-flex align-items-center">✔</div>
                </div>
              </div>
              <ul
                  v-if="cat.children && cat.children.length && isExpanded(cat.id)"
                  class="m-0"
              >
                <category-tree
                    :layer="layer+1"
                    :is-root="false"
                    :selected-category="selectedCategory"
                    :current-category="cat"
                    :categories="cat.children"
                    :selected-id="selectedId"
                    @select="selectCategory"
                />
              </ul>
            </li>
          </VueSlideToggle>
        </template>
      </template>
    </template>
  </ul>
</template>

<script>
import {VueSlideToggle} from "vue-slide-toggle";

export default {
  components: {
    'vue-slide-toggle': VueSlideToggle,
  },
  name: "CategoryTree",
  props: {
    categories: {type: Array, required: true},
    currentCategory: {type: Object, required: false},
    selectedCategory: {type: Object, required: true},
    selectedId: {type: Number, default: null},
    isRoot: {type: Boolean, default: true},
    layer: {type: Number, default: 0},
  },
  data() {
    return {
      isScrolledToTop: true,
      isScrolledToBottom: false,
      toggle: false,
      showAll: false,
    };
  },
  computed: {
    sortedCategories() {
      if (!this.categories?.length) return [];
      const pathToSelected = this.selectedId
          ? this.getPathToSelected(this.categories, this.selectedId)
          : [];
      if (!pathToSelected.length) return this.categories;
      const selectedPathCats = this.categories.filter(cat =>
          pathToSelected.includes(cat.id)
      );
      const others = this.categories.filter(cat =>
          !pathToSelected.includes(cat.id)
      );
      return [...selectedPathCats, ...others];
    },
    splitCategories() {
      if (!this.categories) return {visible: [], invisible: []};
      let visible = [];
      let invisible = [];
      const pathToSelected = this.getPathToSelected(this.categories, this.selectedId);
      visible = this.sortedCategories.filter(cat => pathToSelected.includes(cat.id));
      invisible = this.sortedCategories.filter(cat => !pathToSelected.includes(cat.id));
      return {visible, invisible};
    },
    remainingCategories() {
      return this.sortedCategories.slice(this.splitCategories.length);
    },
  },
  methods: {
    handleScroll(event) {
      const element = event.target;
      const threshold = 3;
      this.isScrolledToTop = element.scrollTop <= threshold;
      this.isScrolledToBottom = element.scrollHeight - element.scrollTop - element.clientHeight <= threshold;
    },
    toggleShowAll() {
      this.showAll = !this.showAll;
    },
    findCategoryById(cats, id) {
      for (let c of cats) {
        if (c.id === id) return c;
        if (c.children?.length) {
          const found = this.findCategoryById(c.children, id);
          if (found) return found;
        }
      }
      return null;
    },
    selectCategory(cat) {
      this.$emit("select", cat);
    },
    isSelected(id) {
      return this.selectedId === id;
    },
    isExpanded(id) {
      const openPathIds = this.getPathToSelected(this.categories, this.selectedId);
      return openPathIds.includes(id);
    },
    getPathToSelected(cats, selectedId, path = []) {
      for (let c of cats) {
        const newPath = [...path, c.id];
        if (c.id === selectedId) return newPath;
        if (c.children?.length) {
          const found = this.getPathToSelected(c.children, selectedId, newPath);
          if (found.length) return found;
        }
      }
      return [];
    },
  },
};
</script>

<style lang="scss" scoped>
.scroll-shadow {
  position: relative;
}

.scroll-shadow-content {
  scrollbar-width: thin;
  scrollbar-color: #c1c1c1 transparent;
}

.scroll-shadow-content::-webkit-scrollbar {
  width: 6px;
}

.scroll-shadow-content::-webkit-scrollbar-track {
  background: transparent;
}

.scroll-shadow-content::-webkit-scrollbar-thumb {
  background-color: #c1c1c1;
  border-radius: 3px;
}

.scroll-shadow::before,
.scroll-shadow::after {
  content: '';
  position: absolute;
  left: 0;
  right: 0;
  height: 15px;
  pointer-events: none;
  z-index: 2;
  opacity: 0;
  transition: opacity 0.3s;
}

.scroll-shadow::before {
  top: 0;
  background: linear-gradient(to bottom, rgba(0, 0, 0, 0.1) 0%, transparent 100%);
}

.scroll-shadow::after {
  bottom: 0;
  background: linear-gradient(to top, rgba(0, 0, 0, 0.1) 0%, transparent 100%);
}

.scroll-shadow.scrolling-up::before,
.scroll-shadow.scrolling-down::after {
  opacity: 0.5;
}

.border-bottom {
  border-bottom: 1px dashed lightgrey !important;
}


.category-tree {
  list-style: none;
  padding: 0;
  margin: 0;
}

.category-item {
  cursor: pointer;
  padding: 10px 8px 10px 0;
  transition: 0.2s;

  &:hover {
    background: #f8f8f8;
  }
}

.category-item.active {
  font-weight: bold;
  color: #2196f3;
}

.checkmark {
  color: green;
  margin-right: 5px;
}

.show-more {
  cursor: pointer;
  font-weight: bold;
}
</style>
