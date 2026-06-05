<template>
    <div>
        Faqs
        <script type="application/ld+json" v-text="$parent.result.faqs"></script>
    </div>
</template>

<script>
export default {
    name: "test-faqs",
    data() {
        return {

        }
    },
}
</script>

<style scoped>

</style>