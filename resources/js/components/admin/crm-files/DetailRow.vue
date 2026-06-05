<template>
    <div class="card bg-light detail-row">
        <div class="card-body">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">نام فایل</label>
                        <span class="col-8">{{ rowData.store_name }}</span>
                    </div>
                </div>
                <div v-if="!$root.can('onlyown', 'CrmFile', $root.user)" class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">کارشناس فروش</label>
                        <span class="col-8">{{ rowData.sales_expert.name }}</span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">مسئول</label>
                        <span class="col-8">
                            {{ rowData.user_gender ? genders[rowData.user_gender] : '' }}
                            {{ rowData.user_name }}
                        </span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">ایمیل مسئول</label>
                        <span class="col-8">{{ rowData.user_email }}</span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">مدیر</label>
                        <span class="col-8">
                            {{ rowData.manager_gender ? genders[rowData.manager_gender] : '' }}
                            {{ rowData.manager_name }}
                        </span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">ایمیل مدیر</label>
                        <span class="col-8">{{ rowData.manager_email }}</span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">موبایل</label>
                        <span class="col-8">{{ rowData.user_mobile }}</span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">تلفن</label>
                        <span class="col-8 en" dir="ltr">
                            ({{ rowData.pre_tel }})
                            {{ rowData.tel }}
                        </span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">فکس</label>
                        <span class="col-8 en" dir="ltr">
                            ({{ rowData.pre_fax }})
                            {{ rowData.fax }}
                        </span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">شهر</label>
                        <span class="col-8">{{ rowData.city.state.name }} - {{ rowData.city.name }}</span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">آدرس</label>
                        <span class="col-8">{{ rowData.address }}</span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">وب سایت</label>
                        <span class="col-8">{{ rowData.website }}</span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">تلگرام</label>
                        <span class="col-8">{{ rowData.telegram }}</span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">اینستاگرام</label>
                        <span class="col-8">{{ rowData.instagram }}</span>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">لینکدین</label>
                        <span class="col-8">{{ rowData.linkedin }}</span>
                    </div>
                </div>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <hr />
                </div>
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-1">شرح فعالیت</label>
                        <span class="col-11">{{ rowData.activity_description }}</span>
                    </div>
                </div>
            </div>

            <template v-if="canCheck()">
                <template>
                    <hr/>
                    <div class="alert alert-info row">
                        <div class="col-9">
                            {{ total }} آیتم مشابه یافت شد. بررسی کنید که این فایل شبیه کدام یک از موارد زیر است. همچنین می توانید شناسه فروشگاه را بصورت دستی در کادر روبرو وارد و اینتر کنید.
                        </div>
                        <div class="col-3">
                            <seller-by-id-input @action="rejectItembySellerId" button pre="رد و انتخاب" color="btn-danger">
                            </seller-by-id-input>
                        </div>
                    </div>
                </template>

                <my-list
                         id="admin-crm-files-duplicates-list"
                         :api-url="apiUrl"
                         :fields="fields"
                         :default-custom-actions="[]"
                         table-class="table-responsive table-sm"
                         @onLoaded="onLoaded">

                    <template slot="store_name" slot-scope="props">
                        <span :class="matchField('r_store_name', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.store_name }}
                        </span>
                        <a :href="props.rowData.link" target="_blank"><i class="fa fa-external-link"></i></a>
                    </template>

                    <template slot="user_name" slot-scope="props">
                        <span :class="matchField('r_wp_api_users_name', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.user.name }}
                        </span><br />
                        <span :class="matchField('r_wp_api_users_email', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.user.email }}
                        </span>
                    </template>

                    <template slot="manager_name" slot-scope="props">
                        <span :class="matchField('r_manager_name', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.manager_name }}
                        </span><br />
                        <span :class="matchField('r_manager_email', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.manager_email }}
                        </span>
                    </template>

                    <template slot="user_mobile" slot-scope="props">
                        <span :class="matchField('r_wp_api_users_mobile', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.user.mobile }}
                        </span>
                    </template>

                    <template slot="tel" slot-scope="props">
                        <span :class="matchField('r_tel', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.tel }}
                        </span>
                    </template>

                    <template slot="fax" slot-scope="props">
                        <span :class="matchField('r_fax', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.fax }}
                        </span>
                    </template>

                    <template slot="address" slot-scope="props">
                        <span :class="matchField('r_address', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.address }}
                        </span>
                    </template>

                    <template slot="website" slot-scope="props">
                        <span  :class="matchField('r_website', props.rowData) === true ? 'bg-warning' : ''">
                            {{ props.rowData.website }}
                        </span>
                    </template>

                    <template slot="custom-actions" slot-scope="props">
                        <button class="btn btn-sm btn-danger" @click.prevent="rejectItem(props.rowData, props.rowIndex)">
                            <i class="fa fa-link"></i>
                            رد و انتخاب
                        </button>
                    </template>
                </my-list>

                <div>
                    <hr />
                    <button class="btn btn-secondary btn-lg" @click.prevent="return2SalesExpert()">برگشت به کارشناس فروش بدلیل نقص اطلاعات
                    </button>
                    <button class="btn btn-success btn-lg" @click.prevent="approveItem()" :disabled="!loaded">تایید می شود که این فایل مشابه هیچ یک از موارد فوق نیست.
                    </button>
                </div>

                <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
            </template>
        </div>
    </div>
</template>

<script>
    import SellerByIdInput from "../sellers/SellerByIdInput";
    export default {
        name: 'crm-file-detail-row',
        components: {SellerByIdInput},
        data() {
            let self = this;

            return {
                genders: {
                    'male': 'آقای',
                    'female': 'خانم',
                },
                loadingAjax: false,
                total: 0,
                loaded: false,
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:store_name',
                        title: 'نام فروشگاه',
                        sortField: 'store_name',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:user_name',
                        title: 'مسئول',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:manager_name',
                        title: 'مدیر',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:user_mobile',
                        title: 'موبایل',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:tel',
                        title: 'تلفن',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:fax',
                        title: 'فکس',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:address',
                        title: 'آدرس',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:website',
                        title: 'وب سایت',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: 'id',
                        title: 'شناسه',
                        sortField: 'id',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
            };
        },
        props: {
            'row-data': {
                type: Object,
                required: true
            },
            'row-index': {
                type: Number
            }
        },
        computed: {
            apiUrl() {
                return this.$root.siteUrl + 'admin/crm-files/' + this.rowData.id + '/check-duplicates';
            },
        },
        methods: {
            canCheck() {
                return !this.$root.can('onlyown', 'CrmFile', this.$root.user) && this.rowData.status === 'pm';
            },
            onLoaded() {
                let self = this;
                self.loaded = true;

                self.total = self.$children[1].$refs.pagination.tablePagination.total;
            },
            rejectItembySellerId(e, seller) {
                if (!seller) {
                    return false;
                }

                this.rejectItem(seller);
            },
            rejectItem(data, index) {
                let self = this;

                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'admin/crm-files/' + self.rowData.id + '/reject', {'store_id': data.user_id})
                    .then(function (response) {
                        self.loadingAjax = false;

                        if (response && response.data && response.data.message) {
                            self.$root.toastr.success(response.data.message);
                        }

                        self.$root['admin-crm-files-list'].$refs.vuetable.toggleDetailRow(self.rowData.id);
                        self.$root['admin-crm-files-list'].refresh();
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
            return2SalesExpert() {
                let self = this;
                let data = self.rowData;

                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'admin/crm-files/' + data.id + '/return2salesexpert')
                    .then(function (response) {
                        self.loadingAjax = false;

                        if (response && response.data && response.data.message) {
                            self.$root.toastr.success(response.data.message);
                        }

                        self.$root['admin-crm-files-list'].$refs.vuetable.toggleDetailRow(data.id);
                        self.$root['admin-crm-files-list'].refresh();
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
            approveItem() {
                let self = this;
                let data = self.rowData;

                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'admin/crm-files/' + data.id + '/approve')
                    .then(function (response) {
                        self.loadingAjax = false;

                        if (response && response.data && response.data.message) {
                            self.$root.toastr.success(response.data.message);
                        }

                        self.$root['admin-crm-files-list'].$refs.vuetable.toggleDetailRow(data.id);
                        self.$root['admin-crm-files-list'].refresh();
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
            matchField(field, data) {
                let self = this;
                let i, j;

                for (i = 0; i < 3; i++) {
                    for (j = 0; j < 15; j++) {
                        if (data[field + '_'  + i + '_' + j] !== undefined && data[field + '_'  + i + '_' + j] > 0) {
                            return true;
                        }
                    }
                }

                return false;
            },
        },
        mounted() {
            //window.TESTCRMF = this;
            //console.log(this.rowData);
            //if (this.canCheck()) {
                //this.checkDuplicates();
            //}
        },
    }
</script>
