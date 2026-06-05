export default {
    data() {
        return {
            allPermissions: {
                //'WidgetSetting': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'SliderService': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'SalesExpert': {'_list': 1},
                'Crm': {'_list': 1, 'update': 1, 'onlyown': 1, 'dashboard': 1, 'manage': 1},
                'CrmFile': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1, 'onlyown': 1},
                'ItTakhfifService': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'ItTakhfifBanner': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Calendar': {'view': 1, 'update': 1},
                'StoreRelation': {'_list': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Task': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'onlyown': 1},
                'AssignmentProduct': {'_list': 1, 'status': 1},
                'State': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'PossibilityProduct': {'_list': 1, 'status': 1},
                'SelectProduct': {'_list': 1, 'status': 1, 'delete': 1},
                'Bank': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Tag': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Brand': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Payment': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'StoreRelation2': {'_list': 1, 'create': 1, 'update': 1, 'delete': 1},
                'SpecialSuggestion': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Message': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Violation': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Notify': {'_list': 1, 'view': 1, 'delete': 1},
                'File': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Banner': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Membership': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'CompleteProduct': {'_list': 1, 'status': 1, 'update': 1},
                'Setting': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'LinkCategory': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Category': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Comment': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'CacheKey': {'delete': 1},
                'Bot': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'ProductBot': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'ProductBotReader': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'CreateProduct': {'_list': 1, 'status': 1, 'create': 1, 'update': 1},
                'BannerService': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'MembershipService': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Order': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Transaction': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'UrlMeta': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'City': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Page': {'_list': 1, 'status': 1, 'view': 1, 'update': 1},
                'Seller': {
                    '_list': 1,
                    'status': 1,
                    'view': 1,
                    'create': 1,
                    'update': 1,
                    'delete': 1,
                    'assign': 1,
                    'loginas': 1,
                    'black': 1,
                    'unblack': 1
                },
                'UserAction': {'_list': 1, 'view': 1, 'delete': 1},
                'Unit': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1,},
                'Passage': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1,},
                'ProductVariableGroup': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1,},
                'Ticket': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1,},
                'TicketingGroup': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1,},
                'CField': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1, 'read-by-bot': 1},
                'CategoryCField': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Price': {
                    '_list': 1,
                    'status': 1,
                    'view': 1,
                    'create': 1,
                    'update': 1,
                    'delete': 1,
                    'status-bot': 1,
                    'update-by-bot': 1
                },
                'User': {
                    '_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1,
                    'loginas': 1, 'clearmobileverify': 1, 'chargewallet': 1,
                    'mail': 1, 'sms': 1, 'message': 1,
                },
                'SellerProduct': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Guaranty': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Role': {'_list': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'UserReport': {'_list': 1, 'status': 1, 'create': 1, 'delete': 1},
                'Link': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Product': {
                    '_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1,
                    'seller-change': 1, 'onlyown': 1, 'change-accessing': 1, 'duplicate-joining': 1
                },
                'Faq': {'_list': 1, 'create': 1, 'update': 1, 'delete': 1},
                'ContactFaq': {'_list': 1, 'create': 1, 'update': 1, 'delete': 1, 'view': 1, 'status': 1},
                'SiteFaq': {'_list': 1, 'create': 1, 'update': 1, 'delete': 1, 'view': 1, 'status': 1},
                'Menu': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Widget': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Document': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'Ad': {'_list': 1, 'status': 1, 'view': 1, 'create': 1, 'update': 1, 'delete': 1},
                'SbBot': {
                    '_list': 1,
                    'status': 1,
                    'view': 1,
                    'create': 1,
                    'update': 1,
                    'delete': 1,
                    'state': 1,
                    'bulk': 1,
                    'recrawl': 1,
                    'list-log': 1,
                    'create-log': 1
                },
                'SbProduct': {
                    '_list': 1,
                    'status': 1,
                    'view': 1,
                    'update': 1,
                    'delete': 1,
                    'state': 1,
                    'bulk': 1,
                    'onlyown': 1
                },
                'SbProductImage': {'update': 1, 'onlyown': 1},
                'GCfield': {
                    '_list': 1,
                    'create': 1,
                    'update': 1,
                    'delete': 1,
                    'move-cfield': 1,
                    'attach-cfield': 1,
                    'detach-cfield': 1,
                    'merge-cfield': 1
                },
                'Career': {'_list': 1, 'view': 1, 'update': 1, 'status': 1, 'archive': 1, 'delete': 1},
                'Report': {
                    'tech-workers': 1,
                    'sale-workers': 1,
                    'tech-workers-chart': 1,
                    'onlyown': 1,
                    'sales-chart': 1
                },
                'ReportSetting': {
                    '_list': 1,
                    'create': 1,
                    'update': 1,
                    'delete': 1,
                    'view': 1,
                    'status': 1
                },
                'Metas': {'view': 1, 'test': 1, 'run': 1},
                'FindReplace': {'view': 1, 'test': 1, 'run': 1},
                'KeywordResearch': {'view': 1, 'search': 1, 'create': 1, 'delete': 1},
                'Digikala': {'view': 1, 'update': 1},
                'Accessibility': {'view': 1, '_list': 1},
                'TopBanner': {'view': 1, '_list': 1, 'create': 1, 'update': 1, 'delete': 1, 'status': 1},
                'SmsLog': {'view': 1, '_list': 1, 'delete': 1},
                'PythonBotSiteLink': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'PythonBot': {
                    '_list': 1,
                    'update': 1,
                    'delete': 1,
                    'create': 1,
                    'status': 1,
                    'view': 1,
                    'recrawl': '1'
                },
                'PythonBotProduct': {
                    '_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1, 'linked': '1'
                },
                'UserAgent': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'SelectorType': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'Log': {'_list': 1, 'view': 1, 'delete': 1},
                'ForceSeller': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'CrawlerLog': {'_list': 1, 'view': 1, 'delete': 1},
                'RejectCause': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'RejectHistory': {'_list': 1, 'view': 1, 'delete': 1},
                'WorkTable': {
                    '_list': 1,
                    'approved-products': 1,
                    'pending-linked-products': 1,
                    'get-new-product': 1,
                    'linked': 1,
                    'temporary-rejected-products': 1,
                    'permanent-rejected-products': 1,
                    'pending-products': 1,
                    'seller-selected-products': 1,
                },
                'SwaggerApp': {'access': 1},
                'SwaggerRemotePanel': {'access': 1},
                'SandboxSeller': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'AdminNote': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'DiscountCode': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'Invoice': {'_list': 1,'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'SellerService': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'SellerBankService': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'SellerPayment': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'FooterItem': {'_list': 1, 'update': 1},
                'CrawlerBot': {'_list': 1, 'update': 1, 'delete': 1, 'create': 1, 'status': 1, 'view': 1},
                'CrawlerCategory': {'_list': 1,'create': 1, 'update': 1, 'delete': 1, 'category-crawl': 1},
            },
            resources: {
                /*
                'WidgetSetting': {
                    'label': 'تنظیمات ویجت',
                    icon: 'fa fa-cubes',
                    color: 'text-success',
                    background: 'table-success'
                },
                */
                'SliderService': {
                    'label': 'قراردادهای اسلایدر',
                    icon: 'fa fa-leaf',
                    color: 'text-success',
                    background: 'table-success'
                },
                'Page': {'label': 'صفحات', icon: 'fa fa-dashboard', color: 'text-primary', background: 'table-primary'},
                'Widget': {
                    'label': 'ویجت ها',
                    icon: 'fa fa-dashboard',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'Menu': {'label': 'منوها', icon: 'fa fa-dashboard', color: 'text-primary', background: 'table-primary'},
                'CacheKey': {
                    'label': 'ذخیره ساز',
                    icon: 'fa fa-dashboard',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'SpecialSuggestion': {
                    'label': 'پیشنهاد های ویژه',
                    icon: 'fa fa-dashboard',
                    color: 'text-primary',
                    background: 'table-primary'
                },

                // leaf
                'Crm': {'label': 'CRM', icon: 'fa fa-leaf', color: 'text-success', background: 'table-success'},
                'CrmFile': {
                    'label': 'CRM Files',
                    icon: 'fa fa-leaf',
                    color: 'text-success',
                    background: 'table-success'
                },
                'Calendar': {'label': 'تقویم', icon: 'fa fa-leaf', color: 'text-success', background: 'table-success'},
                'StoreRelation': {
                    'label': 'CRM - ارتباطات با فروشنده',
                    icon: 'fa fa-leaf',
                    color: 'text-success',
                    background: 'table-success'
                },
                'StoreRelation2': {
                    'label': 'پشتیبانی - CRM',
                    icon: 'fa fa-leaf',
                    color: 'text-success',
                    background: 'table-success'
                },
                'BannerService': {
                    'label': 'قراردادهای بنر',
                    icon: 'fa fa-leaf',
                    color: 'text-success',
                    background: 'table-success'
                },
                'MembershipService': {
                    'label': 'قراردادهای پنل',
                    icon: 'fa fa-leaf',
                    color: 'text-success',
                    background: 'table-success'
                },
                'Task': {
                    'label': 'زمان بندی وظایف',
                    icon: 'fa fa-leaf',
                    color: 'text-success',
                    background: 'table-success'
                },
                'ItTakhfifService': {
                    'label': 'قرارداد های آی تی تخفیف',
                    icon: 'fa fa-leaf',
                    color: 'text-success',
                    background: 'table-success'
                },
                'ItTakhfifBanner': {
                    'label': 'بنر های آی تی تخفیف',
                    icon: 'fa fa-leaf',
                    color: 'text-success',
                    background: 'table-success'
                },

                // users
                'User': {
                    'label': 'کاربران',
                    icon: 'fa fa-users',
                    color: 'text-secondary',
                    background: 'table-secondary'
                },
                'Seller': {
                    'label': 'فروشندگان',
                    icon: 'fa fa-users',
                    color: 'text-secondary',
                    background: 'table-secondary'
                },
                'Role': {
                    'label': 'گروه های کاربری',
                    icon: 'fa fa-users',
                    color: 'text-secondary',
                    background: 'table-secondary'
                },
                'Violation': {
                    'label': 'تخلفات',
                    icon: 'fa fa-users',
                    color: 'text-secondary',
                    background: 'table-secondary'
                },
                'Notify': {
                    'label': 'نوتیفیکیشن',
                    icon: 'fa fa-bell',
                    color: 'text-secondary',
                    background: 'table-secondary'
                },
                'SalesExpert': {
                    'label': 'کارشناسان فروش',
                    icon: 'fa fa-users',
                    color: 'text-secondary',
                    background: 'table-secondary'
                },
                'Document': {
                    'label': 'اسناد و مدارک',
                    icon: 'fa fa-file',
                    color: 'text-info',
                    background: 'table-info'
                },
                'Ad': {'label': 'آگهی ها', icon: 'it it-horn', color: 'text-danger', background: 'table-danger'},

                // line-chart
                'UrlMeta': {
                    'label': 'سئوی صفحات',
                    icon: 'fa fa-line-chart',
                    color: 'text-info',
                    background: 'table-info'
                },

                // cubes
                'Category': {
                    'label': 'دسته بندی کالاها',
                    icon: 'fa fa-cubes',
                    color: 'text-success',
                    background: 'table-success'
                },
                'Brand': {'label': 'برندها', icon: 'fa fa-cubes', color: 'text-success', background: 'table-success'},
                'Guaranty': {
                    'label': 'گارانتی ها',
                    icon: 'fa fa-cubes',
                    color: 'text-success',
                    background: 'table-success'
                },
                'Product': {'label': 'کالاها', icon: 'fa fa-cubes', color: 'text-success', background: 'table-success'},
                'Faq': {'label': 'پرسش و پاسخ', icon: 'fa fa-chat', color: 'text-success', background: 'table-success'},
                'ContactFaq': {
                    'label': 'پرسش و پاسخ',
                    icon: 'fa fa-chat',
                    color: 'text-success',
                    background: 'table-success'
                },
                'SiteFaq': {
                    'label': 'پرسش و پاسخ سایت',
                    icon: 'fa fa-chat',
                    color: 'text-success',
                    background: 'table-success'
                },
                'Price': {
                    'label': 'قیمت کالاها',
                    icon: 'fa fa-cubes',
                    color: 'text-success',
                    background: 'table-success'
                },
                'CField': {
                    'label': 'اتریبیوت ها',
                    icon: 'fa fa-cubes',
                    color: 'text-success',
                    background: 'table-success'
                },
                'Unit': {
                    'label': 'واحد ها',
                    icon: 'fa fa-cubes',
                    color: 'text-success',
                    background: 'table-success'
                },
                'Passage': {
                    'label': 'پاساژ ها',
                    icon: 'fa fa-cubes',
                    color: 'text-success',
                    background: 'table-success'
                },
                'ProductVariableGroup': {
                    'label': 'متغیر ها',
                    icon: 'fa fa-cubes',
                    color: 'text-success',
                    background: 'table-success'
                },
                'Ticket': {
                    'label': 'پشتیبانی (تیکت ها)',
                    icon: 'fa fa-cubes',
                    color: 'text-success',
                    background: 'table-success'
                },
                'TicketingGroup': {
                    'label': 'گروه های پشتیبانی',
                    icon: 'fa fa-object-group',
                    color: 'text-success',
                    background: 'table-success'
                },
                'CategoryCField': {
                    'label': 'فیلدهای دسته بندی',
                    icon: 'fa fa-cubes',
                    color: 'text-success',
                    background: 'table-success'
                },
                'GCfield': {
                    'label': 'گروه بندی اتریبیوت ها',
                    icon: 'fa fa-object-group',
                    color: 'text-primary',
                    background: 'table-primary'
                },

                // android
                'Bot': {'label': 'ربات قیمت خوان', icon: 'fa fa-android', color: 'text-info', background: 'table-info'},
                'ProductBot': {
                    'label': 'ربات اتربیوت خوان',
                    icon: 'fa fa-android',
                    color: 'text-info',
                    background: 'table-info'
                },
                'ProductBotReader': {
                    'label': 'ربات کالاخوان',
                    icon: 'fa fa-android',
                    color: 'text-info',
                    background: 'table-info'
                },

                // list
                'SellerProduct': {
                    'label': 'کالاهای فروشندگان',
                    icon: 'fa fa-list',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'SelectProduct': {
                    'label': 'انتخاب کالا',
                    icon: 'fa fa-list',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'PossibilityProduct': {
                    'label': 'امکان سنجی کالا',
                    icon: 'fa fa-list',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'CreateProduct': {
                    'label': 'ایجاد کالا',
                    icon: 'fa fa-list',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'AssignmentProduct': {
                    'label': 'ارجاع کالا',
                    icon: 'fa fa-list',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'CompleteProduct': {
                    'label': 'تکمیل کالا',
                    icon: 'fa fa-list',
                    color: 'text-primary',
                    background: 'table-primary'
                },

                // wechat
                'Comment': {
                    'label': 'دیدگاه ها',
                    icon: 'fa fa-wechat',
                    color: 'text-danger',
                    background: 'table-danger'
                },
                'Message': {'label': 'پیام ها', icon: 'fa fa-wechat', color: 'text-danger', background: 'table-danger'},
                'UserReport': {
                    'label': 'گزارشات تخلف',
                    icon: 'fa fa-wechat',
                    color: 'text-danger',
                    background: 'table-danger'
                },

                // money
                'Order': {'label': 'سفارشات', icon: 'fa fa-money', color: 'text-info', background: 'table-info'},
                'Transaction': {
                    'label': 'تراکنش های آگهی',
                    icon: 'fa fa-money',
                    color: 'text-info',
                    background: 'table-info'
                },

                // link
                'Link': {'label': 'لینک ها', icon: 'fa fa-link', color: 'text-primary', background: 'table-primary'},
                'LinkCategory': {
                    'label': 'دسته بندی لینک ها',
                    icon: 'fa fa-link',
                    color: 'text-primary',
                    background: 'table-primary'
                },

                // cogs
                'Setting': {'label': 'تنظیمات', icon: 'fa fa-cogs', color: 'text-info', background: 'table-info'},
                'File': {'label': 'مدیریت رسانه', icon: 'fa fa-cogs', color: 'text-info', background: 'table-info'},
                'Membership': {
                    'label': 'تعرفه های پنل',
                    icon: 'fa fa-cogs',
                    color: 'text-info',
                    background: 'table-info'
                },
                'Banner': {'label': 'تعرفه های بنر', icon: 'fa fa-cogs', color: 'text-info', background: 'table-info'},
                'Bank': {'label': 'بانک ها', icon: 'fa fa-cogs', color: 'text-info', background: 'table-info'},
                'State': {'label': 'استان ها', icon: 'fa fa-cogs', color: 'text-info', background: 'table-info'},
                'City': {'label': 'شهر ها', icon: 'fa fa-cogs', color: 'text-info', background: 'table-info'},

                // android
                'SbBot': {
                    'label': 'ربات سایت خوان',
                    icon: 'fa fa-android',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'SbProduct': {
                    'label': 'کالاهای فروشگاه',
                    icon: 'fa fa-android',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'SbProductImage': {
                    'label': 'تصاویر کالاهای فروشگاه',
                    icon: 'fa fa-android',
                    color: 'text-primary',
                    background: 'table-primary'
                },

                'Career': {
                    'label': 'همکاری',
                    icon: 'fa fa-file',
                    color: 'text-primary',
                    background: 'table-primary'
                },

                'Report': {
                    'label': 'گزارشات',
                    icon: 'it it-specificities',
                    color: 'text-primary',
                    background: 'table-primary'
                },

                'Metas': {
                    label: 'آزمایشگاه / متاها',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'Digikala': {
                    label: 'آزمایشگاه / بروز رسانی از دیجی کالا',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'Accessibility': {
                    label: 'آزمایشگاه / تست دسترسی ها',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },

                'FindReplace': {
                    label: 'آزمایشگاه / جستجو و جایگزینی',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-primary'
                },

                'KeywordResearch': {
                    label: 'آزمایشگاه / کیورد ریسرچ',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-primary'
                },
                'TopBanner': {
                    label: 'بنر بالای سایت',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'ReportSetting': {
                    label: 'تنظیمات بخش گزارشات',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'SmsLog': {
                    label: 'لاگ پیامک ها',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'PythonBotSiteLink': {
                    label: 'PythonBotSiteLink',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'WorkTable': {
                    label: 'کارتابل',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'PythonBot': {
                    label: 'PythonBot',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'UserAgent': {
                    label: 'یوزر ایجنت ها',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'SelectorType': {
                    label: 'انواع سلکتور ها',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'PythonBotProduct': {
                    label: 'PythonBotProduct',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'Log': {
                    label: 'لاگ ها',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'CrawlerLog': {
                    label: 'لاگ پایتون ربات ها',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'ForceSeller': {
                    label: 'فروشگاه های فورس',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'RejectCause': {
                    label: 'دلایل رد محصول ربات',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'RejectHistory': {
                    label: 'تاریخچه رد محصولات ربات',
                    icon: 'it it-bot-icon-75',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'SwaggerApp': {
                    label: 'SwaggerApp',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'SwaggerRemotePanel': {
                    label: 'SwaggerRemotePanel',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'SandboxSeller': {
                    label: 'SandboxSeller',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'AdminNote': {
                    label: 'AdminNote',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'DiscountCode': {
                    label: 'کد تخفیف های مشتری',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'SellerService': {
                    label: 'سرویس های مشتری',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'Invoice': {
                    label: 'سفارش های مشتری',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'SellerBankService': {
                    label: 'سرویس های بانک مشتری',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'SellerPayment': {
                    label: 'پرداخت های مشتری',
                },
                'FooterItem': {
                    label: 'FooterItem',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'CrawlerBot': {
                    label: 'CrawlerBot',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
                'CrawlerCategory': {
                    label: 'CrawlerCategory',
                    icon: 'it it-list',
                    color: 'text-primary',
                    background: 'table-secondary'
                },
            },
            translations: {
                'State': 'استان ها',
                'PossibilityProduct': 'امکان سنجی کالا',
                'SelectProduct': 'انتخاب کالا',
                'Bank': 'بانک ها',
                'Tag': 'برچسب ها',
                'Brand': 'برندها',
                'Payment': 'پرداخت ها',
                'StoreRelation2': 'پشتیبانی',
                'SpecialSuggestion': 'پیشنهاد های ویژه',
                'Message': 'پیغام ها',
                'Violation': 'تخلفات',
                'File': 'تصاویر',
                'Banner': 'تعرفه های بنرها',
                'Membership': 'تعرفه های عضویت',
                'CompleteProduct': 'تکمیل کالا',
                'Setting': 'تنظیمات',
                'settings': 'تنظیمات',
                'LinkCategory': 'دسته بندی لینک ها',
                'Category': 'دسته بندی محصولات',
                'Comment': 'دیدگاه ها',
                'CacheKey': 'ذخیره ساز',
                'Bot': 'ربات ها',
                'ProductBot': 'ربات های قیمت خوان',
                'ProductBotReader': 'ربات های کالاخوان',
                'CreateProduct': 'ساخت اولیه کالا',
                'BannerService': 'سرویس های بنر',
                'MembershipService': 'سرویس های عضویت',
                'Order': 'سفارشات',
                'Transaction': 'تراکنش ها',
                'UrlMeta': 'سئوی صفحات',
                'City': 'شهرها',
                'Page': 'صفحات',
                'Seller': 'فروشندگان',
                'UserAction': 'فعالیت کاربران',
                'CField': 'فیلدهای سفارشی',
                'CategoryCField': 'فیلدهای دسته بندی',
                'Price': 'قیمت محصولات',
                'User': 'کاربران',
                'SellerProduct': 'کالاهای فروشندگان',
                'Guaranty': 'گارانتی ها',
                'Role': 'گروه های کاربری',
                'UserReport': 'گزارشات تخلف',
                'Link': 'لینک ها',
                'PythonBotSiteLink': 'PythonBotSiteLink',
                'PythonBot': 'PythonBot',
                'UserAgent': 'یوزر ایجنت ها',
                'SelectorType': 'انواع سلکتور ها',
                'ForceSeller': 'فروشگاه های فورس',
                'GoogleSearch': 'جستجوی در گوگل',
                'Product': 'محصولات',
                'DiscountCode': "کد تخفیف ها",
                'Invoice': "سفارش ها",
                'SellerService': "سرویس های مشتری",
                'Menu': 'منو ها',
                'Widget': 'ویجت ها',
                'SalesExpert': 'کارشناسان فروش',
                'onlyown': 'فقط خودش',
                '_list': 'لیست',
                'create': 'ایجاد',
                'view': 'نمایش',
                'update': 'ویرایش',
                'replay': 'پاسخگویی',
                'search': 'جستجو',
                'status': 'تغییر وضعیت',
                'check': 'بررسی',
                'status-bot': 'تغییر وضعیت لینک ربات',
                'delete': 'حذف',
                'assign': 'ارجاع',
                'loginas': 'ورود به اکانت',
                'dashboard': 'داشبورد',
                'manage': 'مدیریت',
                'mail': 'ارسال ایمیل',
                'message': 'ارسال پیام به پنل',
                'sms': 'ارسال SMS',
                'black': 'ارسال به BlackList',
                'unblack': 'خروج از BlackList',
                'clearmobileverify': 'حذف تاییدیه موبایل',
                'chargewallet': 'افزایش اعتبار هدیه',
                'state': 'تغییر مرحله',
                'bulk': 'دسته ای',
                'recrawl': 'کراول دوباره',
                'create-log': 'ایجاد لاگ',
                'list-log': 'لیست لاگ',
                'archive': 'بایگانی',
                'move-cfield': 'جابجایی اتریبیوت',
                'merge-cfield': 'ادغام اتریبیوت',
                'attach-cfield': 'افزودن اتریبیوت',
                'detach-cfield': 'حذف اتریبیوت',
                'update-by-bot': 'بروزرسانی توسط ربات',
                'read-by-bot': 'بازخوانی توسط ربات',
                'tech-workers': 'کارشناسان فنی',
                'tech-workers-chart': 'عملکرد کارشناسان فنی',
                'sale-workers': 'کارشناسان فروش',
                'test': 'تست',
                'run': 'اجرا',
                'sales-chart': 'عملکرد فروش',
                'seller-change': 'اختصاص فروشگاه',
                'change-accessing': 'تغییر دسترسی',
                'duplicate-joining': 'یکی کردن تکراری',
                'linked': 'اتصال',
                'approved-products': 'کالای رباتی تایید شده',
                'pending-linked-products': 'کالای رباتی لینک شده',
                'temporary-rejected-products': 'کالای رباتی رد موقت شده',
                'permanent-rejected-products': 'کالای رباتی رد دائم شده',
                'pending-products': 'کالای رباتی در حال بررسی',
                'seller-selected-products': 'کالای رباتی انتخاب شده توسط مشتری',
                'get-new-product': 'درخواست کالای رباتی جدید',
                'access': 'دسترسی',
                'category-crawl': 'کرال دسته بندی',
            },
            actions: {
                'onlyown': {color: 'btn-dark'},
                '_list': {color: 'btn-secondary'},
                'create': {color: 'btn-primary'},
                'view': {color: 'btn-info'},
                'update': {color: 'btn-success'},
                'status': {color: 'btn-warning'},
                'delete': {color: 'btn-danger'},
                'replay': {color: 'btn-primary'},
                'assign': {color: 'btn-magenta'},
                'loginas': {color: 'btn-magenta'},
                'dashboard': {color: 'btn-secondary'},
                'manage': {color: 'btn-danger'},
                'mail': {color: 'btn-danger'},
                'sms': {color: 'btn-danger'},
                'message': {color: 'btn-danger'},
                'black': {color: 'btn-dark'},
                'unblack': {color: 'btn-dark'},
                'clearmobileverify': {color: 'btn-dark'},
                'chargewallet': {color: 'btn-outline-danger'},
                'check': {color: 'btn-warning'},
                'search': {color: 'btn-success'},
                'state': {color: 'btn-warning'},
                'bulk': {color: 'btn-dark'},
                'recrawl': {color: 'btn-dark'},
                'archive': {color: 'btn-dark'},
                'move-cfield': {color: 'btn-dark'},
                'merge-cfield': {color: 'btn-dark'},
                'attach-cfield': {color: 'btn-dark'},
                'detach-cfield': {color: 'btn-dark'},
                'status-bot': {color: 'btn-dark'},
                'update-by-bot': {color: 'btn-dark'},
                'read-by-bot': {color: 'btn-dark'},
                'tech-workers': {color: 'btn-dark'},
                'tech-workers-chart': {color: 'btn-success'},
                'sale-workers': {color: 'btn-dark'},
                'sales-chart': {color: 'btn-dark'},
                'create-log': {color: 'btn-dark'},
                'list-log': {color: 'btn-dark'},
                'test': {color: 'btn-dark'},
                'run': {color: 'btn-danger'},
                'seller-change': {color: 'btn-outline-danger'},
                'change-accessing': {color: 'btn-dark'},
                'duplicate-joining': {color: 'btn-primary'},
                'temporary-rejection': {color: 'btn-warning'},
                'permanent-rejection': {color: 'btn-danger'},
                'approved': {color: 'btn-success'},
                'pending': {color: 'btn-info'},
                'linked': {color: 'btn-primary'},
                'approved-products': {color: 'btn-info'},
                'pending-linked-products': {color: 'btn-success'},
                'temporary-rejected-products': {color: 'btn-warning'},
                'permanent-rejected-products': {color: 'btn-danger'},
                'pending-products': {color: 'btn-primary'},
                'seller-selected-products': {color: 'btn-success'},
                'get-new-product': {color: 'btn-warning'},
                'access': {color: 'btn-dark'},
                'category-crawl': {color: 'btn-dark'},
            }
        };
    },
}