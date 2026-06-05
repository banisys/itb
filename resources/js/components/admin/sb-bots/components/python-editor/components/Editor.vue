<template>
  <div>
    <openAIModal
        @onResponse="(v) => {openAIResponse = v}"
        :prompt="intPrompt"
        :show-prompt-body="true" ref="openAIModal">
      <template slot="prompt-body" slot-scope="props">
        <div dir="ltr">
          {{ intPrompt.static }}
          <div class="form-group mt-3">
        <textarea placeholder="Insert just HTML tag..."
                  dir="ltr"
                  style="border-radius: 15px;min-height: 80px"
                  class="form-control text-right"
                  id="exampleFormControlTextarea1"
                  v-model="intPrompt.dynamic"
        />
          </div>
        </div>
      </template>
      <template v-if="openAIResponse" slot="footer">
        <button @click="onSyncAI" class="btn btn-dark">همگام سازی</button>
      </template>
    </openAIModal>
    <label class="bold text-left w-100">{{ title }}</label>
    <b-tabs v-model="activeTab" class="mt-0 border-0 py-editor" pills card>
      <b-tab title="ویرایشگر form (با قابلیت ذخیره سازی)" active>
        <div class="text-right border rounded mt-3" dir="rtl">
          <div class="p-3">
            <slot :phpData="phpData" :updatePhpData="updatePhpData"></slot>
          </div>
          <driver-settings
              ref="driver"
              :value="getIntValueByPath(phpData, map.php).driver"
              :errors="errors"
              @change="(v) => {Object.assign(getIntValueByPath(phpData, map.php).driver, v)}"
          />
        </div>
      </b-tab>
      <b-tab title="ویرایشگر json (برای تست و دولوپ)" class="pr-0 pl-0 pb-0">
        <div class="text-right" dir="ltr">
          <JsonEditorVue
              class="jse-theme-dark mt-3 mb-3"
              v-model="pythonData[map.python]"
              v-bind="{/* local props & attrs */}"
          />
        </div>
      </b-tab>
    </b-tabs>
    <div class="text-left">
      <div v-if="sampleLink.hasSample" class="border mt-3 p-3 rounded pb-2"
           style="background-color: lightgoldenrodyellow">
        <div class="form-group text-right">
          <label class="bold">
            <span class="text-danger" v-if="sampleLink.required">*</span>
            {{ sampleLink.title }}
          </label>
          <input
              v-model="sample"
              class="form-control ltr"
              type="text">
        </div>
      </div>
      <button class="btn mt-3 btn-dark mr-2" @click="onReset"><span class="it it-rotate_left"></span></button>
      <button class="btn mt-3 btn-dark mr-2" @click="onTest">تست</button>
      <button style="background-color: mediumpurple;color: white" class="btn mt-3 mr-2"
              @click="$refs.openAIModal.$refs.bModal.show()">
        <span class="it it-bot-icon-75"></span>
        هوش مصنوعی
      </button>
      <button @click="onSync" class="btn mt-3 btn-info mr-2">
        همگام سازی با
        <span v-if="!activeTab">
          ویرایشگر json
        </span>
        <span v-else>
          ویرایشگر form
        </span>
      </button>


      <button @click="onJsonCopy" style="background-color: #00b1ff" class="text-white btn mt-3 mr-2">کپی کردن جیسان
      </button>

    </div>
    <div class="text-right mt-3" dir="ltr" style="max-height: 500px;overflow-y: auto;margin-top: 30px">
      <json-viewer
          :value="pythonResponse"
          :expand-depth=100
          :expanded="false"
          copyable
          boxed
          sort></json-viewer>
    </div>
  </div>
</template>
<script>
import OpenAIModal from "@/js/components/admin/sb-bots/components/python-editor/components/OpenAIModal";
import JsonEditorVue from "json-editor-vue";
import DriverSettings from "@/js/components/admin/crawler/bots/components/DriverSettings";
import {BModal, BTab, BTabs} from "bootstrap-vue";
import JsonViewer from "vue-json-viewer";
import _ from 'lodash';
import Logo from "@/js/components/Logo.vue";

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
    sbBot: {
      type: Object,
      required: true,
    },
    sampleLink: {
      type: Object,
      required: false,
      default() {
        return {
          required: false,
          title: '',
          hasSample: false
        }
      }
    },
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
      required: false,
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
      sample: '',
      intPrompt: {
        static: ``,
        dynamic: null,
        options: []
      },
      openAIResponse: {
        choices: [
          {
            message: {content: `{"category": { "product": { "selector": { "box": ".product-wrapper", "image": ".product-image-link img::attr('src')", "link": ".product-image-link::attr('href')", "title": ".wd-entities-title a::text", "price": ".price .woocommerce-Price-amount::text", "image_url_regex_extractor": "https?:\\\\/\\\\/enasb\\\\.com\\\\/wp-content\\\\/uploads\\\\/[^\\\\/]*\\\\/[^\\\\?]*" } } } }`}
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
    phpData: {
      deep: true,
      handler(v) {
        this.$emit('onPhpDataChange', v)
      }
    },
    prompt: {
      deep: true,
      handler(v) {
        this.intPrompt.static = v.static
        this.intPrompt.options = v.options
      }
    },
    value: {
      deep: true,
      handler(v) {
        this.intValue = v
        this.onSyncIntValue()
      }
    }
  },
  methods: {
    onJsonCopy() {
      let pythonData = '';
      if (this.activeTab) {
        pythonData = _.cloneDeep(this.pythonData);
        let phpData = this.applyMapping(pythonData, this.mapping, false)
        pythonData = this.applyMapping(phpData, this.mapping, true)
      } else {
        let phpData = _.cloneDeep(this.phpData);
        pythonData = this.applyMapping(phpData, this.mapping, true)
      }
      const text = JSON.stringify(pythonData[this.map.python], null, 2);
      navigator.clipboard.writeText(text).then(() => {
        this.$root.toastr.success(`کپی کردن با موفقیت انجام شد!`);
      }).catch(err => {
        this.$root.toastr.error('خطا در کپی کردن متن:', err);
      });
    },
    updateObjectByPath(obj1, obj2, path) {
      const keys = path.split('.');
      let tempObj1 = obj1;
      let tempObj2 = obj2;
      for (let i = 0; i < keys.length - 1; i++) {
        tempObj1 = tempObj1[keys[i]];
        tempObj2 = tempObj2[keys[i]];
      }
      const lastKey = keys[keys.length - 1];
      if (tempObj2 && tempObj2[lastKey] !== undefined) {
        tempObj1[lastKey] = tempObj2[lastKey];
      }
      return obj1;
    },
    mergeData(target, source) {
      for (const key in source) {
        if (source.hasOwnProperty(key) && target.hasOwnProperty(key)) {
          if (typeof source[key] === 'object' && typeof target[key] === 'object' && source[key] !== null) {
            this.mergeData(target[key], source[key]);
          } else {
            target[key] = source[key];
          }
        }
      }
    },
    getIntValueByPath(object, path) {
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
            this.mergeData(this.phpData, obj)
          } else {
            let phpData = _.cloneDeep(this.phpData);
            this.mergeData(phpData, obj)
            this.onSyncPythonData(phpData);
          }
          this.$root.toastr.success(`همگام سازی با موفقیت انجام شد!`);
        } else {
          this.$root.toastr.warning(`همگام سازی موفقیت آمیز نبود، فرمت دیتا صحیح نمی باشد!`);
        }
      }
    },
    updatePhpData(key, newIntValue) {
      const keys = key.split(".");
      let target = this.phpData;
      for (let i = 0; i < keys.length - 1; i++) {
        target = target[keys[i]];
      }
      this.$set(target, keys[keys.length - 1], newIntValue);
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
    applyMapping(sourceData, mapping, reverse = false) {
      const result = {};
      const currentMapping = reverse
          ? Object.fromEntries(
              Object.entries(mapping).map(([key, intValue]) => [intValue, key])
          )
          : mapping;
      const getNestedIntValue =
          (obj, path) => path.split(".").reduce((acc, key) => {
            if (acc) {
              return acc[key];
            } else {
              let value = this[key];
              if (value) {
                let p = path.split(".");
                const match = ['array', 'string', 'number'].find(type => p.includes(type));
                if (match) {
                  switch (match) {
                    case 'array':
                      value = [value];
                      break;
                    case 'number':
                      value = parseInt(value);
                      break;
                  }
                }
                return value;
              } else {
                return undefined
              }
            }
          }, obj);
      const setNestedIntValue = (obj, path, intValue) => {
        const keys = path.split(".");
        let current = obj;
        keys.forEach((key, index) => {
          if (index === keys.length - 1) {
            current[key] = intValue;
          } else {
            current[key] = current[key] || {};
            current = current[key];
          }
        });
      };


      for (const [sourcePath, targetPath] of Object.entries(currentMapping)) {
        const intValue = getNestedIntValue(sourceData, sourcePath);
        if (intValue !== undefined) {
          setNestedIntValue(result, targetPath, intValue);
        }
      }
      return result;
    },
    onReset() {
      let name = 'ویرایشگر form';
      if (this.activeTab === 0) {
        this.onSyncIntValue('php')
      } else {
        this.onSyncIntValue('python')
        name = 'ویرایشگر json';
      }
      this.$root.toastr.success(`ریست کردن دیتا در ${name} با موفقیت انجام پذیرفت`);
    },
    onSyncIntValue(type) {
      if (!this.intValue) {
        return false
      }
      let intValue = this.intValue;
      switch (type) {
        case 'python':
          this.onSyncPythonData(intValue)
          break;
        case 'php':
          this.phpData = _.cloneDeep(intValue);
          // Object.assign(this.phpData, intValue);
          break;
        default:
          // Object.assign(this.phpData, intValue);
          this.phpData = _.cloneDeep(intValue);
          this.onSyncPythonData(intValue)
      }
    },
    onSyncPhpData(pythonObj) {
      //sync php from python
      this.phpData = this.applyMapping(pythonObj, this.mapping, false)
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
        let pythonData = _.cloneDeep(this.pythonData);
        result = this.onSyncPhpData(pythonData)
        let driver = _.cloneDeep(this.phpData.driver);
        this.$refs.driver.onSync(driver)
      } else {
        let phpData = _.cloneDeep(this.phpData);
        result = this.onSyncPythonData(phpData)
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
        sbBotId: this.sbBot.id,
        params: phpData,
        type: this.map.php,
        website: this.website,
        sample: this.sample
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

<style>
.py-editor .card-body {
  padding: 0;
}

</style>