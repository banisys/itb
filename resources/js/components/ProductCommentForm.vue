<template>
    <div class="rounded bg-white border p-3 product-comment-form mt-4">
        <h3 class="box-title text-secondary mb-3">دیدگاه خود را برای ما ارسال فرمایید</h3>

        <template v-if="!success">
            <div class="row">
                <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-im-12">
                    <div class="form-group">
                    <textarea id="text" v-model="text" rows="6" name="text" class="form-control"
                              placeholder="دیدگاه خود را وارد کنید *"></textarea>
                    </div>
                </div>

                <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-im-12">
                    <div class="form-group">
                        <input type="text" :disabled="user !== null" v-model="name" id="name" name="name" class="form-control"
                               placeholder="نام و نام خانوادگی *" />
                    </div>
                </div>

                <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-im-12">
                    <div class="form-group">
                        <input type="email" :disabled="user !== null" v-model="email" id="email" name="email" class="form-control"
                               placeholder="ایمیل *" />
                    </div>
                </div>

                <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-im-12">
                    <div class="form-group">
                        <input type="url" v-model="website" id="website" name="website" class="form-control"
                               placeholder="وب سایت"/>
                    </div>
                </div>

                <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-im-12">
                    <div class="form-group row">
                        <label for="website" class="col-sm-7 col-form-label"><strong>به این محصول امتیاز دهید *</strong></label>
                        <div class="col-sm-5">
                            <div class="score">
                                <i v-for="i in 5" class="fa fa-star-o text-secondary us" @mouseover="onMouseOver(i)" @mouseout="onMouseOut"
                                   @click="onClick(i)"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <template v-if="!success">
                    <div class="col-xx-8 col-el-8 col-xl-8 col-lg-8 col-md-8 col-sm-none col-tm-none col-im-none">
                        <template v-if="recaptchaSitekey">
                            <div id="recaptchaContainer"></div>
                        </template>
                    </div>
                    <div class="col-xx-4 col-el-4 col-xl-4 col-lg-4 col-md-4 col-sm-12 col-tm-12 col-im-12">
                        <button class="btn btn-primary font-weight-bold btn-block" @click.prevent="submit" :disabled="loadingAjax">
                            ارسال دیدگاه
                        </button>
                    </div>
                </template>
            </div>
        </template>
        <template v-else>
            <div class="alert alert-success">با تشکر، نظر شما با موفقیت ثبت شد. پس از تایید نمایش داده خواهد شد.</div>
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
            user: {
                type: Object,
                default() {
                    return null;
                }
            },
            productId: {
                type: String,
                required: true,
            },
            recaptchaSitekey: {
                type: String,
                default() {
                    return '';
                }
            },
        },
        methods: {
            submit(e) {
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

                        //console.log(error.response);

                        /*let msg = '';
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
            onMouseOver(i) {
                let self = this;

                self.setScore(i);
            },
            onMouseOut() {
                let self = this;

                if (self.click === true) {
                    self.setScore(self.score);
                } else {
                    self.setScore(0);
                }
            },
            onClick(i) {
                let self = this;
                self.score = i;
                self.click = true;
                self.setScore(i);
            },
            setScore(score) {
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
            render() {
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
            renderWait: function () {
                let self = this;
                setTimeout(function () {
                    if (typeof grecaptcha !== 'undefined' && grecaptcha.render) self.render();
                    else self.renderWait();
                }, 200);
            },
            recaptchaCallback(token) {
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
<style scoped>
    .product-comment-form {
        max-width: 700px;
        margin: auto;
    }
</style>
