<template>
    <div class="card bg-dark detail-row" :id="'form-' + rowData.id">
        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>

        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <div class="form-group row">
                        <label :for="'question-' + rowData.id" class="col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12 col-form-label">
                            <b>پرسش<span class="text-danger"> *</span></b>
                        </label>
                        <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
                            <input :id="'question-' + rowData.id" type="text" class="form-control" v-model="question"/>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-group row">
                        <label :for="'answer-' + rowData.id" class="col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12 col-form-label">
                            <b>پاسخ<span class="text-danger"> *</span></b>
                        </label>
                        <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
                            <textarea class="form-control" v-model="answer"></textarea>
                        </div>
                    </div>
                </div>


                <div class="col-12">
                    <div class="form-group row">
                        <label class="col-xl-2 col-lg-2 col-md-12 col-sm-12 col-12 col-form-label">
                        </label>
                        <div class="col-xl-10 col-lg-10 col-md-12 col-sm-12 col-12">
                            <button class="btn btn-success" @click.prevent="createOrUpdate">ذخیره</button>
                            <button class="btn btn-danger" @click.prevent="cancel">انصراف</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'admin-product-faq-detail-row',
        data() {
            return {
                loadingAjax: false,
                question: '',
                answer: '',
            };
        },
        props: {
            'row-data': {
                type: Object,
                required: true
            },
            'row-index': {
                type: Number
            }
        },
        methods: {
            cancel() {
                let self = this;

                let vuetable = faqslist.$children[0].$refs.vuetable;
                if (vuetable) {
                    vuetable.toggleDetailRow(self.rowData.id);
                }
                this.$parent.tableData.pop()
            },
            createOrUpdate() {
                let self = this;
                if (self.question === undefined || self.answer === undefined) {
                  self.$root.toastr.error('لطفا مقادیر پرسش و پاسخ را وارد کنید.')
                  return
                }

                self.loadingAjax = true;
                  axios['put'](faqslist.apiUrl + '/' + self.rowData.id, {
                    question: self.question,
                    answer: self.answer,
                    product_id: window.productId
                  }).then(function (response) {
                        self.loadingAjax = false;

                        let vuetable = faqslist.$children[0].$refs.vuetable;
                        if (vuetable) {
                            vuetable.toggleDetailRow(self.rowData.id);
                        }

                        faqslist.refresh();
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            if (error.response.data && error.response.data.message) {
                                self.$root.toastr.error(error.response.data.message);
                            } else {
                                self.$root.toastr.error(error.response.statusText);
                            }
                        }
                    });
            },
        },
        mounted() {
            let self = this;

            self.question = self.rowData.question;
            self.answer = self.rowData.answer;
        }
    }
</script>
