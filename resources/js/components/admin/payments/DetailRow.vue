<template>
    <div class="card bg-warning detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-xl">
                    <div class="inline field row no-gutters">
                        <label class="col-md-4">شناسه</label>
                        <span class="col-md-8">{{ rowData.id }}</span>
                    </div>
                </div>
                <div class="col-xl">
                    <div class="inline field row no-gutters">
                        <label class="col-md-4">نام بانک</label>
                        <span class="col-md-8">{{ rowData.name }}</span>
                    </div>
                </div>

                <div class="w-100"></div>

                <div class="col-xl">
                    <div class="inline field row no-gutters">
                        <label class="col-md-4">نام صاحب حساب</label>
                        <span class="col-md-8">{{ rowData.owner }}</span>
                    </div>
                </div>
                <div class="col-xl">
                    <div class="inline field row no-gutters">
                        <label class="col-md-4">شماره حساب</label>
                        <span class="col-md-8">{{ rowData.account_no }}</span>
                    </div>
                </div>

                <div class="w-100"></div>

                <div class="col-xl">
                    <div class="inline field row no-gutters">
                        <label class="col-md-4">شماره کارت</label>
                        <span class="col-md-8">{{ rowData.card_no }}</span>
                    </div>
                </div>
                <div class="col-xl"></div>

            </div>

            <button v-if="$root.can('_list', 'UserAction')" class="find-useractions btn btn-sm btn-dark" @click="findUserActions(rowData.id)">
                <i class="fa fa-search-plus"></i>
            </button>
        </div>
    </div>
</template>

<script>
    export default {
        props: {
            rowData: {
                type: Object,
                required: true
            },
            rowIndex: {
                type: Number
            }
        },
        methods: {
            findUserActions: function (id) {
                this.$root.findUserActions(id, 'payment');
            },
        },
    }
</script>
