<?php

namespace App\Helpers;

use App\Http\Controllers\AnnounceController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HTMLController;
use App\Http\Controllers\JSONController;
use App\Http\Controllers\Site\AboutController;
use App\Http\Controllers\Site\AuthController;
use App\Http\Controllers\Site\BlackFridayController;
use App\Http\Controllers\Site\CareerController;
use App\Http\Controllers\Site\CategoryBrandPricesController;
use App\Http\Controllers\Site\CategoryBrandProductsController;
use App\Http\Controllers\Site\CategoryPricesController;
use App\Http\Controllers\Site\CategoryProductsController;
use App\Http\Controllers\Site\CitySellersController;
use App\Http\Controllers\Site\ContactUsController;
use App\Http\Controllers\Site\CyberMondayController;
use App\Http\Controllers\Site\GuarantyController;
use App\Http\Controllers\Site\HomeController as SiteHomeController;
use App\Http\Controllers\Site\ITBAConnectionController;
use App\Http\Controllers\Site\MessageController;
use App\Http\Controllers\Site\NewsLetterController;
use App\Http\Controllers\Site\PayController;
use App\Http\Controllers\Site\ProductController;
use App\Http\Controllers\Site\RedirectController;
use App\Http\Controllers\Site\SearchController;
use App\Http\Controllers\Site\SellerController;
use App\Http\Controllers\Site\SiteFaqController;
use App\Http\Controllers\Site\StateSellersController;
use App\Http\Controllers\Site\UserReportController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\GoogleCrawlCheckMiddleware;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;


/**
 * Class RouteSiteHelper
 * @package App\Helpers
 */
class RouteSiteHelper
{

    public static function init(): void
    {
        Route::get('/pproduct_{id}.aspx', function ($id) {
            return redirect("/p_{$id}.aspx", 301);
        })->where('id', '[0-9]+');
        Route::get('verify-email/{code}', [\App\Http\Controllers\RegisterController::class, 'verifyEmail'])->name('verify.email');
        Route::get('register/user', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('site.user.create');
        Route::get('register/seller', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('site.seller.create');
        Route::post('logout', [AuthController::class, 'logout']);
        Route::group(['middleware' => ['throttle:30,1']], function () {
            Route::post('check-user', [AuthController::class, 'checkUser'])->name('otp.check-user');
            Route::post('verify-mobile', [AuthController::class, 'verifyMobile'])->name('otp.verify-mobile');
            Route::post('verify-email', [AuthController::class, 'verifyEmail'])->name('otp.verify-email');
            Route::post('choose-email', [AuthController::class, 'chooseEmail'])->name('otp.choose-email');
            Route::post('set-password', [AuthController::class, 'setPassword'])->name('otp.set-password');
            Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('otp.reset-password');
            Route::post('normal-login', [AuthController::class, 'normalLogin'])->name('otp.normal-login');
        });

        //<==
        // Home page of site
        /*Route::get('/', [SiteHomeController::class, 'index'])->middleware('cacheable:1')
            ->name('site.index');*/
        Route::get('/', [SiteHomeController::class, 'index'])->name('site.index');


        Route::get('thank-you', [PayController::class, 'thankYou'])->name('site.pay.thank-you');
        Route::get('verify', [PayController::class, 'verify'])->name('site.pay.verify');
        Route::get('fail/{order}', [PayController::class, 'fail'])->name('site.pay.fail');
        Route::get('success/{order}', [PayController::class, 'success'])->name('site.pay.success');

        //Route::get('verify-email/{code}', [RegisterController::class, 'verifyEmail'])->name('verify.email');

        Route::get('comments/{id}', [CommentController::class, 'index']);
        Route::post('comments', [CommentController::class, 'store'])->name('site.comments.store');
        Route::post('comments/{id}/like', [CommentController::class, 'like'])->name('site.comments.like');
        Route::post('messages', [MessageController::class, 'store'])->name('site.messages.store');
        Route::post('user-reports', [UserReportController::class, 'store'])->name('site.user-reports.store');
        Route::get('getCommentForm', [CommentController::class, 'getTemp'])->name('site.comments.getTemp');

        Route::post('news-letter', [NewsLetterController::class, 'store'])->name('site.news-letters.store');

        Route::get('hire', [HomeController::class, 'hire'])->name('site.hire');
        Route::get('_24.aspx', [ContactUsController::class, 'contact']);
        Route::get('_21.aspx', [ContactUsController::class, 'contact']);
        Route::post('storeFaq', [ContactUsController::class, 'storeFaq'])->name('site-store-faq');
        Route::get('contact-us', [ContactUsController::class, 'contact'])->name('site.contact1');
        Route::get('faqs', [SiteFaqController::class, 'faqs'])->name('site.faqs');
        Route::get('_20.aspx', [AboutController::class, 'about']);
        Route::get('about', [AboutController::class, 'about'])->name('site.about');
        Route::get('_30.aspx', [HomeController::class, 'announce'])->name('site.announce');
        Route::get('_41.aspx', [HomeController::class, 'comments'])->name('site.comments');
        Route::get('_48.aspx', [HomeController::class, 'terms'])->name('site.terms');
        Route::get('_22.aspx', [HomeController::class, 'seo'])->name('site.seo');
        Route::get('deals', [HomeController::class, 'deals'])->name('site.deals');
        Route::get('terms-of-service', [HomeController::class, 'termsOfService'])->name('site.terms-of-service');

        Route::get('/events/black-friday', [BlackFridayController::class, 'index'])->name('site.black-friday');
        Route::get('/events/cyber-monday', [CyberMondayController::class, 'index'])->name('site.cyber-monday');
        Route::get('/itagahi', [SiteHomeController::class, 'itagahi'])->name('site.itagahi');
        Route::get('/tariff', [SiteHomeController::class, 'tariff']);
        Route::get('/gift', [SiteHomeController::class, 'gift'])->name('site.tariff');

        // site.favorite
        Route::get('/favorites', [FavoriteController::class, 'index'])->name('site.favorite.index');
        Route::post('/favorites', [FavoriteController::class, 'store'])->name('site.favorite.store');
        Route::delete('/favorites', [FavoriteController::class, 'destroy'])->name('site.favorite.destroy');
        // site.favorite

        // site.announce
        Route::get('/announces', [AnnounceController::class, 'index'])->name('site.announce.index');
        Route::post('/announces', [AnnounceController::class, 'store'])->name('site.announce.store');
        Route::delete('/announces', [AnnounceController::class, 'destroy'])->name('site.announce.destroy');
        // site.announce

        Route::as('site.')->group(function () {
            Route::resource('/careers', CareerController::class)->only(['index', 'store']);
        });


        // site.guaranty.prices ----------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.guaranty.prices'], function () {
        Route::get('guaranties/{guaranty_alias}/pricelist', [GuarantyController::class, 'prices'])->name('site.guaranty.prices');
        // old-url
        Route::get('product_{guaranty_id}_{guaranty_alias}.aspx', [GuarantyController::class, 'pricesOldUrl']);
        // pdf
        Route::get('guaranties/{guaranty_alias}/pricelist.pdf', [GuarantyController::class, 'pricesPdf'])->name('site.guaranty.prices.pdf');
        // pdf-old-url
        Route::get('product_{guaranty_id}_{guaranty_alias}.pdf', [GuarantyController::class, 'pricesPdfOldUrl']);
        // amp
        Route::get('amp/guaranties/{guaranty_alias}/pricelist', [GuarantyController::class, 'pricesAmp'])->name('site.guaranty.prices.amp');
        // json banners
        Route::get('json-banners/guaranties/{guaranty_alias}/pricelist', [GuarantyController::class, 'jsonBannersPrices'])->name('site.guaranty.prices.json-banners');
//        });
        // site.guaranty.prices ----------------------------------------------------------------------------------------


        // site.guaranty -----------------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.guaranty'], function () {
        // single
        Route::get('guaranties/{guaranty_alias}', [GuarantyController::class, 'index'])->name('site.guaranty');
        // old-url
        Route::get('g_{guaranty_id}.aspx', [GuarantyController::class, 'indexOldUrl']);
        // post vote
        Route::post('guaranties/{guaranty_alias}', [GuarantyController::class, 'vote']);
        // amp
        Route::get('amp/guaranties/{guaranty_alias}', [GuarantyController::class, 'amp'])->name('site.guaranty.amp');
        // json banners
        Route::get('json-banners/guaranties/{guaranty_alias}', [GuarantyController::class, 'jsonBanners'])->name('site.guaranty.json-banners');
//        });
        // site.guaranty -----------------------------------------------------------------------------------------------


        // site.guaranties ---------------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.guaranties'], function () {
        Route::get('guaranties', [GuarantyController::class, 'guaranties'])->name('site.guaranties');
        // old-url
        Route::get('_17.aspx', [GuarantyController::class, 'guarantiesOldUrl']);
        // amp
        Route::get('amp/guaranties', [GuarantyController::class, 'ampGuaranties'])->name('site.guaranties.amp');
        // json banners
        Route::get('json-banners/guaranties', [GuarantyController::class, 'jsonBannersGuaranties'])->name('site.guaranties.json-banners');
//        });
        // site.guaranties ---------------------------------------------------------------------------------------------


        // site.category.brand.prices ----------------------------------------------------------------------------------
//        Route::group(['as' => 'site.category.brand.prices'], function () {
        // Lowercase
        Route::get('price-list_{category_id}_{brand_id}_{categorybrand_aliases}.aspx', [CategoryBrandPricesController::class, 'index'])->name('site.category.brand.prices');
        // pdf
        Route::get('price-list_{category_id}_{brand_id}_{categorybrand_aliases}.pdf', [CategoryBrandPricesController::class, 'indexPdf'])->name('site.category.brand.prices.pdf');
        // amp
        Route::get('amp/price-list_{category_id}_{brand_id}_{categorybrand_aliases}.aspx', [CategoryBrandPricesController::class, 'amp'])->name('site.category.brand.prices.amp');
        // json banners
        Route::get('json-banners/price-list_{category_id}_{brand_id}_{categorybrand_aliases}.aspx', [CategoryBrandPricesController::class, 'jsonBanners'])->name('site.category.brand.prices.json-banners');
//        });
        // site.category.brand.prices ----------------------------------------------------------------------------------


        // site.category.prices ----------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.category.prices'], function () {
        // Lowercase
        Route::get('price-list_{category_id}_{category_alias}.aspx', [CategoryPricesController::class, 'index'])->name('site.category.prices');
        // amp
        Route::get('amp/price-list_{category_id}_{category_alias}.aspx', [CategoryPricesController::class, 'amp'])->name('site.category.prices.amp');
        Route::get('amp/getAmpTopAndNewProducts/{category_id}', [CategoryPricesController::class, 'getAmpTopAndNewProducts'])->name('site.category.prices.top-new-products.amp');
        // json banners
        Route::get('json-banners/price-list_{category_id}_{category_alias}.aspx', [CategoryPricesController::class, 'jsonBanners'])->name('site.category.prices.json-banners');
//        });
        // site.category.prices ----------------------------------------------------------------------------------------

        // site.product ------------------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.product'], function () {

        // Route::group(['middleware' => GoogleCrawlCheckMiddleware::class], function () {
        // new product url
        Route::get('products/{product_unique_id}/{product_alias}', [ProductController::class, 'showProductByAlias']);

        // Uppercase
        Route::get('P_{product_id}.aspx', [ProductController::class, 'index_202110']);

        // Lowercase
        Route::get('p_{product_id}.aspx', [ProductController::class, 'index_202110'])->name('site.product');

        // amp
        Route::get('amp/p_{product_id}.aspx', [ProductController::class, 'amp'])->name('site.product.amp');
        //});

        // json banners
        Route::get('json-banners/p_{product_id}.aspx', [ProductController::class, 'jsonBanners'])->name('site.product.json-banners');
//        });
        // site.product ------------------------------------------------------------------------------------------------

        Route::get('amp/lazyComments/{product_id}', [ProductController::class, 'lazyComments'])->name('site.lazy-comments');
        Route::get('amp/lazyProductAttributes/{product_id}', [ProductController::class, 'lazyProductAttributes'])->name('site.lazy-attributes');
        Route::get('amp/lazyFaqs/{product_id}', [ProductController::class, 'lazyFaqs'])->name('site.lazy-faqs');
        Route::get('amp/lazyArticles/{product_id}', [ProductController::class, 'lazyArticles'])->name('site.lazy-articles');
        Route::get('amp/lazyTopProducts/{product_id}/{type}', [ProductController::class, 'lazyTopProducts'])->name('site.lazy-top-products');
        Route::get('amp/lazySameProducts/{product_id}', [ProductController::class, 'lazySameProducts'])->name('site.lazy-same-products');
        Route::get('amp/lazyPrices/{product_id}/{type}', [ProductController::class, 'lazyPrices'])->name('site.lazy-prices');


        // site.category.brand.products --------------------------------------------------------------------------------
//        Route::group(['as' => 'site.category.brand.products'], function () {
        // Uppercase
        Route::get('SC_{category_id}_{brand_id}.aspx', [CategoryBrandProductsController::class, 'index']);
        // Lowercase
        Route::get('sc_{category_id}_{brand_id}.aspx', [CategoryBrandProductsController::class, 'index'])->name('site.category.brand.products');
        // amp
        Route::get('amp/sc_{category_id}_{brand_id}.aspx', [CategoryBrandProductsController::class, 'amp'])->name('site.category.brand.products.amp');
        // json banners
        Route::get('json-banners/sc_{category_id}_{brand_id}.aspx', [CategoryBrandProductsController::class, 'jsonBanners'])->name('site.category.brand.products.json-banners');
//        });
        // site.category.brand.products --------------------------------------------------------------------------------


        // site.category.products --------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.category.products'], function () {
        // Uppercase
        Route::get('SC_{category_id}.aspx', [CategoryProductsController::class, 'index']);
        // Lowercase
        Route::get('sc_{category_id}.aspx', [CategoryProductsController::class, 'index'])->name('site.category.products');
        // amp
        Route::get('amp/sc_{category_id}.aspx', [CategoryProductsController::class, 'amp'])->name('site.category.products.amp');
        // json
        Route::get('json-banners/sc_{category_id}.aspx', [CategoryProductsController::class, 'jsonBanners'])->name('site.category.products.json-banners');
//        });
        // site.category.products --------------------------------------------------------------------------------------

        Route::get('amp/lazyCategoryProducts/{category_id}', [CategoryProductsController::class, 'lazyCategoryProducts'])->name('site.lazy-category-products');
        Route::get('amp/lazyCategoryPrices/{category_id}', [CategoryPricesController::class, 'lazyCategoryPrices'])->name('site.lazy-category-prices');
        Route::get('amp/lazyCategoryBrandProducts/{category_id}/{brand_id}', [CategoryBrandProductsController::class, 'lazyCategoryBrandProducts'])->name('site.lazy-category-brand-products');
        Route::get('amp/lazyCategoryBrandPrices/{category_id}/{brand_id}', [CategoryBrandPricesController::class, 'lazyCategoryBrandPrices'])->name('site.lazy-category-brand-prices');

        // site.seller -------------------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.seller'], function () {
        Route::get('sellers/seller-{seller_alias}', [SellerController::class, 'index'])->name('site.seller');
        // old-url
        Route::get('seller-information-{seller_alias}.aspx', [SellerController::class, 'indexOldUrl']);
        // amp
        Route::get('amp/sellers/seller-{seller_alias}', [SellerController::class, 'amp'])->name('site.seller.amp');
        // json-banners
        Route::get('json-banners/sellers/seller-{seller_alias}', [SellerController::class, 'jsonBanners'])->name('site.seller.json-banners');
//        });
        // site.seller -------------------------------------------------------------------------------------------------

        // site.sellers ------------------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.sellers'], function () {
        // Route::get('sellers', [SellerController::class, 'sellers'])->name('site.sellers');
        // old-url
        Route::get('_16.aspx', [SellerController::class, 'sellersOldUrl']);
        // amp
        Route::get('amp/sellers', [SellerController::class, 'sellersAmp'])->name('site.sellers.amp');
//        });
        // site.sellers ------------------------------------------------------------------------------------------------

        // site.state.sellers ------------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.state.sellers'], function () {
        // Route::get('sellers/{state_alias}', [StateSellersController::class, 'index'])->name('site.state.sellers');
        // uppercase
        Route::get('SL_{state_id}_0.aspx', [StateSellersController::class, 'indexOldUrl']);
        // lowercase
        Route::get('sl_{state_id}_0.aspx', [StateSellersController::class, 'indexOldUrl']);
        // amp
        Route::get('amp/sellers/{state_alias}', [StateSellersController::class, 'amp'])->name('site.state.sellers.amp');
        // json-banners
        Route::get('json-banners/sellers/{state_alias}', [StateSellersController::class, 'jsonBanners'])->name('site.state.sellers.json-banners');
//        });
        // site.state.sellers ------------------------------------------------------------------------------------------

        // site.seller.prices ------------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.seller.prices'], function () {
        Route::get('sellers/seller-{seller_alias}/pricelist', [SellerController::class, 'prices'])->name('site.seller.prices');
        // uppercase
        Route::get('all2_P_S_{seller_alias}.aspx', [SellerController::class, 'pricesOldUrl']);
        // lowercase
        Route::get('all2_p_s_{seller_alias}.aspx', [SellerController::class, 'pricesOldUrl']);
        // pdf
        Route::get('sellers/seller-{seller_alias}/pricelist.pdf', [SellerController::class, 'pricesPdf'])->name('site.seller.prices.pdf');
        // pdf-old-url
        Route::get('all2_p_s_{seller_alias}.pdf', [SellerController::class, 'pricesPdfOldUrl']);
        // amp
        Route::get('amp/sellers/seller-{seller_alias}/pricelist', [SellerController::class, 'pricesAmp'])->name('site.seller.prices.amp');
        // json-banners
        Route::get('json-banners/sellers/seller-{seller_alias}/pricelist', [SellerController::class, 'pricesJsonBanners'])->name('site.seller.prices.json-banners');
//        });
        // site.seller.prices ------------------------------------------------------------------------------------------

        // site.city.sellers -------------------------------------------------------------------------------------------
//        Route::group(['as' => 'site.city.sellers'], function () {
        // Route::get('sellers/{state_alias}/{city_alias}', [CitySellersController::class, 'index'])->name('site.city.sellers');
        // uppercase old-url
        Route::get('SL_{state_id}_{city_id}.aspx', [CitySellersController::class, 'indexOldUrl']);
        // lowercase old-url
        Route::get('sl_{state_id}_{city_id}.aspx', [CitySellersController::class, 'indexOldUrl']);
        // amp
        Route::get('amp/sellers/{state_alias}/{city_alias}', [CitySellersController::class, 'amp'])->name('site.city.sellers.amp');
        // json-banners
        Route::get('json-banners/sellers/{state_alias}/{city_alias}', [CitySellersController::class, 'jsonBanners'])->name('site.city.sellers.json-banners');
//        });
        // site.city.sellers -------------------------------------------------------------------------------------------

        Route::get('allprice_{product_id}_{product_alias}.aspx', [ProductController::class, 'prices'])->name('site.product.prices');

        Route::get('morevisitedProduct.aspx', [HomeController::class, 'morevisitedProducts']);
        Route::get('morevisitedproduct.aspx', [HomeController::class, 'morevisitedProducts']);
        Route::get('morevisitedProduct.aspx', [HomeController::class, 'morevisitedProducts']);
        Route::get('morevisitedproduct.aspx', [HomeController::class, 'morevisitedProducts'])->name('site.morevisited.products');

        Route::get('newestproducts.aspx', [HomeController::class, 'newsProducts'])->name('site.news.products');
        Route::get('upproducts.aspx', [HomeController::class, 'updatedProducts'])->name('site.updated.products');

        Route::get('SR__0_0_0_0.aspx', [SearchController::class, 'oldIndex']);
        Route::get('/Search_result.aspx', [SearchController::class, 'oldIndex']);
        Route::get('/search_result.aspx', [SearchController::class, 'oldIndex']);
        Route::get('/search', [SearchController::class, 'index'])->name('site.search');

        // sitemaps
        Route::get('siiteemmmmapedd.xml', [SitemapController::class, 'index'])->name('site.sitemap-index');
        Route::get('cattegoryyy{category_id}-sittteemaaaap{index}.xml', [SitemapController::class, 'category'])->name('site.category-sitemap');
        //Route::get('cattegoryyy-prices.xml', [SitemapController::class, 'categoryPrices'])->name('site.category-prices-sitemap');
        Route::get('selleeerrrs{index}.xml', [SitemapController::class, 'sellers'])->name('site.sellers-sitemap');
        Route::get('guaraaaaanties{index}.xml', [SitemapController::class, 'guaranties'])->name('site.guaranties-sitemap');

        // test push 1...

        Route::get('html/header', [HTMLController::class, 'header'])->name('site.html.header');
        Route::get('html/footer', [HTMLController::class, 'footer'])->name('site.html.footer');
        Route::get('html/related/{post_id}', [HTMLController::class, 'related'])->name('site.html.related');
        Route::get('html/news', [HTMLController::class, 'news'])->name('site.html.news');
        Route::get('json/articles', [JSONController::class, 'articles'])->name('site.json.articles');
        Route::get('json/articles/new', [JSONController::class, 'articlesNew'])->name('site.json.articles.new');

        Route::get('forbiden', [HomeController::class, 'forbiden'])->name('forbiden');

        Route::get('sn_{id}.aspx', [HomeController::class, 'post']);
        Route::get('SN_{id}.aspx', [HomeController::class, 'post']);
        Route::get('sa_{id}.aspx', [HomeController::class, 'page']);
        Route::get('_{id}.aspx', [HomeController::class, 'page1']);
        Route::get('ang_{id}.aspx', [HomeController::class, 'category']);

        // application landing page
        Route::get('/app', [HomeController::class, 'app'])->name('site.app');

        // External links to sellers sites
        Route::get('buy/{id}', [RedirectController::class, 'buy'])->name('site.redirect.buy');
        Route::get('banner/{id}', [RedirectController::class, 'banner'])->name('site.redirect.banner');
        Route::get('slider/{id}', [RedirectController::class, 'slider'])->name('site.redirect.slider');
        Route::get('offer/{id}/{el}', [RedirectController::class, 'offer'])->name('site.redirect.offer');

        Route::get('/home', [HomeController::class, 'home'])->name('site.home');

        Route::get('/caller-id/qshgxl4758Ujfm2645Gsxbeh534427ajdLazmdjkeucd546Tgdn124dGFgdbc87', [HomeController::class, 'callerId']);
        Route::post('/api/bot/get-validity', [SiteHomeController::class, 'getValidity']);
        Route::post('/api/bot/store-report', [SiteHomeController::class, 'storeReport']);

        Route::post('/itba-connection/sdlkjlsdgjjklsdhgjksdhfheiryejybzxmnbcahgfdasgdfjahbfjasdbf', [ITBAConnectionController::class, 'postIndex']);
        Route::get('/itba-connection/sdlkjlsdgjjklsdhgjksdhfheiryejybzxmnbcahgfdasgdfjahbfjasdbf', [ITBAConnectionController::class, 'getIndex']);

        Route::get('/sellers{vue?}', [SellerController::class, 'sellers'])->where('vue', '[\/\w\.-]*')->name('site.sellers');
    }

}
