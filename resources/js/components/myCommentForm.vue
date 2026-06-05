<template>
    <div class="comment-form">
        <template v-if="!showForm">
            <p class="text-center">
                <button class="btn btn-info btn-lg" @click="showForm = !showForm"><i class="fa fa-commenting"></i>
                    شما هم نظرتان را ارسال کنید
                </button>
            </p>
        </template>
        <template v-else>
            <div class="card">
                <div class="card-header">شما هم نظرتان را ارسال کنید</div>
                <div class="card-body">
                    <div v-if="!success" class="row">

                        <div class="col-12">
                            <div class="form-group row">
                                <label for="name" class="col-sm-4 col-form-label"><strong>نام و نام خانوادگی
                                    <span class="text-danger">*</span></strong></label>
                                <div class="col-sm-8">
                                    <input type="text" :disabled="user !== null" v-model="name" id="name" name="name" class="form-control" placeholder="نام و نام خانوادگی" />
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group row">
                                <label for="email" class="col-sm-4 col-form-label"><strong>ایمیل
                                    <span class="text-danger">*</span></strong></label>
                                <div class="col-sm-8">
                                    <input type="email" :disabled="user !== null" v-model="email" id="email" name="email" class="form-control en" placeholder="ایمیل" />
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group row">
                                <label for="website" class="col-sm-4 col-form-label"><strong>وب سایت
                                    </strong></label>
                                <div class="col-sm-8">
                                    <input type="url" v-model="website" id="website" name="website" class="form-control en" placeholder="http://" />
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group row">
                                <label for="website" class="col-sm-4 col-form-label"><strong>امتیاز
                                    <span class="text-danger">*</span></strong></label>
                                <div class="col-sm-8">
                                    <div class="score">
                                        <i v-for="i in 5" class="fa fa-star-o text-secondary us" @mouseover="onMouseOver(i)" @mouseout="onMouseOut" @click="onClick(i)"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group row">
                                <label for="text" class="col-sm-4 col-form-label"><strong>متن
                                    <span class="text-danger">*</span></strong></label>
                                <div class="col-sm-8">
                                    <textarea id="text" v-model="text" rows="6" name="text" class="form-control" placeholder="نظرتان را اینجا بنویسید"></textarea>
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
                        <div class="alert alert-success">با تشکر، نظر شما با موفقیت ثبت شد. پس از تایید نمایش داده خواهد شد.</div>
                    </div>
                </div>
                <div v-if="!success" class="card-footer">
                    <div class="row no-gutters form-buttons">
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
                            <button class="btn btn-primary" @click.prevent="submit" :disabled="loadingAjax">
                                <i class="fa fa-rocket"></i> ارسال</button>
                        </div>
                    </div>
                </div>
            </div>
        </template>


        <div v-if="loadingAjax" class="loading-ajax">در حال ارسال اطلاعات...</div>
    </div>
</template>

<script>
    import Vue from 'vue';

    import VueSweetAlert from 'vue-sweetalert2';
    Vue.use(VueSweetAlert);

    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                widgetId: false,
                showForm: true,
                loadingAjax: false,
                success: false,

                commentable_id: self.productId,
                commentable_type: 'product',
                name: '',
                email: '',
                website: '',
                text: '',
                score: 0,
               'g-recaptcha-response': '',
            };
        },
        props: {
            'user': Object,
            'product-id': String,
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
                if (!self.text || !self.name || !self.email || self.score === 0) {
                    self.$swal({title: 'تکمیل فیلدهای ستاره دار الزامی است!', icon: 'error', confirmButtonText: 'بستن'});
                    //self.appendCaptcha();
                    self.loadingAjax = false;
                    return;
                }

                if (self.recaptchaSitekey && typeof e !== 'string') {
                    self.loadingAjax = false;
                    grecaptcha.execute();
                    return false;
                }



                let data = {
                    commentable_id: self.commentable_id,
                    commentable_type: self.commentable_type,
                    name: self.name,
                    email: self.email,
                    website: self.website,
                    text: self.text,
                    score: self.score,
                    'g-recaptcha-response': self['g-recaptcha-response'],
                };

                //console.log('2');

                // Request//
                axios['post'](self.$root.siteUrl + 'comments', data)
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.success = true;

                        self.$swal('با تشکر، نظر شما با موفقیت ثبت شد. پس از تایید نمایش داده خواهد شد.', '', 'success');

                        //$('#form-comment .card-footer').hide();
                        //$('#recaptcha').hide();
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        self.$root.fireError(error);
                        /*//console.log(error.response);

                        let msg = '';
                        if (error.response && error.response.data && error.response.data.errors) {
                            if (error.response.data.errors.email) {
                                msg = 'آدرس "ایمیل" وارد شده معتبر نیست.';
                            }
                            if (error.response.data.errors.website) {
                                msg = 'آدرس "وب سایت" وارد شده معتبر نیست.';
                            }
                        }

                        if (error.response && error.response.data && error.response.data.message) {
                            msg = error.response.data.message;
                        }

                        self.$swal('متاسفانه یک خطا رخ داد!', msg, 'error');*/
                    });
            },
            onMouseOver (i) {
                let self = this;

                self.setScore(i);
            },
            onMouseOut () {
                let self = this;

                if (self.click === true) {
                    self.setScore(self.score);
                }
                else {
                    self.setScore(0);
                }
            },
            onClick (i) {
                let self = this;
                self.score = i;
                self.click = true;
                self.setScore(i);
            },
            setScore (score) {
                let self = this;

                // Reset
                let jel = jQuery('.score i.us');
                jel.attr('class', 'fa fa-star-o text-secondary us');

                let i, el;

                for (i = 0; i < parseInt(score); i++) {
                    el = jel[i];
                    jQuery(el).attr('class', 'fa fa-star text-warning us');
                }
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
        mounted: function () {
            let self = this;
            //window.C = this;

            if (self.user) {
                self.name = self.user.name;
                self.email = self.user.email;
            }
            //////
            //console.log(self.recaptchaSitekey);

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
