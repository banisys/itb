<template>
    <div>
        <h1>لیست سیاه
            <span class="badge badge-dark badge-pill badge-sm">{{ $root.black_stores }}</span>
            <span class="font-sm">
                فروشگاه های متخلف، فروشگاه های تغییر شغل داده، فروشگاه های دارای n تخلف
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
                    :api-url="$root.app_url + '/api/admin/crm/spa/black-stores'"
                >
                </spa-admin-crm-list>
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminCrmList from "./_List";

    export default {
        name: "admin-crm-black-stores",
        components: {SpaAdminCrmList},
    }
</script>

<style scoped>

</style>
