<template>
    <div class="mt-3">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-5">
                    <label for="start_at">تاریخ شروع</label>
                    <date-picker v-model="form.start_at" type="datetime" id="start_at"
                                 input-class="form-control en" :jumpMinute="5" round-minute></date-picker>
                    <template v-if="errors.hasError('start_at')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('start_at') }}
                        </div>
                    </template>
                </div>
                <div class="col-sm-2">
                    <label for="c-day">افزودن(روز)</label>
                    <div class="w-100 d-flex justify-content-center align-items-center">
                        <input type="number" v-model="days" id="c-day" class="form-control">
                        &nbsp;
                        <button @click="addDays()" class="btn btn-sm btn-primary">
                            <span class="fa fa-arrow-left"></span>
                        </button>
                    </div>
                </div>
                <div class="col-sm-5">
                    <label for="end_at">تاریخ پایان</label>
                    <date-picker v-model="form.end_at" type="datetime" id="end_at"
                                 input-class="form-control en" :jumpMinute="5" round-minute></date-picker>
                    <template v-if="errors.hasError('end_at')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('end_at') }}
                        </div>
                    </template>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-sm-4">
                    <label>
                        مبلغ قرارداد
                    </label>
                    <input type="number" v-model="form.amount" class="form-control"/>
                    <template v-if="errors.hasError('amount')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('amount') }}
                        </div>
                    </template>
                </div>
                <div class="col-sm-4">
                    <label>
                        نوع قرارداد
                    </label>
                    <div class="form-control d-flex justify-content-start align-items-center">
                        <div class="d-flex justify-content-start align-items-center cursor-pointer">
                            <input type="radio" v-model="form.contract_type" value="new" name="contract_type" id="new">
                            &nbsp;
                            <label for="new" class="m-0">
                                تمدیدی
                            </label>
                        </div>
                        &nbsp;
                        &nbsp;
                        <div class="d-flex justify-content-start align-items-center cursor-pointer">
                            <input type="radio" v-model="form.contract_type" value="renew" name="contract_type"
                                   id="renew">
                            &nbsp;
                            <label for="renew" class="m-0">
                                جدید
                            </label>
                        </div>
                    </div>
                    <template v-if="errors.hasError('contract_type')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('contract_type') }}
                        </div>
                    </template>
                </div>
                <div class="col-sm-4">
                    <label>
                        توضیحات
                    </label>
                    <input class="form-control" v-model="form.explain"/>
                    <template v-if="errors.hasError('explain')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('explain') }}
                        </div>
                    </template>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 mt-3 dropify-box">
                    <label>آپلود تصویر(موبایل)</label>
                    <!--          <div v-if="showFileInput">-->
                    <!--            <input type="file" class="dropify" :class="'mobile_image_file'"-->
                    <!--                   data-show-loader="false"/>-->
                    <vue-dropify v-model="form.mobile_image" :src="default_mobile_image"></vue-dropify>
                    <!--          </div>-->
                    <template v-if="errors.hasError('mobile_image_file')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('mobile_image_file') }}
                        </div>
                    </template>
                </div>
                <div class="col-sm-6 mt-3 dropify-box">
                    <label>آپلود تصویر(دسکتاپ)</label>
                    <!--------------->
                    <!--          <div v-if="showFileInput">-->
                    <!--            <input type="file" class="dropify" :class="'desktop_image_file'"-->
                    <!--                   data-show-loader="false"/>-->
                    <vue-dropify v-model="form.desktop_image" :src="default_desktop_image"></vue-dropify>
                    <!--          </div>-->
                    <!--------------->
                    <template v-if="errors.hasError('desktop_image_file')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('desktop_image_file') }}
                        </div>
                    </template>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-sm-6">
                    <label>لینک تصویر</label>
                    <input type="url" v-model="form.link" class="form-control">
                    <template v-if="errors.hasError('link')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('link') }}
                        </div>
                    </template>
                </div>
                <div class="col-sm-6">
                    <label>نوع باز شدن تصویر</label>
                    <div class="form-control d-flex justify-content-start align-items-center">
                        <div class="d-flex justify-content-start align-items-center cursor-pointer">
                            <input type="radio" name="link_target" v-model="form.link_target" value="null" id="normal">
                            &nbsp;
                            <label for="normal" class="m-0">
                                عادی
                            </label>
                        </div>
                        &nbsp;
                        &nbsp;
                        <div class="d-flex justify-content-start align-items-center cursor-pointer">
                            <input type="radio" name="link_target" v-model="form.link_target" value="_blank"
                                   id="_blank">
                            &nbsp;
                            <label for="_blank" class="m-0">
                                در تب جدید
                            </label>
                        </div>
                    </div>
                    <template v-if="errors.hasError('link_target')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('link_target') }}
                        </div>
                    </template>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>عنوان تصویر</label>
                        <input
                            v-model="form.title"
                            type="text"
                            class="form-control">
                        <template v-if="errors.hasError('title')">
                            <div class="invalid-feedback mb-1 d-block">
                                {{ errors.first('title') }}
                            </div>
                        </template>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>متن جایگزین</label>
                        <input
                            v-model="form.alt"
                            type="text"
                            class="form-control">
                        <template v-if="errors.hasError('alt')">
                            <div class="invalid-feedback mb-1 d-block">
                                {{ errors.first('alt') }}
                            </div>
                        </template>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <label>ربات ها</label>
                    <div class="form-control d-flex justify-content-start align-items-center">
                        <div class="d-flex justify-content-start align-items-center cursor-pointer">
                            <input type="radio" v-model="form.rel" name="rel" value="nofollow" id="nofollow">
                            &nbsp;
                            <label for="nofollow" class="m-0">
                                nofollow
                            </label>
                        </div>
                        &nbsp;
                        &nbsp;
                        <div class="d-flex justify-content-start align-items-center cursor-pointer">
                            <input type="radio" v-model="form.rel" name="rel" value="noopener" id="noopener">
                            &nbsp;
                            <label for="noopener" class="m-0">
                                noopener
                            </label>
                        </div>
                        &nbsp;
                        &nbsp;
                        <div class="d-flex justify-content-start align-items-center cursor-pointer">
                            <input type="radio" v-model="form.rel" name="rel" value="nofollow noopener"
                                   id="nofollow-noopener">
                            &nbsp;
                            <label for="nofollow-noopener" class="m-0">
                                nofollow noopener
                            </label>
                        </div>
                    </div>
                    <template v-if="errors.hasError('rel')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('rel') }}
                        </div>
                    </template>
                </div>
                <div class="col-sm-6">
                    <label>وضعیت انتشار</label>
                    <div class="form-control d-flex justify-content-start align-items-center">
                        <div class="d-flex justify-content-start align-items-center cursor-pointer">
                            <input type="radio" name="active" v-model="form.active" value="1" id="active0">
                            &nbsp;
                            <label for="active0" class="m-0">
                                در حالت انتشار
                            </label>
                        </div>
                        &nbsp;
                        &nbsp;
                        <div class="d-flex justify-content-start align-items-center cursor-pointer">
                            <input type="radio" name="active" v-model="form.active" value="0" id="active1">
                            &nbsp;
                            <label for="active1" class="m-0">
                                در حالت پنهان
                            </label>
                        </div>
                    </div>
                    <template v-if="errors.hasError('active')">
                        <div class="invalid-feedback mb-1 d-block">
                            {{ errors.first('active') }}
                        </div>
                    </template>
                </div>
            </div>
        </div>
        <div class="col-sm-12 mt-3">
            <button type="button" class="btn btn-secondary mr-2"
                    data-dismiss="modal">
                انصراف
            </button>
            <!--
            <button @click="onDestroy()" type="button" class="btn btn-danger mr-2"
                    data-dismiss="modal">
              <span class="fa fa-trash"></span>
            </button>
            -->
            <button type="submit" @click="onSubmit" class="btn btn-success">
                ذخیره
            </button>
        </div>
    </div>
</template>

<script>
import axiosMixin from "../../../common/axiosMixin";
import mySelect from "../../../common/mySelect";
import VueDropify from "vue-dropify"
import Jallali from 'jalaali-js'

let jalaali = Jallali
export default {
    props: ['currentData', 'user'],
    name: "create",
    components: {mySelect, datePicker: () => import('vue-persian-datetime-picker'), VueDropify},
    mixins: [axiosMixin],
    data() {
        return {
            showFileInput: true,
            days: 10,
            form: {
                start_at: null,
                end_at: null,
                amount: null,
                contract_type: null,
                explain: null,
                link: null,
                title: null,
                hasImage: false,
                rel: 'nofollow noopener',
                link_target: '_blank',
                active: 1,
                mobile_image: '',
                desktop_image: ''
            },
            default_desktop_image: '',
            default_mobile_image: ''
        }
    },
    computed: {
        endAt() {
            return this.form.end_at;
        }
    },
    methods: {
        strDateToDays(strDate) {
            let allDays = strDate.split('/');
            return jalaali.j2d(parseInt(allDays[0]), parseInt(allDays[1]), parseInt(allDays[2]));
        },
        daysToStrFormattedDate(days) {
            let formatted = jalaali.d2j(days + parseInt(this.days)) // { jy: 1395, jm: 1, jd: 23 }
            return formatted['jy'] + '/' + formatted['jm'] + '/' + formatted['jd'];
        },
        addDays() {
            if (this.form.start_at && this.days) {
                let f = this.form.start_at.split(' ');
                let allDays = this.strDateToDays(f[0]);
                let str = this.daysToStrFormattedDate(allDays + parseInt(this.days));
                this.form.end_at = str + ' ' + f[1];
            }
        },
        async onSubmit() {
            // let mobileImageFile = $('.mobile_image_file')[0].files[0];
            // let desktopImageFile = $('.desktop_image_file')[0].files[0];
            let mobileImageFile = this.form.mobile_image[0]
            let desktopImageFile = this.form.desktop_image[0]
            let messages = [];
            if (!this.hasImage) {
                if (typeof mobileImageFile === "undefined" || typeof desktopImageFile === 'undefined') {
                    messages.push('انتخاب تصاویر الزامی است!');
                }
            }
            let formData = new FormData();
            formData.append('mobile_image_file', mobileImageFile);
            formData.append('desktop_image_file', desktopImageFile);
            Object.entries(this.form).forEach(([key, value]) => {
                formData.append(key, value);
            });
            let url = this.$root.siteUrl + 'admin/' + 'slider-services/';
            if (!this.currentData) {
                url = url + this.user.id + '/store'
            } else {
                url = url + this.currentData.id + '/update'
            }
            let result = await this.onAxios(url, 'post', formData)
            if (result.status === 200) {
                this.$root.$data.toastr.success('اطلاعات با موفقیت ذخیره شد!');
                this.$emit('close');
            } else {
                this.onError(result.response)
            }
        },
        /**************************************/
    },
    watch: {
        currentData: {
            handler(v) {
                if (v) {
                    this.form.start_at = v.start_at
                    this.form.end_at = v.end_at
                    this.form.amount = v.amount
                    this.form.contract_type = v.contract_type
                    this.form.explain = v.explain
                    this.form.link = v.link
                    this.form.active = v.active
                    this.form.title = v.content.title
                    this.form.link = v.content.link
                    this.form.link_target = !v.content.link_target ? 'null' : v.content.link_target
                    this.form.alt = v.content.alt
                    this.form.rel = v.content.rel
                    this.hasImage = true;
                    this.showFileInput = false;
                    this.form.mobile_image = v.content['direction'] + v.content['mobile_image_file']['main']
                    this.form.desktop_image = v.content['direction'] + v.content['desktop_image_file']['main']
                    this.default_mobile_image = v.content['direction'] + v.content['mobile_image_file']['main']
                    this.default_desktop_image = v.content['direction'] + v.content['mobile_image_file']['main']
                    // setTimeout(() => {
                    //   this.showFileInput = true;
                    //   setTimeout(() => {
                    //     $('.mobile_image_file').attr("data-default-file", v.content['direction'] + v.content['mobile_image_file']['main']);
                    //     $('.desktop_image_file').attr("data-default-file", v.content['direction'] + v.content['desktop_image_file']['main']);
                    //     $('.dropify').dropify();
                    //   }, 50)
                    // }, 50);
                } else {
                    this.form = {
                        start_at: null,
                        end_at: null,
                        amount: null,
                        contract_type: null,
                        explain: null,
                        link: null,
                        title: null,
                        hasImage: false,
                        rel: 'nofollow noopener',
                        link_target: '_blank',
                        active: 1
                    };
                    this.showFileInput = false;
                    // setTimeout(() => {
                    //   this.showFileInput = true;
                    //   setTimeout(() => {
                    //     $('.mobile_image_file').removeAttr("data-default-file");
                    //     $('.desktop_image_file').removeAttr("data-default-file");
                    //     $('.dropify').dropify();
                    //   }, 50)
                    // }, 50);
                }
            },
            deep: true
        }
        // endAt: {
        //   handler(v) {
        //     if (v && this.form.start_at) {
        //       let allStartDays = this.strDateToDays(this.form.start_at.split(' ')[0]);
        //       let allEndDays = this.strDateToDays(v.split(' ')[0]);
        //       if (allEndDays > allStartDays) {
        //         this.days = allEndDays - allStartDays;
        //       }
        //     }
        //   },
        //   deep: true
        // }
    },
    mounted() {
        // setTimeout(() => {
        //   $('.dropify').dropify();
        // }, 50)
    }
}
</script>

<style>
/***********move to public css**********/
.vpd-icon-btn {
    margin: 0 !important;
    border-radius: 5px;
}

.cursor-pointer {
    cursor: pointer;
}
</style>
