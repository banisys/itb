<template>
    <my-list
            :show-params-bar="false"
            :init-data="null"
            model="BannerService"
            :api-url="$root.siteUrl + 'seller/banner-services'"
            :fields="fields"
            :append-params="appendParams"
            :filters="filters"
            :use-state="false"
            load-on-start
            table-class="table-responsive"
            :show-top-pagination="false"
            :sort-order="[{field: 'end_at', sortField: 'end_at', direction: 'desc'}]">

        <template slot="image" slot-scope="props">
            <img v-if="props.rowData.module && props.rowData.module.images && props.rowData.module.images[0]"
                 :src="props.rowData.module.images[0].url['original']" class="icon-image" />
        </template>

        <template slot="position" slot-scope="props">
            {{ props.rowData.module.moduleposition.name + (props.rowData.module.moduleposition.code ? ' - ' + props.rowData.module.moduleposition.code + ' - ' : '') + ' (' + props.rowData.module.moduleposition.label + ')' }}
        </template>

        <template slot="pages_categories" slot-scope="props">
            <template v-if="props.rowData.module">
                         <span v-for="page in props.rowData.module.pages" class="btn btn-sm btn-info m-1">
                            {{ page.name }}
                        </span>

                <a v-for="category in props.rowData.module.categories"  :href="category.link" target="_blank">
                    <span class="btn btn-sm btn-secondary m-1">
                        {{ category.name }}
                    </span>
                </a>
            </template>
        </template>

        <template slot="start_at" slot-scope="props">
                    <span :title="props.rowData.start_at.substr(11, 8)">
                        {{ props.rowData.start_at.substr(0, 10) }}
                    </span>
        </template>

        <template slot="end_at" slot-scope="props">
                    <span :title="props.rowData.end_at.substr(11, 8)">
                        {{ props.rowData.end_at.substr(0, 10) }}
                    </span>
        </template>

        <template slot="module_status" slot-scope="props">
            <template v-if="props.rowData.module">
                        <span :class="moduleStatuses[props.rowData.module.status]['color']"
                              :title="moduleStatuses[props.rowData.module.status]['title']">
                            <i :class="['fa', 'fa-lg', moduleStatuses[props.rowData.module.status]['icon']]"></i>
                        </span>
            </template>
        </template>

    </my-list>
</template>

<script>
    export default {
        name: 'seller-banner-service-list',
        components: { },
        data() {
            let self = this;

            return {
                moduleStatuses: {
                    'p': {color: 'text-success', title: 'فعال', icon: 'fa-check-circle'},
                    'u': {color: 'text-danger', title: 'غیر فعال', icon: 'fa-times-circle'},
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
                        name: '__slot:image',
                        title: '',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:position',
                        title: 'موقعیت',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:pages_categories',
                        title: 'صفحات / دسته بندی ها',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '390px',
                    },
                    {
                        name: '__slot:start_at',
                        title: 'تاریخ شروع',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap en',
                        width: '1%',
                    },
                    {
                        name: '__slot:end_at',
                        title: 'تاریخ انقضا',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap en',
                        width: '1%',
                    },
                    {
                        name: '__slot:module_status',
                        title: 'وضعیت',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                ],
                appendParams: {},
                filters: [],
            };
        },
        props: {

        },
        methods: {

        },
        mounted() {
            //indow.B = this;
        }
    }
</script>
