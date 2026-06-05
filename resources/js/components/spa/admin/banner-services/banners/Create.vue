<template>
    <div v-if="$root.current_user">
        <div v-if="$root.can('create', model)">
            <h1>ایجاد بنر جدید</h1>

            <spa-admin-banner-services-banners-form v-if="formData" type="create"
                                                    :form-data="formData"></spa-admin-banner-services-banners-form>

        </div>
        <div v-else>
            <div class="alert alert-danger">
                محدودیت دسترسی
            </div>
        </div>
    </div>
</template>

<script>
    import SpaAdminBannerServicesBannersForm from "./_Form";

    export default {
        name: 'spa-admin-banner-services-banners-create',
        components: {SpaAdminBannerServicesBannersForm},
        data() {
            return {
                model: 'BannerService',
                banner_service_id: '',
                formData: null,
            }
        },
        methods: {
            refresh() {
            },
        },
        created() {
            window.T1 = this;
            let self = this;
            this.banner_service_id = this.$route.params.banner_service_id;

            self.$root.loadingAjax = true;
            axios.get('api/admin/banner-services/banners/' + self.banner_service_id + '/create').then(response => {
                self.$root.loadingAjax = false;
                self.formData = {
                    store: response.data.store,
                    bannerService: response.data.bannerService,
                    allPositions: response.data.allPositions,
                    allPages: response.data.allPages,
                    allCategories: response.data.allCategories,
                };
            });
        },
    }
</script>
