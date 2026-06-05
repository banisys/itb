<template>
    <div class="table-primary p-1 mb-3">
        {{ store.seller.store_name }}
    </div>
</template>

<script>
    export default {
        name: "spa-admin-sellers-info",
        data() {
            return {

            };
        },
        props: {
            store: {
                type: Object,
                required: true
            }
        }
    }
</script>

<style scoped>

</style>
