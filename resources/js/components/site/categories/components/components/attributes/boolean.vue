<template>
  <div v-if="data">
    <template v-if="simple">
      <div class="d-flex">
        <div class="d-flex align-items-center">
          <input type="radio" :id="data.cgcId + 'zero'" value="zero" v-model="picked">
          &nbsp;
          <label class="p-0 m-0" :for="data.cgcId + 'zero'">{{ data.options.boolean_zero_equal }}</label>
        </div>
        &nbsp;
        &nbsp;
        <div class="d-flex align-items-center">
          <input type="radio" :id="data.cgcId + 'one'" value="one" v-model="picked">
          &nbsp;
          <label class="p-0 m-0" :for="data.cgcId + 'one'">{{ data.options.boolean_one_equal }}</label>
        </div>
      </div>
    </template>
    <template v-else>
      <div class="w-100">
        <div class="attr-box" @click="open = !open">
          <div class="section">
            {{ data['label'] }}
          </div>
          <div class="section">
            <div class="ico-section ">
              <span v-if="picked" @click="onClear" class="it it-close select-close-icon"></span>
            </div>
            <div class="ico-section ">
          <span class="it it-arrow-down"
                :style="[open ? { transform: 'rotate(180deg)'} : '']"
          ></span>
            </div>
          </div>
        </div>
        <VueSlideToggle :open="open">
          <div class="d-flex mt-3">
            <div class="d-flex align-items-center">
              <input type="radio" :id="data.cgcId + 'zero'" value="zero" v-model="picked">
              &nbsp;
              <label class="p-0 m-0" :for="data.cgcId + 'zero'">{{ data.options.boolean_zero_equal }}</label>
            </div>
            &nbsp;
            &nbsp;
            <div class="d-flex align-items-center">
              <input type="radio" :id="data.cgcId + 'one'" value="one" v-model="picked">
              &nbsp;
              <label class="p-0 m-0" :for="data.cgcId + 'one'">{{ data.options.boolean_one_equal }}</label>
            </div>
          </div>
        </VueSlideToggle>
      </div>
    </template>
  </div>


</template>

<script>
import {VueSlideToggle} from 'vue-slide-toggle'

export default {
  data() {
    return {
      open: false,
      picked: null,
    }
  },
  components: {
    VueSlideToggle
  },
  watch: {
    picked: {
      handler(v) {
        if (!v) {
          this.$emit('onChange', []);
        } else {
          this.$emit('onChange', [v]);
        }
      }
    },
    'params.attributes': {
      deep: true,
      handler() {
        const relatedAttr = this.$root.searchArrObj(
            'cgc_id',
            this.data.cgcId,
            this.params.attributes
        );
        if (!relatedAttr || !relatedAttr.value.length) {
          this.picked = null;
        }
      }
    },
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
    simple: {
      type: Boolean,
      default() {
        return false
      }
    }
  },
  methods: {
    onReset() {
      this.picked = null;
    },
    onClear() {
      this.picked = null;
    },
  },
  mounted() {
    let relatedAttr = this.$root.searchArrObj('cgc_id', this.data.cgcId, this.params.attributes);
    if (typeof relatedAttr !== "undefined" && relatedAttr.value.length) {
      this.picked = relatedAttr.value[0];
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
  //background-color: #f8f8f8;
  padding: 6px;

  .section {
    width: max-content;
    display: flex;

    .ico-section {
      width: 20px;
      text-align: left;

      .it-close {
        color: rgb(206, 29, 36);
        font-size: 10px;
      }

      .it-arrow-down {
        //color: #007bff;
        font-size: 10px;
        transition: all ease 0.5s;
      }

      font-weight: bold;
    }
  }
}
</style>