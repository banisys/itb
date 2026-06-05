<template>
    <div class="password">
        <panel-header :icon="currentRouteData ? currentRouteData.icon : ''" :title="'تغییر رمز'"/>
        <div class="bg-white rounded">
            <div class="alert mt-3 mb-0">
                <ul class="p-0 list-group ">
                    <li>رمز عبور باید حداقل 6 کاراکتر باشد.</li>
                    <li>برای امنیت بیشتر رمز را بصورت ترکیبی از حروف کوچک و بزرگ و عدد و کاراکتر انتخاب کنید.</li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-5 col-sm-12 mt-0">
                    <div class="form-group mt-3 form-group-password">
                        <input id="old_password" v-model="data.old_password" type="password"
                               class="form-control"
                               name="old_password" required placeholder="رمز عبور کنونی" autocomplete="off"
                        >
                        <div>
                            <i class="btn btn-lg it it-view text-lg text-secondary"
                               @click="showPassword($event, 'old_password')"></i>
                        </div>
                        <div class="invalid-feedback">
                                <span v-if="errors.hasErrors('old_password')">
                                     {{ errors.first('old_password') }}
                                </span>
                        </div>
                    </div>
                    <div class="form-group mt-3 form-group-password">
                        <input id="new_password" type="password"
                               v-model="data.new_password"
                               class="form-control"
                               name="new_password" required placeholder="رمز عبور جدید" autocomplete="new-password"
                        >
                        <i class="btn btn-lg it it-view text-lg text-secondary"
                           @click="showPassword($event, 'new_password')"></i>
                        <div class="invalid-feedback">
                                <span v-if="errors.hasErrors('new_password')">
                                     {{ errors.first('new_password') }}
                                </span>
                        </div>
                    </div>
                    <div class="form-group mt-3 form-group-password">
                        <input id="ret_password" type="password"
                               v-model="data.ret_password"
                               class="form-control"
                               name="ret_password" required placeholder="تکرار رمز عبور جدید" autocomplete="off">
                        <i class="btn btn-lg it it-view text-lg text-secondary"
                           @click="showPassword($event, 'ret_password')"></i>
                        <div class="invalid-feedback">
                                <span v-if="errors.hasErrors('ret_password')">
                                     {{ errors.first('ret_password') }}
                                </span>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <button class="btn blue-btn" @click="updatePassword()" type="submit" name="save"
                                value="apply">
                            ذخیره
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import errorBag from '../errorbag'
import panelHeader from "../components/panelHeader";

export default {
    name: "password",
    components: {
        panelHeader,
    },
    data() {
        return {
            errors: new errorBag,
            data: {
                old_password: null,
                new_password: null,
                ret_password: null
            }
        }
    },
    methods: {
        async updatePassword() {
            try {
                this.$root.$data.generalLoadingMode = true;
                this.errors.clearAll();
                let response = await axios.patch('password', this.data);
                this.$root.toastr.success(response.data);
                this.$root.$data.generalLoadingMode = false;
            } catch (error) {
                this.$root.checkAuthorized(error);
                this.$root.$data.generalLoadingMode = false;
                if (error.response && error.response.status === 422) {
                    const errors = error.response.data.errors;
                    this.errors.setErrors(errors);
                } else if (error.response.status === 403) {
                    this.$root.toastr.error(error.response.data);
                } else {
                    this.$root.toastr.error('خطای غیر منتظره!');
                }
            }
        },
        showPassword(e, pid) {
            let el = e.target;
            let x = document.getElementById(pid);
            if (x.type === 'password') {
                x.type = 'text';
                el.classList.remove("it-view");
                el.classList.add("it-not-view");
            } else {
                x.type = 'password';
                el.classList.remove("it-not-view");
                el.classList.add("it-view");
            }
        },
    },
    props: {
        currentRouteData: {
            type: Object,
            default() {
                return null;
            },
        },
    },
}
</script>

<style lang="scss" scoped>
.form-control {
    height: 45px;
}
.alert {
    background-color: rgb(248, 248, 248);
    ul {
        list-style-type: none;
    }
}
</style>
