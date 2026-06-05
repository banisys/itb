<template>
    <div class="card" @keyup.enter="run">
        <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>
        <div class="card-header font-weight-bold">نمایش دسترسی ها</div>
        <div class="card-body row">
            <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12 col-tm-8">
                <!-- url -->
                <div class="mb-2">
                    <label><strong>بخش</strong></label>
                  <div class="input-group">
                    <select class="form-control" v-model="model" @change="changeParam('model')">
                      <option value="">انتخاب بخش</option>
                      <option v-for="(permission,key) in allPermissions" :value="key">{{key}}</option>
                    </select>
                  </div>
                </div>

                <!-- user_id -->
                <div class="mb-2">
                  <label><strong>شناسه کاربر</strong></label>
                  <div class="input-group">
                    <input class="form-control" v-model="user_id" @change="changeParam('user_id')" />
                  </div>
                </div>

                <!-- role_id -->
                <div class="mb-2">
                    <label><strong>نقش</strong></label>
                    <div class="input-group">
                        <select class="form-control" v-model="role_id" @change="changeParam('role_id')">
                          <option value="">انتخاب نقش</option>
                          <option v-for="role in thisRoles" :value="role.id">{{role.name}}</option>
                        </select>
                    </div>
                </div>
                <button class="btn btn-primary-2" @click.prevent="run" :disabled="$root.loading">نمایش</button>
            </div>

            <div class="row col-lg-8 col-md-6 col-sm-12 col-xs-12 col-tm-8">
                  <div class="card w-100">
                      <div class="card-header">نمایش نتیجه</div>
                      <div class="card-body">
                        <template v-for="role in showRoles">
                          <h3>{{role.name}}</h3>
                          <template v-if="role.permissions">
                            <template v-for="(resource, attr) in filterPermissions(role.permissions)">
                                <template v-if="resources[attr]">
                                  <i :class="[resources[attr]['icon'], resources[attr]['color']]"></i>
                                  {{ resources[attr]['label'] }}:
                                  <template v-for="(val, action) in role.permissions[attr]">
                                    <span :class="['btn', 'm-1', 'btn-sm', actions[action]['color']]">
                                        {{ translations[action] }}
                                    </span>
                                  </template>
                                </template>
                                <template v-else>
                                  {{ attr }}
                                </template>
                                <hr />
                              </template>
                          </template>
                        </template>
                        <template v-if="resultNull">
                          <span>نتیجه ای یافت نشد!!!</span>
                        </template>
                      </div>
                  </div>
            </div>
        </div>
    </div>
</template>

<script>
import PermissionRoleMixin from '../../PermissionRoleMixin.js'
export default {
    name: 'admin-laboratory-accessibility',
    mixins: [PermissionRoleMixin],
    components: {},
    data: function () {
        return {
            showRoles: [],
            resultNull: false,
            thisRoles: [],
            user_id: '',
            model: '',
            role_id: '',
            type: ''
        };
    },
    props: {
        roles: {
          type: Array,
          required: true
        },
        user: {
            type: Object,
            required: true
        },
    },
    methods: {
        changeParam(key){
          let self = this
          if (key === 'user_id'){
            self.model = ''
            self.role_id = ''
            self.showRoles = []
          }else if (key === 'role_id'){
            self.model = ''
            self.user_id = ''
            self.showRoles = []
          }else if (key === 'model'){
            self.role_id = ''
            self.user_id = ''
            self.showRoles = []
          }
        },
        testPopulation(permissions) {
          return permissions[self.model]
        },
        filterPermissions(permissions) {

          let self = this
          if (self.model){
            return Object.fromEntries(Object.entries(permissions).filter(([key]) => key.includes(self.model)));
          }
          return permissions
        },
        run() {
          let self = this
          self.$root.loading = true;
          // self.$root.loading = false;
          axios['post'](self.$root.siteUrl + 'admin/laboratory/accessibility/run', {
            user_id: self.user_id,
            role_id: self.role_id,
            model: self.model
          })
          .then(function (response) {
            if (response.data.roles.length === 0){
              self.resultNull = true
            }
            self.showRoles = response.data.roles
            self.type = response.data.type
            self.$root.loading = false;
          })
          .catch(function (error) {
            if (error.response.status === 403){
              self.$root.fireError('عدم دسترسی')
            }else {
              self.$root.fireError(error.response.data.message);
            }
          });
        },
    },
    mounted() {
      this.thisRoles = this.roles;
    }
}
</script>

<style scoped>

</style>
