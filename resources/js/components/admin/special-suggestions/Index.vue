<template>
    <my-list
            model="SpecialSuggestion"
            :api-url="apiUrl"
            :fields="fields"
            :filters="filters"
            search
            :user="user"
            :append-params="appendParams"
            :default-custom-actions="['delete']"
            detail-row-component="special-suggestion-detail-row"
            :show-top-pagination="false"
    >

        <template slot="top">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" @click.prevent="create">
                        افزودن پیشنهاد ویژه جدید
                    </button>
                </div>
            </div>

            <hr/>

            <!-- Modal start -->
            <div class="modal fade" id="specialSuggestionModal" tabindex="-1" role="dialog" aria-labelledby="specialSuggestionModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="specialSuggestionModalLabel"></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <fieldset>
                                <legend>دکمه ها</legend>
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                        <div class="form-group row">
                                            <label for="button1" class="col-sm-3 col-form-label"><strong>دکمه 1 <span
                                                    class="text-danger">*</span></strong></label>
                                            <div class="col-sm-9"><input v-model="form.button1" class="form-control" id="button1"/></div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="button1_link" class="col-sm-3 col-form-label"><strong>لینک 1 <span
                                                    class="text-danger">*</span></strong></label>
                                            <div class="col-sm-9"><input v-model="form.button1_link" class="form-control en"
                                                                         id="button1_link"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                                        <div class="form-group row">
                                            <label for="button2" class="col-sm-3 col-form-label"><strong>دکمه 2 <span
                                                    class="text-danger">*</span></strong></label>
                                            <div class="col-sm-9"><input v-model="form.button2" class="form-control" id="button2"/></div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="button2_link" class="col-sm-3 col-form-label"><strong>لینک 2 <span
                                                    class="text-danger">*</span></strong></label>
                                            <div class="col-sm-9"><input v-model="form.button2_link" class="form-control en"
                                                                         id="button2_link"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </fieldset>

                            <fieldset>
                                <legend>محدودیت زمانی</legend>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><strong>تاریخ شروع <span
                                            class="text-danger">*</span></strong></label>
                                    <div class="col-sm-9">
                                        <date-picker v-model="form.start_at" type="datetime"
                                                     :jumpMinute="5" round-minute></date-picker>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><strong>تاریخ پایان <span
                                            class="text-danger">*</span></strong></label>
                                    <div class="col-sm-9">
                                        <date-picker v-model="form.end_at" type="datetime"
                                                     :jumpMinute="5" round-minute></date-picker>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend>قیمت</legend>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group row">
                                            <label for="price" class="col-sm-6 col-form-label"><strong>قیمت اصلی <span
                                                    class="text-danger">*</span></strong></label>
                                            <div class="col-sm-6">
                                                <input min="0" placeholder="قیمت اصلی" id="price" type="number"
                                                       v-model="form.price"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group row">
                                            <label for="price_with_discount" class="col-sm-6 col-form-label"><strong>قیمت با تخفیف
                                                <span class="text-danger">*</span></strong></label>
                                            <div class="col-sm-6">
                                                <input min="0" placeholder="قیمت با تخفیف" id="price_with_discount" type="number"
                                                       v-model="form.price_with_discount"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset>
                                <legend>تصویر <span class="text-danger">*</span></legend>
                                <div class="row">
                                    <div class="col-sm-7">
                                        <div class="form-group row">
                                            <label for="specialsuggestion-image-link" class="col-sm-3 col-form-label"><strong>لینک
                                                تصویر</strong></label>
                                            <div class="col-sm-9"><input v-model="form.link" class="form-control"
                                                                         id="specialsuggestion-image-link"/></div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="specialsuggestion-image-link-target" class="col-sm-3 col-form-label"><strong>نوع
                                                بازشدن لینک</strong></label>
                                            <div class="col-sm-9">
                                                <select v-model="form.link_target" placeholder="نوع بازشدن لینک"
                                                        id="specialsuggestion-image-link-target" class="form-control">
                                                    <option value="">عادی</option>
                                                    <option value="_blank">در تب جدید</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="specialsuggestion-image-alt" class="col-sm-3 col-form-label"><strong>متن
                                                جایگزین</strong></label>
                                            <div class="col-sm-9"><input v-model="form.alt" class="form-control"
                                                                         id="specialsuggestion-image-alt"/></div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="specialsuggestion-image-title" class="col-sm-3 col-form-label"><strong>عنوان
                                                تصویر</strong></label>
                                            <div class="col-sm-9"><input v-model="form.title" class="form-control"
                                                                         id="specialsuggestion-image-title"/></div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="specialsuggestion-image-rel" class="col-sm-3 col-form-label"><strong>روبوتها</strong></label>
                                            <div class="col-sm-9">
                                                <select v-model="form.rel" placeholder="روبوتها" id="specialsuggestion-image-rel" class="form-control">
                                                    <option value=""></option>
                                                    <option value="nofollow">nofollow</option>
                                                    <option value="noopener">noopener</option>
                                                    <option value="nofollow noopener">nofollow noopener</option>
                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-sm-5">
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file" @change="onFileChange" class="custom-file-input" id="specialsuggestion-image">
                                                <label class="custom-file-label" for="specialsuggestion-image">{{ filename }}</label>
                                            </div>
                                        </div>

                                        <img v-if="active && active.image" style="margin:20px auto 0 auto;display:block;" :src="active.image.url['small']" />
                                    </div>
                                </div>
                            </fieldset>


                            <fieldset>
                                <legend>سایر</legend>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group row">
                                            <label for="specialsuggestion-ordering" class="col-sm-6 col-form-label"><strong>ترتیب
                                                نمایش </strong></label>
                                            <div class="col-sm-6">
                                                <input min="0" placeholder="ترتیب نمایش" id="specialsuggestion-ordering" type="number"
                                                       v-model="form.ordering"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label"><strong>وضعیت <span class="text-danger">*</span></strong></label>
                                            <div class="col-sm-9">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="custom-control custom-radio">
                                                            <input id="specialsuggestion-published"
                                                                   v-model="form.status"
                                                                   type="radio" value="p"
                                                                   class="custom-control-input"> <label
                                                                for="specialsuggestion-published"
                                                                class="custom-control-label text-success">منتشر شده</label></div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="custom-control custom-radio">
                                                            <input id="specialsuggestion-unpublished"
                                                                   v-model="form.status"
                                                                   type="radio" value="u"
                                                                   class="custom-control-input"> <label
                                                                for="specialsuggestion-unpublished"
                                                                class="custom-control-label text-danger">عدم انتشار</label></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group row">
                                            <label for="description" class="col-sm-3 col-form-label"><strong>توضیحات</strong></label>
                                            <div class="col-sm-9"><textarea v-model="form.description" class="form-control"
                                                                            id="description"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group row">
                                            <label for="note" class="col-sm-3 col-form-label"><strong>توضیحات ادمین</strong></label>
                                            <div class="col-sm-9"><textarea v-model="form.note" class="form-control"
                                                                            id="note"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-danger" data-dismiss="modal">انصراف</button>
                            <button class="btn btn-primary" @click.prevent="submit">تایید</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal end -->


            <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
        </template>

        <template slot="image" slot-scope="props">
            <img v-if="props.rowData.image" :src="props.rowData.image.url['tiny']" class="icon-image" />
        </template>


        <template slot="start_at" slot-scope="props">
            {{ props.rowData.start_at }}
        </template>

        <template slot="end_at" slot-scope="props">
            {{ props.rowData.end_at }}
        </template>

        <template slot="publish" slot-scope="props">
            <a v-if="can('status')" href="#"
               :class="'custom-actions btn btn-sm ' + statuses[props.rowData.status]['color']"
               @click.prevent="publishItem(props.rowData, props.rowIndex)">
                <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
            </a>
            <span v-else :class="'custom-actions btn btn-sm disabled ' + statuses[props.rowData.status]['color']">
                    <i :class="'fa ' + statuses[props.rowData.status]['icon']"></i>
                </span>
        </template>

        <template v-if="can('update')" slot="custom-actions" class="custom-actions" slot-scope="props">
            <button class="btn btn-sm btn-primary" title="ویرایش"
                    @click.prevent="edit(props.rowData, props.rowIndex)">
                <i class="fa fa-pencil"></i></button>
        </template>

    </my-list>
</template>

<script>
    import Vue from 'vue';

    import SpecialSuggestionDetailRow from './DetailRow';

    Vue.component('special-suggestion-detail-row', SpecialSuggestionDetailRow);

    export default {
        components: {
            datePicker: () => import('vue-persian-datetime-picker'),
        },
        data: function () {
            let self = this;

            return {
                loadingAjax: false,
                active: null,
                filename: '',
                statuses: {
                    'p': {color: 'btn-success', icon: 'fa-check-circle'},
                    'u': {color: 'btn-danger', icon: 'fa-times-circle'},
                },
                form: {
                    id: 0,
                    widget_id: self.widgetId,
                    button1: '',
                    button1_link: '',
                    button2: '',
                    button2_link: '',
                    ordering: 0,
                    start_at: '',
                    end_at: '',
                    price: 0,
                    price_with_discount: 0,
                    description: '',
                    note: '',
                    status: 'u',
                    image: null,
                    link: '',
                    link_target: '',
                    alt: '',
                    title: '',
                    rel: '',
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
                        name: '__slot:image',
                        title: '',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: 'note',
                        title: 'توضیحات ادمین',
                        sortField: 'note',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'button1',
                        title: 'لینک 1',
                        sortField: 'button1',
                        titleClass: 'text-left',
                        dataClass: 'text-left',
                    },
                    {
                        name: 'button2',
                        title: 'لینک 2',
                        sortField: 'button2',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:start_at',
                        title: 'تاریخ شروع',
                        sortField: 'start_at',
                        titleClass: 'text-left',
                        dataClass: 'text-center en',
                    },
                    {
                        name: '__slot:end_at',
                        title: 'تاریخ پایان',
                        sortField: 'end_at',
                        titleClass: 'text-left',
                        dataClass: 'text-center en',
                    },
                    {
                        name: 'ordering',
                        title: 'ترتیب',
                        sortField: 'ordering',
                        titleClass: 'text-left',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:publish',
                        title: 'انتشار',
                        sortField: 'status',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-center',
                        width: '70px',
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
                appendParams: {widget_id: self.widgetId, status: ''},
                filters: [
                    {
                        name: 'status',
                        label: 'وضعیت انتشار',
                        options: function () {
                            return [
                                {text: 'منتشر شده', value: 'p'},
                                {text: 'منتشر نشده', value: 'u'}
                            ];
                        }
                    },
                ],
            };
        },
        props: {
            'user': {
                type: Object,
                required: true
            },
            'widget-id': {
                type: Number,
                required: true
            },
        },
        watch: {
            active: function () {
                let self = this;

                console.log('active changed!');
                if (self.active === null || self.active === '') {
                    self.form.id = 0;
                    self.form.button1 = '';
                    self.form.button1_link = '';
                    self.form.button2 = '';
                    self.form.button2_link = '';
                    self.form.ordering = 0;
                    self.form.start_at = '';
                    self.form.end_at = '';
                    self.form.price = 0;
                    self.form.price_with_discount = 0;
                    self.form.description = '';
                    self.form.note = '';
                    self.form.status = 'u';

                    self.form.image = null;
                    self.form.link = '';
                    self.form.link_target = '';
                    self.form.alt = '';
                    self.form.title = '';
                    self.form.rel = '';
                }
                else {
                    self.form.id = self.active.id;
                    self.form.button1 = self.active.button1;
                    self.form.button1_link = self.active.button1_link;
                    self.form.button2 = self.active.button2;
                    self.form.button2_link = self.active.button2_link;
                    self.form.ordering = self.active.ordering;
                    self.form.start_at = self.active.start_at;
                    self.form.end_at = self.active.end_at;
                    self.form.price = self.active.price;
                    self.form.price_with_discount = self.active.price_with_discount;
                    self.form.description = self.active.description;
                    self.form.note = self.active.note;
                    self.form.status = self.active.status;

                    self.form.image = null;
                    if (self.active.image) {
                        self.form.link = self.active.image.link;
                        self.form.link_target = self.active.image.link_target;
                        self.form.alt = self.active.image.alt;
                        self.form.title = self.active.image.title;
                        self.form.rel = self.active.image.rel;
                    }
                    else {
                        self.form.link = '';
                        self.form.link_target = '';
                        self.form.alt = '';
                        self.form.title = '';
                        self.form.rel = '';
                    }
                }
            }
        },
        methods: {
            refresh: function () {
                this.$children[0].$refs.vuetable.refresh();
                this.active = null;
            },
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
            onFileChange(e) {
                let self = this;

                if (e.target.files[0])
                    this.filename = e.target.files[0].name;

                let files = e.target.files || e.dataTransfer.files;
                if (!files.length)
                    return;

                self.form.image = files[0];
            },
            create: function () {
                let self = this;
                self.active = '';

                $('#specialsuggestion-image')[0].value = '';
                self.filename = '';

                $('#specialSuggestionModal').modal();

                window.setTimeout(function () {
                    self.active = null;
                }, 100);
            },
            edit: function (data, index) {
                let self = this;
                self.active = data;

                $('#specialSuggestionModal').modal();
            },
            store: function () {
                let self = this;

                if (!self.form.image) {
                    self.$swal({title: 'لطفا یک تصویر انتخاب کنید!', icon: 'error', confirmButtonText: 'بستن'})
                    return;
                }

                // Request//
                let data = new FormData();
                for (let attr in self.form) {
                    data.append(attr, self.form[attr]);
                }

                self.loadingAjax = true;
                axios['post'](self.apiUrl, data)
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.refresh();
                        $('#specialSuggestionModal').modal('hide');
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;
                        self.$swal({title: 'متاسفانه یک خطا رخ داد!', icon: 'error', confirmButtonText: 'دوباره سعی می کنم!'})
                    });
            },
            update: function () {
                let self = this;

                // Request//
                let data = new FormData();
                for (let attr in self.form) {
                    data.append(attr, self.form[attr]);
                }


                self.loadingAjax = true;
                axios['post'](self.apiUrl + '/' + self.form.id, data)
                    .then(function (response) {
                        self.loadingAjax = false;
                        self.refresh();
                        $('#specialSuggestionModal').modal('hide');
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;
                        self.$swal({title: 'متاسفانه یک خطا رخ داد!', icon: 'error', confirmButtonText: 'دوباره سعی می کنم!'})
                    });
            },
            submit: function () {
                let self = this;

                if (!self.form.button1 || !self.form.button1_link || !self.form.button2 || !self.form.button2_link ||
                    !self.form.status || !self.form.start_at || !self.form.end_at ||
                    !self.form.price || !self.form.price_with_discount) {
                    self.$swal({title: 'تکمیل فیلدهای ستاره دار الزامی است!', icon: 'error', confirmButtonText: 'بستن'})
                    return;
                }


                if (self.form.id === 0) {
                    return self.store();
                }
                else {
                    return self.update();
                }
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/special-suggestions';
            },
        },
        created: function () {
            //window.SS = this;
        },
        mounted: function () {
            let self = this;

            self.appendParams.widget_id = self.widgetId;
            //console.log(self.appendParams);
        }
    }
</script>
