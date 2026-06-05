<template>
    <div>
        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>

        <!-- admin-crm-help -->
        <admin-crm-help></admin-crm-help>

        <!-- admin-crm-send-message-form -->
        <admin-crm-send-message-form v-if="appendParams" :channel="channel" :count="filterCount()"
                                     :filters="appendParams">
        </admin-crm-send-message-form>

        <!-- admin-crm-store-colors-form -->
        <admin-crm-store-colors-form @callback="refresh" :store="selected" :all-colors="allColors">
        </admin-crm-store-colors-form>

        <!-- admin-crm-store-tags-form -->
        <admin-crm-store-tags-form @callback="refresh" :store="selected" :all-tags="allStoreTags">
        </admin-crm-store-tags-form>

        <!-- admin-crm-sales-expert-comment-form -->
        <admin-crm-sales-expert-comment-form @callback="refresh" :store="selected">
        </admin-crm-sales-expert-comment-form>

        <!-- admin-crm-activity-description-form -->
        <admin-crm-activity-description-form @callback="refresh" :store="selected">
        </admin-crm-activity-description-form>

        <!-- admin-crm-membership-services-list -->
        <admin-crm-membership-services-list @callback="refresh" :store="selected" :user="user">
        </admin-crm-membership-services-list>

        <!-- admin-crm-banner-services-list -->
        <admin-crm-banner-services-list @callback="refresh" :store="selected" :user="user">
        </admin-crm-banner-services-list>

        <!-- admin-crm-store-relations-list -->
        <admin-crm-store-relations-list @callback="refresh" :allTags="allRelationTags" :store="selected" :user="user">
        </admin-crm-store-relations-list>

        <!-- admin-crm-store-relations2-list -->
        <admin-crm-store-relations2-list @callback="refresh" :allTags="allRelation2Tags" :store="selected" :user="user">
        </admin-crm-store-relations2-list>


        <div class="row">
            <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
                <my-list id="admin-crm-list" :api-url="$root.siteUrl + 'admin/crm'" :fields="fields" :user="user"
                         :append-params="appendParams" :default-custom-actions="[]" search no-data-template=""
                         :filters="filters"
                         table-class="table-div admin-crm" row-class="col-12"
                         detail-row-component="admin-crm-detail-row">

                    <template slot="card" slot-scope="props">
                        <div class="card shadow">
                            <div class="card-header text-left">
                                <h5>
                                    <template v-if="props.rowData.logo">
                                        <img :src="props.rowData.logo.url['icon']" class="logo-image">
                                    </template>
                                    <template v-if="$root.can('update', 'Seller', user)">
                                        {{ props.rowData.store_name ? props.rowData.store_name : '' }}
                                        <a :href="$root.siteUrl + 'admin/sellers/' + props.rowData.id + '/edit'"
                                           target="_blank"
                                           class="btn btn-sm btn-primary">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                    </template>
                                    <template v-else>
                                        {{ props.rowData.store_name ? props.rowData.store_name : '' }}
                                    </template>

                                    <template v-if="$root.can('black', 'Seller', user)">
                                        <button class="btn btn-dark btn-sm"
                                                @click.prevent="changeBlackListStatus(props.rowData, props.rowIndex)">
                                            <template v-if="props.rowData.basket === 'b'">
                                                خروج از BlackList
                                            </template>
                                            <template v-else>
                                                ارسال به BlackList
                                            </template>
                                        </button>
                                    </template>

                                    <span v-if="isNew(props.rowData, props.rowIndex)" class="badge-warning badge-sm">قرارداد جدید</span>


                                    <button class="btn btn-outline-secondary btn-sm float-right" disabled="disabled">
                                        {{ props.rowData.id }}
                                    </button>
                                    <button v-if="$root.can('update', 'Crm', user)"
                                            class="btn btn-outline-primary btn-sm float-right"
                                            @click.prevent="showModalStoreColors(props.rowData, props.rowIndex)">
                                        <i class="fa fa-paint-brush"></i>
                                    </button>

                                    <span class="float-right">
                    <span v-for="color in props.rowData.user.store_colors" class="btn btn-color float-left color-badge"
                          :style="'background-color:#' + color.color">
                    </span>
                  </span>


                                    <!-- agency badge -->
                                    <span v-if="props.rowData.agency === 'n'" class="seller-badge float-right not-set"
                                          title="نمایندگی: ندارد">
                    <i class="it it-store"></i>
                    <i class="it it-alert"></i>
                  </span>
                                    <span v-else-if="props.rowData.agency === 'a'" class="seller-badge float-right"
                                          :title="'نمایندگی: ' + getAgancies(props.rowData)">
                    <i class="it it-store"></i>
                    <i :class="['it', docs_statuses[props.rowData.agency]['icon']]"></i>
                  </span>
                                    <span v-else class="seller-badge float-right"
                                          :title="'نمایندگی: ' + docs_statuses[props.rowData.agency]['title']">
                    <i class="it it-store"></i>
                    <i :class="['it', docs_statuses[props.rowData.agency]['icon']]"></i>
                  </span>
                                    <!-- agency badge -->

                                    <!-- national_card badge -->
                                    <span v-if="props.rowData.national_card === 'n'"
                                          class="seller-badge float-right not-set"
                                          title="کارت ملی: ارسال نشده">
                    <i class="it it-card"></i>
                    <i :class="['it', docs_statuses[props.rowData.agency]['icon']]"></i>
                  </span>
                                    <span v-else class="seller-badge float-right"
                                          :title="'کارت ملی: ' + docs_statuses[props.rowData.national_card]['title'] + '(' + props.rowData.national_card_reason + ')'">
                    <i class="it it-card"></i>
                    <i :class="['it', docs_statuses[props.rowData.national_card]['icon']]"></i>
                  </span>
                                    <!-- national_card badge -->

                                    <!-- business_license badge -->
                                    <span v-if="props.rowData.business_license === 'n'"
                                          class="seller-badge float-right not-set"
                                          title="جواز کسب: ندارد">
                    <i class="it it-specificities"></i>
                    <i class="it it-alert"></i>
                  </span>
                                    <span v-else class="seller-badge float-right"
                                          :title="'جواز کسب: ' + docs_statuses[props.rowData.business_license]['title'] + '(' + props.rowData.business_license_reason + ')'">
                    <i class="it it-specificities"></i>
                    <i :class="['it', docs_statuses[props.rowData.business_license]['icon']]"></i>
                  </span>
                                    <!-- business_license badge -->

                                    <!-- address_document badge -->
                                    <span v-if="props.rowData.address_document === 'n'"
                                          class="seller-badge float-right not-set"
                                          title="آدرس: احراز نشده">
                    <i class="it it-location"></i>
                    <i class="it it-alert"></i>
                  </span>
                                    <span v-else class="seller-badge float-right"
                                          :title="'آدرس: ' + docs_statuses[props.rowData.address_document]['title'] + '(' + props.rowData.address_document_reason + ')'">
                    <i class="it it-location"></i>
                    <i :class="['it', docs_statuses[props.rowData.address_document]['icon']]"></i>
                  </span>
                                    <!-- address_document badge -->


                                    <!-- done1 close clock alert


                                    props.rowData.business_license
                                    props.rowData.address_document
                                    props.rowData.national_card
                                    props.rowData.agency

                                    -->

                                </h5>
                            </div>
                            <div
                                :class="['card-body', 'text-left', (props.rowData.type === 'file' ? 'table-warning' : ''), (props.rowData.basket === 'b' ? 'table-secondary' : '')]">

                                <div
                                    :class="['expire-days panel', 'shadow', expireDaysClass(props.rowData.expire_days_panel)]">
                                    {{ expireDaysText(props.rowData.expire_days_panel, 'panel') }}
                                </div>
                                <div
                                    :class="['expire-days banner', 'shadow', expireDaysClass(props.rowData.expire_days_banner)]">
                                    {{ expireDaysText(props.rowData.expire_days_banner, 'banner') }}
                                </div>
                                <div
                                    :class="['expire-days it-takhfif', 'shadow', expireDaysClass(props.rowData.expire_days_it_takhfif)]">
                                    {{ expireDaysText(props.rowData.expire_days_it_takhfif, 'it_takhfif') }}
                                </div>
                                <div
                                    :class="['expire-days slider', 'shadow', expireDaysClass(props.rowData.expire_days_slider)]">
                                    {{ expireDaysText(props.rowData.expire_days_slider, 'slider') }}
                                </div>

                                <div class="row">
                                    <div class="col-3">
                                        <div class="form-control admin-comment">
                                            {{ props.rowData.sales_expert_comment }}
                                            <span v-if="$root.can('update', 'Crm', user)" class="btn btn-sm"
                                                  @click.prevent="showModalSalesExpertComment(props.rowData, props.Index)">
                        <i class="fa fa-pencil"></i>
                      </span>
                                        </div>

                                        <table class="table table-sm table-hover">
                                            <tbody>

                                            <tr v-if="$root.can('update', 'Setting', user)">
                                                <td>نام رسمی فروشگاه:</td>
                                                <td>
                                                    {{ props.rowData.store_name_official }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>کارشناس فروش:</td>
                                                <td>
                                                    <template v-if="props.rowData.user.sales_expert">
                                                        {{ props.rowData.user.sales_expert.name }}
                                                    </template>
                                                    <template v-else>
                                                        بدون کارشناس
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>امتیاز منفی:</td>
                                                <td class="text-danger en" dir="ltr">
                                                    <template v-if="props.rowData.negative_score > 0">-</template>
                                                    {{ props.rowData.negative_score }}
                                                    <i class="fa fa-caret-down"></i>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>مدیر:</td>
                                                <td>
                                                    <i v-if="props.rowData.manager_gender"
                                                       :title="genders[props.rowData.manager_gender]['title']"
                                                       :class="[genders[props.rowData.manager_gender]['icon'], genders[props.rowData.manager_gender]['color']]"></i>
                                                    {{ props.rowData.manager_name }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>مسئول:</td>
                                                <td>
                                                    <i v-if="props.rowData.user.gender"
                                                       :title="genders[props.rowData.user.gender]['title']"
                                                       :class="[genders[props.rowData.user.gender]['icon'], genders[props.rowData.user.gender]['color']]"></i>
                                                    {{ props.rowData.user.name }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>تاریخ تولد:</td>
                                                <td class="en" dir="ltr">
                                                    {{
                                                        props.rowData.user.birth_date ? props.rowData.user.birth_date.substr(0, 10) : ''
                                                    }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>پروفایل:</td>
                                                <td class="en" dir="ltr">
                                                    <a :title="props.rowData.link" :href="props.rowData.link"
                                                       target="_blank">
                                                        <i class="fa fa-external-link"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>تاریخ عضویت:</td>
                                                <td class="en" dir="ltr">{{ props.rowData.user.created_at }}</td>
                                            </tr>
                                            <tr>
                                                <td>آخرین ورود:</td>
                                                <td class="en" dir="ltr">{{ props.rowData.user.lastlogin_at }}</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-3">
                                        <table class="table table-sm table-hover">
                                            <tbody>
                                            <tr title="شهر">
                                                <td><i class="fa fa-map-marker fa-lg"></i></td>
                                                <td>{{
                                                        props.rowData.user.city.state.name + '، ' + props.rowData.user.city.name
                                                    }}
                                                </td>
                                            </tr>
                                            <tr title="آدرس">
                                                <td><i class="fa fa-map-marker fa-lg"></i></td>
                                                <td>{{ props.rowData.address }}</td>
                                            </tr>
                                            <tr title="تلفن">
                                                <td><i class="fa fa-phone fa-lg"></i></td>
                                                <td class="en" dir="ltr">
                                                    ({{ props.rowData.pre_tel }})
                                                    {{ props.rowData.tel }}
                                                </td>
                                            </tr>
                                            <tr title="ایمیل مسئول">
                                                <td><i class="fa fa-envelope fa-lg"></i></td>
                                                <td class="en" dir="ltr">{{ props.rowData.user.email }}</td>
                                            </tr>
                                            <tr title="موبایل مسئول">
                                                <td><i class="fa fa-mobile fa-lg"></i></td>
                                                <td class="en" dir="ltr">
                                                    <template
                                                        v-if="props.rowData.user.mobile && props.rowData.user.mobile[0] === '0'">
                                                        <a :href="'https://wa.me/98' + props.rowData.user.mobile.substring(1, props.rowData.user.mobile.length)"
                                                           target="_blank" rel="nofollow noopener noreferrer">
                                                            {{ props.rowData.user.mobile }}
                                                        </a>
                                                    </template>
                                                    <template v-else>
                                                        {{ props.rowData.user.mobile }}
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr title="ایمیل مدیر">
                                                <td><i class="fa fa-envelope-open-o fa-lg"></i></td>
                                                <td class="en" dir="ltr">{{ props.rowData.manager_email }}</td>
                                            </tr>
                                            <tr title="فکس">
                                                <td><i class="fa fa-fax fa-lg"></i></td>
                                                <td class="en" dir="ltr">
                                                    ({{ props.rowData.pre_fax }})
                                                    {{ props.rowData.fax }}
                                                </td>
                                            </tr>
                                            <tr title="تلگرام">
                                                <td><i class="fa fa-telegram fa-lg"></i></td>
                                                <td class="en" dir="ltr">
                                                    <a v-if="props.rowData.telegram" :title="props.rowData.telegram"
                                                       :href="props.rowData.telegram" target="_blank"
                                                       rel="nofollow noopener noreferrer">
                                                        <i class="fa fa-telegram fa-lg"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr title="اینستاگرام">
                                                <td><i class="fa fa-instagram fa-lg"></i></td>
                                                <td class="en" dir="ltr">
                                                    <a v-if="props.rowData.instagram" :title="props.rowData.instagram"
                                                       :href="props.rowData.instagram" target="_blank"
                                                       rel="nofollow noopener noreferrer">
                                                        <i class="fa fa-instagram fa-lg"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr title="لینکداین">
                                                <td><i class="fa fa-linkedin fa-lg"></i></td>
                                                <td class="en" dir="ltr">
                                                    <a v-if="props.rowData.linkedin" :title="props.rowData.linkedin"
                                                       :href="props.rowData.linkedin" target="_blank"
                                                       rel="nofollow noopener noreferrer">
                                                        <i class="fa fa-linkedin fa-lg"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <tr title="وب سایت">
                                                <td class="nowrap"><i class="fa fa-globe fa-lg"></i></td>
                                                <td class="en" dir="ltr">
                                                    <a v-if="props.rowData.website" :title="props.rowData.website"
                                                       :href="props.rowData.website"
                                                       target="_blank" rel="nofollow noopener noreferrer">
                                                        {{ props.rowData.website }}
                                                    </a>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-3">
                                        <h6>آمار</h6>
                                        <hr/>
                                        <table class="table table-sm table-hover">
                                            <tbody>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td>تعداد کالای مجاز:</td>
                                                <td class="text-center">
                                                    <template v-if="props.rowData.user.active_membership_service">
                                                        {{
                                                            props.rowData.user.active_membership_service.prices_count.toLocaleString()
                                                        }}
                                                    </template>
                                                    <template v-else>
                                                        0
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>تعداد کالای قیمت گذاری شده:</td>
                                                <td class="text-center">
                                                    <button v-if="$root.can('_list', 'Price', user)"
                                                            @click.prevent="viewPrices(props.rowData, props.rowIndex)"
                                                            class="btn btn-outline-primary btn-sm btn-block">
                                                        {{ props.rowData.user.prices_count.toLocaleString() }}
                                                    </button>
                                                    <template v-else>
                                                        {{ props.rowData.user.prices_count.toLocaleString() }}
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>تعداد کالای ساخته شده:</td>
                                                <td class="text-center">
                                                    <button v-if="$root.can('_list', 'Product', user)"
                                                            @click.prevent="viewProducts(props.rowData, props.rowIndex)"
                                                            class="btn btn-outline-primary btn-sm btn-block">
                                                        {{ props.rowData.user.products_count.toLocaleString() }}
                                                    </button>
                                                    <template v-else>
                                                        {{ props.rowData.user.products_count.toLocaleString() }}
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>تعداد کالای فعال:</td>
                                                <td class="text-center">
                                                    {{ props.rowData.user.active_prices_count.toLocaleString() }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>تعداد کالای غیر فعال:</td>
                                                <td class="text-center">
                                                    {{ props.rowData.user.inactive_prices_count.toLocaleString() }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><hr/></td>
                                            </tr>
                                            <tr>
                                                <td>تعداد قرارداد پنل:</td>
                                                <td class="text-center">
                                                    <a v-if="$root.can('_list', 'MembershipService', user)"
                                                       :href="$root.siteUrl + 'admin/membership-services/' + props.rowData.user.id"
                                                       class="btn btn-outline-primary btn-sm btn-block">
                                                        {{ props.rowData.user.membership_services_count }}
                                                    </a>
                                                    <template v-else>
                                                        {{ props.rowData.user.membership_services_count }}
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>تعداد قرارداد بنر:</td>
                                                <td class="text-center">
                                                    <a v-if="$root.can('_list', 'BannerService', user)"
                                                       :href="$root.siteUrl + 'admin/banner-services/' + props.rowData.user.id"
                                                       class="btn btn-outline-primary btn-sm btn-block">
                                                        {{ props.rowData.user.banner_services_count }}
                                                    </a>
                                                    <template v-else>
                                                        {{ props.rowData.user.banner_services_count }}
                                                    </template>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>تعداد قرارداد آی تی تخفیف:</td>
                                                <td class="text-center">
                                                    <button v-if="$root.can('_list', 'ItTakhfifService', user)"
                                                            @click.prevent="showItTakhfifServices(props.rowData, props.rowIndex)"
                                                            class="btn btn-outline-primary btn-sm btn-block">
                                                        {{ props.rowData.user.it_takhfif_services_count }}
                                                    </button>
                                                    <template v-else>
                                                        {{ props.rowData.user.it_takhfif_services_count }}
                                                    </template>
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>تعداد قرارداد اسلایدر:</td>
                                                <td class="text-center">
                                                    <a v-if="$root.can('_list', 'SliderService', user)"
                                                       :href="$root.siteUrl + 'admin/slider-services/' + props.rowData.user.id"
                                                       class="btn btn-outline-primary btn-sm btn-block">
                                                        {{ props.rowData.user.slider_services_count }}
                                                    </a>
                                                    <template v-else>
                                                        {{ props.rowData.user.slider_services_count }}
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><hr/></td>
                                            </tr>
                                            <tr>
                                                <td>تعداد بازدید پروفایل:</td>
                                                <td class="text-center">
                                                    {{ props.rowData.clicks.toLocaleString() }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>تعداد بروزرسانی:</td>
                                                <td class="text-center">
                                                    {{ props.rowData.clicks_update.toLocaleString() }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><hr/></td>
                                            </tr>
                                            <tr>
                                                <td>مدت همکاری پنل:</td>
                                                <td class="text-center">
                                                    <template v-if="props.rowData.user.collaboration">
                                                        {{ props.rowData.user.collaboration.membership }}
                                                    </template>
                                                    <template v-else>
                                                        -
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>مدت همکاری بنر:</td>
                                                <td class="text-center">
                                                    <template v-if="props.rowData.user.collaboration">
                                                        {{ props.rowData.user.collaboration.banner }}
                                                    </template>
                                                    <template v-else>
                                                        -
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>مدت همکاری آی تی تخفیف:</td>
                                                <td class="text-center">
                                                    <template v-if="props.rowData.user.collaboration">
                                                        {{ props.rowData.user.collaboration.it_takhfif }}
                                                    </template>
                                                    <template v-else>
                                                        -
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>مدت همکاری اسلایدر:</td>
                                                <td class="text-center">
                                                    <template v-if="props.rowData.user.collaboration">
                                                        {{ props.rowData.user.collaboration.slider }}
                                                    </template>
                                                    <template v-else>
                                                        -
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>کل مدت همکاری:</td>
                                                <td class="text-center">
                                                    <template v-if="props.rowData.user.collaboration">
                                                        {{ props.rowData.user.collaboration.total_service_human }}
                                                    </template>
                                                    <template v-else>
                                                        -
                                                    </template>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-3">
                                        <h6>وضعیت</h6>
                                        <hr/>
                                        <table class="table table-sm table-hover">
                                            <tbody>
                                            <tr>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td>پنل فعال:</td>
                                                <td>
                                                    <i v-if="props.rowData.user.active_membership_service"
                                                       class="fa fa-check-circle text-success fa-lg"></i>
                                                    <i v-else class="fa fa-times-circle text-danger fa-lg"></i>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>بنر فعال:</td>
                                                <td>
                                                    <i v-if="props.rowData.user.active_banner_service"
                                                       class="fa fa-check-circle text-success fa-lg"></i>
                                                    <i v-else class="fa fa-times-circle text-danger fa-lg"></i>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>آی تی تخفیف فعال:</td>
                                                <td>
                                                    <i v-if="props.rowData.user.active_it_takhfif_service"
                                                       class="fa fa-check-circle text-success fa-lg"></i>
                                                    <i v-else class="fa fa-times-circle text-danger fa-lg"></i>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>اسلایدر فعال:</td>
                                                <td>
                                                    <i v-if="props.rowData.user.active_slider_service"
                                                       class="fa fa-check-circle text-success fa-lg"></i>
                                                    <i v-else class="fa fa-times-circle text-danger fa-lg"></i>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><hr/></td>
                                            </tr>
                                            <tr>
                                                <td>انقضا پنل:</td>
                                                <td class="ltr text-center">
                                                    <template v-if="props.rowData.user.membership_service">
                                                        {{ props.rowData.user.membership_service.end_at }}
                                                    </template>
                                                    <template v-else>
                                                        -
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>انقضا بنر:</td>
                                                <td class="ltr text-center">
                                                    <template v-if="props.rowData.user.banner_service">
                                                        {{ props.rowData.user.banner_service.end_at }}
                                                    </template>
                                                    <template v-else>
                                                        -
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>انقضا آی تی تخفیف:</td>
                                                <td class="ltr text-center">
                                                    <template v-if="props.rowData.user.it_takhfif_service">
                                                        {{ props.rowData.user.it_takhfif_service.end_at }}
                                                    </template>
                                                    <template v-else>
                                                        -
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>انقضا اسلایدر:</td>
                                                <td class="ltr text-center">
                                                    <template v-if="props.rowData.user.slider_service">
                                                        {{ props.rowData.user.slider_service.end_at }}
                                                    </template>
                                                    <template v-else>
                                                        -
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><hr/></td>
                                            </tr>
                                            <tr>
                                                <td title="پروفایل">
                                                    <i class="fa fa-address-card fa-lg"></i>
                                                </td>
                                                <td :title="statuses[props.rowData.status]['title']">
                                                    <i
                                                        :class="['fa', 'fa-lg', statuses[props.rowData.status]['icon'], statuses[props.rowData.status]['color']]"></i>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td title="حساب کاربری">
                                                    <i class="fa fa-user fa-lg"></i>
                                                </td>
                                                <td :title="user_actives[props.rowData.user.active]['title']">
                                                    <i
                                                        :class="['fa', 'fa-lg', user_actives[props.rowData.user.active]['icon'], user_actives[props.rowData.user.active]['color']]"></i>
                                                </td>
                                            </tr>
                                            <tr title="ربات">
                                                <td><i class="fa fa-android fa-lg"></i></td>
                                                <template v-if="props.rowData.user.bot">
                                                    <td :title="getBotStatusTitle(props.rowData)">
                                                        <i
                                                            :class="['fa', 'fa-lg', user_bot_statuses[props.rowData.user.bot.status]['icon'], user_bot_statuses[props.rowData.user.bot.status]['color']]"></i>
                                                    </td>
                                                </template>
                                                <template v-else>
                                                    <td title="بدون ربات">
                                                        <i class="fa fa-exclamation-triangle fa-lg"></i>
                                                    </td>
                                                </template>
                                            </tr>
                                            <tr title="آموزش">
                                                <td><i class="fa fa-graduation-cap fa-lg"></i></td>
                                                <template v-if="props.rowData.teaching_date !== '0000/00/00 00:00:00'">
                                                    <td :title="props.rowData.teaching_date + ' - ' + props.rowData.teaching_person">
                                                        <i class="fa fa-check-circle fa-lg text-success"></i>
                                                    </td>
                                                </template>
                                                <template v-else>
                                                    <td title="آموزش ندیده">
                                                        <i class="fa fa-times-circle fa-lg text-danger"></i>
                                                    </td>
                                                </template>
                                            </tr>

                                            <tr title="اینماد">
                                                <td><i class="it it-enamad fa-lg" style="font-weight: bold;"></i></td>
                                                <td
                                                    :title="props.rowData.enamad ? 'تاریخ انقضا: ' + props.rowData.enamad_date : enamad_statuses['d']['title']">
                                                    <i
                                                        :class="props.rowData.enamad ? [enamad_statuses[props.rowData.enamad]['icon'], enamad_statuses[props.rowData.enamad]['color']] : [enamad_statuses['d']['icon'], enamad_statuses['d']['color']]"></i>
                                                </td>
                                            </tr>

                                            <tr v-if="props.rowData.user.bot" title="CMS">
                                                <td>CMS</td>
                                                <td>
                            <span :title="cmses[props.rowData.user.bot.cms]['title']">
                              <i :class="cmses[props.rowData.user.bot.cms]['icon']"></i>
                            </span>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <hr/>

                                <button v-if="$root.can('update', 'Crm', user)" class="btn btn-outline-primary btn-sm"
                                        @click.prevent="showModalStoreTags(props.rowData, props.rowIndex)">
                                    <i class="fa fa-tags"></i>
                                </button>

                                <span v-for="(tag, index) in props.rowData.user.store_tags">
                  {{ tag.text }}<template v-if="index < props.rowData.user.store_tags.length - 1">،</template>
                </span>

                                <hr/>

                                <div>
                                    {{
                                        props.rowData.activity_description ? props.rowData.activity_description.substr(0, 400) : ''
                                    }}
                                    <button @click.prevent="showModalActivityDescription(props.rowData, props.Index)"
                                            class="btn btn-sm btn-outline-primary">
                                        متن کامل
                                    </button>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <div class="float-left"
                                     v-if="props.rowData.user.last_store_relation && props.rowData.user.last_store_relation.text">
                  <span class="text-secondary">
                    <i v-if="props.rowData.tasks_count" class="fa fa-bell text-danger"></i>
                    <i class="fa fa-calendar"></i>
                    <span dir="ltr" class="en">
                      <template v-if="props.rowData.user.last_store_relation.task">
                        {{ props.rowData.user.last_store_relation.task.updated_at }}
                      </template>
                      <template v-else>
                        {{ props.rowData.user.last_store_relation.created_at }}
                      </template>
                    </span>
                  </span>
                                    <i class="fa fa-commenting text-primary"></i>
                                    <template
                                        v-if="props.rowData.user.last_store_relation.task && props.rowData.user.last_store_relation.task.comment">
                                        {{ props.rowData.user.last_store_relation.task.comment.substring(0, 80) }}
                                    </template>
                                    <template v-else>
                                        {{ props.rowData.user.last_store_relation.text.substring(0, 80) }}
                                    </template>
                                </div>
                                <button v-if="$root.can('_list', 'StoreRelation2', user)"
                                        class="btn btn-outline-warning btn-sm"
                                        @click.prevent="showModalStoreRelations2(props.rowData, props.Index)">
                                    <i class="fa fa-commenting"></i>
                                    پشتیبانی
                                    <span class="badge badge-warning">{{
                                            props.rowData.user.store_relations2_count.toLocaleString()
                                        }}</span>
                                </button>
                                <button v-if="$root.can('_list', 'StoreRelation', user)"
                                        class="btn btn-outline-primary btn-sm"
                                        @click.prevent="showModalStoreRelations(props.rowData, props.Index)">
                                    <i class="fa fa-commenting"></i>
                                    ارتباطات
                                    <span class="badge badge-primary">{{
                                            props.rowData.user.store_relations_count.toLocaleString()
                                        }}</span>
                                </button>
                                <!--
                                <button class="btn btn-outline-success btn-sm" disabled="disabled">
                                    <i class="fa fa-history"></i>
                                    تاریخچه
                                    <span class="badge badge-success">?</span>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" disabled="disabled">
                                    <i class="fa fa-minus-circle"></i>
                                    تخلفات
                                    <span class="badge badge-danger">?</span>
                                </button>
                                -->
                            </div>
                        </div>
                    </template>

                    <template slot="top" v-if="mounted">

                        <my-bulk-message :my-list="myList"/>

                        <template>
                            <!--<button v-if="$root.can('mail', 'Seller', user)" class="btn btn-warning"
                                    @click.prevent="showModalSendMessage('mail')">ارسال
                                ایمیل
                            </button>
                            <button v-if="$root.can('sms', 'Seller', user)" class="btn btn-danger"
                                    @click.prevent="showModalSendMessage('sms')">ارسال پیامک
                            </button>
                            <button v-if="$root.can('message', 'Seller', user)" class="btn btn-info"
                                    @click.prevent="showModalSendMessage('message')">ارسال
                                پیغام
                            </button>-->
                            <!--
                            <button class="btn btn-primary" title="تقسیم فروشگاه های بدون کارشناس"
                                    @click.prevent="assignBySame">
                                تقسیم مساوی
                            </button>
                            <button class="btn btn-primary" title="تقسیم فروشگاه های بدون کارشناس"
                                    @click.prevent="assignByPerformance">
                                تقسیم بر اساس پرفورمنس
                            </button>
                            -->
                        </template>

                        <button class="btn btn-warning float-right" @click.prevent="showModalHelp">
                            <i class="fa fa-question"></i> راهنما
                        </button>

                        <div class="clearfix"></div>

                        <hr/>

                        <div>
                            <table class="table-dark table table-sm table-bordered">
                                <tr>
                                    <th></th>
                                    <template
                                        v-for="status in filters.find(function (el) { return el.name === 'service_active' })['options']()">
                                        <th class="text-center">
                                            {{ status.text }}
                                        </th>
                                    </template>
                                </tr>
                                <tbody>
                                <tr>
                                    <td>پنل</td>
                                    <template
                                        v-for="status in filters.find(function (el) { return el.name === 'service_active' })['options']()">
                                        <td :class="['text-center', status.color]" v-if="statistics?.membership">
                                            {{ statistics['membership'][status.value] }}
                                        </td>
                                    </template>
                                </tr>
                                <tr>
                                    <td>بنر</td>
                                    <template
                                        v-for="status in filters.find(function (el) { return el.name === 'service_active' })['options']()">
                                        <td :class="['text-center', status.color]" v-if="statistics?.banner">
                                            {{ statistics['banner'][status.value] }}
                                        </td>
                                    </template>
                                </tr>
                                <tr>
                                    <td>آی تی تخفیف</td>
                                    <template
                                        v-for="status in filters.find(function (el) { return el.name === 'service_active' })['options']()">
                                        <td :class="['text-center', status.color]" v-if="statistics?.ittakhfif">
                                            {{ statistics['ittakhfif'][status.value] }}
                                        </td>
                                    </template>
                                </tr>
                                <tr>
                                    <td>اسلایدر</td>
                                    <template
                                        v-for="status in filters.find(function (el) { return el.name === 'service_active' })['options']()">
                                        <td :class="['text-center', status.color]" v-if="statistics?.slider">
                                            {{ statistics['slider'][status.value] }}
                                        </td>
                                    </template>
                                </tr>
                                </tbody>
                            </table>

                        </div>

                        <hr/>
                    </template>
                </my-list>
            </div>
            <div class="col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12">
                <div class="p-2 bg-dark">
                    <div class="input-group mb-2">
                        <select class="form-control" @change="sortColumn" v-model="orderColumnName"
                                :disabled="pendding">
                            <option value="id">شناسه فروشگاه</option>
                            <option value="store_name">نام فروشگاه</option>
                            <option value="clicks_update">تعداد بروز رسانی</option>
                            <option value="clicks">تعداد بازدید پروفایل</option>
                            <option value="negative_score">نمره منفی</option>
                            <option value="teaching_date">تاریخ آموزش</option>
                            <option value="sr">آخرین کامنت ارتباطات</option>
                            <option value="sr2">آخرین کامنت پشتیبانی</option>
                            <option value="mem">انقضا پنل</option>
                            <option value="banner">انقضا بنر</option>
                            <option value="ittakhfif">انقضا آی تی تخفیف</option>
                            <option value="slider">انقضا اسلایدر</option>
                        </select>
                        <div class="input-group-append">
                            <button type="button" class="btn btn-primary" @click="sortDirection">
                                <i :class="['fa', 'fa-sort-amount-' + orderDirection()]"></i>
                            </button>
                        </div>
                    </div>


                    <div class="shadow p-2 mb-2">
                        <template v-for="filter in filters">
                            <template v-if="filter.name === 'service_type'">
                                <select v-model="appendParams[filter['name']]" class="form-control mb-1"
                                        :disabled="pendding"
                                        @change="doFilter(filter)" :title="filter['label']">
                                    <option value="">{{ filter['label'] }}</option>
                                    <option v-for="option in filter['options']()" :value="option.value"
                                            class="text-truncate"
                                            :title="option.text">{{ option.text }}
                                    </option>
                                </select>
                            </template>
                            <template v-if="filter.name === 'service_active'">
                                <template v-for="option in filter['options']()">
                                    <button
                                        :class="['btn', 'btn-outline-primary', 'btn-block', 'text-white', (appendParams.service_active === option.value ? 'active' : '')]"
                                        @click.prevent="doFilter(filter, option.value)"
                                        :disabled="!appendParams.service_type">
                                        {{ option.text }}

                                        <template v-if="appendParams.service_type">
                      <span class="badge badge-pill badge-light badge-sm float-right">
                        {{ statistics[appendParams.service_type][option.value] }}
                      </span>
                                        </template>
                                    </button>
                                </template>
                            </template>
                        </template>
                    </div>

                    <div class="shadow row no-gutters p-2">
                        <template v-for="filter in filters">
                            <template v-if="filter.name === 'store_color'">
                                <div v-for="option in filter['options']()" class="col-3 p-1">
                                    <button class="btn btn-color btn-block" :style="'background-color:#' + option.text"
                                            @click.prevent="doFilter(filter, option.value)"></button>
                                </div>
                            </template>
                        </template>
                    </div>

                    <div class="shadow p-2">
                        <div v-for="item in crmRecently">
                            <a href="#" class="text-white" @click.prevent="filterById(item.store.seller)">{{
                                    item.store.seller ? item.store.seller.store_name : ''
                                }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Vue from 'vue'
import AdminCrmStoreColorsForm from "./StoreColorsForm";
import AdminCrmHelp from "./Help";
import AdminCrmStoreTagsForm from "./StoreTagsForm";
import AdminCrmMembershipServicesList from "./MemberShipServicesList";
import AdminCrmBannerServicesList from "./BannerServicesList";
import Modal from "../../Modal";
import AdminCrmSalesExpertCommentForm from "./SalesExpertCommentForm";
import AdminCrmActivityDescriptionForm from "./ActivityDescriptionForm";
import AdminCrmStoreRelationsList from "./StoreRelationsList";
import AdminCrmStoreRelations2List from "./StoreRelations2List";

import AdminCrmDetailRow from './DetailRow';
import AdminCrmSendMessageForm from "./SendMessageForm";
import MyBulkMessage from "../../MyBulkMessage";

Vue.component('admin-crm-detail-row', AdminCrmDetailRow);

export default {
    name: 'admin-crm',
    components: {
        MyBulkMessage,
        AdminCrmSendMessageForm,
        AdminCrmSalesExpertCommentForm, AdminCrmActivityDescriptionForm, Modal,
        AdminCrmMembershipServicesList, AdminCrmStoreColorsForm,
        AdminCrmBannerServicesList, AdminCrmStoreTagsForm, AdminCrmStoreRelationsList, AdminCrmStoreRelations2List,
        AdminCrmHelp
    },
    data() {
        let self = this;

        return {
            mounted: false,
            pendding: false,
            statistics: {
                membership: 0,
                banner: 0,
                ittakhfif: 0,
                slider: 0
            },
            loadingAjax: false,
            channel: 'mail',
            orderColumnName: '',
            allRelationTags1: [],
            allRelation2Tags1: [],
            allSalesExperts1: [{value: '0', text: 'بدون کارشناس'}],
            selected: null,
            genders: {
                'male': {color: 'text-info', title: 'آقا', icon: 'fa fa-male fa-lg'},
                'female': {color: 'text-info', title: 'خانم', icon: 'fa fa-female fa-lg'},
            },
            user_bot_statuses: {
                'a': {color: 'text-success', title: 'تایید شده', icon: 'fa-check-circle'},
                'r': {color: 'text-danger', title: 'رد شده', icon: 'fa-times-circle'},
                'p': {color: 'text-warning', title: 'منتظر بررسی', icon: 'fa-clock-o'},
            },
            user_actives: {
                '1': {color: 'text-success', title: 'فعال', icon: 'fa-check-circle'},
                '2': {color: 'text-warning', title: 'ایمیل فعال سازی', icon: 'fa-clock-o'},
                '0': {color: 'text-danger', title: 'محدود شده', icon: 'fa-times-circle'},
            },
            statuses: {
                'a': {color: 'text-success', title: 'تایید شده', icon: 'fa-check-circle'},
                'r': {color: 'text-danger', title: 'رد شده', icon: 'fa-times-circle'},
                'p': {color: 'text-warning', title: 'منتظر بررسی', icon: 'fa-clock-o'},
            },
            services: {
                'panel': {title: 'پنل',},
                'banner': {title: 'بنر',},
                'slider': {title: 'اسلایدر',},
                'it_takhfif': {title: 'آی تی تخفیف',},
            },
            docs_statuses: {
                'a': {color: '', title: 'تایید شده', icon: 'it-done1'},
                'r': {color: '', title: 'رد شده', icon: 'it-close'},
                'p': {color: '', title: 'منتظر بررسی', icon: 'it-clock'},
                'n': {color: '', title: 'ندارد', icon: 'it-alert'},
                'e': {color: '', title: 'منقضی شده', icon: 'it-time'},
            },
            cmses: {
                'wordpress': {color: 'btn-dark', icon: 'fa fa-wordpress fa-lg', title: 'وردپرس'},
                'other': {color: 'btn-secondary', icon: 'fa fa-question fa-lg', title: 'سایر'},
                'opencart': {color: 'btn-dark', icon: 'fa fa-opencart fa-lg', title: 'اوپن کارت'},
                'prestashop': {color: 'btn-dark', icon: 'fa fa-linux fa-lg', title: 'پرستا شاپ'},
            },
            enamad_statuses: {
                'n': {color: 'text-secondary', title: 'بررسی نشده', icon: 'fa fa-lg fa-question'},
                'h': {color: 'text-success', title: 'دارد', icon: 'fa fa-lg fa-check-circle'},
                'd': {color: 'text-danger', title: 'ندارد', icon: 'fa fa-lg fa-times-circle'},
                'e': {color: 'text-warning', title: 'منقضی شده', icon: 'fa fa-lg fa-exclamation-triangle'},
            },
            fields: [
                /*
                {
                    name: '__checkbox',
                    width: '1%',
                },
                */
                {
                    name: '__slot:card',
                    title: 'شناسه',
                    sortField: 'id',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '80px',
                },
            ],
            appendParams: {
                user_active: '', status: '', user_bot_status: '', user_gender: '', store_tag: '', website: '',
                state_id: '', city_id: '', violation: '', relation: '', history: '', service_type: '',
                service_active: '', store_color: '', sales_expert_id: '', relation_tag: '', relation2_tag: '',
                teaching: '', teaching_date: '', type: '', enamad: '', bot_cms: '', has_lat_long: ''
            },
            filters: [
                {
                    name: 'sales_expert_id',
                    label: 'کارشناس فروش',
                    hide: self.$root.can('onlyown', 'Crm', self.user),
                    options: function () {
                        return self.allSalesExperts1;
                    }
                },
                {
                    name: 'type',
                    label: 'نوع',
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
                    name: 'bot_cms',
                    label: 'CMS',
                    options: function () {
                        return [
                            {text: 'وردپرس', value: 'wordpress'},
                            {text: 'اوپن کارت', value: 'opencart'},
                            {text: 'پرستا شاپ', value: 'prestashop'},
                            {text: 'سایر', value: 'other'},
                        ];
                    }
                },
                {
                    name: 'store_tag',
                    label: 'برچسب',
                    options() {
                        return self.allStoreTags;
                    }
                },
                {
                    name: 'relation_tag',
                    label: 'برچسب ارتباطات',
                    hide: !self.$root.can('_list', 'StoreRelation', self.user),
                    options() {
                        return self.allRelationTags1;
                    }
                },
                {
                    name: 'relation2_tag',
                    label: 'برچسب پشتیبانی',
                    hide: !self.$root.can('_list', 'StoreRelation2', self.user),
                    options() {
                        return self.allRelation2Tags1;
                    }
                },
                {
                    name: 'teaching',
                    label: 'وضعیت آموزش',
                    options() {
                        return [
                            {text: 'آموزش دیده', value: '1'},
                            {text: 'آموزش ندیده', value: '0'},
                        ];
                    }
                },
                {
                    name: 'teaching_date',
                    label: 'تاریخ آموزش',
                    options() {
                        return [
                            {text: '1 روز اخیر', value: '1'},
                            {text: '3 روز اخیر', value: '3'},
                            {text: '7 روز اخیر', value: '7'},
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
                        return self.allStates;
                    },
                    relations: [
                        {
                            name: 'city_id',
                            label: 'شهر',
                            options() {
                                return self.allCities.filter(function (el) {
                                    if (el.state_id === self.appendParams['state_id']) return el;
                                });
                            }
                        },
                    ],
                },
                /*
                {
                    name: 'relation',
                    label: 'ارتباط',
                    options() {
                        return [
                            {text: 'دارای ارتباط', value: '1'},
                            {text: 'بدون ارتباط', value: '0'},
                        ];
                    }
                },
                {
                    name: 'history',
                    label: 'تاریخچه',
                    options() {
                        return [
                            {text: 'دارای تاریخچه', value: '1'},
                            {text: 'بدون تاریخچه', value: '0'},
                        ];
                    }
                },
                 */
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
                    name: 'store_color',
                    label: 'رنگ',
                    hide: true,
                    options() {
                        return self.allColors;
                    }
                },
                {
                    name: 'service_type',
                    label: 'نوع سرویس',
                    hide: true,
                    options() {
                        return [
                            {text: 'پنل', value: 'membership'},
                            {text: 'بنر', value: 'banner'},
                            {text: 'آی تی تخفیف', value: 'ittakhfif'},
                            {text: 'اسلایدر', value: 'slider'},
                            //{text: 'اسلایدشو', value: 'slide'},
                            //{text: 'پیشنهاد ویژه', value: 'special_suggestion'},
                        ];
                    }
                },
                {
                    name: 'service_active',
                    label: 'وضعیت سرویس',
                    hide: true,
                    options() {
                        return [
                            {text: 'فعال', value: 'a', color: 'text-success'},
                            {text: 'غیر فعال', value: 'u', color: 'text-danger'},
                            {text: 'بدون سرویس', value: 'na', color: 'text-white'},
                            {text: 'یک هفته مانده', value: '1w', color: 'text-warning'},
                            {text: 'دو هفته مانده', value: '2w', color: 'text-warning'},
                            {text: 'یک ماه مانده', value: '1m', color: 'text-warning'},
                            {text: 'دو ماه مانده', value: '2m', color: 'text-warning'},
                            {text: 'یک هفته گذشته', value: '-1w', color: 'text-danger'},
                            {text: 'دو هفته گذشته', value: '-2w', color: 'text-danger'},
                            {text: 'یک ماه گذشته', value: '-1m', color: 'text-danger'},
                        ];
                    }
                },
                {
                    name: 'enamad',
                    label: 'وضعیت اینماد',
                    options: function () {
                        return [
                            {text: 'دارد', value: 'h'},
                            {text: 'ندارد', value: 'd'},
                            {text: 'منقضی شده', value: 'e'},
                            {text: 'بررسی نشده', value: 'n'},
                        ];
                    }
                },
                {
                    name: 'has_lat_long',
                    label: 'مختصات جغرافیایی',
                    options: function () {
                        return [
                            {text: 'دارد', value: true},
                            {text: 'ندارد', value: false},
                        ];
                    }
                },
            ]
        };
    },
    props: {
        'user': {
            type: Object,
            required: true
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
        'all-colors': {
            type: Array,
            default() {
                return [];
            }
        },
        'all-sales-experts': {
            type: Array,
            default() {
                return [];
            }
        },
        'all-store-tags': {
            type: Array,
            default() {
                return [];
            }
        },
        'all-relation-tags': {
            type: Array,
            default() {
                return [];
            }
        },
        'all-relation2-tags': {
            type: Array,
            default() {
                return [];
            }
        },
        // 'statistics': {
        //     type: Object,
        //     required: true,
        // },
        'crm-recently': {
            type: Array,
            default() {
                return [];
            }
        },
    },
    methods: {
        getBotStatusTitle(data) {
            let result = '';

            switch (data.user.bot.status) {
                case 'p':
                    result = this.user_bot_statuses[data.user.bot.status]['title'] + ' - تاریخ درخواست: ' + data.user.bot.created_at;
                    break;
                case 'r':
                    result = this.user_bot_statuses[data.user.bot.status]['title'] + ' - علت رد: ' + data.user.bot.comment;
                    break;
            }

            return result;
        },
        expireDaysClass(expire_days) {
            return expire_days >= 14 ? 'green' : (expire_days < 0 ? 'red' : 'yellow');
        },
        expireDaysText(expire_days, type) {
            let self = this;

            if (expire_days === null) {
                return self.services[type]['title'] + ' - ' + 'بدون سرویس';
            }

            return self.services[type]['title'] + ' - ' +
                Math.abs(expire_days) + ' ' + 'روز' + ' ' + (expire_days >= 14 ? 'مانده' : (expire_days < 0 ? 'گذشته' : 'مانده'));
        },
        refresh() {
            let self = this;

            let list = self.$root['admin-crm-list'];
            if (list) {
                list.getState();
            }
        },
        assignByPerformance() {
            let self = this;
            let ids = [];

            self.loadingAjax = true;
            axios.post(self.$root.siteUrl + 'admin/crm/assign-by-performance', {ids: ids})
                .then((response) => {
                    self.loadingAjax = false;
                    self.$root.toastr.success(response.data.message);
                })
                .catch((error) => {
                    self.$root.fireError(error);
                });
        },
        assignBySame() {
            let self = this;
            let ids = [];

            self.loadingAjax = true;
            axios.post(self.$root.siteUrl + 'admin/crm/assign-by-same', {ids: ids})
                .then((response) => {
                    self.loadingAjax = false;
                    self.$root.toastr.success(response.data.message);
                })
                .catch((error) => {
                    self.$root.fireError(error);
                });
        },
        showModalSendMessage(channel) {
            this.channel = channel;
            this.showModal('admin-crm-send-message-form-modal', null);
        },
        showModalHelp() {
            this.showModal('admin-crm-help-modal', null);
        },
        showModalStoreColors(data, index) {
            this.showModal('admin-crm-store-colors-form-modal', data);
        },
        showModalStoreTags(data, index) {
            this.showModal('admin-crm-store-tags-form-modal', data);
        },
        showModalActivityDescription(data, index) {
            this.showModal('admin-crm-activity-description-form-modal', data);
        },
        showModalMembershipServices(data, index) {
            this.showModal('admin-crm-membership-services-list-modal', data);
        },
        showModalBannerServices(data, index) {
            this.showModal('admin-crm-banner-services-list-modal', data);
        },
        showModalSlideServices(data, index) {
            this.showModal('admin-crm-slide-services-list-modal', data);
        },
        showModalSpecialSuggestionServices(data, index) {
            this.showModal('admin-crm-special-suggestion-services-list-modal', data);
        },
        showModalViolations(data, index) {
            this.showModal('admin-crm-violations-list-modal', data);
        },
        showModalSalesExperts(data, index) {
            this.showModal('admin-crm-sales-experts-list-modal', data);
        },
        showModalStoreRelations(data, index) {
            this.showModal('admin-crm-store-relations-list-modal', data);
        },
        showModalStoreRelations2(data, index) {
            this.showModal('admin-crm-store-relations2-list-modal', data);
        },
        showModalSalesExpertComment(data, index) {
            this.showModal('admin-crm-sales-expert-comment-form-modal', data);
        },
        showModal(modalId, data) {
            this.selected = data;
            this.$root.showModal(modalId);
        },
        doFilter(filter, value) {
            let self = this;

            let list = self.$root['admin-crm-list'];
            if (list) {
                if (value !== undefined) {
                    self.appendParams[filter.name] = value;
                }

                if (filter.name === 'service_type' && self.appendParams['service_type'] === '') {
                    self.appendParams['service_active'] = '';
                }

                list.onFilter(filter);
            }
        },
        doFilterService(value) {
            let self = this;

            self.appendParams.service_active = value;
        },
        doFilterStoreColor(value) {
            let self = this;
            console.log(value);
            self.appendParams.store_color = value;
        },
        sortColumn(e) {
            let self = this;

            let vuelist = self.$root['admin-crm-list'];
            if (vuelist) {
                let sortParam = vuelist.$refs.vuetable.getSortParam();
                sortParam = sortParam.split('|');
                let column = e.target.value;
                if (column !== '' && sortParam[1]) {
                    let field = {field: column, sortField: column, direction: sortParam[1]};
                    vuelist.$refs.vuetable.orderBy(field);
                    console.log(field);
                }
            }
        },
        sortDirection() {
            let self = this;

            let vuelist = self.$root['admin-crm-list'];
            if (vuelist) {
                let sortParam = vuelist.$refs.vuetable.getSortParam();
                sortParam = sortParam.split('|');
                if (sortParam[1] && sortParam[1] === 'asc') {
                    sortParam[1] = 'desc';
                } else {
                    sortParam[1] = 'asc';
                }
                let field = {field: sortParam[0], sortField: sortParam[0], direction: sortParam[1]};
                vuelist.$refs.vuetable.orderBy(field);
            }
        },
        getOrderColumn() {
            let self = this;

            let vuelist = self.$root['admin-crm-list'];
            if (vuelist) {
                let sortParam = vuelist.$refs.vuetable.getSortParam();
                sortParam = sortParam.split('|');
                if (sortParam[0]) {
                    return sortParam[0];
                }
            }

            return 'id';
        },
        orderDirection() {
            let self = this;

            let vuelist = self.$root['admin-crm-list'];
            if (vuelist) {
                let sortParam = vuelist.$refs.vuetable.getSortParam();
                sortParam = sortParam.split('|');
                if (sortParam[1]) {
                    return sortParam[1];
                }
            }

            return 'asc';
        },
        filterCount() {
            let self = this;

            let vuelist = self.$root['admin-crm-list'];

            if (vuelist && vuelist.$refs && vuelist.$refs.pagination && vuelist.$refs.pagination.tablePagination) {
                return vuelist.$refs.pagination.tablePagination.total;
            }

            return 0;
        },
        filterById(seller) {
            let self = this;

            for (let attr in self.appendParams) {
                self.appendParams[attr] = '';
            }

            self.appendParams.q = 'id:' + seller.id;
            self.$root['admin-crm-list'].setState();
            self.refresh();
        },
        isNew(data, index) {
            if (data && data.user && data.user.active_membership_service && data.user.active_membership_service.type === 'new') {
                return true;
            }
        },
        changeBlackListStatus(data, index) {
            this.$swal({
                title: data.basket === 'b' ? 'از BlackList خارج شود؟' : 'به BlackList ارسال شود؟',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بلی',
                cancelButtonText: 'انصراف',
            }).then((result) => {
                if (result.value) {
                    this.loadingAjax = true;
                    axios['post'](this.$root.siteUrl + 'admin/crm/change-blacklist-status', {id: data.id})
                        .then((response) => {
                            this.$root.toastr.success(response.data.message);
                            this.refresh();
                        })
                        .catch((error) => {
                            this.$root.fireError(error);
                        })
                        .finally(() => {
                            this.loadingAjax = false;
                        })
                    ;
                }
            });
        },


        onAdminCommentChange(data, index) {
            Vue.nextTick().then(function () {
                data.comment_change = true;
            });
        },
        saveComment(data, index, elId) {
            console.log('saveComment');
            //let val = $('#' + elId).val();
        },
        discardComment(data, index, elId) {
            console.log('discardComment');
            //this.showAdminCommentButtons = false;
            //$('#' + elId).val(data.sales_expert_comment);
        },
        viewPrices: function (data, index) {
            let self = this;
            let key = 'admin/prices';

            let state = {
                'appendParams': {'user_id': data.user_id},
                'currentPage': 1,
                'sortOrder': [],
            };

            localStorage.setItem(self.$root.siteUrl + key, JSON.stringify(state));

            window.open(self.$root.siteUrl + key);
        },
        viewProducts: function (data, index) {
            let self = this;
            let key = 'admin/products';

            let state = {
                'appendParams': {'user_id': data.user_id},
                'currentPage': 1,
                'sortOrder': [],
            };

            localStorage.setItem(self.$root.siteUrl + key, JSON.stringify(state));

            window.open(self.$root.siteUrl + key);
        },
        getSelectedCount() {
            let list = this.$root['admin-crm-list'];
            if (list) {
                return list.$refs.vuetable.selectedTo.length;
            }
            return 0;
        },
        getAgancies(data) {
            let result = [];

            data.user.document_extras.forEach(function (el) {
                result.push(el.value);
            });

            //console.log(data.id);
            return result.join(', ');
        },
        showItTakhfifServices(data, index) {
            let self = this;
            let key = 'admin/it-takhfif-services';


            let state = {
                'appendParams': {'user_id': data.user_id},
                'currentPage': 1,
                'sortOrder': [],
            };

            //console.log(self.$root.siteUrl + key);
            localStorage.setItem(self.$root.siteUrl + 'api/' + key, JSON.stringify(state));
            //console.log(state);
            //console.log(JSON.stringify(state));
            //console.log(localStorage.getItem(self.$root.siteUrl + key));
            window.open(self.$root.siteUrl + key);
        },
        statisticsFetch() {
            let self = this
            if (!localStorage.getItem('statistics')) self.pendding = true
            self.statistics = JSON.parse(localStorage.getItem('statistics'))

            axios.get(self.$root.siteUrl + 'admin/crm/statistics/fetch')
                .then((response) => {
                    localStorage.setItem('statistics', JSON.stringify(response.data))
                    self.statistics = response.data
                    self.pendding = false
                })
        }
    },
    computed: {
        myList() {
            return this.$children[10];
        },
    },
    mounted() {
        let self = this;

        self.allSalesExperts.forEach(function (el) {
            self.allSalesExperts1.push(el);
        });

        self.orderColumnName = self.getOrderColumn();

        let temp, text;

        temp = [];
        text = '';
        self.allRelationTags.forEach(function (el) {
            text = el.text + ' ' + 'دارد';
            temp.push({
                value: el.value,
                text: el.text + ' ' + 'دارد',
            });
            temp.push({
                value: -el.value,
                text: el.text + ' ' + 'ندارد',
            });
        });

        self.allRelationTags1 = temp;

        temp = [];
        text = '';
        self.allRelation2Tags.forEach(function (el) {
            text = el.text + ' ' + 'دارد';
            temp.push({
                value: el.value,
                text: el.text + ' ' + 'دارد',
            });
            temp.push({
                value: -el.value,
                text: el.text + ' ' + 'ندارد',
            });
        });

        self.allRelation2Tags1 = temp;

        window.setTimeout(function () {
            self.statisticsFetch();
        }, 0);

        this.mounted = true;

    },
}
</script>
<style>
table.admin-crm tr {
    position: relative;
}

table.admin-crm tr td.vuetable-checkboxes {
    position: absolute;
    z-index: 1;
    top: 16px;
    right: 27px;
}

table.admin-crm .card-header {
    padding: 0.75rem 2.25rem 0.75rem 1.25rem;
}
</style>
