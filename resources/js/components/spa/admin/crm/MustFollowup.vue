<template>
    <div>
        <h1>باید پیگیری شود
            <span class="font-sm">
                فروشگاه هایی که قرارداد فعال دارند ولی در
                {{ $root.setting_contact_day }}
                روز گذشته با آنها تماس گرفته نشده
            </span>
        </h1>
        <div class="card">
            <div class="card-header">
                <span class="btn tn-no-btn btn-danger">{{ $root.must_followup }} آیتم</span>
                <router-link :to="{ name: 'admin.crm.index' }" class="btn btn-dark float-right">
                    <i class="fa fa-leaf"></i>
                    بازگشت به داشبورد CRM
                </router-link>
            </div>
            <div class="card-body">
                <spa-admin-crm-list
                    :api-url="$root.app_url + '/api/admin/crm/spa/must-followup'"
                >
                </spa-admin-crm-list>
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminCrmList from "./_List";

    export default {
        name: "admin-crm-must-followup",
        components: {SpaAdminCrmList}
    }
</script>

<style scoped>

</style>
