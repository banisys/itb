<template>
    <!-- Modal -->
    <div class="modal fade" :id="id ? id : 'selectFileModal'" tabindex="-1" role="dialog"
         aria-labelledby="selectFileModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="selectFileModalLabel">جستجو و انتخاب رسانه</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- list-view -->
                    <my-list
                            :show-top-pagination="false"
                            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]"
                            model="File"
                            load-on-start
                            :api-url="apiUrl"
                            :fields="fields"
                            :use-state="false"
                            :append-params="appendParams"
                            :filters="filters"
                            search
                            row-class="col-xl-3 col-lg-3 col-md-4 col-sm-6"
                            table-class="table-div"
                            @row-clicked="selectItem">

                        <template slot="image" slot-scope="props">
                            <div :class="'media-center-item' + ((itemSelected && itemSelected.id === props.rowData.id) ? ' active' : '')"
                                 :style="'background-image:url(' + props.rowData.url['small'] + ');'">
                            </div>
                        </template>

                    </my-list>
                    <!-- list-view -->
                </div>
            </div>
        </div>
    </div>
    <!-- modal -->
</template>

<script>
    export default {
        components: {},
        data: function () {
            let self = this;

            return {
                itemSelected: null,
                fields: [
                    {
                        name: '__slot:image',
                        title: '',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                ],
                appendParams: {fileable_type: 'content', fileable_id: ''},
                filters: [],
            };
        },
        props: {
            'id': {
                type: String,
                default () {
                    return '';
                }
            }
        },
        watch: {

        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/files';
            },
        },
        methods: {
            selectItem: function (data, index) {
                let self = this;

                this.itemSelected = data;
                this.$emit('change', self.itemSelected);
            },
        },
        created: function () {

        }
    }
</script>
