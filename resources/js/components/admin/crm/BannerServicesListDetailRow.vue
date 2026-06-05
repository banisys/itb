<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center">
                    <table class="table table-bordered table-sm text-white">
                        <tr>
                            <th class="text-white">موقعیت</th>
                            <th class="text-white">صفحه</th>
                            <th></th>
                        </tr>
                        <tr v-for="module in rowData.modules">
                            <td class="text-white">{{ module.moduleposition.code }} - ({{ module.moduleposition.label }})</td>
                            <td class="text-white">
                                <span v-for="page in module.pages" class="btn btn-sm btn-info m-1">
                                    {{ page.name }}
                                </span>
                                <a v-for="category in module.categories"  :href="category.link" target="_blank">
                                    <span class="btn btn-sm btn-secondary m-1">
                                        {{ category.name }}
                                    </span>
                                </a>
                            </td>
                            <td>
                                <img v-if="module.images && module.images[0]" :src="module.images[0].url['original']" />
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'admin-crm-banner-services-list-detail-row',
        props: {
            rowData: {
                type: Object,
                required: true
            },
            rowIndex: {
                type: Number
            }
        },
    }
</script>
