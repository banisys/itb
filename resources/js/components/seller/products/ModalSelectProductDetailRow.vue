<template>
    <div class="card bg-light detail-row">
        <div class="card-body">
            <div class="row">

            </div>
        </div>
    </div>
</template>

<script>
    export default {
        data: function () {
            return {

            };
        },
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
