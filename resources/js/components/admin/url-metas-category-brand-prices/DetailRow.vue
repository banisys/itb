<template>
    <div class="card bg-info detail-row">
        <div class="card-body">
            <div class="row">

            </div>

            <button v-if="$root.can('_list', 'UserAction')" class="find-useractions btn btn-sm btn-dark" @click="findUserActions(rowData.id)">
                <i class="fa fa-search-plus"></i>
            </button>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'url-meta-category-brand-prices-detail-row',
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
                this.$root.findUserActions(id, 'urlmeta');
            },
        },
    }
</script>
