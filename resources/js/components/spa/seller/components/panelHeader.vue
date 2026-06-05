<template>
  <div class="header col-sm-12 d-flex align-items-center justify-content-between pl-0 pr-0 panel-header-padding header-box border-bottom">
    <div class="d-flex align-items-center justify-content-center">
        <span @click="$emit('onIcon')" class="ml-2 icon-box">
          <i :class="icon"></i>
        </span>
      <span class="ml-3" v-html="title"></span>
    </div>
    <slot name="side"></slot>
  </div>
</template>

<script>
export default {
  name: "panel-header",
  props: [
      'icon', 'title'
  ],
}
</script>

<style lang="scss" scoped>
.header {
  font-size: 18px !important;
  font-weight: 500;
  font-stretch: normal;
  font-style: normal;
  line-height: normal;
  letter-spacing: -0.51px;
  text-align: right;
  color: #585858;
  border-bottom: 1px solid #ce1d24;
  padding: 15px 0;

  .icon-box {
    font-size: 25px;
    cursor: pointer;
  }
}
</style>