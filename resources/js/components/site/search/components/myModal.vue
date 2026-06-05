<template>
    <div>
        <div class="my-modal">
            <div class="my-modal-content">
                <slot></slot>
            </div>
        </div>
    </div>

</template>

<script>
export default {
    name: "myModal",
    data() {
        return {}
    },
    props: {
        open: {},
    },
    watch: {
        open: function (status) {
            let $body = $('body');
            if (status) {
                $('.my-modal').fadeIn(250);
                $body.addClass('overflow-hidden');
            } else {
                $('.my-modal').fadeOut(250);
                $body.removeClass('overflow-hidden');
            }
        },
    },
    methods: {},
    mounted() {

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
    z-index: 10000;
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
    position: absolute;
    background-color: white;
    border-radius: 5px;
    width: 80%;
    left: 0;
    right: 0;
    margin: auto;
    top: 30px;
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

</style>