<template>
    <my-list
        :model="model"
        :api-token="$root.api_token"
        :user="$root.current_user"
        :api-url="apiUrl"
        :fields="fields"
        :append-params="appendParams"
        :filters="filters"
        @onLoaded="onLoaded"
        :default-custom-actions="[]"
        :show-params-bar="false">

        <template slot="top">
            <button v-if="$root.can('update', model)" class="btn btn-primary" @click.prevent="create"><i class="fa fa-plus"></i> ایجاد بنر
                جدید
            </button>
        </template>

        <template slot="position" slot-scope="props">
            {{ props.rowData.moduleposition.code }} - ({{ props.rowData.moduleposition.label }})
        </template>

        <template slot="page" slot-scope="props">
            <span v-for="page in props.rowData.pages" class="btn btn-sm btn-outline-dark m-1">
                {{ page.name }}
            </span>
	        <br>
	        <br>
            <a v-for="category in props.rowData.categories" :href="category.link" target="_blank">
                <span class="btn btn-sm btn-secondary m-1">
                    {{ category.name }}
                </span>
            </a>
	        <br>
	        <br>
            <a v-for="category in props.rowData.categories1" :href="category.price_list_link" target="_blank">
                <span class="btn btn-sm btn-dark m-1">
                    لیست قیمت {{ category.name }}
                </span>
            </a>
        </template>

        <template slot="image" slot-scope="props">
            <div v-if="props.rowData.image && props.rowData.image.url" class="mb-4">
                <video v-if="props.rowData.image.type === 'video'" autoplay loop muted playsinline>
                    <source :src="props.rowData.image.url['xx']" type="video/mp4">
                </video>

                <picture v-else-if="props.rowData.image.type === 'picture'">
                    <img :src="props.rowData.image.url['xx']" />
                </picture>

                <picture v-else>
                    <img :src="props.rowData.image.url['o']" />
                </picture>
            </div>
        </template>

        <template slot="custom-actions" slot-scope="props">
            <button v-if="$root.can('update', model)" class="btn btn-sm btn-success" title="ویرایش بنر"
                    @click.prevent="edit(props.rowData, props.rowIndex)">
                <i class="fa fa-pencil"></i>
            </button>
            <button v-if="$root.can('delete', model)" class="btn btn-sm btn-danger" title="حذف بنر"
                    @click.prevent="destroy(props.rowData, props.rowIndex)">
                <i class="fa fa-trash"></i>
            </button>
        </template>

    </my-list>
</template>

<script>
    import EnhancedMedia from "../../../../EnhancedMedia";
    export default {
        name: 'spa-admin-banner-services-banners-index',
        components: {EnhancedMedia},
        data() {
            let self = this;

            return {
                model: 'BannerService',
                statuses: {
                    'p': {color: 'text-success', title: 'منتشر شده', icon: 'fa-check-circle'},
                    'u': {color: 'text-danger', title: 'عدم انتشار', icon: 'fa-times-circle'},
                },
                vuetable: null,
                fields: [{
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                }, {
                    name: '__slot:position',
                    title: 'موقعیت',
                    titleClass: 'text-center',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                }, {
                    name: '__slot:page',
                    title: 'صفحه / کتگوری / لیست قیمت',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                }, {
                    name: '__slot:image',
                    title: 'تصویر',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                }, {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-left',
                    dataClass: 'text-center nowrap',
                    width: '1%',
                }, {
                    name: 'id',
                    title: 'شناسه',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '80px',
                }],
                appendParams: {banner_service_id: ''},
                filters: [],
            };
        },
        props: {
            bannerServiceId: {
                type: Number,
                required: true,
            }
        },
        methods: {
            onLoaded() {
                this.vuetable = this.$root.getVueTable(this);
                if (this.vuetable) {
                    this.store = this.vuetable.tablePagination.store;
                }
            },
            refreshList() {
                if (this.vuetable) {
                    this.vuetable.refresh();
                }
            },
            create() {
                this.$router.push({name: 'banner-services.banners.create', params: {banner_service_id: this.bannerServiceId}});
            },
            edit(data, index) {
                this.$router.push({name: 'banner-services.banners.edit', params: {id: data.id}});
            },
            destroy(data, index) {
                let self = this;

                self.$swal({
                    title: 'حذف شود؟ آیا مطمئن هستید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، حذف کن!',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.$root.loadingAjax = true;
                        axios.delete('api/admin/banner-services/banners/' + data.id)
                            .then((response) => {
                                self.$root.loadingAjax = false;

                                self.refreshList();

                                self.$root.toastr.success(response.data.message);
                            })
                            .catch((error) => {
                                self.$root.fireError(error);
                            });
                    }
                });
            }
        },
        computed: {
            apiUrl() {
                return this.$root.app_url + '/api/admin/banner-services/banners/' + this.bannerServiceId;
            },
        },
        mounted() {
            this.appendParams.banner_service_id = this.bannerServiceId;
        }
    }
</script>
