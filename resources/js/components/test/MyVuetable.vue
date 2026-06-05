<script>
    //import accounting from 'accounting'
    //import moment from 'moment'
    import Vue from 'vue';
    import VueEvents from 'vue-events';
    import Vuetable from 'vuetable-2/src/components/Vuetable';
    import VuetablePagination from 'vuetable-2/src/components/VuetablePagination';
    import VuetablePaginationInfo from 'vuetable-2/src/components/VuetablePaginationInfo';
    import CustomActions from './CustomActions';
    import FilterBar from './FilterBar';

    Vue.use(VueEvents);
    Vue.component('custom-actions', CustomActions);
    Vue.component('filter-bar', FilterBar);
    export default {
        components: {
            Vuetable,
            VuetablePagination,
            VuetablePaginationInfo
        },
        props: {
            apiUrl: {
                type: String,
                required: true
            },
            fields: {
                type: Array,
                required: true
            },
            sortOrder: {
                type: Array,
                default() {
                    return []
                }
            },
            appendParams: {
                type: Object,
                default() {
                    return {}
                }
            },
            detailRowComponent: {
                type: String
            },
            defaultCustomActions: {
                type: Array,
                default() {
                    return []
                }
            },
        },
        data() {
            return {
                css: {
                    table: {
                        tableClass: 'table',
                        ascendingIcon: 'fa fa-sort-asc',
                        descendingIcon: 'fa fa-sort-desc'
                    },
                    pagination: {
                        wrapperClass: 'pagination',
                        activeClass: 'active',
                        disabledClass: 'disabled',
                        pageClass: 'page-link',
                        linkClass: 'page-link',
                        icons: {
                            first: 'fa fa-angle-double-right',
                            prev: 'fa fa-angle-right',
                            next: 'fa fa-angle-left',
                            last: 'fa fa-angle-double-left',
                        },
                    },
                },
            }
        },
        mounted() {
            this.$events.$on('filter-set', eventData => this.onFilterSet(eventData))
            this.$events.$on('filter-reset', e => this.onFilterReset())
        },
        render(h) {
            return h(
                'div',
                {
                    class: {ui: true, container: true}
                },
                [
                    h('filter-bar'),
                    this.renderPaginationTop(h),
                    this.renderVuetable(h),
                    this.renderPagination(h)
                ]
            )
        },
        methods: {
            // render related functions
            renderVuetable(h) {
                return h(
                    'vuetable',
                    {
                        ref: 'vuetable',
                        props: {
                            apiUrl: this.apiUrl,
                            fields: this.fields,
                            paginationPath: "",
                            perPage: 10,
                            multiSort: true,
                            sortOrder: this.sortOrder,
                            appendParams: this.appendParams,
                            detailRowComponent: this.detailRowComponent,
                            httpOptions: {headers: {'X-Requested-With': 'XMLHttpRequest'},},
                            css: this.css.table,
                        },
                        on: {
                            'vuetable:cell-clicked': this.onCellClicked,
                            'vuetable:pagination-data': this.onPaginationData,
                        },
                        scopedSlots: this.$vnode.data.scopedSlots
                    }
                )
            },
            renderPagination(h) {
                return h(
                    'div',
                    {class: {'vuetable-pagination': true, 'ui': true, 'basic': true, 'segment': true, 'grid': true}},
                    [
                        h('vuetable-pagination', {
                            ref: 'pagination',
                            on: {
                                'vuetable-pagination:change-page': this.onChangePage
                            },
                            props: {
                                css: this.css.pagination
                            }
                        }),
                        h('vuetable-pagination-info', {
                            ref: 'paginationInfo',
                            props: {
                                'no-data-template': '',
                                'info-template': 'نمایش {from} تا {to} از {total} آیتم'
                            }
                        }),
                    ]
                )
            },
            renderPaginationTop(h) {
                return h(
                    'div',
                    {class: {'vuetable-pagination-top': true, 'ui': true, 'basic': true, 'segment': true, 'grid': true}},
                    [
                        h('vuetable-pagination', {
                            ref: 'paginationTop',
                            on: {
                                'vuetable-pagination:change-page': this.onChangePage
                            },
                            props: {
                                css: this.css.pagination
                            }
                        }),
                        h('vuetable-pagination-info', {
                            ref: 'paginationInfoTop',
                            props: {
                                'no-data-template': '',
                                'info-template': 'نمایش {from} تا {to} از {total} آیتم'
                            }
                        }),
                    ]
                )
            },
            // ------------------
            allcap(value) {
                return value.toUpperCase()
            },
            genderLabel(value) {
                return value === 'M'
                    ? '<span class="ui teal label"><i class="large man icon"></i>Male</span>'
                    : '<span class="ui pink label"><i class="large woman icon"></i>Female</span>'
            },
            formatNumber(value) {
                return accounting.formatNumber(value, 2)
            },
            formatDate(value, fmt = 'D MMM YYYY') {
                return (value == null)
                    ? ''
                    : moment(value, 'YYYY-MM-DD').format(fmt)
            },
            onPaginationData(paginationData) {
                this.$refs.paginationTop.setPaginationData(paginationData)
                this.$refs.paginationInfoTop.setPaginationData(paginationData)
                this.$refs.pagination.setPaginationData(paginationData)
                this.$refs.paginationInfo.setPaginationData(paginationData)
            },
            onChangePage(page) {
                this.$refs.vuetable.changePage(page)
            },
            onCellClicked(data, field, event) {
                //console.log('cellClicked: ', field.name)
                //this.$refs.vuetable.toggleDetailRow(data.id)
            },
            onFilterSet(filterText) {
                this.appendParams.filter = filterText
                Vue.nextTick(() => this.$refs.vuetable.refresh())
            },
            onFilterReset() {
                delete this.appendParams.filter
                Vue.nextTick(() => this.$refs.vuetable.refresh())
            }
        }
    }
</script>
