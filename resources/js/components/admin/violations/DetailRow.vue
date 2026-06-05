<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-2">توضیحات:</label>
                        <span class="col-10">{{ rowData.comment }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    //
    export default {
        name: 'violation-detail-row',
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
