<template>
    <div>
        <h1>سبد PauseToFree
            <span class="badge badge-warning badge-pill badge-sm">{{ $root.pause_to_free_stores }}</span>
            <span class="font-sm">
                بازگشت فروشگاه از حالت pause به free
            </span>
        </h1>
        <div class="card">
            <div class="card-header">
                <router-link :to="{ name: 'admin.crm.index' }" class="btn btn-dark float-right">
                    <i class="fa fa-leaf"></i>
                    بازگشت به داشبورد CRM
                </router-link>
            </div>
            <div class="card-body">
                <spa-admin-crm-list
                    :api-url="$root.app_url + '/api/admin/crm/spa/pause-to-free-stores'"
                >
                </spa-admin-crm-list>
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminCrmList from "./_List";

    export default {
        name: "admin-crm-pause-to-free-stores",
        components: {SpaAdminCrmList},
    }
</script>

<style scoped>

</style>
