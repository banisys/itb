<template>
    <div class="pb-3">
        <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'ربات قیمت خوان'"/>
        <div class="w-100 overflow-auto">
            <div class="alert-box bg-light-gray bg-light-gray mt-1 text-left mt-3">
                ربات قیمت خوان بطور خودکار قیمت کالاهای شما را از وب سایتتان خوانده و بروزرسانی می کند. در این صورت دیگر
                نیازی به بروزرسانی دستی قیمت کالاهایتان نخواهید داشت. پس از ارسال درخواست، باید منتظر بمانید
                تا درخواست شما توسط کارشناسان آی تی بازار بررسی و تایید شود.
            </div>
        </div>


        <template v-if="canCreatePrice">
            <template v-if="botDetails">
                <div class="card-1 mt-3">
                    <div class="card-body-1">
                        <template v-if="botDetails['status'] === 'p'">
                            <div class="alert alert-info">
                                درخواست شما برای استفاده از ربات ارسال شد، لطفا منتظر پاسخ باشید. اگر روند درخواست شما
                                طولانی شده، با واحد پشتیبانی
                                (
                                43000031-021
                                داخلی
                                2
                                )
                                بگیرید.
                            </div>
                        </template>
                        <template v-else-if="botDetails['status'] === 'r'">
                            <div class="w-100 overflow-auto">
                                <div class="alert-box alert-danger">
                                    درخواست شما برای استفاده از ربات رد شد، اگر فکر می کنید خطایی رخ داده است، لطفا با
                                    واحد
                                    پشتیبانی

                                    (
                                    43000031-021
                                    داخلی
                                    2
                                    )

                                    تماس بگیرید.
                                </div>
                                <div class="alert-box mt-3 alert-danger">
                                    دلیل رد درخواست:
                                    &nbsp;
                                    {{ botDetails['comment'] }}
                                </div>
                            </div>
                        </template>
                        <template v-else>
                            <div class="w-100 overflow-auto">
                                <div class="alert-box alert-success">
                                    ربات شما فعال است و هر

                                    {{ botDetails['period'] }}

                                    ساعت یکبار قیمت های شما را از وبسایت

                                    {{ website }}

                                    می خواند
                                    اگر اینطور نیست، از مدیر سرورتان بخواهید آی پی

                                    {{ ip }}

                                    را در لیست سفید فایروال قرار دهد.
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
            <template v-if="website">
                <div v-if="!botDetails || botDetails && botDetails['status'] !== 'r'">
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 mt-3 col-md-12 col-sm-12">
                            <div class="form-group mb-0">
                                <label class="custom-label">
                                    واحد پول (تومان)
                                </label>
                                <br>
                                <div class="d-flex justify-content-center align-items-center">
                                    <!--                            <div class="invalid-feedback">-->
                                    <!--                                <span v-if="errors.hasErrors('status')">-->
                                    <!--                                     {{ errors.first('status') }}-->
                                    <!--                                </span>-->
                                    <!--                            </div>-->

                                    <my-select
                                        :value="botDetails ? botDetails.currency : null"
                                        class="input-box w-100"
                                        :vSelectData="reformatVSelectData('برای انتخاب واحد پول کلید کنید..',currency,false,false)"
                                        @change="v => onFilter(v)"
                                    />

                                    &nbsp;
                                    <div class="position-relative more-info-container">
                                        <div class="more-info more-info-top position-absolute">
                                            تعیین کنید که قیمت های ثبت شده در سایت شما بر حسب ریال است یا تومان
                                        </div>
                                        <span class="it it-info-outline-icon"></span>
                                    </div>
                                </div>
                            </div>
                            <template v-if="errors.hasError('currency')">
                                <div class="invalid-feedback mb-1">
                                    {{ errors.first('currency') }}
                                </div>
                            </template>
                        </div>
                        <div class="col-xl-6 col-lg-6 mt-3 col-md-12 col-sm-12">
                            <label class="custom-label">
                                زمانبندی ربات (ساعت)
                            </label>
                            <br>
                            <div class="d-flex justify-content-center align-items-center">
                                <!--                            :min="6" max="666" step="1"-->
                                <!--                            <input type="text" class="form-control input-box">-->
                                <input
                                    :type="inputType"
                                    :disabled="disabled"
                                    :style="[disabled ? {backgroundColor: '#eeeeee'} : '']"
                                    class="form-control"
                                    type="text"
                                    v-model="numValue"
                                    @blur="isNumInputActive = false"
                                    @focus="isNumInputActive = true"/>
                                &nbsp;
                                <div class="position-relative more-info-container">
                                    <div class="more-info more-info-top position-absolute">
                                        تعیین کنید که ربات هر چند ساعت یک بار وبسایت شما را برای قیمت ها بررسی کند
                                    </div>
                                    <span class="it it-info-outline-icon"></span>
                                </div>
                            </div>
                            <template v-if="errors.hasError('period')">
                                <div class="invalid-feedback mb-1">
                                    {{ errors.first('period') }}
                                </div>
                            </template>
                        </div>
                        <div class="col-md-12 col-sm-12 mt-4">
                            <div class="form-group">
                                <button @click="handelSubmit()" class="btn blue-btn" type="submit" name="save"
                                        value="apply">
                                    ذخیره
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <template v-else>
                <div class="w-100 overflow-auto">
                    <div class="alert-box bg-light-gray light-yellow-bg-color mt-1 text-left mt-3">
                        به دلیل ثبت نشدن آدرس وبسایت برای شما،
                        ارسال درخواست فعال سازی ربات غیر فعال می باشد، در صورتی که وبسایت دارید برای ثبت آدرس وبسایت با
                        پشتیبانی
                        (
                        43000031-021
                        داخلی
                        2
                        )
                        تماس حاصل فرمایید.
                    </div>
                </div>
            </template>
        </template>
        <template v-else>
            <div class="w-100 overflow-auto">
                <template v-for="item in alerts">
                    <div class="alert-box bg-light-gray mt-3">
                        {{ item.text }}
                    </div>
                </template>
            </div>
        </template>
    </div>
</template>

<script>
import axios from "axios";
import panelHeader from "../components/panelHeader";
import mySelect from "../../../common/mySelect";
import errorBag from "../errorbag";

export default {
    components: {panelHeader, mySelect},
    data() {
        return {
            disabled: false,
            isNumInputActive: false,
            inputType: 'text',
            errors: new errorBag,
            website: null,
            currency: [
                {
                    text: 'ریال',
                    value: 'r',
                },
                {
                    text: 'تومان',
                    value: 't',
                }
            ],
            alerts: [],
            botDetails: null,
            canCreatePrice: false,
            ip: null,
            data: {
                currency: null,
                period: 6,
            }
        }
    },
    name: "bot",
    computed: {
        numValue: {
            get: function () {
                //inputType
                if (this.isNumInputActive) {
                    this.inputType = 'number';
                    //return this.data.period.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,")
                    return this.data.period;
                } else {
                    this.inputType = 'text';
                    if (this.data.period < 6) {
                        this.data.period = 6;
                    }
                    return this.data.period.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,") + " ساعت یکبار "
                }
            },
            set: function (modifiedValue) {
                let newValue = parseFloat(modifiedValue.replace(/[^\d\.]/g, ""))
                if (isNaN(newValue)) {
                    newValue = 0
                }
                this.data.period = newValue;
            }
        },
    },
    methods: {
        onFilter(v) {
            this.data.currency = v;
        },
        reformatVSelectData(placeholder, data, type, clearable) {
            const vSelectData = {
                placeholder: '',
                clearable: clearable,
                multiple: type,
                searchable: false,
                components: {
                    mySelect,
                    Deselect: {
                        render: createElement => createElement('span', {
                            attrs: {class: 'it it-close select-close-icon'}
                        },),
                    },
                },
                options: {
                    format: {
                        optionLabelName: 'text',
                        optionValueName: 'value',
                    },
                    data: [
                        {text: '1', value: 1},
                    ]
                },
                pagination: false,// or pagination:false
            };
            vSelectData.placeholder = placeholder;
            vSelectData.options.data = data;
            return vSelectData;
        },

        async getPageData() {
            try {
                this.$root.$data.generalLoadingMode = true;
                let response = await axios.get('get-bot-infos');
                this.$root.$data.generalLoadingMode = false;
                this.alerts = response.data.alerts;
                this.botDetails = response.data.botDetails;
                this.website = response.data.website;
                this.ip = response.data.ip;
                this.canCreatePrice = response.data.canCreatePrice;
                if (this.botDetails) {
                    this.data.period = this.botDetails.period;
                    this.data.currency = this.botDetails.currency;
                }
            }catch (e) {
                this.$root.checkAuthorized(e);
            }
        },


        async handelSubmit() {
            try {
                let url = '';
                if (!this.botDetails) {
                    url = 'set-bot'
                } else {
                    url = 'update-bot'
                }
                this.$root.$data.generalLoadingMode = true;
                let response = await axios.post(url, this.data);
                this.$root.$data.toastr.success(response.data.message);
                await this.getPageData();
                this.$root.$data.generalLoadingMode = false;
            } catch (error) {
                this.$root.checkAuthorized(error);
                this.$root.$data.generalLoadingMode = false;
                if (error.response && error.response.status === 422) {
                    const errors = error.response.data.errors;
                    this.errors.setErrors(errors);
                } else if (error.response.status === 403) {
                    this.$root.$data.toastr.error(error.response.data.message);
                } else {
                    this.$root.$data.toastr.error('خطای غیر منتظره !');
                }
            }
        },

        /*
        async updateBot() {
            this.$root.$data.generalLoadingMode = true;
            let response = await axios.post('bot',this.data);
            this.$root.toastr.success(response.data.title);
            this.$root.$data.generalLoadingMode = false;
        },
        */
        // updateBot

    },
    props: {
        currentRouteData: {
            type: Object,
            default() {
                return null;
            },
        },
    },
    mounted() {
        this.getPageData();
    },
}
</script>

<style lang="scss" scoped>
.more-info-bottom {
    top: 55px;
    left: -10px;

    &::before {
        content: "";
        font-weight: bold;
        position: absolute;
        top: -9px;
        z-index: 100;
        left: 15px;
        border-left: 10px solid;
        border-right: 10px solid #fff;
        border-top: 9px solid #0282b2;
        transform: rotate(180deg);
    }

}

.more-info-top {
    bottom: 55px;
    left: -10px;

    &::before {
        content: "";
        font-weight: bold;
        position: absolute;
        bottom: -9px;
        z-index: 100;
        left: 15px;
        border-left: 10px solid transparent;
        border-right: 10px solid transparent;
        border-top: 9px solid #0282b2;
    }
}

.more-info {
    transition: all 0.5s ease;
    opacity: 0;
    width: 250px;
    box-shadow: 3px 4px 10px 1px rgba(0, 0, 0, 0.25);
    background-color: #0282b2;
    color: white;
    padding: 15px 10px;
    border-radius: 5px;
}

.more-info-container {
    transition: all 0.5s ease;
    overflow: hidden;
    cursor: pointer;
    width: 35px;

    &:hover {
        overflow: unset;

        .more-info {
            opacity: 1;
        }
    }
}


.it-info-outline-icon {
    font-size: 30px;
    color: #0282b2;
}

.form-control {
    height: 45px;
}

.list-group {
    list-style-type: none;
}
</style>
