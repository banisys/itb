<template>
    <modal
            id="admin-calendar-task-postpone-form-modal"
            :title="title"
            @confirm="confirm"
            @show="refresh"
            size="modal-lg"
            z-index="1060"
            css-class="shadow"
    >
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

                <select class="form-control" style="display:inline-block;max-width:200px;" v-model="time">
                    <option value="10m">10 دقیقه</option>
                    <option value="20m">20 دقیقه</option>
                    <option value="30m">30 دقیقه</option>
                    <option value="1h">1 ساعت</option>
                    <option value="2h">2 ساعت</option>
                    <option value="3h">3 ساعت</option>
                    <option value="4h">4 ساعت</option>
                    <option value="5h">5 ساعت</option>
                    <option value="6h">6 ساعت</option>
                    <option value="7h">7 ساعت</option>
                    <option value="8h">8 ساعت</option>
                </select>
                <span class="font-weight-bold"> دیگر دوباره یادآوری کن!</span>
            </div>
        </div>
    </modal>
</template>

<script>
    import Modal from "../../Modal";

    export default {
        name: 'admin-calendar-task-postpone-form',
        components: {Modal},
        data() {
            let self = this;

            return {
                time: '10m',
            };
        },
        props: {
            'task': {
                required: true,
            },
        },
        computed: {
            title() {
                let self = this;

                if (self.task) {
                    return self.task.store_relation.store.seller.store_name;
                }
            }
        },
        methods: {
            refresh() {
                let self = this;

                self.time = '10m';
            },
            confirm(callback) {
                let self = this;

                let attr;
                self.loadingAjax = true;
                axios['post'](self.$root.siteUrl + 'admin/calendar/tasks/' + self.task.id + '/postpone', {time: self.time})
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
