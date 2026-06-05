<template>
    <div class="card bg-info detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">کلمات کلیدی</label>
                        <span class="col-8">{{ rowData.meta_keywords }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">توضیحات متا</label>
                        <span class="col-8">{{ rowData.meta_description }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">فرمت آدرس صفحه</label>
                        <span class="col-8 en">{{ rowData.route_uri }}</span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">کلاس CSS</label>
                        <span class="col-8 en">{{ rowData.css_class }}</span>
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
        name: 'page-detail-row',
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
                this.$root.findUserActions(id, 'page');
            },
        },
    }
</script>
