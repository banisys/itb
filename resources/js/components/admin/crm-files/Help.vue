<template>
    <modal
            id="admin-crm-files-help-modal"
            title="فلوچارت ورود فایل به CRM"
            size="modal-xl"
            :show-confirm-button="false"
    >
        <div class="row">
            <div class="col-12 text-center">
                <img style="max-width:100%;height:auto;margin:auto;" :src="$root.siteUrl + 'dist/images/crm-files-flowchart.png'" />
            </div>
        </div>
    </modal>
</template>

<script>
    import Modal from "../../Modal";

    export default {
        name: 'admin-crm-files-help',
        components: {Modal},
        data() {
            let self = this;

            return {};
        },
    }
</script>
