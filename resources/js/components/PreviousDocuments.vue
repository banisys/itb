<template>
    <div class="border rounded">
        <header class="text-center p-d-header">تاریخچه مدارک</header>
        <div class="table-responsive previous-documents rounded">
            <table class="table table-light table-striped text-center table-img mb-0">
                <thead>
                <tr>
                    <th class="p-2 text-nowrap">مدرک</th>
                    <th class="p-2 text-nowrap">وضعیت</th>
                    <th class="p-2 text-nowrap">تاریخ بارگذاری</th>
                    <th class="p-2 text-nowrap">تصویر</th>
                </tr>
                </thead>
                <tbody>
                <tr v-for="doc in docsHistory">
                    <td class="align-middle p-1 text-nowrap c-text">{{ doc.type }}</td>
                    <td class="align-middle p-1 text-nowrap c-text">
                        <i :class="'fa ' + statuses[doc.status]['icon'] + ' ' + statuses[doc.status]['color']"></i>
                        {{ statuses[doc.status]['title'] }}
                    </td>
                    <td class="align-middle p-1 text-nowrap c-text">{{ doc.created_at }}</td>
                    <td class="align-middle p-1">
                        <img
                            data-toggle="modal"
                            data-target="#documentFull"
                            width="40"
                            height="40"
                            :src="doc.image"
                            @click="documentFull = doc.main_image"
                            alt="مدرک">
                    </td>
                </tr>
                </tbody>
            </table>
            <div
                class="modal"
                id="documentFull"
                tabindex="-1"
                role="dialog"
                aria-labelledby="documentFullLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg text-center" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="documentFullLabel">تصویر مدرک</h5>
                        </div>
                        <div class="modal-body">
                            <div v-if="documentFullLoading == true" class="image-loading spinner-border text-danger"
                                 role="status">
                                <span class="sr-only">در حال بارگذاری...</span>
                            </div>
                            <img
                                v-show="documentFullLoading == false"
                                class="w-100"
                                :src="documentFull"
                                @load="documentFullLoading = false"
                                alt="مدرک">
                        </div>
                        <div class="modal-footer">
                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-dismiss="modal">انصراف
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'previous-documents',
    props: {
        'docs-history': {
            type: Array,
            default() {
                return [];
            }
        }
    },
    data() {
        return {
            documentFull: '#',
            documentFullLoading: true,
            statuses: {
                p: {color: 'text-warning', icon: 'fa-clock-o', title: 'در دست بررسی'},
                r: {color: 'text-danger', icon: 'fa-times-circle', title: 'رد شد'},
                a: {color: 'text-success', icon: 'fa-check-circle', title: 'تائید شد'},
                e: {color: 'text-danger', icon: 'fa-times-circle', title: 'منقضی شد'},
            },
        }
    },
    methods: {
        hideImage() {
            this.documentFullLoading = true;
            this.documentFull = '#';
        }
    },
    mounted() {
        $('#documentFull').on('hidden.bs.modal', this.hideImage);
    }
}
</script>

<style lang="scss" scoped>
.p-d-header {
    font-size: 14px;
    font-weight: bold;
    background-color: #fff !important;
    height: 40px;
    border-top-right-radius: 5px;
    border-top-left-radius: 5px;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
}
.c-text{
    font-size: 13px;
    font-weight: 400;
    background-color: #fff !important;
    height: 40px;
    color: #000;
}
.table-img td img {
    border-radius: 3px;
    //border: 1px solid #999;
    cursor: pointer;
}

.previous-documents {
    //border: 1px solid #a8a8a8;
    header {
        color: #585858;
        //background-color: #515151;
        //border-color: #454d55;
        padding: 10px;
        text-align: center;
        border-top-right-radius: 5px;
        border-top-left-radius: 5px;
        font-size: 15px;
        font-weight: bold;
    }

    thead tr {
        background-color: #f0f0f0;

        th {
            border-bottom: 1px solid #d4d4d4;
        }
    }

    .table-striped tbody tr:nth-of-type(2n+1) {
        background-color: #fff;
    }

    .table-striped tbody tr:nth-of-type(2n) {
        background-color: #fff; //rgba(0, 0, 0, 0.05);
    }

    .table-striped tbody tr:not(:last-of-type) td {
        border-bottom: 1px solid #d4d4d4;
    }
}
</style>
