<template>
    <div class="input-group">
        <input type="text"
               :disabled="disabled == 1"
               v-model="product_id"
               class="form-control"
               placeholder="شناسه کالا"
               @keydown.enter.prevent="findProduct"
               :title="title"
               data-toggle="tooltip"
               :id="id"/>
        <div class="input-group-prepend">
            <template v-if="product_name">
                <input type="hidden" :name="name" v-model="product_id">
                <button v-if="button" :class="['btn', 'text-truncate', color]" type="button" @click="onAction" style="max-width:230px;"
                        :title="product_name">
                    {{ pre }}
                    "{{ product_name }}"
                </button>
                <div v-else class="form-control bg-info text-white">
                    {{ pre }}
                    "{{ product_name }}"
                </div>
            </template>

        </div>
    </div>
</template>

<script>
    export default {
        name: 'product-by-id-input',
        data: function () {
            return {
                product_id: '',
                product_name: '',
            };
        },
        props: {
            'name': {
                type: String,
                default() {
                    return 'product-id-input-value';
                }
            },
            'id': {
                type: String,
                default() {
                    return 'product-id-input-value';
                }
            },
            'product': {
                type: Object,
                default() {
                    return null;
                }
            },
            'title': {
                type: String,
                default() {
                    return 'شناسه کالا را وارد و اینتر کنید.';
                }
            },
            'disabled': {
                type: Number,
                default() {
                    return 0;
                }
            },
            'pre': {
                type: String,
                default() {
                    return '';
                }
            },
            'button': {
                type: Boolean,
                default() {
                    return false;
                }
            },
            'color': {
                type: String,
                default() {
                    return 'btn-success';
                }
            }
        },
        methods: {
            findProduct(e) {
                let self = this;

                self.loadingAjax = true;
                axios['get'](self.apiUrl + '/' + self.product_id + '/name')
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.product_id = response.data.id;
                        self.product_name = response.data.name;
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        self.product_id = '';
                        self.product_name = '';

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
            onAction(e) {
                this.$emit('action', e, {id: this.product_id, name: this.product_name});
            }
        },
        computed: {
            apiUrl() {
                return this.$root.siteUrl + 'admin/products';
            },
        },
        mounted() {
            //window.AAA = this;
        },
    }
</script>
