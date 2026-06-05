<template>
    <div>
        <h1>سبد آزاد
            <span class="badge badge-primary badge-pill badge-sm">{{ $root.free_stores }}</span>
            <span class="font-sm">
                لیست فایل ها و فروشگاه های آزاد
            </span>
        </h1>
        <div class="card">
            <div class="card-header">
                <template v-if="$root.can('manage', 'Crm')">
                </template>

                <router-link :to="{ name: 'admin.crm.index' }" class="btn btn-dark float-right">
                    <i class="fa fa-leaf"></i>
                    بازگشت به داشبورد CRM
                </router-link>
            </div>
            <div class="card-body">
                <spa-admin-crm-list
                    @onSelectData="onSelectData"
                    checked-box
                    :api-url="$root.app_url + '/api/admin/crm/spa/free-stores'"
                >
                </spa-admin-crm-list>
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminCrmList from "./_List";

    export default {
        name: "admin-crm-free-stores",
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
