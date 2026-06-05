<template>

	<my-list model="Career"
	         table-class="table-responsive table-sm table-hover"
             :api-url="apiUrl"
             :fields="fields"
	         :user="user"
             :append-params="appendParams"
             :default-custom-actions="['delete']"
             :filters="filters">

		<template slot="top">

            <template v-if="$root.can('delete', 'Career', user)">
                <div class="mr-1 float-right">
                    <select class="form-control bg-danger text-white" @change.prevent="rejectCareer">
                        <option value="">رد رزومه های انتخاب شده به علت...؟</option>
                        <option v-for="rejectReason in rejectReasons" :value="rejectReason">{{ rejectReason }}</option>
                    </select>
                </div>
            </template>

	        <div class="float-left">
		        <button v-if="$root.can('status', 'Career', user)" class="btn btn-primary float-right mr-1" @click.prevent="approveCareer">تائید رزومه های انتخاب شده</button>
		        <button v-if="$root.can('archive', 'Career', user)" class="btn btn-warning float-right mr-1" @click.prevent="archiveCareer">بایگانی رزومه های انتخاب شده</button>
		        <button v-if="$root.can('archive', 'Career', user)" class="btn btn-warning float-right mr-1" @click.prevent="unarchiveCareer">عدم بایگانی رزومه های انتخاب شده</button>
	        </div>

            <div class="clearfix"></div>
            <hr>
        </template>

        <template slot="image" slot-scope="props">
            <img v-if="props.rowData.image" width="49" height="45"
                 :src="props.rowData.image.url['icon']" class="icon-image" loading="lazy">
        </template>

        <template slot="name" slot-scope="props">
            {{ props.rowData.name }}
            <a v-if="props.rowData.status === 'p' && props.rowData.link"
               :href="props.rowData.link" target="_blank"><i class="fa fa-external-link"></i></a>
        </template>

		<div slot="status" slot-scope="props" :title="statuses[props.rowData.status]['title']">
            <i :class="'fa ' + statuses[props.rowData.status]['icon'] + ' ' + statuses[props.rowData.status]['color']"></i>
            <p :class="'small ' + statuses[props.rowData.status]['color']">{{statuses[props.rowData.status]['title']}}</p>
        </div>

        <div slot="resume" slot-scope="props">
            <a target="_blank" class="btn btn-info btn-sm nowrap" :href="apiUrl + '/' + props.rowData.id">نمایش رزومه</a>
        </div>
    </my-list>


</template>

<script>
import Vue from 'vue'
import moment from 'moment-jalaali';
import myList from '../../myList';
import VueSweetalert2 from 'vue-sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';
Vue.use(VueSweetalert2);

export default {
    name: 'admin-career-list',
    components: {myList},
    data() {
        let self = this;
        return {
            that: this,
            showParamsBar: false,
            showTop: false,
            rejectReasons: ['دور بودن نشانی منزل', 'نداشتن مهارت کافی', 'نداشتن سابقه کار کافی'],
            statuses: {
                p: {color: 'text-warning', icon: 'fa-clock-o', title: 'در دست بررسی'},
                r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شده'},
                a: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شده'},
            },
            archive: {
                color: 'text-warning',
                icon: 'fa-file',
                title: 'بایگانی شده'
            },
            fields: [{
                name: '__checkbox',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
                width: '1%',
            }, {
                name: 'user_id',
                title: 'عضو سایت؟',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
                callback(user_id) {
                    return user_id ? 'بله' : 'خیر';
                }
            }, {
                name: 'name',
                title: 'نام',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            }, {
                name: 'email',
                title: 'ایمیل',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle ltr',
            }, {
                name: 'mobile',
                title: 'شماره تماس',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            },/* {
                name: 'married',
                title: 'وضعیت تاهل',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
                callback(married) {
                    return married ? 'متاهل' : 'مجرد';
                }
            },*/ {
                name: 'address',
                title: 'نشانی',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            }, {
                name: 'date_of_birth',
                title: 'تاریخ تولد',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
                callback(date_of_birth) {
                    return self.formatDate(date_of_birth);
                }
            }, {
                name: 'education',
                title: 'میزان تحصیلات',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            }, {
                name: 'certificate',
                title: 'مدرک تحصیلی',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            }, {
                name: 'position',
                title: 'سمت',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            }, {
                name: 'description',
                title: 'توضیحات',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            }, {
                name: '__slot:status',
                title: 'وضعیت تائید',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            }, {
                name: 'archive',
                title: 'بایگانی',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
                callback(archive) {
                    return archive ? 'بله' : 'خیر';
                }
            }, {
                name: 'comment',
                title: 'ملاحظات',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
                callback(comment) {
                    return comment ?? ' - ';
                }
            }, {
                name: 'created_at',
                title: 'تاریخ درخواست',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
                callback(created_at) {
                    return self.formatDate(created_at);
                }
            }, {
                name: '__slot:resume',
                title: 'توضیحات',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            }, {
                name: 'ip',
                title: 'آی پی',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            }, {
                name: '__slot:custom-actions',
                title: 'عملیات',
                titleClass: 'text-center nowrap',
                dataClass: 'text-center text-nowrap align-middle',
                width: '10%',
            }, {
                name: 'id',
                title: 'شناسه',
                sortField: 'id',
                titleClass: 'text-center',
                dataClass: 'text-center align-middle',
            }],
            appendParams: {
            	status: '',
	            archive: ''
            },
            filters: [{
                name: 'status',
                label: 'وضعیت تائید',
                options () {
                    return [
                        {text: 'در دست بررسی', value: 'p'},
                        {text: 'رد شده', value: 'r'},
                        {text: 'تائید شده', value: 'a'},
                    ];
                }
            }, {
                name: 'archive',
                label: 'وضعیت بایگانی',
                options () {
                    return [
                        {text: 'بایگانی شده', value: 1},
                        {text: 'بایگانی نشده', value: 0},
                    ];
                }
            }],
        };
    },
    props: {
        user: {
            type: Object,
            required: self.showTop,
        },
    },
    methods: {
        resetFilter() {
            localStorage.removeItem(this.apiUrl);
            location.reload();
        },
        formatDate(date) {
            return moment(date).format('jYYYY-jMM-jDD');
        },
        doFilterUser (user) {
            this.appendParams.user_id = user;
            this.$children[0].onFilter();
        },
        rejectCareer(e) {
            let self = this;
            let ids = self.$children[0].$refs.vuetable.selectedTo;
            let el = e.target;
            let val = el.value;
            el.value = '';

            if(ids.length === 0) {
                self.$swal('خطا!', 'ابتدا، یک یا چند مورد را انتخاب کنید.', 'error');
                return false;
            }

            self.$swal({
                type: 'question',
                title: 'توجه!',
                text: 'از رد رزومه های انتخاب شده اطمینان دارید؟',
                showCancelButton: true,
                confirmButtonText: 'بله',
                cancelButtonText: 'خیر',
                confirmButtonColor: '#ce1d24',
                customClass: 'itb-swal',
            }).then(function (result) {
                if(result.value) {
                    axios.post(self.apiUrl + '/reject', {ids: ids, reject_reason: val})
                        .then(function (response) {
                            self.$children[0].getState();
                            self.$root.toastr.success(response.data.message);
                            self.$children[0].$refs.vuetable.selectedTo = [];
                            self.selectedCount = 0;
                        })
                        .catch(function (error) {
                            self.$root.fireError(error);
                        });
                }
            }).catch(function () {
                self.$children[0].$refs.vuetable.selectedTo = [];
                self.selectedCount = 0;
            });
        },
        approveCareer(e) {
            let self = this;
            let ids = self.$children[0].$refs.vuetable.selectedTo;
            let el = e.target;
            el.value = '';

            if(ids.length === 0) {
                self.$swal('خطا!', 'ابتدا، یک یا چند مورد را انتخاب کنید.', 'error');
                return false;
            }

            self.$swal({
                type: 'question',
                title: 'توجه!',
                text: 'از تائید رزومه های انتخاب شده اطمینان دارید؟',
                showCancelButton: true,
                confirmButtonText: 'بله',
                cancelButtonText: 'خیر',
                confirmButtonColor: '#23883d',
                customClass: 'itb-swal',
            }).then(function (result) {
                if(result.value) {
                    let requestTo = self.apiUrl + '/approve';
                    axios.post(requestTo, {ids: ids})
                        .then(function (response) {
                            self.$children[0].getState();
                            self.$root.toastr.success(response.data.message);
                            self.$children[0].$refs.vuetable.selectedTo = [];
                            self.selectedCount = 0;
                        })
                        .catch(function (error) {
                            self.$root.fireError(error);
                        });
                }
            }).catch(function () {
                self.$children[0].$refs.vuetable.selectedTo = [];
                self.selectedCount = 0;
            });
        },
        archiveCareer(e) {
            let self = this;
            let ids = self.$children[0].$refs.vuetable.selectedTo;
            let el = e.target;
            el.value = '';

            if(ids.length === 0) {
                self.$swal('خطا!', 'ابتدا، یک یا چند مورد را انتخاب کنید.', 'error');
                return false;
            }

            self.$swal({
                type: 'question',
                title: 'توجه!',
                text: 'از بایگانی رزومه های انتخاب شده اطمینان دارید؟',
                showCancelButton: true,
                confirmButtonText: 'بله',
                cancelButtonText: 'خیر',
                confirmButtonColor: '#23883d',
                customClass: 'itb-swal',
            }).then(function (result) {
                if(result.value) {
                    let requestTo = self.apiUrl + '/archive';
                    axios.post(requestTo, {ids: ids})
                        .then(function (response) {
                            self.$children[0].getState();
                            self.$root.toastr.success(response.data.message);
                            self.$children[0].$refs.vuetable.selectedTo = [];
                            self.selectedCount = 0;
                        })
                        .catch(function (error) {
                            self.$root.fireError(error);
                        });
                }
            }).catch(function () {
                self.$children[0].$refs.vuetable.selectedTo = [];
                self.selectedCount = 0;
            });
        },
        unarchiveCareer(e) {
            let self = this;
            let ids = self.$children[0].$refs.vuetable.selectedTo;
            let el = e.target;
            el.value = '';

            if(ids.length === 0) {
                self.$swal('خطا!', 'ابتدا، یک یا چند مورد را انتخاب کنید.', 'error');
                return false;
            }

            self.$swal({
                type: 'question',
                title: 'توجه!',
                text: 'از عدم بایگانی رزومه های انتخاب شده اطمینان دارید؟',
                showCancelButton: true,
                confirmButtonText: 'بله',
                cancelButtonText: 'خیر',
                confirmButtonColor: '#23883d',
                customClass: 'itb-swal',
            }).then(function (result) {
                if(result.value) {
                    let requestTo = self.apiUrl + '/unarchive';
                    axios.post(requestTo, {ids: ids})
                        .then(function (response) {
                            self.$children[0].getState();
                            self.$root.toastr.success(response.data.message);
                            self.$children[0].$refs.vuetable.selectedTo = [];
                            self.selectedCount = 0;
                        })
                        .catch(function (error) {
                            self.$root.fireError(error);
                        });
                }
            }).catch(function () {
                self.$children[0].$refs.vuetable.selectedTo = [];
                self.selectedCount = 0;
            });
        },
        publishItem (data, index) {
            return this.$children[0].publishItem(data, index);
        },
    },
    computed: {
        apiUrl () {
            return this.$root.siteUrl + 'admin/careers';
        },
    },
}
</script>
