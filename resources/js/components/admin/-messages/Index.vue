<template>
    <my-list
            :init-data="initData"
            model="Message"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['view', 'update', 'delete']"
            search
            :row-class="rowClass"
            detail-row-component="message-detail-row">

        <div slot="created_at" slot-scope="props" :title="props.rowData.created_at.substr(11, 8)">
            <a v-if="can('update', 'Message')" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.created_at.substr(0, 10) }}
            </a>
            <slot v-else>{{ props.rowData.created_at.substr(0, 10) }}</slot>
        </div>

        <div slot="text" slot-scope="props">
            <slot v-if="props.rowData.reply">
                {{ props.rowData.reply.substr(0, 50) }}...
            </slot>
            <slot v-else>
                {{ props.rowData.text.substr(0, 50) }}...
            </slot>
        </div>

        <template slot="sender" slot-scope="props">
            <template v-if="props.rowData.sender">
                {{ props.rowData.sender.name }}
                <template v-if="props.rowData.sender.role_id === 2 && props.rowData.sender.seller">
                    <a :href="props.rowData.sender.seller.link">({{ props.rowData.sender.role.name }})</a>
                </template>
                <template v-else>({{ props.rowData.sender.role.name }})</template>
            </template>
            <template v-else>
                {{ props.rowData.name }}
                (مهمان)
            </template>
        </template>

        <template slot="receiver" slot-scope="props">
            <template v-if="props.rowData.receiver">
                {{ props.rowData.receiver.name }}
                <template v-if="props.rowData.receiver.role_id === 2 && props.rowData.receiver.seller">
                    <a :href="props.rowData.receiver.seller.link">({{ props.rowData.receiver.role.name }})</a>
                </template>
                <template v-else>({{ props.rowData.receiver.role.name }})</template>
            </template>
        </template>

        <template slot="filters">
            <modal-select-user
                    :all-cities="allCities"
                    :all-states="allStates"
                    :all-roles="allRoles"
                    prefix="se"
                    placeholder="جستجو و انتخاب فرستنده"
                    :user="user"
                    :selected="null"
                    @change="doFilterSender"
            >
            </modal-select-user>
            <modal-select-user
                    :all-cities="allCities"
                    :all-states="allStates"
                    :all-roles="allRoles"
                    prefix="re"
                    placeholder="جستجو و انتخاب گیرنده"
                    :user="user"
                    :selected="null"
                    @change="doFilterreceiver"
            >
            </modal-select-user>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import MessageDetailRow from './DetailRow.vue';
    Vue.component('message-detail-row', MessageDetailRow);

    import ModalSelectUser from "./../users/ModalSelectUser.vue";

    export default {
        components: {ModalSelectUser},
        data: function () {
            let self = this;

            return {
                statuses: {
                    'p': {color: 'btn-success', icon: 'fa-check-circle'},
                    'u': {color: 'btn-danger', icon: 'fa-times-circle'},
                },
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__checkbox',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:created_at',
                        title: 'تاریخ',
                        sortField: 'created_at',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'subject',
                        title: 'موضوع',
                        sortField: 'subject',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:sender',
                        title: 'فرستنده',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:receiver',
                        title: 'گیرنده',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:text',
                        title: 'متن',
                        sortField: 'text',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:custom-actions',
                        title: 'عملیات',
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
                appendParams: {sender_id: '', receiver_id: ''},
            };
        },
        props: {
            'init-data': {
                type: Object,
            },
            'user': {
                type: Object,
                required: true
            },
            'all-states': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-cities': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-roles': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        methods: {
            can (action, model) {
                if (this.$children[0]) {
                    return this.$children[0].can(action, model);
                }

                return false;
            },
            doFilterSender: function (val) {
                this.appendParams.sender_id = val;
                this.$children[0].doFilter();
            },
            doFilterreceiver: function (val) {
                this.appendParams.receiver_id = val;
                this.$children[0].doFilter();
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
            rowClass (data, index) {
                return data.receiver_status === 'r' ? 'read' : '';
            }
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/messages';
            },
        },
        created: function () {
            window.B = this;
        }
    }
</script>
