<template>
    <div>
        <div v-if="!message" class="input-group">
            <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>
            <input :disabled="loading || !!email" v-model="item.email" type="email" class="form-control" placeholder="آدرس ایمیل خود را وارد کنید"/>
            <div class="input-group-append">
                <button :disabled="loading" class="btn btn-danger" @click.prevent="store" @keyup.enter="store">عضویت</button>
            </div>
        </div>
        <div v-else :class="['alert', 'alert-' + status]" v-html="message"></div>
    </div>
</template>

<script>
    export default {
        name: 'news-letter-form',
        data() {
            return {
                loading: false,
                message: '',
                status: '',
                item: {
                    email: ''
                }
            };
        },
        props: {
            email: {
                type: String,
                default() {
                    return '';
                }
            }
        },
        watch: {
            message() {
                let self = this;

                if (self.message && self.status === 'danger') {
                    window.setTimeout(function () {
                        self.message = '';
                        self.status = '';
                    }, 2000);
                }
            }
        },
        methods: {
            fireError(error) {
                let self = this;
                let msg;

                self.loading = false;
                self.status = 'danger';
                if (error.response) {
                    if (error.response.data && error.response.data.message) {
                        let msg = error.response.data.message;

                        if (error.response.data.errors) {
                            msg = '';
                            for (let attr in error.response.data.errors) {
                                if (error.response.data.errors.hasOwnProperty(attr)) {
                                    error.response.data.errors[attr].forEach(function (txt) {
                                        msg = msg + ' ' + txt;
                                    });
                                }
                            }
                        }

                        self.message = msg;
                    } else {
                        self.message = error.response.statusText;
                    }
                }
            },
            store() {
                let self = this;

                self.loading = true;
                axios.post(self.$root.siteUrl + 'news-letter', self.item)
                    .then((response) => {
                        self.loading = false;
                        self.status = 'success';
                        self.message = response.data.message;
                    })
                    .catch((error) => {
                        self.fireError(error);
                    });
            },
        },
        mounted() {
            this.item.email = this.email;
        }
    }
</script>
