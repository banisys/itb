<template>

    <div id="create-ad-form" :class="['xx', 'el', 'xl', 'lg', 'md'].includes($root.device()) ? 'container' : ''">

        <div class="modal list-modal"
             id="categoriesModal"
             tabindex="-1"
             role="dialog"
             aria-labelledby="categoriesModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content overflow-auto">
                    <div class="modal-header">
                        <h5 class="col-12 modal-title text-center text-primary p-0" id="categoriesModalLabel">
                            انتخاب دسته بندی
                            <button type="button" class="close btn-nude float-left" data-dismiss="modal"
                                    aria-label="Close">
                                <i aria-hidden="true" class="it it-close"></i>
                            </button>
                        </h5>
                    </div>
                    <div class="modal-body mx-auto w-100">

                        <div class="search">
                            <i class="it it-search"></i>
                            <input
                                v-model="categorySearch"
                                class="form-control"
                                type="text"
                                placeholder="جستجو">
                        </div>

                        <div class="itb-list-breadcrumb" v-if="categorySteps.length > 0">
                            <div
                                class="each-category-bread"
                                @click="stepBackCategory(0)">
                                <i class="fa fa-chevron-left"></i>
                                دسته بندی
                            </div>
                            <div v-for="(categoryStep, key) in categorySteps"
                                 class="each-category-bread"
                                 @click="stepBackCategory(key+1)">
                                <i class="fa fa-chevron-left"></i>
                                {{ categoryStep }}
                            </div>
                        </div>

                        <div class="itb-list-wrap">
                            <div v-if="categoriesLoading" class="spinner-border text-danger" role="status">
                                <span class="sr-only">در حال بارگذاری...</span>
                            </div>
                            <template v-else>
                                <ul class="itb-list" v-if="categorySteps.length == 0">
                                    <li v-for="category in filteredCategories"
                                        @click="selectCategory(category)">
                                        <i :class="`it it-${category.icon}`"></i>
                                        {{ category.name }}
                                        <i class="fa fa-chevron-left"></i>
                                    </li>
                                </ul>
                                <ul class="itb-list" v-else-if="categorySteps.length == 1">
                                    <li v-for="subCategory in filteredSubCategories"
                                        @click="selectSubCategory(subCategory)">
                                        {{ subCategory.name }}
                                        <i class="fa fa-chevron-left"></i>
                                    </li>
                                </ul>
                                <ul class="itb-list" v-else-if="categorySteps.length == 2">
                                    <li v-for="brand in filteredBrands"
                                        @click="selectBrand(brand)">
                                        {{ brand.name }}<span class="brand-name-en">({{ brand.name_en }})</span>
                                        <i class="fa fa-chevron-left"></i>
                                    </li>
                                    <li @click="selectBrand('other')">
                                        سایر<span class="brand-name-en">(Other)</span>
                                        <i class="fa fa-chevron-left"></i>
                                    </li>
                                </ul>
                                <ul class="itb-list" v-else-if="categorySteps.length == 3">
                                    <li v-for="product in filteredProducts"
                                        @click="selectProduct(product)">
                                        {{ product.name }}
                                    </li>
                                </ul>
                            </template>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="modal list-modal"
             id="locationsModal"
             tabindex="-1"
             role="dialog"
             aria-labelledby="locationsModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-md" role="document">
                <div class="modal-content overflow-auto">
                    <div class="modal-header">
                        <h5 class="col-12 modal-title text-center text-primary p-0" id="locationsModalLabel">
                            انتخاب شهر
                            <button type="button" class="close btn-nude float-left" data-dismiss="modal"
                                    aria-label="Close">
                                <i aria-hidden="true" class="it it-close"></i>
                            </button>
                        </h5>
                    </div>
                    <div class="modal-body mx-auto w-100">

                        <div class="search">
                            <i class="it it-search"></i>
                            <input
                                v-model="locationSearch"
                                class="form-control"
                                type="text"
                                placeholder="جستجو">
                        </div>

                        <div class="itb-list-breadcrumb" v-if="locationSteps.length > 0">
                            <div
                                class="each-category-bread"
                                @click="stepBackLocation(0)">
                                <i class="fa fa-chevron-left"></i>
                                استان ها
                            </div>
                            <div v-for="(locationStep, key) in locationSteps"
                                 class="each-category-bread"
                                 @click="stepBackLocation(key+1)">
                                <i class="fa fa-chevron-left"></i>
                                {{ locationStep }}
                            </div>
                        </div>

                        <div class="itb-list-wrap">
                            <ul class="itb-list" v-if="locationSteps.length == 0">
                                <li v-for="state in filteredStates"
                                    @click="selectState(state)">
                                    <i class="it it-location"></i>
                                    {{ state.name }}
                                    <i class="fa fa-chevron-left"></i>
                                </li>
                            </ul>
                            <ul class="itb-list" v-else-if="locationSteps.length == 1">
                                <li v-for="city in filteredCities"
                                    @click="selectCity(city)">
                                    <i class="it it-location"></i>
                                    {{ city.name }}
                                    <i class="fa fa-chevron-left"></i>
                                </li>
                            </ul>
                            <ul class="itb-list" v-else-if="locationSteps.length == 2">
                                <li v-for="district in filteredDistricts"
                                    @click="selectDistrict(district)">
                                    <i class="it it-location"></i>
                                    {{ district.name }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade"
             id="walletPaymentModal"
             tabindex="-1"
             role="dialog"
             aria-labelledby="walletPaymentModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="col-12 modal-title text-center text-primary p-0" id="walletPaymentModalLabel">
                            شارژ کیف پول
                            <button type="button" class="close btn-nude float-left" data-dismiss="modal"
                                    aria-label="Close">
                                <i aria-hidden="true" class="it it-close"></i>
                            </button>
                        </h5>
                    </div>

                    <div class="modal-body text-center">

                        <div class="row">
                            <div class="col-6 mb-3">
                                <button class="btn btn-light num-fa" @click="separatePrice(specialtyCost)">
                                    {{ (specialtyCost).toLocaleString() }} تومان
                                </button>
                            </div>
                            <div class="col-6 mb-3">
                                <button class="btn btn-light num-fa" @click="separatePrice(chargePrices[0])">
                                    {{ chargePrices[0].toLocaleString() }} تومان
                                </button>
                            </div>
                            <div class="col-6 mb-4">
                                <button class="btn btn-light num-fa" @click="separatePrice(chargePrices[1])">
                                    {{ chargePrices[1].toLocaleString() }} تومان
                                </button>
                            </div>
                            <div class="col-6 mb-4">
                                <button class="btn btn-light num-fa" @click="separatePrice(chargePrices[2])">
                                    {{ chargePrices[2].toLocaleString() }} تومان
                                </button>
                            </div>
                        </div>

                        <div class="input-group" dir="ltr">
                            <div class="input-group-prepend">
                                <span class="input-group-text">تومان</span>
                            </div>
                            <input @input="separatePrice"
                                   @paste="separatePrice"
                                   ref="charge_amount"
                                   class="form-control text-center num-fa"
                                   type="text"
                                   aria-describedby="price"
                                   placeholder="مبلغ دلخواه خود را به تومان وارد نمائید">
                        </div>

                        <button class="btn btn-primary btn-sm"
                                @click.prevent="chargeWallet"
                                :disabled="chargeFormProcessing">پرداخت
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <form v-if="['xx', 'el', 'xl', 'lg'].includes($root.device())" class="row big">
            <div class="modal"
                 id="uploadModal"
                 tabindex="-1"
                 role="dialog"
                 aria-labelledby="uploadModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content overflow-auto">
                        <div class="modal-header">
                            <h5 class="modal-title" id="uploadModalLabel">بارگذاری تصویر آگهی</h5>
                        </div>
                        <div class="modal-body mx-auto">
                            <vue-cropper
                                class="cropper"
                                v-if="adImageSelected"
                                ref="cropper"
                                alt="تصویر آگهی"
                                :autoCrop="true"
                                :autoCropArea="1"
                                :zoomable="false"
                                :zoomOnTouch="false"
                                :zoomOnWheel="false"
                                :movable="false"
                                :aspectRatio="1"
                                @ready=""
                                @cropstart="$root.cropstart(that)"
                                @cropend="$root.cropend(that)">
                            </vue-cropper>

                            <div class="w-100 text-center mb-3">
                                <button
                                    v-if="adImageSelected"
                                    class="btn btn-info"
                                    @click.prevent="$root.rotate(90, that)">
                                    <i class="it it-rotate_right"></i>
                                    چرخش به راست
                                </button>

                                <label class="btn btn-primary mb-0">
                                    <i class="fa fa-plus"></i>
                                    انتخاب تصویر
                                    <input class="d-none" type="file" @change="previewImage">
                                </label>

                                <button
                                    v-if="adImageSelected"
                                    class="btn btn-info"
                                    @click.prevent="$root.rotate(-90, that)">
                                    چرخش به چپ
                                    <i class="it it-rotate_left"></i>
                                </button>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">ببند</button>
                            <button type="button" class="btn btn-primary" @click.prevent="uploadImage()">بارگذاری کن
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="right-side">
                    <header>
                        <h2 class="h5">اطلاعات آگهی</h2>
                    </header>

                    <div class="ad-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>
                                                <i class="it it-category-2 vertical-align-middle"></i> دسته بندی
                                                <i class="text-danger">*</i>
                                            </label>
                                            <input
                                                class="form-control"
                                                type="text"
                                                placeholder="دسته بندی را انتخاب نمائید"
                                                :value="selectedProduct"
                                                data-toggle="modal"
                                                data-target="#categoriesModal">
                                        </div>
                                    </div>
                                    <!-- <template v-if="form.brand_id == 'other'">
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label>
                                            برند
                                            <i class="text-danger">*</i>
                                          </label>
                                          <input
                                            v-model="form.other_brand_name"
                                            class="form-control"
                                            type="text"
                                            placeholder="نام برند را وارد نمائید">
                                        </div>
                                      </div>
                                      <div class="col-md-6">
                                        <div class="form-group">
                                          <label>
                                            مدل
                                            <i class="text-danger">*</i>
                                          </label>
                                          <input
                                            v-model="form.other_product_name"
                                            class="form-control"
                                            type="text"
                                            placeholder="مدل را وارد نمائید">
                                        </div>
                                      </div>
                                    </template>-->
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>
                                        <i class="it it-location vertical-align-middle"></i> شهر
                                        <i class="text-danger">*</i>
                                    </label>
                                    <input
                                        class="form-control"
                                        type="text"
                                        placeholder="شهر را انتخاب نمائید"
                                        :value="selectedLocation"
                                        data-toggle="modal"
                                        data-target="#locationsModal">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="title">
                                <i class="it it-title vertical-align-middle"></i>
                                عنوان
                                <i class="text-danger">*</i>
                            </label>
                            <input id="title"
                                   class="form-control"
                                   type="text"
                                   name="title"
                                   v-model="form.title"
                                   :placeholder="category_title_placeholder">
                            <p class="characters-remained"
                               :class="form.title.length > 40 ? 'text-danger' : 'text-primary'">
                                {{
                                    form.title.length > 40 ? 'تعداد حروف بیش از حد مجاز!' : 40 - form.title.length + ' حرف دیگر باقیمانده!'
                                }}
                            </p>
                        </div>

                        <div class="row">
                            <template v-for="cfield in cfields">
                                <div class="col-md-3 mb-3">
                                    <template v-if="cfield.type == 'text'">
                                        <input class="form-control"
                                               type="text"
                                               :key="cfield.id"
                                               :placeholder="cfield.label"
                                               v-model="cfield.value"
                                               @paste="fillCfield($event, cfield.id)"
                                               @change="fillCfield($event, cfield.id)"
                                               @input="fillCfield($event, cfield.id)">
                                    </template>
                                </div>
                            </template>
                        </div>

                        <div class="form-group">
                            <label for="description">
                                <i class="it it-description-2 vertical-align-middle"></i> توضیحات
                                <i class="text-danger">*</i>
                                <small>(درج شماره تماس در متن آگهی مجاز نیست)</small>
                            </label>
                            <textarea v-model="form.description"
                                      id="description"
                                      class="form-control"
                                      type="text"
                                      name="description"
                                      :placeholder="category_description_placeholder"></textarea>
                            <p v-if="form.description" class="characters-remained"
                               :class="form.description.length > 40 ? 'text-danger' : ''">
                                {{
                                    form.description.length < 15 ? 'لطفا حداقل ' + (15 - form.description.length) + ' نویسه دیگر وارد نمائید.' : ''
                                }}
                            </p>
                        </div>

                        <div class="row mb-1">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="label-bottom">
                                        <i class="it it-shield-star vertical-align-middle"></i> اصالت محصول
                                    </label>
                                    <div class="custom-control custom-radio custom-control-inline p-1">
                                        <input type="radio"
                                               id="genuineness-o"
                                               name="genuineness"
                                               class="custom-control-input"
                                               value="o"
                                               v-model="form.genuineness">
                                        <label class="custom-control-label" for="genuineness-o">اصل</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline p-1">
                                        <input type="radio"
                                               id="genuineness-f"
                                               name="genuineness"
                                               class="custom-control-input"
                                               value="f"
                                               v-model="form.genuineness">
                                        <label class="custom-control-label" for="genuineness-f">غیر اصل</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="label-bottom">
                                        <i class="it it-guaranty-2 vertical-align-middle"></i> گارانتی
                                    </label>
                                    <div class="custom-control custom-radio custom-control-inline p-1">
                                        <input type="radio"
                                               id="guaranty-1"
                                               name="guaranty"
                                               class="custom-control-input"
                                               value="1"
                                               v-model="form.guaranty">
                                        <label class="custom-control-label" for="guaranty-1">دارد</label>
                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline p-1">
                                        <input type="radio"
                                               id="guaranty-0"
                                               name="guaranty"
                                               class="custom-control-input"
                                               value="0"
                                               v-model="form.guaranty">
                                        <label class="custom-control-label" for="guaranty-0">ندارد</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="label-bottom">
                                        <i class="it it-product-2 vertical-align-middle"></i> وضعیت محصول
                                    </label>
                                    <div class="custom-control custom-radio custom-control-inline p-1">
                                        <input type="radio"
                                               id="product_condition-n"
                                               name="product_condition"
                                               class="custom-control-input"
                                               value="n"
                                               v-model="form.product_condition">
                                        <label class="custom-control-label" for="product_condition-n">نو</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline p-1">
                                        <input type="radio"
                                               id="product_condition-u"
                                               name="product_condition"
                                               class="custom-control-input"
                                               value="u"
                                               v-model="form.product_condition">
                                        <label class="custom-control-label" for="product_condition-u">کارکرده</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 sell-buy-col">
                                <div class="form-group">
                                    <label class="label-bottom">
                                        <i class="it it-cart-2 vertical-align-middle"></i> فروش یا خرید؟
                                    </label>
                                    <div class="custom-control custom-radio custom-control-inline p-1">
                                        <input type="radio"
                                               id="ad_type-s"
                                               name="ad_type"
                                               class="custom-control-input"
                                               value="s"
                                               v-model="form.ad_type">
                                        <label class="custom-control-label" for="ad_type-s">فروش</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline p-1">
                                        <input type="radio"
                                               id="ad_type-b"
                                               name="ad_type"
                                               class="custom-control-input"
                                               value="b"
                                               v-model="form.ad_type">
                                        <label class="custom-control-label" for="ad_type-b">خرید</label>
                                    </div>
                                    <div class="custom-control custom-checkbox float-right mt-1 time-intervalp-0"
                                         v-if="form.ad_type == 's'">
                                        <input type="checkbox" class="custom-control-input" id="exchange"
                                               v-model="form.exchange">
                                        <label class="custom-control-label" for="exchange">معاوضه میکنم</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sell_reason">
                                        <i class="it it-question-circle-o vertical-align-middle"></i> دلیل فروش
                                    </label>
                                    <input v-model="form.sell_reason"
                                           :disabled="form.ad_type === 'b'"
                                           id="sell_reason"
                                           class="form-control"
                                           type="text"
                                           name="sell_reason"
                                           placeholder="نیاز ندارم...">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>
                                        <i class="it it-price vertical-align-middle"></i> قیمت
                                        <i class="text-danger">*</i>
                                    </label>
                                    <div class="input-group">
                                        <my-money-input :value="form.price_type == 'd' ? '' : form.price"
                                                        id="price"
                                                        class="form-control"
                                                        name="price"
                                                        :disabled="form.price_type == 'd'"
                                                        placeholder="قیمت به تومان"
                                                        @change="form.price = $event.target.value.replace(/,/g, '')"></my-money-input>
                                        <div class="input-group-prepend">
                                            <div class="input-group-text deal-price">
                                                <div class="custom-control custom-checkbox">
                                                    <input @change="form.price_type = $event.target.checked ? 'd' : 'p'"
                                                           id="price_type-d"
                                                           class="custom-control-input"
                                                           :checked="form.price_type == 'd'"
                                                           type="checkbox"
                                                           name="price_type">
                                                    <label for="price_type-d"
                                                           class="custom-control-label">توافقی</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mobile">
                                        <i class="it it-phone-3 vertical-align-middle"></i> شماره همراه
                                        <i class="text-danger">*</i>
                                    </label>
                                    <input v-model="form.mobile"
                                           id="mobile"
                                           class="form-control"
                                           type="text"
                                           name="mobile"
                                           maxlength="11">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>
                                        <i class="it it-time-2 vertical-align-middle"></i> زمان پاسخگویی
                                        <i class="text-danger">*</i>
                                    </label>

                                    <div class="input-group time-interval">
                                        <div class="input-group-prepend">
                                            <span>از</span>
                                        </div>
                                        <input id="can-answer-from"
                                               class="form-control"
                                               type="text"
                                               name="can_answer_from"
                                               :value="form.can_answer_from"
                                               placeholder="- - : - -"/>
                                        <date-picker type="time"
                                                     v-model="form.can_answer_from"
                                                     :jumpMinute="15"
                                                     :roundMinute="true"
                                                     element="can-answer-from"/>
                                        <div class="input-group-append">
                                            <span>تا</span>
                                        </div>
                                        <input id="can-answer-to"
                                               class="form-control"
                                               type="text"
                                               name="can_answer_to"
                                               :value="form.can_answer_to"
                                               placeholder="- - : - -"/>
                                        <date-picker type="time"
                                                     v-model="form.can_answer_to"
                                                     :disabled="form.can_answer_from == ''"
                                                     :min="aQuarterAfterAnswerFrom"
                                                     :jumpMinute="15"
                                                     :roundMinute="true"
                                                     element="can-answer-to"/>
                                    </div>
                                </div>
                            </div>
                            <!--<div class="col-md-6">
                              <div class="form-group">
                                <label>
                                  <i class="it it-calendar vertical-align-middle"></i>
                                  زمان انتشار آگهی
                                  <small>(حداکثر 1 ماه)</small>
                                  <i class="text-danger">*</i>
                                </label>

                                <div class="input-group date-interval">
                                  <div class="input-group-prepend">
                                    <span>از</span>
                                  </div>
                                  <input id="publish-date"
                                    class="form-control"
                                    type="text"
                                    name="publish_date"
                                    :value="form.publish_date"
                                    placeholder="- - / - - / - -" />
                                  <date-picker type="date"
                                    v-model="form.publish_date"
                                    element="publish-date"
                                    :min="today"
                                    :max="nextMonth" />
                                  <div class="input-group-append">
                                    <span>تا</span>
                                  </div>
                                  <input id="expiration-date"
                                    class="form-control"
                                    type="text"
                                    name="ad_expiration_date"
                                    :value="form.ad_expiration_date"
                                    placeholder="- - / - - / - -" />
                                  <date-picker type="date"
                                    v-model="form.ad_expiration_date"
                                    :disabled="form.publish_date == ''"
                                    :min="aDayAfterPublishDate"
                                    :max="aMonthAfterPublishDate"
                                    element="expiration-date" />
                                </div>
                              </div>
                            </div>-->
                        </div>

                        <div class="form-group" v-if="user.is_seller">
                            <label for="link">
                                <i class="it it-link vertical-align-middle"></i> لینک محصول
                            </label>
                            <input v-model="form.link"
                                   id="link"
                                   class="form-control ltr"
                                   type="text"
                                   name="link"
                                   placeholder="https://www.itbazar.com/products/آی-تی-بازار">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="it it-hashtag-square-o vertical-align-middle"></i> برچسب
                            </label>
                            <my-multi-select
                                v-if="showTagsMultiSelect"
                                :disabled="0"
                                :max="5"
                                item-label="name"
                                id="tags"
                                :selected="form.tags"
                                :options="allTags"
                                placeholder="حداکثر 5 برچسب انتخاب نمائید."
                                max-elements="حداکثر میتوانید 5 برچسب انتخاب نمائید."
                                no-options="برچسبی یافت نشد."
                                no-result="برچسبی یافت نشد."
                                :placeholder-toggleable="true"
                                @optionSelected="addTag"
                                @optionRemoved="removeTag">
                            </my-multi-select>
                        </div>

                    </div>

                </div>
            </div>
            <div class="col-md-5">
                <div class="left-side">
                    <header>
                        <h2 class="h5">تصویر آگهی</h2>
                    </header>

                    <div class="ad-body">
                        <div id="ad-images" class="row">
                            <div class="col-md-4" v-for="(adImage, index) in adImages" v-if="refresherStatus">
                                <div class="each-ad-image select-image" @click="removeImage(adImage, index)">
                                    <div v-if="adImageDeleteLoader.includes(adImage.id)"
                                         class="spinner-border text-danger" role="status">
                                        <span class="sr-only">در حال حذف...</span>
                                    </div>
                                    <div v-else class="ad-image">
                                        <i class="it it-trash-bin"></i>
                                        <div class="delete-image-ribbon"></div>
                                        <img class="thumb lazyload"
                                             loading="lazy"
                                             src="/images/no-logo.png"
                                             :data-src="adImage.webp.small"/>
                                        <noscript inline-template>
                                            <img class="thumb" :src="adImage.webp.small"/>
                                        </noscript>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4" v-if="adImages.length < 10">
                                <label class="each-ad-image select-image">
                                    <div v-if="adImageLoader" class="spinner-border text-danger" role="status">
                                        <span class="sr-only">در حال بارگذاری...</span>
                                    </div>
                                    <div v-else class="ad-image-text">
                                        <i class="fa fa-plus"></i>
                                        <span>افزودن تصویر</span>
                                        <input class="d-none" type="file" name="ad_image" @change="previewImage">
                                    </div>
                                </label>
                            </div>

                            <div class="col-md-4"
                                 v-for="placeholder in  2 - (adImages.length <= 2 ? adImages.length : 2)">
                                <div class="each-ad-image">
                                    <div class="ad-image">
                                        <img src="@/images/placeholder2.png">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h2 class="h5">ویژگی آگهی</h2>

                        <div class="row">
                            <div class="col-md-12 mx-auto">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div id="liftup-checkbox" class="itb-checkbox">
                                            <div>
                                                <input v-if="alreadyLiftup" id="liftup" type="checkbox" :checked="true"
                                                       @click.prevent>
                                                <input v-else id="liftup" type="checkbox" v-model="form.liftup"
                                                       @change="togglePriceLiftup">
                                                <label for="liftup">آسانسور</label>
                                            </div>
                                            <div class="itb-checkbox-appended">
                                                <label class="it it-liftup"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div id="special-checkbox" class="itb-checkbox">
                                            <div>
                                                <input v-if="alreadySpecial" id="special" type="checkbox"
                                                       :checked="true" @click.prevent>
                                                <input v-else id="special" type="checkbox" v-model="form.special"
                                                       @change="togglePrice">
                                                <label for="special">ویژه</label>
                                            </div>
                                            <div class="itb-checkbox-appended">
                                                <label class="it it-star-circle"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row ad-payment-type" style="display: none">
                                    <div class="col-md-12 text">لطفا روش پرداخت را انتخاب نمائید.</div>
                                    <div class="col-md-12 p-0">
                                        <div class="row">
                                            <div class="col-md-5 p-0">
                                                <div class="custom-control custom-radio">
                                                    <input v-model="form.payment_type"
                                                           @change="calculateTotalPay"
                                                           type="radio"
                                                           id="gateway-pay"
                                                           name="payment-type"
                                                           class="custom-control-input"
                                                           value="g">
                                                    <label for="gateway-pay" class="custom-control-label">
                                                        پرداخت آنلاین
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-7 p-0">
                                                <div class="custom-control custom-radio">
                                                    <input v-model="form.payment_type"
                                                           @change="calculateTotalPay"
                                                           type="radio"
                                                           id="wallet-pay"
                                                           name="payment-type"
                                                           class="custom-control-input"
                                                           value="w">
                                                    <label for="wallet-pay" class="custom-control-label wallet-pay">
                                                        پرداخت با کیف پول
                                                        <div class="not-enough-balance">
                                                            <small
                                                                :class="needCharge() ? 'text-danger' : 'text-success'"
                                                                class="num-fa d-inline-block">
                                                                {{ `موجودی: ${wallet_credit.toLocaleString()} تومان` }}
                                                            </small>
                                                            <!--															<button v-if="needCharge()"
                                                                                              class="btn btn-sm btn-link"
                                                                                              data-toggle="modal"
                                                                                              data-target="#walletPaymentModal"
                                                                                              type="button">شارژ</button>-->
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="total-price">
                    <button :disabled="adFormProcessing || adImageLoader"
                            id="ad-submit-button"
                            class="btn btn-danger btn-sm"
                            @click.prevent="submit">
						<span v-if="adFormProcessing"
                              class="spinner-border spinner-border-sm"
                              role="status"
                              aria-hidden="true"></span>
                        <span v-else>ویرایش آگهی</span>
                        <span class="sr-only">در حال بارگذاری</span>
                    </button>
                    <p>
                        مبلغ قابل پرداخت:
                        <span class="num-fa">{{ (specialtyCost).toLocaleString() }}</span>
                        تومان
                    </p>
                </div>

            </div>
        </form>
        <form v-else class="row m-0">
            <div class="modal"
                 id="uploadModal"
                 tabindex="-1"
                 role="dialog"
                 aria-labelledby="uploadModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content overflow-auto">
                        <div class="modal-header">
                            <h5 class="modal-title" id="uploadModalLabel">بارگذاری تصویر آگهی</h5>
                        </div>
                        <div class="modal-body mx-auto">
                            <vue-cropper
                                class="cropper"
                                v-if="adImageSelected"
                                ref="cropper"
                                alt="تصویر آگهی"
                                :autoCrop="true"
                                :autoCropArea="1"
                                :zoomable="false"
                                :zoomOnTouch="false"
                                :zoomOnWheel="false"
                                :movable="false"
                                :aspectRatio="1"
                                @ready=""
                                @cropstart="$root.cropstart(that)"
                                @cropend="$root.cropend(that)">
                            </vue-cropper>

                            <div class="w-100 text-center mb-3">
                                <button
                                    v-if="adImageSelected"
                                    class="btn btn-info"
                                    @click.prevent="$root.rotate(90, that)">
                                    <i class="it it-rotate_right"></i>
                                    چرخش به راست
                                </button>

                                <label class="btn btn-primary mb-0">
                                    <i class="fa fa-plus"></i>
                                    انتخاب تصویر
                                    <input class="d-none" type="file" @change="previewImage">
                                </label>

                                <button
                                    v-if="adImageSelected"
                                    class="btn btn-info"
                                    @click.prevent="$root.rotate(-90, that)">
                                    چرخش به چپ
                                    <i class="it it-rotate_left"></i>
                                </button>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">ببند</button>
                            <button type="button" class="btn btn-primary" @click.prevent="uploadImage()">بارگذاری کن
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-7 p-0">
                <div class="right-side">
                    <header class="bg-white">
                        <h2 class="h5">اطلاعات آگهی</h2>
                    </header>

                    <div class="ad-body mb-2 shadow-sm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>
                                                <i class="it it-category-2 vertical-align-middle"></i> دسته بندی
                                                <i class="text-danger">*</i>
                                            </label>
                                            <input
                                                class="form-control"
                                                type="text"
                                                placeholder="دسته بندی را انتخاب نمائید"
                                                :value="selectedProduct"
                                                data-toggle="modal"
                                                data-target="#categoriesModal">
                                        </div>
                                    </div>
                                    <!-- <template v-if="form.brand_id == 'other'">
                                        <div class="col-md-6">
                                          <div class="form-group">
                                            <label>
                                              برند
                                              <i class="text-danger">*</i>
                                            </label>
                                            <input
                                              v-model="form.other_brand_name"
                                              class="form-control"
                                              type="text"
                                              placeholder="نام برند را وارد نمائید">
                                          </div>
                                        </div>
                                        <div class="col-md-6">
                                          <div class="form-group">
                                            <label>
                                              مدل
                                              <i class="text-danger">*</i>
                                            </label>
                                            <input
                                              v-model="form.other_product_name"
                                              class="form-control"
                                              type="text"
                                              placeholder="مدل را وارد نمائید">
                                          </div>
                                        </div>
                                      </template>-->
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>
                                        <i class="it it-location vertical-align-middle"></i> شهر
                                        <i class="text-danger">*</i>
                                    </label>
                                    <input
                                        class="form-control"
                                        type="text"
                                        placeholder="شهر را انتخاب نمائید"
                                        :value="selectedLocation"
                                        data-toggle="modal"
                                        data-target="#locationsModal">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="title">
                                <i class="it it-title vertical-align-middle"></i>
                                عنوان
                                <i class="text-danger">*</i>
                            </label>
                            <input id="title"
                                   class="form-control"
                                   type="text"
                                   name="title"
                                   v-model="form.title"
                                   :placeholder="category_title_placeholder">
                            <p class="characters-remained" :class="form.title.length > 40 ? 'text-danger' : ''">
                                {{
                                    form.title.length > 40 ? 'تعداد حروف بیش از حد مجاز!' : 40 - form.title.length + ' حرف دیگر باقیمانده!'
                                }}
                            </p>
                        </div>

                        <div class="row">
                            <template v-for="cfield in cfields">
                                <div class="col-md-3 mb-3">
                                    <template v-if="cfield.type == 'text'">
                                        <input class="form-control"
                                               type="text"
                                               :key="cfield.id"
                                               :placeholder="cfield.label"
                                               v-model="cfield.value"
                                               @paste="fillCfield($event, cfield.id)"
                                               @change="fillCfield($event, cfield.id)"
                                               @input="fillCfield($event, cfield.id)">
                                    </template>
                                </div>
                            </template>
                        </div>

                        <div class="form-group">
                            <label for="description">
                                <i class="it it-description-2 vertical-align-middle"></i> توضیحات
                                <i class="text-danger">*</i>
                                <small>(درج شماره تماس در متن آگهی مجاز نیست)</small>
                            </label>
                            <textarea v-model="form.description"
                                      id="description"
                                      class="form-control"
                                      type="text"
                                      name="description"
                                      :placeholder="category_description_placeholder"></textarea>
                            <p v-if="form.description" class="characters-remained"
                               :class="form.description.length > 40 ? 'text-danger' : ''">
                                {{
                                    form.description.length < 15 ? 'لطفا حداقل ' + (15 - form.description.length) + ' نویسه دیگر وارد نمائید.' : ''
                                }}
                            </p>
                        </div>

                        <div class="row mb-1">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="label-bottom">
                                        <i class="it it-shield-star vertical-align-middle"></i> اصالت محصول
                                    </label>
                                    <div class="custom-control custom-radio custom-control-inline p-1 mr-0 col-12">
                                        <input type="radio"
                                               id="genuineness-o"
                                               name="genuineness"
                                               class="custom-control-input"
                                               value="o"
                                               v-model="form.genuineness">
                                        <label class="custom-control-label" for="genuineness-o">اصل</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline p-1 mr-0 col-12">
                                        <input type="radio"
                                               id="genuineness-f"
                                               name="genuineness"
                                               class="custom-control-input"
                                               value="f"
                                               v-model="form.genuineness">
                                        <label class="custom-control-label top-2" for="genuineness-f">غیر اصل</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="label-bottom">
                                        <i class="it it-guaranty-2 vertical-align-middle"></i> گارانتی
                                    </label>
                                    <div class="custom-control custom-radio custom-control-inline p-1 mr-0 col-12">
                                        <input type="radio"
                                               id="guaranty-1"
                                               name="guaranty"
                                               class="custom-control-input"
                                               value="1"
                                               v-model="form.guaranty">
                                        <label class="custom-control-label" for="guaranty-1">دارد</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline p-1 mr-0 col-12">
                                        <input type="radio"
                                               id="guaranty-0"
                                               name="guaranty"
                                               class="custom-control-input"
                                               value="0"
                                               v-model="form.guaranty">
                                        <label class="custom-control-label top-2" for="guaranty-0">ندارد</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <div class="form-group">
                                    <label class="label-bottom">
                                        <i class="it it-product-2 vertical-align-middle"></i> وضعیت محصول
                                    </label>
                                    <div class="custom-control custom-radio custom-control-inline p-1 mr-0 col-12">
                                        <input type="radio"
                                               id="product_condition-n"
                                               name="product_condition"
                                               class="custom-control-input"
                                               value="n"
                                               v-model="form.product_condition">
                                        <label class="custom-control-label top-2" for="product_condition-n">نو</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline p-1 mr-0 col-12">
                                        <input type="radio"
                                               id="product_condition-u"
                                               name="product_condition"
                                               class="custom-control-input"
                                               value="u"
                                               v-model="form.product_condition">
                                        <label class="custom-control-label" for="product_condition-u">کارکرده</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 sell-buy-col">
                                <div class="form-group">
                                    <label class="label-bottom">
                                        <i class="it it-cart-2 vertical-align-middle"></i> فروش یا خرید؟
                                    </label>
                                    <div class="custom-control custom-radio custom-control-inline p-1 mr-0 col-12">
                                        <input type="radio"
                                               id="ad_type-s"
                                               name="ad_type"
                                               class="custom-control-input"
                                               value="s"
                                               v-model="form.ad_type">
                                        <label class="custom-control-label top-2" for="ad_type-s">فروش</label>
                                    </div>
                                    <div class="custom-control custom-radio custom-control-inline p-1 mr-0 col-12">
                                        <input type="radio"
                                               id="ad_type-b"
                                               name="ad_type"
                                               class="custom-control-input"
                                               value="b"
                                               v-model="form.ad_type">
                                        <label class="custom-control-label" for="ad_type-b">خرید</label>
                                    </div>
                                    <div class="custom-control custom-checkbox mt-1 time-intervalp-0"
                                         v-if="form.ad_type == 's'">
                                        <input type="checkbox" class="custom-control-input" id="exchange"
                                               v-model="form.exchange">
                                        <label class="custom-control-label" for="exchange">معاوضه میکنم</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="ad-body mb-2 shadow-sm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sell_reason">
                                        <i class="it it-question-circle-o vertical-align-middle"></i> دلیل فروش
                                    </label>
                                    <input v-model="form.sell_reason"
                                           :disabled="form.ad_type === 'b'"
                                           id="sell_reason"
                                           class="form-control"
                                           type="text"
                                           name="sell_reason"
                                           placeholder="نیاز ندارم...">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>
                                        <i class="it it-price vertical-align-middle"></i> قیمت
                                        <i class="text-danger">*</i>
                                    </label>
                                    <div class="input-group">
                                        <my-money-input :value="form.price_type == 'd' ? '' : form.price"
                                                        id="price"
                                                        class="form-control"
                                                        name="price"
                                                        :disabled="form.price_type == 'd'"
                                                        placeholder="قیمت به تومان"
                                                        @change="form.price = $event.target.value.replace(/,/g, '')"></my-money-input>
                                        <div class="input-group-prepend">
                                            <div class="input-group-text deal-price">
                                                <div class="custom-control custom-checkbox">
                                                    <input @change="form.price_type = $event.target.checked ? 'd' : 'p'"
                                                           id="price_type-d"
                                                           class="custom-control-input"
                                                           :checked="form.price_type == 'd'"
                                                           type="checkbox"
                                                           name="price_type">
                                                    <label for="price_type-d"
                                                           class="custom-control-label">توافقی</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mobile">
                                        <i class="it it-phone-3 vertical-align-middle"></i> شماره همراه
                                        <i class="text-danger">*</i>
                                    </label>
                                    <input v-model="form.mobile"
                                           id="mobile"
                                           class="form-control num-fa"
                                           type="text"
                                           name="mobile"
                                           maxlength="11">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>
                                        <i class="it it-history vertical-align-middle"></i> زمان پاسخگویی
                                        <i class="text-danger">*</i>
                                    </label>

                                    <div class="input-group time-interval">
                                        <div class="input-group-prepend">
                                            <span>از</span>
                                        </div>
                                        <input id="can-answer-from"
                                               class="form-control"
                                               type="text"
                                               name="can_answer_from"
                                               :value="form.can_answer_from"
                                               placeholder="- - : - -"/>
                                        <date-picker type="time"
                                                     v-model="form.can_answer_from"
                                                     :jumpMinute="15"
                                                     :roundMinute="true"
                                                     element="can-answer-from"/>
                                        <div class="input-group-append">
                                            <span>تا</span>
                                        </div>
                                        <input id="can-answer-to"
                                               class="form-control"
                                               type="text"
                                               name="can_answer_to"
                                               :value="form.can_answer_to"
                                               placeholder="- - : - -"/>
                                        <date-picker type="time"
                                                     v-model="form.can_answer_to"
                                                     :disabled="form.can_answer_from == ''"
                                                     :min="aQuarterAfterAnswerFrom"
                                                     :jumpMinute="15"
                                                     :roundMinute="true"
                                                     element="can-answer-to"/>
                                    </div>
                                </div>
                            </div>
                            <!--<div class="col-md-6">
                              <div class="form-group">
                                <label>
                                  <i class="it it-calendar vertical-align-middle"></i>
                                  زمان انتشار آگهی
                                  <small>(حداکثر 1 ماه)</small>
                                  <i class="text-danger">*</i>
                                </label>

                                <div class="input-group date-interval">
                                  <div class="input-group-prepend">
                                    <span>از</span>
                                  </div>
                                  <input id="publish-date"
                                    class="form-control"
                                    type="text"
                                    name="publish_date"
                                    :value="form.publish_date"
                                    placeholder="- - / - - / - -" />
                                  <date-picker type="date"
                                    v-model="form.publish_date"
                                    element="publish-date"
                                    :min="today"
                                    :max="nextMonth" />
                                  <div class="input-group-append">
                                    <span>تا</span>
                                  </div>
                                  <input id="expiration-date"
                                    class="form-control"
                                    type="text"
                                    name="ad_expiration_date"
                                    :value="form.ad_expiration_date"
                                    placeholder="- - / - - / - -" />
                                  <date-picker type="date"
                                    v-model="form.ad_expiration_date"
                                    :disabled="form.publish_date == ''"
                                    :min="aDayAfterPublishDate"
                                    :max="aMonthAfterPublishDate"
                                    element="expiration-date" />
                                </div>
                              </div>
                            </div>-->
                        </div>

                        <div class="form-group" v-if="user.is_seller">
                            <label for="link">
                                <i class="it it-link vertical-align-middle"></i> لینک محصول
                            </label>
                            <input v-model="form.link"
                                   id="link"
                                   class="form-control ltr"
                                   type="text"
                                   name="link"
                                   placeholder="https://www.itbazar.com/products/آی-تی-بازار">
                        </div>

                        <div class="form-group">
                            <label>
                                <i class="it it-hashtag-square-o vertical-align-middle"></i> برچسب
                            </label>
                            <my-multi-select
                                v-if="showTagsMultiSelect"
                                :disabled="0"
                                :max="5"
                                item-label="name"
                                id="tags"
                                :selected="form.tags"
                                :options="allTags"
                                placeholder="حداکثر 5 برچسب انتخاب نمائید."
                                max-elements="حداکثر میتوانید 5 برچسب انتخاب نمائید."
                                no-options="برچسبی یافت نشد."
                                no-result="برچسبی یافت نشد."
                                :placeholder-toggleable="true"
                                @optionSelected="addTag"
                                @optionRemoved="removeTag">
                            </my-multi-select>
                        </div>

                    </div>

                </div>
            </div>
            <div class="col-md-5 p-0">
                <div class="left-side">
                    <header class="bg-white">
                        <h2 class="h5">تصویر آگهی</h2>
                    </header>

                    <div class="ad-body">
                        <div id="ad-images" class="row">
                            <div class="col-4" v-for="adImage in adImages">
                                <div class="each-ad-image select-image" @click="removeImage(adImage)">
                                    <div v-if="adImageDeleteLoader.includes(adImage.id)"
                                         class="spinner-border text-danger"
                                         role="status">
                                        <span class="sr-only">در حال حذف...</span>
                                    </div>
                                    <div v-else class="ad-image">
                                        <i class="it it-trash-bin"></i>
                                        <div class="delete-image-ribbon"></div>
                                        <img class="thumb lazyload"
                                             loading="lazy"
                                             src="/images/no-logo.png"
                                             :data-src="adImage.webp.small"/>
                                        <noscript inline-template>
                                            <img class="thumb" :src="adImage.webp.small"/>
                                        </noscript>
                                    </div>
                                </div>
                            </div>
                            <div class="col-4" v-if="adImages.length < 10">
                                <label class="each-ad-image select-image">
                                    <div v-if="adImageLoader" class="spinner-border text-danger" role="status">
                                        <span class="sr-only">در حال بارگذاری...</span>
                                    </div>
                                    <div v-else class="ad-image-text">
                                        <i class="fa fa-plus d-block"></i>
                                        <span>افزودن تصویر</span>
                                        <input class="d-none" type="file" name="ad_image" @change="previewImage">
                                    </div>
                                </label>
                            </div>

                            <div class="col-4" v-for="placeholder in  2 - (adImages.length <= 2 ? adImages.length : 2)">
                                <div class="each-ad-image">
                                    <div class="ad-image">
                                        <img src="@/images/placeholder2.png">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h2 class="h5 mb-4 text-primary text-center">ویژگی آگهی</h2>

                        <div class="row">
                            <div class="col-md-12 mx-auto">
                                <div class="row">
                                    <div class="col-6">
                                        <div id="liftup-checkbox" class="itb-checkbox">
                                            <div>
                                                <input v-if="alreadyLiftup"
                                                       id="liftup"
                                                       type="checkbox"
                                                       :checked="true"
                                                       @click.prevent>
                                                <input v-else
                                                       id="liftup"
                                                       type="checkbox"
                                                       v-model="form.liftup"
                                                       @change="togglePriceLiftup">
                                                <label for="liftup">آسانسور</label>
                                            </div>
                                            <div class="itb-checkbox-appended">
                                                <label class="it it-liftup"></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div id="special-checkbox" class="itb-checkbox">
                                            <div>
                                                <input v-if="alreadySpecial"
                                                       id="special"
                                                       type="checkbox"
                                                       :checked="true"
                                                       @click.prevent>
                                                <input v-else
                                                       id="special"
                                                       type="checkbox"
                                                       v-model="form.special"
                                                       @change="togglePrice">
                                                <label for="special">ویژه</label>
                                            </div>
                                            <div class="itb-checkbox-appended">
                                                <label class="it it-star-circle"></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row ad-payment-type" style="display: none">
                                    <div class="col-md-12 text">لطفا روش پرداخت را انتخاب نمائید.</div>
                                    <hr>
                                    <div class="col-md-12 p-0">
                                        <div class="row">
                                            <div class="col-5 p-0">
                                                <div class="custom-control custom-radio">
                                                    <input v-model="form.payment_type"
                                                           @change="calculateTotalPay"
                                                           type="radio"
                                                           id="gateway-pay"
                                                           name="payment-type"
                                                           class="custom-control-input"
                                                           value="g">
                                                    <label for="gateway-pay" class="custom-control-label top-2">
                                                        پرداخت آنلاین
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-7 p-0">
                                                <div class="custom-control custom-radio">
                                                    <input v-model="form.payment_type"
                                                           @change="calculateTotalPay"
                                                           type="radio"
                                                           id="wallet-pay"
                                                           name="payment-type"
                                                           class="custom-control-input"
                                                           value="w">
                                                    <label for="wallet-pay"
                                                           class="custom-control-label top-2 wallet-pay">
                                                        پرداخت با کیف پول
                                                        <div class="not-enough-balance">
                                                            <small
                                                                :class="needCharge() ? 'text-danger' : 'text-success'"
                                                                class="num-fa d-inline-block">
                                                                {{ `موجودی: ${wallet_credit.toLocaleString()} تومان` }}
                                                            </small>
                                                            <!--															<button v-if="needCharge()"
                                                                                              class="btn btn-sm btn-link"
                                                                                              data-toggle="modal"
                                                                                              data-target="#walletPaymentModal"
                                                                                              type="button">شارژ
                                                                                          </button>-->
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p class="pay-amount" style="display: none">
                                    مبلغ قابل پرداخت:
                                    <span class="num-fa">{{ (specialtyCost).toLocaleString() }}</span>
                                    تومان
                                </p>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="total-price">
                    <button :disabled="adFormProcessing || adImageLoader"
                            id="ad-submit-button"
                            class="btn btn-danger btn-sm"
                            @click.prevent="submit">
					<span v-if="adFormProcessing"
                          class="spinner-border spinner-border-sm"
                          role="status"
                          aria-hidden="true"></span>
                        <span v-else>ارسال آگهی</span>
                        <span class="sr-only">در حال بارگذاری</span>
                    </button>
                </div>
            </div>
        </form>

        <ads-bottom-buttons v-if="['tm', 'im'].includes($root.device())"
                            :create-ad-url="createAdUrl"
                            :except="['contact']"></ads-bottom-buttons>
    </div>

</template>

<script>
import AdsBottomButtons from '../../AdsBottomButtons';
import MyMoneyInput from '../../MyMoneyInput';
import DatePicker from 'vue-persian-datetime-picker';
import VueCropper from 'vue-cropperjs';
import 'cropperjs/dist/cropper.css';
import moment from 'moment-jalaali';
import MyMultiSelect from "../../myMultiSelect";

export default {
    props: [
        'user', 'upload-image-url', 'delete-image-url', 'submit-ad-url',
        'submit-temp-ad-url', 'for-edit', 'current-ad', 'categories',
        'states', 'all-tags', 'ads-cost', 'ads-cost-liftup', 'charge-wallets-url',
        'direct-pay-url', 'ads-bottom-buttons', 'create-ad-url',
    ],
    components: {
        MyMoneyInput, DatePicker, VueCropper,
        MyMultiSelect, AdsBottomButtons
    },
    data() {
        return {
            that: this,
            form: {
                title: '', price: '', price_type: 'p', can_answer_from: '', can_answer_to: '',
                publish_date: '', ad_expiration_date: '', category_id: '', brand_id: '', brand_name: '',
                product_id: '', product_name: '', cfields: [], city_id: '', district_id: '', guaranty: 1,
                genuineness: 'o', ad_type: 's', product_condition: 'n', exchange: 0, liftup: 0, special: 0,
                sell_reason: null, description: null, mobile: '', link: null, tags: [], payment_type: 'w',
                deleted_images: [],
            },

            alreadyLiftup: false,
            alreadySpecial: false,

            specialtyCost: 0,
            wallet_credit: 0,
            charge_amount: 0,
            chargePrices: [25000, 50000, 100000],

            categorySteps: [],
            subCategories: [],
            category_title_placeholder: '',
            category_description_placeholder: '',

            today: moment().format('jYYYY/jMM/jDD'),
            nextMonth: moment().add('months', 1).format('jYYYY/jMM/jDD'),
            aDayAfterPublishDate: '',
            aMonthAfterPublishDate: '',
            aQuarterAfterAnswerFrom: '',

            adFormProcessing: false,
            chargeFormProcessing: false,

            categoriesLoading: false,

            locationSteps: [],
            selectedLocation: '',

            // Categories Start
            cfields: [],
            products: [],
            selectedProduct: '',
            subCategoryName: '',
            brands: [],
            selectedSubCategoryId: '',
            categorySearch: '',
            // Categories End

            // Districts Start
            cities: [],
            districts: [],
            locationSearch: '',
            // Districts End

            // Images Start
            adImageSelected: false,
            adImageLoader: false,
            adImageLoader2: false,
            adImageDeleteLoader: [],
            adImages: [],
            refresherStatus: true,
            // Images End

            // Tags Start
            foundTags: [],
            selectedTags: [],
            // Tags End

            // Temp Start
            sending: false,
            tempTimeout: 0,
            // Temp End

            showTagsMultiSelect: false,
        }
    },
    methods: {
        needCharge() {
            if (this.form.payment_type == 'w') {
                let adsCost = 0;
                if (this.form.special == 1) {
                    adsCost = parseInt(this.adsCost.replace(/,/g, ''));
                }
                let adsCostLiftup = 0;
                if (this.form.liftup == 1) {
                    adsCostLiftup = parseInt(this.adsCostLiftup.replace(/,/g, ''));
                }

                let totalCost = adsCost + adsCostLiftup;
                return this.wallet_credit < totalCost;
            }

            return false;
        },
        separatePrice(e) {
            let price = e.target ? e.target.value.replace(/,/g, '') : e;
            if (price !== '') {
                price = parseInt(price);
                this.$refs.charge_amount.value = price.toLocaleString();
                this.charge_amount = price;
            }
        },
        // Category Start
        stepBackCategory(index) {
            this.categorySteps.splice(index, this.categorySteps.length);
            if (index == 0 || index == 1) {
                this.cfields = [];
                this.form.cfields = [];
                this.form.category_id = '';
                this.selectedProduct = '';
                this.form.brand_id = '';
                this.form.product_id = '';
            } else if (index == 2) {
                this.selectedProduct = '';
                this.form.brand_id = '';
                this.form.product_id = '';
            }
            this.categorySearch = '';
        },
        selectCategory(category) {
            this.subCategories = category.children;
            this.$set(this.categorySteps, 0, category.name);
            this.categorySearch = '';
            this.category_title_placeholder = category.title_placeholder;
            this.category_description_placeholder = category.description_placeholder;
        },
        selectSubCategory(subCategory) {
            this.categorySearch = '';
            if (subCategory.children) {
                this.subCategories = subCategory.children;
                this.$set(this.categorySteps, 0, subCategory.name);
            } else {
                let subCategoryId = subCategory.id;
                this.subCategoryName = subCategory.name;
                this.selectedProduct = subCategory.name;
                let thisD = this;
                thisD.cfields = subCategory.ad_cfields;
                thisD.form.cfields = [];
                thisD.form.category_id = subCategoryId;
                thisD.categoriesLoading = true;
                let getFrom = (this.user.is_seller ? '/seller' : '/user') + '/ads/get-all-brands/' + subCategoryId;
                axios.get(getFrom, {})
                    .then(function (response) {
                        thisD.brands = response.data;
                        if (thisD.brands.length == 0) {
                            $('#categoriesModal').modal('hide');
                            thisD.form.brand_id = '';
                            thisD.form.product_id = '';
                        } else {
                            thisD.$set(thisD.categorySteps, 1, subCategory.name);
                        }
                    })
                    .catch(function (error) {
                        thisD.$root.fireError(error);
                    })
                    .then(function () {
                        thisD.categoriesLoading = false;
                    });
            }
            this.category_title_placeholder = subCategory.title_placeholder;
            this.category_description_placeholder = subCategory.description_placeholder;
        },
        selectBrand(brand) {
            this.categorySearch = '';
            if (brand == 'other') {
                $('#categoriesModal').modal('hide');
                this.form.brand_id = 'other';
                this.form.product_id = '';
                this.selectedProduct = this.subCategoryName + ' سایر - Other';
            } else {
                let thisD = this;
                let brandId = brand.id;
                this.selectedProduct = this.subCategoryName + ' ' + brand.name + ' - ' + brand.name_en;
                thisD.categoriesLoading = true;
                thisD.form.brand_id = brandId;
                let getFrom = (this.user.is_seller ? '/seller' : '/user') + '/ads/get-all-products/' + brandId + '/' + thisD.form.category_id;
                axios.get(getFrom, {})
                    .then(function (response) {
                        thisD.products = response.data;
                        if (thisD.products.length == 0) {
                            $('#categoriesModal').modal('hide');
                        } else {
                            thisD.$set(thisD.categorySteps, 2, brand.name + '|' + brand.name_en);
                        }
                    })
                    .catch(function (error) {
                        thisD.$root.fireError(error);
                    })
                    .then(function () {
                        thisD.categoriesLoading = false;
                    });
            }
        },
        selectProduct(product) {
            this.form.product_id = product.id;
            $('#categoriesModal').modal('hide');
            this.categorySearch = '';
        },
        // Category End

        // Location Start
        stepBackLocation(index) {
            this.locationSearch = '';
            this.locationSteps.splice(index, this.locationSteps.length);
            if (index == 0 || index == 1) {
                this.selectedLocation = '';
                this.form.district_id = '';
            }
        },
        selectState(state) {
            this.locationSearch = '';
            this.cities = state.cities;
            this.$set(this.locationSteps, 0, state.name);
        },
        selectCity(city) {
            this.locationSearch = '';
            this.form.city_id = city.id;
            if (city.districts.length > 1) {
                this.selectedLocation = city.name;
                this.$set(this.locationSteps, 1, city.name);
                this.districts = city.districts;
            } else {
                let stateName = this.locationSteps[0];
                this.selectedLocation = stateName + ' - ' + city.name;
                this.form.district_id = city.districts[0].id;
                $('#locationsModal').modal('hide');
            }
        },
        selectDistrict(district) {
            this.locationSearch = '';
            this.selectedLocation += ' - ' + district.name;
            this.form.district_id = district.id;
            $('#locationsModal').modal('hide');
        },
        // Location End

        calculateTotalPay() {
            let adsCost = 0;
            if (this.form.special == 1 && this.alreadySpecial == false) {
                adsCost = parseInt(this.adsCost.replace(/,/g, ''));
            }
            let adsCostLiftup = 0;
            if (this.form.liftup == 1 && this.alreadyLiftup == false) {
                adsCostLiftup = parseInt(this.adsCostLiftup.replace(/,/g, ''));
            }

            if (this.form.payment_type == 'w') {
                this.specialtyCost = (adsCost + adsCostLiftup) - parseInt(this.wallet_credit);
                if (this.specialtyCost < 0) {
                    this.specialtyCost = 0;
                }
            } else if (this.form.payment_type == 'g') {
                this.specialtyCost = adsCost + adsCostLiftup;
            }
        },

        togglePrice(e) {
            this.calculateTotalPay();
            if (this.form.special == 1) {
                $('.ad-payment-type').slideDown();
            } else if (this.form.liftup != 1) {
                $('.ad-payment-type').slideUp();
            }
        },
        togglePriceLiftup(e) {
            this.calculateTotalPay();
            if (this.form.liftup == 1) {
                $('.ad-payment-type').slideDown();
            } else if (this.form.special != 1) {
                $('.ad-payment-type').slideUp();
            }
        },
        // Cfield Start
        fillCfield(e, cfieldId) {
            let copy = Object.assign({}, this.form.cfields);
            copy[cfieldId] = e.target != undefined ? e.target.value : e;
            this.form.cfields = copy;
        },
        // Cfield End
        // Tags Start
        filterTags(e) {
            let searchedTag = e.target != undefined ? e.target.value : e;
            let filteredTags = [];

            if (searchedTag.trim() !== '') {
                filteredTags = this.allTags.filter((tag) => new RegExp('^' + searchedTag, 'i').test(tag.name));
            }

            this.foundTags = filteredTags;
        },
        addTag(tag) {
            if (this.form.tags.indexOf(tag.id) === -1) {
                this.form.tags.push(tag.id);
                this.selectedTags.push(tag);
            }
        },
        removeTag(tag) {
            this.form.tags.splice(this.form.tags.indexOf(tag.id), 1);
            this.selectedTags.splice(this.selectedTags.indexOf(tag), 1);
        },
        // Tags End
        // Images Start
        previewImage(event) {
            let thisPreview = this;
            let image = event.target;
            if (image.files && image.files[0]) {
                if (image.files[0].size > 1024000) {
                    thisPreview.$root.toastr.error('حجم تصویر نباید بیش از 1 مگابایت باشد.');
                } else if (
                    image.files[0].type != 'image/png' &&
                    image.files[0].type != 'image/x-png' &&
                    image.files[0].type != 'image/jpeg' &&
                    image.files[0].type != 'image/jpg' &&
                    image.files[0].type != 'image/webp'
                ) {
                    thisPreview.$root.toastr.error('لطفا تصاویری با پسوند jpg, png و یا webp انتخاب نمائید.');
                } else {
                    $('#uploadModal').modal('show');
                    thisPreview.adImageSelected = true;
                    let reader = new FileReader();
                    reader.onload = e => {
                        thisPreview.$refs.cropper.replace(e.target.result);
                    };

                    reader.readAsDataURL(image.files[0]);
                }
            }
        },
        uploadImage() {
            let thisPreview = this;
            if (thisPreview.$refs.cropper !== undefined) {
                thisPreview.adImageLoader = true;
                let currentAd = thisPreview.currentAd;
                let correctAdId = currentAd.parent_id != null ? currentAd.parent_id : currentAd.id;

                $('#uploadModal').modal('hide');

                let output = thisPreview.$refs.cropper.getCroppedCanvas().toDataURL();
                axios.post(this.uploadImageUrl, {ad: correctAdId, image: output})
                    .then(function (response) {
                        let image = {
                            id: response.data.imageId,
                            index: response.data.imageId,
                            webp: {small: output},
                        };
                        thisPreview.adImages.push(image);
                    })
                    .catch(function (error) {
                        if (error.response) {
                            thisPreview.$root.fireError(error);
                        }
                        $('#uploadModal').modal('show');
                    })
                    .then(function (response) {
                        thisPreview.adImageLoader = false;
                    });
            } else {
                thisPreview.$root.toastr.error('تصویری انتخاب نشده است!');
            }
        },
        removeImage(adImage, adIndex) {
            let thisPreview = this;
            thisPreview.$swal({
                type: 'question',
                title: 'حذف تصویر آگهی',
                text: 'از حذف تصویر اطمینان دارید؟',
                showCancelButton: true,
                cancelButtonText: 'ببند!',
                confirmButtonColor: '#e3342f',
                confirmButtonText: '<i class="it it-trash-bin"></i> حذف کن',
                customClass: 'itb-swal',
            }).then((result) => {
                if (result.value) {
                    this.adImageDeleteLoader.push(adImage.id);
                    let requestTo = thisPreview.deleteImageUrl + '/' + adImage.id + '?';

                    // If the image to be deleted is the permanent or temporary one
                    let permanentImage = thisPreview.currentAd.images.some(function (adImageIn) {
                        return adImageIn.id === adImage.id;
                    });
                    if (permanentImage) {
                        thisPreview.form.deleted_images.push(adImage.id);
                    } else {
                        requestTo += 'delete_temp_image=true';
                        axios.delete(requestTo, {})
                            .then(function (response) {
                            })
                            .catch(function (error) {
                                thisPreview.$root.fireError(error);
                            });
                    }

                    thisPreview.adImageDeleteLoader.splice(adIndex, 1);
                    thisPreview.adImages.splice(adIndex, 1);
                    thisPreview.refresherStatus = false;
                    setTimeout(function () {
                        thisPreview.refresherStatus = true;
                    });
                }
            });
        },
        setToastOptions() {
            this.$root.toastr.options = {
                positionClass: 'toast-top-center',
                timeOut: 10000,
                preventDuplicates: true,
            };
        },
        // Images End
        preSubmit() {
            let formData = this.form;
            let obj = Object.assign({}, formData);

            obj._method = 'put';

            if (obj.ad_type == 's' && obj.exchange == 1) {
                obj.ad_type = 'e';
            }

            if (obj.publish_date != '') {
                obj.publish_date = moment(obj.publish_date, 'jYYYY-jMM-jDD').format('YYYY-MM-DD HH:mm:ss');
            }

            if (obj.ad_expiration_date) {
                obj.ad_expiration_date = moment(obj.ad_expiration_date, 'jYYYY-jMM-jDD').format('YYYY-MM-DD HH:mm:ss');
            }

            /*if(this.alreadyLiftup == false) {
              obj.liftup = 0;
            }

            if(this.alreadySpecial == false) {
              obj.special = 0;
            }*/

            formData = obj;

            return formData;
        },
        submit() {
            let self = this;
            let formData = this.preSubmit();

            this.setToastOptions();
            this.adFormProcessing = true;
            axios.post(this.submitAdUrl, formData)
                .then(function (response) {
                    self.form.deleted_images = [];
                    self.$root.toastr.success(response.data.message);
                    if (response.data.goto) {
                        location.href = response.data.goto;
                    }
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                    if (Object.keys(error.response.data.errors).length == 1 && self.needCharge()) {
                        $('#walletPaymentModal').modal('show');
                    }
                })
                .then(function () {
                    self.adFormProcessing = false;
                });
        },
        chargeWallet() {
            let self = this;
            let formData = this.preSubmit();
            let userData = this.user;
            self.chargeFormProcessing = true;
            axios.post(this.chargeWalletsUrl, {
                charge_amount: this.charge_amount,
                form_data: formData,
                user_data: userData
            })
                .then(function (response) {
                    self.$root.toastr.success(response.data.message);
                    location.href = response.data.goto ?? location.href;
                })
                .catch(function (error) {
                    self.$root.fireError(error);
                })
                .then(function () {
                    self.chargeFormProcessing = false;
                });
        },
        getQueryString() {
            let uri = window.location.href.split('?');
            let getVars = {};
            if (uri.length == 2) {
                let vars = uri[1].split('&');
                let tmp = '';
                vars.forEach(function (v) {
                    tmp = v.split('=');
                    if (tmp.length == 2)
                        getVars[tmp[0]] = tmp[1];
                });
            }

            return getVars;
        }
    },
    watch: {
        form: {
            handler(data) {
                if (data.publish_date !== '') {
                    this.aDayAfterPublishDate = moment(data.publish_date, 'jYYYY/jMM/jDD').add('days', 1).format('jYYYY/jMM/jDD');
                    this.aMonthAfterPublishDate = moment(data.publish_date, 'jYYYY/jMM/jDD').add('days', 30).format('jYYYY/jMM/jDD');
                }
                if (data.can_answer_from !== '') {
                    this.aQuarterAfterAnswerFrom = moment(this.today + ' ' + data.can_answer_from).add('minutes', 15).format('HH:mm');
                }

                let adsCost = 0;
                if (this.form.special == 1) {
                    adsCost = parseInt(this.adsCost.replace(/,/g, ''));
                }
                let adsCostLiftup = 0;
                if (this.form.liftup == 1) {
                    adsCostLiftup = parseInt(this.adsCostLiftup.replace(/,/g, ''));
                }
            },
            deep: true
        }
    },
    mounted() {
        $('.pre-mounted').removeClass('pre-mounted');
        let urlParams = this.getQueryString();
        if (urlParams.message) {
            this.$root.toastr.success(urlParams.message);
        }
        this.form.mobile = this.user.mobile;
        this.wallet_credit = this.user.wallet_credit;
        let self = this;
        $('#uploadModal').on('hidden.bs.modal', this.hideImage).on('hide.bs.modal', function () {
            if (self.cropping) return false;
        });
        if (Object.keys(this.currentAd).length !== 0) {
            this.category_title_placeholder = this.currentAd.category_title_placeholder;
            this.category_description_placeholder = this.currentAd.category_description_placeholder;

            this.form.title = this.currentAd.title ? this.currentAd.title : '';
            this.form.category_id = this.currentAd.category_id;
            if (this.currentAd.old_cfields) {
                this.cfields = this.currentAd.old_cfields;
                let copy = Object.assign({}, []);
                for (let oc = 0; oc < this.currentAd.old_cfields.length; oc++) {
                    let oldCfield = this.currentAd.old_cfields[oc];
                    if (oldCfield.value && oldCfield.value != null && oldCfield.value != '') {
                        copy[oldCfield.id] = oldCfield.value;
                    }
                }
                this.form.cfields = copy;
            }
            this.form.product_id = this.currentAd.product_id;
            this.form.product_name = this.currentAd.product_name;
            this.selectedProduct = '';
            if (this.currentAd.category_name) {
                this.selectedProduct = this.currentAd.category_name;
            }
            if (this.currentAd.brand_name == 'other') {
                this.selectedProduct += ' سایر - Other';
            } else {
                this.selectedProduct += ' ' + this.currentAd.brand_name;
            }
            this.form.brand_id = this.currentAd.brand_id;
            this.form.brand_name = this.currentAd.brand_name;
            this.selectedLocation = this.currentAd.district_name;
            this.form.city_id = this.currentAd.city_id;
            this.form.district_id = this.currentAd.district_id;
            this.form.description = this.currentAd.description;
            this.form.genuineness = this.currentAd.genuineness;
            this.form.guaranty = this.currentAd.guaranty;
            this.form.product_condition = this.currentAd.product_condition;
            // Ad Type
            if (this.currentAd.ad_type == 'e') {
                this.form.ad_type = 's';
                this.form.exchange = 1;
            } else {
                this.form.ad_type = this.currentAd.ad_type;
            }
            this.form.sell_reason = this.currentAd.sell_reason;
            this.form.price_type = this.currentAd.price_type;
            this.form.price = this.currentAd.price ? this.currentAd.price.toString() : '';
            this.form.mobile = this.currentAd.mobile;
            this.form.can_answer_from = this.currentAd.can_answer_from;
            this.form.can_answer_to = this.currentAd.can_answer_to;
            this.form.link = this.currentAd.link;
            // Tags
            if (this.currentAd.tags) {
                for (let [key, tag] of Object.entries(this.currentAd.tags)) {
                    this.form.tags.push(tag.id);
                    this.selectedTags.push(tag);
                }
            }
            this.showTagsMultiSelect = true;
            // Images
            if (this.currentAd.images) {
                this.adImages = this.currentAd.images;
            }

            this.form.liftup = this.currentAd.liftup;
            this.form.special = this.currentAd.special;
            this.form.payment_type = this.currentAd.payment_type;

            if (this.form.liftup == 1) {
                this.alreadyLiftup = true;
            }

            if (this.form.special == 1) {
                this.alreadySpecial = true;
            }
        }
    },
    computed: {
        filteredCategories() {
            return this.categories.filter(category => {
                return category.name.toLowerCase().indexOf(this.categorySearch.toLowerCase()) > -1
            })
        },
        filteredSubCategories() {
            return this.subCategories.filter(subCategory => {
                return subCategory.name.toLowerCase().indexOf(this.categorySearch.toLowerCase()) > -1
            })
        },
        filteredBrands() {
            return this.brands.filter(brand => {
                return brand.name.toLowerCase().indexOf(this.categorySearch.toLowerCase()) > -1 ||
                    brand.name_en.toLowerCase().indexOf(this.categorySearch.toLowerCase()) > -1
            })
        },
        filteredProducts() {
            return this.products.filter(product => {
                return product.name.toLowerCase().indexOf(this.categorySearch.toLowerCase()) > -1
            })
        },
        filteredStates() {
            return this.states.filter(state => {
                return state.name.toLowerCase().indexOf(this.locationSearch.toLowerCase()) > -1
            })
        },
        filteredCities() {
            return this.cities.filter(city => {
                return city.name.toLowerCase().indexOf(this.locationSearch.toLowerCase()) > -1
            })
        },
        filteredDistricts() {
            return this.districts.filter(district => {
                return district.name.toLowerCase().indexOf(this.locationSearch.toLowerCase()) > -1
            })
        },
    }
}
</script>
