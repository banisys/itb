<template>
    <div>
        <h1>باید بروزرسانی کنند
            <span class="font-sm">
                فروشگاه هایی که در
                {{ $root.setting_update_day }}
                روز گذشته بروزرسانی نکرده اند
            </span>
        </h1>
        <div class="card">
            <div class="card-header">
                <span class="btn tn-no-btn btn-secondary">{{ $root.must_update_price }} آیتم</span>
                <router-link :to="{ name: 'admin.crm.index' }" class="btn btn-dark float-right">
                    <i class="fa fa-leaf"></i>
                    بازگشت به داشبورد CRM
                </router-link>
            </div>
            <div class="card-body">
                <spa-admin-crm-list
                    :api-url="$root.app_url + '/api/admin/crm/spa/must-update-price'"
                >
                </spa-admin-crm-list>
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminCrmList from "./_List";
    export default {
        name: "admin-crm-must-update-price",
        components: {SpaAdminCrmList}
    }
</script>

<style scoped>

</style>
