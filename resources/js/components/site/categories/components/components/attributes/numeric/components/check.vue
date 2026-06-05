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
      <template v-for="(value,index) in option.values">
        <li class="d-flex align-items-center" :class="[index+1 < option.values.length  ? 'mb-2' : '']">
          <input
              v-on:change="onChange()"
              class="m-0 p-0"
              type="checkbox"
              :id="cKey + index + value.unit_id + parseFloat(value.unit_value)"
              :value="value.unit_id + '_' + value.unit_value * 1"
              v-model="unitValues">
          &nbsp;
          <label
              :dir="isPersian(value.symbol) ? 'ltr' : 'rtl'"
              class="m-0 p-0 d-flex"
              :for="cKey + index + value.unit_id + parseFloat(value.unit_value)"
          >
            <template v-if="parseFloat(value.unit_value)">
            <span>
             {{ value.symbol }}
            </span>
            </template>
            <template v-if="option.unitWithSpace">&nbsp;</template>
            <template v-if="!parseFloat(value.unit_value) && option.unitZeroEqual">
            <span>
              {{ option.unitZeroEqual }}
            </span>
            </template>
            <template v-else>
            <span>
            {{ parseFloat(value.unit_value).toString() }}
            </span>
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
      params: {}
    }
  },
  name: "check",
  components: {
    VueSlideToggle
  },
  props: {
    simple: {
      type: Boolean,
      default() {
        return false
      }
    },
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
  },
  methods: {
    isPersian(text) {
      let persian = /^[\u0600-\u06FF\s]+$/;
      return persian.test(text);
    },
    onChange() {
      let val = [];
      if (this.unitValues.length) {
        this.unitValues.forEach((v) => {
          let arr = v.split('_');
          val.push({
            'unit_id': arr[0],
            'unit_value': arr[1]
          })
        });
      }
      this.$emit('onChange', val);
    },
    onClear() {
      this.unitValues = [];
      this.$emit('onChange', []);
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
        val.push(v.unit_id + '_' + v.unit_value);
      })
      this.unitValues = val;
      this.$emit('hasVal');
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