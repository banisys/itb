<template>
    <div>
        <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>

        <template v-if="show">
            <div v-if="!isNew" class="table-secondary p-3 mb-3 rounded it-takhfif-container">
                <div class="form-row">
                    <div v-if="itTakhfifService.remain === false"
                         class="it-takhfif-expire-days shadow bg-warning">
                        شروع نشده
                    </div>
                    <div v-else-if="itTakhfifService.remain >= 0"
                         :class="['it-takhfif-expire-days', 'shadow', actives[itTakhfifService.active]['background']]">
                        {{ itTakhfifService.remain }} روز مانده
                    </div>
                    <div v-else
                         :class="['it-takhfif-expire-days', 'shadow', actives[itTakhfifService.active]['background']]">
                        {{ Math.abs(itTakhfifService.remain) }} روز گذشته
                    </div>

                    <!-- store_name & website -->
                    <div class="form-group col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                        <label><strong>فروشگاه</strong></label>
                        <div class="input-group">
                            <input class="form-control" disabled :value="itTakhfifService.user.seller.store_name">
                            <div class="input-group-append">
                                <a v-if="itTakhfifService.user.seller.website"
                                   :href="itTakhfifService.user.seller.website" rel="nofollow noopener noreferrer"
                                   target="_blank"
                                   class="btn btn-primary">
                                    <i class="fa fa-external-link"></i>
                                </a>
                                <button v-else disabled class="btn btn-secondary" title="وب سایت ندارد">
                                    <i class="fa fa-external-link"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                        <label><strong>تعداد بنر</strong></label>
                        <input type="text" disabled class="form-control" :value="itTakhfifService.banners_count"/>
                    </div>
                </div>
            </div>

            <my-tabs :tabs="tabs" @on-tab-click="onTabClick">
                <template slot="details">
                    <div>
                        <button class="btn btn-primary" @click.prevent="save('apply')" :disabled="$root.loading">
                            <i class="fa fa-save"></i> ذخیره
                        </button>
                        <button class="btn btn-info ml-1" @click.prevent="save('save-close')" :disabled="$root.loading">
                            <i class="fa fa-save"></i> ذخیره و بستن
                        </button>
                        <button class="btn btn-warning ml-1" @click.prevent="save('save-new')"
                                :disabled="$root.loading">
                            <i class="fa fa-save"></i> ذخیره و جدید
                        </button>
                        <a :href="$root.siteUrl + 'admin/it-takhfif-services'" class="btn btn-danger ml-1">
                            <i class="fa fa-close"></i> انصراف
                        </a>
                        <hr/>
                    </div>

                    <div class="form-row">
                        <!-- user_id -->
                        <template v-if="!itTakhfifService.id">
                            <div
                                class="form-group col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                                <label><strong>فروشگاه <span class="text-danger">*</span></strong></label>
                                <modal-select-seller :user="user"
                                                     @change="onSellerSelect"
                                                     :css-class="(errors['user_id'] ? 'is-invalid' : '')">
                                </modal-select-seller>
                                <span v-if="errors['user_id']" class="text-danger">{{ errors['user_id'][0] }}</span>
                            </div>
                            <div
                                class="form-group col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12"></div>
                        </template>

                        <!-- type -->
                        <div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                            <label for="type"><strong>نوع قرارداد <span class="text-danger">*</span></strong></label>
                            <select id="type" class="form-control" v-model="itTakhfifService.type">
                                <option></option>
                                <option value="new">جدید</option>
                                <option value="renew">تمدیدی</option>
                            </select>
                            <span v-if="errors['type']" class="text-danger">{{ errors['type'][0] }}</span>
                        </div>

                        <!-- duration -->
                        <div class="form-group col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12">
                            <label for="duration"><strong>مدت قرارداد (روز)</strong></label>
                            <input id="duration" class="form-control" disabled v-model="itTakhfifService.duration"/>
                        </div>

                        <!-- amount -->
                        <div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                            <label><strong>مبلغ قرارداد (تومان) <span class="text-danger">*</span></strong></label>
                            <my-money-input id="amount" name="amount" class="form-control" @change="onChangeAmount"
                                            :value="itTakhfifService.amount.toString()"></my-money-input>
                            <span v-if="errors['amount']" class="text-danger">{{ errors['amount'][0] }}</span>
                        </div>
                    </div>
                        <div class="form-row" style="background: lightgrey;border: 1px solid lightgrey;border-radius: 5px">
                          <div  class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 p-2">
                            <date-start-end @change="onChangeDateStartEnd"
                                start_title="start_at"
                                end_title="end_at"
                                :start_at="itTakhfifService.start_at_fa"
                                :end_at="itTakhfifService.end_at_fa"
                                :days="itTakhfifService.duration.toString()"
                            ></date-start-end>
                          </div>
                          <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 p-2">
                            <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12">
                              <label><strong>تاریخ عقد قرارداد</strong></label>
                              <date-picker
                                  v-model="itTakhfifService.service_date"
                                  type="datetime"
                                  input-class="form-control en text-center"
                              >
                              </date-picker>
                            </div>
                          </div>
                        </div>
                      <div v-if="itTakhfifService.id" class="form-row">
                        <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 p-2">
                          <label><strong>وضعیت قرارداد</strong></label>
                          <div class="itb-radio-1">
                            <div v-for="s in statuses">
                              <input
                                  v-model="itTakhfifService.status"
                                  :id="s.key"
                                  type="radio"
                                  name="status"
                                  :value="s.value"
                                  :checked="itTakhfifService.status === s.value"
                              >
                              <label :for="s.key" :class="s.color">{{s.name}}</label>
                            </div>
                          </div>
                        </div>
                        <div v-if="itTakhfifService.status !== 'a'" class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 p-2">
                          <div class="form-group row m-0">
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12 pr-0">
                              <label for="end_at">تاریخ <strong>{{statuses[itTakhfifService.status].short_name}}</strong> </label>
                              <date-picker
                                  v-model="itTakhfifService.terminated_date"
                                  type="datetime"
                                  input-class="form-control en text-center"
                              >
                              </date-picker>
                            </div>
                            <div v-if="causes.length"  class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                              <label for="terminate_cause_id">علت <strong>{{statuses[itTakhfifService.status].short_name}}</strong> </label>
                              <select id="terminate_cause_id"  class="form-control" v-model="itTakhfifService.terminate_cause_id" >
                                <option v-for="cause in causes" :value="cause.id"> {{cause.title}}</option>
                              </select>
                            </div>
                            <div v-if="itTakhfifService.status !== 'a'" class="col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                              <label for="end_at">مبلغ <strong>{{statuses[itTakhfifService.status].short_name}}</strong> </label>
                              <input id="return_amount" class="form-control" v-model="itTakhfifService.return_amount"/>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div v-if="itTakhfifService.id" class="form-row">
                        <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 p-2">
                          <label><strong>محاسبه در عملکرد کارشناس فروش</strong></label>
                          <div class="itb-radio-1">
                            <div v-for="c in calculate_statuses">
                              <input v-model="itTakhfifService.is_deduction_sales_expert"
                                     :id="c.key"
                                     type="radio"
                                     name="is_deduction_sales_expert"
                                     :value="c.value"
                                     :checked="itTakhfifService.is_deduction_sales_expert === c.value"
                              >
                              <label :for="c.key" :class="c.color">{{c.name}}</label>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="form-row">
                        <label class="d-block w-100"><strong>توضیحات</strong></label>
                        <div class="col-xl-6 col-lg-12 col-md-12 col-sm-12 col-12 ">
                      <textarea
                          rows="5"
                          style="resize: none;background: #f3f3f3"
                          class="form-control bg-gray-1"
                          placeholder="توضیحات تکمیلی قرارداد"
                          v-model="itTakhfifService.comment"
                      ></textarea>
                        </div>
                      </div>
                </template>
                <template slot="banners">
                    <template v-if="isNew">
                        <div class="alert alert-info">لطفا ابتدا قرارداد را ذخیره کنید!</div>
                    </template>
                    <template v-else>

                        <div v-if="$root.can('create', bannersModel, user)">
                            <button class="btn btn-primary" @click.prevent="createBanner" :disabled="$root.loading">
                                <i class="fa fa-plus"></i> ایجاد بنر جدید
                            </button>
                            <a :href="$root.siteUrl + 'admin/it-takhfif-services'" class="btn btn-danger ml-1">
                                <i class="fa fa-close"></i> انصراف
                            </a>
                        </div>


                        <my-list
                            :use-state="false"
                            :load-on-start="false"
                            :api-token="apiToken"
                            :model="bannersModel"
                            :api-url="bannersApiUrl"
                            :fields="bannersFields"
                            :user="user"
                            :append-params="bannersAppendParams"
                            :default-custom-actions="[]"
                            table-class="table-responsive table-hover table-sm table-it-takhfif-banners"
                            :filters="bannersFilters"
                            detail-row-component="it-takhfif-banner-detail-row"
                            :show-params-bar="false"
                            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

                            <template slot="image" slot-scope="props">
                                <div @click.prevent="editBanner(props.rowData, props.rowIndex)">
                                    <template v-if="props.rowData.image">
                                        <div class="it-takhfif-banner-image-im"
                                             :style="'background-image: url('+props.rowData.image.url['jpg']['im']+')'"></div>
                                    </template>
                                    <template v-else>
                                        <div class="it-takhfif-banner-image-im"></div>
                                    </template>
                                </div>
                            </template>

                            <template slot="title" slot-scope="props">
                                <a v-if="$root.can('update', bannersModel, user)"
                                   href="#" @click.prevent="editBanner(props.rowData, props.rowIndex)">
                                    {{ props.rowData.title }}
                                </a>
                                <template v-else>{{ props.rowData.title }}</template>
                            </template>

                            <template slot="assign" slot-scope="props">
                                <a v-for="category in props.rowData.categories"
                                   :href="category.link" target="_blank">
                                    <span class="btn btn-sm btn-secondary m-1">
                                        {{ category.name }}
                                    </span>
                                </a>
                                <span v-for="page in props.rowData.pages" class="m-1">
                                    {{ page.name }}
                                </span>
                            </template>

                            <template slot="start_at_fa" slot-scope="props">
                <span :title="props.rowData.start_at_fa.substr(11, 8)">
                    {{ props.rowData.start_at_fa.substr(0, 10) }}
                </span>
                            </template>

                            <template slot="end_at_fa" slot-scope="props">
                <span :title="props.rowData.end_at_fa.substr(11, 8)">
                    {{ props.rowData.end_at_fa.substr(0, 10) }}
                </span>
                            </template>

                            <template slot="in_stock" slot-scope="props">
                                <span :class="['badge', 'badge-sm', in_stocks[props.rowData.in_stock]['color']]">
                                    <i :class="['fa', in_stocks[props.rowData.in_stock]['icon']]"></i>
                                    {{ in_stocks[props.rowData.in_stock]['title'] }}
                                </span>
                            </template>

                            <template slot="active" slot-scope="props">
                    <span :class="actives[props.rowData.active]['color']"
                          :title="actives[props.rowData.active]['title']">
                            <i :class="['fa', actives[props.rowData.active]['icon']]"></i>
                        <template v-if="props.rowData.remain === false">
                            شروع نشده
                        </template>
                        <template v-else-if="props.rowData.remain >= 0">
                            {{ props.rowData.remain }} روز مانده
                        </template>
                        <template v-else>
                            {{ Math.abs(props.rowData.remain) }} روز گذشته
                        </template>
                    </span>
                            </template>

                            <template slot="custom-actions" slot-scope="props">
                              <button v-if="$root.can('update', bannersModel, user) && $root.can('create', bannersModel, user)" class="btn btn-sm btn-dark"
                                      title="کپی از بنر"
                                      @click.prevent="duplicateBanner(props.rowData, props.rowIndex)">
                                <i class="fa fa-clone text-primary"></i>
                              </button>
                                <button v-if="$root.can('update', bannersModel, user)" class="btn btn-sm btn-dark"
                                        title="ویرایش بنر"
                                        @click.prevent="editBanner(props.rowData, props.rowIndex)">
                                    <i class="fa fa-pencil text-success"></i>
                                </button>
                                <button v-if="$root.can('delete', bannersModel, user)" class="btn btn-sm btn-dark"
                                        title="حذف بنر"
                                        @click.prevent="destroyBanner(props.rowData, props.rowIndex)">
                                    <i class="fa fa-trash text-danger"></i>
                                </button>
                            </template>

                        </my-list>
                    </template>

                </template>
            </my-tabs>

            <!-- bannerModal -->
            <modal
                id="admin-it-takhfif-banner-form-modal"
                :title="bannerFormTitle"
                z-index="1060"
                css-class="shadow"
                body-class="it-takhfif-container"
                size="modal-lg"
                position="modal-dialog-top"
                @confirm="saveBanner"
                @show="fetchBanner"
                confirm-button-icon="fa-save"
                confirm-button-label="ذخیره"
            >
                <template v-if="bannerShow">
                    <template v-if="itTakhfifBanner.id">
                        <div class="it-takhfif-expire-days shadow bg-warning" v-if="itTakhfifBanner.remain === false">
                            شروع نشده
                        </div>
                        <div
                            :class="['it-takhfif-expire-days', 'shadow', actives[itTakhfifBanner.active]['background']]"
                            v-else-if="itTakhfifBanner.remain >= 0">
                            {{ itTakhfifBanner.remain }} روز مانده
                        </div>
                        <div
                            :class="['it-takhfif-expire-days', 'shadow', actives[itTakhfifBanner.active]['background']]"
                            v-else>
                            {{ Math.abs(itTakhfifBanner.remain) }} روز گذشته
                        </div>
                    </template>

                    <my-tabs
                        :tabs="[{name: 'banner-details', label: 'جزئیات', active: true}, {name: 'banner-assign', label: 'تخصیص'}]">
                        <template slot="banner-details">
                            <div class="form-row it-takhfif-container">
                                <!-- title -->
                                <div class="form-group col-8">
                                    <label for="title"><strong>عنوان</strong></label>
                                    <input id="title" class="form-control" v-model="itTakhfifBanner.title"/>
                                    <span v-if="errors['title']" class="text-danger">{{ errors['title'][0] }}</span>
                                </div>

                                <!-- in_stock -->
                                <div class="form-group col-2">
                                    <label><strong>موجود</strong></label>
                                    <div class="itb-radio-1">
                                        <div>
                                            <input id="status-e" type="radio" name="status" value="1" v-model="itTakhfifBanner.in_stock">
                                            <label for="status-e">بلی</label>
                                        </div>
                                        <div>
                                            <input id="status-d" type="radio" name="status" value="0" v-model="itTakhfifBanner.in_stock">
                                            <label for="status-d" class="radio-red">خیر</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- duration -->
                                <div class="form-group col-2">
                                    <label for="banner-duration"><strong>مدت نمایش (روز)</strong></label>
                                    <input id="banner-duration" class="form-control" disabled
                                           v-model="itTakhfifBanner.duration"/>
                                </div>


                                <!-- start_at & end_at -->
                                <div class="form-group col-12">
                                    <date-start-end @change="onChangeBannerDateStartEnd"
                                      :start_at="itTakhfifBanner.start_at_fa"
                                      :end_at="itTakhfifBanner.end_at_fa"
                                      :days="itTakhfifBanner.duration.toString()"
                                      start_title="start_at"
                                      end_title="end_at"
                                    ></date-start-end>
                                    <span v-if="errors['start_at_fa']" class="text-danger">
                                        {{ errors['start_at_fa'][0] }}</span>
                                    <span v-if="errors['end_at_fa']" class="text-danger">
                                        {{ errors['end_at_fa'][0] }}</span>
                                </div>

                                <!-- image -->
                                <div class="form-group col-6">
                                    <my-image-input id="image" css-class="it-takhfif-banner-image-tm"
                                                    v-model="itTakhfifBanner.image"></my-image-input>
                                    <span v-if="errors['image']"
                                          class="text-danger">{{ errors['image'][0] }}</span>
                                </div>

                                <div class="col-6">
                                    <!-- price -->
                                    <div class="form-group">
                                        <label><strong>قیمت اصلی (تومان) <span
                                            class="text-danger">*</span></strong></label>
                                        <my-money-input id="price" name="price" class="form-control" @change="onChangePrice"
                                                        :value="itTakhfifBanner.price.toString()"></my-money-input>
                                        <span v-if="errors['price']" class="text-danger">{{ errors['price'][0] }}</span>
                                    </div>
                                    <!-- price_with_discount -->
                                    <div class="form-group">
                                        <label><strong>قیمت با تخفیف (تومان) <span
                                            class="text-danger">*</span></strong></label>
                                        <my-money-input id="price_with_discount" name="price_with_discount"
                                                        class="form-control"
                                                        @change="onChangePriceWithDiscount"
                                                        :value="itTakhfifBanner.price_with_discount.toString()"></my-money-input>
                                        <span v-if="errors['price_with_discount']"
                                              class="text-danger">{{ errors['price_with_discount'][0] }}</span>
                                    </div>
                                </div>

                                <!-- link_owner -->
                                <div class="form-group col-12">
                                    <label for="link_owner"><strong>لینک فروشگاه <span
                                        class="text-danger">*</span></strong></label>
                                    <div class="input-group">
                                        <input id="link_owner" class="form-control en" v-model="itTakhfifBanner.link_owner" />
                                        <div class="input-group-append">
                                            <a rel="nofollow noopener noreferrer" target="_blank"
                                               class="btn btn-primary"
                                               :href="itTakhfifBanner.link_owner ? itTakhfifBanner.link_owner : '#'">
                                                <i class="fa fa-external-link"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <span v-if="errors['link_owner']" class="text-danger">{{ errors['link_owner'][0] }}</span>
                                </div>

                                <!-- link_image -->
                                <div class="form-group col-12">
                                    <label for="link_image"><strong>لینک تصویر <span
                                        class="text-danger">*</span></strong></label>
                                    <div class="input-group">
                                        <input id="link_image" class="form-control en" v-model="itTakhfifBanner.link_image" />
                                        <div class="input-group-append">
                                            <a rel="nofollow noopener noreferrer" target="_blank"
                                               class="btn btn-primary"
                                               :href="itTakhfifBanner.link_image ? itTakhfifBanner.link_image : '#'">
                                                <i class="fa fa-external-link"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <span v-if="errors['link_image']" class="text-danger">{{ errors['link_image'][0] }}</span>
                                </div>

                                <!-- link_title -->
                                <div class="form-group col-12">
                                    <label for="link_title"><strong>لینک عنوان <span
                                        class="text-danger">*</span></strong></label>
                                    <div class="input-group">
                                        <input id="link_title" class="form-control en" v-model="itTakhfifBanner.link_title" />
                                        <div class="input-group-append">
                                            <a rel="nofollow noopener noreferrer" target="_blank"
                                               class="btn btn-primary"
                                               :href="itTakhfifBanner.link_title ? itTakhfifBanner.link_title : '#'">
                                                <i class="fa fa-external-link"></i>
                                            </a>
                                        </div>
                                    </div>

                                    <span v-if="errors['link_title']" class="text-danger">{{ errors['link_title'][0] }}</span>
                                </div>

                            </div>
                        </template>
                        <template slot="banner-assign">
                            <div class="form-row">
                                <!-- categories -->
                                <div class="form-group col-12">
                                    <label><strong>کتگوری ها</strong></label>
                                    <multi-selector id="categories" :data-source="categories"
                                                    v-model="itTakhfifBanner.assigned_categories"></multi-selector>
                                </div>

                                <!-- pages -->
                                <div class="form-group col-12">
                                    <label><strong>صفحات</strong></label>
                                    <multi-selector id="pages" :data-source="pages"
                                                    v-model="itTakhfifBanner.assigned_pages"></multi-selector>
                                </div>
                            </div>
                        </template>
                    </my-tabs>
                </template>
            </modal>
            <!-- bannerModal -->
        </template>
    </div>
</template>

<script>
import ModalSelectSeller from "./../sellers/ModalSelectSeller";
import DateStartEnd from "../../DateStartEnd";
import MyMoneyInput from "../../MyMoneyInput";
import MyTabs from "../../MyTabs";
import Modal from "../../Modal";
import MultiSelector from "../../MultiSelector";
import MyImageInput from "../../MyImageInput";

export default {
    name: 'admin-it-takhfif-services-form',
    components: {
        MyImageInput,
        MultiSelector,
        ModalSelectSeller,
        datePicker: () => import('vue-persian-datetime-picker'),
        DateStartEnd,
        MyMoneyInput,
        MyTabs,
        Modal,
    },

    data: function () {
        let self = this;

        return {
            calculate_statuses: {
              0: {name: 'بلی', color: 'radio-green', value: '1',key: 'is_deduction_sales_expert-1'},
              1: {name: 'خیر', color: 'radio-red', value: '0',key: 'is_deduction_sales_expert-0'},
            },
            statuses: {
              a: {name: 'تایید شده',short_name: 'تایید', color: 'radio-green', value: 'a',key: 'status-a'},
              t: {name: 'فسخ شده',short_name: 'فسخ', color: '', value: 't',key: 'status-t'},
            },
            show: false,
            bannerShow: false,
            errors: [],
            filename: '',
            bannersModel: 'ItTakhfifBanner',
            bannerFormTitle: '',
            actives: {
                '1': {color: 'text-success', title: 'فعال', icon: 'fa-check-circle', background: 'bg-success'},
                '0': {color: 'text-danger', title: 'غیرفعال', icon: 'fa-times-circle', background: 'bg-danger'},
            },
            in_stocks: {
                '1': {color: 'badge-success', title: 'موجود', icon: 'fa-check-circle', background: 'bg-success'},
                '0': {color: 'badge-danger', title: 'ناموجود', icon: 'fa-times-circle', background: 'bg-danger'},
            },
            tabs: [
                {name: 'details', label: 'جزئیات', active: true},
                {name: 'banners', label: 'بنرها'},
            ],
            itTakhfifService: {
                id: '',
                user_id: '',
                start_at: '',
                start_at_fa: '',
                end_at: '',
                end_at_fa: '',
                type: 'new',
                amount: 0,
                active: 0,
                duration: 0,
                banners_count: 0,
                remain: null,
                user: {
                    seller: {}
                },
                service_date: '',
                terminated_date: '',
                return_amount: '',
                is_deduction_sales_expert: false,
                comment: '',
                terminate_cause_id: ''
            },
            itTakhfifBanner: self.resetItTakhfifBanner(),
            bannersFields: [
                {
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:image',
                    title: 'تصویر',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: '__slot:title',
                    title: 'عنوان',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-left nowrap',
                },
                {
                    name: '__slot:assign',
                    title: 'صفحه / کتگوری',
                    titleClass: 'text-left',
                    dataClass: 'text-left',
                },
                {
                    name: '__slot:start_at_fa',
                    sortField: 'start_at',
                    title: 'تاریخ شروع',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap en',
                },
                {
                    name: '__slot:end_at_fa',
                    sortField: 'end_at',
                    title: 'تاریخ پایان',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap en',
                },
                {
                    name: 'duration',
                    title: 'مدت (روز)',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap en',
                    callback(val) {
                        return val.toLocaleString();
                    }
                },
                {
                    name: '__slot:in_stock',
                    sortField: 'in_stock',
                    title: 'موجود',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: '__slot:active',
                    sortField: 'active',
                    title: 'وضعیت',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-left',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: 'id',
                    title: 'شناسه',
                    sortField: 'id',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '80px',
                },
            ],
            bannersAppendParams: {'it_takhfif_service_id': self.itTakhfifServiceId},
            bannersFilters: [],
        };
    },
    props: {
        user: {
            type: Object,
            required: true,
        },
        itTakhfifServiceId: {
            type: String,
            default() {
                return '';
            }
        },
        categories: {
            type: Array,
            default() {
                return [];
            }
        },
        pages: {
            type: Array,
            default() {
                return [];
            }
        },
        causes: {
          type: Array,
          default() {
            return [];
          }
        }
    },
    computed: {
        isNew() {
            return !this.itTakhfifServiceId;
        },
        apiUrl() {
            return this.$root.siteUrl + 'api/admin/it-takhfif-services';
        },
        bannersApiUrl() {
            return this.$root.siteUrl + 'api/admin/it-takhfif-banners';
        },
        apiToken() {
            let apiToken = document.head.querySelector('meta[name="api-token"]');
            if (apiToken) {
                return apiToken.content;
            }

            return '';
        },
        bannersVuetable() {
            return this.$children[0] && this.$children[0].$children[2] && this.$children[0].$children[2].$refs ? this.$children[0].$children[2].$refs.vuetable : null;
        },
        bannersMylist() {
            return this.$children[0] && this.$children[0].$children[2] ? this.$children[0].$children[2] : null;
        },
    },
    methods: {
        resetItTakhfifBanner() {
            let self = this;

            return {
                id: '',
                it_takhfif_service_id: self.itTakhfifServiceId,
                title: '',
                link_owner: '',
                link_image: '',
                link_title: '',
                price: 0,
                price_with_discount: 0,
                start_at: '',
                start_at_fa: '',
                end_at: '',
                end_at_fa: '',
                active: 0,
                duration: 0,
                remain: null,
                assigned_categories: [],
                assigned_pages: [],
                image: null,
                in_stock: 1
            };
        },
        onChangeDateStartEnd(e) {
            this.itTakhfifService.start_at_fa = e.start_at;
            this.itTakhfifService.end_at_fa = e.end_at;
        },
        onChangeAmount(e) {
            this.itTakhfifService.amount = e.target.value;
        },
        onSellerSelect(user_id) {
            this.itTakhfifService.user_id = user_id;
        },
        formatStatus() {
            return '';
        },
        fetch(after) {
            let self = this;

            self.$root.loading = true;
           axios.get(self.apiUrl + '/' + self.itTakhfifServiceId + '/edit')
                .then(function (response) {
                    self.itTakhfifService = response.data.itTakhfifService;
                    self.show = true;
                    if (typeof (after) === 'function') {
                        after();
                    }
                    self.$root.loading = false;
                })
                .catch(function (error) {
                    if (error.response.status === 401) {
                        self.show = false;
                    }

                    self.$root.fireError(error);
                });
        },
        save(state) {
            if (this.isNew) {
                this.store(state);
            } else {
                this.update(state);
            }
        },
        store(state) {
            let self = this;

            //console.log(self.itTakhfifService);

            self.$root.loading = true;
            axios.post(self.apiUrl, self.itTakhfifService)
                .then((response) => {
                    //self.$root.loading = false;

                    self.$root.toastr.success(response.data.message);
                    switch (state) {
                        case 'apply':
                            window.location = self.$root.siteUrl + 'admin/it-takhfif-services/' + response.data.id + '/edit';
                            break;
                        case 'save-close':
                            window.location = self.$root.siteUrl + 'admin/it-takhfif-services';
                            break;
                        case 'save-new':
                            window.location = self.$root.siteUrl + 'admin/it-takhfif-services/create';
                            break;
                    }
                })
                .catch((error) => {
                    if (error.response.status === 422) {
                        self.errors = error.response.data.errors;
                        self.clearErrors();
                    } else if (error.response.status === 401) {
                        self.show = false;
                    }

                    self.$root.fireError(error);
                });
        },
        duplicateBanner(data,index){
          let self = this;
          self.$swal({
            title: 'کپی شود؟ آیا مطمئن هستید؟',
              icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'بله، کپی کن!',
            cancelButtonText: 'انصراف',
          }).then(function (result) {
            if (result.value) {
              self.$root.loading = true;
              axios.post(self.bannersApiUrl + '/' + data.id + '/duplicate')
                  .then((response) => {
                    self.fetch();
                    self.$root.loading = false;
                    self.bannersVuetable.reload();
                    self.$root.toastr.success(response.data.message);
                  })
                  .catch((error) => {
                    self.$root.fireError(error);
                  });
            }else{

            }
          });
        },
        update(state) {
            let self = this;

            self.$root.loading = true;
            axios.put(self.apiUrl + '/' + self.itTakhfifServiceId, self.itTakhfifService)
                .then((response) => {
                    self.$root.toastr.success(response.data.message);
                    switch (state) {
                        case 'apply':
                            self.$root.loading = false;
                            self.fetch();
                            break;
                        case 'save-close':
                            window.location = self.$root.siteUrl + 'admin/it-takhfif-services';
                            break;
                        case 'save-new':
                            window.location = self.$root.siteUrl + 'admin/it-takhfif-services/create';
                            break;
                    }
                })
                .catch((error) => {
                    if (error.response.status === 422) {
                        self.errors = error.response.data.errors;
                        self.clearErrors();
                    } else if (error.response.status === 401) {
                        self.show = false;
                    }

                    self.$root.fireError(error);
                });
        },
        clearErrors() {
            let self = this;

            window.setTimeout(function () {
                self.errors = [];
            }, 5000);
        },
        onTabClick(tab) {
            if (tab.name === 'banners' && !this.isNew) {
                this.bannersVuetable.reload();
            }
        },
        editBanner(data, index) {
            let self = this;

            if (self.$root.can('update', self.bannersModel, self.user)) {
                self.bannerShow = false;
                self.itTakhfifBanner.id = data.id;
                self.bannerFormTitle = 'ویرایش بنر' + ' ' + data.title;
                self.$root.showModal('admin-it-takhfif-banner-form-modal');
            }
        },
        createBanner() {
            let self = this;

            self.bannerFormTitle = 'ایجاد بنر';
            self.itTakhfifBanner = self.resetItTakhfifBanner();

            self.bannerShow = false;
            self.$root.showModal('admin-it-takhfif-banner-form-modal');
            window.setTimeout(function () {
                self.bannerShow = true;
            }, 100);
        },
        prepareBannerData() {
            let self = this;

            let result = new FormData();
            for (let attr in self.itTakhfifBanner) {
                if (self.itTakhfifBanner.hasOwnProperty(attr)) {
                    if (typeof(self.itTakhfifBanner[attr]) !== 'object') {
                        result.append(attr, self.itTakhfifBanner[attr]);
                    }
                }
            }

            if (self.itTakhfifBanner.image && typeof(self.itTakhfifBanner.image) === 'object') {
                result.append('image', self.itTakhfifBanner.image);
            }
            result.append('assigned_categories', JSON.stringify(self.itTakhfifBanner.assigned_categories));
            result.append('assigned_pages', JSON.stringify(self.itTakhfifBanner.assigned_pages));

            return result;
        },
        storeBanner() {
            let self = this;

            let data = self.prepareBannerData();

            self.$root.loading = true;
            axios.post(self.bannersApiUrl, data)
                .then((response) => {
                    self.fetch();
                    self.$root.loading = false;
                    self.bannersVuetable.reload();
                    $('#admin-it-takhfif-banner-form-modal').modal('hide');
                    self.$root.toastr.success(response.data.message);
                })
                .catch((error) => {
                    if (error.response && error.response.status === 422) {
                        self.errors = error.response.data.errors;
                        self.clearErrors();
                    }
                    self.$root.fireError(error);
                });
        },
        updateBanner() {
            let self = this;

            let data = self.prepareBannerData();
            data.append('_method', 'PATCH');

            self.$root.loading = true;
            axios.post(self.bannersApiUrl + '/' + self.itTakhfifBanner.id, data)
                .then((response) => {
                    self.$root.loading = false;
                    self.bannersVuetable.reload();
                    $('#admin-it-takhfif-banner-form-modal').modal('hide');
                    self.$root.toastr.success(response.data.message);
                })
                .catch((error) => {
                    if (error.response && error.response.status === 422) {
                        self.errors = error.response.data.errors;
                        self.clearErrors();
                    }
                    self.$root.fireError(error);
                });
        },
        saveBanner() {
            let self = this;

            if (self.itTakhfifBanner.id) {
                self.updateBanner();
            } else {
                self.storeBanner();
            }
        },
        fetchBanner() {
            let self = this;

            if (self.itTakhfifBanner.id) {
                self.$root.loading = true;
                axios.get(self.bannersApiUrl + '/' + self.itTakhfifBanner.id + '/edit',)
                    .then(function (response) {
                        self.$root.loading = false;
                        self.itTakhfifBanner = response.data.itTakhfifBanner;

                        //console.log(self.itTakhfifBanner);

                        if (response.data.itTakhfifBanner.image) {
                            window.setTimeout(function () {
                                self.itTakhfifBanner.image = response.data.itTakhfifBanner.image.url['jpg']['tm'];
                            }, 100);
                        }

                        self.bannerShow = true;
                    })
                    .catch(function (error) {
                        self.$root.fireError(error);
                    });
            }
        },
        destroyBanner(data, index) {
            let self = this;

            self.$swal({
                title: 'حذف شود؟ آیا مطمئن هستید؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف کن!',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.value) {
                    self.$root.loading = true;
                    axios.delete(self.bannersApiUrl + '/' + data.id)
                        .then((response) => {
                            self.fetch();
                            self.$root.loading = false;
                            self.bannersVuetable.reload();
                            self.$root.toastr.success(response.data.message);
                        })
                        .catch((error) => {
                            self.$root.fireError(error);
                        });
                }
            });
        },
        onChangePrice(e) {
            this.itTakhfifBanner.price = e.target.value;
        },
        onChangePriceWithDiscount(e) {
            this.itTakhfifBanner.price_with_discount = e.target.value;
        },
        onChangeBannerDateStartEnd(e) {
            this.itTakhfifBanner.start_at_fa = e.start_at;
            this.itTakhfifBanner.end_at_fa = e.end_at;
        },

    },
    mounted() {
        if (this.itTakhfifServiceId) {
            this.fetch();
        } else {
            this.show = true;
        }

        window.IT = this;
    }
}
</script>
