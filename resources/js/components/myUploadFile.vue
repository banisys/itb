<template>
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
            <div class="form-group row">
                <label for="file" class="col-xl-3 col-lg-3 col-md-4 col-sm-4 col-12 col-form-label"><strong>آپلود فایل</strong></label>
                <div class="col-xl-9 col-lg-9 col-md-8 col-sm-8 col-12">
                    <div class="input-group">
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="file" name="image" @change="onChange">
                            <label class="custom-file-label" for="file">{{ filename }}</label>
                        </div>
                        <div class="input-group-append">
                            <button class="btn btn-success" type="button" @click.prevent="upload">آپلود</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <slot v-if="files1" >
            <div v-for="file in files1" class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-6">
                <div class="card">
                    <div class="card-body">
                        <img :src="file.url" />
                    </div>
                    <div class="card-footer">
                        <button class="btn btn-sm btn-primary" @click.prevent="edit(file)">
                            <i class="fa fa-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" @click.prevent="removeFile(file)">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </slot>

        <div v-if="loadingAjax" class="loading-ajax">{{ loadinAjaxMessage }}</div>
    </div>
</template>

<script>
    import Vue from 'vue';

    import VueSweetAlert from 'vue-sweetalert2';
    Vue.use(VueSweetAlert);

    export default {
        data: function () {
            let self = this;

            return {
                files1: [],
                loadingAjax: false,
                loadinAjaxMessage: 'در حال آپلود...',
                filename: 'انتخاب فایل',
            };
        },
        props: {
            'files': Array,
            'fileable_id': Number,
            'fileable_type': String,
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/files';
            }
        },
        methods: {
            onChange: function (e) {
                if (e.target.files[0])
                    this.filename = e.target.files[0].name;
            },
            removeFile: function (data) {
                let self = this;

                self.$swal({
                    title: 'تصویر، حذف شود؟ آیا مطمئن هستید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، حذف کن!',
                    cancelButtonText: 'انصراف',
                }).then(function () {
                    axios['delete'](self.apiUrl + '/' + data.id)
                        .then(function (response) {
                            self.$root.toastr.success('تصویر، با موفقیت حذف شد.');
                            self.files1 = response.data.files;
                        })
                        .catch(function (error) {
                            if (error.response) {
                                self.$root.toastr.error(error.response.data);
                            }
                        });
                });
            },
            edit: function (data) {
                //console.log(data);
            },
            upload: function (e) {
                let self = this;

                let element = jQuery('input[type="file"]')[0];
                if (!element.files[0])
                    return;
                
                let data = new FormData();
                data.append('fileable_id', self.fileable_id);
                data.append('fileable_type', self.fileable_type);
                data.append('image', element.files[0]);

                self.loadingAjax = true;
                axios['post'](self.apiUrl, data)
                    .then(function (response) {
                        self.files1 = response.data.files;
                        self.loadingAjax = false;
                    })
                    .catch(function (error) {
                        self.$root.toastr.error(error.response.data.message);
                        self.loadingAjax = false;
                    });
            }
        },
        mounted: function () {
            this.files1 = this.files;
        }
    }
</script>
