<template>
    <div class="card bg-white detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">توضیحات ادمین</label>
                        <span class="col-8 en">
                            {{ rowData.admin_note }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'seller-seller-product-detail-row',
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
