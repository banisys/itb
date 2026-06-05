<template>
    <div class="alert-box">
        <div class="alert-icon-box">
            <!------success------>
            <div v-if="messageType==='success'"  class="swal-container">
                <div style="display: flex;" class="swal2-icon swal2-success swal2-animate-success-icon">
                    <div class="swal2-success-circular-line-left"></div>
                    <span class="swal2-success-line-tip"></span>
                    <span class="swal2-success-line-long"></span>
                    <div class="swal2-success-ring"></div>
                    <div class="swal2-success-fix"></div>
                    <div class="swal2-success-circular-line-right"></div>
                </div>
            </div>
            <!------danger------>
            <div v-else-if="messageType==='danger'" class="swal-container">
                <div  style="display: flex;"  class="swal2-icon swal2-error swal2-animate-error-icon">
                <span class="swal2-x-mark">
                    <span class="swal2-x-mark-line-left"></span>
                    <span class="swal2-x-mark-line-right"></span>
                </span>
                </div>
            </div>
            <!------warning------>
            <i v-else class="it it-warning"></i>
        </div>
        <div class="alert-txt-box" :style="{textAlign:messageAlign}">
            <template v-if="!messages.length">
                <span v-html="message"></span>
            </template>
            <template v-else>
                <template v-for="(item,index) in messages">
                    <template v-if="messageKey">
                        <span v-html="item[messageKey]"></span>
                    </template>
                    <template v-else>
                        <span v-html="item['messageKey']"></span>
                    </template>
                </template>
            </template>
        </div>
        <div class="alert-btn-box">
            <div v-if="showConfirm" v-wave type="button" class="btn blue-btn"
                 @click="$emit('confirmed')"
            >
                {{ confirmBtnTxt }}
            </div>
            <div v-if="showCancel" v-wave type="button" class="btn gray-btn"
                 @click="$emit('canceled')">
                {{ cancelBtnTxt }}
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "messageBox",
    props: {
        'messageKey': {
            type: [String, Boolean],
            default() {
                return false
            }
        },
        'messages': {
            type: Array,
            default() {
                return []
            }
        },

        'messageType': {
            type: String,
            default() {
                return 'success'
            }
        },
        'message': {
            type: String,
            default() {
                return ''
            }
        },

        'showConfirm': {
            type: Boolean,
            default() {
                return true
            }
        },
        'showCancel': {
            type: Boolean,
            default() {
                return false
            }
        },
        'confirmBtnTxt': {
            type: String,
            default() {
                return 'تایید'
            }
        },
        'cancelBtnTxt': {
            type: String,
            default() {
                return 'انصراف'
            }
        },
        'messageAlign': {
            type: String,
            default() {
                return 'center'
            }
        },
    },
}
</script>

<style lang="scss" scoped>
.swal-container{
    transform: scale(0.3);
}
.alert-box {
    padding: 0;
    flex-direction: column;
    display: flex;
    justify-content: space-between;
    min-width: 320px;
    max-width: 360px;
    border-radius: 5px;
    background-color: #f6f6f6;
    min-height: 225px;
    margin: auto;
    color: #ff8000;
    width: max-content;
    .alert-icon-box {
        height: 100px;
        font-size: 50px;
        min-height: 50px;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 15px;
        left: 50px;
    }

    .alert-txt-box {
        font-size: 18px;
        text-align: center;
        font-weight: 500;
        font-stretch: normal;
        font-style: normal;
        line-height: 1.65;
        letter-spacing: normal;
        color: #585858;
        padding: 0 35px 0 35px;
    }

    .alert-btn-box {
        min-height: 70px;
        display: flex;
        justify-content: space-around;
        align-items: center;
        padding: 0 20px;
        .btn {
            font-size: 16px;
            font-weight: normal;
            font-stretch: normal;
            font-style: normal;
            letter-spacing: normal;
            text-align: center;
            color: #fff;
            min-width: 110px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    }
}
</style>