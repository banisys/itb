<template>
    <div>
        <my-modal
            @close="showPModal = false"
            :modal-key="'new-product-modal'"
            :open="showPModal"
            :showType="'slideDown'">
            <pricing-box
                v-if="currentRowData && pageInfos"
                :pageInfos="pageInfos"
                :rowData="currentRowData"
                :searchedIds="searchedIds"
                :showPModal="showPModal"
                @close="showPModal=false"
                @reload="reload"
            />
        </my-modal>
        <my-modal
            @close="showDModal = false"
            :modal-key="'deleting-price-modal'"
            :open="showDModal"
            :showType="'slideDown'">
            <price-destroying-box
                v-if="currentRowData && pageInfos"
                :pageInfos="pageInfos"
                :rowData="currentRowData"
                :searchedIds="searchedIds"
                @close="showDModal=false"
                @reload="reload"
            />
        </my-modal>
        <my-modal
            @close="showMModal = false"
            v-if="pageInfos"
            :modal-key="'pricing-message-modal'"
            :open="showMModal"
            :show-type="'normal'"
        >
            <message-box
                :show-confirm="true"
                :show-cancel="true"
                :confirm-btn-txt="'خرید سرویس'"
                :cancel-btn-txt="'انصراف'"
                :message-type="'warning'"
                :messages="pageInfos.alerts"
                :message-key="'text'"
                :message-align="'justify'"
                @confirmed="showMModal = !showMModal ; $router.push('buying-service')"
                @canceled="showMModal = !showMModal"
            />
        </my-modal>
    </div>
</template>
<script>
import messageBox from "../components/messageBox";

import pricingBox from "../components/pricingBox"

import priceDestroyingBox from "../components/priceDestroyingBox";

import myModal from "../components/myModal";

export default {
    name: 'pricing',
    components: {
        myModal,
        pricingBox,
        priceDestroyingBox,
        messageBox
    },
    data: function () {
        return {
            pageInfos: null,//ok
            showPModal: false,//ok
            showMModal: false,//ok
            showDModal: false,//ok
            loadingAjax: false,//ok
            currentRowData: null,//ok
            searchedIds: null,//ok
        };
    },
    methods: {
        reload() {
            this.getDefaultData();
            this.$emit('reload');
        },
        async getDefaultData() {
            try {
                this.loadingFiltersMode = true;
                await axios.get('get-new-price-page-infos').then(response => {
                    this.$emit('setData',response.data);
                    this.pageInfos = response.data;
                });
                this.loadingFiltersMode = false;
            } catch (e) {
                this.$root.checkAuthorized(e);
            }
        },
        /*********************/
        showPricingBox(data, ids) {
            if (this.pageInfos.status === 'approved') {
                this.currentRowData = data;
                this.searchedIds = ids;
                this.showPModal = true;
            } else {
                this.showMModal = true;
            }
        },
        showDestroyingPriceBox(data, ids) {
            if (this.pageInfos.status === 'approved') {
                this.currentRowData = data;
                this.searchedIds = ids;
                this.showDModal = true;
            } else {
                this.showMModal = true;
            }
        },
    },
    mounted() {
        this.getDefaultData()
    },
}
</script>
