<template>
  <VueSlideToggle :open="intOpen">
    <template v-if="optionsCount > 1">
      <div class="group-name">
        {{ option.name }}
      </div>
    </template>
    <ul class="options"
        :class="{'p-0': simple}"
        :style="[option.values > 10 ? { maxHeight: '300px' , overflowY: 'scroll'} : '']"
    >
      <template v-if="option.unitZeroEqual">
        <li class="d-flex align-items-center" :class="'mb-2'">
          <input
              v-on:change="onChange()"
              class="m-0 p-0"
              type="checkbox"
              :id="option.indicatorUnitId + '_' + cKey + '_' + 0 + '_' + 0"
              :value="option.indicatorUnitId + '_' + 0 + '_' + 0"
              v-model="unitValues">
          &nbsp;
          <label
              class="m-0 p-0 d-flex"
              :for="option.indicatorUnitId + '_' + cKey + '_' + 0 + '_' + 0"
          >
            {{option.unitZeroEqual}}
          </label>
        </li>
      </template>
      <template v-for="(value,index) in option.values">
        <li class="d-flex align-items-center" :class="[index+1 < option.values.length  ? 'mb-2' : '']">
          <input
              v-on:change="onChange()"
              class="m-0 p-0"
              type="checkbox"
              :id="cKey + index + value.unit_id + generateId(value.min  , value.max)"
              :value="value.unit_id + '_' + value.min * 1 + '_' + value.max * 1"
              v-model="unitValues">
          &nbsp;
          <label
              class="m-0 p-0 d-flex"
              :for="cKey + index + value.unit_id +  generateId(value.min  , value.max)"
          >
            &nbsp;
            <template v-if="!value.min">
              کمتر از
            </template>
            <template v-else-if="value.min && value.max">
              از
            </template>
            &nbsp;
            <template v-if="value.min">
            <span class="d-flex" :dir="isPersian(value.symbol) ? 'ltr' : 'rtl'">
            <span>
              {{ value.symbol }}
            </span>
            <template v-if="option.unitWithSpace">&nbsp;</template>
            <span>
              {{ parseFloat(value.min).toString() }}
            </span>
            </span>
            </template>
            <template v-if="value.min && value.max">
              &nbsp;
              تا
              &nbsp;
            </template>
            <template v-if="value.max">
            <span class="d-flex" :dir="isPersian(value.symbol) ? 'ltr' : 'rtl'">
            <span>
              {{ value.symbol }}
            </span>
            <template v-if="option.unitWithSpace">&nbsp;</template>
            <span>
              {{ parseFloat(value.max).toString() }}
            </span>
            </span>
            </template>
            <template v-if="!value.max">
              &nbsp;
              و بیشتر
            </template>
          </label>
        </li>
      </template>
    </ul>
  </VueSlideToggle>
</template>

<script>
import {VueSlideToggle} from 'vue-slide-toggle'

export default {
  data() {
    return {
      unitValues: [],
      intOpen: false,
      params: {},
      reload: true
    }
  },
  name: "multiple",
  components: {
    VueSlideToggle
  },
  props: {
    selectedAttributes: {
      type: Array,
    },
    optionsCount: {
      type: Number,
    },
    open: {
      type: Boolean,
    },
    option: {
      type: Object,
    },
    cKey: {
      type: Number,
      default() {
        return 0;
      }
    },
    simple: {
      type: Boolean,
      default() {
        return false
      }
    },
  },
  methods: {
    onChange() {
      let val = [];
      if (this.unitValues.length) {
        this.unitValues.forEach((v) => {
          let arr = v.split('_');
          val.push({
            'unit_id': arr[0],
            'unit_min_value': arr[1],
            'unit_max_value': arr[2],
          })
        });
      }
      this.$emit('onChange', val);
    },
    onClear() {
      this.unitValues = [];
      this.$emit('onChange', []);
    },
    generateId(min, max) {
      if (!min && max) {
        return parseFloat(max);
      } else if (!max && min) {
        return parseFloat(min);
      } else {
        return parseFloat(max + min);
      }
    },
    isPersian(text) {
      let persian = /^[\u0600-\u06FF\s]+$/;
      return persian.test(text);
    },
  },
  watch: {
    selectedAttributes: {
      deep: true,
      handler(v) {
        if (!v.length) {
          this.unitValues = [];
        }
      }
    },
    unitValues: {
      deep: true,
      handler() {
        let val = [];
        if (this.unitValues.length) {
          this.unitValues.forEach((v) => {
            let arr = v.split('_');
            val.push({
              'unit_id': arr[0],
              'unit_min_value': arr[1],
              'unit_max_value': arr[2],
            })
          });
        }
        this.$emit('onChange', val);
      }
    },
    open: {
      handler(v) {
        this.intOpen = v;
      }
    }
  },
  mounted() {
    this.intOpen = this.open;
    let relatedAttr = this.$root.searchArrObj('cgc_id', this.cKey, this.selectedAttributes);
    if (typeof relatedAttr !== "undefined" && relatedAttr.value.length) {
      let val = [];
      relatedAttr.value.forEach((v) => {
        val.push(v.unit_id + '_' + v.unit_min_value + '_' + v.unit_max_value)
      })
      this.unitValues = val;
    }
  },
}
</script>

<style lang="scss" scoped>
.options {
  padding: 10px 10px 0 0;
  margin: 0;
}

.group-name {
  margin: 10px 10px 0;
  font-weight: bold;
  font-size: 15px;
}
</style>