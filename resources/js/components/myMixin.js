export default {
    data() {
        return {
            state_category_menu: false,
        };
    },
    methods: {
        checkRedirect() {
            let location = window.location.href;
            let redirect = localStorage.getItem('redirect');
            if (redirect && (location.indexOf('/user') > 0 || location.indexOf('/seller') > 0 || location.indexOf('/admin') > 0)) {
                localStorage.removeItem('redirect');
                window.location = redirect;
            }
        },
        middleComponent() {
            return this.requesterComponent;
        },
        isNumeric(str) {
            if (typeof str == "number") {
                return true;
            } else if (typeof str != "string") {
                return false;
            }

            return !isNaN(str) && !isNaN(parseFloat(str));
        },
        showPassword(e, pid) {
            let el = e.target;
            let x = document.getElementById(pid);

            if (x.type === 'password') {
                x.type = 'text';
                el.classList.remove("it-view");
                el.classList.add("it-not-view");
            } else {
                x.type = 'password';
                el.classList.remove("it-not-view");
                el.classList.add("it-view");
            }
        },
        setCityPreCode(e, pre_tel_id, pre_fax_id) {
            let el = e.target;
            let pre_code = '';

            if (el) {
                let elopt = el.options[el.selectedIndex];
                if (elopt) {
                    pre_code = elopt.parentElement.getAttribute('data-code');
                }
            }

            $(pre_fax_id).val(pre_code);
            $(pre_tel_id).val(pre_code);
        },
        showGotoTopButton() {
            $(document.body).append('<span id="back2Top" class="btn fa fa-chevron-up btn-info"></span>');
            $("#back2Top").click(function (event) {
                event.preventDefault();
                $("html, body").animate({scrollTop: 0}, "slow");
                return false;
            });
            $(window).scroll(function () {
                //console.log('dddddddd');
                let height = $(window).scrollTop();
                if (height > 100) {
                    $('#back2Top').fadeIn();
                } else {
                    $('#back2Top').fadeOut();
                }
            });
            //
        },
        sticky() {
            let navbarWhite, stickyWhite, smallLogo, navbarRed, stickyRed;


            navbarWhite = document.getElementById("mega-menu");
            navbarRed = document.getElementById("main-menu");
            smallLogo = document.getElementById("small-logo");

            if (!navbarWhite || !navbarRed || !smallLogo) {
                return false;
            }

            stickyWhite = navbarWhite.offsetTop;
            stickyRed = navbarRed.offsetParent.offsetTop;

            let prevScrollpos = window.pageYOffset;


            window.onscroll = function () {


                // stickyWhite////
                //console.log('stickyWhite');

                if (window.pageYOffset >= stickyWhite) {
                    navbarWhite.classList.add("sticky-white");
                } else {
                    navbarWhite.classList.remove("sticky-white");
                }


                // stickyRed
                //console.log('stickyRed');

                let currentScrollPos = window.pageYOffset;
                let nearBottom = false;
                if ($(window).scrollTop() + $(window).height() > $(document).height() - 50) {
                    nearBottom = true;
                }

                if (window.pageYOffset > stickyRed) {
                    //console.log('1');
                    // must set sticky
                    navbarRed.classList.add("sticky-red");

                    if (prevScrollpos > currentScrollPos) {
                        navbarWhite.classList.add("sticky-white-red");
                        smallLogo.classList.add("small-logo-show");
                        navbarRed.classList.add("scroll-up");
                        navbarRed.classList.remove("scroll-down");
                    } else {
                        if (nearBottom === true) {
                            navbarWhite.classList.add("sticky-white-red");
                            smallLogo.classList.add("small-logo-show");
                            navbarRed.classList.add("scroll-up");
                            navbarRed.classList.remove("scroll-down");
                        } else {
                            navbarWhite.classList.remove("sticky-white-red");
                            smallLogo.classList.remove("small-logo-show");
                            navbarRed.classList.remove("scroll-up");
                            navbarRed.classList.add("scroll-down");
                        }
                    }
                } else {
                    //console.log('2');
                    // must unset sticky//
                    navbarWhite.classList.remove("sticky-white-red");
                    smallLogo.classList.remove("small-logo-show");
                    navbarRed.classList.remove("sticky-red");
                    navbarRed.classList.remove("scroll-up");
                    navbarRed.classList.remove("scroll-down");
                }

                //console.log('stickyRed = ' + stickyRed);

                //console.log('ok new');

                prevScrollpos = currentScrollPos;
            };
        },
        gtag(arg1, arg2, arg3) {
            /*console.log(arg1);
            console.log(arg2);
            console.log(arg3);
            return;*/
            window.gtag(arg1, arg2, arg3);
        },
        initTooltips() {
            //$('[data-toggle="tooltip"]').tooltip('dispose').tooltip();
            window.setTimeout(function () {
                let t = $('[data-toggle="tooltip"]');
                if (t.tooltip) {
                    t.tooltip('dispose').tooltip();
                }
            }, 1000);
        },
        preventEnterForSubmitForm() {
            /*$(window).keydown(function (event) {
                if (event.keyCode == 13) {
                    event.preventDefault();
                    return false;
                }
            });*/
        },
        run(e) {
            let self = this;

            let temp = e.split('.');
            if (window[temp[0]]) {
                window[temp[0]][temp[1]]();
            } else {
                window.setTimeout(function () {
                    self.run(e);
                }, 500);
            }
        },
        showPopupMessages() {
            let self = this;
            window.showPopupMessages = function (count, role_id) {
                let type = 'user';
                if (role_id === '2') {
                    type = 'seller';
                }
                if (window.location.href.search('/admin-messages') === -1) {
                    self.$swal({
                        title: 'شما ' + count + ' پیغام خوانده نشده از طرف مدیر سایت دارید!',
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'مشاهده',
                        cancelButtonText: 'بعدا میبینم',
                    }).then(function (result) {
                        if (result.value) {
                            window.location = self.$root.siteUrl + type + '/admin-messages';
                        } else if (result.dismiss === 'cancel') {
                            axios['post'](self.$root.siteUrl + type + '/popup-messages', {show: 0})
                                .then(function (response) {

                                })
                                .catch(function (error) {

                                });
                        }
                    });
                }
            };
        },
        reportPrice(id, login) {
            let self = this;

            if (!login) {
                self.$swal({
                    icon: 'info',
                    //html: 'برای ثبت گزارش تخلف ابتدا،' + ' ' + '<b><a href="login" target="_blank">به حساب کاربری خود وارد شوید! <i class="fa fa-external-link"></i></a></b>',
                    title: '<div>شما با ثبت این گزارش تخلف، کمک بسیار بزرگی در جهت شفافیت بازار می کنید.</div>',
                    showConfirmButton: false,
                    footer: '<a class="btn btn-primary text-lg" href="' + self.$root.siteUrl + 'login">ورود به حساب کاربری</a>',
                    /*didOpen: () => {
                        const footerContent = self.$swal.getFooter();
                        const titleContent = self.$swal.getTitle();
                        const $f = footerContent.querySelector.bind(footerContent);
                        const $h = titleContent.querySelector.bind(titleContent);
                        const login = $f('#login');
                        const cancel = $h('#cancel');
                        login.addEventListener('click', (e) => {
                            window.location.href = '/login'
                        });
                        cancel.addEventListener('click', () => {
                            self.$swal.close();
                        });
                    }*/
                });

                localStorage.setItem('redirect', window.location);

                return;
            }

            self.$swal({
                input: 'textarea',
                title: '<i class="it it-flag pt-1 mr-1"></i>' + ' ' + 'گزارش تخلف فروشگاه',
                text: 'لطفا شرح تخلف فروشگاه را بنویسید.',
                showConfirmButton: false,
                footer: '<button class="btn btn-danger" id="report"><i class="it it-flag"></i> ثبت گزارش</button>' +
                    '<button class="btn btn-secondary mr-1" id="cancel">انصراف</button>',
                didOpen: () => {
                    const content = self.$swal.getFooter();
                    const $ = content.querySelector.bind(content);

                    const report = $('#report');
                    const cancel = $('#cancel');

                    report.addEventListener('click', (e) => {
                        self.$swal.close();

                        axios['post'](self.$root.siteUrl + 'user-reports',
                            {
                                price_id: id,
                                text: self.$swal.getInput().value
                            })
                            .then(function (response) {
                                self.$root.toastr.success(response.data.success);
                            })
                            .catch(function (error) {
                                if (error.response) {
                                    if (error.response.data && error.response.data.error) {
                                        self.$root.toastr.error(error.response.data.error);
                                    } else {
                                        self.$root.toastr.error(error.response.statusText);
                                    }
                                }
                            });
                    });

                    cancel.addEventListener('click', () => {
                        self.$swal.close();
                    });
                }
            });
        },
        adminSuspendPrice(id, store, product, callback) {
            //console.log(id);
            //console.log(store);
            //console.log(product);
            //let self = this;
            //$('#suspendPriceModal').modal();

            //self.$root.suspendPrice.refresh(id, store, product);
            /*$('#suspendPriceModal').on('show.bs.modal', function (e) {
                self.$root.suspendPrice.refresh(id, store, product);
            }).on('hidden.bs.modal', function (e) {
                if (callback) {
                    callback();
                }
            }).modal();*/
            /*console.log(id);
            console.log(store);
            console.log(product);
            console.log(callback);*/
        },
        adminEditPrice(id, value, store) {
            let self = this;
            //console.log(this.$root);

            self.$swal({
                input: 'number',
                inputValue: value,
                showConfirmButton: false,
                footer: '<button class="btn btn-primary btn-lg" id="save"><i class="fa fa-save"></i> ذخیره</button>' +
                    '<button class="btn btn-danger btn-lg mr-1" id="remove"><i class="fa fa-trash"></i> حذف</button>' +
                    '<button class="btn btn-secondary btn-lg mr-1" id="cancel">انصراف</button>',
                didOpen: () => {
                    const content = self.$swal.getFooter();
                    const $ = content.querySelector.bind(content);

                    const save = $('#save');
                    const suspend = $('#suspend');
                    const remove = $('#remove');
                    const cancel = $('#cancel');

                    save.addEventListener('click', (e) => {
                        let items = [{id: id, amount: self.$swal.getInput().value}];
                        axios['post'](self.$root.siteUrl + 'admin/prices/b-update', {items: items})
                            .then(function (response) {
                                self.$root.toastr.success(response.data.success);
                                self.$swal.close();
                            })
                            .catch(function (error) {
                                if (error.response) {
                                    if (error.response.data && error.response.data.message) {
                                        self.$root.toastr.error(error.response.data.message);
                                    } else {
                                        self.$root.toastr.error(error.response.statusText);
                                    }
                                }
                            });
                    });

                    /*
                    suspend.addEventListener('click', () => {
                        self.loadingAjax = true;
                        console.log(id);

                        axios['post'](self.$root.siteUrl + 'admin/prices/b-suspend-with-notify', {ids: [id]})
                            .then(function (response) {
                                self.$root.toastr.success(response.data.success);
                                self.$swal.close();
                            })
                            .catch(function (error) {
                                if (error.response) {
                                    if (error.response.data && error.response.data.message) {
                                        self.$root.toastr.error(error.response.data.message);
                                    } else {
                                        self.$root.toastr.error(error.response.statusText);
                                    }
                                }
                            });
                    });
                    */

                    remove.addEventListener('click', () => {
                        axios['delete'](self.$root.siteUrl + 'admin/prices/' + id)
                            .then(function (response) {
                                self.$root.toastr.success(response.data.success);
                                self.$swal.close();
                            })
                            .catch(function (error) {
                                if (error.response) {
                                    if (error.response.data && error.response.data.message) {
                                        self.$root.toastr.error(error.response.data.message);
                                    } else {
                                        self.$root.toastr.error(error.response.statusText);
                                    }
                                }
                            });
                    });

                    cancel.addEventListener('click', () => {
                        self.$swal.close();
                    });
                },
            });
        },
        /*sellerEditPrice(product, priceId, priceValue) {
            let self = this;
            if (!priceId) {
                let state = {
                    data: product,
                };
                localStorage.setItem(self.$root.siteUrl + 'seller/prices/create', JSON.stringify(state));

                window.open(self.$root.siteUrl + 'seller/prices/create');
                return;
            }

            let productId = product.id;
            let btnSave = '<button class="btn btn-primary btn-lg" id="save"><i class="fa fa-save"></i> ذخیره</button>';
            let btnRemove = '<button class="btn btn-danger btn-lg mr-1" id="remove"><i class="fa fa-trash"></i> حذف</button>';
            if (!priceId) {
                btnRemove = '<button class="btn btn-danger btn-lg mr-1" style="display: none;" id="remove"><i class="fa fa-trash"></i> حذف</button>';
            }
            let btnCancel = '<button class="btn btn-secondary btn-lg mr-1" id="cancel">انصراف</button>';

            self.$swal({
                title: 'قیمت گذاری کالا',
                text: 'قیمت را به تومان وارد کنید.',
                input: 'number',
                inputValue: priceValue,
                showConfirmButton: false,
                footer: btnSave + btnRemove + btnCancel,
                didOpen: () => {
                    const content = self.$swal.getFooter();
                    const $ = content.querySelector.bind(content);

                    const save = $('#save');
                    const remove = $('#remove');
                    const cancel = $('#cancel');

                    save.addEventListener('click', (e) => {
                        let items = [{id: priceId, amount: self.$swal.getInput().value, productId: productId}];
                        axios['post'](self.$root.siteUrl + 'seller/prices/b-update', {items: items})
                            .then(function (response) {
                                self.$root.toastr.success(response.data.success);
                                self.$swal.close();
                            })
                            .catch(function (error) {
                                if (error.response) {
                                    if (error.response.data && error.response.data.message) {
                                        self.$root.toastr.error(error.response.data.message);
                                    } else {
                                        self.$root.toastr.error(error.response.statusText);
                                    }
                                }
                            });
                    });

                    remove.addEventListener('click', () => {
                        axios['delete'](self.$root.siteUrl + 'seller/prices/' + priceId)
                            .then(function (response) {
                                self.$root.toastr.success(response.data.success);
                                self.$swal.close();
                            })
                            .catch(function (error) {
                                if (error.response) {
                                    if (error.response.data && error.response.data.message) {
                                        self.$root.toastr.error(error.response.data.message);
                                    } else {
                                        self.$root.toastr.error(error.response.statusText);
                                    }
                                }
                            });
                    });

                    cancel.addEventListener('click', () => {
                        self.$swal.close();
                    });
                },
            });
        },*/
        getVueComponentById(obj, id) {
            let self = this;

            if (obj && obj.id === id) {
                return obj;
            }

            if (obj.$children) {
                for (var i in obj.$children) {
                    var found = self.getVueComponentById(obj.$children[i], id);
                    if (found) {
                        return found;
                    }
                }
            }
            return null;
        },
        showModal(modalId) {
            let self = this;

            Vue.nextTick().then(function () {
                let modal = self.getVueComponentById(self, modalId);
                if (modal && modal.show) {
                    modal.show();
                }
            });
        },
        copy(obj, ignore) {
            let result = {};

            for (let attr in obj) {
                if (obj.hasOwnProperty(attr)) {
                    if (attr !== ignore) {
                        result[attr] = obj[attr];
                    }
                }
            }

            return result;
        },
        formatDate(date) {

            function appendLeadingZeroes(n) {
                if (n <= 9) {
                    return "0" + n;
                }
                return n;
            }

            return date.getFullYear() + '-' + appendLeadingZeroes((date.getMonth() + 1)) + '-' + appendLeadingZeroes(date.getDate()) + ' ' +
                appendLeadingZeroes(date.getHours()) + ':' + appendLeadingZeroes(date.getMinutes()) + ':' + appendLeadingZeroes(date.getSeconds());
        },
        viewStoreInCrm(id) {
            let self = this;

            let key = self.$root.siteUrl + 'admin/crm';
            let s = window.localStorage.getItem(key);
            if (s) {
                s = JSON.parse(s);
                for (let attr in s.appendParams) {
                    if (s.appendParams.hasOwnProperty(attr)) {
                        s.appendParams[attr] = '';
                    }
                }

                s.currentPage = 1;
                s.appendParams.q = 'id:' + id;
            } else {
                s = {
                    appendParams: {q: 'id:' + id},
                    currentPage: 1,
                    sortOrder: {},
                }
            }

            window.localStorage.setItem(key, JSON.stringify(s));
            window.open(key);
        },
        showSubCategory(selector) {
            //console.log(e.target);
            $(selector).show();
            //e.target.classList.add("active");

            $('[data-id^="#cat-"]').each(function (i, el) {
                if ($(el).attr('data-id') !== selector) {
                    el.classList.remove("active");
                } else {
                    el.classList.add("active");
                }
            });

            $('#category-menu .sub').each(function (i, el) {
                if ('#' + $(el).attr('id') !== selector) {
                    $(el).hide();
                }
            });
        },
        hideSubCategory(selector) {
            $(selector).hide();
        },
        showCategoryMenu() {
            //console.log('ok');
            //console.log('show');
            $('#btn-2-category-menu')
                .width($('#btn-category-menu').width())
            //.outerHeight($('header').outerHeight()  - $('#btn-category-menu').offset().top + 1)
            //.css('top', $('#btn-category-menu').offset().top + 'px')
            //.css('left', $('#btn-category-menu').offset().left + 'px');

            $('#category-menu')
                //.css('left', $('.search-box').offset().left + 'px')
                //.css('top', $('header').outerHeight() + 'px')
                //.css('right', $('.top-main .container').offset().left + 'px')
                .show();

            this.state_category_menu = true;

            this.correctCategoryMenuPosition();
        },

        hideCategoryMenu() {
            //console.log('hide');
            //return;
            let self = this;
            self.state_category_menu = false;

            window.setTimeout(function () {
                if (self.state_category_menu === false) {
                    $('#category-menu').hide(0);
                }
            }, 300);

            //console.log('hide');.delay(1000)
        },
        correctCategoryMenuPosition() {
            let topMain = $('.top-main');
            let categoryMenu = $('#category-menu');
            let categoryMenuForAds = $('#for-ads #category-menu');
            let btn2CategoryMenu = $('#btn-2-category-menu');
            let btnCategoryMenu = $('#btn-category-menu');

            if (categoryMenu.length && btnCategoryMenu.length && btn2CategoryMenu.length && topMain.length) {
                if (topMain[0].classList.value.indexOf('sticky-new') !== -1) {
                    categoryMenu.css('top', $('.top-main').outerHeight() + 'px');
                    btn2CategoryMenu.css('top', btnCategoryMenu.offset().top - window.pageYOffset + 'px');
                } else {
                    let top = btnCategoryMenu.offset().top;
                    let topBanner = $('#top-banner');
                    let offset = $('header').outerHeight() - 31;
                    if (topBanner.length) {
                        offset = offset + topBanner.outerHeight();
                    }

                    if (categoryMenuForAds.length) {
                        categoryMenu.css('top', (offset + 12) + 'px');
                        btn2CategoryMenu.css('top', (top - 3) + 'px');
                    } else {
                        categoryMenu.css('top', offset + 'px');
                        btn2CategoryMenu.css('top', top + 'px');
                    }
                }

            }
        },
        newSticky() {
            let self = this;

            let topMain = $('.top-main');
            if (!topMain.length) {
                return false;
            }

            topMain = topMain[0];
            let stickyOffset = topMain.offsetTop;

            //console.log(stickyOffset);
            //let navbarWhite, stickyWhite, smallLogo, navbarRed, stickyRed;


            //navbarWhite = document.getElementById("mega-menu");
            //navbarRed = document.getElementById("main-menu");
            //smallLogo = document.getElementById("small-logo");

            //if (!navbarWhite || !navbarRed || !smallLogo) {
            //return false;
            //}

            //stickyWhite = navbarWhite.offsetTop;
            //stickyRed = navbarRed.offsetParent.offsetTop;

            //let prevScrollpos = window.pageYOffset;

            window.onscroll = function () {
                //console.log('stickyNew');
                //console.log(window.pageYOffset);

                if (window.pageYOffset < stickyOffset || window.pageYOffset === 0) {
                    topMain.classList.remove("sticky-new");
                } else {
                    topMain.classList.add("sticky-new");
                }

                //if (window.pageYOffset === 0) {
                //topMain.classList.remove("sticky-new");
                //}

                self.correctCategoryMenuPosition();

                // stickyWhite////
                //console.log('stickyWhite');

                //if (window.pageYOffset >= stickyWhite) {
                //navbarWhite.classList.add("sticky-white");
                //} else {
                //navbarWhite.classList.remove("sticky-white");
                //}


                // stickyRed
                //console.log('stickyRed');

                /*let currentScrollPos = window.pageYOffset;
                let nearBottom = false;
                if ($(window).scrollTop() + $(window).height() > $(document).height() - 50) {
                    nearBottom = true;
                }

                if (window.pageYOffset > stickyRed) {
                    //console.log('1');
                    // must set sticky
                    navbarRed.classList.add("sticky-red");

                    if (prevScrollpos > currentScrollPos) {
                        navbarWhite.classList.add("sticky-white-red");
                        smallLogo.classList.add("small-logo-show");
                        navbarRed.classList.add("scroll-up");
                        navbarRed.classList.remove("scroll-down");
                    } else {
                        if (nearBottom === true) {
                            navbarWhite.classList.add("sticky-white-red");
                            smallLogo.classList.add("small-logo-show");
                            navbarRed.classList.add("scroll-up");
                            navbarRed.classList.remove("scroll-down");
                        } else {
                            navbarWhite.classList.remove("sticky-white-red");
                            smallLogo.classList.remove("small-logo-show");
                            navbarRed.classList.remove("scroll-up");
                            navbarRed.classList.add("scroll-down");
                        }
                    }
                } else {
                    //console.log('2');
                    // must unset sticky//
                    navbarWhite.classList.remove("sticky-white-red");
                    smallLogo.classList.remove("small-logo-show");
                    navbarRed.classList.remove("sticky-red");
                    navbarRed.classList.remove("scroll-up");
                    navbarRed.classList.remove("scroll-down");
                }

                //console.log('stickyRed = ' + stickyRed);

                //console.log('ok new');

                prevScrollpos = currentScrollPos;*/
            };
        },
        closeTopMenu() {
            document.getElementById("topMenuSideBar").style.right = "-80%";
            $('.top-sidebar-cover').hide();

            //document.getElementById("mySidebar").style.width = "0";
            //document.getElementById("main").style.marginLeft= "0";
        },
        openTopMenu() {
            document.getElementById("topMenuSideBar").style.right = "0";
            $('.top-sidebar-cover').show();

            //document.getElementById("mySidebar").style.width = "80%";
            //document.getElementById("main").style.marginLeft = "250px";
        },
        closeCategoryMenu() {
            document.getElementById("categoryMenuSideBar").style.right = "-100%";
            $('.category-sidebar-cover').hide();
        },
        openCategoryMenu() {
            document.getElementById("categoryMenuSideBar").style.right = "0";
            $('.category-sidebar-cover').show();
        },
        expand(e) {
            let jel, oldClass, newClass, oldIcon, newIcon;
            let target = $(e.target).attr('data-target');
            jel = $(target + ' .my-collapse');
            if (jel.length) {
                oldClass = 'my-collapse';
                newClass = 'my-expand';
                oldIcon = 'it-arrow-down';
                newIcon = 'it-arrow-up';
            } else {
                jel = $(target + ' .my-expand');
                oldClass = 'my-expand';
                newClass = 'my-collapse';
                oldIcon = 'it-arrow-up';
                newIcon = 'it-arrow-down';
            }

            jel.addClass(newClass).removeClass(oldClass);
            $(e.target).find('i').removeClass(oldIcon).addClass(newIcon);
        },
        playVideos() {
            window.setTimeout(function () {
                document.querySelector('video').play();
                //console.log('p');
            }, 1000);
        },
        go2(selector, event) {
            if (!$(selector).length) {
                return false;
            }

            let top = $(selector).offset().top;

            /*let red = $('.top-red').height() > 0;
            let sticky = $('.sticky-new').height() > 0;

            if (!red) {
                if (!sticky) {
                    top = top - 225;
                } else {
                    top = top - 63;
                }
            } else {
                if (!sticky) {
                    top = top - 99;
                }
            }*/

            top = top - 150;

            $([document.documentElement, document.body]).animate({scrollTop: top}, 'slow', function () {
                setTimeout(function () {
                    if (event) {
                        $(event.target).parent().find('> .btn').removeClass('active');
                        $(event.target).addClass('active');
                    }
                }, 50);
            });
        },

        // Cropperjs starts here
        onImageEdit(sender) {
            sender.imageEdited = true;
        },
        cropstart(sender) {
            this.onImageEdit(sender);
            sender.cropping = true;
        },
        cropend(sender) {
            let self = this;
            setTimeout(function () {
                self.onImageEdit(sender);
                sender.cropping = false;
            }, 100);
        },
        rotate(angle, sender) {
            sender.$refs.cropper.rotate(angle);
            this.fitImage(sender);
        },
        rotateTo(e, sender) {
            sender.$refs.cropper.rotateTo(e.target.value);
            this.fitImage(sender);
        },
        fitTopLeft(canvasData, containerData, sender) {
            if (canvasData.height + canvasData.top >= containerData.height || canvasData.top < 0) sender.$refs.cropper.setCanvasData({top: 0});
            if (canvasData.width + canvasData.left >= containerData.width || canvasData.left < 0) sender.$refs.cropper.setCanvasData({left: 0});
        },
        fitImage(sender) {
            let changed = false;
            let canvasData = sender.$refs.cropper.getCanvasData();
            let containerData = sender.$refs.cropper.getContainerData();
            if (canvasData.height > containerData.height) {
                changed = true;
                canvasData = sender.$refs.cropper.setCanvasData({height: containerData.height}).getCanvasData();
                this.fitTopLeft(canvasData, containerData, sender);
                if (canvasData.width > containerData.width) {
                    canvasData = sender.$refs.cropper.setCanvasData({width: containerData.width}).getCanvasData();
                    this.fitTopLeft(canvasData, containerData, sender);
                }
            } else if (canvasData.height < canvasData.width) {
                changed = true;
                if (canvasData.width < containerData.width) {
                    canvasData = sender.$refs.cropper.setCanvasData({width: containerData.width}).getCanvasData();
                    this.fitTopLeft(canvasData, containerData, sender);
                }
            }
            if (canvasData.width > containerData.width) {
                changed = true;
                canvasData = sender.$refs.cropper.setCanvasData({width: containerData.width}).getCanvasData();
                this.fitTopLeft(canvasData, containerData, sender);
                if (canvasData.height > containerData.height) {
                    canvasData = sender.$refs.cropper.setCanvasData({height: containerData.height}).getCanvasData();
                    this.fitTopLeft(canvasData, containerData, sender);
                }
            } else if (canvasData.width < canvasData.height) {
                changed = true;
                if (canvasData.height < containerData.height) {
                    canvasData = sender.$refs.cropper.setCanvasData({height: containerData.height}).getCanvasData();
                    this.fitTopLeft(canvasData, containerData, sender);
                }
            }

            // if the algorithm above doesn't work, then the algorithm below will be used.
            if (changed === false) {
                let hZoom = 0;
                let wZoom = 0;
                if (canvasData.naturalHeight > containerData.height) {
                    hZoom = containerData.height / canvasData.naturalHeight;
                    canvasData = sender.$refs.cropper.zoomTo(hZoom).getCanvasData();
                    this.fitTopLeft(canvasData, containerData, sender);

                    if (canvasData.naturalWidth > containerData.width) {
                        wZoom = containerData.width / canvasData.naturalWidth;
                        canvasData = sender.$refs.cropper.zoomTo(wZoom).getCanvasData();
                        this.fitTopLeft(canvasData, containerData, sender);
                    }
                }
                if (canvasData.naturalWidth > containerData.width) {
                    wZoom = containerData.width / canvasData.naturalWidth;
                    canvasData = sender.$refs.cropper.zoomTo(wZoom).getCanvasData();
                    this.fitTopLeft(canvasData, containerData, sender);

                    if (canvasData.naturalHeight > containerData.height) {
                        hZoom = containerData.height / canvasData.naturalHeight;
                        canvasData = sender.$refs.cropper.zoomTo(hZoom).getCanvasData();
                        this.fitTopLeft(canvasData, containerData, sender);
                    }
                }
            }

            canvasData = sender.$refs.cropper.getCanvasData();
            sender.$refs.cropper.setCropBoxData(canvasData);
        },
        // Cropperjs ends here
        doFilterUser: function (sender, vuetable, userId) {
            sender.appendParams.user_id = userId;
            vuetable.onFilter();
        },
        escapeHtml(str) {
            return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        },
        shuffle(array) {
            let currentIndex = array.length, randomIndex;

            while (currentIndex != 0) {
                randomIndex = Math.floor(Math.random() * currentIndex);
                currentIndex--;
                [array[currentIndex], array[randomIndex]] = [array[randomIndex], array[currentIndex]];
            }

            return array;
        },
        device() {
            if (window.matchMedia('(min-width: 1500px)').matches) {
                return 'xx';
            } else if (window.matchMedia('(min-width: 1300px) and (max-width: 1499px)').matches) {
                return 'el';
            } else if (window.matchMedia('(min-width: 1200px) and (max-width: 1299px)').matches) {
                return 'xl';
            } else if (window.matchMedia('(min-width: 992px) and (max-width: 1199px)').matches) {
                return 'lg';
            } else if (window.matchMedia('(min-width: 768px) and (max-width: 991px)').matches) {
                return 'md';
            } else if (window.matchMedia('(min-width: 576px) and (max-width: 767px)').matches) {
                return 'sm';
            } else if (window.matchMedia('(min-width: 360px) and (max-width: 575px)').matches) {
                return 'tm';
            } else if (window.matchMedia('(max-width: 359px)').matches) {
                return 'im';
            }
        },
        fireError(error) {
            let self = this;

            self.$root.loading = false;

            if (error.response) {
                if (error.response.status === 401) {
                    self.$root.toastr.error('لطفا ابتدا وارد حساب کاربری تان شوید!');
                } else {
                    //console.log(error.response.data);
                    //console.log(error.response.data.message);
                    //console.log(error.response.data.errors);

                    if (error.response.data && error.response.data.message) {
                        let errorMessage = error.response.data.message;
                        if (errorMessage == 'The given data was invalid.') {
                            errorMessage = 'اطلاعات وارد شده صحیح نیست.';
                        }
                        let msg = '<div class="ml-2"><div class="font-weight-bold">' + errorMessage + '</div>';


                        if (error.response.data.errors) {
                            msg = msg + '<ul class="mt-2">';
                            for (let attr in error.response.data.errors) {
                                if (error.response.data.errors.hasOwnProperty(attr)) {
                                    error.response.data.errors[attr].forEach(function (txt) {
                                        msg = msg + '<li>' + txt + '</li>';
                                    });
                                }
                            }
                            msg = msg + '</ul></div>';
                        }

                        self.$root.toastr.error(msg);
                        //self.$swal.fire({toast: true, html: msg, type: 'error', showConfirmButton: false, timer: 3000});
                    } else {
                        self.$root.toastr?.error(error.response.statusText);
                    }
                }
            } else {
                self.$root.toastr?.error(error);
            }
        },
        prerender(urls) {
            function addSpeculationRules() {
                const specScript = document.createElement("script");
                specScript.id = "speculationrules";
                specScript.type = "speculationrules";
                specScript.textContent = `
                  {
                    "prerender": [
                      {
                        "source": "list",
                        "urls": ${JSON.stringify(urls)}
                      }
                    ]
                  }`
                document.body.appendChild(specScript);
            }

            if (('supports' in HTMLScriptElement && HTMLScriptElement.supports('speculationrules'))) {
                addSpeculationRules()
            }

            window.addEventListener('pageshow', (event) => {
                // on bfcache restore, reinitialise the speculation rules to force another prerender
                const navigationType = performance.getEntriesByType('navigation')[0].type;
                if (event.persisted || navigationType == 'back_forward') {
                    document.querySelector('#speculationrules')?.remove();
                    addSpeculationRules();
                }
            })
        },
        fixZoomOnIos() {
            if (navigator.userAgent.indexOf('iPhone') > -1) {
                document
                    .querySelector("[name=viewport]")
                    .setAttribute("content", "width=device-width, initial-scale=1, maximum-scale=1");
            }
        },
        setCookie(cname, cvalue, exdays) {
            const d = new Date();
            d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
            let expires = "expires=" + d.toUTCString();
            document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
        },
        getCookie(cname) {
            let name = cname + "=";
            let ca = document.cookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) == ' ') {
                    c = c.substring(1);
                }
                if (c.indexOf(name) == 0) {
                    return c.substring(name.length, c.length);
                }
            }
            return "";
        },
    },
    mounted() {
        String.prototype.replaceArray = function (search, replace) {
            let ret = this;
            for (var i = 0; i < search.length; i++) {
                ret = ret.split(search[i]).join(replace[i]);
            }

            return ret;
        }

        window.$ = window.jQuery;

        this.sticky();
        this.showGotoTopButton();
        this.initTooltips();
        this.preventEnterForSubmitForm();
        this.showPopupMessages();
        setTimeout(() => {
            this.newSticky();
        }, 500)

        this.checkRedirect();

        if (window.prefetches && window.prefetches.length) {
            this.prerender(window.prefetches);
        }

        this.fixZoomOnIos();
    }
}
