<template>
    <div class="card bg-info detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-12">
                    <div class="inline field row no-gutters">
                        <label class="col-2">توضیحات</label>
                        <span class="col-10 en">
                            {{ rowData.comment }}
                        </span>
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
        name: 'menu-detail-row',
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
