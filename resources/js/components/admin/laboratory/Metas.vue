<template>
    <div class="card">
        <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>
        <div class="card-header font-weight-bold">اصلاح متاها</div>
        <div class="card-body">
            <div class="form-row">
                <!-- ids -->
                <div class="form-group col-xx-2 col-el-2 col-xl-2 col-lg-4 col-md-12 col-sm-12 col-tm-12 col-12">
                    <label><strong>ID کالاها</strong> (در هر خط یک ID)</label>
                    <div class="input-group">
                        <textarea class="form-control en" dir="ltr" rows="8" v-model="ids" @change="test"
                                  @select="test"></textarea>
                    </div>
                </div>

                <!-- field -->
                <div class="form-group col-xx-3 col-el-3 col-xl-3 col-lg-8 col-md-12 col-sm-12 col-tm-12 col-12">
                    <label><strong>فیلد</strong></label>
                    <div class="input-group">
                        <select class="form-control" v-model="field" @change="test">
                            <option value="name">نام فارسی</option>
                            <option value="title">نام انگلیسی</option>
                            <option value="page_title">عنوان مرورگر</option>
                            <option value="meta_keywords">عبارات کلیدی</option>
                            <option value="meta_description">توضیحات متا</option>
                        </select>
                    </div>
                </div>

                <!-- format -->
                <div class="form-group col-xx-7 col-el-7 col-xl-7 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12">
                    <label><strong>فرمت</strong></label>
                    <div>
                        <div>متغیرهای قابل استفاده:</div>
                        <div dir="ltr">{product.name}, {product.title}, {product.page_title}, {product.meta_description},
                            {product.meta_keywords}, {cfield.english_name}</div>
                    </div>
                    <div class="input-group">
                        <textarea class="form-control" rows="8" v-model="format" @change="test"></textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                    <div class="card">
                        <div class="card-header">وضعیت موجود</div>
                        <div class="card-body">
                            {{ existing }}
                        </div>
                    </div>
                </div>
                <div class="col-xx-6 col-el-6 col-xl-6 col-lg-6 col-md-12 col-sm-12 col-tm-12 col-12">
                    <div class="card">
                        <div class="card-header">نتیجه</div>
                        <div class="card-body">
                            {{ result }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button v-if="$root.can('run', 'Metas', user)"
                    class="btn btn-danger" @click.prevent="run" :disabled="$root.loading">شروع عملیات...</button>
        </div>
    </div>
</template>

<script>
export default {
    name: 'admin-laboratory-metas',
    components: {},
    data: function () {
        let self = this;

        return {
            ids: '',
            field: '',
            format: '',
            existing: '',
            result: '',
        };
    },
    props: {
        user: {
            type: Object,
            required: true
        },
    },
    methods: {
        test(e) {
            let self = this;

            let id = self.ids;
            if (e.target.selectionStart && e.target.selectionEnd && e.target.selectionStart !== e.target.selectionEnd) {
                id = self.ids.substring(e.target.selectionStart, e.target.selectionEnd);
            } else {
                id = id.split('\n')[0];
            }

            let field = self.field;
            let format = self.format;

            if (id && id !== '\n' && field && format) {
                axios['post'](self.$root.siteUrl + 'admin/laboratory/metas/test', {
                    id: id,
                    field: field,
                    format: format,
                })
                    .then(function (response) {
                        self.existing = response.data.existing;
                        self.result = response.data.result;
                    })
                    .catch(function (error) {
                        self.$root.fireError(error);
                    });
            }
        },
        run() {
            let self = this;

            self.$swal({
                title: 'امکان بازگشت وجود ندارد. آیا ادامه می دهید؟',
                icon: 'error',
                showCancelButton: true,
                confirmButtonText: 'بله',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.value) {
                    self.$root.loading = true;

                    axios['post'](self.$root.siteUrl + 'admin/laboratory/metas/run', {
                        ids: self.ids,
                        field: self.field,
                        format: self.format,
                    })
                        .then(function (response) {
                            self.$root.toastr.success(response.data.message);
                            self.$root.loading = false;
                        })
                        .catch(function (error) {
                            self.$root.fireError(error);
                        });
                }
            });
        },
    },
    mounted() {
        window.TT = this;
    }
}
</script>

<style scoped>

</style>
