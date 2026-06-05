<template>
    <div class="comment-form">
        <div class="card">
            <div class="card-header">برای تماس با {{ seller.store_name }} از فرم زیر استفاده کنید.</div>
            <div class="card-body">
                <div v-if="!success" class="row">

                    <div class="col-12">
                        <div class="form-group row">
                            <label for="name" class="col-sm-4 col-form-label"><strong>نام و نام خانوادگی
                                <span class="text-danger">*</span></strong></label>
                            <div class="col-sm-8">
                                <input :disabled="user !== null" type="text" v-model="name" id="name" name="name" class="form-control"
                                       placeholder="نام و نام خانوادگی"/>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group row">
                            <label for="email" class="col-sm-4 col-form-label"><strong>ایمیل
                                <span class="text-danger">*</span></strong></label>
                            <div class="col-sm-8">
                                <input :disabled="user !== null" type="email" v-model="email" id="email" name="email" class="form-control en"
                                       placeholder="ایمیل"/>
                            </div>
                        </div>
                    </div>

                    <!--
                    <div class="col-12">
                        <div class="form-group row">
                            <label for="website" class="col-sm-4 col-form-label"><strong>وب سایت</strong></label>
                            <div class="col-sm-8">
                                <input type="url" v-model="website" id="website" name="website" class="form-control en"
                                       placeholder="http://"/>
                            </div>
                        </div>
                    </div>
                    -->

                    <div class="col-12">
                        <div class="form-group row">
                            <label for="mobile" class="col-sm-4 col-form-label"><strong>موبایل</strong></label>
                            <div class="col-sm-8">
                                <input type="text" v-model="mobile" id="mobile" name="mobile" class="form-control"
                                       placeholder="موبایل"/>
                            </div>
                        </div>
                    </div>

                    <!--<div class="col-12">
                        <div class="form-group row">
                            <label for="address" class="col-sm-4 col-form-label"><strong>آدرس</strong></label>
                            <div class="col-sm-8">
                                <textarea v-model="address" id="address" name="address" class="form-control"
                                          placeholder="آدرس"></textarea>
                            </div>
                        </div>
                    </div>-->

                    <!--<div class="col-12">
                        <div class="form-group row">
                            <label for="tel" class="col-sm-4 col-form-label"><strong>تلفن</strong></label>
                            <div class="col-sm-8">
                                <input type="text" v-model="tel" id="tel" name="tel" class="form-control"
                                       placeholder="تلفن"/>
                            </div>
                        </div>
                    </div>-->

                    <div class="col-12">
                        <div class="form-group row">
                            <label for="subject" class="col-sm-4 col-form-label"><strong>موضوع پیام
                                <span class="text-danger">*</span></strong></label>
                            <div class="col-sm-8">
                                <input type="text" v-model="subject" id="subject" name="subject" class="form-control"
                                       placeholder="موضوع پیام"/>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="form-group row">
                            <label for="text" class="col-sm-4 col-form-label"><strong>متن پیام
                                <span class="text-danger">*</span></strong></label>
                            <div class="col-sm-8">
                                <textarea v-model="text" id="text" name="text" class="form-control" rows="10"
                                          placeholder="متن پیام"></textarea>
                            </div>
                        </div>
                    </div>

                    <div v-if="recaptchaSitekey" class="col-12">
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label"></label>
                            <div class="col-sm-8">
                                <div id="recaptchaContainer"></div>
                            </div>
                        </div>
                    </div>

                </div>
                <div v-else>
                    <div class="alert alert-success">پیام شما با موفقیت برای فروشنده ارسال شد.</div>
                </div>
            </div>
            <div v-if="!success" class="card-footer">
                <div class="row no-gutters form-buttons">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12" id="recaptchaButtonContainer">
                        <button class="btn btn-primary" :disabled="loadingAjax" @click.prevent="submit">
                            <i class="fa fa-rocket"></i> ارسال</button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="loadingAjax" class="loading-ajax">در حال ارسال اطلاعات...</div>
    </div>
</template>

<script>
    import Vue from 'vue';

    import VueSweetAlert from 'vue-sweetalert2';
    Vue.use(VueSweetAlert);

    export default {
        name: "my-seller-message-form",
        data () {
            let self = this;

            return {
                widgetId: false,
                loadingAjax: false,
                success: false,

                name: '',
                email: '',
                website: '',
                mobile: '',
                address: '',
                tel: '',
                subject: '',
                text: '',
                'g-recaptcha-response': '',
            };
        },
        props: {
            'user': {
                type: Object,
                default () {
                    return null;
                }
            },
            'seller': {
                type: Object,
                required: true,
            },
            'recaptcha-sitekey': {
                type: String,
                default () {
                    return '';
                }
            },
        },
        methods: {
            submit (e) {
                let self = this;
                self.loadingAjax = true;

                // Form validation
                if (!self.text || !self.name || !self.email || !self.subject) {
                    self.$swal({title: 'تکمیل فیلدهای ستاره دار الزامی است!', icon: 'error', confirmButtonText: 'بستن'});
                    self.loadingAjax = false;
                    return false;
                }

                if (self.recaptchaSitekey && typeof e !== 'string') {
                    self.loadingAjax = false;
                    grecaptcha.execute();
                    return false;
                }


                let data = {
                    name: self.name,
                    email: self.email,
                    website: self.website,
                    mobile: self.mobile,
                    address: self.address,
                    tel: self.tel,
                    subject: self.subject,
                    text: self.text,
                    seller_id: self.seller.id,
                    'g-recaptcha-response': self['g-recaptcha-response'],
                };


                // Send Request ///
                axios['post'](self.$root.siteUrl + 'messages', data)
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.success = true;

                        self.$swal('پیام شما با موفقیت برای فروشنده ارسال شد.', '', 'success');
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        let msg = '';
                        let errors = [];
                        if (error.response && error.response.data && error.response.data.errors) {
                            for (let attr in error.response.data.errors) {
                                errors.push(error.response.data.errors[attr]);
                            }

                            msg = errors.join('<br />');
                        }

                        self.$swal('متاسفانه یک خطا رخ داد!', msg, 'error');
                    });
            },
            render () {
                let self = this;
                self.widgetId = grecaptcha.render('recaptchaContainer', {
                    sitekey: self.recaptchaSitekey,
                    size: 'invisible',
                    badge: 'inline',
                    callback: token => {
                        self.recaptchaCallback(token);
                        grecaptcha.reset(self.widgetId);
                    }
                });
                self.loaded = true;
            },
            renderWait: function() {
                let self = this;
                setTimeout(function() {
                    if (typeof grecaptcha !== 'undefined' && grecaptcha.render) self.render();
                    else self.renderWait();
                }, 200);
            },
            recaptchaCallback (token) {
                let self = this;

                self['g-recaptcha-response'] = token;
                self.submit(token);
            }
        },
        mounted () {
            let self = this;

            if (self.user) {
                self.name = self.user.name;
                self.email = self.user.email;
                self.mobile = self.user.mobile;
            }

            if (self.recaptchaSitekey) {
                if (typeof grecaptcha === 'undefined' || !grecaptcha.render) {
                    self.renderWait();
                } else {
                    self.render();
                }
            }
        }
    }
</script>

<style scoped>

</style>