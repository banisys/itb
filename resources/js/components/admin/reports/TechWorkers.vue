<template>
    <div>

        <div>
            <button :class="['btn float-right ml-1', appendParams.date === '' ? 'btn-primary' : 'btn-outline-primary']"
                    @click.prevent="filterDate('')">
                همه
            </button>
            <button
                :class="['btn float-right ml-1', appendParams.date === 'lm' ? 'btn-primary' : 'btn-outline-primary']"
                @click.prevent="filterDate('lm')">
                ماه گذشته
            </button>
            <button
                :class="['btn float-right ml-1', appendParams.date === 'tm' ? 'btn-primary' : 'btn-outline-primary']"
                @click.prevent="filterDate('tm')">
                این ماه
            </button>
            <button
                :class="['btn float-right ml-1', appendParams.date === 'lw' ? 'btn-primary' : 'btn-outline-primary']"
                @click.prevent="filterDate('lw')">
                هفته گذشته
            </button>
            <button
                :class="['btn float-right ml-1', appendParams.date === 'tw' ? 'btn-primary' : 'btn-outline-primary']"
                @click.prevent="filterDate('tw')">
                این هفته
            </button>
            <button :class="['btn float-right ml-1', appendParams.date === 'y' ? 'btn-primary' : 'btn-outline-primary']"
                    @click.prevent="filterDate('y')">
                دیروز
            </button>
            <button :class="['btn float-right ml-1', appendParams.date === 't' ? 'btn-primary' : 'btn-outline-primary']"
                    @click.prevent="filterDate('t')">
                امروز
            </button>
        </div>

        <my-list
            model="Report"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="[]"
            search
            table-class="table-responsive table-hover table-sm"
            :filters="filters"
            show-top-pagination
        >

            <template slot="date" slot-scope="props">
                <span class="en" dir="ltr">{{ props.rowData.created_at }}</span>
                <span class="text-sm text-secondary ml-1">{{ props.rowData.day_of_week }}</span>
            </template>


            <template slot="action" slot-scope="props">
                {{ types[props.rowData.actionable_type + '.' + props.rowData.action] }}

                <template v-if="props.rowData.actionable">
                    <template v-if="props.rowData.action === 'login' || props.rowData.action === 'logout'">
                        {{ props.rowData.actionable.id === props.rowData.user_id ? 'خودش' : props.rowData.actionable.name }}
                    </template>
                    <template v-else>
                        {{ props.rowData.actionable_id }}
                    </template>
                </template>
                <template v-else>
                    <span class="text-secondary line-through">حذف شده</span>
                </template>

            </template>



        </my-list>
    </div>
</template>

<script>
export default {
    name: 'admin-report-tech-workers-list',
    data() {
        let self = this;

        return {

            fields: [
                {
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                },
                {
                    name: 'user.name',
                    title: 'کارشناس',
                    titleClass: 'text-left',
                    dataClass: 'text-left',
                },
                {
                    name: '__slot:date',
                    title: 'تاریخ',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                },
                /*{
                    name: '__slot:actionable_type',
                    title: 'منبع',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:actionable_id',
                    title: 'شناسه منبع',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                },*/
                {
                    name: '__slot:action',
                    title: 'نوع عملیات',
                    titleClass: 'text-left',
                    dataClass: 'text-left',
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
            filters: [
            {
              name: 'admin_id',
              label: 'کارشناس فنی',
              hide: self.$root.can('onlyown', 'Report', self.user),
              options: function () {
                return self.allAdmins;
              }
            },
            {
              name: 'date',
              label: 'بازه زمانی',
              hide: true,
              options() {
                return [
                  {text: 'امروز', value: 't'},
                  {text: 'دیروز', value: 'y'},
                  {text: 'این هفته', value: 'tw'},
                  {text: 'هفته گذشته', value: 'lw'},
                  {text: 'این ماه', value: 'tm'},
                  {text: 'ماه گذشته', value: 'lm'},
                  {text: 'همه', value: ''},
                ];
              }
            },
            {
              name: 'type',
              label: 'نوع عملیات',
              options() {
                return [
                  {text: self.types['user.login'], value: 'user.login'},
                  {text: self.types['user.logout'], value: 'user.logout'},
                  {text: self.types['product.created'], value: 'product.created'},
                  {text: self.types['product.updated'], value: 'product.updated'},
                  {text: self.types['sbproduct.joined'], value: 'sbproduct.joined'},
                  {text: self.types['sbproduct.unjoined'], value: 'sbproduct.unjoined'},
                  {text: self.types['sbproduct.permanent_rejection'], value: 'sbproduct.permanent_rejection'},
                  {text: self.types['sbproduct.temporary_rejection'], value: 'sbproduct.temporary_rejection'},
                  {text: self.types['sbproduct.created'], value: 'sbproduct.created'},
                  {text: self.types['sbproduct.updated'], value: 'sbproduct.updated'},
                  {text: self.types['price.bot-link-rejected'], value: 'price.bot-link-rejected'},
                  {text: self.types['price.bot-link-approved'], value: 'price.bot-link-approved'},
                ];
              }
            },
          ],
          types: {
            'user.login': 'ورود به حساب کاربری',
            'user.logout': 'خروج از حساب کاربری',
            'product.created': 'ایجاد کالا',
            'product.updated': 'ویرایش کالا',
            'sbproduct.joined': 'اتصال کالای رباتی',
            'sbproduct.unjoined': 'قطع اتصال کالای رباتی',
            'sbproduct.temporary_rejection': 'رد موقت کالای رباتی',
            'sbproduct.permanent_rejection': 'رد دائم کالای رباتی',
            'sbproduct.created': 'ایجاد کالای رباتی',
            'sbproduct.updated': 'ویرایش کالای رباتی',
            'price.bot-link-rejected': 'رد لینک ربات قیمت',
            'price.bot-link-approved': 'تایید لینک ربات قیمت',
          },
          actionable_types: {
            'sbproduct' : 'کالای فروشگاه',
            'product' : 'کالا',
            'price' : 'قیمت',
            'user' : 'کاربر',
          },
          appendParams: {type: '', date: 't', admin_id: ''},
        };
    },
    props: {
      user: {
        type: Object,
        required: true
      },
      allAdmins: {
        type: Array,
        default() {
          return [];
        }
      },
    },
    computed: {
        apiUrl() {
            return this.$root.siteUrl + 'admin/reports/tech-workers?ctrl=ajax';
        },
        table() {
            return this.$children[0] ? this.$children[0].$refs.vuetable : null;
        },
    },
    methods: {
        filterDate(d) {
            let self = this;

            self.appendParams.date = d;
            self.table.refresh();
        },
    },
    mounted() {

    }
}
</script>
