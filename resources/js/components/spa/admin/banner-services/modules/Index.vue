<template>
    <my-list
        :model="model"
        :api-token="$root.api_token"
        :user="$root.current_user"
        :api-url="apiUrl"
        :fields="fields"
        :append-params="appendParams"
        :filters="filters"
        :default-custom-actions="[]"
        :show-params-bar="false">

        <template slot="position" slot-scope="props">
            {{ props.rowData.moduleposition.code }} - ({{ props.rowData.moduleposition.label }})
        </template>

        <template slot="page" slot-scope="props">
            <span v-for="page in props.rowData.pages" class="btn btn-sm m-1 text-white">
                {{ page.name }}
            </span>
            <a v-for="category in props.rowData.categories" :href="category.link" target="_blank">
                <span class="btn btn-sm btn-secondary m-1">
                    {{ category.name }}
                </span>
            </a>
        </template>

        <template slot="image" slot-scope="props">
            <img v-if="props.rowData.images && props.rowData.images[0]" :src="props.rowData.images[0].url['original']"/>
        </template>

        <template slot="custom-actions" slot-scope="props">
            <button v-if="$root.can('update', model)" class="btn btn-sm btn-success" title="ویرایش قرارداد"
                    @click.prevent="edit(props.rowData, props.rowIndex)">
                <i class="fa fa-pencil"></i>
            </button>
            <button v-if="$root.can('delete', model)" class="btn btn-sm btn-danger" title="حذف قرارداد"
                    @click.prevent="destroy(props.rowData, props.rowIndex)">
                <i class="fa fa-trash"></i>
            </button>
        </template>

    </my-list>
</template>

<script>
    export default {
        name: 'spa-admin-banner-services-modules-index',
        components: {},
        data() {
            let self = this;

            return {
                model: 'Module',
                statuses: {
                    'p': {color: 'text-success', title: 'منتشر شده', icon: 'fa-check-circle'},
                    'u': {color: 'text-danger', title: 'عدم انتشار', icon: 'fa-times-circle'},
                },
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:position',
                        title: 'موقعیت',
                        titleClass: 'text-center',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:page',
                        title: 'صفحه / کتگوری',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:image',
                        title: 'تصویر',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: 'id',
                        title: 'شناسه',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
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
            create() {

            },
            edit(data, index) {

            },
            destroy(data, index) {

            }
        },
        computed: {
            apiUrl() {
                return this.$root.app_url + '/api/admin/modules';
            },
        },
        mounted() {
            this.appendParams.banner_service_id = this.bannerServiceId;
        }
    }
</script>
