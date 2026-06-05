<template>
    <div class="col-xx-9 col-sm-12" id="alert">
        <div class="row pricing-form-box">
            <pop-up-header-box @close="close" title="قیمت گذاری کالا"/>
            <div class="col-sm-12 pricing-form-box-body">
                <form v-on:submit.prevent="handelSubmit">
                    <div class="row">
                        <div class="form-group mb-3 col-xl-6 col-sm-12 ">
                            <label class="custom-label">نام کالا</label>
                            <div class="form-control string-box overflow-auto">
                                <ul class="linked-text">
                                    <li class="num-en overflow-auto">
                                        {{ rowData.name }}
                                    </li>
                                    <li>
                                        <a :href="$store.state.siteUrl + 'p_'+rowData.id+'.aspx'" target="_blank">
                                            &nbsp;
                                            <span class="it it-external-link-outline-icon link-icon"></span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="form-group mb-3 col-xl-6 col-sm-12 ">
                            <label class="custom-label">دسته بندی</label>
                            <div class="form-control string-box overflow-auto">
                            <span class="linked-text">
                                <template v-for="(category,index) in rowData.details.product_category_inheritance">
                                    <span>{{ category }}
                                    <a :href="$store.state.siteUrl + 'sc_'+index+'.aspx'" target="_blank">
                                         &nbsp;
                                            <span class="it it-external-link-outline-icon link-icon"></span>
                                    </a>
                                    </span>
                                    <span v-if="!checkLastCategory(rowData.details.product_category_inheritance,index)">
                                          &nbsp;
                                        <span class="it it-arrow-left"></span>
                                            &nbsp;
                                    </span>
                                </template>
                            </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group mb-0 col-xl-6 col-sm-12 ">
                            <label class="custom-label">برند</label>
                            <p class="form-control string-box">
                                {{ rowData.details.product_brand_name }}
                            </p>
                        </div>
                        <div class="form-group col-xl-6 col-sm-12 ">
                            <label for="product-price" class="custom-label">
                                قیمت
                                <span class="notice">(تومان)</span>
                                <span class="required-icon">*</span>
                            </label>
                            <input
                                :type="priceInputType"
                                v-model="priceValue"
                                @blur="isPriceInputActive = false"
                                @focus="isPriceInputActive = true"
                                type="text" class="form-control  input-box"
                                id="product-price" placeholder="0">
                            <template v-if="errors.hasError('amount')">
                                <div class="invalid-feedback mb-1">
                                    {{ errors.first('amount') }}
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-xl-6 col-sm-12 ">
                            <label for="guaranty-duration">
                                مدت گارانتی
                                <span class="notice">(ماه)</span>
                            </label>
                            <input type="text" class="form-control  input-box" id="guaranty-duration"
                                   placeholder="0"
                                   :type="monthInputType"
                                   v-model="monthValue"
                                   @blur="isMonthInputActive = false"
                                   @focus="isMonthInputActive = true">
                            <template v-if="errors.hasError('guaranty_duration')">
                                <div class="invalid-feedback mb-1">
                                    {{ errors.first('guaranty_duration') }}
                                </div>
                            </template>
                        </div>
                        <div class="form-group col-xl-6 col-sm-12 ">
                            <label for="guaranty" class="custom-label">
                                گارانتی
                                <span class="required-icon">*</span>
                            </label>
                            <div
                                id="guaranty"
                                class="col-sm-12 p-0">
                                <my-select
                                    ref="mySelect"
                                    :disabled-title="'ابتدا مدت زمان گارانتی را انتخاب کنید!'"
                                    :disabled="data.guaranty_duration === 0"
                                    :vSelectData="data.guaranty_duration ? reformatVSelectData('برای انتخاب نوع گارانتی کلید کنید..',pageInfos.guaranties) : reformatVSelectData('ابتدا مدت زمان گارانتی را انتخاب کنید!',[])"
                                    :value="data.guaranty_id"
                                    @change="v => onSelect(v)"
                                />
                            </div>
                            <template v-if="errors.hasError('guaranty_id')">
                                <div class="invalid-feedback mb-1">
                                    {{ errors.first('guaranty_id') }}
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="row mt-md-3">
                        <div class="form-group col-sm-12">
                            <label class="custom-label">لینک کالا در سایت شما</label>
                            <template v-if="pageInfos.canEditBotUrl">
                                <input
                                    type="url"
                                    dir="ltr"
                                    v-model="data.bot_url"
                                    class="form-control border link-input-box input-box text-right"
                                    placeholder="لطفا لینک مرتبط با کالا در سایت خود را وارد کنید">
                                <template v-if="errors.hasError('bot_url')">
                                    <div class="invalid-feedback mb-1">
                                        {{ errors.first('bot_url') }}
                                    </div>
                                </template>
                            </template>
                            <template v-else>
                                <div class="form-control string-box overflow-auto">
                                    درج لینک تنها پس از تایید
                                    &nbsp;
                                    <a style="color: blue ; text-decoration: underline; cursor: pointer"
                                       @click="$emit('close') ; $router.push('/seller/price-reader-bot');"> ربات قیمت خوان </a>
                                    &nbsp;
                                    امکانپذیر خواهد شد!
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="row mt-md-3">
                        <div class="form-group  col-xl-6 col-sm-12 description-box ">
                            <label for="description" class="custom-label">توضیحات</label>
                            <div v-if="rowData.details.price_has_sb_product" class="description-input-box">
                              <p class="form-control string-box" :title="data.description">
                                {{data.description}}
                              </p>
                            </div>
                            <div v-else class="description-input-box">
                              <input type="text" class="form-control  input-box" id="description"
                                     :maxlength="100" v-model="data.description">
                              <span class="description-characters-count">{{ rDCharactersCount }}</span>
                            </div>
                            <template v-if="errors.hasError('description') || !noLink">
                                <div class="invalid-feedback mb-1">
                                <span v-if="!noLink">
                                    توضیحات باید بدون لینک باشد!
                                </span>
                                    <span v-if="errors.hasError('description')">
                                    {{ errors.first('description') }}
                                </span>
                                </div>
                            </template>
                        </div>
                        <div class="form-group mb-0 col-xl-6 col-sm-12 ">
                            <label class="custom-label">
                                وضعیت
                                <span class="required-icon">*</span>
                            </label>
                            <br>
                            <div class="form-control radio-box">
                                <custom-radio
                                    :default="'p'"
                                    :label="'انتشار'"
                                    v-model="data.status"
                                />
                                &nbsp;
                                <custom-radio
                                    :default="'u'"
                                    :label="'عدم انتشار'"
                                    v-model="data.status"
                                />
                            </div>
                            <template v-if="errors.hasError('status')">
                                <div class="invalid-feedback mb-1">
                                    {{ errors.first('status') }}
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="row  mt-4">
                        <div class="form-group col-md-12 text-right">
                            <button type="submit" :class="[rowData.details.user_priced ? 'blue-btn' : 'green-btn']"
                                    class="store-btn mr-2" v-wave>
                                <span v-if="!rowData.details.user_priced">
                                    ذخیره
                                </span>
                                <span v-else>
                                    ویرایش
                                </span>
                            </button>
                            <button @click="close" type="button" class="cancel-btn" v-wave>انصراف</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
        <my-modal
            :modal-key="'final-pricing-message-modal'"
            :open="showMModal"
            :show-type="'normal'"
        >
            <message-box
                :show-confirm="true"
                :show-cancel="false"
                :confirm-btn-txt="'متوجه شدم!'"
                :message-type="messageType"
                :message="message"
                @confirmed="completed"
                @close="showMModal = false"
            />
        </my-modal>
    </div>
</template>

<script>
// clearSelection
import errorBag from '../errorbag'

import mySelect from '../../../common/mySelect'

import customRadio from "../../../common/customRadio";

import myModal from "./myModal";

import messageBox from "./messageBox";

import popUpHeaderBox from "./popUpHeaderBox"

export default {
    name: "pricingBox",
    components: {mySelect, customRadio, myModal, messageBox, popUpHeaderBox},
    data() {
        return {
            priceInputType: 'text',
            monthInputType: 'text',
            noLink: true,
            message: '',
            messageType: '',
            value: 1234,
            isPriceInputActive: false,
            isMonthInputActive: false,
            guaranty_options:
                [
                    {text: 'یکتا', value: 1},
                    {text: 'سپهر', value: 2},
                    {text: 'البرز', value: 3},
                    {text: 'سهند', value: 4},
                    {text: 'لایف', value: 5},
                ],
            errors: new errorBag,
            rDCharactersCount: 100,
            loadingMode: false,
            archivedIds: [],
            archivedDataId: null,
            data: {
                product_id: null,
                amount: 0,
                guaranty_id: 0,
                guaranty_duration: 0,
                description: '',
                status: 'p',
                bot_url: ''
            },
            showMModal: false,
        }
    },
    computed: {
        description() {
            return this.data.description;
        },
        /***************/
        priceValue: {
            get: function () {
                if (this.isPriceInputActive) {
                    if (this.$root.$data.desktop) {
                        return this.data.amount.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,")
                    } else {
                        this.priceInputType = 'number';
                        return this.data.amount;
                    }
                } else {
                    if (!this.$root.$data.desktop) {
                        this.priceInputType = 'text'
                    }
                    return this.data.amount.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,") + " تومان "
                }
            },
            set: function (modifiedValue) {
                let newValue = parseFloat(modifiedValue.replace(/[^\d\.]/g, ""))
                if (isNaN(newValue)) {
                    newValue = 0
                }
                this.data.amount = newValue;
            }
        },
        monthValue: {
            get: function () {
                if (this.isMonthInputActive) {
                    // return this.data.guaranty_duration.toLocaleString()
                    if (this.$root.$data.desktop) {
                        return this.data.guaranty_duration.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,")
                    } else {
                        this.monthInputType = 'number';
                        return this.data.guaranty_duration;
                    }
                } else {
                    if (!this.$root.$data.desktop) {
                        this.monthInputType = 'text'
                    }
                    return this.data.guaranty_duration.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,") + " ماه "
                }
            },
            set: function (modifiedValue) {
                let newValue = parseFloat(modifiedValue.replace(/[^\d\.]/g, ""))
                if (isNaN(newValue)) {
                    newValue = 0
                }
                this.data.guaranty_duration = newValue;
                if (newValue === 0) {
                    this.$refs.mySelect.$refs.vSelect.clearSelection();
                }
            }
        },
        /***************/
        /*
        priceValue: {
            get: function () {
                if (this.isPriceInputActive) {
                    return this.data.amount.toString()
                } else {
                    return this.data.amount.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,") + " تومان "
                }
            },
            set: function (modifiedValue) {
                let newValue = parseFloat(modifiedValue.replace(/[^\d\.]/g, ""))
                if (isNaN(newValue)) {
                    newValue = 0
                }
                this.data.amount = newValue;
            }
        }
        */

    },
    methods: {
        checkLastCategory(obj, index) {
            let ind = Math.abs(index);
            let result = Object.keys(obj).map((key) => [Number(key), obj[key]]);
            return result[result.length - 1][0] === ind;
        },
        completed() {
            this.showMModal = false;
            this.$emit('close');
        },
        onSelect(v) {
            this.data.guaranty_id = v;
        },
        reformatVSelectData(placeholder, data) {
            const vSelectData = {
                placeholder: '',
                clearable: true,
                searchable: false,
                components: {
                    Deselect: {
                        render: createElement => createElement('span', {
                            attrs: {class: 'it it-close select-close-icon'}
                        },),
                    },
                    // OpenIndicator: {
                    //  render: createElement => createElement('span', '🔽'),
                    //},
                },
                options: {
                    format: {
                        optionLabelName: 'text',
                        optionValueName: 'value',
                    },
                    data: [
                        {text: 'One', value: 1},
                    ]
                },
                pagination: false
                // pagination: {
                //     offset: 0,
                //     limit: 2,
                // },
            };
            vSelectData.placeholder = placeholder;
            vSelectData.options.data = data;
            if (data.length > 15) {
                vSelectData.searchable = true;
            }
            return vSelectData;
        },
        close: function () {

            this.$emit('close');
        },
        confirm: function () {
            this.$emit('confirm');
        },


        async handelSubmit() {
            try {
                if (this.noLink) {
                    let url = '';
                    this.$store.state.sellerPanelLoadingMode = true;
                    this.errors.clearAll();
                    if (this.rowData.details.user_priced) {
                        url = 'edit-seller-price';
                    } else {
                        url = 'set-seller-price';
                    }
                    if (this.rowData.details.price_has_sb_product){
                      this.data.description = this.rowData.details.price_description
                    }
                    this.$root.startAxios(this.data); //<==============
                    /*-------------*/
                    let response = await axios.post(url, this.data);
                    /*-------------*/
                    let normalShow = this.$root.finishAxios(this.data, response); //<==============
                    let delay = this.$root.checkDelay(this.data, 2, 500); //<==============
                    if (!this.showPModal) {
                        normalShow = false;
                    }
                    setTimeout(() => {
                        let message = response.data.message;
                        let messageType = response.data.type;
                        if (normalShow) {
                            this.$store.state.sellerPanelLoadingMode = false;
                            this.message = message;
                            this.messageType = messageType;
                            this.showMModal = true;
                        } else {
                            if (messageType === 'success') {
                                this.$root.$data.toastr.success(response.data.message);
                            } else {
                                this.$root.$data.toastr.error(response.data.message);
                            }
                        }
                    }, delay);
                    this.$emit('reload', '')
                }
            } catch (error) {
                this.$root.checkAuthorized(error);
                this.$store.state.sellerPanelLoadingMode = false;
                if (error.response && error.response.status === 422) {
                    const errors = error.response.data.errors;
                    this.errors.setErrors(errors);
                } else if (error.response.status === 403) {
                    this.message = error.response.data.message;
                    this.messageType = 'danger';
                    this.showMModal = true;
                    this.$emit('reload', '')
                } else {
                    this.$emit('reload', '')
                }
            }
        },
        async archiveBehavior(data, ids) {
            try {
                await axios.post(this.$store.state.siteUrl + '/search/behavior',
                    {
                        ids: ids,
                        data: data
                    });
                this.archivedIds = ids;
            } catch (error) {
                this.$root.checkAuthorized(error);
            }
        },
        resetFormData() {
            this.data.unique_id = null;
            this.data.product_id = this.rowData.id;
            this.data.amount = this.rowData.details.price_amount;
            this.data.description = this.rowData.details.price_description;
            this.data.guaranty_duration = this.rowData.details.price_guaranty_duration;
            this.data.status = this.rowData.details.price_status;
            this.data.guaranty_id = this.rowData.details.price_guaranty_id;
            this.data.bot_url = this.rowData.details.price_bot_url;
            this.errors.clearAll();
        }
    },
    props: {
        rowData: {
            type: Object,
            required: true,
            default() {
                return {};
            }
        },
        searchedIds: {
            type: Array,
            required: false,
            default() {
                return [];
            }
        },
        pageInfos: {
            type: Object,
            required: false
        },
        showPModal: {
            type: Boolean,
            default() {
                return false;
            }
        },
    },
    watch: {
        description: function (data) {
            if (data) {
                let charactersCount = data.length;
                this.rDCharactersCount = Math.abs(100 - charactersCount);
                if (new RegExp("([a-zA-Z0-9]+://)?([a-zA-Z0-9_]+:[a-zA-Z0-9_]+@)?([a-zA-Z0-9.-]+\\.[A-Za-z]{2,4})(:[0-9]+)?(/.*)?").test(data)) {
                    this.noLink = false;
                } else {
                    this.noLink = true;
                }
            } else {
                this.noLink = true;
                this.rDCharactersCount = 100;
            }
        },
        rowData: {
            handler() {
                this.resetFormData();
            },
            deep: true
        }
    },
    created: function () {
        let self = this;
        if (self.rowData && self.searchedIds.length) {
            if (_.isEqual(this.archivedIds.sort(), self.searchedIds.sort())) {
                if (self.rowData.id !== this.archivedDataId) {
                    this.archiveBehavior(self.rowData, self.searchedIds);
                }
            } else {
                this.archiveBehavior(self.rowData, self.searchedIds);
            }
        }
    },
    mounted() {

        this.resetFormData();
    }
}
</script>

<style lang="scss" scoped>
.link-input-box::placeholder{
    text-align: right;
}
.link-icon {
    color: #1a73e8;
}

.invalid-feedback {
    font-size: 14px;
    height: 24px;
    margin: 0;
    //position: absolute;

}

.it-close {
    cursor: pointer;
}

.notice {
    font-size: 12px;
}

/*.custom-control-label {*/
/*    font-size: 18px;*/
/*    font-weight: normal;*/
/*    font-stretch: normal;*/
/*    font-style: normal;*/
/*    line-height: normal;*/
/*    letter-spacing: normal;*/
/*    text-align: right;*/
/*    color: #585858;*/
/*}*/

.radio-box {
    border: 0;
    padding-right: 0;
    height: 45px;
    line-height: 45px
}

.description-input-box {
    position: relative;
}

@media (min-width: 1199px) {
    //. {
    //    padding-left: 30px;
    //}
    //. {
    //    padding-right: 30px;
    //}
}

.string-box, .input-box {
    min-height: 45px !important;
    height: max-content;
    border-radius: 5px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.string-box {
    display: flex;
    align-items: center;
    background-color: #f8f8f8;
    font-size: 15px;
    font-weight: normal;
    font-stretch: normal;
    font-style: normal;
    line-height: 2.5;
    letter-spacing: -0.48px;
    text-align: right;
    color: #585858;
    border: unset !important;
    padding: 0 15px;
}

.custom-label {
    position: relative;
}

label {
    font-size: 16px;
    font-weight: normal;
    font-stretch: normal;
    font-style: normal;
    line-height: normal;
    letter-spacing: normal;
    text-align: right;
    color: #000;
}

.linked-text {
    list-style-type: none;
    padding: 0;
    margin: 0;
    width: 100%;
    display: flex;
}

/*.icon-external-link {*/
/*    color: #0E0EFF;*/
/*}*/

/*.icon-external-link:hover {*/
/*    cursor: pointer;*/
/*    color: red;*/
/*}*/

.required-icon {
    display: block;
    left: -8px;
    top: -3px;
    position: absolute;
    color: red;
    font-weight: bold;
}


button {
    color: white;
    border-radius: 5px;
    padding: 0 30px;
    margin: auto;
    height: 40px;
    line-height: 10px;
    border: 0;
    transition: all 0.2s ease;
}

/*.custom-control-label, .custom-control-input {*/
/*    cursor: pointer;*/
/*}*/

.description-box {
    position: relative;
}

.description-characters-count {
    position: absolute;
    height: 40px;
    top: 0%;
    bottom: 0%;
    margin-top: auto;
    margin-bottom: auto;
    left: 2px;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 30px;
    font-size: 12px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    line-height: normal;
    letter-spacing: normal;
    color: #585858;
    background-color: white;

}

.pricing-form-box-body {
    padding: 22px 0;
}

.pricing-form-box {
    width: 100%;
    direction: rtl;
    height: max-content;
    padding: 0 10px;
}

.modal > .modal-content > img {
    position: absolute;
    top: 0%;
    bottom: 0%;
    margin: auto;
    left: 0%;
    right: 0%
}

#alert {
    z-index: 50;
    border-radius: 5px;
    display: -webkit-box;
    display: -moz-box;
    display: -ms-flexbox;
    display: -webkit-flex;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: white;
    margin: auto;
    min-height: max-content;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}

/*.select-box {*/
/*    min-height: 45px !important;*/
/*    padding-top: 0;*/
/*    padding-bottom: 0;*/
/*    display: flex;*/
/*    align-items: center;*/
/*    justify-content: space-between;*/

/*    #guaranty {*/
/*        width: 100%;*/
/*    }*/
/*}*/

.it-arrow-left {
    font-size: 15px;
    color: gray;
}
</style>
