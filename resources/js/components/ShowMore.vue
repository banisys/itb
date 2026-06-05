<template>
    <span v-if="hasShowMore()" :class="['show-more', cssClass]" @click="showMore">
        <template v-if="expand">
             {{ lessLabel }}
            <i class="it it-arrow-up"></i>
        </template>
        <template v-else>
             {{ moreLabel }}
            <i class="it it-arrow-down"></i>
        </template>
    </span>
</template>

<script>
    export default {
        name: "show-more",
        data: function () {
            let self = this;

            return {
                expand: false,
                collapseHeight: 0,
                initial: false,
                correct: 5,
            };
        },
        props: {
            aria: {
                type: String,
                required: true,
            },
            cssClass: {
                type: String,
                default() {
                    return 'btn text-primary text-sm';
                }
            },
            moreLabel: {
                type: String,
                default() {
                    return 'نمایش بیشتر';
                }
            },
            lessLabel: {
                type: String,
                default() {
                    return 'نمایش کمتر';
                }
            },
        },
        methods: {
            hasShowMore() {
                let aria = $(this.aria);

                return (aria.children()[0].clientHeight) > (aria.height() + this.correct);
            },
            showMore() {
                let aria = $(this.aria);
                let h;

                if (this.expand) {
                    h = this.collapseHeight;
                    this.expand = false;
                } else {
                    this.expand = true;
                    h = aria.children()[0].clientHeight - 1;
                    if (h < this.collapseHeight) {
                        h = this.collapseHeight;
                    }
                }

                this.correct = 0;
                aria.css('height', h + 'px');
            }
        },
        mounted() {
            let aria = $(this.aria);
            this.collapseHeight = aria.height();
            aria.css('height', this.collapseHeight + 'px').css('max-height', 'initial').css('transition', 'height 0.35s ease');
            //this.initial = true;
        }
    }
</script>

<style scoped>

</style>
