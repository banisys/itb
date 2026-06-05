<template xmlns:v-slot="http://www.w3.org/1999/XSL/Transform">
  <div>
    <v-select
        ref="vSelect"
        :disabled="disabled && !disabledTitle"
        :class="'v-select-disabled'"
        v-model="iValue"
        class="form-select"
        :placeholder="!loadingMode ? vSelectData.placeholder : 'در حال بارگذاری..'"
        :reduce="(option) => option[vSelectData.options.format.optionValueName]"
        :options="paginated"
        :label="vSelectData.options.format.optionLabelName"
        @input="onChange"
        @search="onSearch"
        :clearable="vSelectData.clearable"
        :components="vSelectData.components"
        :searchable="vSelectData.searchable"
        :multiple="vSelectData.multiple"
        dir="rtl">
      <template #selected-option="option">
        <div class="selected-value-box-container">
          <template v-if="vSelectData.showWithPlaceholder">{{ vSelectData.placeholder }}:</template>
          <span v-if="typeof option[vSelectData.options.format.optionValueName] !== 'undefined'"
                v-html="option[vSelectData.options.format.optionLabelName]"></span>
          <span v-else-if="loadingMode">در حال بارگذاری..</span>
          <span v-else>...</span>
        </div>
      </template>
      <template v-slot:option="option">
        <span v-html="option[vSelectData.options.format.optionLabelName]"></span>
      </template>
      <template v-slot:no-options="{ search, searching }">
        <template v-if="searching">
          هیچ نتیجه ای برای

          <em>(({{ search }}))</em>

          پیدا نشد!
        </template>
        <em v-else style="opacity: 0.5">
          <template v-if="disabledTitle">
            {{ disabledTitle }}
          </template>
          <template v-else>
            نتیجه ای پیدا نشد!
          </template>
        </em>
      </template>
      <template #open-indicator="{ attributes }">
      <span v-bind="attributes">
         <i class="it it-arrow-down"></i>
      </span>
      </template>
      <template #de-select="{ attributes }">
        <span v-bind="attributes">#</span>
      </template>
      <template v-if="vSelectData.pagination">
        <div slot="list-footer" class="pagination" v-if="hasPrevPage || hasNextPage">
          <button type="button" class="btn btn-sm btn-dark" :disabled="!hasPrevPage" @click="offset -= limit">
            قبلی
          </button>
          <button type="button" class="btn btn-sm btn-primary" :disabled="!hasNextPage"
                  @click="offset += limit">
            بعدی
          </button>
        </div>
      </template>
    </v-select>
  </div>
</template>

<script>

import Vue from 'vue'

import vSelect from 'vue-select'

import 'vue-select/dist/vue-select.css';

Vue.component('v-select', vSelect);

export default {
  name: "my-select",
  data: function () {
    return {
      attributes: {
        'ref': 'openIndicator',
        'role': 'presentation',
        'class': 'vs__open-indicator',
      },
      started: true,
      search: '',
      offset: 0,
      limit: 1,
      lastValue: null,
      iValue: null,
    }
  },
  props: {
    vSelectData: {
      type: Object,
      default() {
        return {};
      }
    },
    value: {
      default() {
        return null;
      }
    },
    disabled: {
      default() {
        return false;
      }
    },
    disabledTitle: {
      type: String,
      default() {
        return '';
      }
    },
    loadingMode: {
      type: Boolean,
      default() {
        return false;
      }
    }
  },
  computed: {
    filtered() {
      const vSelectData = this.vSelectData;
      const data = vSelectData.options.data;
      // if (item[vSelectData.options.format.optionLabelName]) { }
      return data.filter((item) =>
          item[vSelectData.options.format.optionLabelName] ? item[vSelectData.options.format.optionLabelName].toLocaleLowerCase().includes(this.search.toLocaleLowerCase()) : ''
      )

    },
    paginated() {
      const pagination = this.vSelectData.pagination;
      if (pagination) {
        if (this.started) {
          this.offset = pagination.offset;
          this.limit = pagination.limit;
          this.started = false;
        }
        return this.filtered.slice(this.offset, this.limit + this.offset)
      } else {
        return this.filtered;
      }
    },
    hasNextPage() {
      const nextOffset = this.offset + this.limit;
      return Boolean(
          this.filtered.slice(nextOffset, this.limit + nextOffset).length
      )
    },
    hasPrevPage() {
      const prevOffset = this.offset - this.limit;
      return Boolean(
          this.filtered.slice(prevOffset, this.limit + prevOffset).length
      )
    },
    dVal: {
      get() {
        return this.vSelectData['options']['data'][this.vSelectData['options']['data'].findIndex(x => x.value === this.value)];
      },
      set(val) {
        this.$emit('input', val);
      }
    }
  },
  methods: {
    onChange(val) {
      this.$emit('change', val);
    },
    onSearch(query) {
      this.search = query;
      this.offset = 0
    },
  },
  watch: {
    value: function (v) {
      this.iValue = v
    }
  },
  created() {
  },
  updated() {
  },
  mounted() {
    if (this.value) {
      this.iValue = this.value;
    }
  }

}
</script>

<style lang="scss">
.selected-value-box-container {
  position: relative;

  &:nth-child(1) {
    white-space: nowrap;
  }
;
  display: block;
  align-items: baseline;
  text-overflow: ellipsis;
  overflow: hidden;
  height: 1.6em;
  white-space: nowrap;
  left: 0;
  width: 90%;
}

.select-close-icon {
  font-size: 12px;
}

.pagination > button {
  margin: 15px 5px 0 5px;
}

.form-select .vs__search {
  margin: 0;
  font-size: 14px;
}

.form-select {
  font-size: 14px;
}

.form-select .vs__search::placeholder,
.form-select .vs__dropdown-toggle,
.form-select .vs__dropdown-menu {
  //background: #ffffff;
  z-index: 100;
  /*color: #007bff;*/
}

.form-select .vs__dropdown-toggle {
  padding: 5px 0 5px 0 !important;
}

.form-select .vs__clear,
.form-select .vs__open-indicator {
  fill: #007bff;
}

.form-select .vs__clear {
  display: flex;
  justify-content: center;
  align-items: center;
  color: rgb(206, 29, 36);
  font-size: 20px;
  margin-left: 10px !important;
}

.form-select .vs__open-indicator {
  color: #007bff;
  display: flex;
  justify-content: center;
  align-items: center;
}

.vs__fade-enter-active,
.vs__fade-leave-active {
  transition: all ease 0.1s;
}


.form-select .vs__dropdown-option {
  min-height: 25px;
  line-height: 25px;
  transition: all ease 0.1s;
}

.form-select .vs__dropdown-toggle {
  height: 45px;
}

.form-select .vs__selected-options {
  position: relative;
}

.form-select .vs__selected {
  width: 100%;
  position: absolute;
  margin: 0;
  top: 0;
  bottom: 0;
  right: 15px;
  left: 30px;
  //text-overflow: ellipsis;
  //overflow: hidden;
  //white-space: nowrap;
}

.form-select .vs__actions {
  margin: 0 15px 0 5px;
}

/*.vs__open-indicator*/
/*.vs__dropdown-toggle*/
/*.vs__dropdown-menu*/
/*.vs__clear*/
/*.vs__selected*/
/*.vs__no-options*/
/*.vs__spinner*/
/*.vs__deselect*/
/*.vs__active*/
/*.vs__fade*/


</style>
