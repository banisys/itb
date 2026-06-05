<template>
    <div>
        <h1>سبد ثبت نامی
            <span class="badge badge-primary badge-pill badge-sm">{{ $root.registered_stores }}</span>
            <span class="font-sm">
                لیست فروشگاه های ثبت نامی
            </span>
        </h1>
        <div class="card">
            <div class="card-header">
                <template v-if="$root.can('manage', 'Crm')">
                    <button class="btn btn-primary" @click.prevent="assignBySame">
                        تقسیم مساوی
                        <span class="badge badge-pill badge-sm badge-light">{{ selectedCount }}</span>
                    </button>
                    <!--
                    <button class="btn btn-success" @click.prevent="assignByPerformance">
                        تقسیم بر اساس پرفورمنس
                        <span class="badge badge-pill badge-sm badge-light">{{ selectedCount }}</span>
                    </button>
                    -->
                </template>

                <router-link :to="{ name: 'admin.crm.index' }" class="btn btn-dark float-right">
                    <i class="fa fa-leaf"></i>
                    بازگشت به داشبورد CRM
                </router-link>
            </div>
            <div class="card-body">
                <spa-admin-crm-list
                    checked-box
                    @onSelectData="onSelectData"
                    :api-url="$root.app_url + '/api/admin/crm/spa/registered-stores'"
                >
                </spa-admin-crm-list>
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminCrmList from "./_List";

    export default {
        name: "admin-crm-registered-stores",
        components: {SpaAdminCrmList},
        data() {
            return {
                selectedCount: 0,
            };
        },
        methods: {
            onSelectData: function (isChecked, dataItem) {
                this.selectedCount = this.getSelectedCount();
            },
            getVueTable() {
                if (this.$children[1] && this.$children[1].$children[0] && this.$children[1].$children[0].$refs) {
                    return this.$children[1].$children[0].$refs.vuetable;
                }

                return null;
            },
            getSelectedCount() {
                let vuetable = this.getVueTable();
                if (vuetable) {
                    return vuetable.selectedTo.length;
                }

                return 0;
            },
            assignByPerformance() {
                let self = this;
                let ids = this.getVueTable().selectedTo;

                self.$root.loading = true;
                axios.post(self.$root.app_url + '/api/admin/crm/spa/assign-by-performance', {ids: ids})
                    .then((response) => {
                        self.$root.loading = false;
                        self.$root.toastr.success(response.data.message);

                        self.getVueTable().selectedTo = [];
                        self.onSelectData();
                        self.getVueTable().refresh();
                    })
                    .catch((error) => {
                        self.$root.fireError(error);
                    });
            },
            assignBySame() {
                let self = this;
                let ids = this.getVueTable().selectedTo;

                self.$root.loading = true;
                axios.post(self.$root.app_url + '/api/admin/crm/spa/assign-by-same', {ids: ids})
                    .then((response) => {
                        self.$root.loading = false;
                        self.$root.toastr.success(response.data.message);

                        self.getVueTable().selectedTo = [];
                        self.onSelectData();
                        self.getVueTable().refresh();
                    })
                    .catch((error) => {
                        self.$root.fireError(error);
                    });
            },
        },
        created() {
            //window.A = this;
        }
    }
</script>

<style scoped>

</style>
