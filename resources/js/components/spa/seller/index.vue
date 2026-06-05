<template>
  <div class="num-fa">
    <div class="container banner-container mt-2 mb-2">
      <banner
          :ext-id="'banners-position-14'"
          :api-url="$store.state.siteUrl + 'seller?ctrl=ajax.banners'"
          position="position-14"></banner>
    </div>
    <div class="container spa-panel-container">
      <my-modal
          :modal-key="'loader-modal'"
          :open="$store.state.sellerPanelLoadingMode"
          :showType="'loader'">
      </my-modal>
      <div v-if="$root.$data.generalLoadingMode" class="loading-ajax">در حال بارگذاری...</div>
      <div class="pl-3 pr-3 panel-rounded bg-white position-relative main-box">
        <sidebar
            v-if="$root.$data.desktop"
            :isMenuOpen="isDesktopMenuOpen"
            @isOpened="isDesktopMenuOpen = !isDesktopMenuOpen"
            :menuItems="menuItems"
            class="d-inline-block panel-sidebar"/>
        <floating-bar
            v-else
            :menuItems="menuItems"
            :isMenuOpen="isMobileMenuOpen"
            @isOpened="isMobileMenuOpen = !isMobileMenuOpen"
        />
        <transition name="fade" mode="out-in" v-on:after-enter="afterEnter" appear>
          <router-view
              ref="view"
              :isMenuOpen="$root.$data.desktop ? isDesktopMenuOpen : isMobileMenuOpen"
              :current-route-data="$root.searchArrObj('link',$route.path,menuItems)"
              :class="isDesktopMenuOpen ? 'container-close' : ''"
              class="box-container d-inline-block float-right"/>
        </transition>
        <div class="clearfix"></div>
      </div>

    </div>
    <div class="container banner-container mt-2 mb-2">

      <banner
              :ext-id="'banners-position-19'"
              :api-url="$store.state.siteUrl + 'seller?ctrl=ajax.banners'"
              position="position-19"></banner>

    </div>
  </div>
</template>
<script>
import sidebar from "./components/sidebar";
import myModal from "./components/myModal";
import floatingBar from "./components/floatingBar"
import axios from "axios";
import store from "../../../store/store";
import banner from "../../Banner";
// import logoutSellerMixin from "./components/logoutSellerMixin";
// canViewSbProducts
export default {
  name: 'index',
  components: {
    sidebar,
    myModal,
    floatingBar,
    banner
    // logoutSellerMixin
  },
  data() {
    return {
      basicInfos: false,
      isDesktopMenuOpen: true,
      isMobileMenuOpen: false,
      loader: false,
    }
  },

  computed: {
    menuItems: function () {

      // canViewSbProducts

      return [
        {
          link: '/seller',
          name: 'داشبورد',
          icon: 'it it-speed',
          status: true,
          onlyDesktop: false,
          hide: false
        },
        {
          name: 'بارگذاری مدارک',
          link: '/seller/documents',
          icon: 'it it-upload-docs',
          status: true,
          onlyDesktop: false,
          hide: false
        },
        {
          name: 'اطلاعات فروشگاه',
          link: '/seller/store-infos',
          icon: 'it it-no-fill-profile',
          status: true,
          onlyDesktop: false,
          hide: false
        },


        {
          name: 'صندوق پیام',
          link: '/seller/messages',
          icon: 'it it-email',
          status: true,
          onlyDesktop: false,
          hide: false,
          count: this.$root.systemMessagesCount + this.$root.generalMessagesCount,
        },

        /*
        {
            name: 'صندوق پیام سیستم',
            link: 'seller/admin-messages',
            icon: 'it it-message-icon',
            status: false,
            onlyDesktop: false,
            hide: false
        },
        {
            name: 'صندوق پیام کاربران',
            link: 'seller/user-messages',
            icon: 'it it-message-icon',
            status: false,
            onlyDesktop: false,
            hide: false
        },
        */
        {
          link: '/seller/pricing',
          name: 'قیمت گذاری',
          icon: 'it it-no-fill-product',
          status: true,
          onlyDesktop: true,
          hide: false
        },
        {
          name: 'لیست قیمت ها',
          //link: 'seller/prices',
          link: '/seller/prices-list',
          icon: 'it it-list-icon',
          status: true,
          onlyDesktop: true,
          hide: false
        },
        {
          name: 'تعلیقات کالاها',
          link: '/seller/violations',
          icon: 'it it-info-outline-icon',
          status: true,
          onlyDesktop: false,
          hide: false
        },
        {
          name: 'خرید سرویس',
          link: '/seller/buying-service',
          icon: 'it it-card-icon',
          status: true,
          onlyDesktop: false,
          hide: false
        },
        {
          name: 'مالی',
          link: '/seller/financial',
          icon: 'it it-money-icon',
          status: true,
          onlyDesktop: false,
          hide: false
        },
        {
          name: 'تغییر رمز',
          link: '/seller/password',
          icon: 'it it-icon-key',
          status: true,
          onlyDesktop: false,

        },
        {
          name: 'ربات سایت خوان',
          link: '/seller/site-reader-bot',
          icon: 'it it-icon-web-robot',
          status: true,
          onlyDesktop: false,
          hide: this.basicInfos ? !this.basicInfos['canViewSbProducts'] : false
        },
        {
          name: 'ربات قیمت خوان',
          link: '/seller/price-reader-bot',
          icon: 'it it-icon-price-robot',
          status: true,
          onlyDesktop: false,
          hide: false
        },
        {
          name: 'پشتیبانی',
          link: '/seller/tickets',
          icon: 'it it-support',
          status: true,
          onlyDesktop: false,
          hide: false,
          count: this.$root.unreadTicketsCount,
        },
      ];
    },
  },
  methods: {
    async checkBasicInfos() {
      if (!this.basicInfos) {
        axios.defaults.baseURL = store.state.siteUrl + 'api/seller-dashboard/';
        axios.defaults.headers.common['Authorization'] = 'Bearer ' + this.$store.state.token;
        axios.defaults.headers.common['Accept'] = 'application/json';
        let response = await axios.get('get-basic-infos');
        this.basicInfos = response.data;
      }
    },
    afterEnter: function (el) {
    }
  },
  watch: {
    '$store.state.token': function (token) {
      if (token) {
        this.checkBasicInfos();
      }
    }
  },
  mounted() {
    if (this.$store.state.token) {
      this.checkBasicInfos();
    }
  }
}
</script>
<style scoped lang="scss">
.banner-container {
  min-height: max-content !important;
}

.loading-ajax {
  top: 0;
  right: 0;
  left: 0;
  width: max-content;
  margin: auto;
  z-index: 10000000000000;
}

.box-container {
  /*background-color: #fff;*/
  /*z-index: 1;*/
  /*position: relative;*/
}

.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s
}

.fade-enter, .fade-leave-active {
  opacity: 0
}

.main-box {
  width: 100%;
}

.box-container {
  transition: all 0.5s ease;
  width: calc(100% - 60px);
  /*font-family: "IRANSansFA";*/
}

.panel-rounded {
  border-radius: 10px;
}

.container-close {
  width: calc(100% - 203px);
}

.spa-panel-container {
  /*min-height: 715px;*/
  min-height: 830px;
  margin-bottom: 15px;
  display: flex;
  flex-direction: row;
}

@media (max-width: 1199px) {
  .panel-sidebar {
    display: none !important;
  }

  .box-container {
    width: 100%;
    padding-right: 0;
  }
}

@media (max-width: 1499px) {
  .spa-panel-container {
    max-width: 100%;
    padding-right: 30px;
  }
}

@media (max-width: 575px) {
  .spa-panel-container {
    max-width: 100%;
    padding: 0;
    margin: 0;
  }
}
</style>
<style lang="scss">
.rejected-box{
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  top: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  font-weight: bold;
  font-size: 25px;
}

.fade-enter-active,
.fade-leave-active {
  & > * {
    transition-duration: 200ms;
    transition-property: opacity, transform;
    transition-timing-function: cubic-bezier(.6, .15, .35, .8);
  }

}

$delay: 100ms;
$delayStep: 100ms;
.fade-enter,
.fade-leave-to {
  & > * {
    opacity: 0;
    transform: translateY(40px);
  }
}

.fade-enter-active {
  & > * {
    &:nth-child(2) {
      transition-delay: $delay;
    }

    &:nth-child(3) {
      transition-delay: $delay + $delayStep;
    }
  }
}

.fade-leave-active {
  & > * {
    &:nth-child(1) {
      transition-delay: $delay + $delayStep;
    }

    &:nth-child(2) {
      transition-delay: $delay;
    }
  }
}

/***************************/
.max-content {
  width: max-content;
}

.disabled {
  color: lightgray !important;
}

/******************/
.cursor-pointer {
  cursor: pointer;
}

.light-shadow {
  box-shadow: 0 3px 6px 0 rgba(0, 0, 0, 0.05);
}

/******************/
.swal2-confirm, .swal2-cancel {
  min-width: 130px;
  width: max-content;
  height: 40px;
  padding: 5px 18px;
  border-radius: 5px !important;
  font-size: 16px !important;
  font-weight: normal;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.67;
  letter-spacing: normal;
  text-align: center;
}

.swal2-confirm {
  background-color: #1a73e8 !important;
}

.swal2-cancel {
  background-color: #585858 !important;
}

/******************/
.fade-text {
  font-size: 12px;
  font-weight: normal;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.67;
  letter-spacing: normal;
  color: #3d3c3c;
}

@media (min-width: 1200px) and (max-width: 1299px) {
  .custom-actions {
    width: 115px !important;

    .actions-container {
      display: block !important;
      padding: 0 !important;

      .btn-box {
        display: inline-block;
        margin: 5px;
        line-height: 33px;
      }
    }
  }
}

.sort-icon-up {
  font-size: 8px;
  height: max-content;
  top: 0;
  bottom: 0;
  margin: auto;
  padding-right: 5px;
  color: grey;
}

.sort-icon-down {
  color: grey;
  font-size: 8px;
  height: max-content;
  top: 0;
  bottom: 0;
  margin: auto;
  padding-left: 5px;
}

.rotate {
  transform: rotate(180deg);
}

.green-color {
  color: #00b930;
}

.yellow-color {
  color: #f18900;
}

.red-color {
  color: #d10808;
}

.blue-color {
  color: rgb(26, 115, 232);
}

.gray-color {
  color: #8b8b8b;
}

.blue-bg-color {
  background-color: rgb(26, 115, 232);
}

.green-bg-color {
  background-color: #00b930;
}

.gray-bg-color {
  background-color: #585858;
}

.red-bg-color {
  background-color: #d10808;
}

.yellow-bg-color {
  background-color: #f18900;
}

.light-yellow-bg-color {
  background-color: #fffcee !important;
}

.light-gray-bg-color {
  background-color: #f8f8f8;
}

/*********

$black: #363839;
$gray: #bdc1c6;
$white: #fff;
$blue: rgb(26, 115, 232);
input[type="checkbox"] {
    position: relative;
    width: 1.5em;
    height: 1.5em;
    color: $black;
    border: 1px solid $gray;
    border-radius: 4px;
    appearance: none;
    outline: 0;
    cursor: pointer;
    transition: background 175ms cubic-bezier(0.1, 0.1, 0.25, 1);
    @media (max-width: 991px) {
        width: 1em;
        height: 1em;
    }

    &::before {
        position: absolute;
        content: '';
        display: block;
        top: 2px;
        left: 7px;
        width: 8px;
        height: 14px;
        border-style: solid;
        border-color: $white;
        border-width: 0 2px 2px 0;
        transform: rotate(45deg);
        opacity: 0;
        @media (max-width: 991px) {
            top: 1px;
            left: 4px;
            width: 6px;
            height: 10px;
        }
    }

    &:checked {
        color: $white;
        border-color: $blue;
        background: $blue;

        &::before {
            opacity: 1;
        }

        ~ label::before {
            clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
        }
    }
}
**********/

.store-btn {
  width: max-content;
  height: 40px;
  border-radius: 5px;
  line-height: 40px;
  text-align: center;
}

.cancel-btn {
  width: 110px;
  height: 40px;
  border-radius: 5px;
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.16);
  background-color: #585858;
  text-align: center;
}

.store-btn, .cancel-btn {
  font-size: 18px;
  font-weight: normal;
  font-stretch: normal;
  font-style: normal;
  color: #fff;
  padding: 0 0.5rem;
}

/*panel*/
.blue-btn {
  background-color: #1a73e8 !important;
  color: white;
}

.blue-btn:hover {
  color: white;
}

.gray-btn {
  background-color: #585858 !important;
  color: white;
}

.gray-btn:hover {
  color: white;
}

.green-btn {
  background-color: #039428 !important;
  color: white;
}

.green-btn:hover {
  color: white;
}

.num-en {
  font-family: 'IRANSans';
}

/*****table******/
.prices-table {
  thead {
    position: sticky;
    top: 0;
    z-index: 10;
  }

  tbody {
    z-index: 5;
  }
}

table {
  font-size: 15px;

  thead {
    tr {
      th {
        font-size: 14px;
      }

      .checkbox-box {
        line-height: 50%;

        input {
          background-color: white;
        }
      }
    }
  }

  tbody {
    tr {
      .checkbox-box {
        line-height: 50%;
      }

      transition: all 0.2s ease;
    }
  }
}

/*****responsive*****/
.product-name-container {
  min-width: max-content;
}

.product-name {
  font-size: 14px;
  font-weight: 500;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.69;
  letter-spacing: normal;
  text-align: right;
  color: #3d3c3c;

  ul {
    display: flex;
    margin: 0;
    list-style-type: none;
    width: 100%;
    padding: 0;

    li {
      /*  font-size: 15px;
        font-weight: 500;
        font-stretch: normal;
        font-style: normal;
        line-height: 1.69;
        letter-spacing: normal;
        text-align: right;
        color: #3d3c3c;*/

      &:nth-child(2) {
        width: 100%;
        align-items: baseline;
        font-size: 14px;
      }
    }
  }
}

.bold-text {
  font-weight: bold;
}

@media(max-width: 1499px) {
  .responsive-text {
    font-size: 12px;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.58;
    letter-spacing: -0.36px;
    text-align: right;
    color: #585858;
    font-weight: bold;
  }
  .product-name {
    ul {
      li {
        &:nth-child(2) {
          min-width: unset;
          font-size: 12px;
          font-stretch: normal;
          font-style: normal;
          line-height: 1.58;
          letter-spacing: -0.36px;
          text-align: right;
          color: #585858;
          overflow: hidden;

          .text-box {
            font-weight: bold;
          }
        }
      }
    }
  }
}


/**********
.product-name{
    width: 300px;
}
@media(max-width: 1299px) {
    .product-name{
        width: 200px;
    }
}

@media(min-width: 992px) {
    table {
        tbody {
            tr {
                &:hover {
                    background-color: #eeeeee;
                }
            }
        }
    }
}

@media(max-width: 991px) {
    .product-name-container {
        min-width: unset;
    }
    .product-name{
        width: 100%;
    }
}
*/

.btn-box {
  margin-right: 10px;
  width: 33px;
  height: 33px;
  box-shadow: 0 2px 5px 0 rgba(0, 0, 0, 0.15);
  background-color: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 6px;
  font-size: 15px;
  cursor: pointer;
}

.cursor-pointer {
  cursor: pointer;
}

.arrow-top {
  transform: rotate(90deg);
}

.arrow-bottom {
  transform: rotate(270deg);
}

.arrow-top, .arrow-bottom {
  font-size: 12px;
  color: grey;
}

/**********************/
.alert-box {
  min-width: 576px;
  width: 100%;
  min-height: 40px;
  padding: 10px;
  border-radius: 5px;
  font-size: 14px;
  font-weight: normal;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.9;
  letter-spacing: normal;
  text-align: right;
  color: #000;
}

.vpd-icon-btn {
  background-color: rgb(65, 125, 244);
  height: 34px;
  margin: 0;
}

/*******************************/

.advanced-search-box {
  box-shadow: 0 2px 5px 0 rgba(0, 0, 0, 0.15);
  color: black;
  cursor: pointer;
  height: 45px;
  border-radius: 5px;

  .advanced-search-icon-box {
    width: 46px;
    height: 27px;
    border-right: solid 1px lightgray;
    font-size: 18px;
  }

  .advanced-search-text-box {
    width: 100%;
  }

  @media(max-width: 768px) {
    margin-right: 0;
  }
}

.disabled-search-box {
  background-color: #f1f1f1;
}

.search-box .btn {
  &:before {
    display: none !important;
  }

  background-color: unset !important;
  border: none !important;
}

.search-box {
  .reload-icon-box {
    cursor: pointer;
    background-color: #d10808;
    color: white;
    border-radius: 5px;
    margin-right: 10px;
    width: 46px;
    height: 45px;
    font-size: 20px;

    span {
      font-weight: bold;
    }
  }
}

.panel-search-box {
  height: 46px;
  border-radius: 5px;
  background-color: #f8f8f8;
  width: 100%;

  input {
    height: 46px;
    border: unset;
    background-color: transparent;
  }

  .it-search {
    transform: rotateY(180deg);
    color: #989898;
    font-size: 15px;
    font-weight: bolder;
  }
}

/*******************************/
.opacity-0 {
  opacity: 0 !important;
}

.vuetable-empty-result {
  padding-top: 15px !important;
}

/*******************************/
.detail-box {
  width: 100%;
  border-radius: 5px;
  //background-color: #f9f9f9;
  overflow: hidden;

  .title-box {
    height: 36px;
    font-size: 14px;
    font-weight: 500;
    font-stretch: normal;
    font-style: normal;
    line-height: 1.71;
    letter-spacing: normal;
    text-align: right;
    color: #fff;
  }
;

  .content-box {
    font-size: 15px;
    font-weight: normal;
    font-style: normal;
    line-height: 2.5;
    letter-spacing: -0.48px;
    color: #000;
    height: 60px;
    border: 2px solid #f1f1f1;
    border-top: none;
    border-bottom-right-radius: 5px;
    border-bottom-left-radius: 5px;
  }
}

/*******************************/
.it-list-icon {
  transform: rotate(180deg);
}

/*******************************/
/*
.margin-top-5-minus{
    margin-top: -5px;
}
*/
/*******************************/
.progress-bar {
  height: 5px;
  border-radius: 10px;
  background-color: #f1f1f1;
  width: 100%;

  div {
    width: 0;
    transition: all 1s ease;
    height: 5px;
    top: 0;
    bottom: 0;
    background-color: #1a73e8;
    left: 0;
    border-radius: 10px;
  }
}
</style>
