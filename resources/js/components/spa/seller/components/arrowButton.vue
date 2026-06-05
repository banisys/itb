<template>
    <div class="arrow-down-btn"
         :style="[$root.$data.showVueTableRowData === currentDataId ?  {transform:'rotate(180deg)'} : {}]"
         @click="onClick()">
        <span class="it it-arrow-down-fill"></span>
    </div>
</template>

<script>
export default {
    name: "arrowButton",
    props: {
        currentDataId: {
            type: Number,
            require: true
        }
    },
    methods: {
        onClick() {
            this.$emit('clicked')
        }
    }
}
</script>

<style scoped>
span {
    color: #828282;
}

.arrow-down-btn {
    width: 25px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    margin-left: -5px;
    margin-right: 10px;
    transition: all 0.5s ease;
}
</style>