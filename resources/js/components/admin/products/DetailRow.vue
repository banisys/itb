<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">عنوان محصول</label>
                        <span class="col-8">{{ rowData.title }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">برند</label>
                        <span class="col-8">{{ rowData.brand.name }}</span>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">دسته بندی</label>
                        <span class="col-8">{{ rowData.category.name }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">عنوان صفحه</label>
                        <span class="col-8">{{ rowData.page_title }}</span>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">کلمات کلیدی</label>
                        <span class="col-8">{{ rowData.meta_keywords }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">توضیحات متا</label>
                        <span class="col-8">{{ rowData.meta_description }}</span>
                    </div>
                </div>

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

                    <hr/>

                </div>


                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">ایجاد شده توسط</label>
                        <span class="col-8">
                            {{ rowData.creator.name }}

                            <i class="fa fa-calendar text-warning"></i>
                            <span dir="ltr" class="text-warning">
                                {{ rowData.created_at }}
                            </span>
                        </span>

                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">آخرین ویرایش توسط</label>
                        <span class="col-8">
                            {{ rowData.updater.name }}

                            <i class="fa fa-calendar text-warning"></i>
                            <span dir="ltr" class="text-warning">
                                {{ rowData.updated_at }}
                            </span>
                        </span>
                    </div>
                </div>

            </div>

            <button v-if="$root.can('_list', 'UserAction')" class="find-useractions btn btn-sm btn-dark" @click="findUserActions(rowData.id)">
                <i class="fa fa-search-plus"></i>
            </button>
        </div>
    </div>
</template>

<script>
    export default {
        props: {
            rowData: {
                type: Object,
                required: true
            },
            rowIndex: {
                type: Number
            }
        },
        methods: {
            findUserActions: function (id) {
                this.$root.findUserActions(id, 'product');
            },
        },
    }
</script>
