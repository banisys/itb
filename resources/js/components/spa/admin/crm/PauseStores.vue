<template>
    <div>
        <h1>سبد Pause
            <span class="badge badge-warning badge-pill badge-sm">{{ $root.pause_stores }}</span>
            <span class="font-sm">
                بعد از اینکه یک فایل در دست 3 نفر چرخید و به قرارداد تبدیل نشد به مدت 3 ماه در این سبد می ماند و بعد آزاد می شود.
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
                    :api-url="$root.app_url + '/api/admin/crm/spa/pause-stores'"
                >
                </spa-admin-crm-list>
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminCrmList from "./_List";

    export default {
        name: "admin-crm-pause-stores",
        components: {SpaAdminCrmList},
    }
</script>

<style scoped>

</style>
