<template>
  <div>
    <div v-if="$root.loading" class="loading-ajax">در حال بارگذاری...</div>


    <div class="form-control d-flex align-items-center mb-3 p-2">
      نمایش فیلتر ها به صورت گروه بندی شده:
      <my-single-scroll-check
          :value="showingGroupBaseFilters"
          v-model="showingGroupBaseFilters"
      />
    </div>

    <div>
      <button v-if="$root.can('create', 'GCfield', user)" class="btn btn-primary float-right ml-1"
              @click.prevent="createGroup">
        <i class="fa fa-plus"></i>
        افزودن گروه اتریبیوت
      </button>
      <button v-if="$root.can('_list', 'GCfield', user)" class="btn btn-dark float-right"
              @click.prevent="tableG.refresh()">
        <i class="fa fa-refresh"></i>
      </button>
      <div class="clearfix"></div>
    </div>
    <!-- g-cfield-form-modal -->
    <div class="modal fade" id="g-cfield-form-modal" tabindex="-1" role="dialog"
         aria-labelledby="g-cfield-form-modal-label"
         aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="g-cfield-form-modal-label">{{ gCfieldFormTitle }}</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-row">
              <div class="form-group col-12">
                <label for="g_label"><strong>عنوان</strong></label>
                <input type="text" class="form-control" id="g_label" v-model="g.label"/>
              </div>
              <div class="form-group col-12">
                <label for="g_nickname"><strong>نام دیگر</strong></label>
                <input type="text" class="form-control" id="g_nickname" v-model="g.nickname"/>
              </div>
              <div class="form-group col-12">
                <label for="g_ordering"><strong>ترتیب</strong></label>
                <input type="number" class="form-control" id="g_ordering" min="0" v-model="g.ordering"/>
              </div>
            </div>
          </div>
          <div class="modal-footer" dir="rtl">
            <button class="btn btn-primary" style="margin-right: 0 !important;"
                    @click.prevent="saveGroup">
              <i class="fa fa-save"></i>
              ذخیره
            </button>
            <button class="btn btn-danger" @click.prevent="cancelGroup">
              <i class="fa fa-close"></i>
              انصراف
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- g-cfield-form-modal -->
    <!-- cfields-list-modal -->
    <div class="modal fade" id="cfields-list-modal" tabindex="-1" role="dialog"
         aria-labelledby="cfields-list-modal-label"
         aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="cfields-list-modal-label">افزودن اتریبیوت</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <my-list
                search
                :api-url="apiUrlA"
                :fields="fieldsA"
                :user="user"
                :append-params="{not_category_id: categoryId}"
                :default-custom-actions="[]"
                table-class=""
                :show-params-bar="false"
                :filters="filters">
            </my-list>
          </div>
          <div class="modal-footer" dir="rtl">
            <button class="btn btn-primary" style="margin-right: 0 !important;"
                    @click.prevent="attachCfields">
              <i class="fa fa-save"></i>
              تایید
            </button>
            <button class="btn btn-danger" @click.prevent="cancelCfields">
              <i class="fa fa-close"></i>
              انصراف
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- cfields-list-modal -->

    <!-- merge-modal -->
    <div class="modal fade" id="merge-modal" tabindex="-1" role="dialog"
         aria-labelledby="merge-modal-label"
         aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="merge-modal-label">ادغام اتریبیوت ها</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div v-if="show" class="modal-body text-center p-4">
            <div class="row no-gutters">
              <div class="col-5">
                <div class="card m-0">
                  <div class="card-header">
                    <div style="height: 36px;line-height: 36px;">
                      <template v-if="selectedGCfield">
                        {{
                          '#' + selectedGCfield.id + ' ' + selectedGCfield.label + (selectedGCfield.nickname ? ' (' + selectedGCfield.nickname + ')' : '')
                        }}
                      </template>
                    </div>
                  </div>
                  <div class="card-body">
                    <div style="height: 36px;line-height: 36px;">
                      <template v-if="selectedCfield">
                        {{ selectedCfield.label }}
                      </template>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-2 d-flex justify-content-center align-items-center">
                <i class="it it-back fa-lg"></i>
              </div>
              <div class="col-5">
                <div class="card m-0">
                  <div class="card-header">
                    <select class="form-control" v-model="merge.dst_gid" @change="selectMergeGCfield">
                      <option :value="null">گروه مقصد</option>
                      <option v-for="g in tableG.tableData" :value="g.id">
                        {{ '#' + g.id + ' ' + g.label + (g.nickname ? ' (' + g.nickname + ')' : '') }}
                      </option>
                    </select>
                  </div>
                  <div class="card-body">
                    <select class="form-control" v-model="merge.dst_cid">
                      <option :value="null">اتریبیوت مقصد</option>
                      <option v-for="c in availableCfields()" :value="c.cfield.id">
                        {{ c.cfield.label }}
                      </option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer" dir="rtl">

            <button class="btn btn-danger" data-dismiss="modal">
              <i class="fa fa-close"></i>
              انصراف
            </button>
            <button class="btn btn-dark"
                    :disabled="$root.loading || !merge.src_gid || !merge.src_cid || !merge.dst_gid || !merge.dst_cid"
                    @click.prevent="startMergeCfields">
              <i class="it it-merge"></i>
              تایید
            </button>

          </div>
        </div>
      </div>
    </div>
    <!-- merge-modal -->
    <my-list
        :api-url="apiUrlG"
        :fields="fieldsG"
        :user="user"
        :default-custom-actions="[]"
        table-class="table-div table-g-cfield"
        :show-top-pagination="false"
        :show-bottom-pagination="false"
        :append-params="{category_id: categoryId}"
        :use-state="false"
        @onLoaded="onGLoaded"
        :show-params-bar="false">

      <template slot="card" slot-scope="props">
        <div class="card">
          <div class="card-header">
            <strong>
              {{ props.rowData.label }}
              <template v-if="props.rowData.nickname">
                ({{ props.rowData.nickname }})
              </template>
            </strong>

            <span class="float-right text-sm ml-2 mt-1 text-secondary">
                            #{{ props.rowData.id }}
                        </span>

            <button v-if="$root.can('attach-cfield', 'GCfield', user)"
                    class="btn btn-primary btn-sm float-right" @click.prevent="addCfields(props.rowData)"
                    title="افزودن اتریبیوت">
              <i class="fa fa-plus"></i>
            </button>

            <!--
            <button v-if="$root.can('attach-cfield', 'GCfield', user)"
                    class="btn btn-warning text-white btn-sm float-right"
                    @click.prevent="addIndicatorCField(props.rowData)"
                    title="افزودن اتریبیوت شاخص">
              <i class="fa fa-plus-circle"></i>
            </button>
            -->

            <button v-if="$root.can('update', 'GCfield', user)"
                    class="btn btn-sm btn-success float-right" @click.prevent="editGroup(props.rowData)"
                    title="ویرایش گروه اتریبیوت">
              <i class="fa fa-pencil"></i>
            </button>

            <button v-if="$root.can('delete', 'GCfield', user)"
                    class="btn btn-sm btn-danger float-right" @click.prevent="deleteGroup(props.rowData)"
                    title="حذف گروه اتریبیوت">
              <i class="fa fa-trash"></i>
            </button>

            <button class="btn btn-sm btn-secondary float-right"
                    @click.prevent="$refs['ctable-' + props.rowData.id].refresh()">
              <i class="fa fa-refresh"></i>
            </button>

            <div class="clearfix"></div>
          </div>

          <div class="g-cfields">
            <my-list
                :ref="'ctable-'+ props.rowData.id"
                :api-url="$root.siteUrl + 'admin/g-cfields/' + props.rowData.id + '/cfields'"
                :fields="fieldsC"
                :user="user"
                :append-params="{g_cfield_id: props.rowData.id}"
                :default-custom-actions="[]"
                table-class="table-sm"
                :show-top-pagination="false"
                :show-bottom-pagination="false"
                :row-class="rowClass"
                :use-state="false"
                :sort-order="[{field: 'ordering', sortField: 'ordering', direction: 'asc'}]"
                :show-params-bar="false">

              <template slot="name" slot-scope="props">
                <div>{{ props.rowData.cfield.label }}</div>
                <div class="text-sm text-secondary" :title="props.rowData.cfield.name">
                  {{ props.rowData.cfield.name.substr(0, 50) }}
                </div>
              </template>
              <template slot="i-units" slot-scope="props">
                {{ $refs.attr.getUnitIndicator(props.rowData) }}
              </template>


              <template slot="attr-type" slot-scope="props">
                <template v-if="props.rowData.type === 'string'">
                  رشته ای
                </template>
                <template v-else-if="props.rowData.type === 'numeric'">
                  عددی
                </template>
                <template v-else>
                  بولین
                </template>
              </template>


              <template slot="attr-migration" slot-scope="props2">
                <!--
                <button type="button" class="btn btn-sm btn-primary"
                        @click="$refs['attr-migration'].onAttr(props2.rowData,props.rowData.id,'attrMigrationManagement')">
                  مدیریت انتقال مقادیر
                </button>
                -->
                <button type="button" class="btn btn-sm btn-primary" disabled>
                  مدیریت انتقال مقادیر
                </button>
              </template>


              <template slot="characteristic" slot-scope="props">
                <template v-if="props.rowData.type === 'string'">
                  <template v-if="props.rowData.string_values_type === 'JG'">
                    فقط آزاد
                  </template>
                  <template v-else-if="props.rowData.string_values_type === 'D&G'">
                    آزاد | پیشفرض
                    <template v-if="props.rowData.string_multiple">
                      ( چندگانه )
                    </template>
                  </template>
                  <template v-else>
                    فقط پیشفرض
                    <template v-if="props.rowData.string_multiple">
                      ( چندگانه )
                    </template>
                  </template>
                </template>
                <template v-else-if="props.rowData.type === 'numeric'">
                  <template v-if="$refs.attr.getUnitIndicator(props.rowData)">
                    {{ $refs.attr.getUnitIndicator(props.rowData) }}
                  </template>
                  <template v-else>
                    --
                  </template>
                </template>
                <template v-else>
                  <template v-if="props.rowData.boolean_zero_equal && props.rowData.boolean_one_equal">
                    {{ props.rowData.boolean_zero_equal }}
                    |
                    {{ props.rowData.boolean_one_equal }}
                  </template>
                  <template v-else>
                    -
                    |
                    -
                  </template>

                </template>
              </template>


              <template slot="management" slot-scope="props2">
                <button type="button" class="btn btn-sm btn-primary"
                        @click="$refs['attr'].onAttr(props2.rowData,props.rowData.id,'attrManagement')">
                  مدیریت اتریبیوت
                </button>
              </template>

              <!-----here----->
              <template slot="m-un its" slot-scope="props2">
                <template v-if="props2.rowData.indicator_unit_id && props2.rowData.unit_group_id">
                  <button type="button" class="btn btn-sm btn-danger"
                          @click="onUnitDestroy(props2.rowData,props.rowData.id)">
                    <span class="fa fa-close"></span>
                  </button>
                </template>
                <template v-else>
                  <button type="button" class="btn btn-sm btn-secondary" disabled>
                    <span class="fa fa-close"></span>
                  </button>
                </template>
                <button type="button" class="btn btn-sm btn-primary"
                        @click="$refs.attr.onAttr(props2.rowData,props.rowData.id)">
                  مدیریت واحد ها
                </button>
              </template>
              <!-----here----->


              <template slot="value_rtl" slot-scope="props">
                <div class="custom-control custom-checkbox">
                  <input :id="'value-rtl-' + props.rowData.cfield_id + '-' + props.rowData.g_cfield_id"
                         :checked="props.rowData.value_rtl === 1" type="checkbox" value="1"
                         @change="save(props.rowData, $event, 'value_rtl', props.rowIndex)"
                         class="custom-control-input" tabindex="-1">
                  <label :for="'value-rtl-' + props.rowData.cfield_id + '-' + props.rowData.g_cfield_id"
                         class="custom-control-label"></label>
                </div>
              </template>

              <template slot="icon" slot-scope="props">
                <select class="form-control text-sm form-control-icon" tabindex="-1"
                        @change="save(props.rowData, $event, 'icon', props.rowIndex)">
                  <option></option>
                  <option v-for="icon in icons" :value="icon.name" v-html="icon.code"
                          :selected="props.rowData.icon === icon.name">
                  </option>
                </select>
              </template>

              <template slot="shortname" slot-scope="props">
                <input class="form-control" :value="props.rowData.shortname"
                       @change="save(props.rowData, $event, 'shortname', props.rowIndex)">
              </template>

              <template slot="shortvalue_rtl" slot-scope="props">
                <div class="custom-control custom-checkbox">
                  <input :id="'shortvalue-rtl-' + props.rowData.cfield_id + '-' + props.rowData.g_cfield_id"
                         :checked="props.rowData.shortvalue_rtl === 1" type="checkbox" value="1"
                         @change="save(props.rowData, $event, 'shortvalue_rtl', props.rowIndex)"
                         class="custom-control-input" tabindex="-1">
                  <label :for="'shortvalue-rtl-' + props.rowData.cfield_id + '-' + props.rowData.g_cfield_id"
                         class="custom-control-label"></label>
                </div>
              </template>

              <template slot="filter_status" slot-scope="props">
                <div class="custom-control custom-checkbox">
                  <input :id="'filter-status-' + props.rowData.cfield_id + '-' + props.rowData.g_cfield_id"
                         :checked="props.rowData.filter_status === 1" type="checkbox" value="1"
                         @change="save(props.rowData, $event, 'filter_status', props.rowIndex)"
                         class="custom-control-input" tabindex="-1">
                  <label :for="'filter-status-' + props.rowData.cfield_id + '-' + props.rowData.g_cfield_id"
                         class="custom-control-label"></label>
                </div>
              </template>

              <template slot="ordering" slot-scope="props">
                <input type="number" min="0" class="form-control text-sm" :value="props.rowData.ordering"
                       tabindex="-1"
                       @change="save(props.rowData, $event, 'ordering', props.rowIndex)"/>
              </template>


              <template slot="custom-actions" slot-scope="props">
                <button v-if="$root.can('merge-cfield', 'GCfield', user)"
                        title="ادغام اتریبیوت"
                        class="btn btn-dark btn-sm" @click.prevent="mergeCfield(props.rowData)"
                        tabindex="-1">
                  <i class="it it-merge"></i>
                </button>

                <button v-if="$root.can('move-cfield', 'GCfield', user)"
                        title="جابجایی اتریبیوت"
                        class="btn btn-dark btn-sm" @click.prevent="moveCfield(props.rowData)"
                        tabindex="-1">
                  <i class="it it-move"></i>
                </button>

                <button v-if="$root.can('detach-cfield', 'GCfield', user)"
                        title="حذف اتریبیوت از این گروه"
                        class="btn btn-danger btn-sm" @click.prevent="detachCfield(props.rowData)"
                        tabindex="-1">
                  <i class="fa fa-trash"></i>
                </button>
              </template>

            </my-list>
          </div>
        </div>
      </template>
    </my-list>
    <!---------------------------------units--------------------------------->
    <attr-management
        :user="user"
        ref="attr"
        @refresh="(id) => {this.$refs['ctable-' + id].refresh()}"
    ></attr-management>
    <!--
    <attr-migration-management
        :user="user"
        @refresh="(id) => {this.$refs['ctable-' + id].refresh()}"
        ref="attr-migration"
    ></attr-migration-management>
    -->
    <!---------------------------------units--------------------------------->
  </div>
</template>

<script>
import AttrManagement from "./attr-management/Index"
import AttrMigrationManagement from "./attr-migration-management/Index";
import mySingleScrollCheck from "../../common/mySingleScrollCheck";

export default {
  components: {AttrManagement, AttrMigrationManagement, mySingleScrollCheck},
  name: 'admin-category-g-cfields-list',
  data() {
    let self = this;
    return {
      showingGroupBaseFilters: false,
      last_change: null,
      icons: [
        {name: 'guaranty-2', code: '&#xe900;'},
        {name: 'calendar', code: '&#xe901;'},
        {name: 'cart-2', code: '&#xe902;'},
        {name: 'sim-card', code: '&#xe903;'},
        {name: 'description-2', code: '&#xe904;'},
        {name: 'hashtag-square-o', code: '&#xe905;'},
        {name: 'history', code: '&#xe906;'},
        {name: 'horn', code: '&#xe907;'},
        {name: 'link', code: '&#xe908;'},
        {name: 'phone-3', code: '&#xe909;'},
        {name: 'price', code: '&#xe90a;'},
        {name: 'product-2', code: '&#xe90b;'},
        {name: 'question-circle-o', code: '&#xe90c;'},
        {name: 'shield-star', code: '&#xe90d;'},
        {name: 'star-circle', code: '&#xe90e;'},
        {name: 'title', code: '&#xe90f;'},
        {name: 'urgent', code: '&#xe910;'},
        {name: 'about-us', code: '&#xe911;'},
        {name: 'advertising', code: '&#xe912;'},
        {name: 'advertising-unit', code: '&#xe913;'},
        {name: 'alert', code: '&#xe914;'},
        {name: 'arrow-down', code: '&#xe915;'},
        {name: 'arrow-down-fill', code: '&#xe916;'},
        {name: 'arrow-left', code: '&#xe917;'},
        {name: 'aumento-de-ventas', code: '&#xe918;'},
        {name: 'bag', code: '&#xe919;'},
        {name: 'camera', code: '&#xe91a;'},
        {name: 'cancel', code: '&#xe91b;'},
        {name: 'card', code: '&#xe91c;'},
        {name: 'cart', code: '&#xe91d;'},
        {name: 'category', code: '&#xe91e;'},
        {name: 'cctv', code: '&#xe91f;'},
        {name: 'compare-prices', code: '&#xe920;'},
        {name: 'computer', code: '&#xe921;'},
        {name: 'conciencia', code: '&#xe922;'},
        {name: 'contact-us', code: '&#xe923;'},
        {name: 'criticism-unit', code: '&#xe924;'},
        {name: 'customer-network', code: '&#xe925;'},
        {name: 'description', code: '&#xe926;'},
        {name: 'direct-selling', code: '&#xe927;'},
        {name: 'discount', code: '&#xe928;'},
        {name: 'uniE929', code: '&#xe929;'},
        {name: 'uniE92A', code: '&#xe92a;'},
        {name: 'down', code: '&#xe92b;'},
        {name: 'electronic', code: '&#xe92c;'},
        {name: 'email', code: '&#xe92d;'},
        {name: 'Question-icon-75', code: '&#xe92e;'},
        {name: 'facebook', code: '&#xe92f;'},
        {name: 'fax', code: '&#xe930;'},
        {name: 'gadget', code: '&#xe931;'},
        {name: 'game-console', code: '&#xe932;'},
        {name: 'guaranty', code: '&#xe933;'},
        {name: 'home', code: '&#xe934;'},
        {name: 'instagram', code: '&#xe935;'},
        {name: 'laptop', code: '&#xe936;'},
        {name: 'linkedin', code: '&#xe937;'},
        {name: 'list', code: '&#xe938;'},
        {name: 'location', code: '&#xe939;'},
        {name: 'mobile', code: '&#xe93a;'},
        {name: 'multimedia', code: '&#xe93b;'},
        {name: 'network', code: '&#xe93c;'},
        {name: 'service', code: '&#xe93d;'},
        {name: 'new-product-unit', code: '&#xe93e;'},
        {name: 'news', code: '&#xe93f;'},
        {name: 'notification', code: '&#xe940;'},
        {name: 'office-mashin', code: '&#xe941;'},
        {name: 'online-market', code: '&#xe942;'},
        {name: 'phone', code: '&#xe943;'},
        {name: 'phone-2', code: '&#xe944;'},
        {name: 'printer', code: '&#xe945;'},
        {name: 'print2', code: '&#xe946;'},
        {name: 'product', code: '&#xe947;'},
        {name: 'rate', code: '&#xe948;'},
        {name: 'reply-o', code: '&#xe949;'},
        {name: 'rules', code: '&#xe94a;'},
        {name: 'sales-cash', code: '&#xe94b;'},
        {name: 'sales-end-user', code: '&#xe94c;'},
        {name: 'sales-government', code: '&#xe94d;'},
        {name: 'sales-location', code: '&#xe94e;'},
        {name: 'search', code: '&#xe94f;'},
        {name: 'server', code: '&#xe950;'},
        {name: 'share', code: '&#xe951;'},
        {name: 'software', code: '&#xe952;'},
        {name: 'specificities', code: '&#xe953;'},
        {name: 'store', code: '&#xe954;'},
        {name: 'support-unit', code: '&#xe955;'},
        {name: 'tablet', code: '&#xe956;'},
        {name: 'telegram', code: '&#xe957;'},
        {name: 'time', code: '&#xe958;'},
        {name: 'twitter', code: '&#xe959;'},
        {name: 'up', code: '&#xe95a;'},
        {name: 'user', code: '&#xe95b;'},
        {name: 'user-feedback', code: '&#xe95c;'},
        {name: 'user-login', code: '&#xe95d;'},
        {name: 'account', code: '&#xe95e;'},
        {name: 'view', code: '&#xe95f;'},
        {name: 'uniE960', code: '&#xe960;'},
        {name: 'uniE961', code: '&#xe961;'},
        {name: 'uniE962', code: '&#xe962;'},
        {name: 'warranty', code: '&#xe963;'},
        {name: 'website', code: '&#xe964;'},
        {name: 'arrow-up', code: '&#xe965;'},
        {name: 'category-list', code: '&#xe966;'},
        {name: 'aparat', code: '&#xe967;'},
        {name: 'back', code: '&#xe968;'},
        {name: 'arrow-right', code: '&#xe969;'},
        {name: 'not-view', code: '&#xe96a;'},
        {name: 'add_box', code: '&#xe96b;'},
        {name: 'add_circle_outline', code: '&#xe96c;'},
        {name: 'add_circle', code: '&#xe96d;'},
        {name: 'add', code: '&#xe96e;'},
        {name: 'cancel1', code: '&#xe96f;'},
        {name: 'check_circle_outline', code: '&#xe970;'},
        {name: 'check_circle', code: '&#xe971;'},
        {name: 'clock', code: '&#xe972;'},
        {name: 'close', code: '&#xe973;'},
        {name: 'done1', code: '&#xe974;'},
        {name: 'fingerprint', code: '&#xe975;'},
        {name: 'publish', code: '&#xe976;'},
        {name: 'remove_circle_outline', code: '&#xe977;'},
        {name: 'remove_circle', code: '&#xe978;'},
        {name: 'remove', code: '&#xe979;'},
        {name: 'rotate_left', code: '&#xe97a;'},
        {name: 'rotate_right', code: '&#xe97b;'},
        {name: 'bitcoin', code: '&#xe97c;'},
        {name: 'enamad', code: '&#xe97d;'},
        {name: 'screen-share', code: '&#xe97e;'},
        {name: 'review', code: '&#xe97f;'},
        {name: 'trash-bin', code: '&#xe980;'},
        {name: 'sort', code: '&#xe981;'},
        {name: 'pencil', code: '&#xe982;'},
        {name: 'filter', code: '&#xe983;'},
        {name: 'extend', code: '&#xe984;'},
        {name: 'new-ad', code: '&#xe985;'},
        {name: 'my-ads', code: '&#xe986;'},
        {name: 'time-2', code: '&#xe987;'},
        {name: 'store-2', code: '&#xe988;'},
        {name: 'check', code: '&#xe989;'},
        {name: 'liftup', code: '&#xe98a;'},
        {name: 'speed', code: '&#xe98b;'},
        {name: 'uniE98C', code: '&#xe98c;'},
        {name: 'uniE98D', code: '&#xe98d;'},
        {name: 'zoom-in', code: '&#xe98e;'},
        {name: 'thumb-up', code: '&#xe98f;'},
        {name: 'thumb-up-o', code: '&#xe990;'},
        {name: 'black-white', code: '&#xe991;'},
        {name: 'bell-o', code: '&#xe992;'},
        {name: 'compare', code: '&#xe993;'},
        {name: 'heart', code: '&#xe994;'},
        {name: 'heart-o', code: '&#xe995;'},
        {name: 'warning', code: '&#xe997;'},
        {name: 'wifi', code: '&#xe996;'},
        {name: 'battery', code: '&#xe998;'},
        {name: 'diaphragm', code: '&#xe999;'},
        {name: 'display', code: '&#xe99a;'},
        {name: 'mobile-ram', code: '&#xe99b;'},
        {name: 'storage', code: '&#xe99c;'},
        {name: 'avatar', code: '&#xe99d;'},
        {name: 'reply', code: '&#xe99e;'},
        {name: 'cpu', code: '&#xe99f;'},
        {name: 'tablet-screen-size', code: '&#xe9a0;'},
        {name: 'dialer-sip', code: '&#xe9a1;'},
        {name: 'disc', code: '&#xe9a2;'},
        {name: 'flash-on', code: '&#xe9a3;'},
        {name: 'frequancy', code: '&#xe9a4;'},
        {name: 'two-side-paper', code: '&#xe9a5;'},
        {name: 'volume-up', code: '&#xe9a6;'},
        {name: 'laptop-screen-size', code: '&#xe9a7;'},
        {name: 'like-o', code: '&#xe9a8;'},
        {name: 'verified', code: '&#xe9a9;'},
        {name: 'circle-up', code: '&#xe9aa;'},
        {name: 'circle-down', code: '&#xe9ab;'},
        {name: 'mobile-screen-size', code: '&#xe9ac;'},
        {name: 'computer-ram', code: '&#xe9ad;'},
        {name: 'hdd', code: '&#xe9ae;'},
        {name: 'ssd', code: '&#xe9af;'},
        {name: 'lan', code: '&#xe9b0;'},
        {name: 'storage1', code: '&#xe9b1;'},
        {name: 'download', code: '&#xe9b2;'},
        {name: 'hdmi', code: '&#xe9b3;'},
        {name: 'robot', code: '&#xe9b4;'},
        {name: 'move', code: '&#xe9b5;'},
        {name: 'merge', code: '&#xe9b6;'},
        {name: 'microphone', code: '&#xe9b7;'},
        {name: 'night-vision', code: '&#xe9b8;'},
        {name: 'noise-canceling', code: '&#xe9b9;'},
        {name: 'touch', code: '&#xe9ba;'},
        {name: 'convert', code: '&#xe9bb;'},
        {name: 'desktop-windows', code: '&#xe9bc;'},
        {name: 'usb-c', code: '&#xe9bd;'},
        {name: 'usb', code: '&#xe9be;'},
        {name: 'it-sort-icon', code: '&#xe9bf;'},
        {name: 'it-list2-icon', code: '&#xe9c0;'},
        {name: 'it-card-icon', code: '&#xe9c1;'},
        {name: 'it-warning-icon', code: '&#xe9c2;'},
        {name: 'it-logout-icon', code: '&#xe9c5;'},
        {name: 'it-external-link-outline-icon', code: '&#xe9c6;'},
        {name: 'it-more', code: '&#xe9c7;'},
        {name: 'it-compare', code: '&#xe9c8;'},
        {name: 'it-compare', code: '&#xe9c8;'},
        {name: 'it-violation-icon', code: '&#xe9c9;'},
        {name: 'it-product-icon-75', code: '&#xe9ca;'},
        {name: 'it-view-icon', code: '&#xe9cb;'},
        {name: 'it-upload-icon', code: '&#xe9cc;'},
        {name: 'it-trash-icon', code: '&#xe9cd;'},
        {name: 'it-update-icon', code: '&#xe9ce;'},
        {name: 'it-user-icon', code: '&#xe9cf;'},
        {name: 'it-showing-product-icon', code: '&#xe9d0;'},
        {name: 'it-shopping-icon', code: '&#xe9d1;'},
        {name: 'it-profile-icon', code: '&#xe9d2;'},
        {name: 'it-list-icon', code: '&#xe9d3;'},
        {name: 'it-category-list', code: '&#xe9d4;'},
        {name: 'it-message-icon', code: '&#xe9d5;'},
        {name: 'it-password-icon', code: '&#xe9d6;'},
        {name: 'it-open-mail-icon', code: '&#xe9d7;'},
        {name: 'it-power-icon', code: '&#xe9d8;'},
        {name: 'it-price2-icon', code: '&#xe9d9;'},
        {name: 'it-price-icon', code: '&#xe9da;'},
        {name: 'it-edit-icon', code: '&#xe9db;'},
        {name: 'it-expire-icon', code: '&#xe9dc;'},
        {name: 'it-bot-icon-75', code: '&#xe9dd;'},
        {name: 'it-filter-icon', code: '&#xe9de;'},
        {name: 'it-info-icon', code: '&#xe9e0;'},
        {name: 'it-info-outline-icon', code: '&#xe9e1;'},
        {name: 'it-link-icon', code: '&#xe9e2;'},
        {name: 'it-back-circle2-icon', code: '&#xe9e3;'},
        {name: 'it-diagram', code: '&#xe9e4;'},
      ],
      changeFlag: false,
      show: false,
      //tables: {},
      gCfieldFormTitle: null,
      g: {
        category_id: null,
        label: null,
        nickname: null,
        ordering: 0,
      },
      fieldsG: [
        {
          name: '__slot:card',
          dataClass: 'p-2',
        },
      ],
      fieldsC: [
        {
          name: '__slot:name',
          title: 'نام فیلد',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: '__slot:management',
          title: 'مدیریت اتریبیوت',
          // sortField: 'value_rtl',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: '__slot:attr-type',
          title: 'نوع اتریبیوت',
          // sortField: 'value_rtl',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: '__slot:characteristic',
          title: 'مشخصه',
          // sortField: 'value_rtl',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        /*
      {
        name: '__slot:attr-migration',
        title: 'تبدیل مقادیر قدیمی',
        // sortField: 'value_rtl',
        titleClass: 'text-center',
        dataClass: 'text-center',
      },
        */
        {
          name: '__slot:value_rtl',
          title: 'RTL',
          sortField: 'value_rtl',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:icon',
          title: 'آیکون',
          sortField: 'icon',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:shortname',
          title: 'نام کوتاه',
          sortField: 'shortname',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '110px',
        },
        {
          name: '__slot:shortvalue_rtl',
          title: 'rtl',
          sortField: 'shortvalue_rtl',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__slot:ordering',
          title: 'ترتیب',
          sortField: 'ordering',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '80px',
        },
        {
          name: '__slot:filter_status',
          title: 'استفاده در فیلتر',
          titleClass: 'text-center',
          dataClass: 'text-center',
        },
        {
          name: '__slot:custom-actions',
          title: '',
          titleClass: 'text-left',
          dataClass: 'text-center nowrap',
          width: '1%',
        },
        {
          name: 'cfield_id',
          title: '#',
          sortField: 'cfield_id',
          titleClass: 'text-center',
          dataClass: 'text-center text-sm text-secondary',
          width: '1%',
        },
      ],
      fieldsA: [
        {
          name: '__sequence',
          title: 'ردیف',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: '__checkbox',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '1%',
        },
        {
          name: 'label',
          title: 'نام فیلد',
          sortField: 'label',
          titleClass: 'text-left nowrap',
          dataClass: 'text-left',
        },
        {
          name: 'name',
          title: 'نام انگلیسی',
          sortField: 'name',
          titleClass: 'text-center nowrap',
          dataClass: 'text-center',
        },
        {
          name: 'id',
          title: 'شناسه',
          sortField: 'id',
          titleClass: 'text-center',
          dataClass: 'text-center',
          width: '80px',
        },
      ],
      appendParams: {},
      filters: [],
      merge: {
        src_gid: null,
        src_cid: null,
        dst_gid: null,
        dst_cid: null,
      },
      selectedGCfield: null,
      selectedCfield: null,
    };
  },
  props: {
    user: {
      type: Object,
      required: true
    },
    categoryId: {
      type: Number,
      required: true
    },
    uNAS: {
      type: [Number, Boolean],
      required: true
    },
  },
  computed: {
    apiUrlG: function () {
      return this.$root.siteUrl + 'admin/g-cfields';
    },
    apiUrlA: function () {
      return this.$root.siteUrl + 'admin/c-fields';
    },
    tableG() {
      return this.$children[2] ? this.$children[2].$refs.vuetable : null;
    },
    tableA() {
      return this.$children[1] ? this.$children[1].$refs.vuetable : null;
    },
  },
  methods: {
    createGroup() {
      let self = this;

      self.g = {
        category_id: self.categoryId,
        label: null,
        nickname: null,
        ordering: 0,
      };

      self.gCfieldFormTitle = 'افزودن گروه اتریبیوت';
      $('#g-cfield-form-modal').modal('show');
    },
    cancelGroup() {
      $('#g-cfield-form-modal').modal('hide');
    },
    deleteGroup(data) {
      let self = this;

      axios['delete'](self.apiUrlG + '/' + data.id)
          .then(function (response) {
            self.$root.toastr.success(response.data.message);
            self.tableG.refresh();
          })
          .catch(function (error) {
            self.$root.fireError(error);
          });
    },
    editGroup(data) {
      let self = this;

      self.g.id = data.id;
      self.g.category_id = self.categoryId;
      self.g.label = data.label;
      self.g.nickname = data.nickname;
      self.g.ordering = data.ordering;

      self.gCfieldFormTitle = 'ویرایش گروه اتریبیوت';
      $('#g-cfield-form-modal').modal('show');
    },
    addCfields(data) {
      let self = this;

      self.g.id = data.id;
      self.tableA.selectedTo = [];
      self.tableA.refresh();
      $('#cfields-list-modal').modal('show');
    },


    addIndicatorCField(data) {
      this.g.id = data.id;
      $('#indicator-c-field').modal('show');
    },


    save(data, e, field_name, index) {
      let self = this;
      let el = e.target;

      self.last_change = data.cfield_id + '-' + data.g_cfield_id;
      let val = el.value;
      if (['value_rtl', 'shortvalue_rtl', 'filter_status'].indexOf(field_name) !== -1) {
        val = el.checked ? 1 : 0;
      }
      let dat = {cfield_id: data.cfield_id};
      dat[field_name] = val;

      self.$refs['ctable-' + data.g_cfield_id].$refs.vuetable.tableData[index][field_name] = val;
      self.$refs['ctable-' + data.g_cfield_id].silent = true;
      $(el).attr('disabled', 'disabled');

      axios['post'](self.apiUrlG + '/' + data.g_cfield_id + '/save-cfield', dat)
          .then(function (response) {
            $(el).removeAttr('disabled');
          })
          .catch(function (error) {
            self.$root.fireError(error);
            self.$refs['ctable-' + data.g_cfield_id].refresh()
          });
    },
    mergeCfield(data) {
      let self = this;

      self.merge.src_gid = data.g_cfield_id;
      self.merge.src_cid = data.cfield.id;
      self.merge.dst_gid = null;
      self.merge.dst_cid = null;

      self.selectedGCfield = self.tableG.tableData.find(function (el) {
        return el.id === data.g_cfield_id;
      });
      self.selectedCfield = data.cfield;

      $('#merge-modal').modal();
    },
    startMergeCfields() {
      let self = this;

      self.$swal({
        title: 'اطلاعات موجود در اتریبیوت مبدا به اتریبیوت مقصد منتقل و سپس اتریبیوت مبدا حذف خواهد شد. عملیات قابل بازگشت نیست آیا مطمئن هستید؟',
          icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'شروع انتقال',
        cancelButtonText: 'انصراف',
      }).then(function (result) {
        if (result.value) {

          self.$root.loading = true;
          axios['post'](self.apiUrlG + '/merge-c-field', self.merge)
              .then(function (response) {
                self.$root.loading = false;
                $('#merge-modal').modal('hide');
                self.$root.toastr.success(response.data.message);
                self.$refs['ctable-' + self.merge.src_gid].refresh();
                self.$refs['ctable-' + self.merge.dst_gid].refresh();
              })
              .catch(function (error) {
                self.$root.fireError(error);
              });
        }
      });
    },
    moveCfield(data) {
      let self = this;

      let options = {};
      self.tableG.tableData.forEach(function (el) {
        if (el.id !== data.g_cfield_id) {
          options[el.id] = '#' + el.id + ' ' + el.label + (el.nickname ? '(' + el.nickname + ')' : '');
        }
      });

      self.$swal({
        title: 'لطفا گروه مقصد را از لیست انتخاب کنید.',
          icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'انتقال',
        cancelButtonText: 'انصراف',
        input: 'select',
        inputOptions: options,
        inputPlaceholder: 'از لیست انتخاب کنید',
      }).then(function (result) {
        if (result.value) {
          axios['post'](self.apiUrlG + '/move-c-field', {
            cfield_id: data.cfield_id,
            from: data.g_cfield_id,
            to: result.value,
          })
              .then(function (response) {
                self.$root.toastr.success(response.data.message);
                self.$refs['ctable-' + data.g_cfield_id].refresh();
                self.$refs['ctable-' + result.value].refresh();
              })
              .catch(function (error) {
                self.$root.fireError(error);
              });
        }
      });
    },
    detachCfield(data) {
      let self = this;

      self.$swal({
        title: 'حذف شود؟',
          icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'بله حذف کن',
        cancelButtonText: 'انصراف',
      }).then(function (result) {
        if (result.value) {
          axios['post'](self.apiUrlG + '/detach-c-field', {cfield_id: data.cfield_id, g_cfield_id: data.g_cfield_id})
              .then(function (response) {
                self.$root.toastr.success(response.data.message);
                self.$refs['ctable-' + data.g_cfield_id].refresh();
              })
              .catch(function (error) {
                self.$root.fireError(error);
              });
        }
      });
    },
    attachCfields() {
      let self = this;

      let ids = self.tableA.selectedTo;
      let gid = self.g.id;
      //console.log(ids);

      axios['post'](self.apiUrlG + '/attach-c-field', {ids: ids, category_id: self.categoryId, g_cfield_id: gid})
          .then(function (response) {
            self.$root.toastr.success(response.data.message);
            self.$refs['ctable-' + gid].refresh();
            $('#cfields-list-modal').modal('hide');
          })
          .catch(function (error) {
            self.$root.fireError(error);
          });
    },
    cancelCfields() {
      $('#cfields-list-modal').modal('hide');
    },
    saveGroup() {
      let self = this;

      if (self.g.id) {
        axios['put'](self.apiUrlG + '/' + self.g.id, self.g)
            .then(function (response) {
              self.$root.toastr.success(response.data.message);
              self.tableG.refresh();
              $('#g-cfield-form-modal').modal('hide');
            })
            .catch(function (error) {
              self.$root.fireError(error);
            });
      } else {
        axios['post'](self.apiUrlG, self.g)
            .then(function (response) {
              self.$root.toastr.success(response.data.message);
              self.tableG.refresh();
              $('#g-cfield-form-modal').modal('hide');
            })
            .catch(function (error) {
              self.$root.fireError(error);
            });
      }
    },
    rowClass(data) {
      if (data.icon || data.shortname) {
        return 'table-success';
      }

      if (this.last_change === data.cfield_id + '-' + data.g_cfield_id) {
        return 'last-change';
      }

      return '';
    },
    onGLoaded() {
      let self = this;

      self.tableG.tableData.forEach(function (el) {
        self.$refs['ctable-' + el.id].refresh();
      });
    },
    selectMergeGCfield(e) {
      this.merge.dst_cid = null;
    },
    availableCfields() {
      let self = this;

      if (self.merge.dst_gid) {
        return self.$refs['ctable-' + self.merge.dst_gid].$refs.vuetable.tableData;
      }

      return [];
    },
  },
  mounted() {
    this.tableG.refresh();
    this.show = true;
    this.showingGroupBaseFilters = this.uNAS;
  },
  watch: {
    showingGroupBaseFilters: {
      handler(v) {//using-new-attr-structure
        axios['post'](this.$root.siteUrl + 'admin/categories/' + this.categoryId + '/showing-group-base-filters',
            {
              'showing_group_base_filters': this.showingGroupBaseFilters,
            }
        )
            .then(function (response) {
              //$(el).removeAttr('disabled');
            })
            .catch(function (error) {
              //self.$root.fireError(error);
            });
      }
    }
  }
}
</script>
<style scoped>
.cursor-pointer {
  cursor: pointer !important;
}
</style>
<style>
.vue-multi-select > .btn-select > .buttonLabel {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.vue-multi-select > .btn-select {
  width: 100%;
  text-align: right !important;
  height: 45px;
}

.vue-multi-select > .checkboxLayer {
  right: 0;
}

.inputFilter {
  min-height: 29px;
  padding-right: 15px;
}

.inputFilter::placeholder {
  opacity: 0 !important;
}

.line > .clearButton {
  left: 0;
  right: unset !important;
  background-color: red !important;
  color: white !important;
  font-size: 18px;
}
</style>
