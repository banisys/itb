<template>
  <VueSlideToggle :open="intOpen">
    <div :class="{'pt-0': simple,'pt-3': !simple}">
      <template v-if="optionsCount > 1">
        <div class="group-name" :class="{'m-0 mb-2 mt-2': simple}">
          گروه
          {{ option.name }}
        </div>
      </template>
      <div class="range">
        <div class="text-secondary d-flex"  :class="{'p-0': simple,'pt-1 pb-1 pr-2 pl-2' : !simple}">
          حدود مدنظر
          &nbsp;
        </div>
        <div class="d-flex align-items-center justify-content-start  pt-3 pb-3 num-fa"  :class="{'p-0': simple,'pr-2 pl-2' : !simple}">
          <template
              v-if="min >= 0 && typeof(min) == 'number' && max >= 0 && typeof(max) == 'number'">
            <div class="d-flex">
              <div :dir="isPersian(option.values.symbol) ? 'rtl' : 'ltr'">
                {{ max.toLocaleString() }}
                {{ option.values.symbol }}
              </div>
              &nbsp;
              -
              &nbsp;
              <div :dir="isPersian(option.values.symbol) ? 'rtl' : 'ltr'">
                {{ min.toLocaleString() }}
                {{ option.values.symbol }}
              </div>
            </div>
          </template>
          <template v-else>
            0
            {{ option.values.symbol }}
            &nbsp;
            -
            &nbsp;
            0
            {{ option.values.symbol }}
          </template>
        </div>
        <div dir="ltr" class="p-2 pb-4 num-fa" :class="{'pl-2 pr-2': simple,'pt-1 pb-1 pl-3 pr-3' : !simple}">
          <my-range
              v-if="show"
              :baseClassName="'multi-range-slider'"
              :min="option.values.min"
              :max="option.values.max"
              :step="stepCalculator()"
              :ruler="false"
              :label="true"
              :minValue="min"
              :maxValue="max"
              @input="rangeChangedValues"
              @onDown="disabled = false"
              @onRange="onRange"
              :disabled="disabled"
          />
        </div>
      </div>
    </div>
  </VueSlideToggle>
</template>

<script>
import {VueSlideToggle} from 'vue-slide-toggle'
import myRange from "@/js/components/common/myRange.vue";

export default {
  data() {
    return {
      disabled: true,
      min: 0,
      max: 0,
      intOpen: false,
      show: false
    }
  },
  name: "check",
  components: {
    VueSlideToggle,
    myRange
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
    stepCalculator() {
      let max = this.option.values.max;
      let min = this.option.values.min;
      let step = 0;
      if (min > 0 && max > 0) {
        step = ((max - min) / (max / min));
      } else if (max > 0) {
        step = max / 100;
      }
      return step;
    },
    rangeChangedValues(e) {
      this.min = e.minValue;
      this.max = e.maxValue;
    },
    isPersian(text) {
      let persian = /^[\u0600-\u06FF\s]+$/;
      return persian.test(text);
    },
    onRange() {
      this.$emit('onChange',
          [
            {
              'unit_id': this.option.values.unit_id,
              'unit_min_value': this.min,
              'unit_max_value': this.max,
            }
          ]
      );
    },
    onClear() {
      this.min = this.option.values.min;
      this.max = this.option.values.max;
      this.$emit('onChange', []);
      this.disabled = true;
    },
  },
  mounted() {
    this.intOpen = this.open;
    let relatedAttr = this.$root.searchArrObj('cgc_id', this.cKey, this.selectedAttributes);
    if (typeof relatedAttr !== "undefined" && relatedAttr.value.length) {
      relatedAttr.value.forEach((v) => {
        this.min = v.unit_min_value;
        this.max = v.unit_max_value;
      })
      this.disabled = false;
      this.$emit('hasVal');
    } else {
      this.min = this.option.values.min;
      this.max = this.option.values.max;
      //console.log(this.min, this.max)
    }
    setTimeout(() => {
      this.show = true
    }, 500)
  },
  watch: {
    selectedAttributes: {
      deep: true,
      handler(v) {
        if (!v.length) {
          this.min = this.option.values.min;
          this.max = this.option.values.max;
          this.disabled = true;
        }
      }
    },
    open: {
      handler(v) {
        this.intOpen = v;
      }
    }
  }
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
