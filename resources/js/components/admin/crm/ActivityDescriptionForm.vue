<template>
    <modal
            id="admin-crm-activity-description-form-modal"
            :title="store ? store.store_name : ''"
            @show="refresh"
            :show-confirm-button="false"
    >
        <div class="row" v-if="store">
            <div class="col-12">
                {{ activity_description }}
            </div>
        </div>
    </modal>
</template>

<script>
    import Modal from "../../Modal";

    export default {
        name: 'admin-crm-activity-description-form',
        components: {Modal},
        data() {
            let self = this;

            return {
                activity_description: '',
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
                    self.activity_description = self.store.activity_description;
                }
            },
        },
    }
</script>
