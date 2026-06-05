<template>
    <div>
        <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>

        <div class="admin-navbar">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-12 col-12">
                        <a v-if="app_version" :href="app_url" target="_blank" class="navbar-brand en">
                            {{ app_name }} ({{ app_version }})
                        </a>
                    </div>
                    <div class="col-xl-1 col-lg-1 col-md-1 col-sm-1 col-1">
                        <notify v-if="can('_list', 'Notify')" :user="current_user"></notify>
                    </div>
                    <div class="col-xl-7 col-lg-7 col-md-5 col-sm-11 col-11"></div>
                    <div class="col-xl-2 col-lg-2 col-md-3 col-sm-12 col-12">
                        <div v-if="current_user" class="nav-item dropdown">
                            <a href="#" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                               class="nav-link dropdown-toggle"><i class="fa fa-user-circle" style="margin-left: 5px;"></i>
                                <span>{{ current_user.name }}</span>
                            </a>
                            <div aria-labelledby="navbarDropdownMenuLink" class="dropdown-menu shadow">
                                <a :href="app_url + '/admin'" class="dropdown-item"><i class="fa fa-dashboard"></i> داشبورد </a>
                                <div class="dropdown-divider"></div>

                                <router-link v-if="$root.can('dashboard', 'Crm')" :to="{ name: 'admin.crm.index' }"
                                             class="dropdown-item">
                                    <i class="fa fa-leaf"></i>
                                    داشبورد CRM
                                </router-link>

                                <a v-if="$root.can('_list', 'CrmFile')" :href="app_url + '/admin/crm-files'" class="dropdown-item"><i
                                    class="fa fa-leaf"></i> CRM Files </a>
                                <a v-if="$root.can('view', 'Calendar')" :href="app_url + '/admin/calendar'" class="dropdown-item"><i
                                    class="fa fa-leaf"></i> تقویم </a>
                                <div class="dropdown-divider"></div>
                                <a :href="app_url + '/admin/logout'" class="dropdown-item">
                                    <i class="fa fa-power-off"></i> خروج </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-12 col-12 admin-sidebar">
                    <div id="sidebar-accordion" class="container-fluid">
                        <div class="list-group list-group-flush">
                            <a :href="app_url + '/admin'"
                               class="list-group-item list-group-item-action"><i
                                class="fa fa-home"></i>خانه
                            </a>
                            <a href="#" data-toggle="collapse" data-target="#dashboard" aria-expanded="false" aria-controls="dashboard"
                               class="list-group-item list-group-item-action"><i class="fa fa-dashboard"></i>داشبورد</a>
                            <div id="dashboard" data-parent="#sidebar-accordion" class="collapse hide">
                                <a v-if="$root.can('_list', 'Page')" :href="app_url + '/admin/pages'"
                                   class="list-group-item list-group-item-action ">صفحات</a>
                                <a v-if="$root.can('_list', 'Widget')" :href="app_url + '/admin/widgets'"
                                   class="list-group-item list-group-item-action ">ویجت ها</a>
                                <a v-if="$root.can('_list', 'Menu')" :href="app_url + '/admin/menus'"
                                   class="list-group-item list-group-item-action ">منوها</a>
                                <a v-if="$root.can('delete', 'CacheKey')" :href="app_url + '/admin/cachekeys/delete-full'"
                                   class="list-group-item list-group-item-action">حذف ذخیره ساز بطور کامل</a>
                            </div>

                            <template v-if="$root.can('dashboard', 'Crm') || $root.can('_list', 'CrmFile') || $root.can('view', 'Calendar')">
                                <a href="#" data-toggle="collapse" data-target="#CRM" aria-expanded="false" aria-controls="CRM"
                                   class="list-group-item list-group-item-action"><i class="fa fa-leaf"></i>CRM </a>
                                <div id="CRM" data-parent="#sidebar-accordion" class="collapse hide">

                                    <router-link v-if="$root.can('dashboard', 'Crm')" :to="{ name: 'admin.crm.index' }"
                                                 class="list-group-item list-group-item-action">
                                        <i class="fa fa-leaf"></i>
                                        داشبورد CRM
                                    </router-link>

                                    <a v-if="$root.can('_list', 'CrmFile')" :href="app_url + '/admin/crm-files'"
                                       class="list-group-item list-group-item-action ">CRM Files</a>
                                    <a v-if="$root.can('view', 'Calendar')" :href="app_url + '/admin/calendar'"
                                       class="list-group-item list-group-item-action ">تقویم</a>
                                </div>
                            </template>

                            <template
                                v-if="$root.can('_list', 'User') || $root.can('_list', 'Seller') || $root.can('_list', 'Role') || $root.can('_list', 'Violation') || $root.can('_list', 'SalesExpert')">
                                <a href="#" data-toggle="collapse" data-target="#userManagement" aria-expanded="false"
                                   aria-controls="userManagement"
                                   class="list-group-item list-group-item-action"><i class="fa fa-users"></i>مدیریت کاربران </a>
                                <div id="userManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                    <a v-if="$root.can('_list', 'User')" :href="app_url + '/admin/users'"
                                       class="list-group-item list-group-item-action ">کاربران</a>
                                    <a v-if="$root.can('_list', 'Seller')" :href="app_url + '/admin/sellers'"
                                       class="list-group-item list-group-item-action ">فروشندگان</a>
                                    <a v-if="$root.can('_list', 'Role')" :href="app_url + '/admin/roles'"
                                       class="list-group-item list-group-item-action ">گروه های کاربری</a>
                                    <a v-if="$root.can('_list', 'Violation')" :href="app_url + '/admin/violations'"
                                       class="list-group-item list-group-item-action ">تخلفات</a>
                                    <router-link v-if="$root.can('_list', 'SalesExpert')" :to="{ name: 'spa.admin.sales-experts.index' }"
                                                 class="list-group-item list-group-item-action">
                                       کارشناسان فروش
                                    </router-link>
                                </div>
                            </template>

                            <template v-if="$root.can('_list', 'UrlMeta')">
                                <a href="#" data-toggle="collapse" data-target="#SEO" aria-expanded="false" aria-controls="SEO"
                                   class="list-group-item list-group-item-action"><i class="fa fa-line-chart"></i>سئو</a>
                                <div id="SEO" data-parent="#sidebar-accordion" class="collapse hide">
                                    <a v-if="$root.can('_list', 'UrlMeta')" :href="app_url + '/admin/url-metas'"
                                       class="list-group-item list-group-item-action ">همه متاها</a>
                                    <a v-if="$root.can('_list', 'UrlMeta')" :href="app_url + '/admin/category-url-metas'"
                                       class="list-group-item list-group-item-action ">متای صفحات کتگوری</a>
                                    <a v-if="$root.can('_list', 'UrlMeta')" :href="app_url + '/admin/category-prices-url-metas'"
                                       class="list-group-item list-group-item-action ">متای صفحات قیمت کتگوری</a>
                                    <a v-if="$root.can('_list', 'UrlMeta')" :href="app_url + '/admin/category-brand-url-metas'"
                                       class="list-group-item list-group-item-action ">متای صفحات کتگوری برند</a>
                                    <a v-if="$root.can('_list', 'UrlMeta')" :href="app_url + '/admin/category-brand-prices-url-metas'"
                                       class="list-group-item list-group-item-action ">متای صفحات قیمت کتگوری برند</a>
                                </div>
                            </template>

                            <template
                                v-if="$root.can('_list', 'Category') || $root.can('_list', 'Brand') || $root.can('_list', 'Guaranty') || $root.can('_list', 'Product') || $root.can('_list', 'Price') || $root.can('_list', 'CField') || $root.can('_list', 'Tag')">
                                <a href="#" data-toggle="collapse" data-target="#productManagement" aria-expanded="false"
                                   aria-controls="productManagement" class="list-group-item list-group-item-action"><i
                                    class="fa fa-cubes"></i>مدیریت محصولات</a>
                                <div id="productManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                    <a v-if="$root.can('_list', 'Category')" :href="app_url + '/admin/categories'"
                                       class="list-group-item list-group-item-action ">دسته بندی محصولات</a>
                                    <a v-if="$root.can('_list', 'Brand')" :href="app_url + '/admin/brands'"
                                       class="list-group-item list-group-item-action ">برندها</a>
                                    <a v-if="$root.can('_list', 'Guaranty')" :href="app_url + '/admin/guaranties'"
                                       class="list-group-item list-group-item-action ">گارانتی ها</a>
                                    <a v-if="$root.can('_list', 'Product')" :href="app_url + '/admin/products'"
                                       class="list-group-item list-group-item-action ">محصولات</a>
                                    <a v-if="$root.can('duplicate-joining', 'Product')" :href="app_url + '/admin/products/duplicate-joining'"
                                       class="list-group-item list-group-item-action ">ادغام محصولات</a>
                                    <a v-if="$root.can('_list', 'Price')" :href="app_url + '/admin/prices'"
                                       class="list-group-item list-group-item-action ">قیمت محصولات</a>
                                    <a v-if="$root.can('_list', 'CField')" :href="app_url + '/admin/c-fields'"
                                       class="list-group-item list-group-item-action ">فیلدهای سفارشی</a>
                                    <a v-if="$root.can('_list', 'Tag')" :href="app_url + '/admin/tags'"
                                       class="list-group-item list-group-item-action ">برچسب ها</a>
                                </div>
                            </template>

                            <template
                                v-if="$root.can('_list', 'Bot') || $root.can('_list', 'ProductBot') || $root.can('_list', 'ProductBotReader')">
                                <a href="#" data-toggle="collapse" data-target="#botManagement" aria-expanded="false"
                                   aria-controls="botManagement"
                                   class="list-group-item list-group-item-action"><i class="fa fa-android"></i>مدیریت ربات</a>
                                <div id="botManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                    <a v-if="$root.can('_list', 'Bot')" :href="app_url + '/admin/bots'"
                                       class="list-group-item list-group-item-action ">ربات قیمت خوان</a>
                                    <a v-if="$root.can('_list', 'ProductBot')" :href="app_url + '/admin/product-bots'"
                                       class="list-group-item list-group-item-action ">ربات اتریبیوت خوان</a>
                                    <a v-if="$root.can('_list', 'ProductBotReader')" :href="app_url + '/admin/product-bot-readers'"
                                       class="list-group-item list-group-item-action ">ربات کالاخوان</a>
                                </div>
                            </template>

                            <template
                                v-if="$root.can('_list', 'SellerProduct') || $root.can('_list', 'SelectProduct') || $root.can('_list', 'PossibilityProduct') || $root.can('_list', 'CreateProduct') || $root.can('_list', 'AssignmentProduct') || $root.can('_list', 'CompleteProduct')">
                                <a href="#" data-toggle="collapse" data-target="#sellersProductsManagement" aria-expanded="false"
                                   aria-controls="sellersProductsManagement" class="list-group-item list-group-item-action"><i
                                    class="fa fa-list"></i>سفارشات ساخت کالا</a>
                                <div id="sellersProductsManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                    <a v-if="$root.can('_list', 'SellerProduct')" :href="app_url + '/admin/sellers-products'"
                                       class="list-group-item list-group-item-action ">کالاهای فروشندگان</a>
                                    <a v-if="$root.can('_list', 'SelectProduct')" :href="app_url + '/admin/select-products'"
                                       class="list-group-item list-group-item-action ">انتخاب کالا</a>
                                    <a v-if="$root.can('_list', 'PossibilityProduct')" :href="app_url + '/admin/possibility-products'"
                                       class="list-group-item list-group-item-action ">امکان سنجی کالا</a>
                                    <a v-if="$root.can('_list', 'CreateProduct')" :href="app_url + '/admin/create-products'"
                                       class="list-group-item list-group-item-action ">ساخت اولیه کالا</a>
                                    <a v-if="$root.can('_list', 'AssignmentProduct')" :href="app_url + '/admin/assignment-products'"
                                       class="list-group-item list-group-item-action ">ارجاع کالا</a>
                                    <a v-if="$root.can('_list', 'CompleteProduct')" :href="app_url + '/admin/complete-products'"
                                       class="list-group-item list-group-item-action ">تکمیل کالا</a>
                                </div>
                            </template>

                            <template v-if="$root.can('_list', 'Comment') || $root.can('_list', 'Message') || $root.can('_list', 'UserReport')">
                                <a href="#" data-toggle="collapse" data-target="#messageManagement" aria-expanded="false"
                                   aria-controls="messageManagement" class="list-group-item list-group-item-action"><i
                                    class="fa fa-wechat"></i>مدیریت پیام ها</a>
                                <div id="messageManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                    <a v-if="$root.can('_list', 'Comment')" :href="app_url + '/admin/comments'"
                                       class="list-group-item list-group-item-action ">دیدگاه ها
                                        <span class="badge badge-pill badge-primary"></span>
                                    </a>
                                    <a v-if="$root.can('_list', 'Message')" :href="app_url + '/admin/messages'"
                                       class="list-group-item list-group-item-action">پیغام ها
                                        <span class="badge badge-pill badge-primary"></span></a>
                                    <a v-if="$root.can('_list', 'UserReport')" :href="app_url + '/admin/user-reports'"
                                       class="list-group-item list-group-item-action ">تخلفات گزارش شده
                                        <span class="badge badge-pill badge-primary"></span>
                                    </a>
                                    <a v-if="$root.can('_list', 'ContactFaq')" :href="app_url + '/admin/contact-faqs'"
                                       class="list-group-item list-group-item-action ">پرسش و پاسخ ها
                                      <span class="badge badge-pill badge-primary"></span>
                                    </a>
                                  <a v-if="$root.can('_list', 'SiteFaq')" :href="app_url + '/admin/site-faqs'"
                                     class="list-group-item list-group-item-action ">پرسش و پاسخ سایت
                                    <span class="badge badge-pill badge-primary"></span>
                                  </a>
                                </div>
                            </template>

                            <template v-if="$root.can('_list', 'Order')">
                                <a href="#" data-toggle="collapse" data-target="#financialManagement" aria-expanded="false"
                                   aria-controls="financialManagement" class="list-group-item list-group-item-action">
                                    <i class="fa fa-money"></i>مدیریت مالی</a>
                                <div id="financialManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                  <a v-if="$root.can('_list', 'SellerService')" :href="app_url + '/admin/seller-services'"
                                     class="list-group-item list-group-item-action ">سرویس های مشتری</a>
                                </div>
                                <div id="financialManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                    <a v-if="$root.can('_list', 'Order')" :href="app_url + '/admin/orders'"
                                       class="list-group-item list-group-item-action "> (old)سفارشات</a>
                                </div>

                              <div id="financialManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                <a v-if="$root.can('_list', 'DiscountCode')" :href="app_url + '/admin/discount-codes'"
                                   class="list-group-item list-group-item-action ">کد تخفیف ها</a>
                              </div>
                              <div id="financialManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                <a v-if="$root.can('_list', 'DiscountCode')" :href="app_url + '/admin/discount-code-logs'"
                                   class="list-group-item list-group-item-action ">لاگ کد تخفیف ها</a>
                              </div>
                              <div id="financialManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                <a v-if="$root.can('_list', 'Invoice')" :href="app_url + '/admin/invoices'"
                                   class="list-group-item list-group-item-action ">سفارشات</a>
                              </div>
                              <div id="financialManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                <a v-if="$root.can('_list', 'Payment')" :href="app_url + '/admin/payments'"
                                   class="list-group-item list-group-item-action ">پرداخت</a>
                              </div>
                            </template>

                            <template v-if="$root.can('_list', 'Link') || $root.can('_list', 'LinkCategory')">
                                <a href="#" data-toggle="collapse" data-target="#linkManagement" aria-expanded="false"
                                   aria-controls="linkManagement"
                                   class="list-group-item list-group-item-action"><i class="fa fa-link"></i>مدیریت لینک ها </a>
                                <div id="linkManagement" data-parent="#sidebar-accordion" class="collapse hide">
                                    <a v-if="$root.can('_list', 'Link')" :href="app_url + '/admin/links'"
                                       class="list-group-item list-group-item-action ">لینک ها</a>
                                    <a v-if="$root.can('_list', 'LinkCategory')" :href="app_url + '/admin/link-categories'"
                                       class="list-group-item list-group-item-action ">دسته بندی لینک ها</a>
                                </div>
                            </template>

                            <template
                                v-if="$root.can('_list', 'Setting') || $root.can('_list', 'File') || $root.can('_list', 'Membership') || $root.can('_list', 'Banner') || $root.can('_list', 'Bank') || $root.can('_list', 'State') || $root.can('_list', 'City')">
                                <a href="#" data-toggle="collapse" data-target="#baseInformation" aria-expanded="false"
                                   aria-controls="baseInformation" class="list-group-item list-group-item-action">
                                    <i class="fa fa-cogs"></i>اطلاعات پایه </a>
                                <div id="baseInformation" data-parent="#sidebar-accordion" class="collapse hide">
                                    <a v-if="$root.can('_list', 'Setting')" :href="app_url + '/admin/settings'"
                                       class="list-group-item list-group-item-action ">تنظیمات</a>
                                    <a v-if="$root.can('_list', 'Setting')" :href="app_url + '/admin/phpinfo'"
                                       target="_blank" class="list-group-item list-group-item-action ">phpinfo</a>
                                    <a v-if="$root.can('_list', 'File')" :href="app_url + '/admin/files'"
                                       class="list-group-item list-group-item-action ">مدیریت رسانه</a>
                                    <a v-if="$root.can('_list', 'Membership')" :href="app_url + '/admin/memberships'"
                                       class="list-group-item list-group-item-action ">تعرفه های عضویت</a>
                                    <a v-if="$root.can('_list', 'Banner')" :href="app_url + '/admin/banners'"
                                       class="list-group-item list-group-item-action">تعرفه های بنرها</a>
                                    <a v-if="$root.can('_list', 'Bank')" :href="app_url + '/admin/banks'"
                                       class="list-group-item list-group-item-action ">بانک ها</a>
                                    <a v-if="$root.can('_list', 'State')" :href="app_url + '/admin/states'"
                                       class="list-group-item list-group-item-action ">استان ها</a>
                                    <a v-if="$root.can('_list', 'City')" :href="app_url + '/admin/cities'"
                                       class="list-group-item list-group-item-action ">شهرها</a>
                                </div>
                            </template>

                            <a :href="app_url + '/admin/logout'" class="list-group-item list-group-item-action">
                                <i class="fa fa-power-off"></i>خروج </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-10 col-lg-10 col-md-9 col-sm-12 col-12 admin-content">
                    <div class="container-fluid">
                        <main>
                            <transition>
                                <router-view></router-view>
                            </transition>
                        </main>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style>
    .fade-enter-active, .fade-leave-active {
        transition: opacity .1s
    }

    .fade-enter, .fade-leave-active {
        opacity: 0
    }
</style>

<script>
    import Notify from "./components/Notify.vue";
    import Toastr from "toastr";
    export default {
        components: {Notify},
        data() {
            return {
                current_user: null,
                api_token: '',
                app_name: '',
                app_version: '',
                app_url: '',
                state: '',
                error: null,
                toastr: Toastr,
                loading: false,

                setting_active_product: null,
                setting_update_day: null,
                setting_contact_day: null,
                setting_contract_day: null,
                setting_expire_day: null,

                my_stores: null,
                must_contact: null,
                must_contract: null,
                must_followup: null,
                must_contact_for_extend: null,
                must_extend: null,
                must_create_product: null,
                must_update_price: null,
                must_activate_robot: null,

                free_stores: null,
                registered_stores: null,
                pause_stores: null,
                pause_to_free_stores: null,
                black_stores: null,
                store_relations: null,

                all_states: [],
                all_cities: [],
            }
        },
        methods: {
            /**
             *
             * @param action
             * @param model
             * @param user
             * @returns {boolean}
             */
            can(action, model, user) {
                let self = this;

                if (!user) {
                    user = self.current_user;
                }

                if (!user) {
                    return false;
                }

                if (!user.role.permissions[model]) {
                    return false;
                }

                return user.role.permissions[model][action] === "1";
            },
            /**
             *
             * @returns {boolean}
             */
            ready() {
                return this.state === 'ready';
            },
            /**
             *
             * @param sender
             * @returns {null}
             */
            getVueTable(sender) {
                if (sender && sender.$children) {
                    for (let i = 0; i < sender.$children.length; i++) {
                        if (sender.$children[i] && sender.$children[i].$refs && sender.$children[i].$refs.vuetable) {
                            return sender.$children[i].$refs.vuetable;
                        }
                    }
                }

                return null;
            },
            /**
             *
             * @param error
             */
            fireError(error) {
                let self = this;

                self.$root.loading = false;
                if (error.response) {
                    if (error.response.data && error.response.data.message) {
                        let msg = '<div class="ml-2"><div class="font-weight-bold">' + error.response.data.message + '</div>';

                        if (error.response.data.errors) {
                            msg = msg + '<ul class="mt-2">';
                            for (let attr in error.response.data.errors) {
                                if (error.response.data.errors.hasOwnProperty(attr)) {
                                    error.response.data.errors[attr].forEach(function (txt) {
                                        msg = msg + '<li>' + txt + '</li>';
                                    });
                                }
                            }
                            msg = msg + '</ul></div>';
                        }

                        self.$root.toastr.error(msg);
                        //self.$swal.fire({toast: true, html: msg, icon: 'error', showConfirmButton: false, timer: 3000});
                    } else {
                        self.$root.toastr.error(error.response.statusText);
                    }
                }
            },
            /**
             *
             */
            refresh() {
                let self = this;

                let to = self.$router.currentRoute;
                self.$router.replace('/');
                window.setTimeout(function () {
                    self.$router.replace(to);
                }, 0);
            },
            fetchData() {
                let self = this;

                this.loading = true;
                axios
                    .get('api/admin/init')
                    .then((response) => {
                        self.loading = false;

                        self.current_user = response.data.current_user;
                        self.app_name = response.data.app_name;
                        self.app_version = response.data.app_version;
                        self.app_url = response.data.app_url;

                        self.setting_active_product = response.data.setting_active_product;
                        self.setting_update_day = response.data.setting_update_day;
                        self.setting_contact_day = response.data.setting_contact_day;
                        self.setting_contract_day = response.data.setting_contract_day;
                        self.setting_expire_day = response.data.setting_expire_day;

                        self.my_stores = response.data.my_stores;
                        self.must_contact = response.data.must_contact;
                        self.must_contract = response.data.must_contract;
                        self.must_followup = response.data.must_followup;
                        self.must_contact_for_extend = response.data.must_contact_for_extend;
                        self.must_extend = response.data.must_extend;
                        self.must_create_product = response.data.must_create_product;
                        self.must_update_price = response.data.must_update_price;
                        self.must_activate_robot = response.data.must_activate_robot;
                        self.free_stores = response.data.free_stores;
                        self.registered_stores = response.data.registered_stores;
                        self.pause_stores = response.data.pause_stores;
                        self.pause_to_free_stores = response.data.pause_to_free_stores;
                        self.black_stores = response.data.black_stores;
                        self.store_relations = response.data.store_relations;

                        self.state = 'ready';

                        self.all_states = response.data.all_states;
                        self.all_cities = response.data.all_cities;
                    })
                    .catch((error) => {
                        self.fireError(error);
                    });
            }
        },
        created() {
            let apiToken = document.head.querySelector('meta[name="api-token"]');
            if (apiToken) {
                this.api_token = apiToken.content;
                axios.defaults.headers.common.Authorization = 'Bearer ' + this.api_token;

                this.fetchData();
            }

            if (this.toastr) {
                this.toastr.options.newestOnTop = true;
                this.toastr.options.positionClass = 'toast-top-left';
            }
        }
    }
</script>
