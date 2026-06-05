<template>
    <input
        @input="handleInput"
        type="text"
        v-model="inputValue"
        @blur="isInputActive = false"
        @focus="isInputActive = true"
        :placeholder="placeholder">
</template>

<script>

export default {
    name: "MyInput",
    data() {
        return {
            // value: 0,
            isInputActive: false,
            intValue: 0,
            stop: false,
            rDCharactersCount: 0
        }
    },
    computed: {
        inputValue: {
            get: function () {
                if (this.type === 'number') {
                    if (this.isInputActive) {
                        return this.intValue.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,")
                    } else {
                        return this.intValue.toFixed(0).replace(/(\d)(?=(\d{3})+(?:\.\d+)?$)/g, "$1,") + " " + this.unit
                    }
                } else {
                    if (this.isInputActive) {
                        return this.intValue.toString().replace(this.unit, "")
                    } else {
                        return this.intValue + " " + this.unit
                    }
                }
            },
            set: function (modifiedValue) {
                let newValue;
                if (this.type === 'number') {
                    newValue = parseFloat(modifiedValue.replace(/[^\d\.]/g, ""))
                    if (isNaN(newValue)) {
                        newValue = 0
                    }
                    this.intValue = newValue;
                } else {
                    this.intValue = modifiedValue;
                }
            }
        },
    },
    props: {
        value: {
            type: [String, Number],
        },
        placeholder: {
            type: String,
            default() {
                return '';
            }
        },
        max: {
            type: [Boolean, Number],
            default() {
                return false;
            }
        },
        type: {
            type: String,
            default() {
                return 'number'; //string
            }
        },
        unit: {
            type: String,
            default() {
                return 'string'; //string
            }
        },
    },
    watch: {
        value: function (data) {
            this.intValue = data;
        },
        intValue: function (newVal, oldVal) {
            if (this.max && newVal) {
                if (this.type === 'number') {
                    if (newVal > this.max) {
                        this.intValue = oldVal;
                    }
                } else {
                    let charactersCount = newVal.length;
                    this.rDCharactersCount = this.max - charactersCount;
                    if (this.rDCharactersCount < 0) {
                        this.intValue = oldVal;
                    }
                }
            }
        },
    },
    methods:{
        handleInput(){
            if(!this.stop){
                console.log(this.intValue)
                this.$emit('input',this.intValue);
            }
        }
    },
    created: function () {
        this.intValue = this.value;
    },
    mounted() {

    }
}
</script>

<style lang="scss" scoped>
.link-icon {
    color: #1a73e8;
}

.invalid-feedback {
    font-size: 15px;
    height: 24px;
    margin: 0;
    //position: absolute;

}

.it-close {
    cursor: pointer;
}

.notice {
    font-size: 12px;
}

/*.custom-control-label {*/
/*    font-size: 18px;*/
/*    font-weight: normal;*/
/*    font-stretch: normal;*/
/*    font-style: normal;*/
/*    line-height: normal;*/
/*    letter-spacing: normal;*/
/*    text-align: right;*/
/*    color: #585858;*/
/*}*/

.radio-box {
    border: 0;
    padding-right: 0;
    height: 45px;
    line-height: 45px
}

.description-input-box {
    position: relative;
}

@media (min-width: 1199px) {
    .spacer-left {
        padding-left: 30px;
    }
    .spacer-right {
        padding-right: 30px;
    }
}

.string-box, .input-box {
    min-height: 45px !important;
    height: max-content;
    border-radius: 5px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.string-box {
    background-color: #f8f8f8;
    font-size: 16px;
    font-weight: normal;
    font-stretch: normal;
    font-style: normal;
    line-height: 2.5;
    letter-spacing: -0.48px;
    text-align: right;
    color: #585858;
    border: unset !important;
    padding: 0 15px;
}

.custom-label {
    position: relative;
}

label {
    font-size: 18px;
    font-weight: normal;
    font-stretch: normal;
    font-style: normal;
    line-height: normal;
    letter-spacing: normal;
    text-align: right;
    color: #000;
}

.linked-text {
    list-style-type: none;
    padding: 0;
    margin: 0;
    width: 100%;
    display: flex;
}

/*.icon-external-link {*/
/*    color: #0E0EFF;*/
/*}*/

/*.icon-external-link:hover {*/
/*    cursor: pointer;*/
/*    color: red;*/
/*}*/

.required-icon {
    display: block;
    left: -10px;
    top: -10px;
    position: absolute;
    color: red;
    font-weight: bold;
}


button {
    color: white;
    border-radius: 5px;
    padding: 0 30px;
    margin: auto;
    height: 40px;
    line-height: 10px;
    border: 0;
    transition: all 0.2s ease;
}

/*.custom-control-label, .custom-control-input {*/
/*    cursor: pointer;*/
/*}*/

.description-box {
    position: relative;
}

.description-characters-count {
    position: absolute;
    height: 40px;
    top: 0%;
    bottom: 0%;
    margin-top: auto;
    margin-bottom: auto;
    left: 2px;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 30px;
    font-size: 12px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    line-height: normal;
    letter-spacing: normal;
    color: #585858;
    background-color: white;

}

.pricing-form-box-body {
    padding: 22px 0;
}

.pricing-form-box {
    width: 100%;
    direction: rtl;
    height: max-content;
    padding: 0 10px;
}

.modal > .modal-content > img {
    position: absolute;
    top: 0%;
    bottom: 0%;
    margin: auto;
    left: 0%;
    right: 0%
}

#alert {
    z-index: 50;
    border-radius: 5px;
    display: -webkit-box;
    display: -moz-box;
    display: -ms-flexbox;
    display: -webkit-flex;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: white;
    margin: auto;
    min-height: max-content;
    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
}

/*.select-box {*/
/*    min-height: 45px !important;*/
/*    padding-top: 0;*/
/*    padding-bottom: 0;*/
/*    display: flex;*/
/*    align-items: center;*/
/*    justify-content: space-between;*/

/*    #guaranty {*/
/*        width: 100%;*/
/*    }*/
/*}*/

.it-arrow-left {
    font-size: 15px;
    color: gray;
}
</style>
