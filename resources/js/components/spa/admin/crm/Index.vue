<template>
    <div>
        <h1>
            <i class="fa fa-leaf"></i>
            داشبورد CRM
        </h1>
        <div v-if="$root.my_stores" class="card shadow-sm">
            <div class="card-body crm-dashboard">
                <div class="row">
                    <div class="col-xl-12">
                        <table class="">
                            <tr>
                                <th class="c"></th>
                                <th class="b"></th>
                                <th class="n"></th>
                            </tr>
                            <template v-if="$root.can('manage', 'Crm')">
                                <tr>
                                    <td class="c">
                                        لیست فایل ها و فروشگاه های آزاد
                                    </td>
                                    <td class="b">
                                        <button class="btn btn-primary btn-block" @click.prevent="freeStores">سبد آزاد</button>
                                    </td>
                                    <td class="n">
                                        <span class="btn btn-primary btn-no-btn btn-block">
                                            {{ $root.free_stores }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="c">
                                        لیست فروشگاه های ثبت نامی
                                    </td>
                                    <td class="b">
                                        <button class="btn btn-primary btn-block" @click.prevent="registeredStores">سبد ثبت نامی</button>
                                    </td>
                                    <td class="n">
                                        <span class="btn btn-primary btn-no-btn btn-block">
                                            {{ $root.registered_stores }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="c">
                                        بعد از اینکه یک فایل در دست 3 نفر چرخید و به قرارداد تبدیل نشد به مدت 3 ماه در این سبد می ماند و بعد آزاد می شود.
                                    </td>
                                    <td class="b">
                                        <button class="btn btn-danger btn-block" @click.prevent="pauseStores">سبد Pause</button>
                                    </td>
                                    <td class="n">
                                        <span class="btn btn-danger btn-no-btn btn-block">
                                            {{ $root.pause_stores }}
                                        </span>
                                    </td>
                                </tr>
                              <tr>
                                <td class="c">
                                    فروشگاه هایی که بعد از مدت n ماه به روال ارجاع به کارشناسان فروش باز می گردند.
                                </td>
                                <td class="b">
                                  <button class="btn btn-warning btn-block" @click.prevent="pauseToFreeStores">سبد PauseToFree</button>
                                </td>
                                <td class="n">
                                        <span class="btn btn-warning btn-no-btn btn-block">
                                            {{ $root.pause_to_free_stores }}
                                        </span>
                                </td>
                              </tr>
                                <tr>
                                    <td class="c">
                                        فروشگاه های متخلف، فروشگاه های تغییر شغل داده، فروشگاه های دارای n تخلف
                                    </td>
                                    <td class="b">
                                        <button class="btn btn-dark btn-block" @click.prevent="blackStores">لیست سیاه</button>
                                    </td>
                                    <td class="n">
                                        <span class="btn btn-dark btn-no-btn btn-block">
                                            {{ $root.black_stores }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-if="$root.can('_list', 'StoreRelation')">
                                    <td class="c">
                                        لیست رئال تایم ارتباطات کارشناسان فروش با فروشگاه ها
                                    </td>
                                    <td class="b">
                                        <a :href="$root.app_url + '/admin/store-relations'" class="btn btn-success btn-block" target="_blank">لیست ارتباطات کارشناسان فروش</a>
                                    </td>
                                    <td class="n">
                                        <span class="btn btn-success btn-no-btn btn-block">
                                            {{ $root.store_relations }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                  <td colspan="3"><hr /></td>
                                </tr>
                            </template>
                            <tr>
                                <td class="c">
                                    لیست همه ی فروشگاه ها و فایل های من
                                </td>
                                <td class="b">
                                    <a class="btn btn-primary btn-block" :href="$root.app_url + '/admin/crm'" target="_blank">
                                        همه ی فروشگاه ها
                                    </a>
                                </td>
                                <td class="n">
                                    <span class="btn btn-primary btn-no-btn btn-block">
                                        {{ $root.my_stores }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="c">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    فروشگاه های
                                    <b class="text-danger">بدون قرارداد</b>
                                    که در
                                    {{ $root.setting_contact_day }}
                                    روز گذشته با آنها تماس گرفته
                                    <b class="text-danger">نشده</b>
                                </td>
                                <td class="b">
                                    <button class="btn btn-danger btn-block" @click.prevent="mustContact">باید تماس گرفته شود</button>
                                </td>
                                <td class="n">
                        <span class="btn btn-danger btn-no-btn btn-block">
                            {{ $root.must_contact }}
                        </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="c">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    فروشگاه های
                                    <b class="text-danger">بدون قرارداد</b>
                                    که در
                                    {{ $root.setting_contact_day }}
                                    روز گذشته با آنها تماس گرفته
                                    <b class="text-danger">شده</b>
                                </td>
                                <td class="b">
                                    <button class="btn btn-danger btn-block" @click.prevent="mustContract">باید قرارداد بسته شود</button>
                                </td>
                                <td class="n">
                            <span class="btn btn-danger btn-no-btn btn-block">
                                {{ $root.must_contract }}
                            </span>
                                </td>
                            </tr>


                            <tr>
                                <td class="c">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    فروشگاه هایی که بیش از
                                    {{ $root.setting_expire_day }}
                                    روز از تاریخ
                                    <b class="text-danger">انقضای قرارداد</b>
                                    آنها می گذرد ولی در
                                    {{ $root.setting_contact_day }}
                                    روز گذشته با آنها تماس گرفته
                                    <b class="text-danger">نشده</b>
                                </td>
                                <td class="b">
                                    <button class="btn btn-danger btn-block" @click.prevent="mustContactForExtend">باید برای تمدید تماس گرفته
                                        شود
                                    </button>
                                </td>
                                <td class="n">
                            <span class="btn btn-danger btn-no-btn btn-block">
                                {{ $root.must_contact_for_extend }}
                            </span>
                                </td>
                            </tr>

                            <tr>
                                <td class="c">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    فروشگاه هایی که بیش از
                                    {{ $root.setting_expire_day }}
                                    روز از تاریخ
                                    <b class="text-danger">انقضای قرارداد</b>
                                    آنها می گذرد و در
                                    {{ $root.setting_contact_day }}
                                    روز گذشته با آنها تماس گرفته
                                    <b class="text-danger">شده</b>
                                </td>
                                <td class="b">
                                    <button class="btn btn-danger btn-block" @click.prevent="mustExtend">باید قرارداد تمدید شود</button>
                                </td>
                                <td class="n">
                            <span class="btn btn-danger btn-no-btn btn-block">
                                {{ $root.must_extend }}
                            </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="c">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    فروشگاه هایی که
                                    <b class="text-danger">قرارداد فعال</b>
                                    دارند ولی در
                                    {{ $root.setting_contact_day }}
                                    روز گذشته با آنها تماس گرفته
                                    <b class="text-danger">نشده</b>
                                </td>
                                <td class="b">
                                    <button class="btn btn-danger btn-block" @click.prevent="mustFollowup">باید پیگیری شود</button>
                                </td>
                                <td class="n">
                            <span class="btn btn-danger btn-no-btn btn-block">
                                {{ $root.must_followup }}
                            </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="c">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    فروشگاه هایی که تعداد کالای فعال آنها کمتر از
                                    {{ $root.setting_active_product }}
                                    است
                                </td>
                                <td class="b">
                                    <button class="btn btn-secondary btn-block" @click.prevent="mustCreateProduct">باید کالا بگذراند</button>
                                </td>
                                <td class="n">
                            <span class="btn btn-secondary btn-no-btn btn-block">
                                {{ $root.must_create_product }}
                            </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="c">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    فروشگاه هایی که در
                                    {{ $root.setting_update_day }}
                                    روز گذشته بروزرسانی نکرده اند
                                </td>
                                <td class="b">
                                    <button class="btn btn-secondary btn-block" @click.prevent="mustUpdatePrice">باید بروزرسانی کنند</button>
                                </td>
                                <td class="n">
                            <span class="btn btn-secondary btn-no-btn btn-block">
                                {{ $root.must_update_price }}
                            </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="c">
                                    فروشگاه های فعالی که سایت دارند ولی ربات ندارند
                                </td>
                                <td class="b">
                                    <button class="btn btn-secondary btn-block" @click.prevent="mustActivateRobot">باید ربات را فعال کنند
                                    </button>
                                </td>
                                <td class="n">
                            <span class="btn btn-secondary btn-no-btn btn-block">
                                {{ $root.must_activate_robot }}
                            </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: "admin-crm-index",
        data() {
            return {};
        },
        methods: {
            mustContact() {
                this.$router.push({name: 'admin.crm.must-contact'});
            },
            mustContract() {
                this.$router.push({name: 'admin.crm.must-contract'});
            },
            mustFollowup() {
                this.$router.push({name: 'admin.crm.must-followup'});
            },
            mustExtend() {
                this.$router.push({name: 'admin.crm.must-extend'});
            },
            mustContactForExtend() {
                this.$router.push({name: 'admin.crm.must-contact-for-extend'});
            },
            mustCreateProduct() {
                this.$router.push({name: 'admin.crm.must-create-product'});
            },
            mustUpdatePrice() {
                this.$router.push({name: 'admin.crm.must-update-price'});
            },
            mustActivateRobot() {
                this.$router.push({name: 'admin.crm.must-activate-robot'});
            },
            blackStores() {
                this.$router.push({name: 'admin.crm.black-stores'});
            },
            registeredStores() {
                this.$router.push({name: 'admin.crm.registered-stores'});
            },
            freeStores() {
                this.$router.push({name: 'admin.crm.free-stores'});
            },
            pauseStores() {
                this.$router.push({name: 'admin.crm.pause-stores'});
            },
            pauseToFreeStores() {
              this.$router.push({name: 'admin.crm.pause-to-free-stores'});
            }
        },
        created() {
            this.$root.fetchData();
        }
    }
</script>

<style scoped>
    .crm-dashboard {
        width: 100%;
        margin: auto;
        padding: 20px;
    }

    .crm-dashboard th, .crm-dashboard td {
        padding: 10px;
        color: #777777;
        font-size: 90%;
    }

    .crm-dashboard th.c {
        width: 60%;
        padding: 0;
    }

    .crm-dashboard th.b {
        padding: 0;
    }

    .crm-dashboard th.n {
        width: 1%;
        padding: 0;
    }

    .crm-dashboard td.c {

    }

    .crm-dashboard td.b {

    }
</style>
