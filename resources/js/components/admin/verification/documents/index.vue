<template>
   <div>
       <my-list table-class="table-responsive table-hover table-sm"
                model="Document"
                :api-url="apiUrl"
                :fields="fields"
                :user="user"
                search
                :append-params="appendParams"
                :default-custom-actions="['view', 'delete']"
                :filters="filters"
                detail-row-component="document-detail-row"
                :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

           <template slot="top">

               <div class="modal"
                    id="documentFull"
                    tabindex="-1"
                    role="dialog"
                    aria-labelledby="documentFullLabel"
                    aria-hidden="true">

                   <div class="modal-dialog modal-xl" role="document">
                       <div class="modal-content">
                           <div class="modal-header">
                               <h5 class="modal-title" id="documentFullLabel">
                                   <i class="fa fa-file"></i>
                                   {{ documentTypes[docType] }}
                               </h5>
                           </div>
                           <div class="modal-body text-center">
                               <div v-if="documentFullLoading === true" class="image-loading spinner-border text-danger"
                                    role="status">
                                   <span class="sr-only">در حال بارگذاری...</span>
                               </div>
                               <vue-cropper class="cropper"
                                            ref="cropper"
                                            alt="مدرک"
                                            :autoCrop="true"
                                            :autoCropArea="1"
                                            :wheelZoomRatio="0.4"
                                            @ready="documentFullLoading = false"
                                            @cropstart="cropstart"
                                            @cropend="cropend"
                                            @rotate="onImageEdit"
                                            @rotateTo="onImageEdit"
                                            @zoom="onImageEdit"
                                            @cropmove="onImageEdit"
                                            @crop="onImageEdit">
                               </vue-cropper>

                               <template v-if="documentFullLoading === false">
                                   <template>
                                       <table class="table table-secondary table-sm table-striped w-75 mx-auto">
                                           <tbody>
                                           <tr>
                                               <td class="d-flex justify-content-around">
                                                <span>
                                                    نام فروشگاه: {{ storeName }}
                                                    <a href="#" @click.prevent="filterById(sellerId)">
                                                        <i class="fa fa-external-link"></i>
                                                    </a>
                                                </span>
                                                   <span>نام مسئول فروش: {{ ownerName }}</span>
                                                   <span>نام مدیر: {{ managerName }}</span>
                                               </td>
                                           </tr>
                                           </tbody>
                                       </table>
                                   </template>

                                   <div class="range-with-value">
                                       <label>درجه</label>
                                       <input type="range" class="custom-range" value="0" min="0" max="360"
                                              @input="rotateTo">
                                       <output>0</output>
                                       <output>360</output>
                                   </div>
                                   <div class="btn-group btn-group-sm mb-4" role="group" aria-label="rotate" dir="ltr">
                                       <button class="btn btn-primary"
                                               @click.prevent="rotate(-90)">
                                           <i class="fa fa-rotate-left"></i>
                                           چرخش به چپ
                                       </button>
                                       <button class="btn btn-warning"
                                               @click.prevent="reset()">
                                           <i class="fa fa-refresh"></i>
                                           از نو
                                       </button>
                                       <button class="btn btn-primary"
                                               @click.prevent="rotate(90)">
                                           چرخش به راست
                                           <i class="fa fa-rotate-right"></i>
                                       </button>
                                   </div>

                                   <template v-if="docType === 'national_card'">
                                       <div class="row">
                                           <div class="col-md-3">
                                               <label for="user-name">مسئول فروش</label>
                                               <input id="user-name"
                                                      v-model="extraValues.user_name"
                                                      class="form-control"
                                                      type="text">
                                           </div>
                                           <div class="col-md-3">
                                               <label for="user-national-code">شماره ملی مسئول فروش</label>
                                               <input id="user-national-code"
                                                      v-model="extraValues.national_code"
                                                      class="form-control"
                                                      type="text"
                                                      maxlength="10">
                                           </div>
                                           <div class="col-md-3">
                                               <label for="seller-name">مدیر</label>
                                               <input id="seller-name"
                                                      v-model="extraValues.manager_name"
                                                      class="form-control"
                                                      type="text">
                                           </div>
                                           <div class="col-md-3">
                                               <label for="seller-national-code">شماره ملی مدیر</label>
                                               <input id="seller-national-code"
                                                      v-model="extraValues.manager_national_code"
                                                      class="form-control"
                                                      type="text"
                                                      maxlength="10">
                                           </div>
                                       </div>
                                   </template>
                                   <template v-else-if="docType === 'address_document'">
                                       <textarea class="form-control mb-1" rows="1" disabled>نشانی کنونی: {{ sellerAddress }}</textarea>

                                       <div class="input-group">
                                           <div class="input-group-prepend">
                                               <div class="input-group-text">
                                                   <label>
                                                       <input type="checkbox" v-model="changeAddress">
                                                       تغییر آدرس
                                                   </label>
                                               </div>
                                           </div>
                                           <textarea :disabled="changeAddress === false"
                                                     class="form-control"
                                                     v-model="extraValues.address"></textarea>
                                       </div>


                                   </template>
                                   <template v-else-if="docType === 'business_license'">
                                       <div class="row">
                                           <div class="col-md-4">
                                               <label>تاریخ انقضای مجوز</label>
                                               <date-picker
                                                   input-format="YYYY-MM-DD"
                                                   format="jYYYY/jMM/jDD"
                                                   v-model="extraValues.expiration_date"
                                                   input-class="text-center ltr vpd-main-input">
                                               </date-picker>
                                           </div>
                                           <div class="col-md-4">
                                               <label for="store-name">نام غیر رسمی فروشگاه</label>
                                               <input id="store-name"
                                                      v-model="extraValues.store_name"
                                                      class="form-control"
                                                      type="text"
                                                      disabled>
                                           </div>
                                           <div class="col-md-4">
                                               <label for="store-name-official">نام رسمی فروشگاه</label>
                                               <input id="store-name-official"
                                                      v-model="extraValues.store_name_official"
                                                      class="form-control"
                                                      type="text">
                                           </div>
                                       </div>
                                   </template>
                                   <template v-else-if="docType === 'agency'">
                                       <div class="row">
                                           <div class="col-md-4">
                                               <date-picker input-format="YYYY-MM-DD"
                                                            format="jYYYY/jMM/jDD"
                                                            v-model="extraValues.expiration_date"
                                                            input-class="text-center ltr vpd-main-input">
                                               </date-picker>
                                           </div>
                                           <div class="col-md-4">
                                               <input class="form-control"
                                                      type="text"
                                                      placeholder="دارای نمایندگی "
                                                      v-model="extraValues.agency_text">
                                           </div>
                                           <div class="col-md-4">
                                               <input class="form-control"
                                                      type="text"
                                                      placeholder="مثلا: LG"
                                                      v-model="extraValues.agency_name">
                                           </div>
                                       </div>
                                   </template>
                               </template>
                           </div>
                           <div class="modal-footer">
                               <select class="form-control bg-danger text-white h-100" @change.prevent="rejectDocument">
                                   <option value="">رد مدرک به علت ...؟</option>
                                   <option v-for="rejectReason in rejectReasons" :value="rejectReason">{{ rejectReason }}
                                   </option>
                               </select>
                               <button class="btn btn-success" @click.prevent="approveDocument">تائید کن!</button>
                               <button type="button"
                                       class="btn btn-secondary"
                                       data-dismiss="modal">ببند
                               </button>
                           </div>
                       </div>
                   </div>

               </div>

               <template v-if="can('status', 'Document', user)">
                   <a v-if="appendParams.user_id != ''"
                      class="btn btn-primary float-left"
                      :href="`${apiUrl}/user/${appendParams.user_id}/edit`">
                       <i class="it it-plus"></i>
                       مدرک جدید
                   </a>

                   <!-- <div class="mr-1 float-right">
                       <select class="form-control bg-danger text-white" @change.prevent="rejectDocument">
                           <option value="">رد مدارک انتخاب شده به علت ...؟</option>
                           <option v-for="rejectReason in rejectReasons" :value="rejectReason">{{ rejectReason }}</option>
                       </select>
                   </div>

                   <button class="btn btn-success float-right mr-1" @click.prevent="approveDocument">تائید مدارک انتخاب شده</button> -->
               </template>

               <div class="clearfix"></div>
               <hr>
           </template>

           <template slot="filters">
               <modal-select-seller
                   placeholder=""
                   button-caption="فیلتر فروشگاه"
                   :user="user"
                   :selected="null"
                   @change="doFilterUser">
               </modal-select-seller>
           </template>

           <template slot="name" slot-scope="props">
               <a v-if="can('update', 'Document', user)" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                   {{ props.rowData.name }}
               </a>
               <slot v-else>{{ props.rowData.name }}</slot>
           </template>

           <div slot="publish" slot-scope="props" :title="statuses[props.rowData.status]['title']">
               <i :class="'fa ' + statuses[props.rowData.status]['icon'] + ' ' + statuses[props.rowData.status]['color']"></i>
               <p :class="'small ' + statuses[props.rowData.status]['color']">
                   {{statuses[props.rowData.status]['title']}}</p>
           </div>

           <div slot="extra" slot-scope="props">
               <span>{{ getExtra(props.rowData.extras, props.rowData.type) }}</span>
           </div>

           <div slot="description" slot-scope="props">
               <span>{{ props.rowData.description && props.rowData.status == 'r' ? props.rowData.description : ' - ' }}</span>
           </div>

           <div slot="image" slot-scope="props">
               <a href="#">
                   <img :src="documentPath + props.rowData.id + '?s=tm'"
                        data-toggle="modal"
                        data-target="#documentFull"
                        @click.prevent="showImage(props.rowData)"
                        alt="مدرک">
               </a>
           </div>

           <template slot="store_name" slot-scope="props">
               <a href="#" @click.prevent="filterById(props.rowData.owner.seller.id)">
                   <i class="fa fa-external-link"></i>
               </a>
               <template v-if="props.rowData.owner && props.rowData.owner.seller">
                   {{ props.rowData.owner.seller.store_name }}
               </template>
           </template>

           <div class="ltr" slot="sent_date_shamsi" slot-scope="props" :title="props.rowData.sent_date_shamsi">
               <p class="rtl">{{ props.rowData.sent_day_shamsi }}</p>
           </div>

       </my-list>

   </div>
</template>

<script>
    import Vue from 'vue';

    import DocumentDetailRow from './DetailRow';
    import moment from 'moment-jalaali';

    Vue.component('document-detail-row', DocumentDetailRow);

    import VueCropper from 'vue-cropperjs';
    import 'cropperjs/dist/cropper.css';

    import ModalSelectSeller from "./../../sellers/ModalSelectSeller";

    export default {
        name: 'documents',
        components: {ModalSelectSeller, VueCropper},
        data: function () {
            let self = this;

            return {
                ownerName: ' - ',
                sellerId: 0,
                storeName: ' - ',
                storeNameOfficial: '-',
                managerName: ' - ',
                managerNationalCode: ' - ',
                cropping: false,
                imageEdited: false,
                documentFull: '#',
                documentFullLoading: true,
                documentPath: '/admin/documents/image/',
                rejectReasons: [
                    'واضح نبودن تصویر', 'رنگی نبودن تصویر', 'ناقص بودن تصویر',
                    'تصویر نامرتبط', 'فاقد اعتبار', 'عدم تطابق', 'عدم وجود آدرس دقیق در تصویر',
                    'عدم تطابق نام فرد با کارت ملی', 'عدم تطابق نام مجموعه با مدرک ارائه شده',
                    'مشخص نبودن تاریخ انقضا'
                ],
                statuses: {
                    p: {color: 'text-warning', icon: 'fa-clock-o', title: 'در دست بررسی'},
                    r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شد'},
                    a: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شد'},
                    e: {color: 'text-danger', icon: 'fa-times-circle', title: 'منقضی شد'},
                },
                documentTypes: {
                    'national_card': 'کارت ملی مسئول فروش',
                    'business_license': 'جواز کسب یا روزنامه رسمی',
                    'address_document': 'اجاره نامه، سند مالکیت',
                    'agency': 'مجوز نمایندگی',
                },
                extras: {
                    'national_code': 'کارت ملی مسئول فروش',
                    'expiration_date': 'تاریخ انقضاء',
                    'address': 'نشانی',
                    'agency_name': 'مجوز نمایندگی',
                    'agency_text': 'متن مجوز نمایندگی',
                },
                badgeTypes: {
                    'gold': 'طلا',
                    'silver': 'نقره',
                    'bronze': 'برنز',
                },
                fields: [{
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    width: '1%',
                }, {
                    name: '__checkbox',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    width: '1%',
                }, {
                    name: '__slot:store_name',
                    title: 'نام فروشگاه',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }, {
                    name: 'owner.seller.id',
                    title: 'شناسه فروشگاه',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }, {
                    name: 'owner.name',
                    title: 'نام شخص',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }, {
                    name: 'owner.badge',
                    title: 'نشان برتر',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(val) {
                        return self.badgeTypes[val] !== undefined ? self.badgeTypes[val] : ' - ';
                    }
                }, {
                    name: 'type',
                    title: 'نوع مدرک',
                    sortField: 'type',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                    callback(val) {
                        return self.documentTypes[val];
                    }
                }, {
                    name: '__slot:image',
                    title: 'تصویر مدرک',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }, {
                    name: '__slot:publish',
                    title: 'وضعیت',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center align-middle',
                    width: '120px',
                }, {
                    name: '__slot:extra',
                    title: 'ورودی کاربر',
                    titleClass: 'text-center',
                    dataClass: 'text-left text-sm align-middle',
                }, {
                    name: '__slot:description',
                    title: 'دلیل رد شدن',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }, {
                    name: '__slot:sent_date_shamsi',
                    title: 'تاریخ ارسال',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }, {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-center',
                    dataClass: 'text-center nowrap align-middle',
                    width: '10%',
                }, {
                    name: 'id',
                    title: 'شناسه',
                    sortField: 'id',
                    titleClass: 'text-center',
                    dataClass: 'text-center align-middle',
                }],
                appendParams: {status: '', document_type: '', user_id: '', description: ''},
                filters: [{
                    name: 'status',
                    label: 'وضعیت',
                    options: function () {
                        return [
                            {text: 'در دست بررسی', value: 'p'},
                            {text: 'رد شده', value: 'r'},
                            {text: 'تائید شده', value: 'a'},
                        ];
                    }
                }, {
                    name: 'document_type',
                    label: 'نوع مدرک',
                    options: function () {
                        return [
                            {text: 'کارت ملی', value: 'national_card'},
                            {text: 'جواز کسب یا روزنامه رسمی', value: 'business_license'},
                            {text: 'قبض تلفن، برق، اجاره نامه، سند مالکیت', value: 'address_document'},
                            {text: 'مجوز نمایندگی', value: 'agency'},
                        ];
                    }
                }, {
                    name: 'description',
                    label: 'ملاحظات',
                    options: function () {
                        return [
                            {text: 'واضح نبودن تصویر', value: 'واضح نبودن تصویر'},
                            {text: 'رنگی نبودن تصویر', value: 'رنگی نبودن تصویر'},
                            {text: 'ناقص بودن تصویر', value: 'ناقص بودن تصویر'},
                            {text: 'تصویر نامرتبط', value: 'تصویر نامرتبط'},
                            {text: 'فاقد اعتبار', value: 'فاقد اعتبار'},
                            {text: 'عدم تطابق', value: 'عدم تطابق'},
                        ];
                    }
                }],
                extraKey: [],
                extraValue: [],
                docType: '',
                sellerAddress: '',
                changeAddress: false,

                extraValues: {
                    expiration_date: '',
                    agency_text: '',
                    agency_name: '',
                    national_code: '',
                    user_name: '',
                    manager_name: '',
                    manager_national_code: '',
                    address: '',
                    store_name: '',
                    store_name_official: '',
                },
            };
        },
        props: {
            'user': {
                type: Object,
                required: true
            },
        },
        methods: {
            onImageEdit() {
                this.imageEdited = true;
            },
            cropstart() {
                this.onImageEdit();
                this.cropping = true;
            },
            cropend() {
                self = this;
                setTimeout(function () {
                    self.onImageEdit();
                    self.cropping = false;
                }, 100);
            },
            fitTopLeft(canvasData, containerData) {
                if(canvasData.height + canvasData.top >= containerData.height || canvasData.top < 0) this.$refs.cropper.setCanvasData({top: 0});
                if(canvasData.width + canvasData.left >= containerData.width || canvasData.left < 0) this.$refs.cropper.setCanvasData({left: 0});
            },
            fitImage() {
                let changed = false;
                let canvasData = this.$refs.cropper.getCanvasData();
                let containerData = this.$refs.cropper.getContainerData();
                if(canvasData.height > containerData.height) {
                    changed = true;
                    canvasData = this.$refs.cropper.setCanvasData({height: containerData.height}).getCanvasData();
                    this.fitTopLeft(canvasData, containerData);
                    if(canvasData.width > containerData.width) {
                        canvasData = this.$refs.cropper.setCanvasData({width: containerData.width}).getCanvasData();
                        this.fitTopLeft(canvasData, containerData);
                    }
                } else if(canvasData.height < canvasData.width) {
                    changed = true;
                    if(canvasData.width < containerData.width) {
                        canvasData = this.$refs.cropper.setCanvasData({width: containerData.width}).getCanvasData();
                        this.fitTopLeft(canvasData, containerData);
                    }
                }
                if(canvasData.width > containerData.width) {
                    changed = true;
                    canvasData = this.$refs.cropper.setCanvasData({width: containerData.width}).getCanvasData();
                    this.fitTopLeft(canvasData, containerData);
                    if(canvasData.height > containerData.height) {
                        canvasData = this.$refs.cropper.setCanvasData({height: containerData.height}).getCanvasData();
                        this.fitTopLeft(canvasData, containerData);
                    }
                } else if(canvasData.width < canvasData.height) {
                    changed = true;
                    if(canvasData.height < containerData.height) {
                        canvasData = this.$refs.cropper.setCanvasData({height: containerData.height}).getCanvasData();
                        this.fitTopLeft(canvasData, containerData);
                    }
                }

                // ifthe algorithm above doesn't work, then the algorithm below will be used.
                if(changed === false) {
                    let hZoom = 0;
                    let wZoom = 0;
                    if(canvasData.naturalHeight > containerData.height) {
                        hZoom = containerData.height / canvasData.naturalHeight;
                        canvasData = this.$refs.cropper.zoomTo(hZoom).getCanvasData();
                        this.fitTopLeft(canvasData, containerData);

                        if(canvasData.naturalWidth > containerData.width) {
                            wZoom = containerData.width / canvasData.naturalWidth;
                            canvasData = this.$refs.cropper.zoomTo(wZoom).getCanvasData();
                            this.fitTopLeft(canvasData, containerData);
                        }
                    }
                    if(canvasData.naturalWidth > containerData.width) {
                        wZoom = containerData.width / canvasData.naturalWidth;
                        canvasData = this.$refs.cropper.zoomTo(wZoom).getCanvasData();
                        this.fitTopLeft(canvasData, containerData);

                        if(canvasData.naturalHeight > containerData.height) {
                            hZoom = containerData.height / canvasData.naturalHeight;
                            canvasData = this.$refs.cropper.zoomTo(hZoom).getCanvasData();
                            this.fitTopLeft(canvasData, containerData);
                        }
                    }
                }

                canvasData = this.$refs.cropper.getCanvasData();
                this.$refs.cropper.setCropBoxData(canvasData);
            },
            rotate(angle) {
                this.$refs.cropper.rotate(angle);
                this.fitImage();
            },
            rotateTo(e) {
                this.$refs.cropper.rotateTo(e.target.value);
                this.fitImage();
            },
            reset() {
                this.$refs.cropper.reset();
            },
            filterById(seller_id) {
                let key = this.$root.app_url + '/admin/crm';

                let st = localStorage.getItem(key);
                st = JSON.parse(st);
                if(st && st.appendParams) {
                    for (let attr in st.appendParams) {
                        if(st.appendParams.hasOwnProperty(attr)) {
                            st.appendParams[attr] = '';
                        }
                    }
                } else {
                    st = {
                        appendParams: {},
                        currentPage: 1,
                        sortOrder: {}
                    };
                }

                st.appendParams.q = 'id:' + seller_id;
                localStorage.setItem(key, JSON.stringify(st));

                window.open(key);
            },
            getExtra(extras, type) {
                for(let [key, extra] of Object.entries(extras)) {
                	if(type === 'national_card' && extra.key === 'national_code') {
                		return extra.value;
					}

                	if(type === 'business_license' && extra.key === 'expiration_date') {
                		return moment(extra.value, 'YYYY-MM-DD').format('jYYYY/jMM/jDD');
					}

                	if(type === 'address_document' && extra.key === 'address') {
                		return extra.value;
					}

                	if(type === 'agency' && extra.key === 'expiration_date') {
                		return moment(extra.value, 'YYYY-MM-DD').format('jYYYY/jMM/jDD');
					}
                }

                return ' - ';
            },
            doFilterUser: function (user) {
                this.appendParams.user_id = user;
                this.$children[0].onFilter();
            },
            showImage(rD) {
                self = this;
                $('#documentFull').on('show.bs.modal', function () {
                    self.extraValues = {
                        expiration_date: '',
                        agency_text: '',
                        agency_name: '',
                        national_code: '',
                        user_name: '',
                        manager_name: '',
                        manager_national_code: '',
                        address: '',
                        store_name: '',
                        store_name_official: '',
                    };

                    // General data to be shown in all modals.
                    self.ownerName = rD.owner.name;
                    self.sellerId = rD.owner.seller.id;
                    self.sellerAddress = rD.owner.seller.address;
                    self.storeName = rD.owner.seller.store_name;
                    self.storeNameOfficial = rD.owner.seller.store_name_official;
                    self.managerName = rD.owner.seller.manager_name;
                    self.managerNationalCode = rD.owner.seller.manager_national_code;

                    self.documentFullLoading = true;
                    self.$children[0].$refs.vuetable.selectedTo = [rD.id];
                    self.$refs.cropper.replace(self.documentPath + rD.id);
                    self.docType = rD.type;

                    for(let [key, extra] of Object.entries(rD.extras)) {
                        self.extraValues[extra.key] = extra.value;
                    }

                    if(self.docType === 'business_license') {
                        if(self.extraValues['store_name'] == '') {
                            self.extraValues['store_name'] = self.storeName;
                        }
                        if(self.extraValues['store_name_official'] == '') {
                            self.extraValues['store_name_official'] = self.storeNameOfficial;
                        }
                    }

                    if(self.docType === 'national_card') {
                        if(self.extraValues.user_name == '') {
                            self.extraValues.user_name = self.ownerName;
                        }
                        if(self.extraValues.manager_name == '') {
                            self.extraValues.manager_name = self.managerName;
                        }
                        if(self.extraValues.manager_national_code == '') {
                            self.extraValues.manager_national_code = self.managerNationalCode;
                        }
                    }

                    /*let extra = rD.extra;
                    // ifit is string(not json) to parse it as json
                    try {
                        extra = JSON.parse(extra)
                    } catch (e) {
                    }
                    self.extraKey = [];
                    self.extraValue = [];

                    if(self.docType === 'agency') {
                        if(self.extraKey[0] === undefined) {
                            self.extraKey[0] = 'agency_name';
                            self.extraValue[0] = '';
                        }
                        if(self.extraKey[1] === undefined) {
                            self.extraKey[1] = 'agency_text';
                            self.extraValue[1] = '';
                        }
                    }

                    for (let [key, value] of Object.entries(extra)) {
                        if(key === 'agency_name') {
                            self.extraValue[0] = value;
                        } else if(key === 'agency_text') {
                            self.extraValue[1] = value;
                        } else if(key === 'user_name') {
                            if(value != null) {
                                self.extraKey[0] = key;
                                self.extraValue[0] = value;
                            }
                        } else if(key === 'national_code') {
                            if(value != null) {
                                self.extraKey[1] = key;
                                self.extraValue[1] = value;
                            }
                        } else if(key === 'manager_name') {
                            if(value != null) {
                                self.extraKey[2] = key;
                                self.extraValue[2] = value;
                            }
                        } else if(key === 'manager_national_code') {
                            if(value != null) {
                                self.extraKey[3] = key;
                                self.extraValue[3] = value;
                            }
                        } else {
                            self.extraKey.push(key);
                            self.extraValue.push(value);
                        }
                    }

                    if(self.docType === 'address_document') {
                        self.newSellerAddress = self.extraValue[0];
                        self.sellerAddress = self.defaultSellerAddress = rD.owner.seller.address;
                    }

                    if(self.docType === 'national_card') {
                        if(self.extraKey[0] === undefined) {
                            self.extraKey[0] = 'user_name';
                            self.extraValue[0] = self.ownerName;
                        }
                        if(self.extraKey[2] === undefined) {
                            self.extraKey[2] = 'manager_name';
                            self.extraValue[2] = self.managerName;
                        }
                        if(self.extraKey[3] === undefined) {
                            self.extraKey[3] = 'manager_national_code';
                            self.extraValue[3] = self.managerNationalCode;
                        }
                    }

                    */




                });
            },
            rejectDocument(e) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let el = e.target;
                let rejectReason = el.value;
                el.value = '';

                if(ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند مورد را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: 'توجه!',
                    text: 'از رد مدارک انتخاب شده اطمینان دارید؟',
                    type: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'بله',
                    cancelButtonText: 'خیر',
                }).then(function (result) {
                    if(result.value) {
                        self.documentFullLoading = true;

                        axios['patch'](self.apiUrl + '/reject', {ids: ids, reject_reason: rejectReason})
                            .then(function (response) {
                                self.$children[0].getState();
                                self.$root.toastr.success(response.data.message);
                                self.$children[0].$refs.vuetable.selectedTo = [];
                            })
                            .catch(function (error) {
                                if(error.response) {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            })
                            .then(function () {
                                self.documentFullLoading = false;
                                $('#documentFull').modal('hide');
                            });
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                });
            },
            approveDocument(e) {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;
                let el = e.target;
                el.value = '';

                if(ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند مورد را انتخاب کنید.', 'error');
                    return false;
                }

                self.$swal({
                    title: 'توجه!',
                    text: 'از تائید مدارک انتخاب شده اطمینان دارید؟',
                    type: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'بله',
                    cancelButtonText: 'خیر',
                }).then(function (result) {
                    if(result.value) {
                        self.documentFullLoading = true;

                        let dataToSend = self.extraValues;
                        dataToSend.ids = ids;

                        if(self.docType === 'address_document') {
                            dataToSend.address_changed = self.changeAddress;
                        }

                        if(self.imageEdited) {
                            dataToSend.editedImage = self.$refs.cropper.getCroppedCanvas().toDataURL("image/jpeg");
                        }

                        axios['patch'](self.apiUrl + '/approve', dataToSend)
                            .then(function (response) {
                                self.$children[0].getState();
                                self.$root.toastr.success(response.data.message);
                                self.$children[0].$refs.vuetable.selectedTo = [];
                            })
                            .catch(function (error) {
                                if(error.response) {
                                    self.$root.fireError(error);
                                }
                            })
                            .then(function () {
                                self.documentFullLoading = false;
                            });
                    }
                }).catch(function () {
                    self.$children[0].$refs.vuetable.selectedTo = [];
                });
            },
            can: function (action, model, user) {
                return this.$root.can(action, model, user);
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
            hideImage() {
                this.documentFullLoading = true;
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/documents';
            },
        },
        mounted() {
            let self = this;
            $('#documentFull').on('hidden.bs.modal', this.hideImage).on('hide.bs.modal', function () {
                if(self.cropping) return false;
            });
            // window.DD = this;
        }
    }
</script>

<style scoped>
    textarea {
        height: 45px;
    }
    .modal-footer select {
        width: 25%;
        margin-right: 5px !important;
    }

    .modal-footer .btn-success {
        margin: 0 !important;
    }

    .range-with-value {
        position: relative;
        margin-top: 35px;
    }

    .range-with-value > output:nth-of-type(1) {
        font-size: 12px;
        color: #999;
        right: 0;
        position: absolute;
        top: 20px;
    }

    .range-with-value > output:nth-of-type(2) {
        font-size: 12px;
        color: #999;
        left: 0;
        position: absolute;
        top: 20px;
    }

    .range-with-value > label {
        font-size: 13px;
        color: #333;
        right: 48.5%;
        position: absolute;
        bottom: 25px;
        margin: 0;
    }
</style>
