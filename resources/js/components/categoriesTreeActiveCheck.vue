<template>
    <span></span>
</template>

<script>
    export default {
        data: function () {
            return {};
        },
        props: {
            'category-id': Number,
        },
        mounted: function () {
            $('#category-' + this.categoryId).collapse('show');
        }
    }
</script>
