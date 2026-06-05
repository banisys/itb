<template>
    <div>
        <my-list
            :api-url="apiUrl"
            :api-token="$root.api_token"
            :fields="fields"
            search
            :row-class="rowClass"
            table-class="table table-responsive table-hover table-sm"
            @load-error="$root.fireError"
            @onSelectData="onSelectData"
            :filters="filters"
            :append-params="appendParams"
            :show-top-pagination="false"
        >
            <template slot="store_name" slot-scope="props">
                <a href="#" @click.prevent="filterById(props.rowData.id)">
                    <i class="fa fa-external-link"></i>
                </a>
                {{ props.rowData.store_name }}
            </template>

            <template slot="negative_score" slot-scope="props">
                <span class="text-danger en" dir="ltr">
                    <template v-if="props.rowData.negative_score > 0">
                        -
                    </template>
                    {{ props.rowData.negative_score }}
                    <i class="fa fa-caret-down"></i>
                </span>
            </template>

            <template slot="bot_status" slot-scope="props">
                <span v-if="props.rowData.user.bot"
                      :class="[bot_statuses[props.rowData.user.bot.status]['color']]"
                      :title="bot_statuses[props.rowData.user.bot.status]['title']">
                    <i :class="['fa', 'fa-lg', bot_statuses[props.rowData.user.bot.status]['icon']]"></i>
                </span>
                <span v-else title="بدون ربات">
                    <i :class="['fa', 'fa-lg', 'fa-exclamation-triangle']"></i>
                </span>
            </template>

        </my-list>
    </div>
</template>

<script>
    export default {
        name: "spa-admin-crm-list",
        data() {
            let self = this;

            let fields = [{
                name: '__sequence',
                title: 'ردیف',
                titleClass: 'text-center',
                dataClass: 'text-center',
                width: '1%',
            }];

            if (self.checkedBox) {
                fields.push(
                    {
                        name: '__checkbox',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                );
            }

            fields.push(
                {
                    name: '__slot:store_name',
                    title: 'فروشگاه',
                    sortField: 'store_name',
                    titleClass: 'text-left',
                    dataClass: 'text-left',
                },
            );
            fields.push(
                {
                    name: '__slot:negative_score',
                    title: 'امتیاز منفی',
                    sortField: 'negative_score',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                }
            );
            fields.push(
                {
                    name: 'manager_name',
                    title: 'مدیر',
                    sortField: 'manager_name',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                }
            );
            fields.push(
                {
                    name: '__slot:bot_status',
                    title: 'ربات',
                    titleClass: 'text-center nowrap',
                    dataClass: 'text-center',
                    width: '1%',
                }
            );
            fields.push(
                {
                    name: 'id',
                    title: 'شناسه',
                    sortField: 'id',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '80px',
                }
            );

            return {
                bot_statuses: {
                    'a': {color: 'text-success', title: 'تایید شده', icon: 'fa-check-circle'},
                    'r': {color: 'text-danger', title: 'رد شده', icon: 'fa-times-circle'},
                    'p': {color: 'text-warning', title: 'منتظر بررسی', icon: 'fa-clock-o'},
                },
                fields: fields,
                filters: [
                    {
                        name: 'type',
                        label: 'فیلتر نوع',
                        options() {
                            return [
                                {text: 'فروشگاه', value: 'store'},
                                {text: 'فایل', value: 'file'},
                            ];
                        }
                    },
                    {
                        name: 'user_active',
                        label: 'وضعیت حساب کاربری',
                        options() {
                            return [
                                {text: 'محدود شده', value: 0},
                                {text: 'فعال', value: 1},
                                {text: 'ایمیل فعال سازی', value: 2},
                            ];
                        }
                    },
                    {
                        name: 'user_gender',
                        label: 'جنسیت',
                        options: function () {
                            return [
                                {text: 'مرد', value: 'male'},
                                {text: 'زن', value: 'female'}
                            ];
                        }
                    },
                    {
                        name: 'status',
                        label: 'وضعیت پروفایل',
                        options() {
                            return [
                                {text: 'تایید شده', value: 'a'},
                                {text: 'منتظر بررسی', value: 'p'},
                                {text: 'رد شده', value: 'r'},
                            ];
                        }
                    },
                    {
                        name: 'user_bot_status',
                        label: 'وضعیت ربات',
                        options() {
                            return [
                                {text: 'تایید شده', value: 'a'},
                                {text: 'منتظر بررسی', value: 'p'},
                                {text: 'رد شده', value: 'r'},
                                {text: 'بدون ربات', value: 'na'},
                            ];
                        }
                    },
                    {
                        name: 'website',
                        label: 'وضعیت سایت',
                        options() {
                            return [
                                {text: 'دارای سایت', value: '1'},
                                {text: 'بدون سایت', value: '0'},
                            ];
                        }
                    },
                    {
                        name: 'state_id',
                        label: 'استان',
                        options() {
                            return self.$root.all_states;
                        },
                        relations: [
                            {
                                name: 'city_id',
                                label: 'شهر',
                                options() {
                                    return self.$root.all_cities.filter(function (el) {
                                        if (el.state_id === self.appendParams['state_id']) return el;
                                    });
                                }
                            },
                        ],
                    },
                    {
                        name: 'violation',
                        label: 'وضعیت تخلف',
                        options() {
                            return [
                                {text: 'دارای تخلف', value: '1'},
                                {text: 'بدون تخلف', value: '0'},
                            ];
                        }
                    },
                    {
                        name: 'service_type',
                        label: 'نوع سرویس',
                        options() {
                            return [
                                {text: 'پنل', value: 'membership'},
                                {text: 'بنر', value: 'banner'},
                                //{text: 'اسلایدشو', value: 'slide'},
                                //{text: 'پیشنهاد ویژه', value: 'special_suggestion'},
                            ];
                        }
                    },
                    {
                        name: 'service_active',
                        label: 'وضعیت سرویس',
                        options() {
                            return [
                                {text: 'فعال', value: 'a', color: 'text-success'},
                                {text: 'غیر فعال', value: 'u', color: 'text-danger'},
                                {text: 'بدون سرویس', value: 'na', color: 'text-white'},
                                {text: 'یک هفته مانده', value: '1w', color: 'text-warning'},
                                {text: 'دو هفته مانده', value: '2w', color: 'text-warning'},
                                {text: 'یک ماه مانده', value: '1m', color: 'text-warning'},
                                {text: 'یک هفته گذشته', value: '-1w', color: 'text-danger'},
                                {text: 'دو هفته گذشته', value: '-2w', color: 'text-danger'},
                                {text: 'یک ماه گذشته', value: '-1m', color: 'text-danger'},
                            ];
                        }
                    }
                ],
                appendParams: {type: '', service_active: '', service_type: '', violation: '', city_id: '',
                    state_id: '', website: '', user_bot_status: '', status: '', user_gender: '',
                    user_active: ''}
            };
        },
        props: {
            apiUrl: {
                type: String,
                required: true
            },
            checkedBox: {
                type: Boolean,
                default() {
                    return false;
                }
            },
        },
        methods: {
            onSelectData: function (isChecked, dataItem) {
                this.$emit('onSelectData', isChecked, dataItem);
            },
            filterById(seller_id) {
                let key = this.$root.app_url + '/admin/crm';

                let st = localStorage.getItem(key);
                st = JSON.parse(st);
                if (st && st.appendParams) {
                    for (let attr in st.appendParams) {
                        if (st.appendParams.hasOwnProperty(attr)) {
                            st.appendParams[attr] = '';
                        }
                    }
                } else {
                    st = {
                        appendParams: {},
                        currentPage: 1,
                        sortOrder: {}
                    };
                }

                st.appendParams.q = 'id:' + seller_id;
                localStorage.setItem(key, JSON.stringify(st));

                window.open(key);
            },
            rowClass(data, index) {
                return data.type === 'file' ? 'table-warning' : '';
            }
        },
        created() {
            //console.log(this.$root);
        }
    }
</script>

<style scoped>

</style>
