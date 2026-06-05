<template>
    <!-- Modal -->
    <div class="modal fade" :id="id" tabindex="-1" role="dialog"
         :aria-labelledby="id + '-label'"
         aria-hidden="true" style="z-index:1059;">
        <div class="modal-dialog modal-lg modal-dialog-top" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" :id="id + '-label'">
                        <template v-if="seller">
                            {{ seller.store_name }}
                        </template>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <admin-sellers-assign-to-sales-expert
                            @call-back="onAfterAssign"
                            :seller-id="sellerId"
                            :all-sales-experts="allSalesExperts">
                    </admin-sellers-assign-to-sales-expert>

                    <hr />

                    <h5>
                        لیست کارشناسان قبلی
                    </h5>
                    <admin-sellers-sales-experts-list
                            :seller-id="sellerId"
                            :user="user">
                    </admin-sellers-sales-experts-list>


                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger" @click.prevent="cancel">بستن</button>
                </div>
            </div>
        </div>
    </div>
    <!-- modal -->
</template>

<script>
    import AdminSellersSalesExpertsList from "./SalesExpertsList";
    import AdminSellersAssignToSalesExpert from "./AssignToSalesExpert";
    export default {
        name: 'admin-sellers-assign-to-sales-expert-modal',
        components: {AdminSellersAssignToSalesExpert, AdminSellersSalesExpertsList},
        data () {
            let self = this;

            return {
                id: 'admin-sellers-assign-to-sales-expert-modal',
                sellerId: 0,
            };
        },
        props: {
            'user': {
                type: Object,
            },
            'seller': {
                type: Object,
                default () {
                    return null;
                }
            },
            'all-sales-experts': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        computed: {
        },
        watch: {
            seller (val) {
                this.sellerId = val.id;
            }
        },
        methods: {
            cancel () {
                $('#' + this.id).modal('hide');
            },
            onAfterAssign () {
                this.$root.run('sellerSalesExpertsList.refresh');
            }
        },
        mounted () {

        }
    }
</script>

