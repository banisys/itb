<template>
    <div class="d-inline-block">
        <div class="custom-radio-box" @click="thisValue()">
            <span>{{label}}</span>
            <div class="custom-radio-btn">
                <div v-if="value === this.default">

                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "customRadio",
    data () {
        return {
            content: this.value
        }
    },
    props:['label','value','default'],
    methods:{
        thisValue: function (){
            this.content = this.default;
            this.$emit('input',this.content)
        }
    }
}
</script>

<style lang="scss" scoped>
.custom-radio-box{
    -webkit-touch-callout: none; /* iOS Safari */
    -webkit-user-select: none; /* Safari */
    -khtml-user-select: none; /* Konqueror HTML */
    -moz-user-select: none; /* Old versions of Firefox */
    -ms-user-select: none; /* Internet Explorer/Edge */
    user-select: none; /* Non-prefixed version, currently   supported by Chrome, Opera and Firefox */
    cursor: pointer;
    width: max-content;
    display: flex;
    justify-content: center;
    align-items: center;
    span{
        font-size: 18px;
        font-weight: normal;
        font-stretch: normal;
        font-style: normal;
        line-height: 1.67;
        letter-spacing: normal;
        text-align: right;
        color: #585858;
        margin-left: 10px;
    }
    .custom-radio-btn {
        width: 23px;
        height: 23px;
        border: solid 1px #707070;
        background-color: #fff;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        div {
            width: 15px;
            height: 15px;
            background-color: #1a73e8;
            border-radius: 50%
        }
    };
}

</style>