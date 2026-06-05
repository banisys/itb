<template>
    <div v-if="$root.current_user">
        <div v-if="$root.can('update', model)">
            <h1>ویرایش قرارداد پنل</h1>

            <spa-admin-membership-services-form
                v-if="formData"
                type="edit"
                :form-data="formData"
                :causes="causes"
            ></spa-admin-membership-services-form>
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
        name: 'spa-admin-membership-services-edit',
        components: {SpaAdminMembershipServicesForm},
        data() {
            return {
                model: 'MembershipService',
                id: '',
                formData: null,
                causes: []
            }
        },
        methods: {},
        created() {
            let self = this;
            this.id = this.$route.params.id;

            self.$root.loadingAjax = true;
            axios.get('api/admin/membership-services/' + self.id + '/edit').then(response => {
                self.$root.loadingAjax = false;
                self.formData = {
                    store: response.data.store,
                    item: response.data.item,

                };
                self.causes = response.data.causes
            });
        },
    }
</script>
