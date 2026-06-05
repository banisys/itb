<template>
  <div
      class="panel-sidebar"
      :class="isOpened ? 'open' : ''"
  >
    <div @click="isOpened = !isOpened ; $emit('isOpened',isOpened)" class="panel-sidebar-header">
      <i
          v-if="isOpened"
          style="margin: 0 14px 0 14px;" class="seller-menu-icon it it-arrow-right"
      />
      <i
          v-else
          style="margin: 0 14px 0 14px;" class="seller-menu-icon it it-menu_black_48dp"
      >
      </i>
    </div>
    <div style="margin: 0 14px 0 14px;">
      <div class="nav-list" style="overflow: visible;">
        <div v-for="(menuItem, index) in menuItems" :key="index" v-if="!menuItem.hide">
          <div class="item">
            <a
                :class="$root.$route.path === menuItem.link ? 'bg-gray' : ''"
                @click="handleClick(menuItem)"
                :title="[!isOpened ? menuItem.name : '']"
            >
              <span class="position-relative">
                            <i
                                class="seller-menu-icon"
                                :class="menuItem.icon || 'bx-square-rounded'"
                            />
                <template v-if="menuItem.count">
                    <span class="item-count position-absolute num-fa d-flex justify-content-center align-items-center">{{ menuItem.count }}</span>
                </template>
              </span>
              <span class="links_name">{{ menuItem.name }}</span>
            </a>
          </div>
        </div>
        <div>
          <div class="item">
            <a
                :title="[!isOpened ? 'خروج' : '']"
                @click="logout()">
              <i
                  class="it it-logout-icon seller-menu-icon bx-square-rounded"
              />
              <span class="links_name">خروج</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'panel-sidebar',
  props: {
    isMenuOpen: {
      type: Boolean,
      default: true,
    },
    menuItems: {
      type: Array,
      default: () => [
        {
          link: '/seller',
          name: 'داشبورد',
          icon: 'it it-speed',
        },
        {
          link: '#',
          name: 'بارگذاری مدارک',
          icon: 'it it-upload-icon',
        },
        {
          link: '#',
          name: 'پروفایل فروشگاه',
          icon: 'it it-profile-icon',
        },
        {
          link: '#',
          name: 'صندوق پیام',
          icon: 'it it-message-icon',
        },
        {
          link: '/seller/pricing',
          name: 'قیمت گذاری',
          icon: 'it it-product-icon-75',
        },
        {
          link: '#',
          name: 'کالای معلق',
          icon: 'it it-product-icon-75',
        },
        {
          link: '/seller/prices-list',
          name: 'لیست قیمت ها',
          icon: 'it it-list',
        },
        {
          link: '/seller/buying-service',
          name: 'خرید سرویس',
          icon: 'it it-card-icon',
        },
        {
          link: '/seller/financial',
          name: 'مالی',
          icon: 'it it-money-icon',
        },
        {
          link: '#',
          name: 'خرید پنل',
          icon: 'it it-shopping-icon',
        },
        {
          link: '#',
          name: 'ربات',
          icon: 'it it-bot-icon-75',
        },
      ],
    },
    isExitButton: {
      type: Boolean,
      default: true,
    },
  },
  data() {
    return {
      isOpened: false,
    }
  },
  mounted() {
    this.isOpened = this.isMenuOpen
  },
  methods: {
    handleClick(menuItem) {
      if (menuItem.status) {
        this.$root.$router.push(menuItem.link)
      } else {
        document.location.href = this.$store.state.siteUrl + menuItem.link;
      }
    },
    async logout() {
      try {
        this.$store.state.sellerPanelLoadingMode = true;
        await axios.get('logout');
        this.$store.state.sellerPanelLoadingMode = false;
        localStorage.removeItem('token');
        localStorage.removeItem('basicInfos')
        document.location.href = '/seller/logout';
      } catch (error) {
        this.$root.checkAuthorized(error);
      }
    }
  }
}
</script>

<style lang="scss" scoped>
.item-count {
  width: 20px;
  height: 20px;
  background-color: #ce1d24;
  border-radius: 50%;
  left: 5px;
  top: 10px;
  font-size: 14px;
}

.panel-sidebar {
  overflow: hidden;
  position: absolute;
  display: flex;
  flex-direction: column;
  right: -15px;
  top: 0;
  bottom: 0;
  height: 100%;
  min-height: min-content;
  width: 78px;
  z-index: 0;
  transition: all 0.5s ease;
  background-color: #585858;
  border-top-right-radius: 10px;
  border-bottom-right-radius: 10px;

}

.panel-sidebar.open {
  width: 221px;
}

.panel-sidebar .panel-sidebar-header {
  background-color: #000000;
  height: 60px;
  display: flex;
  align-items: center;
  position: relative;
  cursor: pointer;
}

.panel-sidebar-header {
  .seller-menu-icon {
    position: absolute;
    left: 0;
  }
}

.panel-sidebar i {
  height: 60px;
  min-width: 50px;
  font-size: 24px;
  text-align: center;
  line-height: 60px;
}

.panel-sidebar .nav-list {
  padding: 0;
}

.panel-sidebar .item {
  position: relative;
  margin: 8px 0;
  list-style: none;
}

.panel-sidebar .item a {
  cursor: pointer;
  display: flex;
  height: 100%;
  width: 100%;
  border-radius: 12px;
  align-items: center;
  text-decoration: none;
  transition: all 0.4s ease;
}

.panel-sidebar .item a:hover {
  background-color: #4b4b4b;
}

.seller-menu-icon, .panel-sidebar .item a {
  white-space: nowrap;
  font-size: 16px;
  font-weight: 300;
  line-height: 2;
  letter-spacing: normal;
  color: #fff !important;
}

.panel-sidebar .item a .links_name {
  opacity: 0;
  pointer-events: none;
  transition: 0.4s;
}

.panel-sidebar.open .item a .links_name {
  opacity: 1;
  pointer-events: auto;
}

.panel-sidebar .item a:hover .links_name,
.panel-sidebar .item a:hover i {
  transition: all 0.5s ease;
}

.panel-sidebar .item i {
  height: 50px;
  line-height: 50px;
  /*font-size: 18px;*/
  border-radius: 12px;
}

.panel-sidebar div img {
  height: 45px;
  width: 45px;
  object-fit: cover;
  border-radius: 6px;
  margin-right: 10px;
}

.it-menu_black_48dp {
  font-size: 25px !important;
}

.it-arrow-right {
  font-size: 18px !important;
}

.seller-menu-icon {
  transition: all 0.5s ease;
}

.bg-gray {
  background-color: #4b4b4b;
}
</style>
