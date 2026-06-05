<template>
    <div>
        <div
            class="modal"
            id="documentFullChild"
            tabindex="-1"
            role="dialog"
            aria-labelledby="documentFullChildLabel"
            aria-hidden="true">

            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="documentFullChildLabel">تصویر مدرک</h5>
                    </div>
                    <div class="modal-body text-center">
                        <div v-if="documentFullChildLoading === true" class="image-loading spinner-border text-danger" role="status">
                            <span class="sr-only">در حال بارگذاری...</span>
                        </div>
                        <img v-show="documentFullChildLoading === false"
                             class="w-100 mb-3"
                             :src="documentFullChild"
                             @load="documentFullChildLoading = false"
                             alt="مدرک">

                        <template v-if="documentFullChildLoading === false">
                            <template v-if="docType === 'national_card'">
                                <input class="form-control" type="text" v-model="extraValue[0]" maxlength="10">
                            </template>
                            <template v-else-if="docType === 'address_document'">
                                <textarea class="form-control" v-model="extraValue[0]" rows="1">{{extraValue[0]}}</textarea>
                            </template>
                            <template v-else-if="docType === 'business_license'">
                                <date-picker input-format="YYYY-MM-DD"
                                             format="jYYYY/jMM/jDD"
                                             v-model="extraValue[0]"
                                             input-class="text-center ltr vpd-main-input">
                                </date-picker>
                            </template>

                            <template v-else-if="docType === 'agency'">
                                <div class="row">
                                    <div class="col-md-4">
                                        <date-picker input-format="YYYY-MM-DD"
                                                     format="jYYYY/jMM/jDD"
                                                     v-model="extraValue[2]"
                                                     input-class="text-center ltr vpd-main-input">
                                        </date-picker>
                                    </div>
                                    <div class="col-md-4">
                                        <input class="form-control"
                                               type="text"
                                               placeholder="دارای نمایندگی "
                                               v-model="extraValue[1]">
                                    </div>
                                    <div class="col-md-4">
                                        <input class="form-control"
                                               type="text"
                                               placeholder="مثلا: LG"
                                               v-model="extraValue[0]">
                                    </div>
                                </div>
                            </template>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button"
                                class="btn btn-secondary"
                                data-dismiss="modal">ببند</button>
                    </div>
                </div>
            </div>

        </div>
        <my-list
            model="UserAction"
            :api-url="apiUrl"
            :fields="fields"
            :append-params="appendParams"
            :show-params-bar="false">

            <div slot="image" slot-scope="props">
                <a href="#">
                    <img :src="documentPath + props.rowData.actionable.id + '?s=tm'"
                         data-toggle="modal"
                         data-target="#documentFullChild"
                         @click.prevent="showImage(props.rowData.actionable)">
                </a>
            </div>

        </my-list>
    </div>
</template>

<script>
    export default {
        name: 'document-detail-row',
        data() {
            let self = this;
            return {
                documentFullChild: '#',
                documentFullChildLoading: true,
                documentPath: '/admin/documents/image/',
                documentTypes: {
                    'national_card': 'کارت ملی مسئول فروش',
                    'business_license': 'جواز کسب یا روزنامه رسمی',
                    'address_document': 'اجاره نامه، سند مالکیت',
                    'agency': 'مجوز نمایندگی',
                },
                statuses: {
                    p: {color: 'text-warning', icon: 'fa-clock-o', title: 'در دست بررسی'},
                    r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شد'},
                    a: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شد'},
                    e: {color: 'text-danger', icon: 'fa-times-circle', title: 'منقضی شد'},
                },
                actions: {
                    created: 'ایجاد شد',
                    updated: 'بروزرسانی شد',
                    deleted: 'حذف شد',
                    approved: 'تائید شد',
                    rejected: 'رد شد',
                },
                apiUrl: `${this.$root.siteUrl}admin/user-actions`,
                fields: [{
                    name: '__sequence',
                    title: 'ردیف',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                }, {
                    name: 'actionable.type',
                    title: 'نوع مدرک',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    callback(val) {
                        return self.documentTypes[val];
                    }
                }, {
                    name: '__slot:image',
                    title: 'تصویر مدرک',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                }, {
                    name: 'action',
                    title: 'عملیات',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    callback(val) {
                        return self.actions[val];
                    }
                }, {
                    name: 'created_at',
                    title: 'در تاریخ',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                }, {
                    name: 'id',
                    title: 'شناسه',
                    titleClass: 'text-center',
                    dataClass: 'text-center',
                    width: '1%',
                }],
                extraKey: [],
                extraValue: [],
                docType: '',
                appendParams: {actionable_ids: []},
            }
        },
        props: {
            rowData: {
                type: Object,
                required: true
            },
            rowIndex: {
                type: Number
            }
        },
        methods: {
            showImage(rD) {
                this.documentFullChildLoading = true;
                this.documentFullChild = this.documentPath + rD.id;
                this.docType = rD.type;
                let extra = rD.extra;
                try {extra = JSON.parse(extra)} catch(e) {}
                this.extraKey = [];
                this.extraValue = [];

                if(this.docType === 'agency') {
                    if(this.extraKey[0] === undefined) {
                        this.extraKey[0] = 'agency_name';
                        this.extraValue[0] = '';
                    }
                    if(this.extraKey[1] === undefined) {
                        this.extraKey[1] = 'agency_text';
                        this.extraValue[1] = '';
                    }
                }

                for(let [key, value] of Object.entries(extra)) {
                    if(key === 'agency_name') {
                        this.extraValue[0] = value;
                    } else if(key === 'agency_text') {
                        this.extraValue[1] = value;
                    } else {
                        this.extraKey.push(key);
                        this.extraValue.push(value);
                    }
                }
            },
            can: function (action, model, user) {
                return this.$root.can(action, model, user);
            },
            hideImage() {
                this.documentFull = '#';
                this.documentFullLoading = true;
            },
        },
        mounted() {
            $('#documentFull').on('hidden.bs.modal', this.hideImage);
            let related = this.rowData.related;
            let actionableIds = []
            for(let r = 0; r < related.length; r++) {
                actionableIds.push(related[r].id);
            }
            this.appendParams['actionable_ids'] = actionableIds;
            this.appendParams['actionable_type'] = 'document';
        }
    }
</script>

<style scoped>
    .modal-footer select {
        width: 25%;
        margin-right: 5px !important;
    }
    .modal-footer .btn-success {
        margin: 0 !important;
    }
</style>
