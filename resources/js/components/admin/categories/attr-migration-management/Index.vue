<template>
  <div
      class="modal fade"
      :id="`attrMigrationManagement`"
      tabindex="-1"
      role="dialog"
      :aria-labelledby="`attrMigrationManagementLabel`"
      aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" :id="`attrMigrationManagementLabel`">
            مدیریت انتقال مقادیر قدیمی در اتریبیوت
            <template v-if="currentRowData">
              {{ currentRowData.cfield.label }}
            </template>
          </h5>
        </div>
        <div class="modal-body mx-auto w-100">
          <div class="row">
            <div class="container-box">
              <div class="row">
                <template v-if="attrType === 'numeric'">
                  <attr-numeric
                      :numeric-units="numericUnits"
                      @refresh="onRefresh"
                      class="col-sm-12"
                      :user="user"
                      :current-row-data="currentRowData"></attr-numeric>
                </template>
                <template v-if="attrType === 'string'">
                  <attr-string
                      ref="attrString"
                      @refresh="onRefresh"
                      class="col-sm-12"
                      :user="user"
                      :current-row-data="currentRowData"
                      :string-values="stringValues"
                  ></attr-string>
                </template>
                <template v-if="attrType === 'boolean'">
                  <attr-boolean
                      @refresh="onRefresh"
                      class="col-sm-12"
                      :user="user"
                      :current-row-data="currentRowData"></attr-boolean>
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import AttrBoolean from "./components/AttrBoolean";
import AttrNumeric from "./components/AttrNumeric";
import AttrString from "./components/AttrString";
import IndexMixin from "../attr-mixins/IndexMixin";

export default {
  components: {AttrBoolean, AttrString, AttrNumeric},
  mixins: [IndexMixin],
  name: "attrMigrationManagement",
}
</script>

<style scoped>
.container-box {
  min-height: 50px;
  width: 100%;
}
</style>
