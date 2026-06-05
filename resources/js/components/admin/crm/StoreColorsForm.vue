<template>
    <modal
            id="admin-crm-store-colors-form-modal"
            :title="store ? store.store_name : ''"
            @confirm="confirm"
            @show="refresh"
    >
        <div class="row" v-if="store">
            <div v-for="color in allColors" class="custom-control custom-checkbox col-4 mb-1">
                <input type="checkbox" v-model="store_colors" :value="color.value"
                       class="custom-control-input" :id="'color-' + color.value" />
                <label :for="'color-' + color.value" class="custom-control-label btn btn-color color-badge-lg"
                       :style="'background-color:#' + color.text"></label>
            </div>
        </div>
    </modal>
</template>

<script>
    import Modal from "../../Modal";

    export default {
        name: 'admin-crm-store-colors-form',
        components: {Modal},
        data() {
            let self = this;

            return {
                store_colors: [],
            };
        },
        props: {
            'store': {
                required: true,
            },
            'all-colors': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        computed: {},
        methods: {
            refresh () {
                let self = this;
                let result = [];

                if (self.store && self.store.user) {
                    self.store.user.store_colors.forEach(function (el) {
                        result.push(el.id);
                    });

                    self.store_colors = result;
                }
            },
            confirm(callback) {
                let self = this;

                axios['post'](self.$root.siteUrl + 'admin/crm/' + self.store.id + '/update-store-colors',
                    {store_colors: self.store_colors})
                    .then(function (response) {
                        self.$emit('callback');
                        if (callback) {
                            callback();
                        }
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
            },
        },
        mounted () {

        }
    }
</script>
