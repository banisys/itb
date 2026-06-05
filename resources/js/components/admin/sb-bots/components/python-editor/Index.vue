<template>
  <div>
    <div class="row">
      <b-tabs class="json-editor-tabs  w-100" pills card vertical>
        <b-tab title="دسته بندی ها" class="pt-0" active>
          <Editor @onPhpDataChange="(v) => { onPhpDataChange(v, 'category') }" :sbBot="sbBot"
                  :prompt="prompts.categories" :map="{ python: 'category', php: 'category' }"
                  :title="'تنظیمات سلکتور دسته بندی ها'" :mapping="mapping"
                  :pythonStructureData="getPythonStructureData()"
                  :phpStructureData="getPhpStructureData()" :website="website" :errors="errors" :value="intValue"
                  v-slot="{ phpData, updatePhpData }">
            <div class="form-group">
              <label>selector</label>
              <input class="form-control ltr" type="text" :value="phpData.category.selector.selector"
                     @input="updatePhpData('category.selector.selector', $event.target.value)"/>
            </div>
          </Editor>
        </b-tab>
        <b-tab title="محصولات دسته بندی ها" class="pt-0">
          <Editor @onPhpDataChange="(v) => { onPhpDataChange(v, 'category.product') }" :sbBot="sbBot"
                  :prompt="prompts.categoriesProducts" :map="{ python: 'categoriesProducts', php: 'category.product' }"
                  :title="'تنظیمات سلکتور محصولات دسته بندی'" :mapping="mapping"
                  :pythonStructureData="getPythonStructureData()" :phpStructureData="getPhpStructureData()"
                  :website="website"
                  :errors="errors" :value="intValue"
                  :sampleLink="{ hasSample: true, required: false, title: 'category sample link' }"
                  v-slot="{ phpData, updatePhpData }">
            <div class="row text-right rounded" dir="rtl">
              <div class="col-lg-4">
                <div class="form-group">
                  <label>link</label>
                  <input @input="updatePhpData('category.product.selector.link', $event.target.value)"
                         v-model="phpData.category.product.selector.link" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>title</label>
                  <input @input="updatePhpData('category.product.selector.title', $event.target.value)"
                         v-model="phpData.category.product.selector.title" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>box</label>
                  <input @input="updatePhpData('category.product.selector.box', $event.target.value)"
                         v-model="phpData.category.product.selector.box" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-12">
                <div class="row">
                  <div class="col-lg-8">
                    <div class="form-group">
                      <label>image url extractor (search0=>replace0<>search1=>replace1)</label>
                      <input
                          @input="updatePhpData('category.product.selector.image_url_extractor', $event.target.value)"
                          v-model="phpData.category.product.selector.image_url_extractor" class="form-control ltr"
                          type="text">
                    </div>
                  </div>
                  <div class="col-lg-4">
                    <div class="form-group">
                      <label>image</label>
                      <input @input="updatePhpData('category.product.selector.image', $event.target.value)"
                             v-model="phpData.category.product.selector.image" class="form-control ltr" type="text">
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>next-page</label>
                  <input @input="updatePhpData('category.product.selector.next_page', $event.target.value)"
                         v-model="phpData.category.product.selector.next_page" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>pagination-pattern</label>
                  <input @input="updatePhpData('category.product.selector.pagination_pattern', $event.target.value)"
                         v-model="phpData.category.product.selector.pagination_pattern" class="form-control ltr"
                         type="text">
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>price</label>
                  <input @input="updatePhpData('category.product.selector.price', $event.target.value)"
                         v-model="phpData.category.product.selector.price" class="form-control ltr" type="text">
                </div>
              </div>
              <div class="col-lg-8">
                <div class="form-group">
                  <label>pagination-termination</label>
                  <div class="row">
                    <div class="col-sm-6">
                      <input placeholder="selector"
                             @input="updatePhpData('category.product.selector.pagination_termination.selector', $event.target.value)"
                             v-model="phpData.category.product.selector.pagination_termination.selector"
                             class="form-control ltr" type="text">
                    </div>
                    <div class="col-sm-6">
                      <div class="form-group">
                        <input placeholder="value"
                               @input="updatePhpData('category.product.selector.pagination_termination.value', $event.target.value)"
                               v-model="phpData.category.product.selector.pagination_termination.value"
                               class="form-control ltr" type="text">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label>store-with-non-existent</label>
                  <select dir="ltr"
                          @input="updatePhpData('category.product.selector.store_with_non_existent', $event.target.value)"
                          v-model="phpData.category.product.selector.store_with_non_existent" class="form-control">
                    <option value="false">false</option>
                    <option value="true">true</option>
                  </select>
                </div>
              </div>

            </div>
          </Editor>
        </b-tab>
        <b-tab title="قیمت محصول" class="pt-0">
          <Editor @onPhpDataChange="(v) => { onPhpDataChange(v, 'price') }" :sbBot="sbBot" :prompt="prompts.price"
                  :map="{ python: 'price', php: 'price' }" :title="'تنظیمات سلکتور قیمت در صفحه محصول'"
                  :mapping="mapping"
                  :pythonStructureData="getPythonStructureData()" :phpStructureData="getPhpStructureData()"
                  :website="website"
                  :errors="errors" :value="intValue"
                  :sampleLink="{ hasSample: true, required: true, title: 'product sample link' }"
                  v-slot="{ phpData, updatePhpData }">
            <div class="row">
              <div class="col-6 mt-2">
                <label dir="ltr">(element) تنظیمات</label>
                <div class="row text-right" dir="ltr">
                  <div class="col-6">
                    <div class="form-group">
                      <label>selector</label>
                      <input @input="updatePhpData('price.selector.element.selector', $event.target.value)"
                             v-model="phpData.price.selector.element.selector" class="form-control ltr" type="text">
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label>xpath</label>
                      <input @input="updatePhpData('price.selector.element.xpath', $event.target.value)"
                             v-model="phpData.price.selector.element.xpath" class="form-control ltr" type="text">
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-6 mt-2">
                <label dir="ltr">(json_keys) تنظیمات</label>
                <div class="row text-right" dir="ltr">
                  <div class="col-6">
                    <div class="form-group">
                      <label>key</label>
                      <input @input="updatePhpData('price.selector.json_keys.key', $event.target.value)"
                             v-model="phpData.price.selector.json_keys.key" class="form-control ltr" type="text">
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="form-group">
                      <label>type</label>
                      <input @input="updatePhpData('price.selector.json_keys.type', $event.target.value)"
                             v-model="phpData.price.selector.json_keys.type" class="form-control ltr" type="text">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </Editor>
        </b-tab>
        <b-tab title="محصول" class="pt-0">
          <Editor @onPhpDataChange="(v) => { onPhpDataChange(v, 'product') }" :sbBot="sbBot"
                  :map="{ python: 'product', php: 'product' }" :title="'تنظیمات سلکتور صفحه محصول'" :mapping="mapping"
                  :pythonStructureData="getPythonStructureData()" :phpStructureData="getPhpStructureData()"
                  :website="website"
                  :errors="errors" :value="intValue"
                  :sampleLink="{ hasSample: true, required: false, title: 'product sample link' }"
                  v-slot="{ phpData, updatePhpData }">
            <div class="row">
              <div class="col-4">
                <div class="form-group">
                  <label>title.fa</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.title.fa"
                         @input="updatePhpData('product.selector.title.fa', $event.target.value)">
                </div>
              </div>
              <div class="col-4">
                <div class="form-group">
                  <label>title.en</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.title.en"
                         @input="updatePhpData('product.selector.title.en', $event.target.value)">
                </div>
              </div>

              <div class="col-4">
                <div class="form-group">
                  <label>images.extra.extractor</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.images.extra.extractor"
                         @input="updatePhpData('product.selector.images.extra.extractor', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>images.extra.selector</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.images.extra.selector"
                         @input="updatePhpData('product.selector.images.extra.selector', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>images.main.extractor</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.images.main.extractor"
                         @input="updatePhpData('product.selector.images.main.extractor', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>images.main.selector</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.images.main.selector"
                         @input="updatePhpData('product.selector.images.main.selector', $event.target.value)">
                </div>
              </div>


              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>attributes.extra.box</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.attributes.extra.box"
                         @input="updatePhpData('product.selector.attributes.extra.box', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>attributes.extra.group</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.attributes.extra.group"
                         @input="updatePhpData('product.selector.attributes.extra.group', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>attributes.extra.name</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.attributes.extra.name"
                         @input="updatePhpData('product.selector.attributes.extra.name', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>attributes.extra.value</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.attributes.extra.value"
                         @input="updatePhpData('product.selector.attributes.extra.value', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>attributes.main.box</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.attributes.main.box"
                         @input="updatePhpData('product.product.selector.attributes.main.box', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>attributes.main.group</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.attributes.main.group"
                         @input="updatePhpData('product.selector.attributes.main.group', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>attributes.main.name</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.attributes.main.name"
                         @input="updatePhpData('product.selector.attributes.main.name', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>attributes.main.value</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.attributes.main.value"
                         @input="updatePhpData('product.selector.attributes.main.value', $event.target.value)">
                </div>
              </div>

              <div class="col-4 mt-3">
                <div class="form-group">
                  <label>description</label>
                  <input type="text" class="form-control ltr" v-model="phpData.product.selector.description"
                         @input="updatePhpData('product.selector.description', $event.target.value)">
                </div>
              </div>


            </div>


          </Editor>
        </b-tab>
      </b-tabs>
    </div>
  </div>
</template>

<script>
/**************here***************/

import Editor from './components/Editor.vue'
/**************here***************/
import ModalSelectSeller from "@/js/components/admin/sellers/ModalSelectSeller.vue";
import mySelect from "@/js/components/common/mySelect.vue";
import {BModal, BTab, BTabs} from 'bootstrap-vue'
import DriverSettings from "@/js/components/admin/crawler/bots/components/DriverSettings.vue";
import JsonViewer from 'vue-json-viewer'
import _ from 'lodash';

export default {
  components: {
    /**************here***************/
    Editor,
    /**************here***************/

    BTab, BTabs,
    BModal,
    mySelect,
    ModalSelectSeller,
    DriverSettings,
    JsonViewer
  },
  props: {
    'sbBot': {
      type: Object,
      required: false,
    },
    'user': {
      type: Object,
      required: false,
    },
    'website': {
      type: String,
      required: true,
    },
    'value': {
      type: Object,
      required: false,
    },
    'errors': {
      type: Object,
      required: true,
    },
  },
  data() {
    return {
      prompts: {
        categories: {
          static: `You will be provided with an HTML snippet. Your task is to analyze it and identify the most appropriate CSS
          selector for the main parent element. Respond strictly in JSON format like this: {"category": {"selector": {"selector": ""}}}. Do not
          include any other explanations or text or \`\`\`json. Here is the HTML snippet:`,
          options: ['Use all the components of the class', 'Consider the HTML tag as well', 'Make sure the selectors are unique and do not target two or more HTML elements.'],
        },
        categoriesProducts: {
          static: `Task Description: You are tasked with extracting CSS selectors for product items and their details from a given HTML snippet of a product listing page. The goal is to return a structured JSON containing all relevant selectors. JSON Output Structure: {"category": { "product":{ "selector": { "box": "", // CSS selector for the product container "image": "", // CSS selector for the product image "link": "", // CSS selector for the product link "title": "", // CSS selector for the product title "price": "", // CSS selector for the product price  "image_url_extractor": "" // Optional: pattern to clean up image URL parameters } } } } Guidelines: box: The selector for the main product container that wraps all product details (image, link, title, and price). image: The selector for the <img> tag of the product image. Use ::attr('src') to extract the URL of the image. link: The selector for the <a> tag containing the product link. Use ::attr('href') to extract the URL. title: The selector for the product title. If targeting text content, append ::text to the selector. price: The selector for the product price. If targeting text content, append ::text. image_url_extractor: If the image URL contains parameters for resizing (e.g., ?width=300&height=300 or -small.jpg or -200x200.webp), use pattern to remove or replace these parameters and return the larger image URL. The pattern format is as follows: search0:replace0,search1:replace1, where: search0 is a string  to search in the image URL (for example, a specific query parameter like width=300 or -200x200). replace0 is the value to replace the found string with (for example, removing or replacing the query parameter). Multiple such search:replace pairs can be used, separated by commas. This allows you to dynamically modify or clean up image URLs. If there are no parameters to remove or modify, leave this field empty for example:  -200x200:,-600x600:. Important Notes: To extract text content of an element, append ::text to the selector (e.g., .product-title::text). To extract a specific attribute of an element, append ::attr('attribute_name') (e.g., .product-image::attr('src')). Provide accurate and specific selectors that work efficiently within the given HTML structure. Input Example (HTML): <div class="product-item"> <a href="/product/123" class="product-link"> <img src="https://example.com/image-small.jpg?width=300&height=300" class="product-image" /> <h2 class="product-title">Product One</h2> </a> <span class="product-price">$100</span> </div> Expected JSON Output: {"category": {"product": {"selector": { "box": "", "image": "", "link": "", "title": "", "price": "", "image_url_extractor": "" }}}} Instructions: Given any HTML snippet related to product items on a webpage, analyze the structure and return the JSON object with accurate selectors, following the rules above. Ensure that the selectors are precise and functional. Respond strictly in JSON format. Do not include any other explanations or text or \`\`\`json. Here is the HTML snippet:`,
          options: ['Use all the components of the class', 'Consider the HTML tag as well', 'Make sure the selectors are unique and do not target two or more HTML elements.'],
        },
        price: {
          static: `You will be provided with an HTML snippet. Your task is to analyze it and identify the most appropriate CSS
          selector for the price element. Respond strictly in JSON format like this: {price:{selector: {element: {selector: ""}}}}.
          Important Notes: To extract text content of an element, append ::text to the selector (e.g., .product-price::text).
          To extract a specific attribute of an element, append ::attr('attribute_name') (e.g., .product-price::attr('amount')).
          Provide accurate and specific selectors that work efficiently within the given HTML structure.
          Also, pay attention to the data to find the original price.
          For example, if two prices are found in the HTML, and one shows the price before the discount,
          try to identify which one is the new price and provide its selector.
          Do not include any other explanations or text or \`\`\`json. Here is the HTML snippet:`,
          options: ['Use all the components of the class', 'Consider the HTML tag as well'],
        },
      },
      mapping: {
        // Category
        "category.is_csr": "category.driver.is_csr",
        "category.url": "string.website",//alternative string variable website
        "category.headless": "category.driver.headless",
        "category.user_agent": "category.driver.user_agent",
        "category.timeout": "category.driver.timeout",
        "category.window_width": "category.driver.window_width",
        "category.window_height": "category.driver.window_height",
        "category.waited_xpath": "category.driver.waited_xpath",
        "category.script": "category.driver.script",
        "category.selector": "category.selector.selector",

        // Price
        "price.is_csr": "price.driver.is_csr",
        "price.url": "string.sample",//alternative string variable sample
        "price.headless": "price.driver.headless",
        "price.user_agent": "price.driver.user_agent",
        "price.timeout": "price.driver.timeout",
        "price.window_width": "price.driver.window_width",
        "price.window_height": "price.driver.window_height",
        "price.waited_xpath": "price.driver.waited_xpath",
        "price.script": "price.driver.script",
        "price.selector.element.selector": "price.selector.element.selector",
        "price.selector.element.xpath": "price.selector.element.xpath",
        "price.selector.json_keys.key": "price.selector.json_keys.key",
        "price.selector.json_keys.type": "price.selector.json_keys.type",

        // CategoriesProducts
        "categoriesProducts.is_csr": "category.product.driver.is_csr",
        "categoriesProducts.url": "string.website",
        "categoriesProducts.headless": "category.product.driver.headless",
        "categoriesProducts.user_agent": "category.product.driver.user_agent",
        "categoriesProducts.timeout": "category.product.driver.timeout",
        "categoriesProducts.window_width": "category.product.driver.window_width",
        "categoriesProducts.window_height": "category.product.driver.window_height",
        "categoriesProducts.waited_xpath": "category.product.driver.waited_xpath",
        "categoriesProducts.script": "category.product.driver.script",
        "categoriesProducts.selectors.box": "category.product.selector.box",
        "categoriesProducts.selectors.image": "category.product.selector.image",
        "categoriesProducts.selectors.image_url_extractor": "category.product.selector.image_url_extractor",
        "categoriesProducts.selectors.link": "category.product.selector.link",
        "categoriesProducts.selectors.title": "category.product.selector.title",
        "categoriesProducts.selectors.price": "category.product.selector.price",
        "categoriesProducts.selectors.next_page": "category.product.selector.next_page",
        "categoriesProducts.selectors.pagination_pattern": "category.product.selector.pagination_pattern",
        "categoriesProducts.selectors.pagination_termination.selector": "category.product.selector.pagination_termination.selector",
        "categoriesProducts.selectors.pagination_termination.value": "category.product.selector.pagination_termination.value",
        "categoriesProducts.selectors.store_with_non_existent": "category.product.selector.store_with_non_existent",
        "categoriesProducts.categories_links": "array.sample",//alternative array variable sample

        // Product
        "product.is_csr": "product.driver.is_csr",
        "product.url": "product.driver.url",
        "product.headless": "product.driver.headless",
        "product.user_agent": "product.driver.user_agent",
        "product.timeout": "product.driver.timeout",
        "product.window_width": "product.driver.window_width",
        "product.window_height": "product.driver.window_height",
        "product.waited_xpath": "product.driver.waited_xpath",
        "product.script": "product.driver.script",
        "product.selectors.title.en": "product.selector.title.en",
        "product.selectors.title.fa": "product.selector.title.fa",
        "product.selectors.images.extra.extractor": "product.selector.images.extra.extractor",
        "product.selectors.images.extra.selector": "product.selector.images.extra.selector",
        "product.selectors.images.main.extractor": "product.selector.images.main.extractor",
        "product.selectors.images.main.selector": "product.selector.images.main.selector",
        "product.selectors.attributes.extra.box": "product.selector.attributes.extra.box",
        "product.selectors.attributes.extra.group": "product.selector.attributes.extra.group",
        "product.selectors.attributes.extra.name": "product.selector.attributes.extra.name",
        "product.selectors.attributes.extra.value": "product.selector.attributes.extra.value",
        "product.selectors.attributes.main.box": "product.selector.attributes.main.box",
        "product.selectors.attributes.main.group": "product.selector.attributes.main.group",
        "product.selectors.attributes.main.name": "product.selector.attributes.main.name",
        "product.selectors.attributes.main.value": "product.selector.attributes.main.value",
        "product.selectors.description": "product.selector.description"

      },
      stages: {
        'stopped': {color: 'btn-danger', icon: 'fa-times-circle', title: 'متوقف شده'},
        'in_progress': {color: 'btn-warning', icon: 'fa-clock-o', title: 'در حال انجام'},
        'finished': {color: 'btn-success', icon: 'fa-check-circle', title: 'تمام شده'},
      },
      status: {
        'inactive': {color: 'btn-danger', icon: 'fa-times-circle', title: 'غیر فعال'},
        'active': {color: 'btn-success', icon: 'fa-check-circle', title: 'فعال'},
      },
      intValue: null,//self.getPhpStructureData(),
      formData: null,//self.getPhpStructureData(),//last updated php data
      mode: 'create',
      selectedBotId: null
    }
  },
  methods: {
    resetFormData() {
      this.formData = this.getPhpStructureData()
    },
    getPythonStructureData() {
      return {
        category: {
          is_csr: false,
          url: "",
          headless: true,
          user_agent: "Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)",
          timeout: 200,
          window_width: 1920,
          window_height: 1080,
          waited_xpath: "",
          script: "",
          selector: "",
        },
        price: {
          is_csr: false,
          url: "",
          headless: true,
          user_agent: "Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)",
          timeout: 200,
          window_width: 1920,
          window_height: 1080,
          waited_xpath: "",
          script: "",
          selector: {
            element: {
              selector: "",
              xpath: ""
            },
            json_keys: {
              key: "",
              type: ""
            }
          },
        },

        categoriesProducts: {
          is_csr: false,
          url: "",
          headless: true,
          user_agent: "Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)",
          timeout: 200,
          window_width: 1920,
          window_height: 1080,
          waited_xpath: "",
          script: "",
          selectors: {
            box: "",
            image: "",
            image_url_extractor: "",
            link: "",
            title: "",
            price: "",
            next_page: "",
            pagination_pattern: "",
            pagination_termination: {
              selector: "",
              value: ""
            },
            store_with_non_existent: false
          },
          categories_links: []
        },

        product: {
          is_csr: false,
          url: "",
          headless: true,
          user_agent: "Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)",
          timeout: 200,
          window_width: 1920,
          window_height: 1080,
          waited_xpath: "",
          script: "",
          selectors: {
            title: {
              en: "",
              fa: ""
            },
            images: {
              extra: {
                extractor: "",
                selector: ""
              },
              main: {
                extractor: "",
                selector: ""
              }
            },
            attributes: {
              extra: {
                box: "",
                group: "",
                name: "",
                value: ""
              },
              main: {
                box: "",
                group: "",
                name: "",
                value: ""
              }
            },
            description: ""
          }
        }
      }
    },
    getPhpStructureData() {
      return {
        category: {
          selector: {
            selector: "",
          },
          driver: {
            is_csr: false,
            headless: false,
            user_agent: "",
            window_width: 1920,
            window_height: 1080,
            waited_xpath: "",
            timeout: 200,
            script: ''
          },
          product: {
            selector: {
              box: "",
              image: "",
              link: "",
              title: "",
              price: "",
              store_with_non_existent: "",
              image_url_extractor: "",
              next_page: "",
              pagination_pattern: "",
              pagination_termination: {
                selector: "",
                value: ""
              },
            },
            driver: {
              is_csr: false,
              headless: false,
              user_agent: "",
              window_width: 1920,
              window_height: 1080,
              waited_xpath: "",
              timeout: 200,
              script: ''
            },
          },
        },
        price: {
          selector: {
            element: {
              selector: "",
              xpath: ""
            },
            json_keys: {
              key: "",
              type: ""
            },
          },
          driver: {
            is_csr: false,
            headless: false,
            user_agent: "",
            window_width: 1920,
            window_height: 1080,
            waited_xpath: "",
            timeout: 200,
            script: ""
          },
        },
        product: {
          diver: {
            is_csr: false,
            url: "",
            headless: true,
            user_agent: "",
            timeout: 200,
            window_width: 1920,
            window_height: 1080,
            waited_xpath: "",
            script: "",
          },
          selector: {
            title: {
              en: "",
              fa: ""
            },
            images: {
              extra: {
                extractor: "",
                selector: ""
              },
              main: {
                extractor: "",
                selector: ""
              }
            },
            attributes: {
              extra: {
                box: "",
                group: "",
                name: "",
                value: ""
              },
              main: {
                box: "",
                group: "",
                name: "",
                value: ""
              }
            },
            description: ""
          }
        }
      };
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
    onPhpDataChange(data, path) {
      this.formData = this.updateObjectByPath(this.formData, data, path);
    },
    can(action, model) {
      return this.$children[0].can(action, model);
    },

    syncIntValue(v) {
      if (v) {
        this.intValue = _.cloneDeep(v);
        this.formData = _.cloneDeep(v);
      } else {
        this.intValue = _.cloneDeep(this.getPhpStructureData());
        this.formData = _.cloneDeep(this.getPhpStructureData());
      }
    }
  },
  computed: {
    apiToken() {
      return this.$root.getCookies().token
    }
  },
  watch: {
    value: {
      deep: true,
      handler(v) {
        this.syncIntValue(v)
      }
    },
    formData: {
      deep: true,
      handler(v) {
        this.$emit('change', v)
      }
    }
  },
  mounted() {
    this.syncIntValue(this.value)
  }
}
</script>

<style lang="scss" scoped>
label {
  font-weight: bold;
}
</style>
<style>
.modal-backdrop {
  opacity: 0.5;
}
</style>