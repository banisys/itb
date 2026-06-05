<template>
    <modal
            id="admin-crm-send-message-form-modal"
            :title="'ارسال ' + channels[channel]['label']"
            z-index="1060"
            css-class="shadow"
            size="modal-lg"
            position="modal-dialog-centered"
            @confirm="send"
            @show="refresh"
            confirm-button-label="ارسال به موارد فیلتر شده"
    >
        <div class="form-row">
            <div class="col-12">
                <div class="alert alert-info">
                    {{ channels[channel]['label'] }}
                    شما به
                    <span class="font-weight-bold">{{ count }}</span>
                    فروشگاه ارسال خواهد شد!
                </div>
                <div v-if="channel === 'mail'" class="form-group row">
                    <label for="message_subject" class="col-sm-2 col-form-label"><strong>عنوان {{ channels[channel]['label'] }}</strong></label>
                    <div class="col-sm-10">
                        <input type="text" id="message_subject" v-model="message.subject" :class="['form-control', channels[channel]['theme']]" />
                    </div>
                </div>
                <div class="form-group row">
                    <label for="message_text" class="col-sm-2 col-form-label"><strong>متن {{ channels[channel]['label'] }}</strong></label>
                    <div class="col-sm-10">
                        <textarea id="message_text"
                                  rows="6"
                                  v-model="message.text"
                            :class="['form-control', channels[channel]['theme']]"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </modal>
</template>

<script>
import Modal from "../../Modal";

export default {
    name: 'admin-crm-send-message-form',
    components: {
        Modal,
    },
    data() {
        let self = this;

        return {
            channels: {
                    'mail': {label: 'ایمیل', theme: 'bg-warning'},
                    'sms': {label: 'پیامک', theme: 'bg-danger text-white'},
                    'message': {label: 'پیغام', theme: 'bg-info text-white'},
            },
            message: {
                channel: 'mail',
                mod: 'selected',
                text: '',
                subject: '',
                ids: [],
                filters: null,
            },
        };
    },
    props: {
        'channel': {
            type: String,
            reuired: true,
        },
        'count': {
            type: Number,
            reuired: true,
        },
        'filters': {
            type: Object,
            reuired: true,
        }
    },
    computed: {},
    watch: {},
    methods: {
        send() {
            let self = this;

            if (!self.message.text) {
                    self.$swal({title: 'متن پیام را وارد نکرده اید!', type: 'error', confirmButtonText: 'بستن'});
                return false;
            }

            self.message.mod = 'filter';
            self.message.channel = self.channel;

            if (self.count === 0) {
                    self.$swal({title: 'لطفا یک یا چند نفر را از لیست انتخاب کنید!', type: 'error', confirmButtonText: 'بستن'});
                return false;
            }

            self.$swal({
                title: 'پیغام شما به ' + self.count + ' فروشگاه ارسال خواهد شد. ارسال شود؟',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'بله، ارسال کن!',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.value) {
                    self.$parent.loadingAjax = true;
                    self.$root.loading = true
                    axios['post'](self.$root.siteUrl + 'admin/crm/b-send-message', self.message)
                        .then(function (response) {
                            self.$parent.loadingAjax = false;
                            self.$root.loading = false
                            $('#admin-crm-send-message-modal').modal('hide');

                            self.$swal.fire({
                                type: 'success',
                                text: 'پیام شما با موفقیت در صف ارسال قرار گرفت.',
                                onClose: self.closeModal
                            })
                        })
                        .catch(function (error) {
                            self.loadingAjax = false;
                            $('#admin-crm-send-message-modal').modal('hide');

                            if (error.response) {
                                self.$swal('متاسفانه یک خطا رخ داد!', '', 'error');
                            }
                        });
                }
            });
        },
        refresh() {
            let self = this;
            self.message.filters = self.filters;
        },
        closeModal() {
            $('#admin-crm-send-message-form-modal').modal('hide')
            this.message.channel = 'mail'
            this.message.mod = 'selected'
            this.message.subject = ''
            this.message.text = ''
            this.message.ids = []
            this.message.filters = null    
        }
    },
    mounted() {
        //window.SM = this;
        //let self = this;
        //console.log(self.filters);
    }
}
</script>
