<template>
    <modal
        id="admin-crm-files-form-modal"
        :title="formData.store_name"
        @confirm="confirm"
        @show="refresh"
        size="modal-xl"
    >
        <div class="">
            <fieldset class="custom-fieldset custom-fieldset-1 table-danger p-3 mb-3">
                <legend>نام و آدرس
                    <span class="text-danger">*</span>
                </legend>
                <div class="form-row">

                    <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <label for="store_name" class="font-weight-bold">نام فایل
                            <span class="text-danger">*</span></label>
                        <input type="text" id="store_name" class="form-control" v-model="formData.store_name">
                    </div>

                    <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <label for="user_city_id" class="font-weight-bold">شهر
                            <span class="text-danger">*</span></label>
                        <select class="form-control" v-model="formData.user_city_id" id="user_city_id" @change="onChangeCity">
                            <optgroup v-for="state in allCitiesStates" :label="state.name">
                                <option v-for="city in state.cities" :value="city.id">{{ city.name }}</option>
                            </optgroup>
                        </select>
                    </div>

                    <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <label for="address" class="font-weight-bold">آدرس (بدون شهر)
                            <span class="text-danger">*</span></label>
                        <textarea type="text" id="address" class="form-control" v-model="formData.address"></textarea>
                    </div>

                    <div class="form-group col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                        <label for="activity_description" class="font-weight-bold">شرح فعالیت (زمینه کاری و برندها)
                            <span class="text-danger">*</span></label>
                        <textarea type="text" id="activity_description" class="form-control" v-model="formData.activity_description"></textarea>
                    </div>
                </div>
            </fieldset>
            <fieldset class="custom-fieldset custom-fieldset-1 table-info p-3 mb-3">
                <legend>شماره های تماس
                    <span class="text-danger">*</span>
                </legend>
                <div class="form-row">
                    <div class="form-group col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                        <label for="user_mobile" class="font-weight-bold">موبایل
                            <span class="text-danger">*</span></label>
                        <input type="text" id="user_mobile" class="form-control en" v-model="formData.user_mobile">
                    </div>
                    <div class="form-group col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                        <fieldset class="bg-primary pb-2 pl-2 pr-2">
                            <div class="form-row">
                                <div class="col-8">
                                    <label for="tel" class="font-weight-bold">تلفن
                                        <span class="text-danger">*</span></label>
                                    <input type="text" id="tel" class="form-control en" v-model="formData.tel">
                                </div>
                                <div class="col-4">
                                    <label for="pre-tel" class="font-weight-bold">پیش شماره
                                        <span class="text-danger">*</span></label>
                                    <input type="text" id="pre-tel" class="form-control en" v-model="formData.pre_tel">
                                </div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="form-group col-xl-4 col-lg-4 col-md-6 col-sm-12 col-12">
                        <fieldset class="bg-primary pb-2 pl-2 pr-2">
                            <div class="form-row">
                                <div class="col-8">
                                    <label for="fax" class="font-weight-bold">فکس
                                        </label>
                                    <input type="text" id="fax" class="form-control en" v-model="formData.fax">
                                </div>
                                <div class="col-4">
                                    <label for="pre-fax" class="font-weight-bold">پیش شماره
                                        </label>
                                    <input type="text" id="pre-fax" class="form-control en" v-model="formData.pre_fax">
                                </div>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </fieldset>
            <fieldset class="custom-fieldset custom-fieldset-1 table-success p-3 mb-3">
                <legend>اطلاعات مسئول
                    <span class="text-danger">*</span>
                </legend>
                <div class="form-row">
                    <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                        <label for="user_name" class="font-weight-bold">نام
                            <span class="text-danger">*</span></label>
                        <input type="text" id="user_name" class="form-control" v-model="formData.user_name">
                    </div>
                    <div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                        <label for="user_email" class="font-weight-bold">ایمیل</label>
                        <input type="text" id="user_email" class="form-control en" v-model="formData.user_email">
                    </div>
                    <div class="form-group col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                        <label for="user_gender" class="font-weight-bold">جنسیت</label>
                        <select class="form-control" id="user_gender" v-model="formData.user_gender">
                            <option></option>
                            <option value="male">مرد</option>
                            <option value="female">زن</option>
                        </select>
                    </div>
                </div>
            </fieldset>
            <fieldset class="custom-fieldset custom-fieldset-1 table-secondary p-3 mb-3">
                <legend>اطلاعات مدیر</legend>
                <div class="form-row">
                    <div class="form-group col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                        <label for="manager_name" class="font-weight-bold">مدیر</label>
                        <input type="text" id="manager_name" class="form-control" v-model="formData.manager_name">
                    </div>
                    <div class="form-group col-xl-5 col-lg-5 col-md-12 col-sm-12 col-12">
                        <label for="manager_email" class="font-weight-bold">ایمیل مدیر</label>
                        <input type="text" id="manager_email" class="form-control en" v-model="formData.manager_email">
                    </div>
                    <div class="form-group col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                        <label for="manager_gender" class="font-weight-bold">جنسیت</label>
                        <select class="form-control" id="manager_gender" v-model="formData.manager_gender">
                            <option></option>
                            <option value="male">مرد</option>
                            <option value="female">زن</option>
                        </select>
                    </div>
                </div>
            </fieldset>
            <fieldset class="custom-fieldset custom-fieldset-1 table-warning p-3">
                <legend>اطلاعات آنلاین</legend>
                <div class="form-row">
                    <div class="form-group col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <label for="website" class="font-weight-bold">وب سایت</label>
                        <input type="url" id="website" class="form-control en" v-model="formData.website">
                    </div>
                    <div class="form-group col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <label for="telegram" class="font-weight-bold">تلگرام</label>
                        <input type="url" id="telegram" class="form-control en" v-model="formData.telegram">
                    </div>
                    <div class="form-group col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <label for="linkedin" class="font-weight-bold">لینکدین</label>
                        <input type="url" id="linkedin" class="form-control en" v-model="formData.linkedin">
                    </div>
                    <div class="form-group col-xl-3 col-lg-3 col-md-6 col-sm-12 col-12">
                        <label for="instagram" class="font-weight-bold">اینستاگرام</label>
                        <input type="url" id="instagram" class="form-control en" v-model="formData.instagram">
                    </div>
                </div>
            </fieldset>
        </div>
    </modal>
</template>

<script>
    import Modal from "../../Modal";

    export default {
        name: 'admin-crm-files-form',
        components: {Modal},
        data() {
            let self = this;

            return {
                formData: {
                    id: '',
                    user_city_id: '',
                    store_name: '',
                    website: '',
                    tel: '',
                    pre_tel: '',
                    fax: '',
                    pre_fax: '',
                    address: '',
                    activity_description: '',
                    telegram: '',
                    linkedin: '',
                    instagram: '',
                    manager_name: '',
                    manager_email: '',
                    manager_gender: '',
                    user_name: '',
                    user_email: '',
                    user_mobile: '',
                    user_gender: '',
                }
            };
        },
        props: {
            'store': {
                required: true,
            },
            'all-cities-states': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        computed: {},
        methods: {
            refresh() {
                let self = this;

                if (self.store) {
                    for (let attr in self.formData) {
                        self.formData[attr] = self.store[attr];
                    }
                } else {
                    for (let attr in self.formData) {
                        if (self.formData.hasOwnProperty(attr)) {
                            self.formData[attr] = '';
                        }
                    }
                }
            },
            confirm(callback) {
                let self = this;

                let attr, method, url;
                if (self.store) {
                    method = 'put';
                    url = self.$root.siteUrl + 'admin/crm-files/' + self.store.id;
                } else {
                    method = 'post';
                    url = self.$root.siteUrl + 'admin/crm-files';
                }

                axios[method](url,
                    self.formData)
                    .then(function (response) {
                        self.$emit('callback');
                        if (response && response.data && response.data.message) {
                            self.$root.toastr.success(response.data.message);
                        }

                        if (callback) {
                            callback();
                        }
                    })
                    .catch(function (error) {
                        if (error.response) {
                            if (error.response.data && error.response.data.message) {
                                let msg = '';//error.response.data.message;

                                if (error.response.data.errors) {
                                    msg = msg + '<ul>';
                                    for (attr in error.response.data.errors) {
                                        if (error.response.data.errors.hasOwnProperty(attr)) {
                                            error.response.data.errors[attr].forEach(function(txt) {
                                                msg = msg + '<li>' + txt + '</li>';
                                            });
                                        }
                                    }
                                    msg = msg + '</ul>';
                                }

                                self.$root.toastr.error(msg);
                            } else {
                                self.$root.toastr.error(error.response.statusText);
                            }
                        }
                    });
            },
            onChangeCity(e) {
                let self = this;
                let val = e.target.value;

                let result;
                self.allCitiesStates.forEach(function (state) {
                    state.cities.forEach(function (city) {
                        if (parseInt(city.id) === parseInt(val)) {
                            result = city;
                        }
                    });
                });

                if (result) {
                    self.formData.pre_tel = self.formData.pre_fax = result.state.code;
                }
            }
        },
        mounted() {
            //window.ST = this;
        }
    }
</script>
