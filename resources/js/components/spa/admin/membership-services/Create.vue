<template>
    <div v-if="$root.current_user">
        <div v-if="$root.can('create', model)">
            <h1>ایجاد قرارداد پنل جدید</h1>

            <spa-admin-membership-services-form
                v-if="formData"
                type="create"
                :form-data="formData"
            >
            </spa-admin-membership-services-form>
        </div>
        <div v-else>
            <div class="alert alert-danger">
                محدودیت دسترسی
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminMembershipServicesForm from "./_Form";

    export default {
        name: 'spa-admin-membership-services-create',
        components: {SpaAdminMembershipServicesForm},
        data() {
            return {
                model: 'MembershipService',
                store_id: '',
                formData: null,
            }
        },
        methods: {},
        created() {
            let self = this;
            this.store_id = this.$route.params.store_id;

            self.$root.loadingAjax = true;
            axios.get('api/admin/membership-services/' + self.store_id + '/create').then(response => {
                self.$root.loadingAjax = false;
                self.formData = {
                    store: response.data.store,
                    item: response.data.item
                };
            });
        },
    }
</script>
