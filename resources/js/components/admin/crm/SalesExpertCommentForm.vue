<template>
    <modal
            id="admin-crm-sales-expert-comment-form-modal"
            :title="store ? store.store_name : ''"
            @confirm="confirm"
            @show="refresh"
    >
        <div class="row" v-if="store">
            <div class="col-12">
                <textarea v-model="sales_expert_comment" class="form-control" rows="10"></textarea>
            </div>
        </div>
    </modal>
</template>

<script>
    import Modal from "../../Modal";

    export default {
        name: 'admin-crm-sales-expert-comment-form',
        components: {Modal},
        data() {
            let self = this;

            return {
                sales_expert_comment: '',
            };
        },
        props: {
            'store': {
                required: true,
            },
        },
        computed: {},
        methods: {
            refresh () {
                let self = this;

                if (self.store) {
                    self.sales_expert_comment = self.store.sales_expert_comment;
                }
            },
            confirm (callback) {
                //console.log('ok');
                let self = this;

                axios['post'](self.$root.siteUrl + 'admin/crm/' + self.store.id + '/update-sales-expert-comment',
                    {sales_expert_comment: self.sales_expert_comment})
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
