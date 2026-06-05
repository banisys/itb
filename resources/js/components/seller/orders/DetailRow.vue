<template>
    <div class="card bg-info detail-row">
        <div class="card-body">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-xl-2 col-4">توضیحات</label>
                        <span class="col-xl-10 col-8">{{ rowData.description }}</span>
                    </div>
                </div>
            </div>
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
    }
</script>
