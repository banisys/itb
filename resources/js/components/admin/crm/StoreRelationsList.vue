<template>
    <div>
        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>

        <!-- admin-calendar-task-done-form -->
        <admin-calendar-task-done-form
            :user="user"
            @callback="refresh(1)"
            :task="selectedTask">
        </admin-calendar-task-done-form>

        <!-- admin-calendar-task-postpone-form -->
        <admin-calendar-task-postpone-form
            @callback="refresh(1)"
            :task="selectedTask">
        </admin-calendar-task-postpone-form>


        <modal
                id="admin-crm-store-relations-list-modal"
                :title="store ? store.store_name : ''"
                size="modal-xl"
                @show="refresh"
                :show-confirm-button="false"
        >

            <div class="form-row table-primary p-2 form-store-relations shadow" v-if="$root.can('create', 'StoreRelation', user)">
                <div class="col-9">
                    <textarea class="form-control" v-model="text"></textarea>
                    <span v-for="tag in relation_tags" class="btn btn-primary btn-sm m-1 text-left" @click.prevent="removeTag(tag)">
                        <i class="fa fa-close text-light mr-1"></i>{{ tag.text }}
                    </span>
                </div>
                <div class="col-3">
                    <select class="form-control mb-1" @change="addTag">
                        <option>برچسب</option>
                        <template v-for="tag in allTags">
                            <option v-if="available(tag)" :value="tag.value">{{ tag.text }}</option>
                        </template>
                    </select>
                    <template v-if="$root.can('create', 'Task', user) && $root.can('update', 'Task', user)">
                        <date-picker type="datetime" editable placeholder="YYYY/mm/dd HH:mm" label="تاریخ یادآوری"
                                     v-model="dodate" :jumpMinute="5" round-minute></date-picker>
                    </template>
                </div>
                <div class="col-12">
                    <hr />
                    <div>
                        <button class="btn btn-warning" @click.prevent="saveItem" :disabled="!text || loadingAjax">ذخیره</button>
                        <button class="btn btn-light" @click.prevent="discardItem">انصراف</button>
                    </div>
                </div>
            </div>

            <hr />

            <my-list
                    id="admin-crm-store-relations-list"
                    search
                    model="StoreRelation"
                    :api-url="apiUrl"
                    :fields="fields"
                    :user="user"
                    :load-on-start="false"
                    :use-state="false"
                    :append-params="appendParams"
                    :default-custom-actions="[]"
                    :show-top-pagination="false"
                    table-class="table-div admin-crm-relations table-primary"
                    row-class="col-12"
                    :filters="filters"
                    :sort-order="[{field: 'created_at', sortField: 'created_at', direction: 'desc'}]">

                <template slot="card" slot-scope="props">
                    <div class="row">
                        <div class="col-1" v-if="user.id !== props.rowData.admin_id"></div>
                        <div class="col-11">
                            <div class="card" style="background: none;">
                                <div class="card-header en text-right p-1">
                                    <span class="float-left text-dark mr-1 font-weight-bold">{{ props.rowData.admin.name }}</span>
                                    {{ props.rowData.created_at }}
                                </div>
                                <div :class="['card-body', 'shadow-sm', user.id === props.rowData.admin_id ? '' : 'bg-dark text-white' ]">
                                    {{ props.rowData.text }}

                                    <div v-if="props.rowData.tags.length">
                                <span v-for="(tag, index) in props.rowData.tags" class="badge badge-primary m-1">
                                    {{ tag.text }}
                                </span>
                                    </div>

                                    <template v-if="props.rowData.task && $root.can('view', 'Task', user)">
                                        <hr />
                                        <div class="mt-2">
                                    <span :class="['pl-1', 'pr-1', 'task', 'mt-2', taskStatuses[props.rowData.task.status]['class']]"
                                          :title="'تاریخ یادآوری - ' + taskStatuses[props.rowData.task.status]['title']"><i class="fa fa-calendar"></i>
                                        <span class="en" dir="ltr">{{ props.rowData.task.dodate }}</span>
                                    </span>
                                        </div>
                                        <div class="mt-2 text-secondary">
                                            {{ props.rowData.task.comment }}
                                        </div>
                                    </template>

                                </div>
                                <div class="card-footer">
                                    <a v-if="canEditRelation(props.rowData)" href="#"
                                       class="text-primary" @click.prevent="editItem(props.rowData, props.rowIndex)">
                                        <i class="fa fa-pencil"></i>
                                        ویرایش</a>
                                    <a v-if="canDeleteRelation(props.rowData)" href="#"
                                       class="text-danger" @click.prevent="deleteItem(props.rowData, props.rowIndex)">
                                        <i class="fa fa-trash"></i>
                                        حذف</a>
                                    <template v-if="props.rowData.task">
                                        <template v-if="canEditTask(props.rowData)">
                                            <a href="#" @click.prevent="taskDone(props.rowData.task)" class="text-info">
                                                <i class="fa fa-check"></i>
                                                انجام شد</a>
                                            <a href="#" @click.prevent="taskPostpone(props.rowData.task)">
                                                <i class="fa fa-clock-o"></i>
                                                دوباره یادآوری کن</a>
                                        </template>
                                    </template>
                                </div>
                            </div>
                        </div>
                        <div class="col-1" v-if="user.id === props.rowData.admin_id"></div>
                    </div>

                </template>

            </my-list>
        </modal>

    </div>
</template>

<script>
    import Modal from "../../Modal";
    import AdminCalendarTaskDoneForm from "../calendar/TaskDoneForm";
    import AdminCalendarTaskPostponeForm from "../calendar/TaskPostponeForm";

    export default {
        name: 'admin-crm-store-relations-list',
        components: {
            AdminCalendarTaskPostponeForm,
            AdminCalendarTaskDoneForm,
            Modal,
            datePicker: () => import('vue-persian-datetime-picker'),
        },
        data: function () {
            let self = this;

            return {
                loadingAjax: false,
                selectedTask: null,
                taskStatuses: {
                    'c': {title: 'اقدام نشده', class: 'bg-magenta'},
                    'p': {title: 'تاریخ گذشته', class: 'bg-danger'},
                    'd': {title: 'انجام شده', class: 'bg-success line-through'},
                },
                text: '',
                dodate: '',
                oldStoreId: 0,
                selected: null,
                apiUrl: '',
                relation_tags: [],
                fields: [
                    {
                        name: '__slot:card',
                    },
                ],
                appendParams: {tag: ''},
                filters: [
                    {
                        name: 'tag',
                        label: 'برچسب',
                        options() {
                            return self.allTags;
                        }
                    },
                ],
            };
        },
        props: {
            'user': {
                type: Object,
                required: true
            },
            'store': {
                required: true,
            },
            'all-tags': {
                type: Array,
                default() {
                    return [];
                }
            },
        },
        methods: {
            taskDone(task) {
                this.selectedTask = task;
                this.$root.showModal('admin-calendar-task-done-form-modal');
            },
            taskPostpone(task) {
                this.selectedTask = task;
                this.$root.showModal('admin-calendar-task-postpone-form-modal');
            },
            canEditTask(relation) {
                let self = this;

                return relation.task.status === 'c' && self.$root.can('update', 'Task', self.user) && relation.admin_id === self.user.id;
            },
            canEditRelation(relation) {
                let self = this;
                let now = new Date();

                now.setSeconds(now.getSeconds() - 300);

                if (self.user.id === relation.admin_id) {
                    if (self.$root.can('update', 'StoreRelation', self.user)) {
                        return true;
                    } else {
                        if (relation.updated_at >= self.$root.formatDate(now)) {
                            return true;
                        } else {
                            return false;
                        }
                    }
                } else {
                    return false;
                }
            },
            canDeleteRelation(relation) {
                let self = this;
                let now = new Date();

                now.setSeconds(now.getSeconds() - 300);

                if (self.user.id === relation.admin_id) {
                    if (self.$root.can('delete', 'StoreRelation', self.user)) {
                        return true;
                    } else {
                        if (relation.updated_at >= self.$root.formatDate(now)) {
                            return true;
                        } else {
                            return false;
                        }
                    }
                } else {
                    return false;
                }
            },
            refresh(partial) {
                let self = this;
                let vueCom = self.$root.getVueComponentById(self, 'admin-crm-store-relations-list').$refs.vuetable;
                //self.$children[0].$children[0].$refs.vuetable;

                if (self.store) {

                    self.apiUrl = self.$root.siteUrl + 'admin/crm/' + self.store.id + '/store-relations';

                    if (self.oldStoreId === self.store.id) {
                        //console.log(vueCom.appendParams)

                        if (partial === undefined) {
                            self.appendParams.q = '';
                            self.appendParams.tag = '';
                        }

                        vueCom.refresh();
                    } else {
                        vueCom.setData([]);
                    }

                    self.oldStoreId = self.store.id;

                    self.discardItem();
                }


            },
            change() {
                this.$emit('callback');
                this.refresh();
            },
            editItem(data, index) {
                let self = this;

                $("#admin-crm-store-relations-list-modal").animate({scrollTop: 0}, "slow");
                $("#admin-crm-store-relations-list-modal .modal-body").animate({scrollTop: 0}, "slow");
                this.discardItem();
                window.setTimeout(function () {
                    self.selected = data;
                    self.text = data.text;
                    self.dodate = data.task ? data.task.dodate : '';


                    let result = [];
                    if (self.selected) {
                        self.selected.tags.forEach(function (el) {
                            result.push(el);
                        });

                        self.relation_tags = result;
                    }
                }, );
            },
            discardItem() {
                this.selected = null;
                this.text = '';
                this.dodate = '';
                this.relation_tags = [];
            },
            saveItem(e) {
                let self = this;

                if (self.loadingAjax === true) {
                    return false;
                }


                let relation_tags = [];
                self.relation_tags.forEach(function (el) {
                    relation_tags.push(el.id);
                });



                // before save

                self.loadingAjax = true;
                if (self.selected) {
                    // exist
                    axios['put'](self.$root.siteUrl + 'admin/store-relations/' + self.selected.id,
                        {
                            text: self.text,
                            dodate: self.dodate,
                            store_id: self.store.user_id,
                            relation_tags: relation_tags
                        })
                        .then(function (response) {
                            self.loadingAjax = false;
                            self.$emit('callback');
                            self.refresh(1);
                            self.discardItem();
                            self.$root.toastr.success(response.data.message);
                        })
                        .catch(function (error) {
                            self.loadingAjax = false;
                            if (error.response) {
                                if (error.response.data && error.response.data.message) {
                                    self.$root.toastr.error(error.response.data.message);
                                } else {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            }
                        });
                } else {
                    // new
                    axios['post'](self.$root.siteUrl + 'admin/store-relations',
                        {
                            text: self.text,
                            dodate: self.dodate,
                            store_id: self.store.user_id,
                            relation_tags: relation_tags
                        })
                        .then(function (response) {
                            self.loadingAjax = false;
                            self.$emit('callback');
                            self.refresh(1);
                            self.discardItem();
                            self.$root.toastr.success(response.data.message);
                        })
                        .catch(function (error) {
                            self.loadingAjax = false;
                            if (error.response) {
                                if (error.response.data && error.response.data.message) {
                                    self.$root.toastr.error(error.response.data.message);
                                } else {
                                    self.$root.toastr.error(error.response.statusText);
                                }
                            }
                        });
                }
            },
            deleteItem(data, index) {
                let self = this;

                self.$swal({
                    title: 'حذف شود؟ آیا مطمئن هستید؟',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'بله، حذف کن!',
                    cancelButtonText: 'انصراف',
                }).then(function (result) {
                    if (result.value) {
                        self.loadingAjax = true;
                        axios['delete'](self.$root.siteUrl + 'admin/store-relations/' + data.id)
                            .then(function (response) {
                                self.loadingAjax = false;

                                self.change();
                                self.$root.toastr.success(response.data.message);
                            })
                            .catch(function (error) {
                                self.loadingAjax = false;

                                if (error.response) {
                                    if (error.response.data && error.response.data.message) {
                                        self.$root.toastr.error(error.response.data.message);
                                    } else {
                                        self.$root.toastr.error(error.response.statusText);
                                    }
                                }
                            });
                    }
                });
            },
            available(tag) {
                let self = this;

                let found = self.relation_tags.find(function (el) {
                    return parseInt(el.id) === parseInt(tag.value);
                });

                return !found;
            },
            addTag(e) {
                let self = this;
                let id = parseInt(e.target.value);

                let found = self.allTags.find(function (el) {
                    return parseInt(el.value) === parseInt(id);
                });


                self.relation_tags.push({
                    id: id,
                    text: found.text
                });
            },
            removeTag(tag) {
                let self = this;
                let found = self.relation_tags.find(function (el) {
                    return parseInt(el.id) === parseInt(tag.id);
                });


                self.relation_tags.splice(self.relation_tags.indexOf(found), 1);
            },
        },
        computed: {},
        mounted() {
            window.R = this;
        }
    }
</script>
