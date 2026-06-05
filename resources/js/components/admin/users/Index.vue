<template>
    <my-list
        model="User"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :default-custom-actions="['view', 'update', 'delete']"
        search
        :filters="filters"
        detail-row-component="user-detail-row">

        <template slot="name" slot-scope="props">
            <a v-if="can('update')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.name }}
            </a>
            <template v-else>{{ props.rowData.name }}</template>
        </template>

        <template slot="email" slot-scope="props">
            <div class="en" :title="actives1[props.rowData.active_email]['title']">
                <i :class="['fa', actives1[props.rowData.active_email]['icon'], actives1[props.rowData.active_email]['color']]"
                ></i>
                {{ props.rowData.email }}
            </div>
        </template>

        <template slot="mobile" slot-scope="props">
            <div class="en" :title="actives1[props.rowData.active_mobile]['title']">
                <i :class="['fa', actives1[props.rowData.active_mobile]['icon'], actives1[props.rowData.active_mobile]['color']]"
                ></i>
                {{ props.rowData.mobile }}
            </div>
        </template>

        <template slot="created_at" slot-scope="props">
            {{ props.rowData.created_at }}
        </template>

        <template slot="last_login_at" slot-scope="props">
            <template v-if="props.rowData.last_login">
                {{ props.rowData.last_login.created_at }}
            </template>
            <template v-else>
                هرگز
            </template>
        </template>

        <template slot="last_logout_at" slot-scope="props">
            <template v-if="props.rowData.last_logout">
                {{ props.rowData.last_logout.created_at }}
            </template>
            <template v-else>
                هرگز
            </template>
        </template>

        <template slot="active" slot-scope="props">
            <!--<template v-if="props.rowData.active !== 2">
                <a v-if="can('status')" href="#"
                   :class="'custom-actions btn btn-sm ' + actives[props.rowData.active]['color']"
                   @click.prevent="activeItem(props.rowData, props.rowIndex)"
                   :title="actives[props.rowData.active]['title']">
                    <i :class="'fa ' + actives[props.rowData.active]['icon']"></i>
                </a>
                <span v-else :class="'custom-actions btn btn-sm disabled ' + actives[props.rowData.active]['color']"
                      :title="actives[props.rowData.active]['title']">
                    <i :class="'fa ' + actives[props.rowData.active]['icon']"></i>
                </span>
            </template>-->
            <template>
                <div :title="actives[props.rowData.active]['title']">
                    <i :class="['fa', 'fa-lg', actives[props.rowData.active]['icon'], actives[props.rowData.active]['color']]"></i>
                </div>
            </template>
        </template>

        <template slot="custom-actions" class="custom-actions" slot-scope="props">
            <template v-if="$root.can('loginas', 'User', user)">
                <button class="btn btn-sm btn-outline-dark" title="ورود به حساب کاربری"
                        @click.prevent="loginAs(props.rowData)">
                    <i class="fa fa-user-secret"></i>
                </button>
            </template>
        </template>

        <template slot="top" v-if="mounted">
            <a v-if="can('create', 'User')" class="btn btn-primary"
               :href="$root.siteUrl + 'admin/users/create'">ایجاد کاربر جدید</a>

            <my-bulk-message :my-list="myList" />

            <template v-if="can('clearmobileverify', 'User')">
                <button class="btn btn-dark" @click.prevent="clearMobileVerify">حذف تاییدیه موبایل</button>
            </template>

            <hr/>
        </template>

        <div slot="top" v-if="$root.loading" class="loading-ajax">در حال بروزرسانی...</div>

    </my-list>
</template>

<script>
import Vue from 'vue';

import UserDetailRow from './DetailRow';
import MyBulkMessage from "../../MyBulkMessage";

Vue.component('user-detail-row', UserDetailRow);

export default {
    components: {MyBulkMessage},
    data: function () {
        let self = this;

        return {
            loadingAjax: false,
            mounted: false,
            actives: {
                '2': {color: 'text-warning', icon: 'fa-clock-o', title: 'احراز هویت'},
                '1': {color: 'text-success', icon: 'fa-check-circle', title: 'فعال'},
                '0': {color: 'text-danger', icon: 'fa-times-circle', title: 'محدود شده'},
            },
            actives1: {
                '0': {color: 'text-danger', icon: 'fa-times-circle', title: 'تایید نشده'},
                '1': {color: 'text-success', icon: 'fa-check-circle', title: 'تایید شده'},
            },
            fields: [
                {
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__checkbox',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:name',
                    title: 'نام',
                    sortField: 'name',
                    titleClass: 'text-left',
                    dataClass: 'text-left',
                },
                {
                    name: '__slot:email',
                    title: 'ایمیل',
                    sortField: 'email',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:mobile',
                    title: 'موبایل',
                    sortField: 'mobile',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: 'city.name',
                    title: 'شهر',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                },
                {
                    name: 'role.name',
                    title: 'گروه کاربری',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: '__slot:created_at',
                    title: 'ثبت نام',
                    sortField: 'created_at',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:last_login_at',
                    title: 'آخرین ورود',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:last_logout_at',
                    title: 'آخرین خروج',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: '__slot:active',
                    title: 'وضعیت',
                    titleClass: 'text-left nowrap',
                    dataClass: 'text-center',
                    width: '70px',
                },
                {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-left',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                },
                {
                    name: 'id',
                    title: 'شناسه',
                    sortField: 'id',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '80px',
                },
            ],
            appendParams: {active: '', gender: '', role_id: '', state_id: '', city_id: ''},
            filters: [
                {
                    name: 'active',
                    label: 'اکانت',
                    options: function () {
                        return [
                            {text: 'محدود شده', value: 0},
                            {text: 'فعال', value: 1},
                            {text: 'ایمیل فعال سازی', value: 2},
                        ];
                    }
                },
                {
                    name: 'gender',
                    label: 'جنسیت',
                    options: function () {
                        return [
                            {text: 'مرد', value: 'male'},
                            {text: 'زن', value: 'female'}
                        ];
                    }
                },
                {
                    name: 'role_id',
                    label: 'گروه کاربری',
                    options: function () {
                        return self.allroles;
                    },
                },
                {
                    name: 'state_id',
                    label: 'استان',
                    options: function () {
                        return self.allstates;
                    },
                    relations: [
                        {
                            name: 'city_id',
                            label: 'شهر',
                            options: function () {
                                return self.allcities.filter(function (el) {
                                    if (el.state_id === self.appendParams['state_id']) return el;
                                });
                            }
                        },
                    ],
                },
            ],
        };
    },
    props: {
        'init-data': {
            type: Object,
        },
        'user': {
            type: Object,
            required: true
        },
        'allstates': {
            type: Array,
            default() {
                return [];
            }
        },
        'allcities': {
            type: Array,
            default() {
                return [];
            }
        },
        'allroles': {
            type: Array,
            default() {
                return [];
            }
        },
    },
    computed: {
        apiUrl: function () {
            return this.$root.siteUrl + 'admin/users';
        },
        myList() {
            return this.$children[0];
        },
    },
    methods: {
        getVueTable() {
            if (this.$children[0] && this.$children[0].$refs) {
                return this.$children[0].$refs.vuetable;
            }

            return null;
        },
        can: function (action, model) {
            if (this.$children[0]) {
                return this.$children[0].can(action, model);
            }

            return false;
        },
        activeItem: function (data, index) {
            let self = this;

            self.loadingAjax = true;
            axios['post'](self.apiUrl + '/' + data.id + '/active',)
                .then(function (response) {
                    self.loadingAjax = false;

                    self.$children[0].getState();
                    self.$root.toastr.success('با موفقیت بروزرسانی شد.');
                })
                .catch(function (error) {
                    self.loadingAjax = false;

                    if (error.response) {
                        self.$root.toastr.error(error.response.data);
                    }
                });
        },
        clearMobileVerify() {
            let self = this;
            let ids = self.getVueTable().selectedTo;

            if (!ids.length) {
                self.$root.toastr.error('ابتدا یک یا چند کاربر را انتخاب کنید!');
                return false;
            }

            self.$swal({
                title: 'کاربر مجبور خواهد شد دوباره موبایل را تایید کند. انجام شود؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.value) {


                    self.loadingAjax = true;
                    axios['post'](self.apiUrl + '/clear-mobile-verify', {ids: ids})
                        .then(function (response) {
                            self.loadingAjax = false;
                            self.$root.toastr.success(response.data.message);

                            self.getVueTable().selectedTo = [];
                            self.getVueTable().refresh();
                        })
                        .catch(function (error) {
                            self.$root.fireError(error);
                        });
                }
            });
        },
        loginAs(user) {
            window.location = this.$root.siteUrl + 'admin/login-as/' + user.id;
        }
    },
    mounted() {
        this.mounted = true;
    }
}
</script>