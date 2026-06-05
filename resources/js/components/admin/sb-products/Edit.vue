<template>
  <div v-if="sbProduct">

    <b-modal class="b-modal" ref="bModal" ok-disabled id="b-modal" size="xl">

      <template #modal-title>
        <h5 class="modal-title">دریافت اطلاعات محصول</h5>
      </template>

      <template>

        <div class="row">

          <div class="col-6">
            <label>لینک محصول</label>
            <div class="d-flex justify-content-center align-items-center form-control">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="seller-website"
                       value="seller_website" v-model="formData.resource"
                       :disabled="!sbProduct.sb_bot.params?.product ? true : false" @change="changeResource">
                <label class="form-check-label" for="seller-website">وبسایت فروشنده</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" id="predefined"
                       value="predefined"
                       v-model="formData.resource" :disabled="!crawlResource.website ? true : false"
                       @change="changeResource">
                <label class="form-check-label" for="predefined">
                  {{ crawlResource.website ? `منبع: ${crawlResource.website}` : 'منبع تعریف نشده است' }}
                </label>
              </div>
            </div>
          </div>

          <div class="col-6">
            <div class="form-group">
              <label>لینک محصول</label>
              <input type="text" class="form-control ltr" v-model="formData.productLink">
            </div>
          </div>


        </div>

        <div class="row">

          <template>
            <div class="col-12 mb-3 text-right ltr">
              <!-- دکمه برای نمایش/مخفی کردن JSON -->
              <button @click="toggleJson" class="btn btn-primary mb-2">
                {{ showJson ? 'JSON مخفی کردن' : 'JSON نمایش' }}
              </button>

              <!-- ترنزیشن برای ظاهر شدن/مخفی شدن -->
              <transition name="fade">
                <div v-if="aiData && showJson">
                  <json-viewer
                      :value="aiData"
                      :expand-depth="100"
                      :expanded="false"
                      copyable
                      boxed
                      sort
                  ></json-viewer>
                </div>
              </transition>
            </div>
          </template>


          <div class="col-12">
            <ul class="list-group w-100">
              <li class="list-group-item">
                <div><strong>نام کالا:</strong></div>
                <div class="text-break">{{ aiData?.title?.fa }}</div>
              </li>
              <li class="list-group-item">
                <div><strong>نام انگلیسی:</strong></div>
                <div class="text-break">{{ aiData?.title?.en }}</div>
              </li>
              <li class="list-group-item">
                <div><strong>عنوان مرورگر:</strong></div>
                <div class="text-break">{{ aiData?.page_title }}</div>
              </li>
              <li class="list-group-item">
                <div><strong>توضیحات متا:</strong></div>
                <div class="text-break">{{ aiData?.meta?.description }}</div>
              </li>
              <li class="list-group-item">
                <div><strong>کلیدواژه‌ها:</strong></div>
                <div class="text-break">{{ aiData?.meta?.keywords }}</div>
              </li>
              <li class="list-group-item">
                <div><strong>توضیحات کلی:</strong></div>
                <div v-if="aiData?.description" style="max-height: 200px;overflow-y: auto;">
                  <div class="text-break position-relative">
                    <div class="position-absolute rounded"
                         style="background-color: black;opacity: 0.05;left: 0;right: 0;top: 0; bottom: 0"></div>
                    <p class="m-0 p-3" v-html="aiData?.description"></p>
                  </div>
                </div>
              </li>

              <li class="list-group-item">
                <div><strong>نقاط قوت:</strong></div>
                <div style="max-height: 120px;overflow-y: auto;">
                  <div class="text-break position-relative">
                    <div class="position-absolute rounded"
                         style="background-color: black;opacity: 0.05;left: 0;right: 0;top: 0; bottom: 0"></div>
                    <div class="d-flex align-items-center p-2" v-for="pros in aiData?.pros_and_cons?.pros">
                      <span class="it it-check"></span>
                      &nbsp;
                      {{ pros }}
                    </div>
                  </div>
                </div>
              </li>
              <li class="list-group-item">
                <div><strong>نقاط ضعف:</strong></div>
                <div style="max-height: 120px;overflow-y: auto;">
                  <div class="text-break position-relative">
                    <div class="position-absolute rounded"
                         style="background-color: black;opacity: 0.05;left: 0;right: 0;top: 0; bottom: 0"></div>
                    <div class="d-flex align-items-center p-2" v-for="cons in aiData?.pros_and_cons?.cons">
                      <span class="it it-close"></span>
                      &nbsp;
                      {{ cons }}
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </div>


<!--          <div class="col-12">-->
<!--            <ul style="list-style: none;">-->
<!--              <li v-for="(item, index) in aiData?.attributes?.extra">-->

<!--                <div class="font-weight-bold mt-5" v-if="item.group !== aiData.attributes?.extra[index - 1]?.group">-->
<!--                  {{ item.group }}-->
<!--                </div>-->
<!--                <div class="ml-2">{{ item.name }} : {{ item.value }}</div>-->

<!--              </li>-->
<!--            </ul>-->
<!--          </div>-->
<!--          <div class="col-12">-->

<!--            <img v-for="item in aiData?.images?.extra" :src="item" style="height: 80px;">-->

<!--            <img :src="aiData?.images?.main" style="height: 80px;">-->

<!--          </div>-->

        </div>

      </template>

      <template #modal-footer>
        <div class="w-100">
          <button @click="replace" class="btn btn-info ml-3">جایگزاری</button>
          <button @click="onSubmit" class="btn btn-success">دریافت</button>
        </div>
      </template>
    </b-modal>

    <div class="table-dark p-3 mb-3 rounded">
      <div class="form-row">
        <!-- sbproduct_title & permalink -->
        <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
          <label><strong>نام کالای فروشنده</strong></label>
          <div class="input-group">
            <input class="form-control" disabled :value="sbProduct.title">
            <div class="input-group-append">
              <a :href="sbProduct.permalink" rel="nofollow noopener noreferrer" target="_blank" class="btn btn-primary">
                <i class="fa fa-external-link"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- store_name & website -->
        <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
          <label><strong>فروشگاه</strong></label>
          <div class="input-group">
            <input class="form-control" disabled :value="sbProduct.user.seller.store_name">
            <div class="input-group-append">
              <a v-if="sbProduct.user.seller.website" :href="sbProduct.user.seller.website"
                 rel="nofollow noopener noreferrer" target="_blank" class="btn btn-primary">
                <i class="fa fa-external-link"></i>
              </a>
              <button v-else disabled class="btn btn-primary" title="وب سایت ندارد">
                <i class="fa fa-external-link"></i>
              </button>
            </div>
          </div>
        </div>

        <!-- categories -->
        <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
          <label><strong>کتگوری فروشگاه</strong></label>
          <div>
            <span v-for="category in sbProduct.categories" class="badge badge-secondary badge-sm mr-1">
              {{ category['name'] }}
            </span>
          </div>
        </div>

        <!-- product_title & link -->
        <div v-if="product" class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
          <label><strong>نام کالای آی تی بازار</strong></label>
          <div class="input-group">
            <input class="form-control" disabled :value="product.name">
            <div class="input-group-append">
              <a v-if="product.status === 'p' && product.link" :href="product.link" rel="nofollow noopener noreferrer"
                 target="_blank" class="btn btn-primary">
                <i class="fa fa-external-link"></i>
              </a>
              <a v-else-if="product.status === 'u'" target="_blank" class="btn btn-primary"
                 :href="$root.siteUrl + 'admin/products/' + product.id + '/edit'">
                <i class="fa fa-pencil"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- regular_price -->
        <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
          <label><strong>قیمت بدون تخفیف (تومان)</strong></label>
          <input class="form-control num-fa" disabled :value="sbProduct.regular_price.toLocaleString()">
        </div>

        <!-- sale_price -->
        <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
          <label><strong>قیمت (تومان)</strong></label>
          <input class="form-control num-fa" disabled :value="sbProduct.sale_price.toLocaleString()">
        </div>

        <!-- short_description
                <div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <label><strong>توضیحات کوتاه کالا</strong></label>
                    <textarea class="form-control" disabled>{{ sbProduct.short_description }}</textarea>
                </div>-->
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>

        <div class="sb-products">
          <template>
            <!-- top buttons -->
            <div>
              <button class="btn btn-primary" @click.prevent="save('a')" :disabled="$root.loading">
                <i class="fa fa-save"></i> ذخیره
              </button>
              <button class="btn btn-info ml-1" @click.prevent="save('c')" :disabled="$root.loading">
                <i class="fa fa-save"></i> ذخیره و بستن
              </button>
              <a :href="$root.siteUrl + 'admin/sb-products'" class="btn btn-danger ml-1">
                <i class="fa fa-close"></i> انصراف
              </a>
              <button class="btn ml-2" style="background-color: mediumpurple; color: white;" @click="toggleModal">
                <span class="it it-bot-icon-75"></span>
                هوش مصنوعی
              </button>
              <hr/>
            </div>

            <!--<label><strong>تصاویر</strong></label>-->
            <div class="rounded">
              <!-- thumbnail_filename & images_filenames -->
              <sb-product-image-uploader :sb-product-id="sbProduct.id" v-model="product.images">
              </sb-product-image-uploader>
            </div>

            <div class="rounded">
              <div class="form-row">
                <!-- name -->
                <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                  <label for="name"><strong>نام کالا<span class="text-danger">
                        *</span></strong></label>
                  <my-char-counter el="#name" :count="52"></my-char-counter>
                  <input type="text" id="name"
                         :class="['form-control', (errors['name'] ? 'is-invalid' : ''), (product.name ? 'is-valid' : '')]"
                         v-model="product.name" placeholder="نام کالا">
                  <span v-if="errors['name']" class="text-danger">{{ errors['name'][0] }}</span>
                </div>

                <!-- title -->
                <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                  <label for="title"><strong>نام انگلیسی<span class="text-danger">
                        *</span></strong></label>
                  <my-char-counter el="#title" :count="60"></my-char-counter>
                  <input type="text"
                         :class="['form-control', 'en', (errors['title'] ? 'is-invalid' : ''), (product.title ? 'is-valid' : '')]"
                         id="title" v-model="product.title" placeholder="نام انگلیسی">
                  <span v-if="errors['title']" class="text-danger">{{ errors['title'][0] }}</span>
                </div>

                <!-- source_link -->
                <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                  <label for="source_link"><strong>لینک منبع</strong></label>
                  <input type="url"
                         :class="['form-control', 'en', (errors['source_link'] ? 'is-invalid' : ''), (product.source_link ? 'is-valid' : '')]"
                         id="source_link" placeholder="لینک منبع (مثال: https://www.google.com)"
                         v-model="product.source_link">
                </div>

                <!-- part_number -->
                <div class="form-group col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                  <label for="part_number" dir="ltr"><strong>پارت نامبر</strong></label>
                  <input type="text"
                         :class="['form-control', 'en', 'text-center', (errors['part_number'] ? 'is-invalid' : ''), (product.part_number ? 'is-valid' : '')]"
                         id="part_number" v-model="product.part_number" placeholder="پارت نامبر">
                </div>

                <!-- status -->
                <div class="form-group col-xl-3 col-lg-3 col-md-12 col-sm-12 col-tm-12 col-12">
                  <label><strong>وضعیت</strong></label>
                  <div class="itb-radio-1">
                    <div>
                      <input id="status-p" type="radio" name="status" value="p" v-model="product.status"
                             :disabled="!$root.can('status', 'Product', user)">
                      <label for="status-p" class="radio-green">منتشر</label>
                    </div>
                    <div>
                      <input id="status-u" type="radio" name="status" value="u" v-model="product.status"
                             :disabled="!$root.can('status', 'Product', user)">
                      <label for="status-u" class="radio-red">عدم انتشار</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="rounded">
              <div class="form-row">
                <!-- page_title -->
                <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                  <label for="page_title"><strong>عنوان مرورگر</strong></label>
                  <my-char-counter el="#page_title" :count="67"></my-char-counter>
                  <input type="text"
                         :class="['form-control', (errors['page_title'] ? 'is-invalid' : ''), (product.page_title ? 'is-valid' : '')]"
                         id="page_title" v-model="product.page_title" placeholder="عنوان مرورگر">
                </div>

                <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12"></div>
                <!-- meta_keywords -->
                <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                  <label for="meta_keywords"><strong>کلیدواژه ها</strong></label>
                  <my-char-counter el="#meta_keywords" :count="150"></my-char-counter>
                  <textarea id="meta_keywords"
                            :class="['form-control', (errors['meta_keywords'] ? 'is-invalid' : ''), (product.meta_keywords ? 'is-valid' : '')]"
                            v-model="product.meta_keywords" placeholder="کلیدواژه ها"></textarea>
                </div>

                <!-- meta_description -->
                <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                  <label for="meta_description"><strong>توضیحات متا</strong></label>
                  <my-char-counter el="#meta_description" :count="156"></my-char-counter>
                  <textarea id="meta_description"
                            :class="['form-control', (errors['meta_description'] ? 'is-invalid' : ''), (product.meta_description ? 'is-valid' : '')]"
                            placeholder="توضیحات متا" v-model="product.meta_description"></textarea>
                </div>
              </div>
            </div>

            <!--
                        <div class="rounded table-primary pt-3 mb-3 pr-3 pl-3">
                            <div class="form-row">
                                < !-- guaranty_id & guaranty_duration -- >
                                <div class="form-group col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                    <template v-if="sbProduct">
                                        <sb-product-guaranty-checker v-model="guaranty"
                                                                     :sb-map-atributes="sbMapAttributes"
                                                                     :sb-product-attributes="sbProduct.attributes"
                                                                     :all-guaranties="allGuaranties">
                                        </sb-product-guaranty-checker>
                                    </template>
    </div>
  </div>
</div>
-->

            <div class="form-row">
              <!-- parent_category_id -->
              <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <label for="parent_category_id"><strong>کتگوری اصلی<span class="text-danger">
                      *</span></strong></label>
                <select
                    :class="['form-control', (errors['parent_category_id'] ? 'is-invalid' : ''), (product.parent_category_id ? 'is-valid' : '')]"
                    id="parent_category_id" @change="onParentCategoryChange" v-model="product.parent_category_id">
                  <option value="">کتگوری اصلی را از لیست انتخاب کنید</option>
                  <option v-for="category in allCategories" :value="category.id">{{ category.name }}
                  </option>
                </select>
                <span v-if="errors['parent_category_id']" class="text-danger">{{
                    errors['parent_category_id'][0]
                  }}</span>
              </div>

              <!-- category_id -->
              <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <label for="category_id"><strong>ساب گتگوری<span class="text-danger">
                      *</span></strong></label>
                <select
                    :class="['form-control', (errors['category_id'] ? 'is-invalid' : ''), (product.category_id ? 'is-valid' : '')]"
                    id="category_id" @change="onCategoryChange" v-model="product.category_id">
                  <option value="">ساب گتگوری را از لیست انتخاب کنید</option>
                  <template v-for="subcategory in subcategories(product.parent_category_id)">
                    <option :value="subcategory.id" class="l1">{{ subcategory.name }}</option>
                    <template v-if="subcategory.children.length">
                      <option v-for="child in subcategory.children" :value="child.id" class="l2">
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ child.name }}
                      </option>
                    </template>
                  </template>
                </select>
                <span v-if="errors['category_id']" class="text-danger">{{
                    errors['category_id'][0]
                  }}</span>
              </div>

              <!-- brand_id -->
              <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                <label for="brand_id"><strong>برند<span class="text-danger"> *</span></strong></label>
                <select
                    :class="['form-control', (errors['brand_id'] ? 'is-invalid' : ''), (product.brand_id ? 'is-valid' : '')]"
                    id="brand_id" v-model="product.brand_id">
                  <option value="">برند را از لیست انتخاب کنید</option>
                  <option v-for="brand in brands(product.category_id)" :value="brand.id">{{
                      brand.page_title + ' - ' +
                      brand.name
                    }}
                  </option>
                </select>
                <span v-if="errors['brand_id']" class="text-danger">{{ errors['brand_id'][0] }}</span>
              </div>
            </div>

            <!--            <label><strong>اتریبیوت ها</strong></label>-->
            <!--            <div class="mb-2">-->
            <!--              &lt;!&ndash; attributes &ndash;&gt;-->
            <!--              <div class="form-row">-->
            <!--                <div class="form-group col-12">-->
            <!--                  &lt;!&ndash; <sb-product-attribute-checker v-model="product.attributes" :sb-attributes="sbProduct.attributes">-->
            <!--                  </sb-product-attribute-checker> &ndash;&gt;-->
            <!--                  <template  v-if="product.category_id">-->
            <!--                    <GCfieldsList-->
            <!--                        :product-id="0"-->
            <!--                        :category-id="product.category_id"-->
            <!--                        :u-n-a-s="false"-->
            <!--                        :user="user">-->
            <!--                    </GCfieldsList>-->
            <!--                  </template>-->


            <!--                </div>-->
            <!--              </div>-->
            <!--            </div>-->

            <label><strong>نقاط ضعف و قدرت</strong></label>
            <div class="form-group">
              <div class="border rounded pr-2 pl-2">
                <pros-and-cons v-model="product.pros_and_cons" />
              </div>
            </div>


            <!-- description -->
            <label><strong>توضیحات</strong></label>
            <div class="form-group">
              <my-tiny-mce-editor v-model="product.product_description.description" id="description">
              </my-tiny-mce-editor>
            </div>


            <!-- bottom buttons -->
            <div>
              <hr/>
              <button class="btn btn-primary" @click.prevent="save('a')" :disabled="$root.loading">
                <i class="fa fa-save"></i> ذخیره
              </button>
              <button class="btn btn-info ml-1" @click.prevent="save('c')" :disabled="$root.loading">
                <i class="fa fa-save"></i> ذخیره و بستن
              </button>
              <a :href="$root.siteUrl + 'admin/sb-products'" class="btn btn-danger ml-1">
                <i class="fa fa-close"></i> انصراف
              </a>
            </div>
          </template>
        </div>
      </div>
    </div>

  </div>
</template>
<script>
import MyCharCounter from "../../myCharCounter"
import SbProductGuarantyChecker from "./SbProductGuarantyChecker"
import MyTinyMceEditor from "../../tinymce/myTinyMceEditor.vue"
import SbProductAttributeChecker from "./SbProductAttributeChecker"
import SbProductImageUploader from "./SbProductImageUploader"
import {BModal} from 'bootstrap-vue'
import JsonViewer from "vue-json-viewer"
// import GCfieldsList from "@/js/components/admin/products/GCfieldsList.vue";
import ProsAndCons from "@/js/components/admin/products/ProsAndCons.vue";

export default {
  components: {
    MyCharCounter,
    SbProductGuarantyChecker,
    MyTinyMceEditor,
    SbProductAttributeChecker,
    SbProductImageUploader,
    BModal,
    JsonViewer,
    ProsAndCons
    // GCfieldsList
  },
  name: 'admin-sb-product-edit',
  data: function () {
    return {
      showJson: false,
      sbProduct: null,
      product: {
        id: null,
        name: null,
        link: null,
        title: null,
        status: 'u',
        part_number: null,
        source_link: null,
        page_title: null,
        meta_keywords: null,
        meta_description: null,
        parent_category_id: '',
        category_id: '',
        brand_id: '',
        product_description: {
          description: '',
        },
        attributes: [],
        pros_and_cons: {
          pros: [],
          cons: []
        }
      },
      price: null,
      guaranty: {
        id: '',
        duration: '',
        sb_value: '',
        sb_name: '',
        sb_id: '',
      },
      sbMapAttributes: [],
      allGuaranties: [],
      errors: [],
      availableBrands: [],
      availableSubcategories: [],
      availableCFields: [],
      crawlResource: {},
      formData: {
        resource: '',
        productLink: ''
      },
      aiData: null,
      holderGroup: ''
    };
  },
  props: {
    sbProductId: {
      type: String,
      required: true,
    },
    user: {
      type: Object,
      required: true,
    },
    allCategories: {
      type: Array,
      required: true,
    },
    allSubcategories: {
      type: Array,
      required: true,
    },
    allBrands: {
      type: Array,
      required: true,
    }
  },
  watch: {},
  computed: {},
  methods: {
    toggleJson() {
      this.showJson = !this.showJson;
    },
    fetch(after) {
      let self = this;
      self.$root.loading = true;
      axios['get'](self.$root.siteUrl + 'admin/sb-products/' + self.sbProductId + '/edit?',)
          .then(function (response) {
            self.$root.loading = false;
            self.sbProduct = response.data.sbProduct;
            self.aiData = JSON.parse(self.sbProduct.ai_data)
            console.log(self.aiData)
            // console.log(self.aiData)
            //
            // let raw = self.aiData.trim();
            // if (raw.startsWith('"') && raw.endsWith('"')) {
            //   raw = raw.slice(1, -1);
            // }
            // raw = raw.replace(/\\"/g, '"');
            // try {
            //   self.aiData = JSON.parse(raw);
            // } catch (e) {
            //   console.error("خطا در پارس JSON:", e);
            // }


            if (response.data.product) {
              self.product = response.data.product;
            } else {
              self.product.source_link = self.sbProduct.permalink;
            }

            //self.sbMapAttributes = response.data.sbMapAttributes;
            //self.price = response.data.price;
            //self.allGuaranties = response.data.allGuaranties;
            //self.cfields = response.data.cfields;


            /*if (self.price) {
                self.guaranty = {
                    id: self.price.guaranty_id,
                    duration: self.price.guaranty_duration,
                    sb_value: '',
                    sb_name: '',
                    sb_id: '',
                };
            }*/

            //
            //console.log(response.data);

            if (typeof (after) === 'function') {
              after();
            }
          })
      // .catch(function (error) {
      //   self.$root.fireError(error);
      // });
    },
    save(state) {
      let self = this;

      //console.log(state);
      //return;

      self.$root.loading = true;
      axios['put'](self.$root.siteUrl + 'admin/sb-products/' + self.sbProductId, {
        ...self.product,
        ai_data: self.aiData
      })
          .then(function (response) {
            switch (state) {
              case 'c':
                self.$root.toastr.success(response.data.message);
                window.setTimeout(function () {
                  window.location = self.$root.siteUrl + '/admin/sb-products';
                }, 500);
                break;
              default:
                self.$root.loading = false;
                /*self.fetch(function () {
                    self.$root.toastr.success(response.data.message);
                });*/
                window.location = window.location;
            }
          })
          .catch(function (error) {
            self.errors = error.response.data.errors;
            self.$root.fireError(error);
            self.$root.loading = false;
          });
    },
    onParentCategoryChange(e) {
      this.product.category_id = '';
      this.onCategoryChange();
    },
    onCategoryChange(e) {

      this.product.brand_id = '';

      this.fetchAttributes()
      if (e?.target?.value) this.fetchCrawlResource(e.target.value)
    },
    fetchAttributes() {
      let self = this;
      self.$root.loading = true;
      axios['get'](self.$root.siteUrl + 'admin/sb-products/' + self.sbProductId + '/get-attributes',
          {params: {category_id: self.product.category_id}})
          .then(function (response) {
            self.$root.loading = false;
            self.product.attributes = response.data.gFields;
          })
          .catch(function (error) {
            self.errors = error.response.data.errors;
            self.$root.fireError(error);
          });
    },
    fetchCrawlResource(categoryId) {
      axios.get(`/admin/sb-products/crawl-resource/${categoryId}`).then(res => {
        this.crawlResource = res.data
      })
    },
    subcategories(parent_category_id) {
      let self = this;

      return self.allSubcategories.filter(function (s) {
        if (s.parent_id === parent_category_id) {
          return s;
        }
      });
    },
    brands(category_id) {
      let self = this;

      let result = [];
      self.allBrands.forEach(function (b) {
        b.categories.forEach(function (c) {
          if (c.id === category_id) {
            result.push(b);
          }
        });
      });

      return result;
    },
    toggleModal() {
      if (!this.product.category_id) {
        alert('کتگوری محصول را تعیین کنید.')
        return
      }
      this.$refs.bModal.show()
    },
    onSubmit() {
      let _this = this
      _this.$root.loading = true;
      axios.get('/admin/crawl-request/step-one', {
        params: {
          ...this.formData,
          category_id: this.product.category_id,
          user_id: this.sbProduct.user.id,
          sb_product_id: this.sbProduct.id
        },
      }).then(res => {

        _this.aiData = res.data

        console.log(res.data);
        _this.$root.loading = false;
      })
    },
    changeResource(e) {
      this.formData.productLink = e.target.value === 'seller_website' ? this.product.source_link : ''
    },
    replace() {
      this.product.name = this.aiData.title.fa
      this.product.title = this.aiData.title.en
      this.product.meta_description = this.aiData.meta.description
      this.product.product_description.description = this.aiData.description
      this.product.meta_keywords = this.aiData.meta.keywords
      this.product.page_title = this.aiData.page_title

      this.product.pros_and_cons.pros = this.aiData.pros_and_cons.pros
      this.product.pros_and_cons.cons = this.aiData.pros_and_cons.cons

      this.$refs.bModal.hide()

    }
  },
  mounted() {
    let self = this;
    self.fetch();
    window.SBP = this;

  }
}
</script>

<style>
#b-modal___BV_modal_backdrop_ {
  opacity: .6;
}

.form-check-inline {
  display: inline-block;
}
</style>
