<template>
    <form id="form-pasargad-payment" Method="post" Action="https://pep.shaparak.ir/gateway.aspx">
        <input v-for="(value, index) in formData" type="hidden"  :name="index" :value="value" />
        <!--<input type="submit" name="submit" value="Checkout" />-->
    </form>
</template>

<script>
    export default {
        name: "my-pasargad-thank-you-page",
        components: {},
        data () {
            let self = this;

            return {

            };
        },
        props: {
            'form-data': {
                type: Object,
                required: true,
            },
        },
        methods: {

        },
        mounted () {
            jQuery('#form-pasargad-payment').submit();
        }
    }
</script>

<style scoped>

</style>