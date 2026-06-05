<template>
    <input type="text" :name="name" :id="id" v-bind:value="newValue" v-on:input="$emit('input', $event.target.value)"
           @change="onChange" />
</template>

<script>
    export default {
        name: "my-money-input-new",
        data () {
            return {
                newValue: '',
            };
        },
        props: {
            'name': {
                type: String,
                default () {
                    return '';
                }
            },
            'id': {
                type: String,
                default () {
                    return '';
                }
            },
            'value': {
                default () {
                    return '';
                }
            },
        },
        watch: {
            value (val) {
                val = val.toString();

                const result = val.replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                Vue.nextTick(() => this.newValue = result);
            }
        },
        methods: {
            onChange (e) {
                this.$emit('change', e);
            }
        },
    }
</script>

<style scoped>

</style>