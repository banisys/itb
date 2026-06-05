<template>
    <div class="row permissions" :style="show ? '' : 'visibility:hidden;'">
        <div v-for="(resource, attr) in permissionsList" class="col-3 mb-4">
            <div class="card shadow" style="height:100%">
                <h5 class="card-header">
                    <template v-if="attr === 'new'">
                        <select class="form-control" @change="fixResource">
                            <option></option>
                            <option v-for="(res, permName) in availablePermissions()" :value="permName">
                                {{ resources[permName] ? resources[permName]['label'] : permName }}
                            </option>
                        </select>
                    </template>
                    <template v-else>
                        <template v-if="resources[attr]">
                            <i :class="[resources[attr]['icon'], resources[attr]['color']]"></i>
                            {{ resources[attr]['label'] }}
                        </template>
                        <template v-else>
                            {{ attr }}
                        </template>
                    </template>
                </h5>
                <div :class="['card-body']">
                    <template v-if="attr !== 'new'">
                        <template v-if="disabled === false && Object.keys(availableActions(attr)).length > 0">
                            <select class="form-control" @change="addAction($event, attr)">
                                <option></option>
                                <option v-for="(val, action)  in availableActions(attr)" :value="action">
                                    {{ translations[action] }}
                                </option>
                            </select>
                            <hr/>
                        </template>
                        <template v-for="(val, action) in resource">
                            <template v-if="disabled === false">
                            <span :class="['btn', 'm-1', 'btn-sm', actions[action]['color']]"
                                  @click="removeAction(attr, action)">
                                {{ translations[action] }}
                                <i class="fa fa-close"></i>
                            </span>
                            </template>
                            <template v-else>
                            <span :class="['btn', 'm-1', 'btn-sm', actions[action]['color']]">
                                {{ translations[action] }}
                            </span>
                            </template>
                            <input style="display: none;" value="1" type="checkbox"
                                   :name="'permissions[' + attr + '][' + action + ']'"
                                   checked="checked"/>
                        </template>
                    </template>
                </div>
            </div>
        </div>

        <div class="col-3 mb-4" v-if="disabled === false">
            <div class="card shadow" style="height:100%;min-height:156px;" @click="addResource">
                <div class="card-body text-center" style="position: relative;">
                    <i class="fa fa-plus btn-big"></i>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import PermissionRoleMixin from './PermissionRoleMixin.js'
export default {
    name: 'permissions-editor',
    mixins : [PermissionRoleMixin],
    data() {
        return {
            show: true,
            permissionsList: {},
        };
    },
    props: {
        permissions: {
            type: Object,
            required: true,
        },
        disabled: {
            type: Boolean,
            default() {
                return false;
            }
        }
    },
    methods: {
        refresh() {
            let self = this;
            self.show = false;
            self.show = true;
        },
        addResource() {
            let self = this;

            self.permissionsList['new'] = {};
            self.refresh();
        },
        addAction(e, resourceName) {
            let self = this;
            let val = e.target.value;

            if (!val) {
                return false;
            }

            self.permissionsList[resourceName][val] = 1;

            e.target.value = '';
            self.refresh();
        },
        availableActions(resourceName) {
            let self = this;

            let result = {};

            for (let attr in self.allPermissions[resourceName]) {
                if (self.allPermissions[resourceName].hasOwnProperty(attr)) {
                    if (self.permissionsList[resourceName][attr] === undefined) {
                        result[attr] = self.allPermissions[resourceName][attr];
                    }
                }
            }

            return result;
        },
        availablePermissions() {
            let self = this;

            let result = {};

            for (let attr in self.resources) {
                if (self.resources.hasOwnProperty(attr)) {
                    if (self.permissionsList[attr] === undefined) {
                        result[attr] = self.allPermissions[attr];
                    }
                }
            }

            return result;
        },
        fixResource(e) {
            let self = this;
            let val = e.target.value;

            self.permissionsList = self.copy(self.permissionsList, 'new');
            self.permissionsList[val] = self.allPermissions[val];

            self.refresh();
        },
        copy(obj, ignore) {
            let result = {};

            for (let attr in obj) {
                if (obj.hasOwnProperty(attr)) {
                    if (attr !== ignore) {
                        result[attr] = obj[attr];
                    }
                }
            }

            return result;
        },
        removeAction(attr, action) {
            let self = this;
            self.permissionsList[attr] = self.copy(self.permissionsList[attr], action);

            if (Object.keys(self.permissionsList[attr]).length === 0) {
                self.permissionsList = self.copy(self.permissionsList, attr);
            }

            self.refresh();
        }
    },
    mounted() {
        let self = this;

        self.permissionsList = self.copy(self.permissions);
        self.refresh();


    }
}
</script>
