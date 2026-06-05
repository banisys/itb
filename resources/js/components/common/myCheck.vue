<template>
  <div>
    <div class="attr-box" @click="open = !open">
      <div class="section">{{ placeholder }}</div>
      <div class="section">
        <div class="ico-section d-flex justify-content-center align-items-center">
          <span v-if="iValue.length" @click="onClear" class="it it-close select-close-icon"></span>
        </div>
        <div class="ico-section d-flex justify-content-center align-items-center">
          <span class="it it-arrow-down"
                :style="[open ? { transform: 'rotate(180deg)'} : '']"
          ></span>
        </div>
      </div>
    </div>
    <div>
      <VueSlideToggle :open="open" tag="section" :duration="500">
        <ul class="options"
            :style="[options.length > 10 ? { maxHeight: '300px' , overflowY: 'scroll'} : '']"
        >
          <template v-for="option in options">
            <li>
              <input
                  type="checkbox"
                  :id="cKey + 'checkBox'+option.value"
                  @change="onChange"
                  :value="option.value"
                  v-model="iValue">
              <label
                  :dir="[option.rtl ? 'rtl' : 'ltr']"
                  :for="cKey + 'checkBox'+option.value"
              >{{ option.text }}
              </label>
            </li>
          </template>
        </ul>
      </VueSlideToggle>
    </div>
  </div>
</template>
<script>
import cRMixin from "./cRMixin";

export default {
  mixins: [cRMixin],
  data() {
    return {
      iValue: [],
    }
  },
}
</script>
