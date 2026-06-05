<script>
import {VueSlideToggle} from 'vue-slide-toggle'

export default {
  components: {
    VueSlideToggle
  },
  data() {
    return {
      open: false,
    }
  },
  props: {
    options: {
      type: Array,
      default() {
        return []
      }
    },
    value: {
      type: [Array, String],
    },
    cKey: {
      type: Number,
      default() {
        return 0;
      }
    },
    params: {
      type: Object,
      default() {
        return {}
      }
    },
    id: {
      type: [Number,String],
      default() {
        return 0;
      }
    },
    type: {
      type: String,
      default() {
        return '';
      }
    },
    placeholder: {
      type: String,
      default() {
        return '';
      }
    },
  },
  watch: {
    attr: {
      handler: function () {
        this.iValue = this.getRelatedAttrFieldValue(this.id, this.type)
      },
      deep: true,
      immediate: true
    },
    value: function (v) {
      this.iValue = v
    },
  },
  computed: {
    attr() {
      return this.params.attributes;
    }
  },
  methods: {
    onClear() {
      this.iValue = '';
      this.$emit('change', this.iValue);
    },
    onChange() {
      this.$emit('change', this.iValue);
    },
    getRelatedAttrFieldValue(id, type) {
      let obj = this.getRelatedParamsAttrObj(id).obj;
      if (obj !== undefined) {
        return obj.value;
      } else {
        if (type === 'arr') {
          return [];
        } else {
          return '';
        }
      }
    },
    getRelatedParamsAttrObj(id) {
      function check(e, id) {
        return e.id === id;
      }

      let index = this.params.attributes.findIndex(e => check(e, id));
      let obj = this.params.attributes[index]
      return {
        index: index,
        obj: obj,
      }
    },
  }
}
</script>
<style scoped lang="scss">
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
