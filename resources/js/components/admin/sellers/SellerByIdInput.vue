<template>
    <div class="input-group">
        <input type="text"
               :disabled="disabled == 1"
               v-model="seller_id"
               class="form-control"
               :placeholder="placeholder"
               @keypress.enter.prevent=""
               @keydown.enter.prevent="findSeller"
               :title="title"
               data-toggle="tooltip"
               :id="id"/>
        <div class="input-group-prepend">
            <template v-if="store_name">
                <input type="hidden" :name="name" v-model="seller_id">
                <button v-if="button" :class="['btn', 'text-truncate', color]" type="button" @click="onAction" style="max-width:230px;"
                        :title="store_name">
                    {{ pre }}
                    "{{ store_name }}"
                </button>
                <div v-else class="form-control bg-info text-white">
                    {{ pre }}
                    "{{ store_name }}"
                </div>
            </template>
        </div>
    </div>
</template>

<script>
    ////
    export default {
        name: 'seller-by-id-input',
        data: function () {
            return {
                seller_id: '',
                store_name: '',
                user_id: '',
            };
        },
        props: {
            'name': {
                type: String,
                default() {
                    return 'seller-user-id-input-value';
                }
            },
            'id': {
                type: String,
                default() {
                    return 'seller-user-id-input-value';
                }
            },
            'seller': {
                type: Object,
                default() {
                    return null;
                }
            },
            'title': {
                type: String,
                default() {
                    return 'شناسه فروشگاه را وارد و اینتر کنید.';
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
            },
            'placeholder': {
                type: String,
                default() {
                    return 'شناسه فروشگاه';
                }
            }
        },
        methods: {
            findSeller(e) {
                //e.preventDefault();
                //console.log(e.keyCode);
                let self = this;

                self.loadingAjax = true;
                axios['get'](self.apiUrl + '/' + self.seller_id + '/store-name')
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.seller_id = response.data.id;
                        self.store_name = response.data.store_name;
                        self.user_id = response.data.user_id;
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        self.seller_id = '';
                        self.store_name = '';
                        self.user_id = '';

                        if (error.response) {
                            self.$root.toastr.error(error.response.statusText);
                        }
                    });
            },
            onAction(e) {
                this.$emit('action', e, {id: this.seller_id, store_name: this.store_name, user_id: this.user_id});
            }
        },
        mounted() {
            //window.TT = this;
            //console.log(this);
            //console.log(this.seller);
            let self = this;

            if (self.seller) {
                self.seller_id = self.seller.id;
                self.store_name = self.seller.store_name;
                self.user_id = self.seller.user_id;
            }
        },
        computed: {
            apiUrl() {
                return this.$root.siteUrl + 'admin/sellers';
            },
        },
    }
</script>
