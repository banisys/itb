<template>
    <div>
        <my-money-input class="form-control" :value="rowData.amount.toString()" @change="onChange"></my-money-input>
        {{ rowData.amount }}
    </div>

</template>

<script>
    import MyMoneyInput from '../../MyMoneyInput';

    export default {
        name: "amount-field",
        components: {MyMoneyInput},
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
            onChange(e) {
                this.rowData.amount = e.target.value;
            }
        },
    }
</script>

<style scoped>

</style>
