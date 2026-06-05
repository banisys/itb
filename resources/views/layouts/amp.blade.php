<!doctype html>
<html ⚡ lang="fa">
<head>
    <meta charset="utf-8">
    <link rel="preload" as="script" href="https://cdn.ampproject.org/v0.js">

    <title>{{ isset($page) ? $page->page_title : '' }}</title>
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">

	{{-- canonical & amp --}}
	@if (isset($canonical))
		<link rel="canonical" href="{{ $canonical }}">
	@else
		@if (isset($head_links))
			@foreach($head_links as $head_link)
				<link rel="{{ $head_link['rel'] }}" href="{{ $head_link['href'] }}" />
			@endforeach
		@endif
	@endif
	{{-- canonical & amp --}}


    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/itbazar-favicons/android-icon-192x192-v1.png') }}">

    <meta name="description" content="{{ isset($page) ? $page->meta_description : '' }}">
    <style amp-custom>
        #description ul li{word-break: break-all}.amp-lightbox-dismiss{font-size: 2.5rem;cursor: pointer;right: 20px;position: absolute;top: 0}.d-none{display: none}.border-bottom-grey{border-bottom:1px solid #eeeeee;}.amount-md-size{font-size:90%;}#bottom-buttons .search-form button,#bottom-buttons select.sm{height:calc(1.6em + .75rem + 2px);line-height:1.5;font-size:13px}#bottom-buttons,#header{box-shadow:0 0 9px rgba(0,0,0,.12);z-index:4;right:0}.btn,img{vertical-align:middle}.fa,.it{-moz-osx-font-smoothing:grayscale}#product-faqs-main,amp-list{height:max-content}*,:after,:before{box-sizing:border-box}.it-guaranty-2:before{content:"\e900"}.it-calendar:before{content:"\e901"}.it-buy:before,.it-cart-2:before,.it-login:before{content:"\e902"}.it-logout:before,.it-sim-card:before{content:"\e903"}.it-description-2:before,.it-rocket:before{content:"\e904"}.it-hashtag-square-o:before{content:"\e905"}.it-history:before{content:"\e906"}.it-horn:before{content:"\e907"}.it-link:before{content:"\e908"}.it-phone-3:before{content:"\e909"}.it-price:before{content:"\e90a"}.it-product-2:before{content:"\e90b"}.it-question-circle-o:before{content:"\e90c"}.it-shield-star:before{content:"\e90d"}.it-edit:before,.it-star-circle:before{content:"\e90e"}.it-dashboard:before,.it-title:before{content:"\e90f"}.it-delete:before,.it-urgent:before{content:"\e910"}.it-about-us:before{content:"\e911"}.it-advertising:before{content:"\e912"}.it-advertising-unit:before,.it-help:before{content:"\e913"}.it-alert:before{content:"\e914"}.it-arrow-down:before,.it-bottom:before,.top-category button[aria-expanded=false]:after{content:"\e915"}.it-arrow-down-fill:before{content:"\e916"}.it-arrow-left:before{content:"\e917"}.it-aumento-de-ventas:before,.it-increase:before,.it-payment:before{content:"\e918"}.it-bag:before{content:"\e919"}.it-camera:before{content:"\e91a"}.it-cancel:before,.it-close:before{content:"\e91b"}.it-card:before{content:"\e91c"}.it-cart:before{content:"\e91d"}.it-category:before{content:"\e91e"}.it-cctv:before,.it-star-border:before{content:"\e91f"}.it-compare-prices:before,.it-star-half:before{content:"\e920"}.it-computer:before,.it-star:before{content:"\e921"}.it-conciencia:before{content:"\e922"}.it-call:before,.it-contact-us:before{content:"\e923"}.it-criticism-unit:before{content:"\e924"}.it-customer-network:before{content:"\e925"}.it-description:before{content:"\e926"}.it-direct-selling:before{content:"\e927"}.it-discount:before,.it-password:before{content:"\e928"}.it-uniE929:before{content:"\e929"}.it-check:before,.it-done1:before,.it-uniE92A:before{content:"\e92a"}.it-down:before{content:"\e92b"}.it-electronic:before{content:"\e92c"}.it-email:before,.it-profile:before{content:"\e92d"}.it-Question-icon-75:before{content:"\e92e"}.it-facebook:before{content:"\e92f"}.it-fax:before{content:"\e930"}.it-gadget:before{content:"\e931"}.it-game-console:before{content:"\e932"}.it-guaranty:before{content:"\e933"}.it-home:before{content:"\e934"}.it-instagram:before{content:"\e935"}.it-laptop:before{content:"\e936"}.it-barcode:before,.it-linkedin:before{content:"\e937"}.it-categories:before,.it-list:before{content:"\e938"}.it-location:before{content:"\e939"}.it-mobile:before{content:"\e93a"}.it-multimedia:before{content:"\e93b"}.it-network:before{content:"\e93c"}.it-service:before{content:"\e93d"}.it-new-product-unit:before{content:"\e93e"}.it-news:before{content:"\e93f"}.it-notification:before{content:"\e940"}.it-office-mashin:before{content:"\e941"}.it-online-market:before{content:"\e942"}.it-phone:before{content:"\e943"}.it-phone-2:before{content:"\e944"}.it-printer:before{content:"\e945"}.it-print2:before{content:"\e946"}.it-product:before{content:"\e947"}.it-rate-o:before,.it-rate:before{content:"\e948"}.it-reply-o:before{content:"\e949"}.it-rules:before{content:"\e94a"}.it-sales-cash:before{content:"\e94b"}.it-sales-end-user:before{content:"\e94c"}.it-sales-government:before{content:"\e94d"}.it-sales-location:before{content:"\e94e"}.it-search:before{content:"\e94f"}.it-server:before{content:"\e950"}.it-share:before{content:"\e951"}.it-software:before{content:"\e952"}.it-documents:before,.it-specificities:before{content:"\e953"}.it-store:before{content:"\e954"}.it-support-unit:before{content:"\e955"}.it-tablet:before{content:"\e956"}.it-telegram:before{content:"\e957"}.it-time:before{content:"\e958"}.it-twitter:before{content:"\e959"}.it-up:before{content:"\e95a"}.it-user:before{content:"\e95b"}.it-comment:before,.it-user-feedback:before{content:"\e95c"}.it-user-login:before{content:"\e95d"}.it-account:before{content:"\e95e"}.it-view:before{content:"\e95f"}.it-uniE960:before{content:"\e960"}.it-uniE961:before{content:"\e961"}.it-uniE962:before{content:"\e962"}.it-warranty:before{content:"\e963"}.it-globe:before,.it-website:before{content:"\e964"}.it-arrow-up:before,.it-top:before,.top-category button[aria-expanded=true]:after{content:"\e965"}.it-icon-key:before{content:"\e966"}.it-aparat:before{content:"\e967"}.it-back:before{content:"\e968"}.it-arrow-right:before{content:"\e969"}.it-not-view:before{content:"\e96a"}.it-add_box:before{content:"\e96b"}.it-add_circle_outline:before{content:"\e96c"}.it-add_circle:before{content:"\e96d"}.it-add:before{content:"\e96e"}.it-cancel1:before{content:"\e96f"}.it-check_circle_outline:before{content:"\e970"}.it-check_circle:before{content:"\e971"}.it-clock:before,.it-time-icon:before{content:"\e972"}.it-icon-price-robot:before{content:"\e973"}.it-icon-web-robot:before{content:"\e974"}.it-fingerprint:before{content:"\e975"}.it-publish:before{content:"\e976"}.it-remove_circle_outline:before{content:"\e977"}.it-remove_circle:before{content:"\e978"}.it-remove:before{content:"\e979"}.it-rotate_left:before{content:"\e97a"}.it-rotate_right:before{content:"\e97b"}.it-bitcoin:before{content:"\e97c"}.it-enamad:before{content:"\e97d"}.it-screen-share:before{content:"\e97e"}.it-review:before{content:"\e97f"}.it-trash-bin:before{content:"\e980"}.it-sort:before{content:"\e981"}.it-pencil:before{content:"\e982"}.it-filter:before{content:"\e983"}.it-extend:before{content:"\e984"}.it-new-ad:before{content:"\e985"}.it-my-ads:before{content:"\e986"}.it-time-2:before{content:"\e987"}.it-store-2:before{content:"\e988"}.it-icon-resistor:before{content:"\e989"}.it-liftup:before{content:"\e98a"}.it-speed:before{content:"\e98b"}.it-uniE98C:before{content:"\e98c"}.it-uniE98D:before{content:"\e98d"}.it-zoom-in:before{content:"\e98e"}.it-thumb-up:before{content:"\e98f"}.it-thumb-up-o:before{content:"\e990"}.it-black-white:before{content:"\e991"}.it-bell-o:before{content:"\e992"}.it-compare:before{content:"\e993"}.it-heart:before{content:"\e994"}.it-heart-o:before{content:"\e995"}.it-warning:before{content:"\e997"}.it-wifi:before{content:"\e996"}.it-battery:before{content:"\e998"}.it-diaphragm:before{content:"\e999"}.it-display:before{content:"\e99a"}.it-mobile-ram:before{content:"\e99b"}.it-storage:before{content:"\e99c"}.it-avatar:before{content:"\e99d"}.it-reply:before{content:"\e99e"}.it-cpu:before{content:"\e99f"}.it-tablet-screen-size:before{content:"\e9a0"}.it-dialer-sip:before{content:"\e9a1"}.it-disc:before{content:"\e9a2"}.it-flash-on:before{content:"\e9a3"}.it-frequancy:before{content:"\e9a4"}.it-two-side-paper:before{content:"\e9a5"}.it-volume-up:before{content:"\e9a6"}.it-laptop-screen-size:before{content:"\e9a7"}.it-like-o:before{content:"\e9a8"}.it-verified:before{content:"\e9a9"}.it-circle-up:before{content:"\e9aa"}.it-circle-down:before{content:"\e9ab"}.it-mobile-screen-size:before{content:"\e9ac"}.it-computer-ram:before{content:"\e9ad"}.it-hdd:before{content:"\e9ae"}.it-ssd:before{content:"\e9af"}.it-lan:before{content:"\e9b0"}.it-storage1:before{content:"\e9b1"}.it-download:before{content:"\e9b2"}.it-hdmi:before{content:"\e9b3"}.it-robot:before{content:"\e9b4"}.it-move:before{content:"\e9b5"}.it-merge:before{content:"\e9b6"}.it-microphone:before{content:"\e9b7"}.it-night-vision:before{content:"\e9b8"}.it-noise-canceling:before{content:"\e9b9"}.it-touch:before{content:"\e9ba"}.it-convert:before{content:"\e9bb"}.it-desktop-windows:before{content:"\e9bc"}.it-usb-c:before{content:"\e9bd"}.it-usb:before{content:"\e9be"}.it-sort-icon:before{content:"\e9bf"}.it-list2-icon:before{content:"\e9c0"}.it-card-icon:before{content:"\e9c1"}.it-warning-icon:before{content:"\e9c2"}.it-logout-icon1:before,.it-logout-icon:before{content:"\e9c5"}.it-external-link-outline-icon1:before,.it-external-link-outline-icon:before{content:"\e9c6"}.it-more:before{content:"\e9c7"}.it-violation-icon:before{content:"\e9c9"}.it-product-icon-75:before{content:"\e9ca"}.it-view-icon:before{content:"\e9cb"}.it-upload-icon:before{content:"\e9cc"}.it-trash-icon:before{content:"\e9cd"}.it-update-icon:before{content:"\e9ce"}.it-user-icon:before{content:"\e9cf"}.it-showing-product-icon:before{content:"\e9d0"}.it-shopping-icon:before{content:"\e9d1"}.it-profile-icon:before{content:"\e9d2"}.it-list-icon:before{content:"\e9d3"}.it-category-list:before,.it-menu:before,.it-menu_black_48dp:before{content:"\e9d4"}.it-message-icon:before{content:"\e9d5"}.it-password-icon:before{content:"\e9d6"}.it-open-mail-icon:before{content:"\e9d7"}.it-power-icon:before{content:"\e9d8"}.it-price2-icon:before{content:"\e9d9"}.it-price-icon:before{content:"\e9da"}.it-edit-icon:before{content:"\e9db"}.it-expire-icon:before{content:"\e9dc"}.it-bot-icon-75:before{content:"\e9dd"}.it-filter-icon:before{content:"\e9de"}.it-info-icon:before{content:"\e9e0"}.it-info-outline-icon:before{content:"\e9e1"}.it-link-icon:before{content:"\e9e2"}.it-back-circle2-icon:before{content:"\e9e3"}.it-diagram:before{content:"\e9e4"}.it-takhfif{background-color:#ff333b;height:320px;padding:5px 0 0}.it-takhfif-row .it-takhfif-slide{background:#fff;margin:0 .25rem;border-radius:.25rem;padding:1rem .5rem .3rem}.it-takhfif .it-takhfif-slide{background-color:#fff;border-radius:.25rem;padding:.5rem}.it-takhfif-vc-container{position:relative;text-align:center;height:35px}.it-takhfif-time{width:max-content;margin-right:auto;border:1px solid #dfdfdf;border-radius:25px;line-height:24px;padding:.25rem .5rem}#bottom-buttons label,.box-title,.top-category{line-height:30px}#images,#news .news-item,#related-articles .news-item,.form-group-search,.header,.product-min-price .btn,.scroll-anchor,.sidebar-container,.text-changed,.top-page-target{position:relative}.text-changed::after{content:"";width:100%;height:1px;background:#6c757d;position:absolute;bottom:50%;left:0;transform:rotate(-10deg)}.it-takhfif-bg{background-image:url({{asset('images/it-takhfif-bg.png')}});background-position:calc(100%) 25px;background-repeat:no-repeat}.it-takhfif-row{display:flex;text-align:center;flex-wrap:nowrap;overflow-y:hidden}@media (min-width:767px){#banners-position-14 .col,#banners-position-19 .col{max-width:50%;min-width:50%}.it-takhfif .it-takhfif-slide{height:max-content}}#it-takhfif-carousel .it-takhfif-slide:first-child,.it-takhfif-row .it-takhfif-slide:first-child{margin-right:150px;margin-left:1rem;border-radius:5px;width:100%}.it-takhfif-slide a.it-takhfif-store-name .it-takhfif-vc-container{padding-right:.5rem;margin:.5rem 0;color:#212529}.it-takhfif-percent{background-color:#04ac2f;color:#fff;font-weight:400;font-size:1rem;padding:.1rem .25rem 0}.pt-1{padding-top:.25rem}.it-takhfif-time-percent-bar{width:100%;background-color:#e2e2e2;height:4px;position:relative;border-radius:.25rem;clear:both;margin-bottom:2px}#search-box,#search-box .wrapper{height:100%;top:0;position:fixed}.it-takhfif-time-percent-value{background-color:#fb0;position:absolute;left:0;top:0;width:0;height:100%;border-radius:.25rem}.it-takhfif-store-name{color:#1966cb;font-size:.8rem}.it-takhfif-store-name i{line-height:unset}.sellers main h3 a{color:#101010}#product-pricesoffline .it-verified,#product-pricesonline .it-verified{font-size:1.2rem}.form-error,.form-success{margin:.5rem;padding:2%}.title-with-buttons{padding:20px 10px 7px}.shadow-sm1{box-shadow:0 0 .5rem rgb(0 0 0 / 8%)}a{color:#4a4a4a;text-decoration:none}.title-with-buttons h1,.title-with-buttons h2,.title-with-buttons h3{float:right;margin:0;padding:0}.silver{background:#f5f5f5;border-right:1px solid #fff;border-top:1px solid #fff;padding:1px 5px}.box.bg-silver{background:#f5f5f5;padding:0;line-height:25px}.title-with-buttons .btn{float:left;margin:0 2px}.sellers #bottom-buttons select,.state-sellers #bottom-buttons select{max-width:30%}#sidebar ul li a:after,#sidebar-left ul li a:after,.title-with-buttons:after{content:'';display:block;clear:both}#bottom-buttons .search-form,#description .primary-attributes,.d-flex,.input-group-append,.input-group-prepend,.pc-fo-sc,amp-selector[role=tablist].tabs-with-selector{display:flex}#bottom-buttons .search-form button{border-top-right-radius:0;border-bottom-right-radius:0;padding:.5rem 5px .375rem}#bottom-buttons .search-form input{border-left:0;border-top-left-radius:0;border-bottom-left-radius:0;font-size:13px;padding:.375rem 5px;color:#000}.m-auto,amp-img{margin:auto}#description-bottom,#description-top{font-size:1em;line-height:1.5em;text-align:justify}.brand-name{padding:0 .8rem;margin:2rem 0 0}.top-red{background:#fff;border-top:1px solid #dcdcdc;box-shadow:0 7px 10px 0 #00000015}.box,.carousel-item-box,.thumbnail-carousel-item-box{box-shadow:0 1px 1px 0 rgba(60,64,67,.08),0 1px 3px 1px rgba(60,64,67,.16)}.top-category{border-top:1px solid #ccc;margin-top:-1px;width:100%;left:-100%;color:#757575}.top-category button{font-size:.9rem;width:100%;text-align:right;background:#fff}.h5,h5{font-size:1.125rem}.fa-external-link:before{content:"\f08e"}.pc-li .btn .it,.pc-re .btn i,.ps-co .it,.top-category button i{font-size:22px}.top-category button:after{font-family:ITBazar,serif;float:left}.nav .main-menu .dropdown-items i,header i{font-size:1.5em}#copyright{font-size:.9em}.guaranties-list .left,.products-list-item .left{margin-right:144px}.guaranties-list .right,.products-list-item .right{float:right;width:134px}#social,.box h3,.nav-item a h3,.nav-tabs,.p-0,div,h2{padding:0}h1,h3{padding:0 .8rem;margin:2rem 0 1rem}.pr-0{padding-right:0}.pl-0{padding-left:0}.product-faq button,.text-right{text-align:right}.guaranties-list .guaranties-list-item,.products-list .products-list-item{padding:8px;font-size:95%;margin:0}.products-list .products-list-item .prices .it{line-height:1.1;font-size:1rem}.product-attributes .g-label,.product-price-city .it,.product-price-guaranty .it{font-size:1rem}.guaranties-list .guaranties-list-item a:after,.products-list .products-list-item a:after{display:block;content:'';clear:both}.guaranties-list .guaranties-list-item a,.products-list .products-list-item a{color:#000}.product-button i,.w-100{width:100%}.guaranties-list .guaranties-list-item .guaranty-name,.products-list .products-list-item .product-name{height:max-content;display:block;color:#000;overflow:hidden;min-height:50px;font-size:.9rem;width:80%;margin:auto}.guaranties-list .guaranties-list-item .guaranty-name{font-weight:700;margin-bottom:24px}.products-list .products-list-item .product-title{color:#888;overflow:hidden;height:23px;font-size:90%;direction:ltr}.ltr{direction:ltr}#related-top-products,.mb-4{margin-bottom:1.5rem}.mt-4{margin-top:1.5rem}.p-3{padding:1rem}.products-list .products-list-item .val{min-width:90px;display:inline-block}@media (min-width:320px) and (max-width:359px){.pagination .page-item{min-width:29px;font-size:.7rem}}@media (max-width:411px){.category-brands-list .btn{padding:.25rem .15rem;font-size:.7rem}}@media (min-width:412px){.category-brands-list .btn{padding:.25rem .5rem}}@media (min-width:576px) and (max-width:767px){.col-sm-6{flex:0 0 50%;max-width:50%}}#bottom-buttons{display:flex;flex-wrap:nowrap;background-color:#eee;position:fixed;bottom:0;left:0;line-height:1;padding:8px;justify-content:space-between}select.bg-it{padding-right:27px;background-repeat:no-repeat;background-position:right calc(.375em + .1875rem) center;background-size:calc(.75em + .375rem) calc(.75em + .375rem)}.float-right{float:right}.bg-it-filter{background-image:url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" id="icon-filter" viewBox="0 0 24 24"%3E%3Ctitle%3Efilter%3C/title%3E%3Cpath d="M19.845 4l-6.609 7.814c-0.147 0.173-0.236 0.399-0.236 0.646v6.922l-2-1v-5.922c0.001-0.227-0.077-0.457-0.236-0.646l-6.609-7.814zM22 2h-20c-0.552 0-1 0.448-1 1 0 0.247 0.089 0.473 0.236 0.646l7.764 9.18v6.174c0 0.389 0.222 0.727 0.553 0.894l4 2c0.494 0.247 1.095 0.047 1.342-0.447 0.072-0.146 0.106-0.301 0.105-0.447v-8.174l7.764-9.18c0.357-0.422 0.304-1.053-0.118-1.409-0.189-0.16-0.419-0.238-0.646-0.237z"%3E%3C/path%3E%3C/svg%3E')}.bg-it-sort{background-image:url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" id="icon-sort-amount-asc" viewBox="0 0 28 28"%3E%3Ctitle%3Esort-amount-asc%3C/title%3E%3Cpath d="M11.5 22.5c0 0.141-0.063 0.266-0.156 0.375l-4.984 4.984c-0.109 0.094-0.234 0.141-0.359 0.141s-0.25-0.047-0.359-0.141l-5-5c-0.141-0.156-0.187-0.359-0.109-0.547s0.266-0.313 0.469-0.313h3v-21.5c0-0.281 0.219-0.5 0.5-0.5h3c0.281 0 0.5 0.219 0.5 0.5v21.5h3c0.281 0 0.5 0.219 0.5 0.5zM28 24.5v3c0 0.281-0.219 0.5-0.5 0.5h-13c-0.281 0-0.5-0.219-0.5-0.5v-3c0-0.281 0.219-0.5 0.5-0.5h13c0.281 0 0.5 0.219 0.5 0.5zM25 16.5v3c0 0.281-0.219 0.5-0.5 0.5h-10c-0.281 0-0.5-0.219-0.5-0.5v-3c0-0.281 0.219-0.5 0.5-0.5h10c0.281 0 0.5 0.219 0.5 0.5zM22 8.5v3c0 0.281-0.219 0.5-0.5 0.5h-7c-0.281 0-0.5-0.219-0.5-0.5v-3c0-0.281 0.219-0.5 0.5-0.5h7c0.281 0 0.5 0.219 0.5 0.5zM19 0.5v3c0 0.281-0.219 0.5-0.5 0.5h-4c-0.281 0-0.5-0.219-0.5-0.5v-3c0-0.281 0.219-0.5 0.5-0.5h4c0.281 0 0.5 0.219 0.5 0.5z"%3E%3C/path%3E%3C/svg%3E')}#bottom-buttons>a,#bottom-buttons>div,#bottom-buttons>form,#bottom-buttons>select{text-align:center;position:relative;color:#000}.bg-primary{background-color:#3490dc}.bg-success{background-color:#38c172}#bottom-buttons span{font-size:.8em}.scroll-anchor a{position:absolute;top:-60px}.thumbnail-carousel-item-box{background:#fff;margin:3px;padding:3px}.d-block,.low-price-main,.senf-img amp-img,.thumbnail-carousel-item,amp-selector[role=tablist].tabs-with-flex [role=tab][selected]+[role=tabpanel]{display:block}amp-selector amp-img[option]{opacity:.4}amp-selector amp-img[option][selected]{opacity:1}.social-bar{position:absolute;top:5px;left:5px;width:34px;opacity:.8}html{font-family:IRANSans,'sans-serif';font-size:100%}body{background:#eee}.content-wrapper{margin:65px 0 15px}h1{font-size:125%}h3{font-size:120%}h1,h2,h3{color:#212527}.pagination{display:flex;flex-wrap:wrap;margin:0;padding:0;list-style:none;place-content:center}.logo,.logo amp-img,.mit,.page-link,[class^=icon-]{display:block}.page-item{flex:1 0 1%;max-width:max-content;min-width:33px;text-align:center;box-sizing:content-box;margin-left:-1px;margin-bottom:-1px;font-size:.84rem}.page-link{padding:4px;color:#000;border:1px solid #eee;cursor:pointer}.comment-author,.font-weight-bold,.page-link[rel=next],.page-link[rel=prev]{font-weight:700}.page-item.disabled .page-link{color:#888}.page-item.active .page-link{background:#00b1ff;color:#fff}.page-item .page-link:hover,.page-link:focus{background:#eee;color:#000}.box-title{font-size:120%}.products-list .products-list-item{margin:-1px -1px 0 0;padding:10px;min-height:250px;text-align:center}.category-brands-list btn{padding:0 .75px}.btn-outline-secondary{color:#6c757d;border-color:#6c757d}.page-item.disabled .page-link:focus,.page-item.disabled .page-link:hover{background:initial}.text-blue{color:#3d71c7}[class^=icon-]{background-image:url({{asset('images/icons.png?v=2')}});background-repeat:no-repeat;width:42px;height:42px;font-size:0}.icon-aparat{background-position:-168px 0}.icon-linkedin{background-position:-126px 0}.icon-instagram{background-position:-42px 0}.icon-telegram{background-position:0 0}#header,.box{background:#fff}#social li{display:inline-block;line-height:42px}#header,.content-wrapper,footer{padding:0 .2em}.clearfix::after{display:block;clear:both;content:""}footer{background:#222;margin-bottom:60px;color:#fff;padding:0}footer .btn .it{line-height:38px;height:38px;width:26px}.search-box{line-height:40px}.mit{font-size:29px;color:#767576;line-height:29px}.alert,.text-sm-1{font-size:90%}#header{position:sticky;top:0;left:0;padding:3px}.c-value,.rtl{direction:rtl}.logo{margin:0 42px}.logo amp-img{margin:2px auto 0}.box{margin:15px 0;padding:.8rem;overflow:hidden}.alert-info{color:#025e66;background-color:#cdf0f3;border-color:#b9eaef}.alert-danger{color:#761b18;background-color:#f9d6d5;border-color:#f7c6c5}.products-carousel .product-name{font-size:85%;width:164px;direction:rtl;height:42px;overflow:hidden;text-overflow:ellipsis;white-space:initial}.alert-success{color:#1d643b;background-color:#d7f3e3;border-color:#c7eed8}.alert-warning{color:#856404;background-color:#fff3cd;border-color:#ffeeba}.alert{position:relative;padding:.75rem 1.25rem;margin-bottom:1rem;border:1px solid transparent;border-radius:.25rem}.col-1{flex:0 0 8.33333333%;max-width:8.33333333%}.col-2{flex:0 0 16.66666667%;max-width:16.66666667%}.col-3{flex:0 0 25%;max-width:25%}.col-4{flex:0 0 33.33333333%;max-width:33.33333333%}.col-5{flex:0 0 41.66666667%;max-width:41.66666667%}.col-6{flex:0 0 50%;max-width:50%}.col-7{flex:0 0 58.33333333%;max-width:58.33333333%}.col-8{flex:0 0 66.66666667%;max-width:66.66666667%}.col-9{flex:0 0 75%;max-width:75%}.col-10{flex:0 0 83.33333333%;max-width:83.33333333%}.col-11{flex:0 0 91.66666667%;max-width:91.66666667%}.guaranties-list-item .score{font-size:85%;line-height:32px;white-space:nowrap}.guaranties-list-item .score .key{color:#6c757d;width:120px;overflow:hidden;float:right}.text-justify{text-align:justify}#sidebar .dropdown-item span,#sidebar header span,#sidebar-left .dropdown-item span,#sidebar-left header span,.information{line-height:36px}@media (max-width:320px){.col-tm-12{flex:0 0 100%;max-width:100%}.guaranties-list-item .score .key{float:none}}.carousel-item-box{background:#fff;margin-top:5px;margin-bottom:5px;padding:10px;text-align:center}.mb-1,hr{margin-bottom:.25rem}.text-secondary{color:#6c757d}.text-warning{color:#ffc107}.text-gray{color:#bbb}.text-danger{color:#a52834}.text-success{color:#38c172}.text-info{color:#04b5c5}.text-dark{color:#343a40}.text-black{color:#272727}.news-item i,.small{font-size:75%}hr{margin-top:.5rem;border:0;border-top:1px solid rgba(0,0,0,.1)}.product-non-count,.text-center{text-align:center}.text-left{text-align:left}.btn{display:inline-block;font-weight:400;color:#212529;text-align:center;-webkit-user-select:none;-moz-user-select:none;-ms-user-select:none;user-select:none;background-color:transparent;border:1px solid transparent;padding:.375rem .75rem;line-height:1.6;border-radius:.25rem;transition:color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out}.btn-primary{color:#fff;background-color:#00b1ff;border-color:#00b1ff}.btn-secondary{color:#fff;background-color:#6c757d;border-color:#6c757d}button,input,optgroup,select,textarea{margin:0;font-family:inherit;font-size:inherit;line-height:inherit}.btn-block{display:block;width:100%}.text-truncate{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.btn-group-sm>.btn,.btn-sm{padding:.25rem .5rem;font-size:.7875rem;line-height:1.5;border-radius:.2rem}.btn-success{color:#fff;background-color:#38c172;border-color:#38c172}.btn-info{color:#fff;background-color:#04b5c5;border-color:#04b5c5}#description-top .btn{padding-top:0;padding-bottom:0;line-height:1}.footer-logo a,.lightbox h1,.text-white{color:#fff}.hide-more .blur{position:absolute;bottom:0;left:0;height:35%;width:100%;z-index:1;background:-webkit-linear-gradient(top,hsla(0,0%,100%,0) 50%,#fff);background:linear-gradient(180deg,hsla(0,0%,100%,0) 50%,#fff)}.hide-subCat-more .blur{position:absolute;bottom:0;left:0;height:30%;width:100%;z-index:1;background:-webkit-linear-gradient(top,hsla(0,0%,100%,0) 50%,#fff);background:linear-gradient(180deg,hsla(0,0%,100%,0) 50%,#fff)}.hide-subCat-more{max-height:90px;overflow:hidden;position:relative;transition:max-height .4s;-webkit-transition:max-height .4s}.hide-more,.show-subCat-more{transition:max-height .4s;position:relative;overflow:hidden}.show-subCat-more{max-height:512px;-webkit-transition:max-height .4s}.hide-more{max-height:180px;-webkit-transition:max-height .4s}img{border-style:none}.show-more{max-height:5000px;overflow:hidden;position:relative;transition:max-height .4s;-webkit-transition:max-height .4s}.btn .it{line-height:25px;height:25px;width:25px}.col{flex-basis:0;flex-grow:1;max-width:100%}#header .btn-search{padding:.375rem .75rem;position:absolute;left:0;top:-1px;cursor:pointer}.pagin-total{padding:5px;width:max-content}.btn-silver{color:#000;background-color:#fff;border-color:#999}.ml-1{margin-left:.25rem}.mr-1{margin-right:8px}#tab-products div[role=list],.flex,.row,amp-selector[role=tablist].tabs-with-flex{display:flex;flex-wrap:wrap}.flex .w-50{flex:1 0 50%}.mt-1{margin-top:.25rem}#breadcrumb p:last-child,#related-articles .box-title,.footer-parts .row,.m-0,dd{margin:0}.cfields .key{background-color:#eee;margin-bottom:3px;color:#666;font-weight:400;padding:0 .2em}#description{line-height:2}.box-title{margin-top:1rem;margin-bottom:.25rem;display:block;padding:0 .5rem}#comments>.box{font-size:85%;color:#333}#comments .box .box{background:#eee;margin:1em;border:1px solid #ddd}.comment-date{float:left;direction:ltr;color:#888}.comment-text{margin-top:1em}textarea.form-control{height:initial;max-width:100%}.form-control:disabled,.form-control[readonly]{background-color:#e9ecef;opacity:1}.form-control{display:block;width:100%;height:calc(1.6em + .75rem + 2px);padding:.375rem .75rem;font-size:.9rem;font-weight:400;line-height:1.6;color:#495057;background-color:#fff;background-clip:padding-box;border:1px solid #ced4da;border-radius:.25rem;transition:border-color .15s ease-in-out,box-shadow .15s ease-in-out}.it,.rating>label,label{display:inline-block}.input-group-append .btn,.input-group-prepend .btn{position:relative;z-index:initial}.category-prices,.form-group,.mb-3,.my-3{margin-bottom:1rem}#sidebar .dropdown-items,.rating{margin:0;padding:0}label{font-weight:700;margin-bottom:.5rem}.rating{border:none;unicode-bidi:bidi-override;direction:ltr;text-align:right;user-select:none;font-size:2.5em;cursor:pointer;-webkit-tap-highlight-color:transparent;color:#444;line-height:1em}.mb-2,h1,h2,h3,h4,h5,h6{margin-bottom:.5rem}.mb-0{margin-bottom: 0}.mt-0{margin-top: 0}.rating>label{position:relative;margin-bottom:0}.p-1{padding: 0.25rem}.rating:not(:hover)>input:checked~label,.rating>:hover,.rating>:hover~label{color:transparent;cursor:inherit}.rating:not(:hover)>input:checked~label:before,.rating>:hover:before,.rating>:hover~label:before{content:"★";position:absolute;left:0;color:gold}.rating>input{position:relative;opacity:0;font-size:initial}:root{--color-error:#B00020;--color-primary:#005AF0}@font-face{font-family:IRANSans;font-style:normal;font-weight:700;src:url({{asset('fonts/eot/IRANSansWeb_Bold.eot')}});src:url({{asset('fonts/woff2/IRANSansWeb_Bold.woff2')}}) format('woff2'),url({{asset('fonts/woff/IRANSansWeb_Bold.woff')}}) format('woff'),url({{asset('fonts/ttf/IRANSansWeb_Bold.ttf')}}) format('truetype'),url({{asset('fonts/eot/IRANSansWeb_Bold.eot?#iefix')}}) format('embedded-opentype');font-display:swap}@font-face{font-family:IRANSans;font-style:normal;font-weight:500;src:url({{asset('fonts/eot/IRANSansWeb_Medium.eot')}});src:url({{asset('fonts/woff2/IRANSansWeb_Medium.woff2')}}) format('woff2'),url({{asset('fonts/woff/IRANSansWeb_Medium.woff')}}) format('woff'),url({{asset('fonts/ttf/IRANSansWeb_Medium.ttf')}}) format('truetype'),url({{asset('fonts/eot/IRANSansWeb_Medium.eot?#iefix')}}) format('embedded-opentype');font-display:swap}@font-face{font-family:IRANSans;font-style:normal;font-weight:300;src:url({{asset('fonts/eot/IRANSansWeb_Light.eot')}});src:url({{asset('fonts/woff2/IRANSansWeb_Light.woff2')}}) format('woff2'),url({{asset('fonts/woff/IRANSansWeb_Light.woff')}}) format('woff'),url({{asset('fonts/ttf/IRANSansWeb_Light.ttf')}}) format('truetype'),url({{asset('fonts/eot/IRANSansWeb_Light.eot?#iefix')}}) format('embedded-opentype');font-display:swap}@font-face{font-family:IRANSans;font-style:normal;font-weight:200;src:url({{asset('fonts/eot/IRANSansWeb_UltraLight.eot')}});src:url({{asset('fonts/woff2/IRANSansWeb_UltraLight.woff2')}}) format('woff2'),url({{asset('fonts/woff/IRANSansWeb_UltraLight.woff')}}) format('woff'),url({{asset('fonts/ttf/IRANSansWeb_UltraLight.ttf')}}) format('truetype'),url({{asset('fonts/eot/IRANSansWeb_UltraLight.eot?#iefix')}}) format('embedded-opentype');font-display:swap}@font-face{font-family:IRANSans;font-style:normal;font-weight:400;src:url({{asset('fonts/eot/IRANSansWeb.eot')}});src:url({{asset('fonts/woff2/IRANSansWeb.woff2')}}) format('woff2'),url({{asset('fonts/woff/IRANSansWeb.woff')}}) format('woff'),url({{asset('fonts/ttf/IRANSansWeb.ttf')}}) format('truetype'),url({{asset('fonts/eot/IRANSansWeb.eot?#iefix')}}) format('embedded-opentype');font-display:swap}@font-face{font-family:IRANSansFA;font-style:normal;font-weight:400;src:url('{{asset('fonts/eot/IRANSansWeb(FaNum).eot')}}');src:url('{{asset('fonts/woff2/IRANSansWeb(FaNum).woff2')}}') format('woff2'),url('{{asset('fonts/woff/IRANSansWeb(FaNum).woff')}}') format('woff'),url('{{asset('fonts/ttf/IRANSansWeb(FaNum).ttf')}}') format('truetype'),url('{{asset('fonts/eot/IRANSansWeb(FaNum).eot?#iefix')}}') format('embedded-opentype');font-display:swap}@font-face{font-family:ITBazar;src:url({{asset('fonts/eot/itbazar.eot?0.1.4')}});src:url({{asset('fonts/woff2/itbazar.woff2?0.1.4')}}) format('woff2'),url({{asset('fonts/woff/itbazar.woff?0.1.4')}}) format('woff'),url({{asset('fonts/ttf/itbazar.ttf?0.1.4')}}) format('truetype'),url({{asset('fonts/eot/itbazar.eot?0.1.4#iefix')}}) format('embedded-opentype');font-weight:400;font-style:normal;font-display:swap}.num-fa{font-family:IRANSansFA}#related-articles .all-news,.font-size-120{font-size:120%}.it{font-family:ITBazar;-webkit-font-smoothing:antialiased;font-style:normal;font-size:1.5em;text-align:center;line-height:1.5}.it-left:before{content:"\f104"}.it-right:before{content:"\f105"}#header .btn-menu{position:absolute;right:0;top:-1px;cursor:pointer}#sidebar,#sidebar-left{width:80%;background:#fff;max-width:400px}.desktop-search-bar .it,.mobile-search-bar .it,.tablet-search-bar .it{position:relative;font-size:22px;width:22px}#sidebar .nested-accordion h4,#sidebar .nested-accordion header,#sidebar .user-menu .dropdown-item a,#sidebar-left .nested-accordion header{padding-right:3em}#sidebar .dropdown-item{list-style:none}#sidebar .dropdown-item a,#sidebar-left .dropdown-item a{display:block;color:#000;padding:.5em 1em}#sidebar header i,#sidebar ul li i{margin-left:.5em;float:right}#sidebar .nested-accordion section ul li,#sidebar-left .nested-accordion section ul li{color:#555;font-size:90%}#sidebar .nested-accordion section ul li a{color:#555;padding-right:5em}#sidebar .user{padding:20px 4px 10px 5px;text-align:center}#sidebar header{font-weight:400;background:0 0;border:none;padding:.5em 1em}.btn-close{position:absolute;left:0;top:0;cursor:pointer}.shadow{box-shadow:0 .5rem 1rem rgba(0,0,0,.15)}.btn-light{color:#212529;background-color:#f8f9fa;border-color:#f8f9fa}.btn-dark{color:#fff;background-color:#343a40;border-color:#343a40}#search-box{z-index:5;left:0;right:0}#search-box .wrapper{width:100%;background:rgba(0,0,0,.11)}#search-box form{position:absolute;top:1px;right:55px;left:55px}#search-box form input{height:47px}.rounded{border-radius:.25rem}.rounded-50,.scrollToTop{border-radius:50%}.ml-2,.product-box-sorting label{margin-left:.5rem}.mr-2{margin-right:.5rem}.mt-2{margin-top:.5rem}.box-footer,.p-2{padding:.5rem}.all-news a,.all-news i,.news-letter .input-group button,.news-title a,h6{font-size:.9rem}h1,h2,h3,h4,h5,h6{font-weight:500;line-height:1.5;margin-top:0}.avatar{width:60px;margin:auto;overflow:hidden}.avatar .it-account{height:60px;width:60px;line-height:60px;font-size:45px;color:#9bbac1}.text-green{color:#008a0c}.btn-orange{background-color:#ff7c00;border-color:#ff7c00;color:#fff}.scrollToTop{color:#fff;box-shadow:0 1px 1px 0 rgba(0,0,0,.14),0 1px 1px -1px rgba(0,0,0,.14),0 1px 5px 0 rgba(0,0,0,.12);width:40px;height:40px;border:none;outline:0;background:rgba(224,30,37,.57);z-index:1;bottom:4rem;right:1rem;position:fixed;opacity:0;visibility:hidden}.top-page-target-anchor{position:absolute;top:-72px;left:0}.banner-container{box-sizing:content-box;padding:0}#prices .price .num-fa,.product-description p{font-size:110%}#breadcrumb{overflow-x:auto}#breadcrumb .breadcrumb{white-space:nowrap;overflow:auto;flex-wrap:initial;font-size:.8em;width:fit-content;margin:5px 0;padding:0 0 0 1rem;list-style:none;display:flex;border-radius:.25rem}.breadcrumb-item+.breadcrumb-item::before,.breadcrumb-item::before,.breadcrumb-item:last-child::after{display:none}.breadcrumb-item{line-height:26px;display:flex}#related-top-products .mdc-tab{margin-top:1rem;border:1px solid #cccc;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;margin-left:5px;margin-right:5px;width:44%;font-size:14px;padding:5px;line-height:33px}.product-price .btn-green{color:#23883d;border-color:#23883d;border-width:2px;font-weight:700}.breadcrumb-item::after{content:"";width:23px;height:26px;background:url('data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABcAAAAmCAYAAAAvDACoAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAyFpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDUuNS1jMDE0IDc5LjE1MTQ4MSwgMjAxMy8wMy8xMy0xMjowOToxNSAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvIiB4bWxuczp4bXBNTT0iaHR0cDovL25zLmFkb2JlLmNvbS94YXAvMS4wL21tLyIgeG1sbnM6c3RSZWY9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9zVHlwZS9SZXNvdXJjZVJlZiMiIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIENDIChXaW5kb3dzKSIgeG1wTU06SW5zdGFuY2VJRD0ieG1wLmlpZDpGNkZCMzE3RURDOEExMUVBQTg0M0M1MTU4RjhBNTAzRSIgeG1wTU06RG9jdW1lbnRJRD0ieG1wLmRpZDpGNkZCMzE3RkRDOEExMUVBQTg0M0M1MTU4RjhBNTAzRSI+IDx4bXBNTTpEZXJpdmVkRnJvbSBzdFJlZjppbnN0YW5jZUlEPSJ4bXAuaWlkOkY2RkIzMTdDREM4QTExRUFBODQzQzUxNThGOEE1MDNFIiBzdFJlZjpkb2N1bWVudElEPSJ4bXAuZGlkOkY2RkIzMTdEREM4QTExRUFBODQzQzUxNThGOEE1MDNFIi8+IDwvcmRmOkRlc2NyaXB0aW9uPiA8L3JkZjpSREY+IDwveDp4bXBtZXRhPiA8P3hwYWNrZXQgZW5kPSJyIj8+D/qgTgAAAkBJREFUeNrElz1PG0EQhm8vmwAHSYwNHBAwGIRcpKOxLBo613Qgp4ACyZKldOmR8j9SGv6E5YqKgP+DXdhCCBf+KLDPwxyalZbN3vk+MBnplXU6+ZnTvLuzswwADDcYY0aE8PrTC5Qb0YJ5PIP8zGOAmSYRkxIAjwFmmgQg/TIeEWxqEgjoixzHOTdcQ4WpAeAmlfITagY1h7IkzbrvOp3OITKfgsIF+AOBZwm2gPqM+kK/87VabQN59yDAE+Ay+COB5wmYQC2SEoVCITkaja6BYhJc1FQFf0UlUUuoZVKq3+//ASl4iJVhSjXnlFAYC81m89SyrLPXW8n7y1UDLSpFCmWj1lEbqM1qtXrkGghKeMFVA+fIsCSBv6HSqO1yubyPy+4BNKGD6wxcINNWCLyF2slkMlms8w14hApXDZwhAxNk2jqBd1F77Xb7EnyC+6wQkUSIy6rX6ye2bR/77g7Nl+vKYZN5O6hspVL5MR6PhzAhZLhqokXreYnKse2WolgsHgyHw0cIEDo4V2q9Ir46nU5/73a7txAwvOBqSTZdE1ut1hWECNOYYpg+Z+A/yuVyv3u93l0cuAodCzUajadSqfQTO18nEP29luKkZrVG/cTdnVncRBdR4G+2/U3dMKPU2kGNNHLy+fzFYDD4G7TmU2+5Uz8s1ONNtATRb1LUFlbJ6FU85n6Fgcc+oP/raDH1oSjyOMdCDP+hB1EW8mYRZISGqDcLUAd85dmIM/z7JTCUJJHvROBxo3j1/lmAAQCYUAmDPwxLQwAAAABJRU5ErkJggg==') left center no-repeat}.breadcrumb-item a{padding:0 .5rem;color:#212529}.breadcrumb-item .it{font-size:17px;line-height:26px;display:block}.sidebar-container .user p{margin:.5rem 0}.sidebar-container .user{padding-top:1rem}.btn-category{position:absolute;left:0;top:-1px;cursor:pointer}.btn-instagram-desktop,.btn-instagram-mobile,.btn-instagram-tablet{color:#fff;line-height:23px;font-size:.9rem;background:radial-gradient(circle at 10% 107%,#ffd680 0,#ffd680 5%,#fd5949 45%,#e71680 60%,#2e67d4 90%);background-image:radial-gradient(circle at 10% 107%,#ffd680 0,#ffd680 5%,#fd5949 45%,#e71680 60%,#2e67d4 90%);background-position-x:initial;background-position-y:initial;background-size:initial;background-repeat-x:initial;background-repeat-y:initial;background-attachment:initial;background-origin:initial;background-clip:initial;background-color:initial;border:none;margin:0 0 0 5px}.it-link{font-size:18px}.fa{display:inline-block;font:14px/1 FontAwesome;font-size:inherit;text-rendering:auto;-webkit-font-smoothing:antialiased}.close-btn{color:#212529;position:absolute;margin:8px;top:0;left:0}.sidebar,.sidebar-left{height:100%;position:fixed;z-index:10;top:0;overflow-x:hidden;transition:.3s;background:#eee}#product-comments,#user-menu,.product-price,.top-main,amp-selector[role=tablist].tabs-with-flex [role=tab][selected]{background:#fff}.sidebar .it,.sidebar-left .it{font-size:22px;float:right;color:#686868;margin-left:10px}.btn.login-register-desktop,.btn.login-register-mobile,.btn.login-register-tablet{position:relative;color:#585858;font-size:.9rem;text-align:left}.btn.login-register-desktop i,.btn.login-register-mobile i,.btn.login-register-tablet i{font-size:26px}#user-menu{position:absolute;border-radius:5px;top:100%;padding:.5rem 0;left:0;box-shadow:-2px 2px 10px 0 #717171;text-align:right}.btn.login-register-mobile i{top:0;right:2px;font-size:30px}#user-menu .dropdown-item{display:block;width:100%;padding:.25rem 1.5rem;clear:both;font-weight:400;font-size:.9rem;color:#212529;text-align:inherit;white-space:nowrap;background-color:transparent;border:0}.dropdown-divider{height:0;margin:.5rem 0;overflow:hidden;border-top:1px solid #e9ecef}.top-category button{padding:0 .75rem}#sidebar-left .dropdown-items{margin:0;padding-right:60px;background-color:#f7f7f7;color:#757575;font-size:.9rem;font-weight:400}#sidebar-left .dropdown-items li{height:30px}#sidebar-left header i,#sidebar-left ul li i{margin-right:.5em;float:right}#sidebar-left .nested-accordion h4{padding-left:3em}#sidebar-left .nested-accordion section ul li a{color:#555;padding-left:5em}#sidebar-left header{font-weight:400;background:0 0;border:none}.mobile-search-bar,.tablet-search-bar{border-top:1px solid #dcdcdc;margin-top:3px;padding-top:5px}.no-gutters{margin-left:auto;margin-right:0}.input-group-append{margin:0 -1px}.search-box input{border:1px solid #f1f1f1;background:#f1f1f1;display:inline-block;border-radius:0}.search-box .btn{background:#f1f1f1;border:1.5px solid #f1f1f1;border-radius:.25rem 0 0 .25rem;color:#000}.top-main{padding:5px 0}.product-non-count .btn .it{position:absolute;right:14px;font-size:1.5rem}.product-non-count .btn{font-size:1rem;border-width:2px;position:relative;padding-right:3rem}.product-detail .primary-attribute{flex-basis:0;flex-grow:1}.page-title{line-height:35px;font-size:1.2rem;font-weight:600}.product-detail{padding:8px}.product-title{color:#767676;display:block;font-weight:400;direction:rtl;font-size:90%}.product-detail .btn-primary{background-color:#ecf6ff;border-color:#ecf6ff;color:#1250a2}.product-detail .part-number{float:left;line-height:28px;color:#767676;font-size:.9rem;font-weight:400;display:block;width:100%;direction:ltr}.product-detail .primary-attribute-name{border-bottom:1px dashed #e6e6e6}.mb-5,.my-5{margin-bottom:3rem}.product-detail .product-min-price{font-size:85%}.mt-3{margin-top:1rem}.custom-price{color:#23883d;font-weight:600;font-size:140%}.banner-container amp-list{min-height:unset}.product-min-price .btn-outline-primary,.product-min-price .btn-outline-success{border-width:2px;font-size:1rem}.product-detail .btn-outline-primary,.product-price .btn-blue{color:#1a73e8;border-color:#1a73e8}.text-el{font-size:170%}.product-warning{position:relative;text-align:justify;padding:10px 50px 10px 20px}.product-price-store-name{font-size:115%}.dsc h2{font-size:135%;font-weight:600}.col,.col-1,.col-10,.col-11,.col-12,.col-2,.col-3,.col-4,.col-5,.col-6,.col-7,.col-8,.col-9,.col-auto,.col-lg,.col-lg-1,.col-lg-10,.col-lg-11,.col-lg-12,.col-lg-2,.col-lg-3,.col-lg-4,.col-lg-5,.col-lg-6,.col-lg-7,.col-lg-8,.col-lg-9,.col-lg-auto,.col-md,.col-md-1,.col-md-10,.col-md-11,.col-md-12,.col-md-2,.col-md-3,.col-md-4,.col-md-5,.col-md-6,.col-md-7,.col-md-8,.col-md-9,.col-md-auto,.col-sm,.col-sm-1,.col-sm-10,.col-sm-11,.col-sm-12,.col-sm-2,.col-sm-3,.col-sm-4,.col-sm-5,.col-sm-6,.col-sm-7,.col-sm-8,.col-sm-9,.col-sm-auto,.col-xl,.col-xl-1,.col-xl-10,.col-xl-11,.col-xl-12,.col-xl-2,.col-xl-3,.col-xl-4,.col-xl-5,.col-xl-6,.col-xl-7,.col-xl-8,.col-xl-9,.col-xl-auto{position:relative;width:100%}.report-modal-header a:hover{color:#1a73e9}#comment-modal .product-comments-fo{margin:2rem}@media (min-width:320px) and (max-width:767px){.hide-more .blur{height: 20%}#related-top-products .mdc-tab{font-size: 12px}.it-takhfif-time .text-danger,.it-takhfif-vc-container .text-sm{font-size:.6rem}#it-takhfif-carousel .it-takhfif-slide:first-child,.it-takhfif-row .it-takhfif-slide:first-child{margin-right:135px;margin-left:.25rem;width:60%}.it-takhfif-slide a.it-takhfif-store-name .it-takhfif-vc-container,.it-takhfif-store-name{font-size:.65rem}.it-takhfif-slide .it-takhfif-vc{font-size:.8rem;line-height:18px;padding:.25rem 0;width:100%;text-align:center;margin:auto}.it-takhfif-vc-container{height:50px}.it-takhfif-row .it-takhfif-slide{max-width:270px;width:270px}.it-takhfif-row{overflow-x:auto}.it-takhfif-slide .price-1{font-size:11px;margin-bottom:2px;line-height:24px}.it-takhfif-slide .price-2{font-size:12px}.it-takhfif-slide .it-takhfif-percent{font-size:.8rem}.it-takhfif-slide img{margin:.4rem -.4rem}#comment-modal .product-comments-fo{margin:.5rem}.show-more-button{padding:0 15px;height:30px;font-size:.9rem}.products-list .products-list-item{min-width:100%}div.col-tm-none{display:none}.product-warning{font-weight:400;font-size:90%;padding:8px 45px 8px 8px}.product-detail .primary-attribute{min-width:48%}.product-description .primary-attribute{min-width:90%}.product-box-sorting label{display:block;font-size:80%;font-weight:400}.product-price-city a,.product-price-guaranty,.product-prices{font-size:90%}.product-price .but-report,.product-price .but-suspend{position:absolute;bottom:0}.product-price .but-suspend{right:0}.product-price .it-warning{color:#d57c3f;font-size:190%}.product-price-store-name{flex:auto}.product-price .but-report{left:0;bottom:0}.dsc{font-size:100%}}.product-price{position:relative;padding-top:.5rem;padding-bottom:.5rem;border-bottom:1px solid #ccc}.pb-0{padding-bottom:0}.text-primary-1{color:#0058a9}.it-warning-yellow{background-image:url("data:image/svg+xml,%3C%3Fxml version='1.0' encoding='utf-8'%3F%3E%3C!-- Generator: Adobe Illustrator 25.2.1, SVG Export Plug-In . SVG Version: 6.00 Build 0) --%3E%3Csvg version='1.1' baseProfile='tiny' id='Layer_1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' x='0px' y='0px' viewBox='0 0 512 512' overflow='visible' xml:space='preserve'%3E%3Cpath fill='%23FEDB41' d='M492.6,369.8L299.9,51.7c-10.3-17.5-28.7-27.8-49-27.8c-20.4,0-38.7,10.3-49.3,28.1L19.4,369.8 c-10.6,17.8-10.9,39.3-0.6,57.6c10.3,18.1,29,29,49.9,29h374.5c20.9,0,39.6-10.9,49.9-29C503.5,409.1,503.2,387.5,492.6,369.8z'/%3E%3Cpath fill='%23FFCC33' d='M493.2,427.4c-10.3,18.1-29,29-49.9,29H250.9V23.9c20.4,0,38.7,10.3,49,27.8l192.7,318.1 C503.2,387.5,503.5,409.1,493.2,427.4z'/%3E%3Cg%3E%3Cpath fill='%230D70B2' d='M279.5,140.9v114.7c0,15.8-12.9,28.7-28.7,28.7s-28.7-12.9-28.7-28.7V140.9c0-15.8,12.9-28.7,28.7-28.7 S279.5,125.1,279.5,140.9z'/%3E%3Cpath fill='%230D70B2' d='M279.5,370.3c0,15.8-12.9,28.7-28.7,28.7s-28.7-12.9-28.7-28.7c0-15.8,12.9-28.7,28.7-28.7 S279.5,354.6,279.5,370.3z'/%3E%3C/g%3E%3Cg%3E%3Cpath fill='%230059AA' d='M279.5,370.3c0,15.8-12.9,28.7-28.7,28.7v-57.4C266.6,341.7,279.5,354.6,279.5,370.3z'/%3E%3Cpath fill='%230059AA' d='M279.5,140.9v114.7c0,15.8-12.9,28.7-28.7,28.7V112.2C266.6,112.2,279.5,125.1,279.5,140.9z'/%3E%3C/g%3E%3C/svg%3E");width:30px;height:30px;display:block}.pagin-goto,.pagin-nav,.pagin-nav nav,.pagination{height:100%}.product-warning .it{font-size:33px;position:absolute;top:11px;right:8px}.btn-outline-primary{border-color:#bababa;background-color:#fff;color:#666}#p-pagination div[role=list]{min-height:unset;display:flex;flex-wrap:wrap;max-height:40px;background:#fff;height:40px;text-align:center;margin:0;padding:0;list-style:none;place-content:center}#p-pagination{min-height:40px}.product-prices-header{background:#eff6ff}.category-prices-list div,.category-prices-list i{font-size:.8rem}@media (min-width:992px) and (max-width:1499px){#tab-products .col,.products-list .products-list-item{min-width:25%}}@media (min-width:768px) and (max-width:991px){#tab-products .col,.products-list .products-list-item{min-width:33.33%}}@media (min-width:575px) and (max-width:767px){#tab-products .col,.products-list .products-list-item{min-width:50%}}@media (min-width:1500px){#tab-products .col,.products-list .products-list-item{min-width:20%}}#tab-products .col .title{font-weight:500;height:46px;overflow:hidden;font-size:.9rem;width:80%;margin:auto}#tab-products .col{flex-basis:0;flex-grow:1;max-width:100%;border-left:1px solid #dee2e6;border-bottom:1px solid #dee2e6}@media (min-width:576px){.form-inline .form-control{display:inline-block;vertical-align:middle}}.pagin-goto{padding:4px 0 4px 5px;width:max-content;float:left;display:flex;align-items:center}.pagin-goto .btn{line-height:1.6;padding:1px 5px;height:auto;font-size:.9rem;cursor:pointer}.category-brands-list .btn:hover,.pagin-goto .btn:hover{background:#4e555b;color:#fff}.pagin-goto input{width:50px;margin-right:5px;border-radius:.25rem;border:1px solid #bbb;text-align:center;padding:1px 5px;height:auto}.float-left,.related-products-main .it-circle{float:left}.category-brands-list .btn{width:95%;border-radius:.2rem;border:1px solid #000}amp-list{position:relative;min-height:100px}.see-more-button-div{width:100%;background:#eee;position:absolute;bottom:0;text-align:center;padding-bottom:.5rem}.btn-comments-more:before,.btn-more:before,.show-more-button:before{content:'';position:absolute;width:20px;height:20px;background:url({{asset("images/border-scooped-right.png")}});top:0;right:-20px}.btn-more:after,.show-more-button:after{content:'';position:absolute;width:20px;height:20px;background:url({{asset('images/border-scooped-left.png')}});top:0;left:-20px}.form-group-search .it-cancel{position:absolute;left:30px;top:0;font-size:1.2rem;padding:4px}.form-group-search button{position:absolute;left:0;top:0;border:none;background:0 0}.form-group-search .it-search{position:absolute;left:0;top:0;font-size:1.2rem;padding:4px 4px 4px 6px}.btn-danger{color:#fff;background-color:#a52834;border-color:#a52834}.product-box-title{margin-bottom:1.3rem;position:relative;padding-right:35px;font-weight:600;font-size:120%;display:block}#product-comments .product-box-title span,.product-box-title span{display:block;font-size:1rem;font-weight:400;padding:.7rem 0 0;line-height:25px}.product-price .btn-outline-primary{font-weight:700;width:135px;border-width:2px}.product-price .it-remove_circle_outline{color:#ff1a1a;font-size:190%}.product-price .it-pencil{font-size:190%}.product-price .it-warning{color:#d57c3f;font-size:190%}.product-price{line-height:30px;font-size:90%}.text-lg{font-size:130%}.shadow-sm{box-shadow:0 .125rem .25rem rgb(0 0 0 / 8%)}.product-box-title .it{font-size:1.5rem;position:absolute;right:0;top:-3px;margin:0;font-weight:500}.p-4{padding:1.5rem}.product-price-city{width:130px}.dsc a{color:#005e88;font-weight:700}.dsc{font-size:.9rem;line-height:2;text-align:justify}#product-comments .product-box-title{font-weight:400;padding-left:0}.text-sm{font-size:74%}.product-comments-fo textarea.form-control{height:180px}.tab-products .nav-tabs,fieldset{border:none}.tab-products .my-collapse{height:583px}picture img{width:164px;aspect-ratio:auto 164/150;height:150px}.nav-tabs .nav-item a.active,.tab-products .nav-link.active{color:#212529}.tab-products .nav-link{color:#6f6f6f;background-color:transparent;border:none;padding:0}.nav-item a .box-title{margin-bottom:.5rem;font-weight:500}.btn-comments-more,.btn-more{border-radius:0 0 20px 20px;position:relative;margin-top:1px;color:#00b1ff;font-weight:700}#news .box-title,#related-articles .box-title{border-bottom:1px solid #f2f2f2}#related-articles .box-body{overflow:hidden}.social-buttons{display:block;text-align:center}.social-buttons>div{margin:0 2%;display:inline-block}#news .box-footer,#related-articles .box-footer{border-top:1px solid #f2f2f2}.tab-products .my-collapse,.tab-products .my-expand{overflow:hidden;transition:height .55s;padding-bottom:20px}#related-articles .box-title i{font-size:1.1rem;font-weight:400}.report-modal-container{display:flex;position:fixed;z-index:1060;top:0;right:0;bottom:0;left:0;flex-direction:row;align-items:center;justify-content:center;padding:.625em;overflow-x:hidden;transition:background-color .1s;background-color:transparent;-webkit-overflow-scrolling:touch}.report-modal-container.report-modal-shown{background-color:rgba(0,0,0,.4)}.report-modal-container.report-modal-center{align-items:center}.report-modal-header{display:flex;flex-direction:column;align-items:center}.justify-content-between,.report-modal-footer{justify-content:space-between}.report-modal-title{position:relative;max-width:100%;margin:0 0 .4em;padding:0;color:#595959;font-size:1.875em;font-weight:600;text-align:center;text-transform:none;word-wrap:break-word}.report-modal-modal .report-modal-title{font-size:20px}.report-modal-show{-webkit-animation:.3s swal2-show;animation:.3s swal2-show}.report-modal-footer{margin:1.25em 0 0;padding:1em 0 0;border-top:1px solid #eee;color:#545454;font-size:1em}.report-modal-popup{display:none;position:relative;box-sizing:border-box;flex-direction:column;justify-content:center;width:100%;margin:auto;padding:1.25em;border:none;border-radius:.3125em;background:#fff;font-family:inherit;font-size:1rem}.report-modal-file,.report-modal-input,.report-modal-textarea{box-sizing:border-box;width:100%;transition:border-color .3s,box-shadow .3s;border:1px solid #d9d9d9;border-radius:.1875em;background:inherit;box-shadow:inset 0 1px 1px rgb(0 0 0 / 6%);color:inherit;font-size:1.125em}.report-modal-textarea{height:6.75em;padding:.75em;margin:1em auto}.report-modal-content{z-index:1;justify-content:center;margin:0;padding:0;color:#545454;font-size:1.125em;font-weight:400;line-height:normal;text-align:center;word-wrap:break-word}#news .news-thumb,#related-articles .news-thumb{float:right;width:96px;height:54px;overflow:hidden;box-shadow:0 0 .25rem rgb(0 0 0 / 20%);border:4px solid #fff}#related-articles .news-title,.news-item .news-title{margin-right:105px;font-weight:500;height:46px;overflow:hidden}#news .news-more,#related-articles .news-more{position:absolute;bottom:8px;font-size:75%;left:5%}.news-item img{border-style:none;width:88px;aspect-ratio:auto 88/46;height:46px}.text-primary{color:#00b1ff}#header .btn-create-store{position:absolute;left:5px;top:-1px;cursor:pointer}.news-letter{background:#4b4b4b}.input-group{position:relative;display:flex;flex-wrap:wrap;align-items:stretch;width:100%}.input-group>.input-group-append>.btn,.input-group>.input-group-append>.input-group-text,.input-group>.input-group-prepend:first-child>.btn:not(:first-child),.input-group>.input-group-prepend:first-child>.input-group-text:not(:first-child),.input-group>.input-group-prepend:not(:first-child)>.btn,.input-group>.input-group-prepend:not(:first-child)>.input-group-text{border-radius:.25rem 0 0 .25rem}.footer-parts{background:#5b5b5b;padding:3% 2%}.bg-light,.social-buttons a{background-color:#f8f9fa}.product-images-detail-chart{padding:5% 2%}.footer-logo img{aspect-ratio:183/87}.footer-logo picture img{width:164px;height:87px}.footer-parts ul{margin:0;list-style:none;padding:0;line-height:2.5}.footer-parts ul li a{font-size:.9rem;font-weight:400;color:#fff}.social-buttons a{display:inline-block;border-radius:5px;width:40px;height:40px;color:#6c757d}.social-buttons i{display:block;font-size:200%;line-height:1}.copyright{background:0 0/initial padding-box initial #9c9c9c;background-image:initial;background-position-x:initial;background-position-y:initial;background-repeat-x:initial;background-repeat-y:initial;background-attachment:initial;background-origin:initial;color:#000;padding:5px 0}.bg-white,.show-more-button{background-color:#fff}.btn-instagram-mobile i,.btn-instagram-tablet i{font-size:26px;width:26px}.input-group>.custom-file,.input-group>.custom-select,.input-group>.form-control{position:relative;flex:1 1 auto;width:1%;min-width:0;margin-bottom:0}.psp{padding:10px}.psp-pr{width:33.33%;display:flex;padding:5px}#similar-products div[role=list]{overflow-x:auto;display:flex}.psp-co{display:flex;align-items:center;color:#888;width:100%;line-height:30px}.psp-pc{width:100%;color:green}.psp-na{font-weight:500;width:100%}@media (min-width:320px) and (max-width:575px){.product-comments-fo{padding:8px}.col-tm-12{-ms-flex:0 0 100%;flex:0 0 100%;max-width:100%}.tab-products .my-collapse[data-v-4760fd3d]{height:583px}.social-buttons{display:flex;justify-content:space-between;margin:5% 0}.psp-co i,.psp-pr{font-size:.9rem}.psp-pr{min-width:85%;border:1px solid #eee;border-radius:5px;margin-left:10px;height:max-content}.footer-parts{padding:5%}.container{max-width:360px;margin:0}.product-attributes .g-label{background:#eee;border-radius:4px;font-weight:700;width:100%;padding-right:1rem}.product-attributes .c-label .it-dot{display:none}.product-attributes .c-value{border-bottom:1px solid #f4f4f4}.tab-products .col{min-width:200px}.product-buttons .btn .it{display:block;font-size:1.2rem}.product-buttons .btn{font-size:.75rem;font-weight:500;color:#111}}.container{max-width:980px;margin:auto}.psp-de{display:flex;flex-wrap:wrap;align-items:center;margin-right:8px}.psp-co .it{margin-left:5px}.input-group:not(.has-validation)>.custom-file:not(:last-child) .custom-file-label,.input-group:not(.has-validation)>.custom-file:not(:last-child) .custom-file-label:after,.input-group:not(.has-validation)>.custom-select:not(:last-child),.input-group:not(.has-validation)>.form-control:not(:last-child){border-top-right-radius:0;border-bottom-right-radius:0}.user-menu-div{padding:3% 5%}.psp-ti{padding:10px;border-bottom:1px solid #eee;font-size:16px;margin-bottom:.5rem}.show-more-button{border:none;display:inline-block;padding:.375rem .75rem;box-sizing:border-box;height:40px;font-weight:700;position:relative;border-radius:0 0 20px 20px}.old-prices-title .it,.show-more-button i{font-size:inherit}.btn-comments-more:after{content:'';position:absolute;width:20px;height:20px;background:url({{asset('images/border-scooped-left.png')}});top:0;left:-20px}.product-description .primary-attribute{display:flex;border:1px solid #989898;flex-basis:0;flex-grow:1;margin:4px;font-size:.9rem;line-height:1.6rem;border-radius:32px;padding:8px;color:#565656;max-width:25%}.product-description .primary-attribute>div{flex-grow:1}.product-description .primary-attribute-icon{width:4.5rem;flex-grow:initial;margin-top:4px}.product-description .primary-attribute .it{font-size:2.5rem;width:2.5rem;height:2.5rem;line-height:normal}.old-prices-title .it-circle:before,.old-prices-title.collapsed .it-circle:before{content:"\e9ab";color:#555}#prices .alert{background-color:#dae6f6;color:#003d7c;margin:0;border-radius:0;border:0;text-align:justify}#topMenuSideBar .btn-close,#topMenuSideBar .close-btn{position:absolute;margin:8px;top:0;right:0}.pr-2{padding-right:.5rem}.pt-2{padding-top:.5rem}.pb-2{padding-bottom:.5rem}.pl-2{padding-left:.5rem}.old-prices-title.collapsed{background:#fff;margin-bottom:-2px}.old-prices-title{cursor:pointer;justify-content:space-between;padding:20px 0;background:#fff;margin-bottom:-2px;border:unset}@media (min-width:768px){.col-md-4{flex:0 0 33.33333333%;max-width:33.33333333%}.col-md-2,.col-md-3{flex:0 0 16.66666667%;max-width:16.66666667%}.col-md-7{flex:0 0 58.33333333%;max-width:58.33333333%}.col-el-8{flex:0 0 66.666667%;max-width:66.666667%}.col-md-10{flex:0 0 83.33333333%;max-width:83.33333333%}.col-md-12{flex:0 0 100%;max-width:100%}}.product-attributes .c-label{font-weight:600;color:#333;font-size:.85rem}.product-attributes .c-label .it{font-size:.4rem;color:#bbb}.product-attributes .c-value{color:#727272;font-size:.9rem}.col-12{flex:0 0 100%;max-width:100%}.product-attributes{line-height:2.5rem}.header-logo-tablet-1 img{aspect-ratio:17/8;width:102px;aspect-ratio:auto 102/48;height:48px}#topMenuSideBar a{display:block;color:#000;padding:13px;font-size:100%;font-weight:500}#topMenuSideBar{width:100%;right:0;line-height:30px}#topMenuSideBar ul{list-style-type:none;padding:0;margin:0}#topMenuSideBar .devider{border-top:1px solid #fff}.tab-products .col{border-left:1px solid #dee2e6;border-bottom:1px solid #dee2e6;padding:.5rem;width:100%;font-size:.9rem;min-width:260px}.tab-products .col .title{font-weight:500;overflow:hidden}.old-prices-title .it-circle:before,.related-products-main .it-circle:before{content:"\e9aa";font-size:1.6rem}#topMenuSideBar .btn-close{cursor:pointer}.tab-products .nav-item a{background-color:transparent;border:none;padding:0}.product-faq{border:1px solid #f1f1f1}#faq-h h4 .btn .it-circle:before,.btn .it-circle:before,.product-faq .btn.collapsed .it-circle:before{content:"\e9ab";color:#bbb}.product-faq .btn{padding:.5rem;font-size:.9rem;font-weight:400;position:relative}amp-selector[role=tablist].tabs-with-selector [role=tab]{width:100%;text-align:center;padding:var(--space-1)}amp-selector.tabpanels [role=tabpanel]{display:none;padding:var(--space-4)}amp-selector.tabpanels [role=tabpanel][selected]{outline:0;display:block}:root{--color-primary:#005AF0;--space-1:.5rem;--space-4:2rem}amp-selector[role=tablist].tabs-with-flex [role=tabpanel]{display:none;width:100%;order:1}.old-prices[expanded] .old-prices-title .it-circle:before{content:"\e9aa";font-size:1.6rem;color:#2c73e8}.old-prices-title span{font-size:1rem;font-weight:700;padding:0 1rem;direction:rtl;display:inline-block;line-break:auto}.old-prices-title .it-circle{position:absolute;left:0;top:10px}.old-prices[expanded] .old-prices-title{background:#eff6ff;margin-bottom:-2px}.old-prices[expanded] #faq-h .btn,.product-faq[expanded] #faq-h .btn{color:#1a73e8}.product-comments-pc{background:#fff;overflow:unset}.product-faq[expanded] #faq-h .btn .it-circle:before{content:"\e9aa";color:#1a73e8}.list-overflow[overflow]{position:absolute;bottom:0;left:0;right:0}.comment-more-button{position:absolute;bottom:0;margin:auto}.ps-bl,.ps-gr{margin-left:10px}.comment-more{position:relative;display:block;text-align:center}.activeTabColor{color:#6f6f6f}.btn-group-lg>.btn,.btn-lg{padding:.5rem 1rem;font-size:1.125rem;line-height:1.5;border-radius:.3rem}.related-products-main{background:#fff;border-bottom:1px solid #ccc}.related-products-main .collapse .collapse-answer-div{padding:0 1.5rem 1rem 1rem}amp-selector[role=tablist].tabs-with-flex [role=tab]{flex-grow:1;text-align:center;padding:var(--space-1);outline:0;padding:10px 0;border-radius:15px;margin-bottom:15px}#product-faqs{height:unset}.product-faqs #faq-h{cursor:pointer;background-color:#fff;border:1px solid #fff;padding:0}.product-faq .collapse .collapse-answer-div{padding:0 1.5rem 1rem 1rem;font-size:.9rem}.product-faq .it-circle{position:absolute;left:2%;top:10%;font-size:1.2rem}.product-buttons{position:fixed;bottom:0;left:0;right:0;z-index:1;padding:0}.product-buttons .row>div{padding:.5rem;font-weight:700;color:#6c757d}.product-detail .primary-attribute{border:1px solid #f1f1f1;flex-basis:0;flex-grow:1;max-width:100%;margin:4px;padding:4px 8px;font-size:.9rem}#bottom-buttons span.badge{color:#fff;font-size:.7em;min-width:1.5em;display:block;position:absolute;top:3px;right:50%;margin-right:1em;min-height:1em;line-height:1.1em}.badge{border-radius:50%;padding:2px}.nav-tabs .row{margin:0;justify-content:space-around}.product-detail .btn-outline-success{color:#38c172;border-color:#38c172}.ps-nu,.ps-st .star{color:#757575}.product-images .product-images-thumb{float:none;width:100%;text-align:right;padding:0 8px;height:initial;overflow:hidden;margin-left:8px}.pc-re .btn,.ps-bl,.ps-nu{text-align:center}#description img{max-width:100%;width:700px;aspect-ratio:auto 700/250;height:auto}.psp-bo{display:flex;overflow-x:auto}#bottom-buttons i{display:block;font-size:1.3em;line-height:1}.ps-gr{flex:auto;border-left:1px solid #f3f3f3;padding-left:10px}.pc-ch-co,.pc-co,.product-score-ps{padding:.5rem;display:flex}.ps-bl{width:15px;font-size:.9rem}.pc-li .btn,.pc-re .btn,.ps-bc{display:flex;align-items:center}.ps-sc{font-size:40px}.h6,.ps-co{font-size:.9rem}.ps-st .star{margin:0 1px;font-size:inherit}.product-comments-fo{line-height:20px;position:relative;border:1px solid #f3f3f3;background:#fff}.product-comments-fo .form-control{background:#f8f8f8;border:1px solid #f8f8f8;padding:12px;height:auto}.star{width:16px;color:#ffc107}.ps-co{display:flex;justify-content:center;margin-left:7px}.pc-fo-sc-la,.pc-ma,.ps-ba{flex:auto}.ps-col-5{background:#16b73f}.ps-col-4{background:#aed787}.ps-col-3{background:#ffd834}.ps-col-2{background:#ffb234}.ps-col-1{background:#ce1d24}.ps-col{height:10px;border-radius:5px}.product-score-ps{border:1px solid #f3f3f3;border-radius:10px;margin:0 .5rem}.pc-na,.pc-st{margin-left:8px}.pc-st .star.star-h,.ps-st .star.star-h{color:#d1d1d1}.ps-st .star-c{left:0}.star-c{right:0;position:absolute;overflow:hidden}.star-h{position:relative;color:#ccc}.pc-co{border:1px solid #f3f3f3}#product-comments-main{width:50%}.pc-ch-co{background:#0000000d;width:100%}.pc-av .it{font-size:49px;color:#e8e8e8;line-height:36px}.pc-li .btn,.pc-st .star{color:#757575}.pc-av{width:64px;min-width:64px}.pc-he{display:flex;line-height:49px}.o-flow-auto{overflow:auto}.h6{font-weight:500;padding:0 .5rem}.pc-te{word-wrap:break-word;hyphens:auto;font-size:14px;line-height:24px;color:#555;word-break:break-word;padding-top:.5rem}.pc-na{font-size:.9rem}.pc-st .star{margin:0 2px;font-size:10px;display:initial}.pc-da{color:#aaa;flex:auto}.pc-li,.pc-re{display:flex;align-items:center;float:left}.pc-li span,.pc-re span{font-weight:500;font-size:11px;color:#6c757d;margin:5px 0 0 5px}.pc-re .btn{color:#1a73e8}@media (min-width:320px) and (max-width:575px){#description .primary-attributes{display:block}#product-comments-main{width:100%}.pc-co .pc-av{width:40px;min-width:40px}.pc-co .pc-av .it{font-size:35px}.pc-ma .pc-he{flex-wrap:wrap;justify-content:end;line-height:35px}.pc-te{margin-right:-40px;text-align:justify}.pc-he .pc-re{margin:0}.pc-re .btn span{display:none}.guaranties-list .guaranties-list-item .guaranty-name,.products-list .products-list-item .product-name{min-height:max-content}.pc-ma .product-comments-fo,.product-comments-ch{margin:20px -40px 0 0}}.pc-av div{width:36px;height:36px;background-size:contain;background-repeat:no-repeat;background-color:#fff;border-radius:50%;background-position:center;box-shadow:0 1px 2px #8d8d8d}.pc-fo-sc .pc-fo-sc-st .star{width:23px;height:20px;font-size:20px}.pc-fo-sc .st-col-0{color:#727272}.pc-fo-sc .st-col-5{color:#0c812a}.pc-fo-sc .st-col-4{color:#66b31d}.pc-fo-sc .st-col-3{color:#e9bc00}.pc-fo-sc .st-col-2{color:#ff9e00}.pc-fo-sc .st-col-1{color:#ce1d24}.lightbox{background:rgba(0,0,0,.8);width:100%;height:100%;position:absolute;display:flex;align-items:center;justify-content:center}
    </style>

    <style amp-boilerplate>
        body {
            -webkit-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
            -moz-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
            -ms-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
            animation: -amp-start 8s steps(1, end) 0s 1 normal both;
        }
        @-webkit-keyframes -amp-start {
            from {
                visibility: hidden;
            }
            to {
                visibility: visible;
            }
        }
        @-moz-keyframes -amp-start {
            from {
                visibility: hidden;
            }
            to {
                visibility: visible;
            }
        }
        @-ms-keyframes -amp-start {
            from {
                visibility: hidden;
            }
            to {
                visibility: visible;
            }
        }
        @-o-keyframes -amp-start {
            from {
                visibility: hidden;
            }
            to {
                visibility: visible;
            }
        }
        @keyframes -amp-start {
            from {
                visibility: hidden;
            }
            to {
                visibility: visible;
            }
        }
    </style>

    <noscript>
        <style amp-boilerplate>
            body {
                -webkit-animation: none;
                -moz-animation: none;
                -ms-animation: none;
                animation: none
            }
        </style>
    </noscript>

    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <script async custom-element="amp-carousel" src="https://cdn.ampproject.org/v0/amp-carousel-0.2.js"></script>
    <script async custom-element="amp-font" src="https://cdn.ampproject.org/v0/amp-font-0.1.js"></script>
    <script async custom-element="amp-bind" src="https://cdn.ampproject.org/v0/amp-bind-0.1.js"></script>
    <script async custom-element="amp-form" src="https://cdn.ampproject.org/v0/amp-form-0.1.js"></script>
    <script async custom-template="amp-mustache" src="https://cdn.ampproject.org/v0/amp-mustache-0.2.js"></script>
    <script async custom-element="amp-sidebar" src="https://cdn.ampproject.org/v0/amp-sidebar-0.1.js"></script>
    <script async custom-element="amp-accordion" src="https://cdn.ampproject.org/v0/amp-accordion-0.1.js"></script>
    <script async custom-element="amp-video" src="https://cdn.ampproject.org/v0/amp-video-0.1.js"></script>
    {{--
    <script async custom-element="amp-social-share" src="https://cdn.ampproject.org/v0/amp-social-share-0.1.js"></script>
    --}}
    <script async custom-element="amp-selector" src="https://cdn.ampproject.org/v0/amp-selector-0.1.js"></script>
    <script async custom-element="amp-position-observer" src="https://cdn.ampproject.org/v0/amp-position-observer-0.1.js"></script>
    <script async custom-element="amp-animation" src="https://cdn.ampproject.org/v0/amp-animation-0.1.js"></script>
    <script async custom-element="amp-list" src="https://cdn.ampproject.org/v0/amp-list-0.1.js"></script>
    <script async custom-element="amp-analytics" src="https://cdn.ampproject.org/v0/amp-analytics-0.1.js"></script>
    <script async custom-element="amp-lightbox" src = "https://cdn.ampproject.org/v0/amp-lightbox-0.1.js"></script>
    <script async custom-element="amp-iframe" src="https://cdn.ampproject.org/v0/amp-iframe-0.1.js"></script>
{{--    <script async custom-element="amp-script" src="https://cdn.ampproject.org/v0/amp-script-0.1.js"></script>--}}
{{--    <meta name="amp-script-src" />--}}


</head>
<body class="rtl">
@if (!isset($hasPos1))
    @php
        for ($i = 1; $i <= 31; $i++) {
            $varname =  'hasPos' . $i;
            ${$varname} = false;
        }

        if (isset($modules)) {
            $i = 0;
            foreach ($modules as $poslabel => $posvalue) {
                $i++;
                $varname =  'hasPos' . $i;
                ${$varname} = $posvalue->count() > 0;
            }
        }
    @endphp
@endif
<div class="{{ isset($page) ? $page->css_class : '' }}">


    <header id="header">
        <div class="header">
            <button class="btn btn-menu" on="tap:sidebar.toggle">
                <i class="it it-menu"></i>
            </button>

            <a href="{{ url('/') }}" class="logo">
                <amp-img src="{{ asset('images/itbazar-logo/itbazar.com-logo-black-79x37.png') }}"
                         width="79"
                         height="37"
                         alt="آی تی بازار"></amp-img>
            </a>

            <button class="btn btn-search" on="tap:AMP.setState({ hideSearchForm: false })" style="left: {{!\Illuminate\Support\Facades\Auth::check() ? '30px' : '0'}}">
                <i class="it it-search"></i>
            </button>
            @if (!\Illuminate\Support\Facades\Auth::check())
                <a href="{{ route('site.seller.create') }}" class="btn-create-store">
                    <i class="it it-store"></i>
                </a>
            @endif
        </div>
    </header>

    <div class="top-page-target">
        <a class="top-page-target-anchor" id="topPage"></a>
        <amp-position-observer on="enter:hideAnim.start; exit:showAnim.start" layout="nodisplay"></amp-position-observer>
    </div>
    <main>
        @yield('content')
    </main>
    <footer class="pr-0 pl-0 container">
        {{-- news-letter
        <div class="news-letter p-3">
            <div class="container">
                <div class="col-xx-8 col-el-8 col-xl-8 col-lg-8 col-md-6 col-sm-12 col-tm-12 col-12">
                    <div class="col-xx-3 col-el-3 col-xl-3 col-lg-3 col-md-12 col-sm-12 col-tm-12 col-12">
                        <div class="font-weight-bold" style="line-height: 37px">ثبت نام در خبرنامه</div>
                    </div>
                </div>
                <div class="col-xx-4 col-el-4 col-xl-4 col-lg-4 col-md-6 col-sm-12 col-tm-12 col-12">
                    <div>
                        <form method="post" action-xhr="{{route('site.news-letters.store')}}" target="_top">
                            <div class="input-group">
                                @csrf
                                <input name="email" type="email" {{($user && $user->email) ? 'readonly' : '' }} value="{{$user ? $user->email : ''}}" class="form-control" placeholder="آدرس ایمیل خود را وارد کنید"/>
                                <div class="input-group-append">
                                    <button  class="btn btn-danger">عضویت</button>
                                </div>
                            </div>
                            <div submit-error class="alert alert-danger">
                                <template type="amp-mustache">
                                    @lang('Error!') @{{errors.email}}
                                </template>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>--}}

        <div class="footer-parts">
            <div class="container">
                <div class="row">
                    <div class="col-xx-2 col-el-2 col-xl-3 col-lg-3 col-md-4 col-sm-6 col-tm-12 col-12">
                        <div class="row footer-logo">
                            <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12 text-center mb-4">
                                <div class="footer-logo">
                                    <a href="{{ route('site.index') }}">
{{--                                        <picture>--}}
{{--                                            <source type="image/webp"--}}
{{--                                                    srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-white-183x87.webp') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-white-183x87-2x.webp') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-white-183x87-1-5x.webp') }} 1.5x">--}}
{{--                                            <source type="image/png"--}}
{{--                                                    srcset="{{ asset('images/itbazar-logo/itbazar.com-logo-white-183x87.png') }}, {{ asset('images/itbazar-logo/itbazar.com-logo-white-183x87-2x.png') }} 2x, {{ asset('images/itbazar-logo/itbazar.com-logo-white-183x87-1-5x.png') }} 1.5x">--}}
                                        <amp-img src="{{ asset('images/itbazar-logo/itbazar.com-logo-white-183x87.png') }}"
                                                 width="183"
                                                 height="87"
                                                 title="آی تی بازار"
                                                 alt="آی تی بازار"
                                        >
                                        </amp-img>
{{--                                        </picture>--}}
                                    </a>
                                </div>
                            </div>
                            <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12 text-sm mb-4 text-justify pr-0 pl-0 num-fa">
                                در حال حاضر itbazar تنها سایت 100% تخصصی در زمینه IT به زبان فارسی میباشد که از سال
                                <span class="num-fa">89</span>
                                تا کنون به ارائه خدمات در خصوص
                                معرفی منابع اصلی فروش محصولات آی تی و
                                <a href="https://www.itbazar.com/_20.aspx">...</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xx-2 col-el-2 col-xl-2 col-lg-2 col-md-4 col-sm-6 col-tm-12 col-12">
                        {{--<h3>دسترسی سریع</h3>--}}
                        <ul>
                            <li><a href="https://www.itbazar.com/_20.aspx">درباره آی تی بازار</a></li>
                            <li><a href="{{ route('site.contact1') }}">تماس با آی تی بازار</a></li>
                            <li><a href="https://www.itbazar.com/mag/">مقالات فناوری</a></li>
                            <li><a href="https://www.itbazar.com/_30.aspx">اطلاعیه ها</a></li>
                            <li><a href="https://www.itbazar.com/_48.aspx">قوانین و مقررات</a></li>
                        </ul>
                    </div>
                    <div class="col-xx-4 col-el-4 col-xl-5 col-lg-5 col-md-12 col-sm-12 col-tm-12 col-12">
                        <div class="row">
                            <div class="col-xx-none col-el-none col-xl-none col-lg-none col-md-12 col-sm-12 col-tm-12 col-12">
                                <hr/>
                            </div>
                            <div class="col-xx-12 col-el-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 col-tm-12 col-12 text-sm">
                                <div>ما را در شبکه های مجازی دنبال کنید</div>
                                <div class="social-buttons text-center mt-3">
                                    <div>
                                        <a href="https://t.me/itbazar_ir" rel="nofollow noopener" target="_blank"
                                           class="shadow-sm bg-light text-secondary p-2">
                                            <i class="it it-telegram"></i>
                                        </a>
                                    </div>
                                    <div>
                                        <a href="https://www.instagram.com/itbazar_com/" rel="nofollow noopener" target="_blank"
                                           class="shadow-sm bg-light text-secondary p-2">
                                            <i class="it it-instagram"></i>
                                        </a>
                                    </div>
                                    <div>
                                        <a href="https://ir.linkedin.com/in/itbazar" rel="nofollow noopener" target="_blank"
                                           class="shadow-sm bg-light text-secondary p-2">
                                            <i class="it it-linkedin"></i>
                                        </a>
                                    </div>
                                    <div class="text-left">
                                        <a href="https://www.aparat.com/itbazar" rel="nofollow noopener" target="_blank"
                                           class="shadow-sm bg-light text-secondary p-2">
                                            <i class="it it-aparat"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="copyright text-center text-sm">
            <div class="container">
                تمامی حقوق سايت آی تی بازار، نزد موسسه سروش ارتباطات سورنا محفوظ است. کپی برداری به هر نحو از محتوای سايت پيگرد قانونی دارد.
                /
                طراحی سایت توسط تیم توسعه آی تی بازار
                <div class="en" dir="ltr">Copyright © 2005-{{ now()->format('Y') }}</div>
            </div>
        </div>
    </footer>


    <div id="search-box" hidden [hidden]="hideSearchForm">
        <div on="tap:AMP.setState({ hideSearchForm: true })" class="wrapper" role="none" tabindex="5"></div>
        <form method="get" action="{{ route('site.search') }}" target="_top">
            <input type="text" name="search" class="form-control shadow" placeholder="@lang('Type name of product')"/>
        </form>
    </div>

    <button id="scrollToTopButton" on="tap:topPage.scrollTo(duration=200)" class="scrollToTop">
        <i class="it it-top"></i>
    </button>

    <amp-animation id="showAnim" layout="nodisplay">
        <script type="application/json">
    {
      "duration": "200ms",
      "fill": "both",
      "iterations": "1",
      "direction": "alternate",
      "animations": [{
        "selector": "#scrollToTopButton",
        "keyframes": [{
          "opacity": "1",
          "visibility": "visible"
        }]
      }]
    }




        </script>
    </amp-animation>

    <amp-animation id="hideAnim" layout="nodisplay">
        <script type="application/json">
    {
      "duration": "200ms",
      "fill": "both",
      "iterations": "1",
      "direction": "alternate",
      "animations": [{
        "selector": "#scrollToTopButton",
        "keyframes": [{
          "opacity": "0",
          "visibility": "hidden"
        }]
      }]
    }




        </script>
    </amp-animation>


</div>

{{-- amp-sidebar --}}
<amp-sidebar id="sidebar"
             layout="nodisplay"
             side="right">
    <div class="sidebar-container">
        {{-- user-logo --}}
        <div class="user">
            @if (isset($user))
                <div class="avatar rounded-50 shadow">
                    <a href="{{ route($user->group . '.index') }}">
                        @if ($user->seller && $user->seller->logo)
                            <amp-img src="{{ $user->seller->logo->url['small'] }}" width="164" height="150"/>
                        @else
                            <i class="it it-account"></i>

                        @endif
                    </a>
                </div>
                <p>{{ $user->name }}</p>
                <p>{{ $user->email }}</p>
            @elseif(isset($user) && $user->seller)
                <p>{{ $user->seller->name.' عزیز سلام' }}</p>
            @endif
        </div>

        <nav class="nav">
            @php
                if (!\Illuminate\Support\Facades\Auth::check()) {
                    $user_menus = [
                        [
                            'name' => 'ورود',
                            'link' => route('login'),
                        ],
                        [
                            'name' => 'عضویت',
                            'link' => route('register'),
                        ],
                    ];
                } else {
                    $user_menus = [
                        [
                            'name' => 'داشبورد',
                            'link' => route('login'),
                        ],
                        [
                            'name' => 'خروج',
                            'link' => route(\Illuminate\Support\Facades\Auth::user()->group.'.logout'),
                        ],
                    ];
                }
            @endphp
            <div class="user-menu-div">
                @foreach($user_menus as $key => $user_menu)
                    <a href="{{ $user_menu['link'] }}">
                        @if (isset($user_menu['icon']))
                            <i class="it it-{{ $user_menu['icon'] }}"></i>
                        @endif
                        <span>{{ $user_menu['name'] }}</span>
                        @if($key !== count($user_menus) - 1)
                            {{' / '}}
                        @endif
                    </a>
                @endforeach
            </div>
            {{-- user-menu: user/seller/admin/guest --}}
            {{--@if (isset($user_menu) || $hasPos1)
              @php
                if (isset($user_menu)) {
                                  $items = $user_menu->children;
                          } elseif ($hasPos1) {
                                  $items = $modules['position-1']->first()->widget->data['items'];
                          }
              @endphp
              <hr/>

              <amp-accordion animate class="dropdown user-menu" layout="container">
                <section>
                  <header><i class="it it-account"></i> <span>@lang('User Account')</span></header>
                  <div>
                    <ul class="dropdown-items">
                      @foreach($items as $item)
                        @if ($item->link)
                          <li class="dropdown-item">
                            <a href="{{ URL::to($item->link) }}">
                              @if ($item->icon)
                                <i class="it it-{{ $item->icon }}"></i>
                              @endif
                              <span>{{ $item->name }}</span>
                            </a>
                          </li>
                        @endif
                      @endforeach
                    </ul>
                  </div>
                </section>
              </amp-accordion>
            @endif--}}




            @if ($hasPos5)
                <hr/>

                <amp-accordion animate class="dropdown categories-menu" layout="container">
                    <section>
                        <header><i class="it it-categories"></i> <span>@lang('Categories')</span></header>
                        <amp-accordion class="dropdown nested-accordion" animate layout="container">
                            @foreach($modules['position-5'] as $module)
                                @foreach($module->widget->data['categories'] as $category)
                                    <section>
                                        <header>
                                            @if ($category->icon)
                                                <i class="it it-{{ $category->icon }}"></i>
                                            @endif
                                            <span>{{ $category->name }}</span>
                                        </header>

                                        <ul class="dropdown-items">
                                            @foreach($category->children as $child)
                                                <li class="dropdown-item"><a href="{{ $child->amp_link }}">{{ $child->name }}</a></li>
                                            @endforeach
                                        </ul>

                                    </section>
                                @endforeach
                            @endforeach
                        </amp-accordion>
                    </section>
                </amp-accordion>
            @elseif (isset($categories))
                <hr/>

                <amp-accordion animate class="dropdown categories-menu" layout="container">
                    <section>
                        <header><i class="it it-categories"></i> <span>@lang('Categories')</span></header>
                        <amp-accordion class="dropdown nested-accordion" animate layout="container">
                            @foreach($categories as $category)
                                <section>
                                    <header>
                                        @if ($category->icon)
                                            <i class="it it-{{ $category->icon }}"></i>
                                        @endif
                                        <span>{{ $category->name }}</span>
                                    </header>

                                    <ul class="dropdown-items">
                                        @foreach($category->children as $child)
                                            <li class="dropdown-item"><a href="{{ $child->amp_link }}">{{ $child->name }}</a></li>
                                        @endforeach
                                    </ul>

                                </section>
                            @endforeach
                        </amp-accordion>
                    </section>
                </amp-accordion>
            @endif


            {{-- main-menu --}}
            @php
                $items = [
                                [
                                        'name' => 'مراکز فروش',
                                        'link' => route('site.sellers.amp'),
                                        'icon' => 'store',
                                ],
                                [
                                        'name' => 'گارانتی های معتبر',
                                        'link' => route('site.guaranties.amp'),
                                        'icon' => 'guaranty',
                                ],
                                [
                                        'name' => 'افزایش فروش',
                                        'link' => route('site.seo'),
                                        'icon' => 'increase',
                                ],
                                [
                                        'name' => 'ارتباط با ما',
                                        'link' => route('site.contact1'),
                                        'icon' => 'call',
                                ],
                                [
                                        'name' => 'مقالات',
                                        'link' => route('site.index') . '/mag/',
                                        'icon' => 'news',
                                ],
                        ];
            @endphp
            <hr/>
            <ul class="main-menu dropdown-items">
                @foreach($items as $item)
                    <li class="dropdown-item"><a href="{{ $item['link'] }}">
                            @if (isset($item['icon']))
                                <i class="it it-{{ $item['icon'] }}"></i>
                            @endif
                            <span>{{ $item['name'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <button on="tap:sidebar.toggle" class="btn btn-close"><i class="it it-close"></i></button>
    </div>
</amp-sidebar>
{{-- amp-sidebar --}}

{{-- gtag --}}
<amp-analytics type="gtag" data-credentials="include">
    <script type="application/json">
{
  "vars" : {
    "gtag_id": "UA-33587367-3",
    "config" : {
      "UA-33587367-3": { "groups": "default" },
      "AW-997675415": { "groups": "default" }
    },
    "triggers": { }
  }
}
    </script>
</amp-analytics>
{{-- gtag --}}

{{-- Start Alexa AMP Certify Javascript --
<amp-analytics type="alexametrics">
    <script type="application/json"> {"vars": { "atrk_acct": "ZYrok1acFH008/", "domain": "itbazar.com" }}</script>
</amp-analytics>
{{-- End Alexa AMP Certify Javascript --}}


{{-- Structured data BEGIN --}}
@if (isset($page) && $page->route_name === 'site.product')
    @include('layouts.components.structured.site.product')
@endif
@include('layouts.components.structured.breadcrumb')
{{-- Structured data END --}}

</body>


</html>
