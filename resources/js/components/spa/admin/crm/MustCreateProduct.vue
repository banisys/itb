<template>
    <div>
        <h1>باید کالا بگذراند
            <span class="font-sm">
                فروشگاه هایی که تعداد کالای فعال آنها کمتر از
                {{ $root.setting_active_product }}
                است
            </span>
        </h1>
        <div class="card">
            <div class="card-header">
                <span class="btn tn-no-btn btn-secondary">{{ $root.must_create_product }} آیتم</span>
                <router-link :to="{ name: 'admin.crm.index' }" class="btn btn-dark float-right">
                    <i class="fa fa-leaf"></i>
                    بازگشت به داشبورد CRM
                </router-link>
            </div>
            <div class="card-body">
                <spa-admin-crm-list
                    :api-url="$root.app_url + '/api/admin/crm/spa/must-create-product'"
                >
                </spa-admin-crm-list>
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminCrmList from "./_List";
    export default {
        name: "admin-crm-must-create-product",
        components: {SpaAdminCrmList}
    }
</script>

<style scoped>

</style>
