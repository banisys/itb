<script>
import OpenAIModal from "@/js/components/admin/sb-bots/components/python-editor/components/OpenAIModal";
import JsonEditorVue from "json-editor-vue";
import DriverSettings from "@/js/components/admin/crawler/bots/components/DriverSettings";
import {BModal, BTab, BTabs} from "bootstrap-vue";
import JsonViewer from "vue-json-viewer";

export default {
  name: "Mixin",
  components: {
    OpenAIModal,
    JsonEditorVue,
    DriverSettings,
    BTab,
    BTabs,
    BModal,
    JsonViewer
  },
  props: {
    prompt: {
      type: Object,
      required: false,
      default() {
        return {
          static: '',
          options: []
        }
      }
    },
    map: {
      type: Object,
      required: true,
    },
    title: {
      type: String,
      required: true,
    },
    phpStructureData: {
      type: Object,
      required: true,
    },
    pythonStructureData: {
      type: Object,
      required: true,
    },
    value: {
      type: Object,
      required: true,
    },
    mapping: {
      type: Object,
      required: true,
    },
    website: {
      type: String,
      required: true,
    },
    errors: {
      type: Object,
      required: true,
    },
  },
  data() {
    return {
      intPrompt: {
        static: ``,
        dynamic: null,
        options: []
      },
      openAIResponse: {
        choices: [
          {
            message: {content: `{"selector": ".navbar-mega-context"}`}
          }
        ]
      },
      pythonResponse: {},
      activeTab: null,
      phpData: {...this.phpStructureData},
      pythonData: {...this.pythonStructureData},
    }
  },
  computed: {
    pythonDefaultKeys() {
      return Object.keys(this.phpStructureData);
    },
    apiUrl() {
      return this.$root.siteUrl + 'admin/sb-bots';
    },
  },
  watch: {
    prompt: {
      deep: true,
      handler(v) {
        this.intPrompt.static = v.static
        this.intPrompt.options = v.options
      }
    },
    value: {
      deep: true,
      handler() {
        this.onSyncValue()
      }
    }
  },
  methods: {
    getValueByPath(object, path) {
      return path.split('.').reduce((acc, key) => acc && acc[key], object);
    },
    onSyncAI() {
      let obj = null
      if (this.openAIResponse) {
        let content = this.openAIResponse.choices[0].message.content
        if (this.isParsableToObject(content)) {
          obj = JSON.parse(content);
        }
        if (obj) {
          if (this.activeTab === 0) {
            this.updateValueByPath(this.phpData, this.map.php, obj);
          } else {
            this.updateValueByPath(this.pythonData, this.map.python, obj);
          }
          this.$root.toastr.success(`همگام سازی با موفقیت انجام شد!`);
        } else {
          this.$root.toastr.warning(`همگام سازی موفقیت آمیز نبود، فرمت دیتا صحیح نمی باشد!`);
        }
      }
    },
    updateValue(key, newValue) {
      const keys = key.split(".");
      let target = this.phpData;
      for (let i = 0; i < keys.length - 1; i++) {
        target = target[keys[i]];
      }
      this.$set(target, keys[keys.length - 1], newValue);
    },
    getNestedKeys(obj, parentKey = "") {
      let keys = [];
      for (let key in obj) {
        const fullPath = parentKey ? `${parentKey}.${key}` : key;
        if (typeof obj[key] === "object" && obj[key] !== null) {
          keys = keys.concat(this.getNestedKeys(obj[key], fullPath));
        } else {
          keys.push(fullPath);
        }
      }
      return keys;
    },
    updateValueByPath(object, path, newValue) {
      let keys = path.split('.');
      let target = object;
      for (let i = 0; i < keys.length - 1; i++) {
        let key = keys[i];
        if (!(key in target)) {
          target[key] = {};
        }
        target = target[key];
      }
      target[keys[keys.length - 1]] = newValue;
    },
    applyMapping(sourceData, mapping, reverse = false) {
      const result = {};
      const currentMapping = reverse
          ? Object.fromEntries(
              Object.entries(mapping).map(([key, value]) => [value, key])
          )
          : mapping;
      const getNestedValue = (obj, path) =>
          path.split(".").reduce((acc, key) => (acc ? acc[key] : undefined), obj);
      const setNestedValue = (obj, path, value) => {
        const keys = path.split(".");
        let current = obj;
        keys.forEach((key, index) => {
          if (index === keys.length - 1) {
            current[key] = value;
          } else {
            current[key] = current[key] || {};
            current = current[key];
          }
        });
      };
      for (const [sourcePath, targetPath] of Object.entries(currentMapping)) {
        const value = getNestedValue(sourceData, sourcePath);
        if (value !== undefined) {
          setNestedValue(result, targetPath, value);
        }
      }
      return result;
    },
    onReset() {
      let name = 'ویرایشگر form';
      if (this.activeTab === 0) {
        this.onSyncValue('php')
      } else {
        this.onSyncValue('python')
        name = 'ویرایشگر json';
      }
      this.$root.toastr.success(`ریست کردن دیتا در ${name} با موفقیت انجام پذیرفت`);
    },
    onSyncValue(type) {
      if (!this.value) {
        return false
      }
      let value = JSON.parse(JSON.stringify(this.value));
      switch (type) {
        case 'python':
          this.onSyncPythonData(value)
          break;
        case 'php':
          Object.assign(this.phpData, value);
          break;
        default:
          Object.assign(this.phpData, value);
          this.onSyncPythonData(value)
      }
    },
    onSyncPhpData(pythonObj) {
      //sync php from python
      this.phpData = this.applyMapping(pythonObj, this.mapping, false)


      // let phpData = this.onReformatToPhpData()
      // if (!phpData) {
      //   this.$root.toastr.error(`اشکال در فرمت !`);
      //   return false;
      // }
      // this.phpData = phpData
      return true
    },
    onSyncPythonData(phpObj) {
      //sync python from php
      if (!this.onValidateData()) {
        return false
      }
      this.pythonData = this.applyMapping(phpObj, this.mapping, true)
      return true
    },
    onSync() {
      let result = false;
      if (this.activeTab === 0) {
        let pythonData =  JSON.parse(JSON.stringify(this.pythonData));
        result = this.onSyncPhpData(pythonData)
        let driver =  JSON.parse(JSON.stringify(this.phpData.driver));
        this.$refs.driver.onSync(driver)
      } else {
        result = this.onSyncPythonData(this.phpData)
      }
      if (result) {
        this.$root.toastr.success(`همگام سازی با موفقیت انجام پذیرفت`);
      }
    },
    onReformatToPhpData() {
      //reformat python to php
      if (!this.onValidateData()) {
        return false
      }
      return this.applyMapping(this.pythonData, this.mapping, false)
    },
    onTest() {
      let phpData = null;
      if (this.activeTab === 0) {
        phpData = this.phpData;
      } else {
        phpData = this.onReformatToPhpData()
      }
      console.log(phpData)
      if (!phpData) {
        this.$root.toastr.error(`اشکال در فرمت !`);
        return false;
      }
      this.$root.loading = true;
      axios['post'](this.apiUrl + '/test', {
        params: phpData,
        type: this.map.php,
        website: this.website
      })
          .then((response) => {
            this.pythonResponse = response.data;
          })
          .catch((error) => {
            this.pythonResponse = error.response.data;
          })
          .finally(() => {
            this.$root.loading = false;
          });
    },
    onValidateData() {
      let obj = this.pythonData.category;
      if (!this.isObject(obj)) {
        if (!this.isParsableToObject(obj)) {
          this.$root.toastr.error(`فرمت جیسان صحیح نیست ${extraKeys.join(", ")}`);
          return false;
        } else {
          obj = JSON.parse(obj);
          this.pythonData[this.map.python] = obj;
        }
      }
      return true;
    },
    isParsableToObject(text) {
      try {
        const parsed = JSON.parse(text);
        return typeof parsed === 'object' && parsed !== null;
      } catch (e) {
        return false;
      }
    },
    isObject(data) {
      return data && typeof data === 'object' && !Array.isArray(data);
    }
  },
  mounted() {
    this.intPrompt.static = this.prompt.static
    this.intPrompt.options = this.prompt.options
  }
}
</script>

<style scoped>

</style>