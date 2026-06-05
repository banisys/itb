<template>

    <div class="my-modal-container modal-frame" :class="'main-' + modalKey" @click="e => closeModal(e)">
        <div class="my-modal modal-frame" :class="modalKey">
            <div class="my-modal-content modal-frame">
                <template v-if="showType === 'normal'">
                    <slot></slot>
                </template>
                <template v-else-if="showType==='slideDown'">
                    <div class="slide-down-modal modal-frame">
                        <div class="slide-down-modal-content modal-frame row">
                            <slot></slot>
                        </div>
                    </div>
                </template>
                <template v-else>
                    <div class="slide-down-modal loader-modal modal-frame">
                        <div class="slide-down-modal-content row modal-frame">
                            <div class="loader-box">
                                <img width="200" :src="$store.state.siteUrl + 'dist/images/itbazar-loader/logo-loader.png'" alt="loader">
                                <div class="itb-logo">
                                    <div class="itb-loading-wrapper is-loading">
                                        <div class="circle"></div>
                                        <div class="circle"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!--
    <div class="my-modal-container" :class="'main-' + modalKey">
        <div class="my-modal" :class="modalKey">
            <div class="my-modal-content">
                <template v-if="showType === 'normal'">
                    <slot></slot>
                </template>
                <template v-else-if="showType==='slideDown'">
                    <div class="slide-down-modal">
                        <div class="slide-down-modal-content row">
                            <slot></slot>
                        </div>
                    </div>
                </template>
                <template v-else>
                    <div class="slide-down-modal loader-modal">
                        <div class="slide-down-modal-content row">
                            <div class="loader-box">
                                <img width="200" :src="$store.state.siteUrl + 'dist/images/itbazar-loader/logo-loader.png'" alt="loader">
                                <div class="itb-logo">
                                    <div class="itb-loading-wrapper is-loading">
                                        <div class="circle"></div>
                                        <div class="circle"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
    -->
</template>
<script>
export default {
    name: "myModal",
    data() {
        return {
            innerKey: null
        }
    },
    props: {
        open: {
            type: Boolean,
            default() {
                return false
            }
        },
        showType: {
            type: String,
            default() {
                return 'normal'
            }
        },
        modalKey: {
            type: String,
            default() {
                return ''
            }
        },
    },
    watch: {
        open: function (data) {
            if (this.innerKey) {
                this.checkModal(data)
            }
        },
    },
    methods: {
        closeModal(el){
            let hasClass = Array.from(el.target.classList).indexOf('modal-frame') > -1;
            if(hasClass){
                this.$emit('close')
            }
        },
        checkModal(open) {
            let $body = $('body');
            if (open) {
                $('.' + this.innerKey).fadeIn(250);
                $body.addClass('overflow-hidden');
                setTimeout(()=>{
                    $body.addClass('overflow-hidden');
                },200);
                /**************/
                if(this.showType === 'loader'){
                    setTimeout(() => {
                        this.$store.state.sellerPanelLoadingMode = false;
                    }, 1000)
                }
                /**************/
            } else {
                $('.' + this.innerKey).fadeOut(250);
                $body.removeClass('overflow-hidden');
            }
        }
    },
    mounted() {
        if (this.modalKey) {
            this.innerKey = this.modalKey;
            this.checkModal(this.open)
        }
    },
    beforeDestroy() {

    },

}
</script>

<style lang="scss" scoped>
.no-scroll {
    overflow: hidden;
}

.my-modal {
    z-index: 9999;
    position: fixed;
    background-color: rgba(0, 0, 0, .5);
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    display: none;
    overflow: auto;
}

.my-modal-content {
    overflow-x: hidden;
    overflow-y: auto;
    border-radius: 5px;
    right: 0;
    bottom: 0;
    margin: auto;
    display: flex; /* Hidden by default */
    position: fixed; /* Stay in place */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    z-index: 100000000000;
}

@media (max-width: 575px) {
    .my-modal-content {
        top: 0;
        bottom: 0;
        max-width: unset;
        width: 100%;
        height: 100%;
    }
}

.loader-modal {
    z-index: 1000000;
}

//////////////////////////////////////////////normal

/////loading styles
.itb-logo {
    top: 5px;
    width: max-content;
    position: absolute;
    left: 133px;


    .itb-loading-wrapper {
        position: absolute;
        top: 0;

        &.is-loading {
            .circle {
                &:nth-of-type(1) {
                    -webkit-animation: ita-circle 0.8s ease-in infinite;
                    -moz-animation: ita-circle 0.8s ease-in infinite;
                }

                &:nth-of-type(2) {
                    -webkit-animation: ita-circle-2 1s ease-in infinite;
                    -moz-animation: ita-circle-2 1s ease-in infinite;
                }
            }
        }

        > .circle {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background-color: #ce1d24;
            transform-origin: 50%;
            position: absolute;
            top: 10px;
            left: -25px;

            &:nth-of-type(2) {
                top: 10px;
                left: -10px;
            }
        }
    }
}

@keyframes ita-circle {
    0% {
        transform: translateY(2px) scaleY(1) scaleX(1.25);
    }
    25%, 75% {
        transform: translateY(-5px) scaleY(1.2) scaleX(1);
    }
    50% {
        transform: translateY(-10px) scaleY(1) scaleX(1);
    }
    100% {
        transform: translateY(2px) scaleY(0.8) scaleX(0.8);
    }
}

@keyframes ita-circle-2 {
    0% {
        transform: translateY(8px) scaleY(1) scaleX(1.25);
    }
    25%, 75% {
        transform: translateY(-5px) scaleY(1.2) scaleX(1);
    }
    50% {
        transform: translateY(-10px) scaleY(1) scaleX(1);
    }
    100% {
        transform: translateY(8px) scaleY(0.8) scaleX(0.8);
    }
}

/* Add Animation */
@-webkit-keyframes animateTop {
    from {
        top: -300px;
        opacity: 0
    }
    to {
        top: 0;
        opacity: 1
    }
}

@keyframes animateTop {
    from {
        top: -300px;
        opacity: 0
    }
    to {
        top: 0;
        opacity: 1
    }
}

.magnifier {
    position: absolute;
    left: 20px;
}

.loader-box {
    width: max-content;
    margin: auto;
    position: relative;
}

/////loading styles

////slide done styles
.slide-down-modal {
    overflow-x: hidden;
    display: flex; /* Hidden by default */
    position: fixed; /* Stay in place */
    left: 0;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow-y: auto; /* Enable scroll if needed */
    z-index: 100000000000;

    .slide-down-modal-content {
        img {
            //position: absolute;
            //top: 0%;
            //bottom: 0%;
            margin: auto;
            //left: 0%;
            //right: 0%
        }
    }
}

/* Modal Content */
.slide-down-modal-content {
    position: relative;
    background-color: unset !important;;
    margin: auto;
    padding: 0;
    border: unset !important;
    width: 80%;
    box-shadow: unset !important;
    z-index: 500000;
    -webkit-animation-name: animatetop;
    -webkit-animation-duration: 0.4s;
    animation-name: animateTop;
    animation-duration: 0.4s;
}

@media(max-width: 767px) {
    .slide-down-modal-content {
        width: 90%;
    }
}

@media(max-width: 575px) {
    .slide-down-modal-content {
        width: 100%;
    }
}

////slide done styles
</style>