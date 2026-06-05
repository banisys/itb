<template>
    <div v-if="$root.current_user">
        <div v-if="$root.can('create', model)">
            <h1>ایجاد قرارداد بنر جدید</h1>

            <spa-admin-banner-services-form v-if="formData" type="create" :form-data="formData"></spa-admin-banner-services-form>
        </div>
        <div v-else>
            <div class="alert alert-danger">
                محدودیت دسترسی
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminBannerServicesForm from "./_Form";

    export default {
        name: 'spa-admin-banner-services-create',
        components: {SpaAdminBannerServicesForm},
        data() {
            return {
                model: 'BannerService',
                store_id: '',
                formData: null,
            }
        },
        methods: {
            refresh() {


            },
        },
        created() {
            let self = this;
            this.store_id = this.$route.params.store_id;

            self.$root.loadingAjax = true;
            axios.get('api/admin/banner-services/' + self.store_id + '/create').then(response => {
                self.$root.loadingAjax = false;
                self.formData = {
                    store: response.data.store,
                };
            });
        },
    }
</script>
