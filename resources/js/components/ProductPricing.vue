<template>
    <button v-if="$root.lazy1_loaded" class="btn" title="قیمت گذاری" @click.prevent="editPrice">
        <i class="it it-pencil"></i>
    </button>
</template>

<script>
export default {
    name: "product-pricing",
    components: {},
    data() {
        let self = this;
        return {};
    },
    props: {
        product: {
            type: Object,
            required: true
        },
    },
    methods: {
        editPrice() {
            let self = this;
            if (!self.$root.price) {
                localStorage.setItem('requestedQ', self.product.name);
                window.open(self.$root.siteUrl + 'seller/pricing');
            } else {
                let btnSave = '<button class="btn btn-primary btn-lg" id="save"><i class="fa fa-save"></i> ذخیره</button>';
                let btnRemove = '<button class="btn btn-danger btn-lg mr-1" id="remove"><i class="fa fa-trash"></i> حذف</button>';
                let btnCancel = '<button class="btn btn-secondary btn-lg mr-1" id="cancel">انصراف</button>';

                self.$swal({
                    title: 'قیمت گذاری کالا',
                    text: 'قیمت را به تومان وارد کنید.',
                    input: 'number',
                    inputValue: self.$root.price.value,
                    showConfirmButton: false,
                    footer: btnSave + btnRemove + btnCancel,
                  didOpen: () => {
                        const content = self.$swal.getFooter();
                        const $ = content.querySelector.bind(content);

                        const save = $('#save');
                        const remove = $('#remove');
                        const cancel = $('#cancel');

                        save.addEventListener('click', (e) => {
                            let items = [{
                                id: self.$root.price.id,
                                amount: self.$swal.getInput().value,
                                productId: self.product.id
                            }];

                            self.$root.loading = true;
                            axios['post'](self.$root.siteUrl + 'seller/prices/b-update', {items: items})
                                .then(function (response) {
                                    self.$root.loading = false;
                                    self.$root.toastr.success(response.data.success);
                                    self.$root.toastr.success('تا دقایقی دیگر قیمت پیشنهادی شما منتشر خواهد شد. بازه زمانی بین هر بار بروزرسانی قیمت 15 دقیقه است.');
                                    self.$swal.close();
                                    window.setTimeout(function () {
                                        window.location = window.location;
                                    }, 3000);
                                })
                                .catch(function (error) {
                                    if (error.response) {
                                        if (error.response.data && error.response.data.message) {
                                            self.$root.toastr.error(error.response.data.message);
                                        } else {
                                            self.$root.toastr.error(error.response.statusText);
                                        }
                                    }
                                });
                        });


                        remove.addEventListener('click', () => {

                            self.$root.loading = true;
                            axios['delete'](self.$root.siteUrl + 'seller/prices/' + self.$root.price.id)
                                .then(function (response) {
                                    self.$root.loading = false;
                                    //self.$root.toastr.success(response.data.success);
                                    self.$root.toastr.success('تا دقایقی دیگر قیمت پیشنهادی شما حذف خواهد شد.');
                                    self.$swal.close();
                                    window.setTimeout(function () {
                                        window.location = window.location;
                                    }, 3000);
                                })
                                .catch(function (error) {
                                    if (error.response) {
                                        if (error.response.data && error.response.data.message) {
                                            self.$root.toastr.error(error.response.data.message);
                                        } else {
                                            self.$root.toastr.error(error.response.statusText);
                                        }
                                    }
                                });
                        });

                        cancel.addEventListener('click', () => {
                            self.$swal.close();
                        });
                    },
                });
            }
        },
    }
}
</script>
