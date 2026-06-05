<template>
    <div>
        <h1>باید ربات را فعال کنند
            <span class="font-sm">
                فروشگاه های فعالی که سایت دارند ولی ربات ندارند
            </span>
        </h1>
        <div class="card">
            <div class="card-header">
                <span class="btn tn-no-btn btn-danger">{{ $root.must_activate_robot }} آیتم</span>
                <router-link :to="{ name: 'admin.crm.index' }" class="btn btn-dark float-right">
                    <i class="fa fa-leaf"></i>
                    بازگشت به داشبورد CRM
                </router-link>
            </div>
            <div class="card-body">
                <spa-admin-crm-list
                    :api-url="$root.app_url + '/api/admin/crm/spa/must-activate-robot'"
                >
                </spa-admin-crm-list>
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminCrmList from "./_List";
    export default {
        name: "admin-crm-must-activate-robot",
        components: {SpaAdminCrmList}
    }
</script>

<style scoped>

</style>
