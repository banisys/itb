<template>
    <div class="modal fade"
         id="otpModal"
         tabindex="-1"
         role="dialog"
         aria-labelledby="modalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="position-relative w-100 text-center">
                        <button type="button" class="close position-absolute" data-dismiss="modal"
                                aria-label="Close">
                            <span aria-hidden="true" class="it it-close"></span>
                        </button>
                        <div class="modal-title">
                            ورود یا عضویت
                        </div>
                    </div>
                </div>
                <div class="modal-body">
                    <otp-authentication/>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import OtpAuthentication from "./OtpAuthentication";

export default {
    name: "OtpModal",
    components: {OtpAuthentication},
    watch: {
        '$store.state.otpModal': function (v) {
            if (v) {
                this.open();
            } else {
                this.close()
            }
        }
    },
    methods: {
        open() {
            $('#modal').modal('show');
        },

        close() {
            $('#modal').modal('hide');
        },
    },
    mounted() {

    }
}
</script>

<style scoped>
.modal-title {
    font-size: 20px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    line-height: 0.85;
    letter-spacing: normal;
    text-align: center;
    color: #000;
}

.close {
    right: 0;
    top: 0;
    bottom: 0;
    right: 0;
    color: black;
    font-size: 15px;
}

.modal-dialog {
    border-radius: 15px;
    overflow: hidden;
}
</style>