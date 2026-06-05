<template>
    <div>
        <div style="">
            <div class="top-main shadow-sm">
                <div class="container" :class="['site.index', 'site.product'].includes(routeName) ? 'p-0' : ''">
                    <div class="row w-100 m-0">
                        <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 desktop-search-bar pl-0 pr-0">
                            <div class="row">
                                <div class="col-xx-3 col-el-3 col-xl-4 col-lg-4">
                                    <div class="row">
                                        <div class="col-6">
                                            <logo desktop/>
                                        </div>
                                        <div class="col-6">
                                            <site-categories></site-categories>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="col-xx-7 col-el-7 col-xl-6 col-lg-6 d-flex justify-content-center align-items-center">
                                    <div class="d-flex w-100">
                                        <search-header-box
                                            :general="routeName !== 'site.category.products'"
                                            :placeholder="$store.state.search.placeholder"
                                        />
                                    </div>
                                </div>
                                <div
                                    class="col-xx-2 col-el-2 col-xl-2 col-lg-2 d-flex align-items-center justify-content-end">
                                    <a :href="`${this.$root.siteUrl}user/register/seller`"
                                       class="btn btn-primary text-white">
                                        <i class="it it-store"></i>
                                        <span style="margin-right: 5px;">
                                                ثبت فروشگاه
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="top-red mb-3 shadow-sm">
            <div class="container" :class="['site.index', 'site.product'].includes(routeName) ? 'p-0' : ''">
                <div class="row">
                    <div class="col-xx-6 col-el-6 col-lg-7" style="line-height: 31px;">
                        <a :href="$root.siteUrl + 'sellers'">
                            فروشگاه های عضو
                            <span v-if="activeSellersCount" class="text-danger num-fa">
                                ({{ activeSellersCount }})
                            </span>
                        </a>
                    </div>
                    <div class="col-xx-6 col-el-6 col-lg-5  text-right">
                        <template v-if="!user">
                            <login-or-register/>
                        </template>
                        <template v-else>
                            <button class="btn btn-sm dropdown-toggle login-register-desktop" type="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="it it-user-login"></i>
                                <span class="text-truncate num-fa">
                                    {{ user['name'] || user['email'] || user['mobile'] }}
                                </span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-desktop">
                                <a class="dropdown-item" :href="'/' + group">داشبورد</a>
                                <template v-if="group === 'admin'">
                                    <a class="dropdown-item" :href="$root.siteUrl + 'admin/cachekeys/delete-current'">حذف
                                        کش
                                        این صفحه</a>
                                </template>
                                <div role="separator" class="dropdown-divider"></div>
                                <template v-if="group !== 'seller'">
                                    <a class="dropdown-item" :href="$root.siteUrl + group + '/logout'">خروج</a>
                                </template>
                                <template v-else>
                                    <logout-seller-mixin>
                                        <template slot-scope='{logout}'>
                                            <a class="dropdown-item" @click="logout">خروج</a>
                                        </template>
                                    </logout-seller-mixin>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import searchHeaderBox from '../../../../../components/site/search/components/headerBox'
import loginOrRegister from '../../login-or-register/Index'
import siteCategories from "@/js/components/Categories";
import logoutSellerMixin from "@/js/components/spa/seller/components/logoutSellerMixin";
import Logo from "../../../../Logo";

export default {
    components: {Logo, searchHeaderBox, siteCategories, loginOrRegister, logoutSellerMixin},
    props: ['activeSellersCount', 'user', 'group', 'routeName', 'isWordpress'],
    name: "desktop"
}
</script>