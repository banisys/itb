<template>
    <div class="card bg-info detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">سلکتور نام</label>
                        <span class="col-8 en">
                            {{ rowData.name_selector }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">سلکتور عنوان</label>
                        <span class="col-8 en">
                            {{ rowData.title_selector }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">سلکتور تصویر</label>
                        <span class="col-8 en">
                            {{ rowData.image_selector }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">سلکتور توضیحات</label>
                        <span class="col-8 en">
                            {{ rowData.description_selector }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">سلکتور فیلدهای سفارشی</label>
                        <span class="col-8 en">
                            {{ rowData.cfield_selector }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'product-bot-reader-detail-row',
        props: {
            'row-data': {
                type: Object,
                required: true
            },
            'row-index': {
                type: Number
            }
        },
    }
</script>
