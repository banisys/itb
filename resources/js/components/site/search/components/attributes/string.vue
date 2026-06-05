<template>
  <div v-if="data" class="col-sm-12 mb-3">
    <div class="attr-box" @click="open = !open">
      <div class="section">
        {{ data['label'] }}
      </div>
      <div class="section">
        <div class="ico-section d-flex justify-content-center align-items-center">
          <span v-if="stringValues.length" @click="onClear" class="it it-close select-close-icon"></span>
        </div>
        <div class="ico-section d-flex justify-content-center align-items-center">
          <span class="it it-arrow-down"
                :style="[open ? { transform: 'rotate(180deg)'} : '']"
          ></span>
        </div>
      </div>
    </div>
    <VueSlideToggle :open="open">
    <ul class="options"
        :style="[data.options.length > 10 ? { maxHeight: '300px' , overflowY: 'scroll'} : '']"
    >
      <template v-for="(value,index) in data.options">
        <li class="d-flex align-items-center mb-2">
          <input
              class="m-0 p-0"
              type="checkbox"
              :id="value.id"
              :value="value.id"
              v-model="stringValues">
          &nbsp;
          <label
              :dir="value.rtl ? 'rtl' : 'ltr'"
              class="m-0 p-0 d-flex str-label"
              :for="value.id"
          >
            {{ value.value }}
          </label>
        </li>
      </template>
      <li class="d-flex align-items-center mb-2">
        <input
            class="m-0 p-0"
            type="checkbox"
            :id="data.cgcId + 'others'"
            :value="'others'"
            v-model="stringValues">
        &nbsp;
        <label
            dir="rtl"
            class="m-0 p-0 d-flex str-label"
            :for="data.cgcId + 'others'"
        >
          سایر موارد
        </label>
      </li>
    </ul>
    </VueSlideToggle>
  </div>
</template>

<script>
import {VueSlideToggle} from 'vue-slide-toggle'
export default {
  data() {
    return {
      open: false,
      stringValues:[]
    }
  },
  watch:{
    stringValues: {
      handler(v) {
        this.$emit('onChange', v);
      }
    },
  },
  components: {
    VueSlideToggle
  },
  methods: {
    onReset(){
      this.stringValues = [];
    },
    onClear(){
      this.stringValues = [];
      this.$emit('onClear');
    },
    onChange(v) {
      this.$emit('onChange', v);
    }
  },
  name: "index",
  props: {
    params: {
      type: Object,
      default() {
        return {}
      }
    },
    data: {
      type: Object,
    },
  },
  mounted() {
    let relatedAttr = this.$root.searchArrObj('cgc_id', this.data.cgcId, this.params.attributes);
    if (typeof relatedAttr !== "undefined" && relatedAttr.value.length) {
      this.stringValues = relatedAttr.value;
      this.$emit('hasVal');
    }
  }
}
</script>

<style lang="scss" scoped>
.options {
  padding: 0 10px 0 0;
  margin: 10px 0 0 0;
  list-style-type: none;
  height: max-content;

  li {
    display: flex;
    justify-content: flex-start;
    align-items: center;
    width: 100%;
    height: 30px;

    label {
      margin: 0 5px 0 0;
      cursor: pointer;
      transition: all ease 0.5s;
    }
  }
}

.attr-box {
  cursor: pointer;
  border-radius: 5px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  height: 41px;
  background-color: #f8f8f8;
  padding: 6px;

  .section {
    width: max-content;
    display: flex;

    .ico-section {
      width: 20px;
      text-align: left;

      .it-close {
        color: rgb(206, 29, 36);
        font-size: 12px;
      }

      .it-arrow-down {
        color: #007bff;
        font-size: 14px;
        transition: all ease 0.5s;
      }

      font-weight: bold;
    }
  }
}
</style>