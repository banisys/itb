<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">ایمیل مسئول فروشگاه</label>
                        <span class="col-8">{{ rowData.user.email }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">موبایل مسئول فروشگاه</label>
                        <span class="col-8 previous-blue">{{ rowData.user.mobile }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">وب سایت فروشگاه</label>
                        <span class="col-8">{{ rowData.user.seller.website }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">توضیحات تراکنش</label>
                        <span class="col-8">{{ rowData.description }}</span>
                    </div>
                </div>

            </div>

            <button v-if="$root.can('_list', 'UserAction')"
                    class="find-useractions btn btn-sm btn-dark"
                    @click="findUserActions(rowData.id)">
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
                //this.$root.findUserActions(id, 'order');
            },
        },
    }
</script>
