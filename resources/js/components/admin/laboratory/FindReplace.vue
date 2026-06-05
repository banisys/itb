<template>
    <div class="card">
        <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>
        <div class="card-header font-weight-bold">جستجو و جایگزینی یک عبارت در کالاها</div>
        <div class="card-body">
            <div></div>
            <div class="form-row">

                <div class="form-group col-xx-4 col-el-4 col-xl-4 col-lg-4 col-md-12 col-sm-12 col-tm-12 col-12">
                    <!-- find -->
                    <div class="form-group">
                        <label><strong>جستجوی عبارت</strong></label>
                        <div class="input-group">
                            <input type="text" class="form-control" v-model="find" @keydown="test_done = false" />
                        </div>
                    </div>

                    <!-- replace -->
                    <div class="form-group">
                        <label><strong>جایگزینی با عبارت</strong></label>
                        <div class="input-group">
                            <input type="text" class="form-control" v-model="replace" />
                        </div>
                    </div>

                    <!-- ids -->
                    <div class="form-group">
                        <label><strong>ID کالاها</strong> (در هر خط یک ID)</label>
                        <div class="input-group">
                            <textarea class="form-control en" dir="ltr" rows="8" v-model="ids" @keydown="test_done = false"></textarea>
                        </div>
                    </div>
                </div>

                <div class="form-group col-xx-8 col-el-8 col-xl-8 col-lg-8 col-md-12 col-sm-12 col-tm-12 col-12">
                    <label><strong>نتیجه</strong></label>
                    <pre id="tester-result" class="cmd" style="height: 370px; text-align: right" dir="rtl"
                         v-html="result"></pre>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button v-if="$root.can('test', 'FindReplace', user)"
                    class="btn btn-primary" @click.prevent="test" :disabled="$root.loading || !find || test_done">تست
            </button>
            <button v-if="$root.can('run', 'FindReplace', user)"
                    class="btn btn-danger" @click.prevent="run" :disabled="$root.loading || !find || !replace || !test_done">شروع عملیات...
            </button>
        </div>
    </div>
</template>

<script>
export default {
    name: 'admin-laboratory-find-replace',
    components: {},
    data: function () {
        let self = this;

        return {
            find: null,
            replace: null,
            result: null,
            ids: '',
            test_enable: false,
            test_done: false,
        };
    },
    props: {
        user: {
            type: Object,
            required: true
        },
    },
    methods: {
        test() {
            let self = this;
            self.$root.loading = true;

            let ids = self.ids.split('\n');

            axios['post'](self.$root.siteUrl + 'admin/laboratory/find-replace/test', {
                find: self.find,
                ids: ids
            })
                .then((response) => {
                    self.result = response.data.message;
                    self.test_done = true;
                })
                .catch((error) => {
                    self.$root.fireError(error);
                })
                .finally(() => {
                    self.$root.loading = false;
                });
        },
        run() {
            let self = this;

            self.$swal({
                title: 'عبارت ' + self.find + ' با عبارت ' + self.replace + ' جایگزین خواهد شد. ادامه می دهید؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'ادامه می دهم',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.value) {
                    self.$root.loading = true;
                    let ids = self.ids.split('\n');
                    axios['post'](self.$root.siteUrl + 'admin/laboratory/find-replace/run', {
                        find: self.find,
                        replace: self.replace,
                        ids: ids
                    })
                        .then((response) => {
                            self.result = response.data.message;
                            self.test_done = false;
                        })
                        .catch((error) => {
                            self.$root.fireError(error);
                        })
                        .finally(() => {
                            self.$root.loading = false;
                        });
                }
            }).catch(function () {

            });
        },
    },
    mounted() {
        //window.TT = this;
    }
}
</script>

<style scoped>

</style>
