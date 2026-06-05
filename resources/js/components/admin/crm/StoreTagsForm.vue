<template>
    <modal
            id="admin-crm-store-tags-form-modal"
            :title="store ? store.store_name : ''"
            @confirm="confirm"
            @show="refresh"
    >
        <div class="row" v-if="store">
            <div class="col-12">
                <select class="form-control" @change="addTag">
                    <option>از لیست انتخاب کنید</option>
                    <template v-for="tag in allTags">
                        <option v-if="available(tag)" :value="tag.value">{{ tag.text }}</option>
                    </template>
                </select>

                <hr/>

                <span v-for="tag in store_tags" class="btn btn-primary btn-sm m-1 text-left" @click.prevent="removeTag(tag)">
                    <i class="fa fa-close text-light mr-1"></i>{{ tag.text }}
                </span>
            </div>
        </div>
    </modal>
</template>

<script>
    import Modal from "../../Modal";

    export default {
        name: 'admin-crm-store-tags-form',
        components: {Modal},
        data() {
            let self = this;

            return {
                store_tags: [],
            };
        },
        props: {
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
        computed: {},
        methods: {
            available(tag) {
                let self = this;

                let found = self.store_tags.find(function (el) {
                    return parseInt(el.id) === parseInt(tag.value);
                });

                return !found;
            },
            refresh() {
                let self = this;
                let result = [];

                if (self.store && self.store.user) {
                    self.store.user.store_tags.forEach(function (el) {
                        result.push(el);
                    });

                    self.store_tags = result;
                }
            },
            addTag(e) {
                let self = this;
                let id = parseInt(e.target.value);

                let found = self.allTags.find(function (el) {
                    return parseInt(el.value) === parseInt(id);
                });


                self.store_tags.push({
                    id: id,
                    text: found.text
                });
            },
            removeTag(tag) {
                let self = this;
                let found = self.store_tags.find(function (el) {
                    return parseInt(el.id) === parseInt(tag.id);
                });


                self.store_tags.splice(self.store_tags.indexOf(found), 1);
            },
            confirm(callback) {
                let self = this;

                let ids = [];
                self.store_tags.forEach(function (el) {
                    ids.push(el.id);
                });

                //console.log(ids);

                axios['post'](self.$root.siteUrl + 'admin/crm/' + self.store.id + '/update-store-tags',
                    {store_tags: ids})
                    .then(function (response) {
                        self.$emit('callback');
                        if (callback) {
                            callback();
                        }
                    })
                    .catch(function (error) {
                        if (error.response) {
                            if (error.response.data && error.response.data.message) {
                                self.$root.toastr.error(error.response.data.message);
                            } else {
                                self.$root.toastr.error(error.response.statusText);
                            }
                        }
                    });
            },
        },
        mounted() {
            //window.ST = this;
        }
    }
</script>
