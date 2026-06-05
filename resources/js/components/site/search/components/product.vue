<template>
    <a ref="product"
       v-on:click.prevent="onProductClick($store.state.siteUrl + 'p_'+data.id+'.aspx')"
       :href="$store.state.siteUrl + 'p_'+data.id+'.aspx'"
       class="col-xx-3 col-xl-4 col-lg-6 col-md-6 col-sm-12"
    >
        <div class="row" v-if="data && desktop">
            <div class="col-sm-12 text-center position-relative" :class="!data.amount ? 'not-exists' : ''">
            <!--<div v-if="!data.amount" class="position-absolute not-available-box">ناموجود!</div>-->
                <img :src="data.image ? data.image.url['small'] : ''"
                     :alt="data.image ? (data.image.alt ? data.image.alt : data.name) : ''"
                     :title="data.image ? (data.title ? data.image.title : data.title) : ''"
                     width="164" height="150" class="thumb">
            </div>
            <div class="col-sm-12 text-center pt-4 pb-4 mb-3 desktop-name-box">
                {{ data.name }}
            </div>
            <div class="col-sm-12 text-center  pt-2 pb-2 price-box">
                <template v-if="data.amount">
                    {{ data.amount.toLocaleString() }}
                    <span class="text-secondary h6 small">تومان</span>
                </template>
                <template v-else>
                    ناموجود
                </template>
            </div>
            <div class="col-sm-12 text-center text-secondary sellers-box">
                <div class="d-flex align-items-center justify-content-center" v-if="data.sellers_count">
                    <span><i class="it it-store"></i></span>
                    &nbsp;
                    <span>{{ data.sellers_count }} </span>
                    &nbsp;
                    <span>فروشگاه</span>
                </div>
            </div>
        </div>

        <div class="rounded-lg border overflow-hidden" v-else>
            <div class="row">
                <div class="col-6"  :class="!data.amount ? 'not-exists' : ''">
                    <img :src="data.image ? data.image.url['small'] : ''"
                         :alt="data.image ? (data.image.alt ? data.image.alt : data.name) : ''"
                         :title="data.image ? (data.title ? data.image.title : data.title) : ''"
                         class="thumb">
                </div>
                <div class="col-6">
                    <!--          pt-4 pb-4 mb-3-->
                    <div class="col-sm-12 text-left pt-3 mb-3 mobile-name-box">
                        {{ data.name }}
                    </div>
                    <div class="col-sm-12 text-left pt-2 pb-2 mobile-price-box">
                        <template v-if="data.amount">
                            {{ data.amount.toLocaleString() }}
                            <span class="text-secondary h6 small">تومان</span>
                        </template>
                        <template v-else>
                            ناموجود
                        </template>
                    </div>
                    <div class="col-sm-12 text-left pt-2 pb-2 text-secondary mobile-sellers-box">
                        <div class="d-flex align-items-center justify-content-start" v-if="data.sellers_count">
                            <span><i class="it it-store"></i></span>
                            &nbsp;
                            <span>{{ data.sellers_count }} </span>
                            &nbsp;
                            <span>فروشگاه</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </a>
</template>

<script>
export default {
    name: "product",
    data() {
        return {
            archivedSearchedIds: [],
            archivedDataIds: [],
        }
    },
    props: {
        data: {
            type: Object,
            default() {
            }
        },
        searchedIds: {
            type: Array,
            default() {
                return [];
            }
        },
        baseRequestsUrl: {
            type: String,
            required: true
        },
        desktop: {
            type: Boolean,
            required: true
        },
    },
    mounted() {
    },
    methods: {
        onProductClick: function (link) {
            console.log(this.$root);
            let url = new URL(link);
            let params = this.searchedIds.join("-");
            localStorage.removeItem('temporarySearchedIds');
            localStorage.setItem('temporarySearchedIds', params);
            document.location.href = url;
        },
    },
}
</script>

<style lang="scss" scoped>
/*
.not-available-box{
    top: 0;
    bottom: 0;
    width: 90%;
    height: 50px;
    margin: auto;
    background-color: #f1f1f1;
    border-radius: 50px;
    opacity: 0.7;
    line-height: 50px;
}

*/
.not-exists{
    filter: grayscale(100%);
}
.desktop-name-box {
    font-family: "IRANSans";
    overflow: hidden;
    height: 70px;
}

.mobile-name-box {
    font-family: "IRANSans";
    font-size: 12px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.58;
    letter-spacing: -0.36px;
    text-align: right;
    color: #585858;
    height: 55px;
    overflow: hidden;
}

.sellers-box {
    height: 25px;
}

.mobile-price-box {
    font-size: 18px;
    font-weight: bold;
    font-stretch: normal;
    font-style: normal;
    line-height: 0.78;
    letter-spacing: normal;
    text-align: right;
    color: #000;

    span {
        font-size: 9px;
        font-weight: 500;
        color: #757575;
    }
}

.product-box {
    cursor: pointer;
    text-decoration: unset;
    color: black;
    /*transition: transform .2s; !* Animation *!*/
}
</style>
