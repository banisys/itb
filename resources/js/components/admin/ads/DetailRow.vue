<template>
    <my-list model="Ad"
        :api-url="apiUrl"
        :fields="fields"
        :user="user"
        :append-params="appendParams"
        :filters="filters"
        detail-row-component="ad-detail-row"
        :show-params-bar="false">

        <template slot="top" v-if="showTop">

            <template v-if="can('create', 'Ad', user)">
                 <a
                     v-if="appendParams.user_id != ''"
                     class="btn btn-primary float-left"
                     :href="`${apiUrl}/create?user_id=${appendParams.user_id}`">
                        <i class="fa fa-plus"></i>
                        آگهی جدید
                </a>

                <div class="mr-1 float-right">
                    <select class="form-control bg-danger text-white" @change.prevent="rejectAd">
                        <option value="">رد آگهی‌های انتخاب شده به علت...؟</option>
                        <option v-for="rejectReason in rejectReasons" :value="rejectReason">{{ rejectReason }}</option>
                    </select>
                </div>

                <button class="btn btn-success float-right mr-1" @click.prevent="approveAd">تائید آگهی‌های انتخاب شده</button>
            </template>
        </template>

        <template slot="name" slot-scope="props">
            <a v-if="can('update', 'Ad', user)" :href="apiUrl + '/' + props.rowData.id + '/edit'">
                {{ props.rowData.name }}
            </a>
            <slot v-else>{{ props.rowData.name }}</slot>
        </template>

        <div slot="status_confirm" slot-scope="props" :title="statusesConfirm[props.rowData.status_confirm]['title']">
            <i :class="'fa ' + statusesConfirm[props.rowData.status_confirm]['icon'] + ' ' + statusesConfirm[props.rowData.status_confirm]['color']"></i>
            <p :class="'small ' + statusesConfirm[props.rowData.status_confirm]['color']">{{statusesConfirm[props.rowData.status_confirm]['title']}}</p>
        </div>

        <div slot="status" slot-scope="props" :title="statuses[props.rowData.status]['title']">
            <i :class="'fa ' + statuses[props.rowData.status]['icon'] + ' ' + statuses[props.rowData.status]['color']"></i>
            <p :class="'small ' + statuses[props.rowData.status]['color']">{{statuses[props.rowData.status]['title']}}</p>
        </div>

        <div slot="image" slot-scope="props">
            <div class="modal"
                id="adFullInner"
                tabindex="-1"
                role="dialog"
                aria-labelledby="adFullInnerLabel"
                aria-hidden="true">

                <div class="modal-dialog modal-lg" role="ad">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="adFullInnerLabel">تصویر آگهی</h5>
                        </div>
                        <div class="modal-body">
                            <div v-if="adFullLoading == true" class="image-loading spinner-border text-danger" role="status">
                                <span class="sr-only">در حال بارگذاری...</span>
                            </div>

							<div v-show="adFullLoading === false" class="ad-images" dir="ltr" style="direction: ltr">
                                <carousel loop
                                          navigation-enabled
                                          class="ad-images-modal"
                                          :pagination-enabled="false"
                                          :per-page-custom="[[1500, 1], [1300, 1], [1200, 1], [992, 1], [768, 1], [576, 1], [360, 1], [200, 1]]">
                                    <slide v-for="(slide, index) in adFull" :key="index" dir="rtl">
                                        <picture>
                                            <source @load="adFullLoading = false"
                                                    type="image/webp"
                                                    :srcset="slide.url.webp.original"
                                                    alt="تصویر آگهی"
                                                    title="تصویر آگهی"
                                                    style="width: 100%; height: 100%;">
                                            <source @load="adFullLoading = false"
                                                    type="image/jpeg"
                                                    :srcset="slide.url.jpg.original"
                                                    alt="تصویر آگهی"
                                                    title="تصویر آگهی"
                                                    style="width: 100%; height: 100%;">
                                            <img @load="adFullLoading = false"
                                                 :src="slide.url.jpg.original"
                                                 alt="تصویر آگهی"
                                                 style="width: 100%; height: 100%;"
												 loading="lazy">
                                        </picture>
                                    </slide>
                                </carousel>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-dismiss="modal">ببند</button>
                        </div>
                    </div>
                </div>

            </div>
			
			<a v-if="props.rowData.images && props.rowData.images.length" href="#">
                <img :src="props.rowData.images[0].url.webp.tiny"
                     @click.prevent="adFull = props.rowData.images"
                     class="m-1"
                     width="100"
                     height="100"
                     data-toggle="modal" 
                     data-target="#adFullInner"
					 loading="lazy">
            </a>
            <template v-else> - </template>

        </div>

        <template slot="answer_time" slot-scope="props">
            {{ props.rowData.can_answer_from + ' تا ' + props.rowData.can_answer_to }}
        </template>
    </my-list>
</template>

<script>
	import { Carousel, Slide } from 'vue-carousel';
    export default {
        name: 'ad-detail-row',
		components: {Carousel, Slide},
        data() {
            let parentFields = this.$parent.fields;
            let exclusions = ['__sequence', '__slot:custom-actions'];
            let fields = [];
            let self = this;
            parentFields.forEach(function(field, index) {
                if(!exclusions.includes(field.name)) {
                    if(self.rowData.parent_id == null) {
                        field.dataClass = field.dataClass + ' bg-secondary';
                    }
                    fields.push(field);
                }
            });
            return {
                statusesConfirm: {
                    p: {color: 'text-warning', icon: 'fa-clock-o', title: 'در دست بررسی'},
                    r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شد'},
                    c: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شد'},
                },
                statuses: {
                    u: {color: 'text-warning', icon: 'fa-clock-o', title: 'منتشر نشده'},
                    p: {color: 'text-success', icon: 'fa-check-circle', title: 'منتشر شده'},
                    d: {color: 'text-warning', icon: 'fa-file', title: 'پیش نویس'},
                    e: {color: 'text-danger', icon: 'fa-times-circle', title: 'منقضی شده'},
                },
                fields: fields,
                adFullLoading: this.$parent.adFullLoading,
                adFull: this.$parent.adFull,
                showTop: this.$parent.showTop,
                filters: this.$parent.filters,
                appendParams: this.$parent.appendParams,
                user: this.$parent.user,
                apiUrl: this.$parent.apiUrl,
            }
        },
        props: {
            rowData: {
                type: Object,
                required: true
            },
            rowIndex: {
                type: Number
            },
        },
        mounted() {
            this.appendParams.id = this.rowData.id;
            this.appendParams.parent_id = this.rowData.parent_id;
            this.appendParams.page = 1;
        },
    }
</script>
