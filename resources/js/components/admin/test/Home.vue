<template>
    <div>
        <button @click="showModal('')">Show List</button>
        <p v-for="id in 30">.</p>
    </div>
</template>

<script>
    export default {
        name: "admin-test-home",
        methods: {
            showModal(id) {

            }
        }
    }
</script>

<style scoped>

</style>
