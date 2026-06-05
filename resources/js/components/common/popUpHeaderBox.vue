<template>
    <div
        class="col-sm-12 d-flex align-items-center justify-content-between pl-0 pr-0 pt-3 pb-3 header-box">
        <div class="d-flex align-items-center justify-content-center">
                  <span @click="$emit('close')">
                     <i class="it it-close"></i>
                  </span>
            <span class="ml-4">{{title}}</span>
        </div>
    </div>
</template>

<script>
export default {
    name: "popUpHeaderBox",
    props: {
        title: {
            type: String,
            required: true
        }
    }
}
</script>

<style lang="scss" scoped>
.header-box {
    font-size: 18px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.82;
    letter-spacing: -0.66px;
    text-align: right;
    color: #585858;
    border-bottom: 1px solid #ce1d24;

    .it-close {
        font-size: 17px;
        cursor: pointer;
    }
}
</style>