<template>
    <div dir="ltr" :class="['char-counter', color]">
        {{ remain }}
    </div>
</template>

<script>
    export default {
        name: "my-char-counter",
        data() {
            return {
                element: null,
                value: '',
            };
        },
        props: {
            'el': {
                type: String,
                required: true,
            },
            'count': {
                type: Number,
                required: true,
            }
        },
        computed: {
            remain() {
                let self = this;
                return self.count - self.value.length;
            },
            color() {
                if (this.remain < 0) {
                    return 'btn-danger';
                } else {
                    return 'btn-warning';
                }
            }
        },
        methods: {
            countChars() {
                this.value = this.element.value;
            },
        },
        mounted() {
            let self = this;

            self.element = $(self.el)[0];
            self.value = self.element.value;

            $(self.el).keyup(function () {
                self.countChars();
            });

            $(self.el).css('border-top-left-radius', '0');
        }
    }
</script>

<style scoped>

</style>