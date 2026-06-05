<template>
    <span>
        <button v-for="(channel, index) in channels" v-if="$root.can(index, 'User')"
                :class="['btn', 'btn-' + channel['theme']]" @click.prevent="showModal(index)">
            <i :class="channel['icon']"></i>
            ارسال
            {{ channel['label'] }}
        </button>

        <!-- modal -->
        <div class="modal fade" id="sendMessageModal" tabindex="-1" role="dialog"
             aria-labelledby="sendMessageModalLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="sendMessageModalLabel">
                            <i :class="channels[message.channel]['icon']"></i>
                            ارسال
                            {{ channels[message.channel]['label'] }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div v-if="'mail' === message.channel" class="col-12">
                                 <div class="form-group row">
                                    <label for="message_subject" class="col-sm-2 col-form-label">
                                        <strong>عنوان {{ channels[message.channel]['label'] }}</strong>
                                    </label>
                                    <div class="col-sm-10">
                                        <input type="text" id="message_subject" v-model="message.subject"
                                               :class="['form-control', channels[message.channel]['theme']]"/>
                                    </div>
                                 </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group row">
                                    <label for="message_text" class="col-sm-2 col-form-label"><strong>متن
                                        {{ channels[message.channel]['label'] }}</strong></label>
                                    <div class="col-sm-10">
                                        <textarea id="message_text" v-model="message.text" rows="10"
                                                  :class="['form-control', 'bg-' + channels[message.channel]['theme']]"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div :class="['alert', 'alert-' + channels[message.channel]['theme']]" dir="rtl"
                             style="margin: 0">
                            <i class="it it-alert fa-lg"></i>
                            پیغام شما به
                            <span class="font-weight-bold">{{ selectedCount || filterCount }}</span>
                            نفر ارسال خواهد شد!
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" @click.prevent="closeModal"
                                style="direction:rtl;">
                            انصراف
                        </button>
                        <button v-if="!selectedCount" :class="['btn', 'btn-' + channels[message.channel]['theme']]"
                                :disabled="$root.loading"
                                style="direction:rtl;"
                                @click.prevent="send('filter')">
                            <i :class="channels[message.channel]['icon']"></i>
                            ارسال به موارد فیلتر شده
                        </button>
                        <button v-if="selectedCount" :class="['btn', 'btn-' + channels[message.channel]['theme']]" :disabled="$root.loading"
                                style="direction:rtl;"
                                @click.prevent="send('selected')">
                            <i :class="channels[message.channel]['icon']"></i>
                            ارسال به موارد انتخابی
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- modal -->

        <div slot="top" v-if="$root.loading" class="loading-ajax">در حال بروزرسانی...</div>
    </span>
</template>

<script>
export default {
    name: 'my-bulk-message',
    data() {
        return {
            message: {
                subject: '',
                channel: 'message',
                mod: 'selected',
                text: '',
                ids: [],
                filters: null,
            },
            channels: {
                'mail': {label: 'ایمیل', theme: 'warning', icon: 'it it-email'},
                'sms': {label: 'SMS', theme: 'danger', icon: 'it it-mobile'},
                'message': {label: 'پیام به پنل', theme: 'info', icon: 'it it-telegram'},
            },
        };
    },
    props: {
        myList: {
            type: Object,
            required: true,
        }
    },
    computed: {
        filterCount() {
            if (this.myList && this.myList.$refs && this.myList.$refs.pagination &&
                this.myList.$refs.pagination.tablePagination) {
                return this.myList.$refs.pagination.tablePagination.total;
            }

            return 0;
        },
        selectedCount() {
            if (this.myList) {
                return this.myList.selectedCount;
            }

            return 0;
        },
    },
    methods: {
        showModal(channel) {
            this.message.channel = channel;
            $('#sendMessageModal').modal();
        },
        closeModal() {
            let self = this;
            window.setTimeout(() => {
                self.message.subject = '';
                self.message.channel = 'mail';
                self.message.mod = 'selected';
                self.message.text = '';
                self.message.ids = [];
                self.message.filters = null;
                //self.myList.$refs.vuetable.selectedTo = [];
            }, 100);
            $('#sendMessageModal').modal('hide');
        },
        send(mod) {
            let self = this;

            if (!this.message.text) {
                this.$swal({title: 'متن پیام را وارد نکرده اید!', icon: 'error', confirmButtonText: 'بستن'});
                return false;
            }

            this.message.mod = mod;

            this.message.ids = [];
            this.message.filters = null;
            let count = 0;
            switch (mod) {
                case 'selected':
                    count = this.selectedCount;
                    this.message.ids = this.myList.$refs.vuetable.selectedTo;
                    break;
                case 'filter':
                    count = this.filterCount;
                    this.message.filters = this.myList.appendParams;
                    break;
            }

            if (count === 0) {
                this.$swal({
                    title: 'لطفا یک یا چند نفر را از لیست انتخاب کنید!',
                    icon: 'error',
                    confirmButtonText: 'بستن'
                });
                return false;
            }

            this.$swal({
                title: 'پیغام شما به ' + count + ' نفر ارسال خواهد شد. ارسال شود؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، ارسال کن!',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.value) {
                    self.$root.loading = true;

                    axios['post'](self.myList.apiUrl + '/b-send-message', self.message)
                        .then(function (response) {
                            self.$root.loading = false;
                            self.$swal.fire({
                                icon: 'success',
                                text: 'پیام شما با موفقیت در صف ارسال قرار گرفت.',
                                willClose: self.closeModal,
                            })
                        })
                        .catch(function (error) {
                            self.$root.fireError(error);
                            $('#sendMessageModal').modal('hide');
                        });
                }
            });
        },
    },
    mounted() {
        let self = this;
        //$('#sendMessageModal').on('show.bs.modal', function (e) {
            //self.mounted = false;
            //self.mounted = true;
        //});
    }
}
</script>
<style>

</style>
