<template>
  <div>
    <div class="attr-box" @click="open = !open">
      <div class="section">{{ placeholder }}</div>
      <div class="section">
        <div class="ico-section">
          <span v-if="iValue" @click="onClear" class="it it-close select-close-icon"></span>
        </div>
        <div class="ico-section">
          <span class="it it-arrow-down"
                :style="[open ? { transform: 'rotate(180deg)'} : '']"
          ></span>
        </div>
      </div>
    </div>
    <div>
      <VueSlideToggle :open="open" tag="section" :duration="500">
        <ul class="options">
          <template v-for="option in options">
            <li>
              <input
                  type="radio"
                  :id="cKey + 'radio'+option.value"
                  :value="option.value"
                  v-model="iValue"
                  @change="onChange"
              >
              <label :dir="[option.rtl ? 'rtl' : 'ltr']" :for="cKey + 'radio'+option.value">{{ option.text }}</label>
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
  name: "my-radio",
  data() {
    return {
      iValue: '',
    }
  },
}
</script>
