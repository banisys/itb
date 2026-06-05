<template>
    <div>
        <my-list
            model="Report"
            :api-url="apiUrl"
            :fields="fields"
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="[]"
            search
            table-class="table-responsive table-hover table-sm"
            :filters="filters"
            show-top-pagination
        >

        </my-list>
    </div>
</template>

<script>
export default {
    components: {},
    name: 'admin-report-sale-workers-list',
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
            ],
            appendParams: {type: ''},
            filters: [],
        };
    },
    props: {
        user: {
            type: Object,
            required: true
        },
    },
    computed: {
        apiUrl() {
            return this.$root.siteUrl + 'admin/reports/sale-workers';
        },
        table() {
            return this.$children[0] ? this.$children[0].$refs.vuetable : null;
        },
    },
    methods: {

    },
    mounted() {

    }
}
</script>
