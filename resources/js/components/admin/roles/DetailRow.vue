<template>
    <div class="card bg-dark detail-row">
        <div class="card-body">
            <div class="row">

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters">
                        <span class="col-12">{{ rowData.description }}</span>
                    </div>
                </div>

                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div v-if="[2, 3, 4].indexOf(rowData.id) === -1" class="col-xl">
                        <hr />
                        <permissions-editor disabled :permissions="rowData.permissions"></permissions-editor>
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
    import PermissionsEditor from "../../PermissionsEditor";

    export default {
        components: {PermissionsEditor},
        data: function () {
            return {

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
                this.$root.findUserActions(id, 'role');
            },
        },
    }
</script>
