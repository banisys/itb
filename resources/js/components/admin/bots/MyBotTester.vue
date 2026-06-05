<template>
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="form-group">
                <input type="url" name="url" id="url" v-model="url"
                       placeholder="URL:"
                       class="form-control en"/>
            </div>
        </div>


        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 mb-2">
            <pre id="tester-result" class="cmd">{{ result }}</pre>
        </div>

        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 text-center">
            <button class="btn btn-primary btn-lg" @click.prevent="start">بررسی</button>
        </div>

        <div v-if="loadingAjax" class="loading-ajax">درحال دریافت اطلاعات...</div>
    </div>
</template>

<script>

    export default {
        data: function () {
            let self = this;

            return {
                loadingAjax: false,
                result: '',

                price_selector: '',
                html_cleanup: 1,
                fake_bot: 0,
                url: '',
            };
        },
        props: {
            'clean-up': {
                type: String,
                default() {
                    return '';
                }
            },
            'fake-bot': {
                type: String,
                default() {
                    return '';
                }
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/bots/read';
            }
        },
        methods: {
            start: function () {
                let self = this;

                self.reload();

                if (!self.url) {
                    self.$swal('خطا!', 'لطفا آدرس URL را برای تست وارد کنید!', 'error');
                    return;
                }
                let data = {
                    url: self.url,
                    selector: $('input[name="selector"]').val(),
                    stock_selector: $('input[name="stock_selector"]').val(),
                    test_mode: true,
                    clean_up: $('input[name="clean_up"]:checked').val(),
                    selector_type: $('input[name="selector_type"]:checked').val(),
                    attr: $('input[name="attr"]').val(),
                    stock_selector_type: $('input[name="stock_selector_type"]:checked').val(),
                    stock_attr: $('input[name="stock_attr"]').val(),
                    fake_bot: $('input[name="fake_bot"]:checked').val(),
                };

                //console.log(data);

                self.loadingAjax = true;
                axios['post'](self.apiUrl, data)
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.result = response.data;
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            self.$root.toastr.error(error.response.data);
                        }
                    });

            },
            reload() {
                let self = this;

                self.price_selector = $(self.selector).val();
                self.html_cleanup = !$(self.cleanUp).prop('checked');
                self.fake_bot = !$(self.fakeBot).prop('checked');
            },
        },
        mounted: function () {
            //window.BB = this;
        }

    }
</script>
