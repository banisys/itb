<template>
    <div class="card bg-secondary detail-row">
        <div class="card-body">
            <div class="row">

            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'admin-crm-detail-row',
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
