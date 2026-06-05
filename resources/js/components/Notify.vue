<template>
    <div v-if="$root.can('_list', 'Notify', user) && count" class="nav-item dropdown">
        <a href="#" id="navbarDropdownNotifies" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
           class="nav-link dropdown-toggle">
            <i :class="['fa', 'fa-bell', count ? 'fa-bell-shake' : 'text-secondary']"></i>
            <span class="count" v-if="count">{{ count }}</span>
        </a>
        <div aria-labelledby="navbarDropdownNotifies" class="dropdown-menu notifies-menu shadow">
            <template v-for="notify in notifies.data">
                <template v-if="notify.notifiable_type === 'task' && notify.notifiable">
                    <div class="dropdown-item">
                        <template v-if="notify.notifiable.store_relation">
                            <a v-if="$root.can('view', 'Notify', user)" href="#" @click.prevent="goto(notify)" class="dropdown-item-container">
                                <div>
                                    <span class="font-weight-bold">{{ notify.notifiable.store_relation.store ? notify.notifiable.store_relation.store.seller.store_name : '' }}</span>
                                    <span class="text-secondary float-right">
                                        <i class="fa fa-calendar"></i>
                                        <span class="en text-secondary" dir="ltr">{{ notify.notifiable.dodate }}</span>
                                    </span>
                                </div>
                                <div>{{ notify.notifiable.store_relation.text.length > 100 ? notify.notifiable.store_relation.text.substr(0, 100) +
                                    '...' : notify.notifiable.store_relation.text }}
                                </div>
                            </a>
                        </template>
                        <template v-else>
                            <a class="dropdown-item-container">
                                <div>
                                    <span class="font-weight-bold">پیام مدیر</span>
                                    <span class="text-secondary float-right">
                                        <i class="fa fa-calendar"></i>
                                        <span class="en text-secondary" dir="ltr">{{ notify.notifiable.updated_at }}</span>
                                    </span>
                                </div>
                                <div>
                                    {{ notify.notifiable.comment }}
                                </div>
                            </a>
                        </template>

                        <span class="dropdown-item-container" v-else></span>
                        <i v-if="$root.can('delete', 'Notify', user)"
                           class="fa fa-close float-right"
                           @click.prevent="remove(notify)"></i>
                    </div>
                </template>
            </template>
        </div>
    </div>
</template>

<script>
    export default {
        name: 'notify',
        components: {},
        data() {
            let self = this;

            return {
                notifies: {'date': [], total: 0},
            };
        },
        props: {
            'user': {
                type: Object,
                required: true,
            }
        },
        computed: {
            apiUrl() {
                let self = this;

                return self.$root.app_url + '/admin/notifies';
            },
            count() {
                let self = this;

                return self.notifies.total;
            }
        },
        methods: {
            remove(notify) {
                let self = this;

                axios['delete'](self.apiUrl + '/' + notify.id)
                    .then(function (response) {
                        self.refresh();
                    })
                    .catch(function (error) {
                    });
            },
            refresh() {
                let self = this;

                axios['get'](self.apiUrl)
                    .then(function (response) {
                        self.setData(response.data);
                    })
                    .catch(function (error) {
                    });
            },
            setData(data) {
                let self = this;

                self.notifies = data;

                /*let last_load = self.notifies.data[self.notifies.data.length - 1];
                let last_get = data.data[data.data.length - 1];

                if (last_load && last_get && last_get.id > last_load.id) {
                    console.log(last_get);
                }
                    */
                /*

                if (last_load && last_get && last_get.id > last_load.id) {
                    self.notifies = [];
                    window.setTimeout(function () {
                        self.notifies = data;
                        self.$root.toastr.error('یادآوری جدید!');
                    }, 1);
                } else {
                    self.notifies = data;
                }*/
            },
            goto(notify) {
                let self = this;

                let key = this.$root.app_url + '/admin/calendar';
                let s = window.localStorage.getItem('key');
                if (s) {
                    s = JSON.parse(s);

                    s.layout = 'day';
                    s.date = notify.notifiable.dodate;
                } else {
                    s = {
                        layout: 'day',
                        date: notify.notifiable.dodate,
                    };
                }

                window.localStorage.setItem(key, JSON.stringify(s));
                window.open(key);
            },
        },
        mounted() {
            let self = this;
            window.N = this;

            if (self.$root.can('_list', 'Notify', self.user)) {
                window.setInterval(function () {
                    self.refresh();
                }, 60000);

                self.refresh();
            }
        }
    }
</script>
<style>
    .fa-bell-shake {
        animation: bellshake .5s cubic-bezier(.36, .07, .19, .97) both;
        backface-visibility: hidden;
        transform-origin: top;
    }

    .notifies-menu .dropdown-item {
        white-space: normal;
    }

    #navbarDropdownNotifies {

    }

    .dropdown-menu.notifies-menu {
        min-width: 370px;
        max-width: 470px;
        max-height: 80vh;
        overflow-y: auto;
        padding: 5px 0 5px 20px;
    }

    .notifies-menu .dropdown-item:last-child {
        border: none;
    }

    @keyframes bellshake {
        0% {
            transform: rotate(0);
        }
        10% {
            transform: rotate(20deg);
        }
        20% {
            transform: rotate(-20deg);
        }
        30% {
            transform: rotate(14deg);
        }
        40% {
            transform: rotate(-14deg);
        }
        50% {
            transform: rotate(9deg);
        }
        60% {
            transform: rotate(-9deg);
        }
        70% {
            transform: rotate(5deg);
        }
        80% {
            transform: rotate(-5deg);
        }
        90% {
            transform: rotate(2deg);
        }
        95% {
            transform: rotate(-2deg);
        }
        100% {
            transform: rotate(0);
        }
    }
</style>

