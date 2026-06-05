<template>
    <div>
        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>

        <my-list
            model="SmsLog"
            :api-url="apiUrl"
            :fields="fields"
            search
            :user="user"
            :default-custom-actions="['view']"
            detail-row-component="sms-log-detail-row"
            table-class="table-responsive table-hover table-sm"
            :filters="filters"
            :append-params="appendParams"
            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

            <template slot="receiver" slot-scope="props">
                <span>{{ props.rowData.mobile }}</span>
                <span v-if="props.rowData.user && props.rowData.user.name" class="text-sm text-secondary">
                    {{ props.rowData.user.name }}
                </span>
            </template>

            <template slot="role" slot-scope="props">
                <div v-if="props.rowData.user">
                    {{ props.rowData.user.role.name }}
                </div>
            </template>

            <template slot="text" slot-scope="props">
                <div class="text-secondary text-sm" v-if="props.rowData.response?.entries && props.rowData.response?.entries[0]">
                    {{ props.rowData.response?.entries[0].message }}
                </div>
            </template>
        </my-list>
    </div>
</template>

<script>
import Vue from 'vue';
import SmsLogDetailRow from './DetailRow';

Vue.component('sms-log-detail-row', SmsLogDetailRow);

export default {
    name: "admin-sms-log-list",
    props: {
        'user': {
            type: Object,
            required: true
        },
        'templates': {
            type: Array,
            default() {
                return [];
            }
        },
        'roles': {
            type: Array,
            default() {
                return [];
            }
        },
    },
    data() {
        let self = this;
        return {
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
                    name: '__slot:receiver',
                    title: 'گیرنده',
                    sortField: 'mobile',
                },
                {
                    name: '__slot:role',
                    title: 'گروه',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                },
                {
                    name: 'template',
                    title: 'قالب',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    sortField: 'template',
                },
                {
                    name: 'created_at',
                    title: 'تاریخ',
                    titleClass: 'text-center',
                    dataClass: 'text-center en',
                    sortField: 'created_at',
                },
                {
                    name: '__slot:text',
                    title: 'متن',
                },
                {
                    name: 'id',
                    title: 'شناسه',
                    sortField: 'id',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                },
                {
                    name: '__slot:custom-actions',
                    title: 'عملیات',
                    titleClass: 'text-left',
                },

            ],
            appendParams: {
                'template': '',
                'role_id': '',
            },
            filters: [
                {
                    name: 'template',
                    label: 'قالب',
                    options() {
                        return self.templates
                    },
                },
                {
                    name: 'role_id',
                    label: 'گروه',
                    options() {
                        return self.roles;
                    },
                },
            ],
            deleteMonth: '',
            loadingAjax: false,
            loading: false
        };
    },
    computed: {
        apiUrl() {
            return this.$root.siteUrl + 'admin/sms-logs'
        },
    },
    methods: {

    }
}
</script>

<style scoped></style>
