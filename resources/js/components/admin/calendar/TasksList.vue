<template>
    <div>
        <modal
            id="admin-calendar-tasks-list-modal"
            :title="title"
            size="modal-lg"
            @show="refresh"
            :show-confirm-button="false"
        >

            <my-list
                id="admin-calendar-tasks-list"
                model="StoreRelation"
                :api-url="apiUrl"
                :fields="fields"
                :user="user"
                :load-on-start="false"
                :use-state="false"
                :default-custom-actions="[]"
                :show-top-pagination="false"
                table-class="table-div admin-crm-relations"
                row-class="col-12"
                :sort-order="[{field: 'dodate', sortField: 'dodate', direction: 'asc'}]">


                <template slot="card" slot-scope="props">
                    <div class="row">
                        <div v-if="isMySelf(props.rowData) === false" class="col-2"></div>
                        <div class="col-10 card" style="background: none;">
                            <div class="card-header p-1">
                                <span class="text-dark mr-1 font-weight-bold">{{ props.rowData.admin.name }}</span>
                                <span class="float-right en">{{ props.rowData.dodate }}</span>
                            </div>
                            <div :class="['card-body', 'shadow-sm']">
                                {{ props.rowData.text }}

                                <div v-if="props.rowData.tags.length">
                                    <hr />
                                    <span v-for="(tag, index) in props.rowData.tags" class="badge badge-primary m-1">
                                    {{ tag.text }}
                                </span>
                                </div>
                            </div>
                            <div class="card-footer">
                                <template v-if="user.id === props.rowData.admin_id">
                                    <a v-if="$root.can('update', 'StoreRelation', user)" href="#"
                                       @click.prevent="postpone(props.rowData, props.rowIndex)">
                                        <i class="fa fa-clock-o text-danger"></i>
                                        دوباره یادآوری کن</a>
                                    <a v-if="$root.can('delete', 'StoreRelation', user)" href="#"
                                       @click.prevent="done(props.rowData, props.rowIndex)">
                                        <i class="fa fa-check text-success"></i>
                                        انجام شد</a>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>


            </my-list>

        </modal>
    </div>
</template>

<script>
    import Modal from "../../Modal";

    export default {
        name: 'admin-calendar-tasks-list',
        components: {Modal},
        data() {
            let self = this;

            return {
                oldId: '',
                fields: [
                    {
                        name: '__slot:card',
                    },
                ],
            };
        },
        props: {
            'user': {
                type: Object,
                required: true
            },
            'day': {
                required: true,
            },
        },
        methods: {
            isMySelf(data) {
                return this.user.id === data.admin_id;
            },
            refresh() {
                let self = this;
                let vueCom = self.$children[0].$children[0].$refs.vuetable;

                if (self.day) {
                    if (self.oldId === self.id) {
                        vueCom.refresh();
                    } else {
                        vueCom.setData([]);
                    }

                    self.oldId = self.id;
                }
            },
        },
        computed: {
            id() {
                let self = this;

                if (self.day) {
                    return self.day.year + '-' + self.day.month + '-' + self.day.day;
                }
            },
            title() {
                let self = this;

                if (self.day) {
                    return self.day.dayOfWeek + ' ' + self.day.day + ' ' + self.day.monthOfYear + ' ' + self.day.year;
                }
            },
            apiUrl() {
                let self = this;

                if (self.day) {
                    return self.$root.siteUrl + 'admin/calendar/' + self.id + '/tasks';
                }

                return '';
            }
        },
        mounted() {
            //window.T = this;
        }
    }
</script>
