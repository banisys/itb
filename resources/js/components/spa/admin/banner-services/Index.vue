<template>
    <div v-if="$root.current_user">
        <div v-if="$root.can('_list', model)">
            <h1>قرارداد های بنر</h1>

            <div class="card" v-if="$root.ready()">
                <div v-if="$root.can('create', model)" class="card-header">
                    <button class="btn btn-primary" @click.prevent="create"><i class="fa fa-plus"></i> ایجاد قرارداد بنر جدید</button>
                </div>
                <div class="card-body" v-if="apiUrl">

                    <spa-admin-sellers-info v-if="store" :store="store"></spa-admin-sellers-info>

                    <my-list
                        :model="model"
                        :api-token="$root.api_token"
                        :user="$root.current_user"
                        :api-url="apiUrl"
                        :fields="fields"
                        :append-params="appendParams"
                        :filters="filters"
                        @onLoaded="onLoaded"
                        :sort-order="[{field: 'end_at', sortField: 'end_at', direction: 'desc'}]"
                        :default-custom-actions="['view']"
                        detail-row-component="spa-admin-banner-services-detail">

                        <template slot="banners" slot-scope="props">
                            <table v-if="props.rowData.modules.length" class="table table-bordered table-sm">
                                <tr>
                                    <th width="1%">ردیف</th>
                                    <th width="1%">موقعیت</th>
                                    <!--<th>صفحه / کتگوری</th>-->
                                </tr>
                                <tr v-for="(module, i) in props.rowData.modules">
                                    <td>{{ i + 1 }}</td>
                                    <td class="nowrap">{{ module.moduleposition.code }} - ({{ module.moduleposition.label }})</td>
                                    <!--<td>
                                <span v-for="page in module.pages" class="btn btn-sm m-1">
                                    {{ page.name }}
                                </span>
                                        <a v-for="category in module.categories" :href="category.link" target="_blank">
                                    <span class="btn btn-sm btn-secondary m-1">
                                        {{ category.name }}
                                    </span>
                                        </a>
                                    </td>-->
                                </tr>
                            </table>
                            <span v-else>بدون بنر</span>
                        </template>
                      <template slot="sales_expert" slot-scope="props">
                        {{ props.rowData.sales_expert ? props.rowData.sales_expert.name : '' }}
                      </template>
                        <template slot="start_at" slot-scope="props">
                    <span :title="props.rowData.start_at.substr(11, 8)">
                        {{ props.rowData.start_at.substr(0, 10) }}
                    </span>
                        </template>

                        <template slot="end_at" slot-scope="props">
                    <span :title="props.rowData.end_at.substr(11, 8)">
                        {{ props.rowData.end_at.substr(0, 10) }}
                    </span>
                        </template>

                        <template slot="active" slot-scope="props">
                    <span :class="actives[props.rowData.active]['color']"
                          :title="actives[props.rowData.active]['title']">
                            <i :class="['fa', 'fa-lg', actives[props.rowData.active]['icon']]"></i>
                    </span>
                        </template>

                        <template slot="amount" slot-scope="props">
                            {{ props.rowData.amount.toLocaleString() }}
                        </template>

                        <template slot="custom-actions" slot-scope="props">
                            <button v-if="$root.can('update', model)" class="btn btn-sm btn-success" title="ویرایش قرارداد"
                                    @click.prevent="edit(props.rowData, props.rowIndex)">
                                <i class="fa fa-pencil"></i>
                            </button>
                            <button v-if="$root.can('delete', model)" class="btn btn-sm btn-danger" title="حذف قرارداد"
                                    @click.prevent="destroy(props.rowData, props.rowIndex)">
                                <i class="fa fa-trash"></i>
                            </button>
                        </template>

                    </my-list>
                </div>
            </div>
        </div>
        <div v-else>
            <div class="alert alert-danger">
                محدودیت دسترسی
            </div>
        </div>
    </div>
</template>

<script>
    import Vue from 'vue';

    import SpaAdminBannerServicesDetail from './_Detail';
    import SpaAdminSellersInfo from "../sellers/_Info";
    Vue.component('spa-admin-banner-services-detail', SpaAdminBannerServicesDetail);

    export default {
        name: 'spa-admin-banner-services-index',
        components: {SpaAdminSellersInfo},
        data() {
            let self = this;

            return {
                model: 'BannerService',
                store_id: null,
                store: null,
                vuetable: null,
                actives: {
                    '1': {color: 'text-success', title: 'فعال', icon: 'fa-check-circle'},
                    '0': {color: 'text-danger', title: 'غیر فعال', icon: 'fa-times-circle'},
                },
                service_types: {
                    'new': {title: 'جدید'},
                    'renew': {title: 'تمدیدی'},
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
                      name: '__slot:sales_expert',
                      title: 'کارشناس فروش',
                      titleClass: 'text-left',
                      dataClass: 'text-left',
                    },
                    {
                        name: 'type',
                        title: 'نوع قرارداد',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap en',
                        callback(val) {
                            return val ? self.service_types[val]['title'] : '';
                        }
                    },
                    {
                        name: '__slot:banners',
                        title: 'بنرها',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:start_at',
                        title: 'تاریخ شروع',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap en',
                    },
                    {
                        name: '__slot:end_at',
                        title: 'تاریخ انقضا',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap en',
                    },
                    {
                        name: 'duration',
                        title: 'مدت (روز)',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap en',
                        callback(val) {
                            return val.toLocaleString();
                        }
                    },
                    {
                        name: '__slot:active',
                        title: 'وضعیت',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '70px',
                    },
                    {
                        name: '__slot:amount',
                        title: 'مبلغ (تومان)',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap en',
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
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
                appendParams: {},
                filters: [],
            };
        },
        methods: {
            onLoaded() {
                this.vuetable = this.$root.getVueTable(this);
                if (this.vuetable) {
                    this.store = this.vuetable.tablePagination.store;
                }
            },
            refreshList() {
                if (this.vuetable) {
                    this.vuetable.refresh();
                }
            },
            create() {
                this.$router.push({name: 'banner-services.create', params: {store_id: this.store_id}});
            },
            edit(data, index) {
                this.$router.push({name: 'banner-services.edit', params: {id: data.id}});
            },
            destroy(data, index) {
                let self = this;

                self.$swal({
                    title: 'حذف شود؟ آیا مطمئن هستید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، حذف کن!',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.$root.loadingAjax = true;
                        axios.delete('api/admin/banner-services/' + data.id)
                            .then((response) => {
                                self.$root.loadingAjax = false;

                                self.refreshList();

                                self.$root.toastr.success(response.data.message);
                            })
                            .catch((error) => {
                                self.$root.fireError(error);
                            });
                    }
                });
            }
        },
        computed: {
            apiUrl() {
                if (this.store_id) {
                    return this.$root.app_url + '/api/admin/banner-services/' + this.store_id;
                }

                return null;
            },
        },
        created() {
            //window.P1 = this;

            this.store_id = this.$route.params.store_id;
        }
    }
</script>
