<template>
    <div class="card">
        <div class="card-header">
            <a :class="'btn btn-primary btn-lg float-right ' + (startState ? 'disabled': '')" href="#" @click.prevent="start">Start</a>
            <a :class="'btn btn-danger btn-lg float-right ' + (startState ? '': 'disabled')" href="#" @click.prevent="stop">Stop</a>
            <a :class="'btn btn-info btn-lg float-right ' + (startState ? 'disabled': '')" href="#" @click.prevent="makeUpdate">Make Update</a>
        </div>
        <div class="card-body">
            <div class="row" dir="ltr" style="text-align:left;">
                <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
                    <div class="inline field row no-gutters custom-control custom-checkbox">
                        <slot v-for="model in all_models">
                            <label class="col-md-9" :for="model"><strong>{{ model }}</strong></label>
                            <span class="col-md-3">
                                <input :value="model" type="checkbox" class="custom-control-input"
                                       :disabled="startState ? 'disabled' : false"
                                       v-model="models"
                                       :id="model">
                                <label :for="model" class="custom-control-label"></label>
                            </span>
                        </slot>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
                    <pre class="cmd" v-html="result"></pre>
                </div>
            </div>
        </div>

        <div v-if="loadingAjax" class="loading-ajax">در حال انتقال اطلاعات...</div>
    </div>
</template>

<script>
    export default {
        components: {

        },
        data: function () {
            let self = this;

            return {
                startState: false,
                result: '',
                loadingAjax: false,
                all_models: [
                    'Cameras'
                    //'ProductsCreatedByFromOldLogs',
                    //'ProductsUpdatedByFromOldLogs'
                    //'RegenerateProductsContentThumbnails',
                    //'CorrectResponsiveImagesProductsContent',
                    //'CorrectSRLinksProblem',
                    //'ReportSRLinksProblem',
                    //'lowercaseLinks',
                    //'MessagesGroups',
                    /*'State',
                    'City',
                    'User',
                    'Comment',
                    'Message',
                    'Category',
                    'Brand',
                    'BrandCategory',
                    'Guaranty',
                    'GuarantyImage',
                    'Product',
                    'ProductImage',
                    'DownloadProductImages',
                    'ProductContentImages',
                    'Bank',
                    'Tag',
                    'LinkCategory',
                    'Seller',
                    'SellerImages',
                    'Payment',
                    'CField',

                    'Link',
                    'Page',
                    'Price',
                    'BannerService',
                    'MembershipService',
                    'SellersSeo',

                    'CategoryCField',
                    'CFieldProduct',
                    'CFieldUpgrade',

                    'WTags',
                    'WPosts',
                    'WPostsImages',
                    'WPostRedirects',
                    'WPostImageCorrection',
                    'WPostPageTitle',
                    'WImageAltTitleCaption',
                    'WComment',*/
                ],
                models: [],
            };
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/migration/start';
            }
        },
        watch: {
            models: function () {
                this.startState = false;
                this.result = '';
            }
        },
        methods: {
            makeUpdate () {
                let self = this;
                self.loadingAjax = true;
                self.startState = true;
                self.result = '';


                axios['post'](self.$root.siteUrl + 'admin/migration/make-update')
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.startState = false;
                        self.result = '<p class="bg-success">Success!\n</p>' + response.data.message;

                        console.log(response);
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;
                        self.startState = false;
                        self.result = '<p class="bg-danger">Error!\n</p>';

                        //console.log(error);
                        if (error.response) {
                            console.log(error.response);
                            self.result += '<p class="bg-danger">Error: ' + error.response.data +
                                '\nUnsuccessfull with some errors!</p>';
                        }
                    });
            },
            stop: function () {
                this.startState = false;
            },
            start: function () {
                let self = this;

                self.loadingAjax = true;
                self.startState = true;
                this.result = '';

                window.setTimeout(function () {
                    self.result += '<p class="bg-info">Please do not close this window, until see an error or success message!<p>';

                    window.setTimeout(function () {
                        self.result += 'Starting migration from mssql server to mysql... \n';
                        self.migrateModel(self.models[0], 1);
                    }, 500);

                }, 500);
            },
            migrateModel: function (model, page) {
                let self = this;

                if (!self.startState) {
                    self.result += '<p class="bg-danger">Canceled by user!</p>';
                    self.loadingAjax = false;
                    self.startState = false;
                    return false;
                }

                if (!model) {
                    self.result += '<p class="bg-success">Successfully done!</p>';
                    self.loadingAjax = false;
                    self.startState = false;
                    //self.models = [];
                    return false;
                }

                if (page === 1)
                    self.result += '\nBegin migration: [' + model + ']...';

                let params = {page: page};
                if (model === 'WTags' || model === 'WPosts' || model === 'WPostsImages' ||
                    model === 'WPostRedirects' || model === 'WPostImageCorrection' ||
                    model === 'WPostPageTitle' || model === 'WImageAltTitleCaption' ||
                    model === 'WComment') {
                    params['wp'] = 1;
                }
                axios['post'](self.apiUrl, {model: model}, {params: params})
                    .then(function (response) {
                        /////window.setTimeout(function () {
                            //console.log(response.data);
                            if (response.data && response.data.page) {
                                self.result += '.';
                                self.migrateModel(model, response.data.page);
                            }
                            else {
                                self.result += '\nFinish migration: [' + model + ']\n' +
                                    'Migrateion of [' + model + '] successfully done.\n';
                                model = self.models[self.models.indexOf(model) + 1];
                                self.migrateModel(model, 1);
                            }

                        //}, 500);
                    })
                    .catch(function (error) {
                        if (error.response) {
                            console.log(error.response);
                            self.result += '<p class="bg-danger">Error: ' + error.response.data +
                                '\nUnsuccessfull with some errors!</p>';

                            self.loadingAjax = false;
                            self.startState = false;
                        }
                    });
            },
        },
        created: function () {
            //window.TEST = this;
        }
    }
</script>

<style scoped>
.spinner {
    height: 0 !important;
    margin-top: 132px !important;
}
</style>
