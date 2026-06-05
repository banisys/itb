<template>
    <div v-if="$root.current_user">
        <div v-if="$root.can('update', model)">
            <h1>ویرایش بنر</h1>

            <spa-admin-banner-services-banners-form v-if="formData" type="edit" :form-data="formData"></spa-admin-banner-services-banners-form>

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
        name: 'spa-admin-banner-services-banners-edit',
        components: {SpaAdminBannerServicesBannersForm},
        data() {
            return {
                model: 'BannerService',
                id: '',
                formData: null,
            }
        },
        methods: {},
        created() {
            let self = this;
            this.id = this.$route.params.id;

            self.$root.loadingAjax = true;
            axios.get('api/admin/banner-services/banners/' + self.id + '/edit').then(response => {
                self.$root.loadingAjax = false;
                self.formData = {
                    store: response.data.store,
                    bannerService: response.data.bannerService,
                    allPositions: response.data.allPositions,
                    allPages: response.data.allPages,
                    allCategories: response.data.allCategories,
                    item: response.data.item,
                };

                //console.log(response.data);
            });
        },
    }
</script>
