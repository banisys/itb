<template>
    <div :class="['stars', (cssClass ? cssClass : '')]">
        <div v-if="$root.loading" class="loading-ajax">در حال ارسال اطلاعات...</div>

        <div :title="'امتیاز ' + (Math.round(val * 10) / 10) + ' ستاره از 5 ستاره' + (total ? ' از تعداد ' + total + ' رای' : '')">
            <template v-for="i in [1, 2, 3, 4, 5]">
                <template v-if="val > i">
                    <i class="it it-rate star" @click="onClick(i)" @mouseover="onMouseOver(i)" @mouseout="onMouseOut"></i>
                </template>
                <template v-else>
                    <i class="it it-rate-o star-h star" @click="onClick(i)" @mouseover="onMouseOver(i)" @mouseout="onMouseOut">
                        <template v-if="val > (i - 1)">
                            <i class="it it-rate star star-c" :style="'width: ' + ((val - (i - 1)) * 100)  + '%;'"></i>
                        </template>
                    </i>
                </template>
            </template>
        </div>
    </div>
</template>

<script>
    export default {
        name: "my-object-score",
        data() {
            let self = this;

            return {
                val: Number,
                click: false,
                mouse_out: false,
            };
        },
        props: {
            cssClass: {
                type: String,
                default() {
                    return '';
                },
            },
            object: {
                type: Object,
                required: true,
            },
            apiUrl: {
                type: String,
                required: true,
            },
            total: {
                type: Number,
                required: true
            },
            value: {
                type: Number,
                required: true
            }
        },
        methods: {
            onMouseOver(i) {
                if (this.click === true) {
                    return false;
                }

                this.mouse_out = false;

                this.val = i;
            },
            onMouseOut() {
                if (this.click === true) {
                    return false;
                }

                this.mouse_out = true;

                let self = this;
                window.setTimeout(function () {
                    if (self.mouse_out === true) {
                        self.val = self.value;
                    }
                }, 1000);
            },
            onClick(i) {
                if (this.click === true) {
                    return false;
                }

                this.click = true;

                let self = this;
                // Request//
                self.$root.loading = true;
                axios['post'](self.apiUrl, {score: i})
                    .then(function (response) {
                        self.$root.loading = false;


                        //self.$swal(response.data.message, '', 'success');
                        self.$root.toastr.success(response.data.message);

                        // window.setTimeout(function () {
                        //     window.location = window.location;
                        // }, 0);
                    })
                    .catch(function (error) {
                        self.$root.fireError(error);
                    });
            },
        },
        mounted() {
            let self = this;
            this.val = this.value;
            window.G = this;
        }
    }
</script>

<style scoped>

</style>
