<template>
    <div class="price-destroying-box">
        <message-box
            :show-confirm="true"
            :show-cancel="true"
            :confirm-btn-txt="'بله حذف کن!'"
            :cancel-btn-txt="'انصراف'"
            :message-type="'warning'"
            :message="'حذف شود؟ آیا مطمئن هستید؟'"
            @confirmed="handelSubmit"
            @canceled="$emit('close')"
        />
        <my-modal
            :modal-key="'final-destroying-message-modal'"
            :open="showMModal"
            :show-type="'normal'"
        >
            <message-box
                :messageType="messageType"
                :message="message"
                @confirmed="completed"
            />
        </my-modal>
    </div>
</template>

<script>
import myModal from "./myModal";
import messageBox from "./messageBox";

export default {
    name: "priceDestroyingBox",
    components: {myModal, messageBox},
    data() {
        return {
            message: '',
            messageType: '',
            loadingMode: false,
            archivedIds: [],
            archivedDataId: null,
            showMModal: false,
        }
    },
    methods: {
        completed() {
            this.showMModal = false;
            this.$emit('close');
        },
        close: function () {
            this.$emit('close');
        },
        confirm: function () {
            this.$emit('confirm');
        },
        async handelSubmit() {
            try {
                let url = 'destroy-seller-price';
                this.$root.$data.generalLoadingMode = true;
                let response = await axios.post(url, {price_id: this.rowData.details.price_id});
                this.$root.$data.generalLoadingMode = false;
                if (response.data.type === 'success') {
                    this.$root.$data.toastr.success(response.data.message);
                } else {
                    this.$root.$data.toastr.error(response.data.message);
                }
                this.$emit('close');
                this.$emit('reload', '')
            } catch (error) {
                this.$root.checkAuthorized(error);
                this.$root.$data.generalLoadingMode = false;
                if (error.response && error.response.status === 422) {
                    const errors = error.response.data.errors;
                    this.errors.setErrors(errors);
                } else if (error.response.status === 403) {
                    this.message = error.response.data.message;
                    this.messageType = 'danger';
                    this.showMModal = true;
                    this.$emit('reload', '')
                } else {
                    this.$emit('reload', '')
                }
            }
        },
        async archiveBehavior(data, ids) {
            try {
                await axios.post(this.$store.state.siteUrl + '/search/behavior',
                    {
                        ids: ids,
                        data: data
                    });
                this.archivedIds = ids;
            } catch (error) {
                this.$root.checkAuthorized(error);
            }
        },
    },
    props: {
        rowData: {
            type: Object,
            required: true,
            default() {
                return {};
            }
        },
        searchedIds: {
            type: Array,
            required: false,
            default() {
                return [];
            }
        },
        pageInfos: {
            type: Object,
            required: false
        },
    },
    created: function () {
        let self = this;
        if (self.rowData && self.searchedIds.length) {
            if (_.isEqual(this.archivedIds.sort(), self.searchedIds.sort())) {
                if (self.rowData.id !== self.archivedDataId) {
                    this.archiveBehavior(self.rowData, self.searchedIds);
                }
            } else {
                this.archiveBehavior(self.rowData, self.searchedIds);
            }
        }
    },
}
</script>

<style scoped>
.price-destroying-box {
    display: flex;
    /*justify-content: center;*/
    /*align-items: center;*/
    margin: auto;
}
</style>
