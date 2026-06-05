<template>
    <input type="text" v-model="price" :name="name" :id="id" @change="onChange" />
</template>

<script>
    export default {
        name: "MyMoneyInput",
        data() {
            return {
                price: 0
            };
        },
        props: {
            'name': {
                type: String,
                default() {
                    return '';
                }
            },
            'id': {
                type: String,
                default() {
                    return '';
                }
            },
            'value': {
                type: String,
                default() {
                    return '0';
                }
            },
        },
        watch: {
            price(newValue) {
                const result = newValue.replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                Vue.nextTick(() => this.price = result);
            },
            value(newValue) {
                this.price = newValue;
            }
        },
        methods: {
            onChange(e) {
                this.$emit('change', e);
            }
        },
        created() {
            this.price = this.value;
        }
    }
</script>

<style scoped>

</style>