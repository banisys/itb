<template>
    <div class="modal fade" :id="id" tabindex="-1" role="dialog" :aria-labelledby="id + 'Label'"
         aria-hidden="true">
        <div class="modal-dialog modal modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" :id="id + 'Label'">
                        <span v-if="price">ویرایش قیمت
                            {{ price.product.name }}
                        </span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div v-if="price">
                        <div class="form-group">
                            <label :for="id + 'amount'"><strong>قیمت (تومان) <span class="text-danger">*</span></strong></label>
                            <my-money-input-new class="form-control" v-model="amount" :id="id + 'amount'"></my-money-input-new>
                        </div>

                        <div :class="['form-group', 'alert', statuses[published ? 1: 0]['color']]">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" :id="id + 'status'" v-model="published" class="custom-control-input">
                                <label :for="id + 'status'" class="custom-control-label">قیمت منتشر شود؟
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" @click.prevent="close">انصراف</button>
                    <button class="btn btn-primary" @click.prevent="save">ذخیره
                        <i class="fa fa-save"></i>
                    </button>
                </div>
            </div>
        </div>

        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
    </div>
</template>

<script>
    import MyMoneyInputNew from "../../MyMoneyInputNew";

    export default {
        name: 'seller-prices-edit',
        components: {MyMoneyInputNew},
        data: function () {
            let self = this;

            return {
                loadingAjax: false,
                amount: '',
                //description: '',
                published: false,
                statuses: {'0': {color: 'alert-danger'}, '1': {color: 'alert-success'}},
            };
        },
        props: {
            'id': {
                type: String,
                default() {
                    return '';
                }
            },
            'price': {
                type: Object,
                default() {
                    return null;
                }
            }
        },
        watch: {
            price(val) {
                if (!val) {
                    this.reset();
                } else {
                    //this.description = val.description;
                    this.published = val.status === 'p';

                    Vue.nextTick(() => this.amount = val.amount);
                }
            },
        },
        methods: {
            reset() {
                this.amount = '';
                //this.description = '';
                this.published = false;
            },
            close() {
                $('#' + this.id).modal('hide');
            },
            save() {
                let self = this;

                let data = {
                    amount: self.amount,
                    //description: self.description,
                    status: self.published ? 'p' : 'u',
                };

                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'seller/prices/' + self.price.id, data)
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.close();

                        self.$root.toastr.success(response.data.message);
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        self.$root.toastr.error(error.response.data.message);
                    });
            },
        },
        mounted() {
            //window.EDT = this;
            this.reset();
        }
    }
</script>
