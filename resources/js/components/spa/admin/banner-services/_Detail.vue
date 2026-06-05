<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center">
                    <table class="table table-bordered table-sm text-white" v-if="rowData.modules.length">
                        <tr>
                            <th width="1%" class="text-white nowrap">ردیف</th>
                            <th class="text-white nowrap" width="1%">موقعیت</th>
                            <th class="text-white">صفحه / کتگوری / لیست قیمت</th>
                            <th class="text-white">تصویر</th>
                        </tr>
                        <tr v-for="(module, i) in rowData.modules">
                            <td>{{ i + 1 }}</td>
                            <td class="text-white nowrap">{{ module.moduleposition.code }} - ({{ module.moduleposition.label }})</td>
                            <td class="text-white">
                                <span v-for="page in module.pages" class="btn btn-sm m-1 text-white">
                                    {{ page.name }}
                                </span>
                                <a v-for="category in module.categories"  :href="category.link" target="_blank">
                                    <span class="btn btn-sm btn-secondary m-1">
                                        {{ category.name }}
                                    </span>
                                </a>
                                <a v-for="category1 in module.categories1"  :href="category1.price_list_link" target="_blank">
                                      <span class="btn btn-sm btn-secondary m-1">
                                          لیست قیمت {{ category1.name }}
                                      </span>
                                </a>
                            </td>
                            <td>
                                <img v-if="module.image.id" :src="module.image.url['original']" />
                                <span v-else>بدون تصویر</span>
                            </td>
                        </tr>
                    </table>
                    <span v-else>
                        <div class="alert alert-warning text-left">بدون بنر</div>
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'spa-admin-banner-services-detail',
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
