<template>
  <div :class="baseClassName" @mousewheel.prevent.stop="onMouseWheel">
    <div class="bar">
      <div
          class="bar-left"
          :style="leftBarStyle"
          @click="onBarLeftClick"
      ></div>

      <!-- مکس حالا در سمت چپ است -->
      <input
          class="input-type-range input-type-range-max"
          type="range"
          :min="minPrice"
          :max="maxPrice"
          :step="step"
          :value="selectedMax"
          @input="onMaxInput"
      />

      <div
          :class="thumbClasses('left')"
          @mousedown="(e) => onThumbMouseDown('max',e)"
          @touchstart="(e) => onThumbMouseDown('max',e)"
      ></div>

      <div class="bar-inner" :class="innerBarClass">
        <div class="bar-inner-left" @click="onInnerBarLeftClick"></div>
        <div class="bar-inner-right" @click="onInnerBarRightClick"></div>
      </div>

      <!-- مین حالا در سمت راست است -->
      <input
          class="input-type-range input-type-range-min"
          type="range"
          :min="minPrice"
          :max="maxPrice"
          :step="step"
          :value="selectedMin"
          @input="onMinInput"
      />

      <div
          :class="thumbClasses('right')"
          @mousedown="(e) => onThumbMouseDown('min',e)"
          @touchstart="(e) => onThumbMouseDown('min',e)"
      ></div>

      <div
          class="bar-right"
          :style="rightBarStyle"
          @click="onBarRightClick"
      ></div>
    </div>

    <div class="ruler" v-if="ruler">
      <div v-for="n in stepCount" :key="n" class="ruler-rule"></div>
    </div>

    <div class="sub-ruler" v-if="subStepCount && ruler">
      <div v-for="n in subStepCount" :key="n" class="ruler-sub-rule"></div>
    </div>


    <div class="labels" v-if="label">

      <div
          class="label"
          v-for="(label, index) in computedLabels"
          :key="index"
      >
        <template v-if="isValidLabel(label)">
          {{ formatLabel(label) }}
        </template>
        <template v-else>
          <!--<span class="num-fa">({{minPrice.toLocaleString()}})</span>-->
          {{ label }}
        </template>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "MyRange",
  props: {
    baseClassName: {
      type: String,
      default: "multi-range-slider"
    },
    minPrice: {
      type: Number,
      required: true
    },
    maxPrice: {
      type: Number,
      required: true
    },
    value: {
      type: Object,
      required: true,
      validator: value => {
        return 'min' in value && 'max' in value;
      }
    },
    step: {
      type: Number,
      default: 1
    },
    preventWheel: {
      type: Boolean,
      default: false
    },
    ruler: {
      type: Boolean,
      default: true
    },
    label: {
      type: Boolean,
      default: true
    },
    labels: {
      type: Array,
      default: () => []
    },
    disabled: {
      type: Boolean,
      default: false
    },
  },
  data() {
    return {
      activeThumb: null,
      startX: 0,
      barBox: null,
      internalValue: {
        min: this.value.min,
        max: this.value.max
      }
    };
  },
  computed: {
    selectedMin: {
      get() {
        return Math.max(this.internalValue.min, this.minPrice);
      },
      set(value) {
        const newValue = Math.min(Math.max(value, this.minPrice), this.selectedMax - this.step);
        this.internalValue.min = newValue;
        this.emitUpdate();
      }
    },

    selectedMax: {
      get() {
        return Math.min(this.internalValue.max, this.maxPrice);
      },
      set(value) {
        const newValue = Math.max(Math.min(value, this.maxPrice), this.selectedMin + this.step);
        this.internalValue.max = newValue;
        this.emitUpdate();
      }
    },

    leftBarStyle() {
      const range = this.maxPrice - this.minPrice;
      if (range <= 0) return {width: '0%'};
      const percent = ((this.maxPrice - this.selectedMax) / range) * 100;
      return {width: `${Math.min(Math.max(percent, 0), 100)}%`};
    },

    rightBarStyle() {
      const range = this.maxPrice - this.minPrice;
      if (range <= 0) return {width: '0%'};
      const percent = ((this.selectedMin - this.minPrice) / range) * 100;
      return {width: `${Math.min(Math.max(percent, 0), 100)}%`};
    },

    innerBarClass() {
      return this.disabled ? 'gray-color' : 'red-color';
    },

    stepCount() {
      if (this.labels.length) {
        return this.labels.length - 1;
      }
      return (this.maxPrice - this.minPrice) / this.step;
    },

    subStepCount() {
      if (this.labels.length && this.step > 1) {
        return (this.maxPrice - this.minPrice) / this.step;
      }
      return 0;
    },

    computedLabels() {
      return this.labels.length ? this.labels : [this.minPrice, this.maxPrice];
    }
  },
  watch: {
    value: {
      handler(newValue) {
        this.internalValue = {
          min: Math.max(newValue.min, this.minPrice),
          max: Math.min(newValue.max, this.maxPrice)
        };
      },
      deep: true
    }
  },
  methods: {
    thumbClasses(position) {
      return [
        'thumb',
        `thumb-${position}`,
        this.disabled ? 'disabled-thumb' : 'enable-thumb'
      ];
    },

    isValidLabel(label) {
      return label >= 0 && typeof label === 'number';
    },

    formatLabel(label) {
      return label.toLocaleString();
    },

    onMinInput(event) {
      this.selectedMin = parseFloat(event.target.value);
    },

    onMaxInput(event) {
      this.selectedMax = parseFloat(event.target.value);
    },

    onThumbMouseDown(type, event) {
      //if (this.disabled) return;

      this.$emit('onDown');
      event.preventDefault();

      this.activeThumb = type;
      this.startX = this.getClientX(event);
      this.barBox = this.$el.querySelector('.bar').getBoundingClientRect();

      this.startValue =
          type === 'min' ? this.selectedMin : this.selectedMax;

      document.addEventListener('mousemove', this.onThumbMouseMove);
      document.addEventListener('mouseup', this.onThumbMouseUp);
      document.addEventListener('touchmove', this.onThumbMouseMove, {passive: false});
      document.addEventListener('touchend', this.onThumbMouseUp);
    },

    // ✅ اصلاح شده: جهت موس معکوس شده
    onThumbMouseMove(event) {
      if (!this.activeThumb) return;
      event.preventDefault();

      const clientX = this.getClientX(event);
      const dx = clientX - this.startX;
      const percentage = dx / this.barBox.width;

      // جهت معکوس
      const valueChange = -(this.maxPrice - this.minPrice) * percentage;

      let newValue = this.startValue + valueChange;
      newValue = this.roundValue(newValue);

      if (this.activeThumb === 'min') {
        this.selectedMin = Math.min(newValue, this.selectedMax - this.step);
      } else {
        this.selectedMax = Math.max(newValue, this.selectedMin + this.step);
      }
    },

    onThumbMouseUp() {
      this.$emit('onRange');
      this.activeThumb = null;

      document.removeEventListener('mousemove', this.onThumbMouseMove);
      document.removeEventListener('mouseup', this.onThumbMouseUp);
      document.removeEventListener('touchmove', this.onThumbMouseMove);
      document.removeEventListener('touchend', this.onThumbMouseUp);
    },

    getClientX(event) {
      return event.type.includes('touch')
          ? event.touches[0].clientX
          : event.clientX;
    },

    roundValue(value) {
      const fixed = this.step.toString().includes('.') ? 2 : 0;
      return parseFloat(value.toFixed(fixed));
    },

    onBarLeftClick() {
      // حالا مربوط به مکس است - کاهش مکس
      this.selectedMax = Math.max(this.selectedMax - this.step, this.selectedMin + this.step);
    },

    onInnerBarLeftClick() {
      // افزایش مکس
      this.selectedMax = Math.min(this.selectedMax + this.step, this.maxPrice);
    },

    onBarRightClick() {
      // حالا مربوط به مین است - افزایش مین
      this.selectedMin = Math.min(this.selectedMin + this.step, this.selectedMax - this.step);
    },

    onInnerBarRightClick() {
      // کاهش مین
      this.selectedMin = Math.max(this.selectedMin - this.step, this.minPrice);
    },

    onMouseWheel(event) {
      if (this.preventWheel || this.disabled) return;

      const delta = event.deltaY < 0 ? -this.step : this.step;

      if (event.shiftKey && event.ctrlKey) {
        this.adjustBothValues(delta);
      } else if (event.ctrlKey) {
        this.selectedMax += delta;
      } else if (event.shiftKey) {
        this.selectedMin += delta;
      }
    },

    adjustBothValues(delta) {
      const newMin = this.selectedMin + delta;
      const newMax = this.selectedMax + delta;

      if (newMin >= this.minPrice && newMax <= this.maxPrice) {
        this.selectedMin = newMin;
        this.selectedMax = newMax;
      }
    },

    emitUpdate() {
      this.$emit('input', {
        min: this.selectedMin,
        max: this.selectedMax
      });
    }
  }
};
</script>


<style scoped>
/* استایل‌ها بدون تغییر می‌مانند */
.gray-color {
  background-color: lightgray;
}

.red-color {
  background-color: rgb(206, 29, 36);
}

.multi-range-slider .disabled-thumb::before {
  background-color: lightgray;
}

.multi-range-slider .enable-thumb::before {
  background-color: rgb(206, 29, 36);
}

.multi-range-slider * {
  box-sizing: border-box;
  padding: 0px;
  margin: 0px;
}

.multi-range-slider {
  display: flex;
  position: relative;
  flex-direction: column;
  -webkit-touch-callout: none;
  -webkit-user-select: none;
  -khtml-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}

.multi-range-slider .bar {
  display: flex;
}

.multi-range-slider .bar-left {
  background-color: #f0f0f0;
  border-radius: 10px 0px 0px 10px;
  padding: 3px 0px;
}

.multi-range-slider .bar-right {
  background-color: #f0f0f0;
  border-radius: 0px 10px 10px 0px;
}

.multi-range-slider .bar-inner {
  display: flex;
  flex-grow: 1;
  flex-shrink: 1;
  justify-content: space-between;
  position: relative;
}

.multi-range-slider .bar-inner-left {
  width: 50%;
}

.multi-range-slider .bar-inner-right {
  width: 50%;
}

.multi-range-slider .thumb {
  background-color: red;
  position: relative;
  z-index: 1;
  cursor: pointer;
}

.multi-range-slider .thumb::before {
  content: "";
  position: absolute;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  z-index: 1;
  margin: -8px;
  cursor: pointer;
}

.multi-range-slider .input-type-range:focus + .thumb::after {
  content: "";
  position: absolute;
  top: -4px;
  left: -4px;
  width: 11px;
  height: 11px;
  z-index: 2;
  border-radius: 50%;
  border: dotted 1px black;
  box-shadow: 0px 0px 5px white, inset 0px 0px 10px black;
}

.multi-range-slider .input-type-range {
  position: absolute;
  top: 0px;
  left: 0px;
  width: 100%;
  opacity: 0;
  pointer-events: none;
}

.multi-range-slider .ruler {
  margin: 10px 0px -5px 0px;
  display: flex;
}

.multi-range-slider .ruler .ruler-rule {
  border-left: solid 1px;
  border-bottom: solid 1px;
  display: flex;
  flex-grow: 1;
  flex-shrink: 1;
  padding: 5px 0px;
}

.multi-range-slider .ruler .ruler-rule:last-child {
  border-right: solid 1px;
}

.multi-range-slider .sub-ruler {
  margin: -2px 0px -5px 0px;
  display: flex;
}

.multi-range-slider .sub-ruler .ruler-sub-rule {
  border-left: solid 1px;
  border-bottom: solid 1px;
  display: flex;
  flex-grow: 1;
  flex-shrink: 1;
  padding: 3px 0px;
}

.multi-range-slider .sub-ruler .ruler-sub-rule:last-child {
  border-right: solid 1px;
}

.multi-range-slider .labels {
  display: flex;
  justify-content: space-between;
  margin: 10px -10px 10px -10px
}

.multi-range-slider .label {
  display: flex;
  width: 1px;
  justify-content: center;
  text-wrap: nowrap;
  color: grey;
  font-size: 10px;
  font-weight: bold;
}

.multi-range-slider .label:first-child {
  justify-content: start;
}

.multi-range-slider .label:last-child {
  justify-content: end;
}
</style>