<template>
    <div class="card bg-dark detail-row shadow-lg text-light" style="margin: 0 20px">
        <div class="card-body">
            <h5>
                کارکرد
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

                <template slot="target" slot-scope="props">
                    <template v-if="props.rowData.turnover === 0">
                        <input type="text" class="form-control" v-model="props.rowData.target"/>
                    </template>
                    <template v-else>
                        {{ props.rowData.target.toLocaleString() }}
                    </template>
                </template>

                <template slot="custom-actions" class="custom-actions" slot-scope="props">
                    <template v-if="props.rowData.turnover === 0">
                        <button class="btn btn-sm btn-primary" title="ذخیره"
                                @click.prevent="saveTarget(props.rowData)">
                            <i class="fa fa-save"></i></button>
                    </template>
                </template>
            </my-list>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'turnover-detail-row',
        data() {
            let self = this;

            return {
                months: {
                    '1': {title: 'فروردین'},
                    '2': {title: 'اردیبهشت'},
                    '3': {title: 'خرداد'},
                    '4': {title: 'تیر'},
                    '5': {title: 'مرداد'},
                    '6': {title: 'شهریور'},
                    '7': {title: 'مهر'},
                    '8': {title: 'آبان'},
                    '9': {title: 'آذر'},
                    '10': {title: 'دی'},
                    '11': {title: 'بهمن'},
                    '12': {title: 'اسفند'},
                },
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: 'year',
                        title: 'سال',
                        sortField: 'year',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                    },
                    {
                        name: 'month',
                        title: 'ماه',
                        sortField: 'month',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        callback(val) {
                            return val ? self.months[val]['title'] : val;
                        }
                    },
                    {
                        name: '__slot:target',
                        title: 'تارگت',
                        sortField: 'target',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '130px',
                    },
                    {
                        name: 'turnover',
                        title: 'کارکرد',
                        sortField: 'turnover',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                        callback(val) {
                            return val ? val.toLocaleString() : val;
                        }
                    },
                    {
                        name: 'percent',
                        title: 'درصد کارکرد',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center nowrap',
                        width: '1%',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: '',
                        titleClass: 'text-left',
                        dataClass: 'text-center nowrap',
                        width: '1%',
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
                return this.$root.app_url + '/api/admin/turnovers'
            },
        },
        methods: {
            refresh() {
                if (this.$children[0] && this.$children[0].$refs && this.$children[0].$refs.vuetable) {
                    this.$children[0].$refs.vuetable.refresh();
                }
            },
            saveTarget(rowData) {
                let self = this;

                axios.put(self.$root.app_url + '/api/admin/turnovers/' + rowData.id, {target: rowData.target})
                    .then((response) => {
                        this.refresh();

                        self.$root.toastr.success(response.data.message);
                    })
                    .catch((error) => {
                        self.$root.fireError(error);
                    });
            }
        },
        mounted() {
            this.appendParams.expert_id = this.rowData.id;
            //window.TO = this;
        }
    }
</script>
<style>
    .table-600 {
        max-width: 600px;
        margin: auto;
    }
</style>
