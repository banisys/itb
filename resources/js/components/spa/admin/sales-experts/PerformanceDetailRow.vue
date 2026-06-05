<template>
    <div class="card bg-dark detail-row shadow-lg text-light" style="margin: 0 20px">
        <div class="card-body">
            <h5>
                تاریخچه ی پرفورمنس
                {{ rowData.name }}
            </h5>
            <my-list
                :api-url="apiUrl"
                :api-token="$root.api_token"
                :fields="fields"
                table-class="table table-responsive table-hover table-sm bg-light table-600"
                @load-error="$root.fireError"
                :append-params="appendParams"
                :showParamsBar="false"
                :show-top-pagination="false">
            </my-list>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'performance-detail-row',
        data() {
            let self = this;

            return {
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: 'date',
                        title: 'تاریخ',
                        sortField: 'date',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'value',
                        title: 'پرفورمنس',
                        sortField: 'value',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '80px',
                    },
                    {
                        name: 'id',
                        title: 'شناسه',
                        sortField: 'id',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
                appendParams: {expert_id: ''},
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
        computed: {
            apiUrl() {
                return this.$root.app_url + '/api/admin/performances'
            }
        },
        mounted() {
            this.appendParams.expert_id = this.rowData.id;
        }
    }
</script>
<style>
    .table-600 {
        max-width: 600px;
        margin: auto;
    }
</style>
