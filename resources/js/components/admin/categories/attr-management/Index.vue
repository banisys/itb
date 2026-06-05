<template>
  <div
      @click="e => onClose(e)"
      class="modal fade"
      :id="`attrManagement`"
      tabindex="-1"
      role="dialog"
      :aria-labelledby="`attrManagementLabel`"
      aria-hidden="true">
      <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" :id="`attrManagementLabel`">
              مدیریت اتریبیوت
              <template v-if="currentRowData && isModalOpen">
                {{ currentRowData.cfield.label }}
              </template>
            </h5>
          </div>
          <div class="modal-body mx-auto w-100">
            <template v-if="isModalOpen">
              <div class="row">
                <div class="col-sm-12">
                  <my-select
                      :value="attrType"
                      class="input-box w-100"
                      :vSelectData="reformatVSelectData('نوع واحد',attrTypes,false,
                                        {
                                          optionLabelName: 'name',
                                          optionValueName: 'value',
                                        },false)"
                      @change="v => onAttrType(v)"
                  />
                </div>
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
                          :string-groups="stringGroups"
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
            </template>
          </div>
        </div>
      </div>
  </div>
</template>

<script>
import AttrBoolean from "./components/AttrBoolean";
import AttrNumeric from "../attr-management/components/AttrNumeric/Index";
import AttrString from "./components/AttrString";
import IndexMixin from "../attr-mixins/IndexMixin";
export default {
  components: {AttrBoolean, AttrString, AttrNumeric},
  mixins: [IndexMixin],
  name: "attrManagement",
}
</script>

<style scoped>
.container-box {
  min-height: 50px;
  width: 100%;
}
</style>
