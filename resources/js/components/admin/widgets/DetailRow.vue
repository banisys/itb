<template>
    <div class="card bg-info detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">کلاس CSS:</label>
                        <span class="col-8">
                            {{ rowData.css_class }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">نمایش عنوان:</label>
                        <span class="col-8">
                            {{ rowData.show_title ? 'بلی' : 'خیر' }}
                        </span>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">لینک عنوان:</label>
                        <span class="col-8">
                            {{ rowData.link_title }}
                        </span>
                    </div>
                </div>

                <!--<div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-4">گروه های کاربری</label>
                        <span class="col-8">
                            {{ getRoles(rowData) }}
                        </span>
                    </div>
                </div>
                -->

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
                params_labels: {
                    'css_class': 'کلاس CSS',
                    'show_title': 'نمایش عنوان',
                    'menu_id': 'شناسه منو',
                    'category_id': 'شناسه دسته بندی',
                    'title_link': 'لینک عنوان',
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
            getRoles: function (data) {
                let result = [];
                data.roles.forEach(function (el) {
                    result.push(el.name);
                });

                return result.join(' - ');
            },
            findUserActions: function (id) {
                this.$root.findUserActions(id, 'module');
            },
        },
    }
</script>
