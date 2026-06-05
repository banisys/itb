<template>
    <div class="custom-actions">
        <button class="btn btn-sm btn-primary" @click="itemAction('view-item', rowData, rowIndex)"><i
                class="fa fa-eye"></i></button>
        <button class="btn btn-sm btn-primary" @click="itemAction('edit-item', rowData, rowIndex)"><i
                class="fa fa-pencil"></i></button>
        <button class="btn btn-sm btn-danger" @click="itemAction('delete-item', rowData, rowIndex)"><i
                class="fa fa-trash"></i></button>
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
            itemAction(action, data, index) {
                console.log('custom-actions: ' + action, data.name, index)
            }
        },
        mounted: function () {
            console.log(this.$refs);
        }
    }
</script>

<style>

</style>