<template>
    <my-list
            :init-data="initData"
            :api-url="apiUrl"
            :fields="fields"
            :sort-order="sortOrder"
            :use-state="false"
            :append-params="appendParams"
            :show-top-pagination="false"
            :filters="filters"
            search
            table-class="table-div sellers-list"
            row-class="col-xl-12 col-lg-12 col-md-12 col-sm-12"
            @loading="onLoadingData"
    >

        <template slot="card" slot-scope="props">
            <div class="card">
                <div class="card-header"><h2><a :href="props.rowData.link">{{ props.rowData.store_name
                    }}</a></h2></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="row"><label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                    class="fa fa-lg fa-user text-secondary"></i>
                                نام مدیریت: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    {{ props.rowData.manager_name }}
                                </div>
                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                        class="fa fa-lg fa-envelope text-secondary"></i>
                                    ایمیل مدیر: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    <template v-if="user">{{ props.rowData.manager_email }}</template>
                                    <a v-else :href="$root.siteUrl + 'login'"
                                       title="برای رویت آدرس ایمیل ابتدا وارد حساب کاربری خود شوید."
                                       rel="nofollow">******</a>
                                </div>
                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                        class="fa fa-lg fa-user text-secondary"></i>
                                    نام مسئول: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    {{ props.rowData.user.name }}
                                </div>
                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                        class="fa fa-lg fa-envelope text-secondary"></i>
                                    ایمیل مسئول: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    <template v-if="user">{{ props.rowData.user.email }}</template>
                                    <a v-else :href="$root.siteUrl + 'login'"
                                       title="برای رویت آدرس ایمیل ابتدا وارد حساب کاربری خود شوید."
                                       rel="nofollow">******</a>
                                </div>
                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                        class="fa fa-lg fa-globe text-secondary"></i>
                                    وب سایت: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    <a v-if="props.rowData.website" :href="props.rowData.website"
                                       rel="nofollow noopener" target="_blank">
                                        {{ props.rowData.website }}
                                    </a>
                                </div>
                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                        class="fa fa-lg fa-share text-secondary"></i>
                                    شبکه های اجتماعی: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    <a v-if="props.rowData.telegram" :href="props.rowData.telegram"
                                       :title="'تلگرام' + ' ' + props.rowData.store_name"
                                       rel="nofollow noopener"
                                       target="_blank" class="mr-2">
                                        <i class="fa fa-telegram fa-lg"></i>
                                        تلگرام
                                    </a>
                                    <a v-if="props.rowData.instagram" :href="props.rowData.instagram"
                                       :title="'اینستاگرام' + ' ' + props.rowData.store_name"
                                       rel="nofollow noopener"
                                       target="_blank" class="mr-2">
                                        <i class="fa fa-instagram fa-lg"></i>
                                        اینستاگرام
                                    </a>
                                    <a v-if="props.rowData.linkedin" :href="props.rowData.linkedin"
                                       :title="'لینکدین' + ' ' + props.rowData.store_name"
                                       rel="nofollow noopener"
                                       target="_blank" class="mr-2">
                                        <i class="fa fa-telegram fa-lg"></i>
                                        لینکدین
                                    </a>
                                </div>
                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                        class="fa fa-lg fa-map-marker text-secondary"></i>
                                    آدرس: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    {{ props.rowData.user.city.state.name.trim() + '، ' +
                                    props.rowData.user.city.name.trim() + '، ' + props.rowData.address }}
                                </div>
                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                        class="fa fa-lg fa-phone text-secondary"></i>
                                    تلفن: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    <a :href="'tel:' + props.rowData.tel" rel="nofollow">
                                        {{ props.rowData.pre_tel }}{{ props.rowData.tel }}
                                    </a>
                                </div>
                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                        class="fa fa-lg fa-fax text-secondary"></i>
                                    فکس: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    {{ props.rowData.pre_fax }}{{ props.rowData.fax }}
                                </div>

                                <template v-if="props.rowData.user.mobile_public">
                                    <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                            class="fa fa-lg fa-mobile text-secondary"></i>
                                        موبایل: </label>
                                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                        <a :href="'tel:' + props.rowData.user.mobile" rel="nofollow">
                                            {{ props.rowData.user.mobile }}
                                        </a>
                                    </div>
                                </template>

                                <label class="col-xl-4 col-lg-4 col-md-4 col-sm-12 col-12"><i
                                        class="fa fa-lg fa-comment text-secondary"></i>
                                    شرح فعالیت: </label>
                                <div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 col-12">
                                    {{ props.rowData.activity_description }}
                                </div>
                            </div>
                        </div>

                        <!--<div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                            <div class="row">
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-3 text-center"></div>
                            </div>
                        </div>
                        -->
                    </div>
                </div>
            </div>
        </template>

    </my-list>
</template>

<script>
    export default {
        components: {
            MyList: () => import('./../../../components/myList'),
        },
        data: function () {
            let self = this;

            return {
                fields: [
                    {
                        name: '__slot:card',
                        title: '',
                    },
                ],
                sortOrder: [{
                    field: 'api_sellers.store_name',
                    sortField: 'api_sellers.store_name',
                    direction: 'asc'
                }],
                appendParams: {state_id: '', city_id: ''},
                filters: [
                    {
                        name: 'state_id',
                        label: 'استان',
                        options: function () {
                            return self.allStates;
                        },
                        relations: [
                            {
                                name: 'city_id',
                                label: 'شهر',
                                options: function () {
                                    return self.allCities.filter(function (el) {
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
            'all-states': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-cities': {
                type: Array,
                default() {
                    return [];
                }
            },
            'user': {
                type: Object,
                default() {
                    return null;
                }
            },
        },
        methods: {
            onLoadingData: function () {
                $('.sellers-list').show();
                //console.log('p');
                $('#statesList').hide();
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'sellers';
            },
        },
        created() {
            //window.WW = this;
        }
    }
</script>

<style type="text/css">
    .table.table-div.sellers-list {
        display: none;
    }
</style>
