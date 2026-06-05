<template>
    <div class="check-box-container">
        <label class="check-box-label"
               :class="[ checkKey,$options._componentTag, { checked: checked, disabled: $attrs.disabled === true }]">
            <input type="checkbox" v-bind="$attrs" :checked="checked" :value="value" @change="update">
            <span><slot></slot></span>
        </label>
    </div>
</template>

<script>
export default {
    name: "my-single-scroll-check",
    inheritAttrs: false,
    model: {
        prop: 'model',
        event: 'change'
    },
    props: {
        value: {default: null},
        model: {default: false},
        trueValue: {default: true},
        falseValue: {default: false},
        checkKey: {
            type: String,
            default() {
                return 'check-box-label';
            }
        },
    },
    computed: {
        checked: {
            get: function () {
                return this.value;
                //(this.model instanceof Array) ? this.model.includes(this.value) : this.model === this.trueValue
            },
            set: function (val) {
                return val;
            }
        }
    },
    methods: {
        update(e) {
            let checked = e.target.checked;
            if (this.model instanceof Array) {
                let value = [this.model];
                (checked) ? value.push(this.value) : value.splice(value.indexOf(this.value), 1);
                this.$emit('change', value);
            } else {
                this.$emit('change', checked ? this.trueValue : this.falseValue);
            }
        }
    },
    mounted() {
        this.checked = this.value;
    }
}
</script>

<style lang="scss" scoped>
.check-box-container {
    height: max-content;
    padding: 0;
    margin: 0;
    border-radius: 15px;
    overflow: hidden;
    //background: whitesmoke;
    //transform: scale(0.8);
    .my-single-scroll-check {
        margin: 0;
        cursor: pointer;
        position: relative;
        display: block;
        overflow: hidden;
        width: 40px;
        height: 20px;
        border-radius: 15px;
        background: #ccc;
        transform: rotate(180deg);

        input {
            display: none;
        }

        span {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgb(206, 29, 36) !important;
            border-radius: inherit;

            &:after {
                content: '';
                position: absolute;
                display: block;
                top: 2px;
                right: 2px;
                width: calc(50% - 4px);
                height: calc(100% - 4px);
                background: whitesmoke;
                border-radius: 50%;
            }
        }

        //  animation
        //  unchecked
        span {
            transition: transform 200ms;
            transform: translate3d(-50%, 0, 0);
        }

        //  checked
        &.checked span {
            transform: none;
        }

        //  disabled
        &.disabled {
            pointer-events: none;
            opacity: 0.75;
            filter: grayscale(100%);
        }
    }
}
</style>
