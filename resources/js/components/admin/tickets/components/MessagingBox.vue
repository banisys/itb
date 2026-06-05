<template>
    <div>
        <div v-if="loading" class="loading-ajax">در حال بارگذاری...</div>
        <div
            class="modal fade"
            :id="`ticketModal`"
            tabindex="-1"
            role="dialog"
            :aria-labelledby="`ticketModalLabel`"
            aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content overflow-auto" v-if="currentTicket">
                    <div class="modal-header">
                        <div class="modal-title" :id="`ticketModalLabel`">
                            <template>
                                <h5>
                                    عنوان:
                                    {{ currentTicket.subject }}
                                </h5>
                                فروشنده:
                                {{ currentTicket.name }}
                                <template v-if="currentTicket.owner_type === 'seller'">
                                    {{ currentTicket.store_info.store_name }}
                                </template>
                            </template>
                        </div>
                    </div>
                    <div class="modal-body mx-auto w-100">
                        <div class="w-100 d-flex justify-content-between align-items-center mb-3">
                            <div
                                class="text-secondary d-flex align-items-center justify-content-between">
                                <h5 class="m-0">
                                    نمایش:
                                </h5>
                                &nbsp;
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex justify-content-between align-items-center mr-3">
                                        <input type="radio" id="om" value="om" v-model="showType"/>
                                        &nbsp;
                                        <label class="m-0" for="om"> پیام</label>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mr-3">
                                        <input type="radio" id="mixed" value="mixed" v-model="showType"/>
                                        &nbsp;
                                        <label class="m-0" for="mixed">پیام و تاریخچه</label>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mr-3">
                                        <input type="radio" id="oh" value="oh" v-model="showType"/>
                                        &nbsp;
                                        <label class="m-0" for="oh"> تاریخچه</label>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <button @click="onC()" class="btn btn-secondary"
                                        :disabled="currentTicketStatus === 'c'">
                                    تغییر وضعیت به بسته شده
                                </button>
                                <button @click="onUI()" class="btn investigation-btn ml-2"
                                        :disabled="currentTicketStatus === 'ui'">
                                    تغییر وضعیت به در
                                    حال بررسی
                                </button>
                            </div>
                        </div>
                        <template>
                            <div class="textarea-box position-relative">


                                <tinymce
                                    v-if="showTinyMce"
                                    @keyup.enter="onReply"
                                    :id="'ticketing-description'"
                                    v-model="text"
                                    :value="text"
                                    :height="250">
                                </tinymce>


                                <div @click="onReply"
                                     class="send-btn position-absolute d-flex justify-content-center align-items-center">
                                    ارسال کن
                                </div>
                            </div>
                            <div class="invalid-feedback">
                                <div v-if="errors.hasErrors('text')">
                                    {{ errors.first('text') }}
                                </div>
                            </div>
                            <div class="w-100 chats-box">
                                <template v-if="messages.length" v-for="message in messages">
                                    <template v-if="message.log">
                                        <div class="w-100 log-box">
                                            <div class="row">
                                                <div class="mt-2 col-xx-6 col-xl-6 col-md-12 col-tm-12">
                                                    <div class="details-box w-100 d-flex align-items-center">
                                                        <div>عامل</div>
                                                        <div>
                                                            {{ message.data.changer }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-2 col-xx-6 col-xl-6 col-md-12 col-tm-12">
                                                    <div class="details-box w-100 d-flex align-items-center">
                                                        <div>دپارتمان فعلی</div>
                                                        <div>
                                                            {{ message.data.department }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="mt-2 col-xx-6 col-xl-6 col-md-12 col-tm-12">
                                                    <div class="details-box w-100 d-flex align-items-center">
                                                        <div>تاریخ ایجاد</div>
                                                        <div><span dir="ltr">{{ message.data.created_at }}</span></div>
                                                    </div>
                                                </div>
                                                <div class="mt-2 col-xx-6 col-xl-6 col-md-12 col-tm-12">
                                                    <div class="details-box w-100 d-flex align-items-center">
                                                        <div>وضعیت تیکت</div>
                                                        <div>{{ statuses[message.data.status]['text'] }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="mt-2 col-sm-12">
                                                    <div class="details-box w-100 d-flex align-items-center">
                                                        <div>توضیحات</div>
                                                        <div><span dir="ltr">{{ message.data.explain }}</span></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                    <template v-else>
                                        <div class="chat-box w-100 d-flex mb-3"
                                             :class="message.data.own ? 'own-chat-box' : 'other-chat-box'">
                                            <div class="text-box">
                                                <div class="text-content-box position-relative">
                                                    <span v-html="message.data.text"></span>
                                                    <span class="position-absolute time-box">
                <template v-if="message.data.sender">
                    {{ message.data.sender }}
                  <template v-if="!message.data.own">
                    به
                  </template>
                  <template v-else>
                  |
                  </template>
                  {{ message.data.department }}

                  |
                </template>
                <span class="num-fa" dir="ltr">
                  {{ message.data.created_at }}
                </span>
              </span>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </template>
                                <div class="w-100 text-center"
                                     v-if="currentResFullData && currentResFullData.lastPage > currentPage">
                                    <button class="show-more btn" @click="showMore()">نمایش بیشتر</button>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="modal-footer  w-100">
                        <div class="row w-100">
                            <div class="col-sm-4">
                                <select class="form-select form-control" v-model="department_id">
                                    <option value="null" disabled selected>انتخاب دپارتمان</option>
                                    <option v-if="department.value !== currentDepartmentId"
                                            v-for="department in departments"
                                            :value="department.value">
                                        {{ department.text }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <input v-model="referExplain" type="text" class="form-control" placeholder="توضیحات">
                            </div>
                            <div class="col-sm-2 d-flex align-items-center">
                                <button class="btn btn-primary" @click="onRefer()">ارجاع بده</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";
import errorbag from "../../../../errorbag";
import tinymce from "@/js/components/tinymce/myTinyMceEditor.vue";
export default {
    props: ['currentTicket', 'departments'],
    components: {
        tinymce
    },
    data() {
        return {
            showTinyMce: false,
            showType: 'om', //om => only-message //oh => only-history //mixed
            withHistory: false,
            currentTicketStatus: null,
            currentDepartmentId: null,
            /***********/
            messages: [],
            currentPage: 1,
            department_id: "null",
            referExplain: null,
            //<===show more
            statuses: {
                wa: {
                    explain: 'waiting for an answer',
                    color: '#ff333b',
                    text: 'در انتظار پاسخ'
                },
                ui:
                    {
                        explain: 'under investigation',
                        color: '#f67d04',
                        text: 'در حال بررسی'
                    },
                cr:
                    {
                        explain: 'customer response',
                        color: '#0282b2',
                        text: 'پاسخ مشتری'
                    },
                a:
                    {
                        explain: 'answered',
                        color: '#02a52c',
                        text: 'پاسخ داده شده'
                    },
                c:
                    {
                        explain: 'closed',
                        color: '#8b8b8b',
                        text: 'بسته شده'
                    },
            },
            loading: false,
            text: null,
            errors: new errorbag,
            chatId: null,
            currentResFullData: null,
        }
    },
    name: "messagingBox",
    methods: {
        show() {
            this.text = null;
            this.showTinyMce = false;
            setTimeout(() => {
                this.showTinyMce = true;
            }, 500)
            $('#ticketModal').modal('show');
        },
        onRefer() {
            this.$swal({
                title: 'آیا مایل به ارجاع گفتگو به دپارتمانی دیگر هستید؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، ارجاع بده!',
                cancelButtonText: 'انصراف',
            }).then(async (result) => {
                if (result.value) {
                    this.loading = true;
                    await axios.post(this.$root.siteUrl + 'admin/ticket/' + this.currentTicket.id + '/refer', {
                        'ticketing_group_id': this.department_id === 'null' ? null : this.department_id,
                        'explain': this.referExplain
                    }).then(() => {
                        this.currentDepartmentId = this.department_id;
                        this.loading = false;
                        this.currentTicketStatus = 'ui';
                        this.onMessages();
                        this.$emit('refresh');
                    }).catch((error) => {
                        this.loading = false;
                        if (error.response && error.response.status === 422) {
                            const errors = error.response.data.errors;
                            this.errors.setErrors(errors);
                        } else if (error.response.status === 403 || error.response.status === 500) {
                            this.$root.$data.toastr.error(error.response.data.message);
                        } else {
                            this.$root.$data.toastr.error('خطا در انجام عملیات!');
                        }
                    });
                }
            });
        },

        onUI() {
            this.$swal({
                title: 'آیا مایل به تغییر وضعیت تیکت به در حال بررسی هستید؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، تغییر بده!',
                cancelButtonText: 'انصراف',
            }).then(async (result) => {
                if (result.value) {
                    this.errors.clearAll();
                    this.loading = true;
                    await axios.post(this.$root.siteUrl + 'admin/ticket/' + this.currentTicket.id + '/status', {status: 'ui'})
                        .then((res) => {
                            this.loading = false;
                            this.currentTicketStatus = 'ui';
                            this.onMessages();
                            this.$emit('refresh');
                        }).catch((error) => {
                            this.loading = false;
                            if (error.response && error.response.status === 422) {
                                const errors = error.response.data.errors;
                                this.errors.setErrors(errors);
                            } else if (error.response.status === 403 || error.response.status === 500) {
                                this.$root.$data.toastr.error(error.response.data.message);
                            } else {
                                this.$root.$data.toastr.error('خطا در انجام عملیات!');
                            }
                        });
                }
            });
        },

        onC() {
            this.$swal({
                title: 'آیا مایل به تغییر وضعیت تیکت به بسته شده هستید؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، تغییر بده!',
                cancelButtonText: 'انصراف',
            }).then(async (result) => {
                if (result.value) {
                    this.errors.clearAll();
                    this.loading = true;
                    await axios.post(this.$root.siteUrl + 'admin/ticket/' + this.currentTicket.id + '/status', {status: 'c'})
                        .then((res) => {
                            this.loading = false;
                            this.currentTicketStatus = 'c';
                            this.onMessages();
                            this.$emit('refresh');
                        }).catch((error) => {
                            this.loading = false;
                            if (error.response && error.response.status === 422) {
                                const errors = error.response.data.errors;
                                this.errors.setErrors(errors);
                            } else if (error.response.status === 403 || error.response.status === 500) {
                                this.$root.$data.toastr.error(error.response.data.message);
                            } else {
                                this.$root.$data.toastr.error('خطا در انجام عملیات!');
                            }
                        });
                }
            });
        },

        showMore() {
            this.currentPage += 1;
            this.onMessages();
        },

        async onReply() {
            this.errors.clearAll();
            this.loading = true;
            axios.post(this.$root.siteUrl + 'admin/ticket/' + this.currentTicket.id + '/reply', {text: this.text})
                .then(() => {
                    this.loading = false;
                    this.text = null;
                    this.currentPage = 1;
                    this.currentTicketStatus = 'a';
                    this.$emit('refresh');
                    this.onMessages();
                })
                .catch((error) => {
                    this.loading = false;
                    if (error.response && error.response.status === 422) {
                        const errors = error.response.data.errors;
                        this.errors.setErrors(errors);
                    } else if (error.response.status === 403 || error.response.status === 500) {
                        this.$root.$data.toastr.error(error.response.data.message);
                    } else {
                        this.$root.$data.toastr.error('خطا در انجام عملیات!');
                    }
                });
        },

        async onMessages() {
            this.loading = true;
            await axios.get(this.$root.siteUrl + 'admin/ticket/' + this.currentTicket.id + '/messages/?page=' + this.currentPage + '&show_type=' + this.showType)
                .then((res) => {
                    this.loading = false;
                    let resFullData = res.data;
                    if (this.currentPage === 1) {
                        this.messages = resFullData.data;
                    } else {
                        this.messages = this.messages.concat(resFullData.data);
                    }
                    this.currentResFullData = resFullData;
                }).catch((error) => {
                    this.loading = false;
                    if (error.response.status === 403 || error.response.status === 500) {
                        this.$root.$data.toastr.error(error.response.data.message);
                    } else {
                        this.$root.$data.toastr.error('خطا در انجام عملیات!');
                    }
                });
            this.loading = false;
        },
    },
    watch: {
        showType: {
            handler() {
                this.currentPage = 1;
                this.messages = [];
                this.onMessages();
            }
        },
        currentTicket: {
            handler(v) {
                this.currentDepartmentId = v.department_id;
                this.currentTicketStatus = v.status;
            },
            deep: true
        }
    },
    mounted() {
        $("#ticketModal").on("hidden.bs.modal", () => {
            this.messages = []
        })
    }
}
</script>

<style lang="scss">
.show-more {
    width: 150px;
    height: 50px;
    border: 1px solid rebeccapurple;
    text-align: center;
}

.details-box {
    height: 40px;
    border-radius: 5px;
    background-color: white;

    div {
        &:nth-child(1) {
            font-size: 16px;
            font-weight: 500;
            font-stretch: normal;
            font-style: normal;
            line-height: 1.94;
            letter-spacing: -0.48px;
            text-align: right;
            color: #989898;
            min-width: 120px;
            display: flex;
            align-items: center;
            padding: 0 15px;
            width: max-content;
            border-left: 1px solid gray;
            height: 30px;

        }

        &:nth-child(2) {
            width: calc(100% - 100px);
            padding: 0 15px;
            font-size: 14px;
            color: #3d3c3c;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }

}

.log-box {
    padding: 0 10px 8px 10px;
    background-color: darkgray;
    margin-bottom: 15px;
    border-radius: 10px;
}

.investigation-btn {
    background-color: #f67d04;
    color: white;
    font-weight: bold;
}

.ticket-status-box {
    padding: 5px;
    border-radius: 50px;
    font-size: 12px;
    width: 120px;
}

.modal-footer {
    direction: rtl;
}

/*******************/
.send-btn {
    width: 100px;
    height: 34px;
    border-radius: 5px;
    left: 0;
    bottom: 0;
    cursor: pointer;
    background-color: blueviolet;
    color: white;
    font-weight: bold;
}

.textarea-box {
    height: max-content;
}

.time-box {
    font-size: 14px;
    font-weight: 300;
    line-height: 1.71;
    text-align: left;
    color: #757575;
    bottom: 5px;
    left: 15px;
}

.chat-box:nth-child(1) {
    margin-top: 0 !important;
}

.avatar-box {
    width: 35px;
    min-height: 95px;

    img {
        border-radius: 50%;
    }
}


.own-chat-box {
    justify-content: start;

    .text-box {
        .text-content-box {

            background-color: #B4E6FC;
        }
    }
}

.other-chat-box {

    justify-content: end;

    .text-box {
        .text-content-box {
            background-color: aliceblue;
        }
    }
}

.text-box {
    //width: 90%;

    .text-content-box {
        //width: 90%;
        min-height: 95px;
        padding: 10px 10px 30px 10px;
        border-radius: 10px;
    }
}

textarea:focus, input:focus {
    outline: none;
}

.chat-placeholder {
    width: 100%;
    height: 160px;
    padding: 10px;
    border-radius: 10px;
    border: solid 1px #d1d1d1;
    background-color: #fff;
    margin-bottom: 5px;
}

.sender-txt-box {
    font-size: 14px;
    line-height: 1.69;
    color: #989898;

    div {
        min-width: 90px;
        height: 30px;
        margin: 0 9px 0 0;
        padding: 2px 8px;
        border-radius: 5px;
        background-color: #f6f6f6;
        width: max-content;
    }
}

.title-box {
    min-height: 40px;
    padding: 15px 0 15px 0;
    border-top: 1px solid #f1f1f1;
    margin-top: 15px;
}

.chats-box {
    overflow-y: auto;
    height: 430px;
    padding-top: 10px;
}

.chats-box::-webkit-scrollbar {
    display: none;
}

.chats-box {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

.chats-box img {
    max-width: 100%;
    height: auto;
}

</style>