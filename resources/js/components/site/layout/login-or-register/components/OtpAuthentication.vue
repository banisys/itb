<template>
    <div class="form-group otp-container position-relative">
        <div style="min-height: 250px;height: max-content" class="d-flex flex-column">
            <template v-if="message && messageType">
                <div class="alert text-center num-fa" :class="messageType === 'alert-danger' ? 'alert-danger' : ''"
                     v-html="message">
                </div>
            </template>
            <!--------------------------------------------------->
            <OtpForm ref="otpForm" :errors="errors"
                     :show="mode === 'verify-mobile' || mode === 'resend-check-user' || mode === 'verify-email' || mode === 'resend-choose-email'"
                     :change-text="mode === 'verify-mobile' ? ' تغییر شماره موبایل' : ' تغییر ایمیل'"
                     :change-text-timer-disabled="mode !== 'verify-mobile'" @errors="(e) => { this.errors = e }"
                     @onOk="onOk"
                     @resend="onResend" @timer="(v) => { this.timer = v }" @change="onMobileChange"/>
            <!--------------------------------------------------->
            <ChooseEmail :show="mode === 'choose-email'" ref="chooseEmailModal" :emails="emails" @onOk="onEmailVerify"
                         @onCancel="onEmailVerify" :timer="timer"/>
            <!--------------------------------------------------->
            <div v-if="mode === 'check-user' || mode === 'has-password'" class="d-flex otp-input-box position-relative">
                <div class="mobile-input-box w-100">
                    <input @keydown="(e) => onReset(e)" dir="ltr" v-model="mobile" type="tel"
                           class="form-control num-fa" required
                           autocomplete="tel" autofocus placeholder="0912****567"/>
                </div>
                <div class="mobile-icon-box position-absolute d-flex justify-content-center align-items-center">
                    <span class="it it-mobile"></span>
                </div>
            </div>
            <!--------------------------------------------------->
            <div v-if="mode === 'has-password'" class="form-group text-left form-group-password">
                <div class="d-flex otp-input-box position-relative mt-3">
                    <div class="mobile-input-box w-100">
                        <input v-model="password" :type="passwordType" class="form-control" name="password" required
                               placeholder="رمز عبور کنونی" autocomplete="off">
                    </div>
                    <div class="mobile-icon-box position-absolute d-flex justify-content-center align-items-center">
            <span class="it it-view position-relative"
                  @click="() => { this.passwordType === 'password' ? this.passwordType = 'text' : this.passwordType = 'password' }"></span>
                    </div>
                </div>
                <a @click="onResetPassword" class="d-block text-left cursor-pointer info-small-text cursor-pointer">
                    رمز عبورتان را فراموش کرده اید؟
                </a>
            </div>
            <!--------------------------------------------------->
            <template v-if="mode === 'set-password' || mode === 'reset-password'">
                <div class="d-flex justify-content-between align-items-center w-100 pl-1 pr-1">
                    <div>مهلت شما تا تکمیل فرایند:</div>
                    <div class="num-fa">
                        <template v-if="timer">
                            <span>{{ timer }}</span>
                            <span class="it it-time ml-1"></span>
                        </template>
                    </div>
                </div>
                <div class="d-flex otp-input-box position-relative">
                    <div class="mobile-input-box w-100">
                        <input id="new_password" :type="newPasswordType" v-model="newPassword" class="form-control"
                               name="new_password" required placeholder="رمز عبور جدید" autocomplete="new-password">
                    </div>
                    <div class="mobile-icon-box position-absolute d-flex justify-content-center align-items-center">
            <span class="it it-view position-relative"
                  @click="() => { this.newPasswordType === 'password' ? this.newPasswordType = 'text' : this.newPasswordType = 'password' }"></span>
                    </div>
                </div>
                <div class="d-flex otp-input-box position-relative mt-3">
                    <div class="mobile-input-box w-100">
                        <input id="ret_password" :type="retPasswordType" v-model="retPassword" class="form-control"
                               name="ret_password" required placeholder="تکرار رمز عبور جدید" autocomplete="off">
                    </div>
                    <div class="mobile-icon-box position-absolute d-flex justify-content-center align-items-center">
            <span class="it it-view position-relative"
                  @click="() => { this.retPasswordType === 'password' ? this.retPasswordType = 'text' : this.retPasswordType = 'password' }"></span>
                    </div>
                </div>
            </template>
        </div>
        <div v-if="['check-user', 'has-password', 'set-password', 'reset-password'].includes(mode)"
             class="w-100 text-center position-absolute" style="bottom: 0">
            <button @click="onSubmit" type="submit" class="btn text-white otp-btn">
                {{ submitBtnTxt }}
            </button>
        </div>
    </div>
</template>

<script>
import OtpForm from "./OtpForm.vue";
import ChooseEmail from "./ChooseEmail.vue";

export default {
    //props: ['title', 'route'],
    name: "OtpAuthenticationModal",
    components: {OtpForm, ChooseEmail},
    data() {
        return {
            eForm: null,
            route: null,
            timer: null,
            seconds: 0,
            emails: ['mohammadtaheri0020@gmail.xom', 'dfdf@dfdf.dfd'],
            mode: 'check-user',
            modeFrom: null,
            //<==========================
            resetPasswordMode: false,
            //<==
            password: null,
            newPassword: null,
            retPassword: null,
            //<==
            passwordType: 'password',
            retPasswordType: 'password',
            newPasswordType: 'password',
            //<==
            hasPassword: false,
            setPassword: false,
            resetPassword: false,
            //<==
            messageType: 'alert-info',
            message: 'شماره تلفن خود را وارد کنید !',
            //<==
            mobileCode: null,
            emailCode: null,
            //<==
            emailId: null,
            mobile: null,
            errors: [],
            submitBtnTxt: 'ورود یا عضویت',
        }
    },
    methods: {
        onReset(e) {
            let code = (e.keyCode ? e.keyCode : e.which);
            if (code === 13) {
                this.onSubmit();
            }
            this.message = 'شماره تلفن خود را وارد کنید !';
            this.password = null;
            this.newPassword = null;
            this.retPassword = null;
            this.submitBtnTxt = 'ورود یا عضویت';
            this.mode = 'check-user';
            if (this.$refs.otpForm) {
                this.$refs.otpForm.clearTimer();
            }
            this.timer = null;
        },

        redirect(route) {
            $("#form").unbind('submit');
            if (this.route) {
                location.href = this.route;
            } else {
                if (typeof route !== "undefined") {
                    location.href = route;
                } else {
                    location.reload();
                }
            }
        },

        onMobileChange() {
            if (this.mode === 'verify-mobile') {
                this.mode = 'check-user';
                this.messageType = 'alert-info';
                this.message = 'شماره تلفن خود را وارد کنید !';
            } else {
                this.mode = 'choose-email'
            }
            this.submitBtnTxt = 'ورود یا عضویت';
        },

        clearPassword() {
            this.password = null;
            this.newPassword = null;
            this.retPassword = null;
        },

        onResetPassword() {
            this.message = null;
            this.messageType = null;
            this.clearPassword();
            this.modeFrom = 'reset-password';
            axios.post(this.$store.state.siteUrl + 'reset-password', {mobile: this.mobile}).then(response => {
                if (response.data.mode === 'set-password') {
                    this.mode = 'set-password';
                    this.messageType = 'alert-info';
                    this.message = 'یک رمز ورود برای خود تعیین کنید !';
                    this.submitBtnTxt = 'تکمیل فرایند ورود';
                }
                if (response.data.mode === 'verify-mobile') {
                    this.messageType = 'alert-info';
                    this.message = 'کد ارسالی به شماره موبایل ' + this.mobile + ' را وارد کنید !';
                    this.mode = 'verify-mobile';
                    this.submitBtnTxt = 'ورود به حساب کاربری';
                    setTimeout(() => {
                        this.$refs.otpForm.start(response.data.seconds);
                    }, 100)
                }
            }).catch(error => {
                this.handleErrors(error);
            });
        },

        onEmailVerify(emailId) {
            this.mode = 'choose-email';
            this.emailId = emailId;
            this.onSubmit();
        },

        onOk(code) {
            if (this.mode === 'verify-mobile') {
                this.mobileCode = code;
            } else {
                this.emailCode = code;
            }
            this.onSubmit();
        },

        onResend() {
            // this.message = null;
            // this.messageType = null;
            if (this.modeFrom) {
                if (this.modeFrom === 'reset-password') {
                    this.onResetPassword();
                }
            } else if (this.mode === 'verify-email') {
                this.mode = 'resend-choose-email';
                this.onSubmit();
            } else if (this.mode === 'verify-mobile') {
                this.mode = 'resend-check-user';
                this.onSubmit();
            }
        },

        showPassword() {
            if (this.passwordType === 'password') {
                this.passwordType = 'text';
            } else {
                this.passwordType = 'password';
            }
        },

        handleErrors(error) {
            if (typeof error.response.data.message !== "undefined") {
                let msg = '';
                if (error.response.data.errors) {
                    msg = msg + '<ul class="errors-list">';
                    for (let attr in error.response.data.errors) {
                        if (error.response.data.errors.hasOwnProperty(attr)) {
                            error.response.data.errors[attr].forEach(function (txt) {
                                msg = msg + '<li>' + txt + '</li>';
                            });
                        }
                    }
                    msg = msg + '</ul></div>';
                } else {
                    msg = error.response.data.message;
                }
                this.message = msg;
                this.messageType = 'alert-danger';
            }
        },

        onNormalLogin() {
            axios.post(this.$store.state.siteUrl + 'normal-login', {
                mobile: this.mobile,
                password: this.password
            }).then(response => {
                this.$root.setCookie('token', response.data.token);

                if (response.data.mode === 'reload') {
                    if (this.route) {
                        location.href = response.data.route;
                    } else {
                        location.href = response.data.route;
                    }
                }
            }).catch(error => {
                this.handleErrors(error);
            });
        },

        onCheckUser() {
            axios.post(this.$store.state.siteUrl + 'check-user', {mobile: this.mobile}).then(response => {
                if (response.data.mode === 'has-password') {
                    this.mode = 'has-password';
                    this.messageType = 'alert-info';
                    this.message = 'لطفا رمز خود را وارد کنید !';
                    this.submitBtnTxt = 'ورود به حساب کاربری';
                }
                if (response.data.mode === 'verify-mobile') {
                    this.mode = 'verify-mobile';
                    this.messageType = 'alert-info';
                    this.message = 'کد ارسالی به شماره موبایل ' + this.mobile + ' را وارد کنید !';
                    this.submitBtnTxt = 'ورود به حساب کاربری';
                    setTimeout(() => {
                        this.$refs.otpForm.start(response.data.seconds);
                    }, 100)
                }
            }).catch(error => {
                this.handleErrors(error);
            });
        },

        onVerifyMobile() {
            if (!this.mobileCode) {
                return false;
            }
            axios.post(this.$store.state.siteUrl + 'verify-mobile', {
                mobile: this.mobile,
                mobile_code: this.mobileCode,

            }).then(response => {
                if (response.data.mode === 'choose-email') {
                    this.messageType = 'alert-info';
                    this.message = 'لطفا تعیین کنید کدام ایمیل برای شماست !';
                    this.mode = 'choose-email';
                    this.submitBtnTxt = 'ادامه فرایند ورود';
                    this.emails = response.data.emails;
                }
                if (response.data.mode === 'set-password') {
                    this.mode = 'set-password';
                    this.message = 'لطفا یک رمز ورود برای خود تعیین کنید !';
                    this.messageType = 'alert-info';
                    this.submitBtnTxt = 'ادامه فرایند ورود';
                }
                if (response.data.mode === 'reload') {
                    this.redirect(response.data.route);
                }
            }).catch(error => {
                this.handleErrors(error);
                //this.mode = 'check-user';
            });
        },

        onVerifyEmail() {
            if (!this.emailCode) {
                return false;
            }
            axios.post(this.$store.state.siteUrl + 'verify-email', {
                mobile: this.mobile,
                mobile_code: this.mobileCode,
                email_id: this.emailId,
                email_code: this.emailCode,
            }).then(response => {
                //<================
                if (response.data.mode === 'reload') {
                    this.redirect(response.data.route);
                }
                if (response.data.mode === 'set-password') {
                    this.mode = 'set-password';
                    this.messageType = 'alert-info';
                    this.message = 'یک رمز ورود برای خود تعیین کنید !';
                    this.submitBtnTxt = 'تکمیل فرایند ورود';
                }
                //<================


            }).catch(error => {
                this.handleErrors(error);
                //this.mode = 'check-user';
            });
        },

        onChooseEmail() {
            axios.post(this.$store.state.siteUrl + 'choose-email', {
                mobile: this.mobile,
                mobile_code: this.mobileCode,
                email_id: this.emailId,
            }).then(response => {
                //<================
                if (response.data.mode === 'verify-email') {
                    this.mode = 'verify-email';
                    this.messageType = 'alert-info';
                    this.message = 'کد ارسالی به آدرس ایمیل انتخاب شده را وارد کنید !';
                    this.submitBtnTxt = 'ورود به حساب کاربری';
                    setTimeout(() => {
                        this.$refs.otpForm.start(response.data.seconds);
                    }, 100);
                }
                if (response.data.mode === 'set-password') {
                    this.mode = 'set-password';
                    this.message = 'لطفا یک رمز ورود برای خود تعیین کنید !';
                    this.messageType = 'alert-info';
                    this.submitBtnTxt = 'ادامه فرایند ورود';
                }
                if (response.data.mode === 'reload') {
                    this.redirect(response.data.route);
                }
                //<================
            }).catch(error => {
                this.handleErrors(error);
                this.mode = 'check-user';
            });
        },

        onSetPassword() {
            if (this.newPassword || this.retPassword) {
                if (this.newPassword !== this.retPassword) {
                    this.message = 'رمز عبور و تگرار رمز عبور یکسان نیست !';
                    this.messageType = 'alert-danger';
                    return false;
                }
            } else {
                this.message = 'رمز ورود الزامی است !';
                this.messageType = 'alert-danger';
                return false;
            }
            axios.post(this.$store.state.siteUrl + 'set-password', {
                mobile: this.mobile,
                mobile_code: this.mobileCode,
                new_password: this.newPassword,
                ret_password: this.retPassword,
            }).then(response => {
                if (response.data.mode === 'reload') {
                    this.redirect(response.data.route);
                }
            }).catch(error => {
                this.handleErrors(error);
            });
        },

        onSubmit(e) {
            if (typeof e !== "undefined") {
                this.eForm = e;
                this.eForm.preventDefault();
            }

            if (this.mode === 'check-user' || this.mode === 'resend-check-user') {
                return this.onCheckUser();
            }
            if (this.mode === 'verify-mobile') {
                //<= mobileCode
                return this.onVerifyMobile();
            }
            if (this.mode === 'has-password') {
                return this.onNormalLogin();
            }
            if (this.mode === 'set-password') {
                return this.onSetPassword();
            }
            if (this.mode === 'choose-email' || this.mode === 'resend-choose-email') {
                //<= email
                return this.onChooseEmail();
            }
            if (this.mode === 'verify-email') {
                //<= emailCode
                return this.onVerifyEmail();
            }
        },

        showModal() {
            this.$refs.otpForm.start(60);
        },
    },
    mounted() {
        $("#form").submit((event) => {
            event.preventDefault();
            this.onSubmit();
        });
    }
}
</script>

<style>
.errors-list {
    list-style-type: none;
    margin: 0;
    padding: 0;
}
</style>
<style lang="scss" scoped>
.otp-container {
    min-height: 260px;
}

.form-group {
    margin-bottom: 0 !important;
}

.info-small-text {
    font-weight: 600;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.42;
    letter-spacing: normal;
    text-align: right;
    color: #1a73e8;
}

.otp-input-box {
    .mobile-icon-box {
        font-size: 22px;
        left: 0;
        top: 0;
        bottom: 0;
        border-right: 1px solid #dfdfdf;
        height: 40px;
        width: 50px;
        margin: 5px 0;
    }

    .mobile-input-box {
        height: 50px;

        input {
            font-size: 16px;
            height: 50px;
            background-color: #f9f9f9;;
            border: unset;
            font-weight: normal;
            font-stretch: normal;
            font-style: normal;
            line-height: 0.85;
            letter-spacing: normal;
            text-align: center !important;

            &:focus {
                box-shadow: inset 0 -1px 0 #ddd;
            }

        }

        input::placeholder {
            color: #bababa;
            text-align: center !important;
        }
    }

    //border-bottom: 1px solid black;
}
</style>