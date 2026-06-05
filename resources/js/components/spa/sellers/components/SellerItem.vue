<template>
  <div class="d-flex seller-item px-2 pt-3 pb-2 border">

    <div class="img-box d-flex flex-column justify-content-between align-items-center">
      <div class="w-100 d-flex flex-column justify-content-center">
        <a :title="data.store_name" :href="`/${data.url}`" class="a-img-box" target="_blank" style="cursor: pointer;">
          <img :src="data.logo ?? require('./no-panel-image.png')" width="85" height="85" :alt="data.store_name">
        </a>

        <a target="_blank" href="/seller/tickets?edit_information=1" v-if="user?.seller?.store_name === data.store_name"
          class="btn btn-sm btn-primary mt-3" style="font-size: 11px;">
          ویرایش اطلاعات
        </a>
      </div>
    </div>

    <div class="content-box">
      <div class="w-100 seller-title">
        <a target="_blank" :title="data.store_name" :href="`/${data.url}`">
          {{ data.store_name }}
        </a>
      </div>
      <div class="w-100 seller-description overflow-hidden">
        {{ data.description }}
      </div>
    </div>

    <div class="contact-box d-flex flex-column justify-content-around align-items-center">
      <template v-for="(connection, index) in finalConnections">


        <div v-if="index < itemNum" :title="titleDefiner(connection)"
          class="contact-section pr-2 pl-2 rounded w-100 d-flex align-items-center justify-content-end mb-2">

          <div class="contact-text-box pr-2" :class="[connection.dir === 'rtl' ? 'text-center' : 'text-center']"
            :dir="connection.dir">

            <template v-if="connection.email">
              {{ connection.title }}:
              <a v-if="user">{{ connection.value }}</a>
              <a v-else href="/login">***</a>
            </template>

            <template v-else-if="connection.tel">
              <a :href="`tel:${connection.value}`">{{ connection.value }}</a>
            </template>

            <template v-else-if="connection.link">
              <a target="_blank" :href="connection.value">{{ connection.value }}</a>
            </template>

            <template v-else-if="connection.show === 'value'">
              {{ connection.value }}
            </template>

            <template v-else>
              {{ connection.title }}:
              {{ connection.value }}
            </template>
          </div>

          <div class="contact-icon-box">
            <span :style="{ color: connection.color }" :class="`it it-${connection.icon}`"></span>
          </div>

        </div>


      </template>
      <div style="width: 100%;height: 20px">
        <div class="more-btn-box hover-pointer" @click="expandItem">
          <template v-if="!showDetails">
            <span class="it it-arrow-down" style="font-size: 10px;"></span>
          </template>
          <template v-else>
            <span class="it it-arrow-up" style="font-size: 9px;"></span>
          </template>
        </div>
      </div>

    </div>
  </div>
</template>

<script>
import StarRating from "vue-star-rating";

export default {
  data() {
    return {
      showDetails: false,
      finalConnections: [],
      defaultConnections: {
        mobile: {
          title: 'موبایل',
          icon: 'mobile',
          link: true,
          color: '#1a73e8',
          value: null,
          show: 'value',
          dir: 'ltr',
          tel: true
        },
        website: {
          title: 'وبسایت',
          icon: 'website',
          link: true,
          color: '#1a73e8',
          value: null,
          show: 'value',
          dir: 'ltr'
        },
        instagram: {
          title: 'اینستاگرام',
          icon: 'instagram',
          link: true,
          color: '#FD1D1D',
          value: null,
          show: 'value',
          dir: 'ltr'
        },
        linkedin: {
          title: 'لینکدین',
          icon: 'linkedin',
          link: true,
          color: '#0e76a8',
          value: null,
          show: 'value',
          dir: 'ltr'
        },
        telegram: {
          title: 'تلگرام',
          icon: 'telegram',
          link: true,
          color: '#229ED9',
          value: null,
          show: 'value',
          dir: 'ltr'
        },
        tel: {
          title: 'تلفن',
          icon: 'phone-2',
          link: false,
          color: '#1a73e8',//temp
          value: null,
          show: 'value',
          dir: 'ltr',
          tel: true
        },
        fax: {
          title: 'فکس',
          icon: 'fax',
          link: false,
          color: '#800080',//temp
          value: null,
          show: 'value',
          dir: 'ltr'
        },
        manager_name: {
          title: 'مدیر',
          icon: 'user-icon',
          link: false,
          color: '#1a73e8',
          value: null,
          show: 'title-value',
          dir: 'rtl'
        },
        operator_name: {
          title: 'مسئول',
          icon: 'user-icon',
          link: false,
          color: '#1a73e8',
          value: null,
          show: 'title-value',
          dir: 'rtl'
        },
        manager_email: {
          title: 'ایمیل مدیر',
          icon: 'email',
          link: false,
          color: '#08851b',
          value: null,
          show: 'title-value',
          dir: 'rtl',
          email: true
        },
        operator_email: {
          title: 'ایمیل مسئول',
          icon: 'email',
          link: false,
          color: '#08851b',
          value: null,
          show: 'title-value',
          dir: 'rtl',
          email: true
        },
        city: {
          title: 'شهر',
          icon: 'sales-location',
          link: false,
          color: '#dc3545',
          value: null,
          show: 'title-value',
          dir: 'rtl'
        },
        address: {
          title: 'آدرس',
          icon: 'location',
          link: false,
          color: '#dc3545',
          value: null,
          show: 'title-value',
          dir: 'rtl'
        }
      },
      itemNum: 3
    }
  },
  name: "SellerItem",
  components: { StarRating },
  props: ['data', 'user'],
  methods: {
    titleDefiner(connection) {

      if (connection.title.search('ایمیل') !== -1 && !this.user) {
        return 'برای رویت آدرس ایمیل ابتدا وارد حساب کاربری خود شوید.';
      }

      let title = '';
      if (connection.show === 'value') {
        title = connection.value;
      } else {
        title = connection.title + ':' + connection.value
      }
      return title;
    },
    expandItem() {
      this.showDetails = !this.showDetails
      this.itemNum === 3 ? this.itemNum = 100 : this.itemNum = 3
    },
    onFilter(data) {

      this.$root.$refs.sellersPage.$refs.sellersList.getData({ q: data.store_name })
      this.$root.$refs.sellersPage.$refs.sellersMap.getData({ q: data.store_name })

      this.$root.$refs.sellersPage.showDetail(this.finalConnections, this.data)
    }
  },
  mounted() {

    Object.entries(this.data.connections).forEach(value => {
      this.defaultConnections[value[0]].value = value[1]
      if (value[1]) {

        if (this.defaultConnections[value[0]].title === 'موبایل') {
          if (parseInt(this.defaultConnections[value[0]].value)) {
            this.finalConnections.push(this.defaultConnections[value[0]])
          }

        } else {
          this.finalConnections.push(this.defaultConnections[value[0]])
        }

      }
    })
  }
}
</script>

<style lang="scss" scoped>
.seller-title {
  a {
    &:hover {
      color: #c8041c !important;
      //text-decoration: underline;
      cursor: pointer;
    }
  }

}

.more-btn-box {
  width: 100%;
  text-align: center;
  height: 20px;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 5px;
  background-color: rgb(244, 244, 244);
}

.more-details-box {
  width: 300px;
  background-color: white;
  box-shadow: 0 3px 14px rgba(0, 0, 0, 0.4);
  height: 90px;
  bottom: 25px;
  border-radius: 5px;
  left: -20px;
  padding: 10px 15px;
  font-size: 12px;
  //font-weight: bold;
  overflow-x: auto;
}

.seller-title {
  font-size: 16px;
  font-weight: 600;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.5;
  letter-spacing: normal;
  text-align: right;
  color: #373737;
}

@media (max-width: 1199px) {
  .seller-title {
    font-size: 14px;
  }

  .seller-description {
    font-size: 11px;
  }
}

.seller-description {
  font-size: 12px;
  font-weight: normal;
  font-stretch: normal;
  font-style: normal;
  line-height: 1.5;
  letter-spacing: normal;
  text-align: right;
  //color: #373737;
  height: 90px;
  color: grey;
  padding-left: 15px;
}

.seller-item {

  margin-top: 15px;
  border-radius: 10px;

  &:nth-child(1) {
    margin-top: 0;
  }

  .img-box {
    width: 100px;
    height: 130px;
  }

  .content-box {
    padding-right: 20px;
    width: calc(100% - 250px);

  }

  .contact-box {

    width: 150px;

    .contact-section {
      background-color: rgb(244, 244, 244);
      height: 25px;

      .contact-icon-box {
        width: 15px;
      }

      .contact-text-box {
        width: calc(100% - 15px);
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
        font-size: 13px;
        //font-weight: bold;
      }
    }

    .more-contact-section {
      min-height: 25px;
      height: max-content !important;

      .contact-text-box {
        white-space: normal !important;
        text-overflow: unset !important;
        overflow: unset !important;
      }
    }
  }
}

@media(max-width: 1300px) {
  .content-box {
    width: 100% !important;
  }

  .contact-box {
    display: none !important;
  }
}

.hover-pointer {
  &:hover {
    background-color: gainsboro !important;
    cursor: pointer;
  }
}

.a-img-box {
  width: 85px;
  height: 85px;
  border-radius: 50%;
  overflow: hidden;
  background-color: rgb(244, 244, 244)
}
</style>