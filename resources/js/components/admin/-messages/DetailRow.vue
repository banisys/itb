<template>
    <div class="card bg-info detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-xl-2 col-sm-4">
                            {{ name }}
                        </label>
                        <span class="col-xl-10 col-sm-12">
                            {{ rowData.last_child ? rowData.last_child.text : rowData.text }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">ایمیل</label>
                        <span class="col-8">{{ email }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">وب سایت</label>
                        <span class="col-8">{{ rowData.website }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">موبایل</label>
                        <span class="col-8">{{ mobile }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">تلفن</label>
                        <span class="col-8">{{ rowData.tel }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">آدرس</label>
                        <span class="col-8">{{ rowData.address }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">آی پی</label>
                        <span class="col-8">{{ rowData.ip }}</span>
                    </div>
                </div>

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
        computed: {
            name () {
                let self = this;

                if (self.rowData.last_child && self.rowData.last_child.sender1) {
                    return self.rowData.last_child.sender1.name;
                } else if (self.rowData.sender) {
                    return self.rowData.sender.name;
                } else {
                    return self.rowData.name;
                }
            },
            email () {
                let self = this;

                if (self.rowData.last_child && self.rowData.last_child.sender1) {
                    return self.rowData.last_child.sender1.email;
                } else if (self.rowData.sender) {
                    return self.rowData.sender.email;
                } else {
                    return self.rowData.email;
                }
            },
            mobile () {
                let self = this;

                if (self.rowData.last_child && self.rowData.last_child.sender1) {
                    return self.rowData.last_child.sender1.mobile;
                } else if (self.rowData.sender) {
                    return self.rowData.sender.mobile;
                } else {
                    return self.rowData.mobile;
                }
            }
        },
        methods: {
            findUserActions: function (id) {
                this.$root.findUserActions(id, 'message');
            },
        },
    }
</script>
