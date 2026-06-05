<template>
    <div class="floating-bar">
        <div class="cover" @click="isOpened = !isOpened ; $emit('isOpened',isOpened)"></div>
        <div :class="isOpened ? 'show-animation' : 'hide-animation'" class="floating-bar-items position-absolute"
             :style="{height: (itemsCount + 1) * 45 + 10 + 'px'}">

            <div class="nav-list" :style="{height: (itemsCount + 1) * 45 + 1 + 'px'}">
                <div class="item" v-for="(menuItem, index) in menuItems" v-if="!menuItem.onlyDesktop && !menuItem.hide"
                     :key="index"
                     @click="handleClick(menuItem)">
                    <a :class="$root.$route.path === menuItem.link ? 'red-color' : 'gray-color'">
                        <i
                            class="seller-menu-icon"
                            :class="menuItem.icon || 'bx-square-rounded'"
                        />
                        <span class="links_name">{{ menuItem.name }}</span>
                    </a>
                </div>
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
        <div class="footer-box">
            <ul class="d-flex justify-content-around">
                <li @click="$router.push('/seller/pricing'); isOpened = false;">
                    <a :class="$root.$route.path === '/seller/pricing' ? 'red-color' : 'black-color'">
                        <i class="it it-product-icon-75 btn-icon"></i>

                        <span class="btn-name mt-1">قیمت گذاری</span>
                    </a>
                </li>
                <li @click="$router.push('/seller/prices-list'); isOpened = false;">
                    <a :class="$root.$route.path === '/seller/prices-list' ? 'red-color' : 'black-color'">
                        <i class="it it-list2-icon btn-icon"></i>

                        <span class="btn-name mt-1">لیست قیمت ها</span>
                    </a>
                </li>
                <li @click="isOpened =! isOpened" class="position-relative">
                    <a>
                        <i class="it it-more btn-icon" :class="isOpened ? 'red-color' : 'black-color'"></i>

                        <span class="btn-name mt-1" :class="isOpened ? 'red-color' : 'black-color'">بیشتر</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</template>

<script>
export default {
    name: "floatingBar",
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
                    link: 'seller/buying-service',
                    name: 'خرید سرویس',
                    icon: 'it it-card-icon',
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
        this.isOpened = this.isMenuOpen;
    },
    methods: {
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
        },
        migrate(link) {
            this.isOpened = false;
            document.location.href = this.$store.state.siteUrl + link;
        },
        handleClick(menuItem) {
            if (menuItem.status) {
                this.$root.$router.push(menuItem.link)
                this.isOpened = false;
            } else {
                document.location.href = this.$store.state.siteUrl + menuItem.link;
            }
        }
    },
    watch: {
        isOpened: function (val) {
            let $body = $('body');
            if (val) {
                $('.cover').fadeIn(250);
                $body.addClass('overflow-hidden');
                setTimeout(() => {
                    $body.addClass('overflow-hidden');
                }, 200)
            } else {
                $('.cover').fadeOut(250);
                $body.removeClass('overflow-hidden');
            }
        }
    },
    computed: {
        itemsCount: function () {
            return this.menuItems.filter((el) => {
                if (!el.hide) {
                    return !el.onlyDesktop;
                } else {
                    return false
                }
            }).length;
        }
    },
}
</script>

<style lang="scss" scoped>
.it-list2-icon {
    transform: rotate(180deg);
}

.it-more {
    font-weight: bolder;
}

.cover {
    position: fixed;
    background-color: rgba(0, 0, 0, 0.5);
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 9999;
    opacity: 1;
    display: none;
}

.floating-bar {
    bottom: 0;
    left: 0;
    right: 0;
    height: 65px;
    position: fixed;
    width: 100%;
    z-index: 10000;

    .footer-box {
        z-index: 10000;
        width: 100%;
        background-color: white;
        position: relative;
        box-shadow: 0 1px 5px #888;
        color: #585858;
        bottom: 10px;
        ul {
            list-style-type: none;
            padding: 15px 0;

            li {
                width: 70px;
                height: 60px;
                text-align: center;

                a {
                    .btn-icon {
                        font-size: 20px;
                    }

                    .btn-name {
                        margin: auto;
                        display: flex;
                        width: max-content;
                        font-size: .75rem;
                        font-weight: 500;
                        font-stretch: normal;
                        font-style: normal;
                        line-height: normal;
                        letter-spacing: normal;
                        //color: #ce1d24;
                    }
                }
            }
        }
    }
}

/*******************/
.floating-bar-items {
    overflow: hidden;
    transition: all 0.5s ease;
    min-width: 280px;
    display: flex;
    z-index: 10000;
    left: 8%;
    position: relative;
    &::before {
        content: "";
        background-color: white;
        font-weight: bold;
        position: absolute;
        bottom: 3px;
        z-index: 100;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        left: 9%;
        box-shadow: 0 7px 6px 0 rgba(0, 0, 0, 0.16);
    }

    .nav-list {
        overflow: auto; //=> temporary
        //overflow: visible;
        /************/
        top: 0;
        height: 495px;
        background-color: white;
        box-shadow: 0 3px 6px 0 rgba(0, 0, 0, 0.16);
        border-radius: 10px;
        display: flex;
        flex-direction: column;
        width: 100%;
        padding: 0 20px;
        position: relative;

        .item {
            min-height: 45px;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            border-bottom: 1px solid #dee2e6;
            cursor: pointer;

            a {
                font-size: 0.75rem;
                font-weight: 500;
                font-stretch: normal;
                font-style: normal;
                line-height: normal;
                letter-spacing: normal;
                color: #585858;

                i {
                    font-size: 18px;
                    margin-left: 15px;
                }
            }

        }
    }
;
}

.show-animation {
    opacity: 1;
    bottom: 90px;
}

.hide-animation {
    opacity: 0;
    bottom: -630px;
}

.red-color {
    color: #ce1d24;
}

.black-color {
    color: #585858;
}

.gray-color {
    color: #585858;
}
</style>