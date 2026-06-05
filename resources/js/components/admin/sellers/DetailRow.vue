<template>
    <div class="card bg-secondary detail-row">
        <div class="card-body">
            <div class="row">


                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">تاریخ عضویت:</label>
                        <span class="col-8 en">{{ rowData.user.created_at }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">آخرین ورود:</label>
                        <span class="col-8 en">{{ rowData.user.lastlogin_at ? rowData.user.lastlogin_at : 'هرگز' }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">مسئول فروش:</label>
                        <span class="col-8 en">{{ rowData.user.name }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">تلفن:</label>
                        <span class="col-8 en">{{ rowData.tel }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">موبایل:</label>
                        <span class="col-8 en">{{ rowData.user.mobile }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">شهر:</label>
                        <span class="col-8 en">{{ rowData.user.city.state.name }}، {{ rowData.user.city.name }}</span>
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
        data: function () {
            return {
                genders: {
                    'male': 'مرد',
                    'female': 'زن'
                }
            };
        },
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
                this.$root.findUserActions(id, 'user');
            },
        },
    }
</script>
