<template>
    <div>
        <div v-if="loadingAjax" class="loading-ajax">در حال بارگذاری...</div>

        <modal
                id="admin-crm-store-relations2-list-modal"
                :title="store ? store.store_name : ''"
                size="modal-xl"
                @show="refresh"
                :show-confirm-button="false"
        >
            <div class="form-row bg-warning p-2 shadow" v-if="$root.can('create', 'StoreRelation2', user)">
                <div class="col-10">
                    <textarea class="form-control" v-model="text"></textarea>
                    <span v-for="tag in relation_tags" class="btn btn-primary btn-sm m-1 text-left" @click.prevent="removeTag(tag)">
                        <i class="fa fa-close text-light mr-1"></i>{{ tag.text }}
                    </span>
                </div>
                <div class="col-2">
                    <select class="form-control mb-2" @change="addTag">
                        <option>برچسب</option>
                        <template v-for="tag in allTags">
                            <option v-if="available(tag)" :value="tag.value">{{ tag.text }}</option>
                        </template>
                    </select>
                    <button class="btn btn-danger btn-block btn-sm" @click.prevent="saveItem":disabled="!text || loadingAjax">ذخیره</button>
                    <button class="btn btn-light btn-block btn-sm" @click.prevent="discardItem">انصراف</button>
                </div>
            </div>

            <hr />

            <my-list
                    id="admin-crm-store-relations2-list"
                    search
                    model="StoreRelation2"
                    :api-url="apiUrl"
                    :fields="fields"
                    :user="user"
                    :load-on-start="false"
                    :use-state="false"
                    :append-params="appendParams"
                    :default-custom-actions="[]"
                    :show-top-pagination="false"
                    table-class="table-div admin-crm-relations table-warning"
                    row-class="col-11"
                    :filters="filters"
                    :sort-order="[{field: 'created_at', sortField: 'created_at', direction: 'desc'}]">

                <template slot="card" slot-scope="props">
                    <div class="card" style="background: none;">
                        <div class="card-header en text-right p-1">
                            <span class="float-left text-dark mr-1 font-weight-bold">{{ props.rowData.admin.name }}</span>
                            {{ props.rowData.created_at }}
                        </div>
                        <div :class="['card-body', 'shadow-sm', user.id === props.rowData.admin_id ? '' : 'bg-secondary text-white' ]">
                            {{ props.rowData.text }}

                            <div v-if="props.rowData.tags.length">
                                <hr />
                                <span v-for="(tag, index) in props.rowData.tags" class="badge badge-primary m-1">
                                    {{ tag.text }}
                                </span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a v-if="canEditRelation(props.rowData)" href="#" @click.prevent="editItem(props.rowData, props.rowIndex)">ویرایش</a>
                            <a v-if="canDeleteRelation(props.rowData)" href="#" @click.prevent="deleteItem(props.rowData, props.rowIndex)">حذف</a>
                        </div>
                    </div>
                </template>

            </my-list>
        </modal>
    </div>
</template>

<script>
    import Modal from "../../Modal";

    export default {
        name: 'admin-crm-store-relations2-list',
        components: {Modal},
        data: function () {
            let self = this;

            return {
                loadingAjax: false,
                text: '',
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
            canEditRelation(relation) {
                let self = this;
                let now = new Date();

                now.setSeconds(now.getSeconds() - 300);

                if (self.user.id === relation.admin_id) {
                    if (self.$root.can('update', 'StoreRelation2', self.user)) {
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
                    if (self.$root.can('delete', 'StoreRelation2', self.user)) {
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
                let vueCom = self.$children[0].$children[0].$refs.vuetable;

                if (self.store) {

                    self.apiUrl = self.$root.siteUrl + 'admin/crm/' + self.store.id + '/store-relations2';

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

                $("#admin-crm-store-relations2-list-modal").animate({scrollTop: 0}, "slow");
                $("#admin-crm-store-relations2-list-modal .modal-body").animate({scrollTop: 0}, "slow");
                this.discardItem();
                window.setTimeout(function () {
                    self.selected = data;
                    self.text = data.text;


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
                    axios['put'](self.$root.siteUrl + 'admin/store-relations2/' + self.selected.id,
                        {
                            text: self.text,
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
                    axios['post'](self.$root.siteUrl + 'admin/store-relations2',
                        {
                            text: self.text,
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

                        axios['delete'](self.$root.siteUrl + 'admin/store-relations2/' + data.id)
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
            //window.R = this;
        }
    }
</script>
