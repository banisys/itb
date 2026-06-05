<template>
    <div>
        <div>
            <button :class="['btn', appendParams.type !== 's' ? 'btn-dark' : 'btn-outline-dark']" @click.prevent="filterUsersMessages">پیام های کاربران</button>
            <button :class="['btn', appendParams.type === 's' ? 'btn-dark' : 'btn-outline-dark']" @click.prevent="filterSystemMessages">پیام های سیستم</button>
        </div>
        <hr>
    <my-list
            :init-data="null"
            model="Message"
            :api-url="apiUrl"
            :fields="fields"
            :append-params="appendParams"
            search
            :filters="filters"
            :row-class="rowClass"
            @row-clicked="editItem"
            :sort-order="[{field: 'id', sortField: 'id', direction: 'desc'}]">

        <template slot="peoples" slot-scope="props">
            <span>
                {{ senderName(props.rowData) }} <i class="fa fa-arrow-left fa-sm"></i>
                {{ receiverName(props.rowData) }}
            </span>
            <span v-if="props.rowData.chats_count" class="chats-count" dir="ltr">{{ props.rowData.chats_count + 1 }}</span>
        </template>

        <div slot="text" slot-scope="props">
            <span class="font-weight-bold">{{ props.rowData.subject }}</span> -
            <span class="text-secondary">
                {{ text(props.rowData) }} ...
            </span>
        </div>

        <template slot="store" slot-scope="props">
            <template v-if="props.rowData.sender_group === 'seller' || props.rowData.receiver_group === 'seller'">
                <template v-if="seller(props.rowData)">
                    {{ seller(props.rowData).store_name }}
                    <a :href="seller(props.rowData).link" target="_blank"><i class="fa fa-external-link"></i></a>
                </template>
            </template>
        </template>

        <template slot="group" slot-scope="props">
            {{ group(props.rowData) }}
        </template>

        <div slot="updated_at" slot-scope="props">
            <span class="en" dir="ltr">
                {{ props.rowData.updated_at }}
            </span>
        </div>

        <template slot="filters">
            <modal-select-user
                    :all-roles="allRoles"
                    :all-states="allStates"
                    :all-cities="allCities"
                    :placeholder="appendParams.user_id ? 'id: ' + appendParams.user_id : 'جستجو و انتخاب کاربر'"
                    :user="user"
                    :selected="null"
                    @change="doFilterUser"
            >
            </modal-select-user>
            <div class="mr-1">
                <button class="btn btn-success" @click.prevent="bRead">
                    <i class="fa fa-check-circle-o"></i>
                    خوانده شد
                </button>
            </div>
            <div>
                <button class="btn btn-danger" @click.prevent="bUnread">
                    <i class="fa fa-times-circle"></i>
                    خوانده نشد
                </button>
            </div>
        </template>

    </my-list>
    </div>
</template>

<script>
    import ModalSelectUser from "../users/ModalSelectUser";
    export default {
        name: 'admin-message-list',
        components: {ModalSelectUser},
        data: function () {
            let self = this;

            return {
                groups: {
                    'user': {title: 'کاربر'},
                    'guest': {title: 'مهمان'},
                    'seller': {title: 'فروشنده'},
                    'admin': {title: 'مدیر'},
                },
                fields: [
                    {
                        name: '__checkbox',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:peoples',
                        title: '',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left font-weight-bold',
                        width: '180px',
                    },
                    {
                        name: '__slot:text',
                        title: '',
                        titleClass: 'text-left nowrap',
                        dataClass: 'text-left',
                    },
                    {
                        name: '__slot:store',
                        title: 'فروشگاه',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                    },
                    {
                        name: '__slot:group',
                        title: 'گروه مخاطب',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '1%',
                    },
                    {
                        name: '__slot:updated_at',
                        title: 'تاریخ',
                        titleClass: 'text-center nowrap',
                        dataClass: 'text-center',
                        width: '170px',
                    },
                    {
                        name: 'id',
                        title: 'شناسه',
                        titleClass: 'text-center',
                        dataClass: 'text-center',
                        width: '80px',
                    },
                ],
                appendParams: {receiver_status: '', group: '', user_id: '', type: 'u'},
                filters: [
                    {
                        name: 'receiver_status',
                        label: 'نمایش همه',
                        options: function () {
                            return [
                                {text: 'خوانده شده ها', value: 'r'},
                                {text: 'خوانده نشده ها', value: 'u'}
                            ];
                        }
                    },
                    {
                        name: 'group',
                        label: 'نمایش همه مخاطبان',
                        options: function () {
                            return [
                                {text: 'کاربران', value: 'user'},
                                {text: 'مهمان ها', value: 'guest'},
                                {text: 'فروشندگان', value: 'seller'},
                                {text: 'مدیران', value: 'admin'},
                            ];
                        }
                    },
                    {
                        name: 'type',
                        label: 'نوع',
                        hide: true,
                        options() {
                            return [
                                {text: 'پیام های کاربران', value: 'u'},
                                {text: 'پیام های سیستم', value: 's'},
                            ];
                        }
                    },
                ],
            };
        },
        props: {
            'user': {
                type: Object,
                require: true,
            },
            'me': {
                type: Object,
                require: true,
            },
            'all-roles': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-states': {
                type: Array,
                default() {
                    return [];
                }
            },
            'all-cities': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        methods: {
            senderName (data) {
                if (data.latest_chat) {
                    if (data.latest_chat.sender) {
                        if (data.latest_chat.sender.id === this.me.id) {
                            return 'من';
                        } else {
                            return data.latest_chat.sender.name;
                        }
                    } else {
                        return data.latest_chat.name;
                    }
                }

                if (data.sender) {
                    if (data.sender.id === this.me.id) {
                        return 'من';
                    } else {
                        return data.sender.name;
                    }
                }

                return data.name;
            },
            group(data) {
                let self = this;

                if (data.user_sender_id === self.me.id || data.user_sender_id === 3) {
                    return self.groups[data.receiver_group].title;
                } else if (data.user_receiver_id === self.me.id || data.user_receiver_id === 3) {
                    return self.groups[data.sender_group].title;
                }
            },
            seller (data) {
                let self = this;

                if (data.user_sender_id === self.me.id || data.user_sender_id === 3) {
                    return data.receiver.seller;
                } else if (data.user_receiver_id === self.me.id || data.user_receiver_id === 3) {
                    return data.sender.seller;
                }
            },
            receiverName (data) {
                if (data.latest_chat) {
                    if (data.latest_chat.receiver) {
                        if (data.latest_chat.receiver.id === this.me.id) {
                            return 'من';
                        } else {
                            return data.latest_chat.receiver.name;
                        }
                    } else {
                        return data.latest_chat.name;
                    }
                }

                if (data.receiver) {
                    if (data.receiver.id === this.me.id) {
                        return 'من';
                    } else {
                        return data.receiver.name;
                    }
                }

                return data.name;
            },
            text(data) {
                let text;

                if (data.latest_chat) {
                    text = data.latest_chat.text.substr(0, 300);
                } else {
                    text = data.text.substr(0, 300);
                }

                let tmp = document.createElement("DIV");
                tmp.innerHTML = text;
                text = tmp.textContent || tmp.innerText || "";

                return text;
            },
            refresh () {
                this.$children[0].$refs.vuetable.refresh();
            },
            can: function (action, model) {
                return this.$children[0].can(action, model);
            },
            publishItem: function (data, index) {
                return this.$children[0].publishItem(data, index);
            },
            editItem (data, e) {
                let self = this;

                if (e.target && ['INPUT', 'BUTTON', 'I'].indexOf(e.target.tagName) === -1) {
                    window.location = self.apiUrl + '/' + data.id + '/edit';
                }
            },
            bRead () {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    return false;
                }

                axios['post'](self.apiUrl + '/b-read', {ids: ids})
                    .then(function (response) {
                        self.refresh();

                        self.$children[0].$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;

                        //window.location = window.location;
                    })
                    .catch(function (error) {
                        self.$children[0].$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                    });
            },
            bUnread () {
                let self = this;
                let ids = self.$children[0].$refs.vuetable.selectedTo;

                if (ids.length === 0) {
                    self.$swal('خطا!', 'ابتدا، یک یا چند آیتم را انتخاب کنید.', 'error');
                    return false;
                }

                axios['post'](self.apiUrl + '/b-unread', {ids: ids})
                    .then(function (response) {
                        self.refresh();

                        self.$children[0].$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;

                        //window.location = window.location;
                    })
                    .catch(function (error) {
                        self.$children[0].$refs.vuetable.selectedTo = [];
                        self.selectedCount = 0;
                    });
            },
            rowClass (data) {
                let self = this;

                if (data.user_sender_id === self.me.id || data.user_sender_id === 3) {
                    return data.sender_status === 'r' ? 'read' : 'unread';
                } else if (data.user_receiver_id === self.me.id || data.user_receiver_id === 3) {
                    return data.receiver_status === 'r' ? 'read' : 'unread';
                }
            },
            doFilterUser(val, data) {
                let self = this;
                this.appendParams.user_id = val;
                this.$children[0].doFilter();

                /*Vue.nextTick(function () {
                    let state = JSON.parse(localStorage.getItem(self.apiUrl));
                    if (state && self.appendParams.user_id) {
                        state.filter_user = data;
                        localStorage.setItem(self.apiUrl, JSON.stringify(state));
                        console.log(data);
                        console.log(state);
                    }
                });*/
            },
            filterUsersMessages() {
                this.appendParams.type = 'u';
                this.table.reload();
            },
            filterSystemMessages() {
                this.appendParams.type = 's';
                this.table.reload();
            },
        },
        computed: {
            apiUrl: function () {
                return this.$root.siteUrl + 'admin/messages';
            },
            table() {
                return this.$children[0].$refs.vuetable;
            }
        },
        mounted () {
            let self = this;
            window.M = this;

            /*let state = JSON.parse(localStorage.getItem(self.apiUrl));
            if (state && self.appendParams.user_id) {
                self.filter_user = state.filter_user;
            }*/

        }
    }
</script>
