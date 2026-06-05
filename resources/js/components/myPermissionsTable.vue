<template>
    <div>
        <table :class="'table table-hover table-permissions ' + (disabled ? 'table-sm' : 'table-bordered bg-info')"
               style="width:auto;margin:20px auto 0 auto;">
            <thead>
            <th>منبع</th>
            <th width="60px" class="text-center nowrap">فقط خودش</th>
            <th width="60px" class="text-center">لیست</th>
            <th width="60px" class="text-center">وضعیت</th>
            <th width="60px" class="text-center">مشاهده</th>
            <th width="60px" class="text-center">ایجاد</th>
            <th width="60px" class="text-center">ویرایش</th>
            <th width="60px" class="text-center">حذف</th>
            </thead>
            <tbody>

            <tr v-for="(permissionItem, index) in permissionsList">
                <td>{{ fa[index] }}</td>

                <td class="text-center" title="فقط خودش">
                    <div v-if="permissionItem['onlyown']" class="custom-control custom-checkbox">
                        <input :disabled="disabled" value="1" type="checkbox" class="custom-control-input"
                               :name="'permissions[' + index + '][onlyown]'"
                               :id="'permissions_' + index + 'onlyown'"
                               :checked="getChecked(index, 'onlyown')">
                        <label :for="'permissions_' + index + 'onlyown'" class="custom-control-label"></label>
                    </div>
                </td>

                <td class="text-center" title="لیست">
                    <div v-if="permissionItem['_list']" class="custom-control custom-checkbox">
                        <input :disabled="disabled" value="1" type="checkbox" class="custom-control-input"
                               :name="'permissions[' + index + '][_list]'"
                               :id="'permissions_' + index + '_list'"
                               :checked="getChecked(index, '_list')">
                        <label :for="'permissions_' + index + '_list'" class="custom-control-label"></label>
                    </div>
                    <!--<input v-if="permissionItem['_list']" type="checkbox" :disabled="disabled"
                           :name="'permissions[' + index + '][_list]'" value="1"
                           :checked="getChecked(index, '_list')" />-->
                </td>
                <td class="text-center" title="وضعیت">
                    <div v-if="permissionItem['status']" class="custom-control custom-checkbox">
                        <input :disabled="disabled" value="1" type="checkbox" class="custom-control-input"
                               :name="'permissions[' + index + '][status]'"
                               :id="'permissions_' + index + 'status'"
                               :checked="getChecked(index, 'status')">
                        <label :for="'permissions_' + index + 'status'" class="custom-control-label"></label>
                    </div>

                    <!--<input v-if="permissionItem['status']" type="checkbox" :disabled="disabled"
                           :name="'permissions[' + index + '][status]'" value="1"
                           :checked="getChecked(index, 'status')" />-->
                </td>
                <td class="text-center" title="مشاهده">
                    <div v-if="permissionItem['view']" class="custom-control custom-checkbox">
                        <input :disabled="disabled" value="1" type="checkbox" class="custom-control-input"
                               :name="'permissions[' + index + '][view]'"
                               :id="'permissions_' + index + 'view'"
                               :checked="getChecked(index, 'view')">
                        <label :for="'permissions_' + index + 'view'" class="custom-control-label"></label>
                    </div>

                    <!--<input v-if="permissionItem['view']" type="checkbox" :disabled="disabled"
                           :name="'permissions[' + index + '][view]'" value="1"
                           :checked="getChecked(index, 'view')" />-->
                </td>
                <td class="text-center" title="ایجاد">
                    <div v-if="permissionItem['create']" class="custom-control custom-checkbox">
                        <input :disabled="disabled" value="1" type="checkbox" class="custom-control-input"
                               :name="'permissions[' + index + '][create]'"
                               :id="'permissions_' + index + 'create'"
                               :checked="getChecked(index, 'create')">
                        <label :for="'permissions_' + index + 'create'" class="custom-control-label"></label>
                    </div>

                    <!--<input v-if="permissionItem['create']" type="checkbox" :disabled="disabled"
                           :name="'permissions[' + index + '][create]'" value="1"
                           :checked="getChecked(index, 'create')" />-->
                </td>
                <td class="text-center" title="ویرایش">
                    <div v-if="permissionItem['update']" class="custom-control custom-checkbox">
                        <input :disabled="disabled" value="1" type="checkbox" class="custom-control-input"
                               :name="'permissions[' + index + '][update]'"
                               :id="'permissions_' + index + 'update'"
                               :checked="getChecked(index, 'update')">
                        <label :for="'permissions_' + index + 'update'" class="custom-control-label"></label>
                    </div>

                    <!--<input v-if="permissionItem['update']" type="checkbox" :disabled="disabled"
                           :name="'permissions[' + index + '][update]'" value="1"
                           :checked="getChecked(index, 'update')" />-->
                </td>
                <td class="text-center" title="حذف">
                    <div v-if="permissionItem['delete']" class="custom-control custom-checkbox">
                        <input :disabled="disabled" value="1" type="checkbox" class="custom-control-input"
                               :name="'permissions[' + index + '][delete]'"
                               :id="'permissions_' + index + 'delete'"
                               :checked="getChecked(index, 'delete')">
                        <label :for="'permissions_' + index + 'delete'" class="custom-control-label"></label>
                    </div>

                    <!--<input v-if="permissionItem['delete']" type="checkbox" :disabled="disabled"
                           :name="'permissions[' + index + '][delete]'" value="1"
                           :checked="getChecked(index, 'delete')" />-->
                </td>
            </tr>

            </tbody>
        </table>
    </div>
</template>

<script>
    export default {
        name: 'my-permissions-table',
        data: function () {
            return {
                permissionsList: {
                    'Setting': {'_list': 1, 'view': 1, 'update': 1},
                    'Page': {'_list': 1, 'status': 1, 'view': 1, 'update': 1},
                    'Widget': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Menu': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},

                    'Crm': {'_list': 1, 'update': 1, 'onlyown': 1},
                    'CrmFile': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1, 'onlyown': 1},

                    'User': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Seller': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'UserAction': {'_list': 1, 'view': 1, 'delete': 1},
                    'Role': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},

                    'UrlMeta': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},

                    'Category': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'CategoryCField': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Brand': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Guaranty': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Product': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Price': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Violation': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'CField': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Tag': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},

                    'Bot': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'ProductBot': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},

                    'Comment': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Message': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'UserReport': {'_list': 1, 'status': 1, 'create': 1, 'delete': 1},

                    'Order': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Payment': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'MembershipService': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'BannerService': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'StoreRelation': {'_list': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'StoreRelation2': {'_list': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'SpecialSuggestion': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},

                    'Link': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'LinkCategory': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},

                    'Membership': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Banner': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'Bank': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'State': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'City': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},

                    'File': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},

                    'CacheKey': {'delete': 1},

                    'ProductBotReader': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'SellerProduct': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                    'SelectProduct': {'_list': 1, 'status': 1, 'delete': 1},
                    'CreateProduct': {'_list': 1, 'status': 1, 'create': 1, 'update': 1},
                    'PossibilityProduct': {'_list': 1, 'status': 1},
                    'AssignmentProduct': {'_list': 1, 'status': 1},
                    'CompleteProduct': {'_list': 1, 'status': 1, 'update': 1},
                },
                fa: {
                    'Setting': 'تنظیمات',
                    'Page': 'صفحات',
                    'Widget': 'ویجت ها',
                    'Menu': 'منو ها',

                    'Crm': 'CRM',
                    'CrmFile': 'CRM Files',

                    'User': 'کاربران',
                    'Seller': 'فروشندگان',
                    'UserAction': 'فعالیت کاربران',
                    'Role': 'گروه های کاربری',

                    'UrlMeta': 'سئوی صفحات',

                    'Category': 'دسته بندی محصولات',
                    'CategoryCField': 'فیلدهای دسته بندی',
                    'Brand': 'برندها',
                    'Guaranty': 'گارانتی ها',
                    'Product': 'محصولات',
                    'Price': 'قیمت محصولات',
                    'Violation': 'تخلفات',
                    'CField': 'فیلدهای سفارشی',
                    'Tag': 'برچسب ها',

                    'Bot': 'ربات ها',
                    'ProductBot': 'ربات های کالاخوان',

                    'Comment': 'دیدگاه ها',
                    'Message': 'پیغام ها',
                    'UserReport': 'گزارشات تخلف',

                    'Order': 'سفارشات',
                    'Transaction': 'تراکنش',
                    'Payment': 'پرداخت ها',
                    'MembershipService': 'سرویس های عضویت',
                    'BannerService': 'سرویس های بنر',
                    'StoreRelation': 'ارتباطات با فروشنده',
                    'StoreRelation2': 'پشتیبانی',
                    'SpecialSuggestion': 'پیشنهاد های ویژه',

                    'Link': 'لینک ها',
                    'LinkCategory': 'دسته بندی لینک ها',

                    'Membership': 'تعرفه های عضویت',
                    'Banner': 'تعرفه های بنرها',
                    'Bank': 'بانک ها',
                    'State': 'استان ها',
                    'City': 'شهرها',

                    'File': 'تصاویر',

                    'CacheKey': 'ذخیره ساز',

                    'ProductBotReader': 'ربات های کالاخوان',
                    'SellerProduct': 'کالاهای فروشندگان',
                    'SelectProduct': 'انتخاب کالا',
                    'CreateProduct': 'ساخت اولیه کالا',
                    'PossibilityProduct': 'امکان سنجی کالا',
                    'AssignmentProduct': 'ارجاع کالا',
                    'CompleteProduct': 'تکمیل کالا',
                }
            };
        },
        props: {
            role: Object,
            disabled: Boolean,
        },
        methods: {
            getChecked: function (permission, action) {
                if (!this.role)
                    return false;

                if (this.role.permissions[permission]) {
                    if (this.role.permissions[permission][action]) {
                        return true;
                    }
                }

                return false;
            }
        },
    }
</script>
