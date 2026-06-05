<template>
  <div v-if="data" class="col-sm-12 mb-3">
    <div class="attr-box" @click="open = !open">
      <div class="section">
        {{ data['label'] }}
      </div>
      <div class="section">
        <div class="ico-section d-flex justify-content-center align-items-center">
          <span v-if="intData.length" @click="onClear('normal')" class="it it-close select-close-icon"></span>
        </div>
        <div class="ico-section d-flex justify-content-center align-items-center">
          <span class="it it-arrow-down"
                :style="[open ? { transform: 'rotate(180deg)'} : '']"
          ></span>
        </div>
      </div>
    </div>
    <template
        v-for="option in data.options"
    >
      <template v-if="option.showType === 'check_asc' || option.showType === 'check_desc'">
        <check
            ref="check"
            :optionsCount="data.options.length"
            @onChange="onChange"
            :open="open"
            :cKey="data.cgcId"
            :option="option"
            :selected-attributes="params.attributes"
            @hasVal="intData = ['has']"
        />
      </template>
      <template v-else-if="option.showType === 'range'">
        <range
            ref="range"
            :optionsCount="data.options.length"
            @onChange="onChange"
            :open="open"
            :cKey="data.cgcId"
            :option="option"
            :selected-attributes="params.attributes"
            @hasVal="intData = ['has']"
        />
      </template>
      <template v-else>
        <multiple
            ref="multiple"
            :optionsCount="data.options.length"
            @onChange="onChange"
            :open="open"
            :cKey="data.cgcId"
            :option="option"
            :selected-attributes="params.attributes"
            @hasVal="intData = ['has']"
        />
      </template>
    </template>
  </div>
</template>

<script>
import check from "./components/check"
import multiple from "./components/multiple"
import range from "./components/range"

export default {
  data() {
    return {
      open: false,
      intData: []
    }
  },
  methods: {
    onClear() {
      this.intData = [];
      if (typeof this.$refs['check'] !== "undefined") {
        this.$refs['check'][0].onClear()
      }
      if (typeof this.$refs['multiple'] !== "undefined") {
        this.$refs['multiple'][0].onClear()
      }
      if (typeof this.$refs['range'] !== "undefined") {
        this.$refs['range'][0].onClear()
      }
    },
    onChange(v) {
      this.intData = v;
      this.$emit('onChange', v);
    }
  },
  components: {
    check,
    multiple,
    range,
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
  computed: {
    selectedAttributes() {
      return this.params.attributes;
    }
  },
  watch: {
    selectedAttributes: {
      deep: true,
      handler(v) {
        if (!v.length) {
          this.intData = [];
        }
      }
    },
    params: {
      handler(v) {
        //console.log()
      },
      deep: true
    }
  },
  mounted() {
    //console.log(this.params.attributes,this.data.options)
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
      width: 100%;
      cursor: pointer;

      &:hover {
        background-color: #f8f8f8;
      }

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