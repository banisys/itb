<template>
    <div class="price-input">
        <input
            :disabled="disabled"
            :style="[disabled ? {backgroundColor: '#eeeeee'} : '']"
            class="form-control num-fa"
            type="text"
            v-model="priceValue"
            @blur="isPriceInputActive = false"
            @focus="isPriceInputActive = true"
            @change="onChange"/>
        <div class="price-icon-box form-control d-flex justify-content-center align-items-center">
            <span :title="title"><i :class="iconClass"></i></span>
        </div>
    </div>
</template>

<script>
export default {
    name: "MyMoneyInput",
    data() {
        return {
            price: 0,
            isPriceInputActive: false,
            isMonthInputActive: false,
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
        title: {
            type: String,
            default() {
                return '';
            }
        },
        iconClass: {
            type: String,
            default() {
                return '';
            }
        },
        disabled: {
            type: Boolean,
            default() {
                return false;
            }
        },
    },
    computed: {
        /*
        priceValue: {
            get: function () {
                if (this.isPriceInputActive) {
                    return this.price.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,")
                } else {
                    return this.price.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,") + " تومان "
                }
            },
            set: function (modifiedValue) {
                let newValue = parseFloat(modifiedValue.replace(/[^\d\.]/g, ""))
                if (isNaN(newValue)) {
                    newValue = 0
                }
                this.price = newValue;
            }
        },
        */
        priceValue: {
            get: function () {
                if (this.isPriceInputActive) {
                    if (this.$root.$data.desktop) {
                        return this.price.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,")
                    } else {
                        this.priceInputType = 'number';
                        return this.price;
                    }
                } else {
                    if (!this.$root.$data.desktop) {
                        this.priceInputType = 'text'
                    }
                    return this.price.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,") + " تومان "
                }
            },
            set: function (modifiedValue) {
                let newValue = parseFloat(modifiedValue.replace(/[^\d\.]/g, ""))
                if (isNaN(newValue)) {
                    newValue = 0
                }
                this.price = newValue;
            }
        },
    },


    watch: {
        value(newValue) {
            newValue = parseFloat(newValue.replace(/[^\d\.]/g, ""))
            this.price = newValue;
        }
    },


    methods: {
        onChange() {
            this.$emit('change', this.price);
        }
    },
    created() {
        this.price = Math.floor(this.value);
    }
}
</script>

<style lang="scss" scoped>
.price-input {
    width: 200px;

    input {
        z-index: 2;
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }

    .price-icon-box {
        z-index: 1;
        padding: 0;
        width: 46px;
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
        border-right: unset;

        span {
            font-size: 18px;
        }
    }
}
</style>