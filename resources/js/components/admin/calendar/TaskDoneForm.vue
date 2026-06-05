<template>
    <modal
        id="admin-calendar-task-done-form-modal"
        :title="title"
        @confirm="confirm"
        @show="refresh"
        size="modal-lg"
        z-index="1060"
        css-class="shadow"
    >
        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>
        <div class="row" v-if="task">
            <div class="col-12">
                <div>
                    {{ task.store_relation.text }}
                </div>

                <div class="text-secondary mt-1">
                    <i class="fa fa-clock-o"></i>
                    <span dir="ltr" class="en">{{ task.dodate }}</span>
                </div>

                <hr/>

                <div class="form-row form-group">
                    <div class="col-2">
                        <label for="comment"><b>
                            توضیحات
                            <span class="text-danger">*</span></b></label>
                    </div>
                    <div class="col-10">
                        <textarea class="form-control" v-model="comment" id="comment"></textarea>
                    </div>
                </div>
                <div v-if="$root.can('create', 'StoreRelation', user)" class="form-row form-group">
                    <div class="col-2"></div>
                    <div class="col-10">
                        <date-picker type="datetime" editable placeholder="YYYY/mm/dd HH:mm" label="تاریخ یادآوری مجدد"
                                     v-model="dodate" :jumpMinute="5" round-minute></date-picker>
                    </div>
                </div>
            </div>
        </div>
    </modal>
</template>

<script>
    import Modal from "@/js/components/Modal";

    export default {
        name: 'admin-calendar-task-done-form',
        components: {
            Modal,
            datePicker: () => import('vue-persian-datetime-picker'),
        },
        data() {
            let self = this;

            return {
                loadingAjax: false,
                comment: '',
                dodate: '',
            };
        },
        props: {
            'task': {
                required: true,
            },
            'user': {
                type: Object,
                required: true
            },
        },
        computed: {
            title() {
                let self = this;

                //console.log(self.task);
                if (self.task) {
                    return self.task.store_relation.store.seller.store_name;
                }
            }
        },
        methods: {
            refresh() {
                let self = this;

                self.comment = self.task.comment;
                self.dodate = '';
            },
            confirm(callback) {
                let self = this;

                let attr;
                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'admin/calendar/tasks/' + self.task.id + '/done',
                    {
                        comment: self.comment,
                        dodate: self.dodate
                    })
                    .then(function (response) {
                        self.loadingAjax = false;

                        self.$emit('callback');
                        if (callback) {
                            callback();
                        }
                    })
                    .catch(function (error) {
                        self.loadingAjax = false;

                        if (error.response) {
                            if (error.response.data && error.response.data.message) {
                                let msg = '';//error.response.data.message;

                                if (error.response.data.errors) {
                                    msg = msg + '<ul>';
                                    for (attr in error.response.data.errors) {
                                        if (error.response.data.errors.hasOwnProperty(attr)) {
                                            error.response.data.errors[attr].forEach(function (txt) {
                                                msg = msg + '<li>' + txt + '</li>';
                                            });
                                        }
                                    }
                                    msg = msg + '</ul>';
                                }

                                self.$root.toastr.error(msg);
                            } else {
                                self.$root.toastr.error(error.response.statusText);
                            }
                        }
                    });
            },
        },
        mounted() {

        }
    }
</script>
