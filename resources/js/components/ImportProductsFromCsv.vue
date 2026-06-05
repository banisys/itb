<template>
    <div class="card">
        <div class="card-body">

            <div class="form-group row" style="border-bottom:1px dashed #cccccc;padding-bottom:20px;">
                <label for="csv" class="col-sm-2 col-form-label"><strong>آپلود فایل</strong></label>
                <div class="col-sm-10">
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="csv" @change="onChange" :disabled="!can_upload" />
                            <label class="custom-file-label" for="csv">{{ filename }}</label>
                        </div>
                        <div class="input-group-append">
                            <button class="btn btn-success" :disabled="!can_upload" type="button" @click.prevent="upload()">
                                آپلود
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            <my-list
                    :show-top-pagination="false"
                    :sort-order="[{field: 'name', sortField: 'name', direction: 'asc'}]"
                    :init-data="initData"
                    load-on-start
                    :api-url="$root.siteUrl + 'admin/products/import-from-csv'"
                    :fields="fields"
                    :use-state="false"
                    :append-params="appendParams"
                    @row-clicked="onRowClicked">

                <template slot="duplicates" slot-scope="props">
                    <template v-for="dup in props.rowData.duplicates">
                        {{ dup.name }}
                        <a v-if="dup.link" :href="dup.link" target="_blank"><i class="fa fa-external-link"></i></a>
                    </template>
                </template>

            </my-list>

        </div>
        <div class="card-footer">
            <div class="row no-gutters form-buttons">
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                    <button class="btn btn-danger" @click="start"><i class="fa fa-save"></i> شروع</button>
                </div>
                <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                    <button class="btn btn-secondary" @click="cancel">انصراف</button>
                </div>
            </div>

            <div v-if="loadingAjax" class="loading-ajax">در حال ارسال اطلاعات...</div>
        </div>
    </div>
</template>

<script>
    //
    export default {
        components: {},
        name: 'import-products-from-csv',
        data() {
            let self = this;

            return {
                loadingAjax: false,
                filename: '',
                can_upload: true,
                fields: [
                    {
                        name: '__sequence',
                        title: 'ردیف',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: 'name',
                        title: 'نام کالا',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:duplicates',
                        title: 'کالاهای همنام موجود',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                ],
                appendParams: {},
                filters: [],
            };
        },
        props: {
            'init-data': {
                type: Object,
            },
        },
        computed: {
            apiUrl() {
                let self = this;

                return self.$root.siteUrl + 'admin/products/import-from-csv';
            }
        },
        methods: {
            refresh: function () {
                this.$children[0].$refs.vuetable.refresh();
            },
            cancel() {
                let self = this;
                window.location = self.$root.siteUrl + 'admin/products';
            },
            start() {

            },
            upload() {
                let self = this;
                let element = jQuery('input[type="file"]#csv')[0];

                let data = new FormData();
                data.append('csv', element.files[0]);

                self.loadingAjax = true;
                self.can_upload = false;
                axios['post'](self.apiUrl, data)
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.can_upload = true;

                        self.refresh();
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;
                        self.can_upload = true;

                        //self.$root.toastr.error(error.response.data.message);
                    });
            },
            onChange: function (e) {
                if (e.target.files[0])
                    this['filename'] = e.target.files[0].name;
            },
            onRowClicked: function (data, index) {
                let self = this;
                console.log(data);
            },
        },
        mounted() {
            let self = this;

            window.T = this;
        }
    }
</script>
