<?php

namespace App\Helpers;

use App\Http\Controllers\Admin\_MigrationController;
use App\Http\Controllers\Admin\AssignmentProductController;
use App\Http\Controllers\Admin\BankController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BannerServiceController;
use App\Http\Controllers\Admin\BotController;
use App\Http\Controllers\Admin\BranchesController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CacheKeyController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CFieldController;
use App\Http\Controllers\Admin\CFieldValueController;
use App\Http\Controllers\Admin\CFieldValueGroupController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\CompleteProductController;
use App\Http\Controllers\Admin\ContactFaqController;
use App\Http\Controllers\Admin\CreateProductController;
use App\Http\Controllers\Admin\CrmController;
use App\Http\Controllers\Admin\CrmFileController;
use App\Http\Controllers\Admin\DigikalaController;
use App\Http\Controllers\Admin\DiscountCodeController;
use App\Http\Controllers\Admin\DiscountCodeLogController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FileController;
use App\Http\Controllers\Admin\GCfieldController;
use App\Http\Controllers\Admin\GuarantyController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\ItTakhfifServiceController;
use App\Http\Controllers\Admin\LinkCategoryController;
use App\Http\Controllers\Admin\LinkController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\LogoController;
use App\Http\Controllers\Admin\MembershipController;
use App\Http\Controllers\Admin\MembershipServiceController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\NotifyController;
use App\Http\Controllers\Admin\OpenAIController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PassageController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PossibilityProductController;
use App\Http\Controllers\Admin\ProductBotController;
use App\Http\Controllers\Admin\ProductBotReaderController;
use App\Http\Controllers\Admin\ProductVariablesController;
use App\Http\Controllers\Admin\ReadController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReportSettingsController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SalesExpertController;
use App\Http\Controllers\Admin\SbBotController;
use App\Http\Controllers\Admin\SbBotLogController;
use App\Http\Controllers\Admin\SbProductController;
use App\Http\Controllers\Admin\SelectProductController;
use App\Http\Controllers\Admin\SellerBankServiceController;
use App\Http\Controllers\Admin\SellerController;
use App\Http\Controllers\Admin\SellerPaymentController;
use App\Http\Controllers\Admin\SellerProductController;
use App\Http\Controllers\Admin\SellerServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SiteFaqController;
use App\Http\Controllers\Admin\SliderServiceController;
use App\Http\Controllers\Admin\SpecialSuggestionController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\StoreRelation2Controller;
use App\Http\Controllers\Admin\StoreRelationController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\Admin\TicketingGroupController;
use App\Http\Controllers\Admin\TopBannerController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UrlMetaCategoryBrandController;
use App\Http\Controllers\Admin\UrlMetaCategoryBrandPricesController;
use App\Http\Controllers\Admin\UrlMetaCategoryController;
use App\Http\Controllers\Admin\UrlMetaCategoryPricesController;
use App\Http\Controllers\Admin\UrlMetaController;
use App\Http\Controllers\Admin\UserActionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserReportController;
use App\Http\Controllers\Admin\ViolationController;
use App\Http\Controllers\Admin\VoipController;
use App\Http\Controllers\Admin\WalletController;
use App\Http\Controllers\Admin\WidgetController;
use App\Http\Controllers\Admin\WidgetSettingsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CFieldGCFieldController;
use App\Http\Controllers\Admin\CFieldProductController;
use App\Http\Controllers\Admin\CrawlerController;
use App\Http\Controllers\Admin\CrawlRequestController;
use App\Http\Controllers\Admin\CrawlResourcesController;
use App\Http\Controllers\Admin\FooterItemController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\PriceController as AdminPriceController;
use App\Http\Controllers\Admin\LaboratoryMetasController as AdminLaboratoryMetasController;
use App\Http\Controllers\Admin\LaboratoryFindReplaceController as AdminLaboratoryFindReplaceController;
use App\Http\Controllers\Admin\LaboratoryAccessibilityController as AdminLaboratoryAccessibilityController;
use App\Http\Controllers\Admin\LaboratoryKeywordResearchController as AdminLaboratoryKeywordResearchController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PromptController;
use App\Http\Controllers\Admin\SmsLogController;

/**
 * Class RouteAdminHelper
 * @package App\Helpers
 */
class RouteAdminHelper
{

    /**
     * @return void
     */
    public static function init(): void
    {
        /* admin panel routes -------------------------------------------------------------------------------------------------------------------*/
        Route::group(['middleware' => ['auth:web'], 'prefix' => 'admin', 'as' => 'admin.'], function () {

            Route::resource('/passages', PassageController::class);

            Route::get('/product-variables/search', [ProductVariablesController::class, 'search']);
            Route::get('/product-variables', [ProductVariablesController::class, 'index'])->name('product-variables.index');
            Route::post('/product-variables/store', [ProductVariablesController::class, 'store']);
            Route::post('/product-variables/{pvg_id}/update', [ProductVariablesController::class, 'update']);
            Route::delete('/product-variables/{pvg_id}', [ProductVariablesController::class, 'destroy']);

            // slider-services ------------------------------------------------------------------------------------------------------------------------*/
            Route::get('/slider-services/{user_id}', [SliderServiceController::class, 'index']);

            Route::post('/slider-services/{user_id}/store', [SliderServiceController::class, 'store']);

            Route::post('/slider-services/{slider_service_id}/update', [SliderServiceController::class, 'update']);

            Route::post('/slider-services/{slider_service_id}/destroy', [SliderServiceController::class, 'destroy']);

            Route::resource('/widget-settings', WidgetSettingsController::class)->except('destroy');

            Route::post('/widget-settings/{type}/destroy', [WidgetSettingsController::class, 'destroy']);

            // dashboard ------------------------------------------------------------------------------------------------------------------------------*/
            Route::resource('settings', SettingController::class)->except('show');
            Route::get('phpinfo', [SettingController::class, 'phpinfo'])->name('settings.phpinfo');

            Route::resource('top-banners', TopBannerController::class);
            Route::post('top-banners/{id}/publish', [TopBannerController::class, 'publish'])->name('top-banners.publish');

            Route::resource('pages', PageController::class)->except('show', 'create');
            Route::post('pages/{id}/publish', [PageController::class, 'publish'])->name('pages.publish');
            Route::post('pages/bpublish', [PageController::class, 'bPublish'])->name('pages.b-publish');
            Route::post('pages/bunpublish', [PageController::class, 'bUnpublish'])->name('pages.b-unpublish');

            Route::resource('widgets', WidgetController::class)->except('show');
            Route::post('widgets/{id}/publish', [WidgetController::class, 'publish'])->name('widgets.publish');
            Route::post('widgets/bdestroy', [WidgetController::class, 'bDestroy'])->name('widgets.b-destroy');
            Route::post('widgets/bpublish', [WidgetController::class, 'bPublish'])->name('widgets.b-publish');
            Route::post('widgets/bunpublish', [WidgetController::class, 'bUnpublish'])->name('widgets.b-unpublish');

            Route::resource('special-suggestions', SpecialSuggestionController::class)->except('show');
            Route::post('special-suggestions/{id}/publish', [SpecialSuggestionController::class, 'publish'])->name('special-suggestions.publish');

            Route::resource('menus', MenuController::class)->except('show', 'create');
            Route::post('menus/{id}/publish', [MenuController::class, 'publish'])->name('menus.publish');
            Route::post('menus/bdestroy', [MenuController::class, 'bDestroy'])->name('menus.b-destroy');
            Route::post('menus/bpublish', [MenuController::class, 'bPublish'])->name('menus.b-publish');
            Route::post('menus/bunpublish', [MenuController::class, 'bUnpublish'])->name('menus.b-unpublish');
            Route::get('menus/{parent_id}/create', [MenuController::class, 'customCreate'])->name('menus.create');

            Route::resource('crm-files', CrmFileController::class);
            Route::post('crm-files/b-delete', [CrmFileController::class, 'bDelete'])->name('crm-files.b-delete');
            Route::post('crm-files/b-send2admin', [CrmFileController::class, 'bSend2Admin'])->name('crm-files.b-send2admin');
            Route::post('crm-files/b-return2salesexpert', [CrmFileController::class, 'bReturn2SalesExpert'])->name('crm-files.b-return2salesexpert');
            Route::post('crm-files/{id}/return2salesexpert', [CrmFileController::class, 'return2SalesExpert'])->name('crm-files.return2salesexpert');
            Route::get('crm-files/{id}/check-duplicates', [CrmFileController::class, 'checkDuplicates'])->name('crm-check-duplicates');
            Route::post('crm-files/{id}/approve', [CrmFileController::class, 'approve'])->name('crm-files.approve');
            Route::post('crm-files/{id}/reject', [CrmFileController::class, 'reject'])->name('crm-files.reject');

            Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');
            Route::post('calendar', [CalendarController::class, 'update'])->name('calendar.update');
            Route::get('calendar/{day}/tasks', [CalendarController::class, 'tasks'])->name('calendar.tasks.index');
            Route::post('calendar/tasks/{id}/done', [CalendarController::class, 'taskDone'])->name('calendar.tasks.done');
            Route::post('calendar/tasks/{id}/postpone', [CalendarController::class, 'taskPostpone'])->name('calendar.tasks.postpone');


            // userManagement -------------------------------------------------------------------------------------------------------------------------*/
            Route::resource('users', UserController::class);
            Route::post('users/{id}/active', [UserController::class, 'active'])->name('users.active');
            Route::post('users/bdestroy', [UserController::class, 'bDestroy'])->name('users.b-destroy');
            Route::post('users/bactive', [UserController::class, 'bActive'])->name('users.b-active');
            Route::post('users/bblock', [UserController::class, 'bBlock'])->name('users.b-block');
            Route::post('users/b-send-message', [UserController::class, 'bSendMessage'])->name('users.b-send-message');
            Route::post('users/clear-mobile-verify', [UserController::class, 'clearMobileVerify'])->name('users.clear-mobile-verify');

            // IT Takhfif Management -------------------------------------------------------------------------------------------
            Route::get('it-takhfif-services', [ItTakhfifServiceController::class, 'index'])->name('it-takhfif-services.index');
            Route::get('it-takhfif-services/create', [ItTakhfifServiceController::class, 'create'])->name('it-takhfif-services.create');
            Route::get('it-takhfif-services/{id}/edit', [ItTakhfifServiceController::class, 'edit'])->name('it-takhfif-services.edit');


            Route::get('login-as/{id}', [HomeController::class, 'loginAs'])->name('login-as');

            Route::resource('sellers', SellerController::class)->except('show');
            Route::post('sellers/{id}/publish', [SellerController::class, 'publish'])->name('sellers.publish');
            Route::post('sellers/bdestroy', [SellerController::class, 'bDestroy'])->name('sellers.b-destroy');
            Route::post('sellers/bpublish', [SellerController::class, 'bPublish'])->name('sellers.b-publish');
            Route::post('sellers/bunpublish', [SellerController::class, 'bUnpublish'])->name('sellers.b-unpublish');
            Route::get('sellers/{id}/store-name', [SellerController::class, 'getStoreName'])->name('sellers.get-store-name');
            Route::post('sellers/{id}/add-products', [SellerController::class, 'addProducts'])->name('sellers.add-products');
            Route::get('sellers/{id}/violations', [SellerController::class, 'violations'])->name('sellers.violations');
            Route::get('sellers/{id}/sales-experts', [SellerController::class, 'salesExperts'])->name('sellers.sales-experts');
            Route::post('sellers/{id}/assign', [SellerController::class, 'assign'])->name('sellers.assign');
            Route::post('sellers/b-send-message', [SellerController::class, 'bSendMessage'])->name('sellers.b-send-message');

            Route::resource('roles', RoleController::class)->except('show');
            Route::post('roles/bdestroy', [RoleController::class, 'bDestroy'])->name('roles.b-destroy');

            Route::resource('user-actions', UserActionController::class)->only('index');

            Route::resource('notifies', NotifyController::class)->except('show', 'update', 'edit', 'create', 'store');


            /* SEO ------------------------------------------------------------------------------------------------------------------------------------*/
            Route::resource('url-metas', UrlMetaController::class)->except('show');
            Route::resource('category-url-metas', UrlMetaCategoryController::class)->except('show');
            Route::resource('category-prices-url-metas', UrlMetaCategoryPricesController::class)->except('show');
            Route::resource('category-brand-url-metas', UrlMetaCategoryBrandController::class)->except('show');
            Route::resource('category-brand-prices-url-metas', UrlMetaCategoryBrandPricesController::class)->except('show');


            /* productManagement ----------------------------------------------------------------------------------------------------------------------*/
            Route::post('categories/{id}/showing-group-base-filters', [CategoryController::class, 'showingGroupBaseFilters']);
            Route::resource('categories', CategoryController::class)->except('show');
            Route::post('categories/{id}/publish', [CategoryController::class, 'publish'])->name('categories.publish');
            Route::post('categories/bdestroy', [CategoryController::class, 'bDestroy'])->name('categories.b-destroy');
            Route::post('categories/bpublish', [CategoryController::class, 'bPublish'])->name('categories.b-publish');
            Route::post('categories/bunpublish', [CategoryController::class, 'bUnpublish'])->name('categories.b-unpublish');
            Route::get('categories/{id}/load-allcfields', [CategoryController::class, 'loadAllCfields'])->name('categories.load-allcfields');
            Route::resource('g-cfields', GCfieldController::class)->except('show');
            Route::get('g-cfields/{id}/cfields', [GCfieldController::class, 'cfields']);
            Route::post('g-cfields/{id}/save-cfield', [GCfieldController::class, 'saveCfield']);
            Route::get('g-cfields/{id}/product-cfields', [GCfieldController::class, 'productCfields']);
            Route::get('g-cfields/{id}/sb-product-cfields', [GCfieldController::class, 'sbProductCfields']);
            Route::post('g-cfields/{id}/save-product-cfield', [GCfieldController::class, 'saveProductCfield']);
            Route::post('g-cfields/move-c-field', [GCfieldController::class, 'moveCField'])->name('g-cfields.move-c-field');
            Route::post('g-cfields/merge-c-field', [GCfieldController::class, 'mergeCField'])->name('g-cfields.merge-c-field');
            Route::post('g-cfields/attach-c-field', [GCfieldController::class, 'attachCField'])->name('g-cfields.attach-c-field');
            Route::post('g-cfields/detach-c-field', [GCfieldController::class, 'detachCField'])->name('g-cfields.detach-c-field');

            Route::resource('brands', BrandController::class)->except('show');
            Route::post('brands/{id}/publish', [BrandController::class, 'publish'])->name('brands.publish');
            Route::post('brands/bdestroy', [BrandController::class, 'bDestroy'])->name('brands.b-destroy');
            Route::post('brands/bpublish', [BrandController::class, 'bPublish'])->name('brands.b-publish');
            Route::post('brands/bunpublish', [BrandController::class, 'bUnpublish'])->name('brands.b-unpublish');

            /****************************/
            Route::post('product/{id}/update-pros-and-cons', [ProductController::class, 'updateProsAndCons']);
            Route::get('product/{id}/pros-and-cons', [ProductController::class, 'prosAndCons']);
            /****************************/


            Route::resource('products', ProductController::class)->except('show');
            Route::post('products/{id}/publish', [ProductController::class, 'publish'])->name('products.publish');
            Route::post('products/{id}/robots-index', [ProductController::class, 'robotsIndex'])->name('products.robots-index');
            Route::post('products/bdestroy', [ProductController::class, 'bDestroy'])->name('products.b-destroy');
            Route::post('products/bpublish', [ProductController::class, 'bPublish'])->name('products.b-publish');
            Route::post('products/bunpublish', [ProductController::class, 'bUnpublish'])->name('products.b-unpublish');
            Route::get('products/create-by-bot', [ProductController::class, 'createByBot'])->name('products.create-by-bot');
            Route::get('products/import-from-csv', [ProductController::class, 'importFromCSV'])->name('products.import-from-csv');
            Route::post('products/import-from-csv', [ProductController::class, 'uploadCSV'])->name('products.upload-csv');
            Route::post('products/read-by-bot', [ProductController::class, 'readByBot'])->name('products.read-by-bot');
            Route::post('products/store-by-bot', [ProductController::class, 'storeByBot'])->name('products.store-by-bot');
            Route::get('products/{id}/prices', [ProductController::class, 'prices'])->name('products.prices');
            Route::get('products/{id}/name', [ProductController::class, 'getName'])->name('products.get-name');
            Route::post('products/{id}/transfer-prices-to', [ProductController::class, 'transferPricesTo'])->name('products.transfer-prices-to');
            Route::post('products/{id}/disable-pricing', [ProductController::class, 'disablePricing'])->name('products.disable-pricing');
            Route::post('products/{id}/enable-pricing', [ProductController::class, 'enablePricing'])->name('products.enable-pricing');
            Route::post('products/{id}/read-attributes-by-bot', [ProductController::class, 'readAttributesByBot'])->name('products.read-attributes-by-bot');
            Route::post('products/{id}/change-accessing', [ProductController::class, 'changeAccessing'])->name('products.change-accessing');
            /*******HERE*******/
            Route::get('products/duplicate-joining', [ProductController::class, 'getDuplicateJoining'])->name('duplicate-joining');
            Route::post('products/duplicate-joining', [ProductController::class, 'duplicateJoining']);
            /*******HERE*******/
            Route::resource('faqs', FaqController::class)->except('show');
            Route::resource('site-faqs', SiteFaqController::class)->except('show', 'create', 'edit');
            Route::post('site-faqs-store', [SiteFaqController::class, 'store']);
            Route::post('site-faqs/{id}/publish', [SiteFaqController::class, 'publish'])->name('site-faqs.publish');

            Route::resource('contact-faqs', ContactFaqController::class)->except('show');
            Route::post('contact-faqs/{id}/publish', [ContactFaqController::class, 'publish'])->name('contact-faqs.publish');


            Route::resource('prices', AdminPriceController::class)->except('show');
            Route::post('prices/{id}/publish', [AdminPriceController::class, 'publish'])->name('prices.publish');
            Route::post('prices/{id}/update-by-bot', [AdminPriceController::class, 'updateByBot'])->name('prices.update-by-bot');
            Route::post('prices/{user_id}/updateallbybot', [AdminPriceController::class, 'updateAllByBot'])->name('prices.update-all-by-bot');
            Route::post('prices/{id}/approve-bot', [AdminPriceController::class, 'approveBot'])->name('prices.approve-bot');
            Route::post('prices/b-suspend-with-notify', [AdminPriceController::class, 'bSuspendWithNotify'])->name('prices.b-suspend-with-notify');
            Route::post('prices/{id}/suspend-with-notify', [AdminPriceController::class, 'suspendWithNotify'])->name('prices.suspend-with-notify');
            Route::get('prices/{id}/violations', [AdminPriceController::class, 'violations'])->name('prices.violations');

            Route::post('prices/b-publish', [AdminPriceController::class, 'bPublish'])->name('prices.b-publish');
            Route::post('prices/b-unpublish', [AdminPriceController::class, 'bUnpublish'])->name('prices.b-unpublish');
            Route::post('prices/b-approvebotlink', [AdminPriceController::class, 'bApproveBotLink'])->name('prices.b-approvebotlink');
            Route::post('prices/b-rejectbotlink', [AdminPriceController::class, 'bRejectBotLink'])->name('prices.b-rejectbotlink');
            Route::post('prices/b-update', [AdminPriceController::class, 'bUpdate'])->name('prices.b-update');

            Route::resource('violations', ViolationController::class)->except('show', 'edit', 'update', 'create', 'store', 'index');

            Route::resource('guaranties', GuarantyController::class)->except('show');
            Route::post('guaranties/{id}/publish', [GuarantyController::class, 'publish'])->name('guaranties.publish');
            Route::post('guaranties/bdestroy', [GuarantyController::class, 'bDestroy'])->name('guaranties.b-destroy');
            Route::post('guaranties/bpublish', [GuarantyController::class, 'bPublish'])->name('guaranties.b-publish');
            Route::post('guaranties/bunpublish', [GuarantyController::class, 'bUnpublish'])->name('guaranties.b-unpublish');


            /***********c-fields**********/
            Route::resource('c-fields', CFieldController::class)->except('show');
            Route::post('c-fields/{id}/publish', [CFieldController::class, 'publish'])->name('c-fields.publish');
            Route::post('c-fields/bdestroy', [CFieldController::class, 'bDestroy'])->name('c-fields.b-destroy');
            Route::post('c-fields/bpublish', [CFieldController::class, 'bPublish'])->name('c-fields.b-publish');
            Route::post('c-fields/bunpublish', [CFieldController::class, 'bUnpublish'])->name('c-fields.b-unpublish');
            /*********c-field-values*********/
            Route::resource('c-field-values', CFieldValueController::class)->only('index', 'store', 'update', 'destroy');
            Route::resource('c-field-value-groups', CFieldValueGroupController::class)->only('index', 'store', 'update', 'destroy');
            /*******c-fields-relations******/
            Route::post('c-fields/values/relations', [CFieldGCFieldController::class, 'vRelations']);
            Route::post('c-fields/values/relations/destroy', [CFieldGCFieldController::class, 'dVRelations']);
            Route::post('c-fields/boolean', [CFieldGCFieldController::class, 'boolean']);
            Route::post('c-fields/units/relations', [CFieldGCFieldController::class, 'uRelations']);
            Route::post('c-fields/units/relations/destroy', [CFieldGCFieldController::class, 'dURelations']);
            Route::post('c-fields/migrations', [CFieldGCFieldController::class, 'migrations']);
            /*********attrs-string-values*********/
            /*********units*********/
            //Route::resource('units', 'Admin\UnitController');
            Route::get('units-management', [UnitController::class, 'index'])->name('units.index');
            Route::get('units-groups', [UnitController::class, 'unitsGroups']);
            Route::get('units-groups-items/{id}', [UnitController::class, 'unitsGroupsItems']);
            Route::post('units-group-store', [UnitController::class, 'unitsGroupStore']);
            Route::post('units-group-item-store', [UnitController::class, 'unitsGroupItemStore']);
            Route::post('units-change-group-indicator/{unit_group_id}/{unit_id}', [UnitController::class, 'unitsChangeGroupIndicator']);
            Route::post('units-group-update', [UnitController::class, 'unitsGroupUpdate']);
            Route::post('units-group-item-update', [UnitController::class, 'unitsGroupItemUpdate']);
            Route::post('units-group-destroy', [UnitController::class, 'unitsGroupDestroy']);
            Route::post('units-group-item-destroy', [UnitController::class, 'unitsGroupItemDestroy']);
            /*********all-units*********/
            Route::get('unit-groups', [UnitController::class, 'unitGroups']);//new here <====

            /*******c-fields-products******/
            Route::post('product/c-field', [CFieldProductController::class, 'store']);
            Route::post('product/c-field/destroy', [CFieldProductController::class, 'destroy']);

            Route::resource('tags', TagController::class)->except('show');
            Route::post('tags/{id}/publish', [TagController::class, 'publish'])->name('tags.publish');
            Route::post('tags/bdestroy', [TagController::class, 'bDestroy'])->name('tags.b-destroy');
            Route::post('tags/bpublish', [TagController::class, 'bPublish'])->name('tags.b-publish');
            Route::post('tags/bunpublish', [TagController::class, 'bUnpublish'])->name('tags.b-unpublish');


            /* botManagement ---------------------------------------------------------------------------------------------------------------------*/
            Route::resource('bots', BotController::class)->except('show');
            Route::get('bots/test', [BotController::class, 'test'])->name('bots.test');
            Route::post('bots/read', [BotController::class, 'read'])->name('bots.read');
            Route::post('bot-tester', [BotController::class, 'index'])->name('bot-tester');

            Route::resource('product-bots', ProductBotController::class)->except('show');

            // sb-bots
            Route::resource('sb-bots', SbBotController::class)->except('show');
            Route::post('sb-bots/test', [SbBotController::class, 'test']);
            Route::post('openai', [OpenAIController::class, 'openai']);

            Route::group(['prefix' => 'sb-bots', 'as' => 'sb-bots.', 'namespace' => 'Admin'], function () {
                Route::post('bulk-enable', [SbBotController::class, 'bulkEnable'])->name('bulk-enable');
                Route::post('bulk-disable', [SbBotController::class, 'bulkDisable'])->name('bulk-disable');
                Route::post('bulk-recrawl', [SbBotController::class, 'bulkRecrawl'])->name('bulk-recrawl');
                Route::post('clear-error', [SbBotController::class, 'clearError'])->name('clear-error');
            });

            // sb-bot-logs
            Route::resource('sb-bot-logs', SbBotLogController::class)->only('index', 'show', 'store', 'update');

            // sb-products
            Route::resource('sb-products', SbProductController::class)->except(['show', 'create']);
            Route::get('sb-products/statistics', [SbProductController::class, 'statistics'])->name('sb-products.statistics');
            Route::post('sb-products/{id}/approve', [SbProductController::class, 'approve'])->name('sb-products.approve');
            Route::post('sb-products/pending', [SbProductController::class, 'pending'])->name('sb-products.pending');
            Route::post('sb-products/{id}/temporary-reject', [SbProductController::class, 'temporaryReject'])->name('sb-products.temporary-reject');
            Route::post('sb-products/{id}/permanent-reject', [SbProductController::class, 'permanentReject'])->name('sb-products.permanent-reject');
            Route::post('sb-products/permanent-reject-category', [SbProductController::class, 'permanentRejectCategory'])->name('sb-products.permanent-reject-category');
            Route::post('sb-products/bulk-selected-pending', [SbProductController::class, 'bulkSelectedPending'])->name('sb-products.bulk-selected-pending');
            Route::post('sb-products/bulk-selected-approve', [SbProductController::class, 'bulkSelectedApprove'])->name('sb-products.bulk-selected-approve');
            Route::post('sb-products/bulk-filtered-approve', [SbProductController::class, 'bulkFilteredApprove'])->name('sb-products.bulk-filtered-approve');
            Route::post('sb-products/bulk-selected-permanent-reject', [SbProductController::class, 'bulkSelectedPermanentReject'])->name('sb-products.bulk-selected-permanent-reject');
            Route::post('sb-products/bulk-selected-temporary-reject', [SbProductController::class, 'bulkSelectedTemporaryReject'])->name('sb-products.bulk-selected-temporary-reject');
            Route::post('sb-products/bulk-filtered-permanent-reject', [SbProductController::class, 'bulkFilteredPermanentReject'])->name('sb-products.bulk-filtered-permanent-reject');
            Route::get('sb-products/{id}/check-duplicates', [SbProductController::class, 'checkDuplicates'])->name('sb-products.check-duplicates');
            Route::post('sb-products/{id}/join', [SbProductController::class, 'join'])->name('sb-products.join');
            Route::post('sb-products/{id}/un-join', [SbProductController::class, 'unJoin'])->name('sb-products.un-join');
            Route::post('sb-products/{id}/create-join-check', [SbProductController::class, 'createJoinCheck'])->name('sb-products.create-join-check');
            Route::post('sb-products/search-guaranty', [SbProductController::class, 'searchGuaranty'])->name('sb-products.search-guaranty');
            Route::get('sb-products/{id}/get-c-fields', [SbProductController::class, 'getCFields'])->name('sb-products.get-c-fields');
            Route::get('sb-products/{id}/get-sb-map-attributes', [SbProductController::class, 'getSbMapAttributes'])->name('sb-products.get-sb-map-attributes');
            Route::get('sb-products/{id}/get-attributes', [SbProductController::class, 'getAttributes'])->name('sb-products.get-attributes');

            Route::get('sb-products/crawl-resource/{category_id}', [SbProductController::class, 'getCrawlResource']);

            /* productBotManagement --------------------------------------------------------------------------------------------------------------*/
            Route::resource('product-bot-readers', ProductBotReaderController::class)->except('show');
            Route::post('product-bot-readers/read', [ProductBotReaderController::class, 'read'])->name('product-bot-readers.read');
            Route::resource('sellers-products', SellerProductController::class)->except('show');
            Route::post('sellers-products/b-change-status', [SellerProductController::class, 'bChangeStatus'])->name('sellers-products.b-change-status');

            Route::resource('select-products', SelectProductController::class)->except('show');
            Route::post('select-products/{id}/select', [SelectProductController::class, 'Select'])->name('select-products.select');
            Route::post('select-products/b-select', [SelectProductController::class, 'bSelect'])->name('select-products.b-select');

            Route::resource('possibility-products', PossibilityProductController::class)->except('show');
            Route::get('possibility-products/smart-suggestions', [PossibilityProductController::class, 'smartSuggestions'])->name('possibility-products.smart-suggestions');
            Route::post('possibility-products/{id}/reject', [PossibilityProductController::class, 'reject'])->name('possibility-products.reject');
            Route::post('possibility-products/{id}/approve', [PossibilityProductController::class, 'approve'])->name('possibility-products.approve');
            Route::post('possibility-products/{id}/connect', [PossibilityProductController::class, 'connect'])->name('possibility-products.connect');
            Route::post('possibility-products/b-approve', [PossibilityProductController::class, 'bApprove'])->name('possibility-products.b-approve');
            Route::post('possibility-products/b-reject', [PossibilityProductController::class, 'bReject'])->name('possibility-products.b-reject');
            Route::get('possibility-products/{id}/check-duplicates', [PossibilityProductController::class, 'checkDuplicates'])->name('possibility-products.check-duplicates');

            Route::resource('create-products', CreateProductController::class)->except('show', 'edit');
            Route::post('create-products/download-images', [CreateProductController::class, 'downloadImages'])->name('download-images');
            Route::post('create-products/{id}/assignment', [CreateProductController::class, 'assignment'])->name('select-products.assignment');
            Route::post('create-products/b-assignment', [CreateProductController::class, 'bAssignment'])->name('select-products.b-assignment');

            Route::resource('assignment-products', AssignmentProductController::class)->except('show');
            Route::post('assignment-products/{id}/assign', [AssignmentProductController::class, 'assign'])->name('assignment-products.assign');
            Route::post('assignment-products/b-assign', [AssignmentProductController::class, 'bAssign'])->name('assignment-products.b-assign');

            Route::resource('complete-products', CompleteProductController::class)->except('show');
            Route::post('complete-products/{id}/complete', [CompleteProductController::class, 'complete'])->name('complete-products.complete');


            /* messageManagement ----------------------------------------------------------------------------------------------------------------------*/
            Route::resource('messages', MessageController::class)->except('show');
            Route::post('messages/b-read', [MessageController::class, 'bRead'])->name('messages.b-read');
            Route::post('messages/b-unread', [MessageController::class, 'bUnread'])->name('messages.b-unread');

            Route::resource('comments', CommentController::class)->except('show');
            Route::post('comments/{id}/publish', [CommentController::class, 'publish'])->name('comments.publish');
            Route::post('comments/{id}/unpublish', [CommentController::class, 'unpublish'])->name('comments.unpublish');
            Route::post('comments/{id}/reply', [CommentController::class, 'reply'])->name('comments.reply');

            Route::resource('user-reports', UserReportController::class)->except('show');
            Route::post('user-reports/b-done', [UserReportController::class, 'bDone'])->name('user-reports.b-done');

            Route::resource('violations', ViolationController::class)->except('show');

            /* financialManagement --------------------------------------------------------------------------------------------------------------------*/
            Route::resource('orders', OrderController::class)->except('show');
            Route::resource('invoices', InvoiceController::class)->except('show');

            Route::post('update-invoice-seen', [InvoiceController::class,'updateInvoiceSeen']);
            Route::post('update-payment-seen', [SellerPaymentController::class,'updatePaymentSeen']);

            Route::resource('seller-services', SellerServiceController::class)->except('show');
            Route::post('seller-services/{id}/publish', [SellerServiceController::class,'publish'])->name('seller-services.publish');
            Route::resource('discount-code-logs', DiscountCodeLogController::class)->only('index');
            Route::resource('discount-codes', DiscountCodeController::class)->except('show');
            Route::post('discount-codes/{id}/publish', [DiscountCodeController::class,'publish'])->name('discount-codes.publish');
            Route::resource('seller-bank-services', SellerBankServiceController::class)->except('show');
            Route::post('seller-bank-services/{id}/publish', [SellerBankServiceController::class,'publish'])->name('seller-bank-services.publish');
            Route::resource('seller-payments', SellerPaymentController::class)->except('show');
            Route::post('seller-payments/{id}/publish', [SellerPaymentController::class,'publish'])->name('seller-payments.publish');

            Route::resource('transactions', TransactionController::class)->except('show');
            Route::post('orders/bdestroy', [OrderController::class, 'bDestroy'])->name('orders.b-destroy');

            Route::resource('payments', PaymentController::class)->except('show');
            Route::post('payments/{id}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
            Route::post('payments/bdestroy', [PaymentController::class, 'bDestroy'])->name('payments.b-destroy');
            Route::post('payments/bapprove', [PaymentController::class, 'batchApprove'])->name('payments.bapprove');
            Route::post('payments/breject', [PaymentController::class, 'batchReject'])->name('payments.breject');
            Route::post('payments/bpending', [PaymentController::class, 'batchPending'])->name('payments.bpending');

            // banner-services ------------------------------------------------------------------------------------------------------------------------*/
            Route::get('/banner-services/{any}', [BannerServiceController::class, 'home'])->where('any', '.*');

            // membership-services --------------------------------------------------------------------------------------------------------------------*/
            Route::get('/membership-services/{any}', [MembershipServiceController::class, 'home'])->where('any', '.*');

            // sales-experts --------------------------------------------------------------------------------------------------------------------------*/
            Route::get('/sales-experts{any}', [SalesExpertController::class, 'home'])->where('any', '.*');

            // CRM ------------------------------------------------------------------------------------------------------------------------------------*/
            Route::get('/crm/spa/{any}', [CrmController::class, 'home'])->where('any', '.*');
            Route::get('crm', [CrmController::class, 'index'])->name('crm.index');
            Route::post('crm/{id}/update-store-colors', [CrmController::class, 'updateStoreColors'])->name('crm.update-store-colors');
            Route::post('crm/{id}/update-store-tags', [CrmController::class, 'updateStoreTags'])->name('crm.update-store-tags');
            Route::post('crm/{id}/update-sales-expert-comment', [CrmController::class, 'updateSalesExpertComment'])->name('crm.update-sales-expert-comment');
            Route::get('crm/{id}/membership-services', [CrmController::class, 'membershipServices'])->name('crm.membership-services');
            Route::get('crm/{id}/banner-services', [CrmController::class, 'bannerServices'])->name('crm.banner-services');
            Route::get('crm/{id}/store-relations', [CrmController::class, 'StoreRelations'])->name('crm.store-relations');
            Route::get('crm/{id}/store-relations2', [CrmController::class, 'StoreRelations2'])->name('crm.store-relations2');
            Route::post('crm/{id}/membership-service-get-start-at', [CrmController::class, 'membershipServiceGetStartAt'])->name('crm.membership-service-get-start-at');
            Route::post('crm/b-send-message', [CrmController::class, 'bSendMessage'])->name('crm.b-send-message');
            Route::post('crm/change-blacklist-status', [CrmController::class, 'changeBlacklistStatus'])->name('crm.change-blacklist-status');
            Route::get('crm/statistics/fetch', [CrmController::class, 'statisticsFetch'])->name('crm.statistics.fetch');
            Route::get('store-relations', [StoreRelationController::class, 'index'])->name('store-relations.index');

            // VOIP ----------------------------------------------------------------------------------------------------------*/
            Route::post('voip/token', [VoipController::class, 'setToken'])->name('voip.set-token');

            Route::resource('store-relations', StoreRelationController::class)->except('show', 'edit', 'create', 'index');
            Route::resource('store-relations2', StoreRelation2Controller::class)->except('show', 'edit', 'create', 'index');

            /* linkManagement -------------------------------------------------------------------------------------------------------------------------*/
            Route::resource('links', LinkController::class)->except('show');
            Route::post('links/{id}/publish', [LinkController::class, 'publish'])->name('links.publish');
            Route::post('links/bdestroy', [LinkController::class, 'bDestroy'])->name('links.b-destroy');
            Route::post('links/bpublish', [LinkController::class, 'bPublish'])->name('links.b-publish');
            Route::post('links/bunpublish', [LinkController::class, 'bUnpublish'])->name('links.b-unpublish');

            Route::resource('link-categories', LinkCategoryController::class)->except('show');
            Route::post('link-categories/{id}/publish', [LinkCategoryController::class, 'publish'])->name('link-categories.publish');
            Route::post('link-categories/bdestroy', [LinkCategoryController::class, 'bDestroy'])->name('link-categories.b-destroy');
            Route::post('link-categories/bpublish', [LinkCategoryController::class, 'bPublish'])->name('link-categories.b-publish');
            Route::post('link-categories/bunpublish', [LinkCategoryController::class, 'bUnpublish'])->name('link-categories.b-unpublish');


            /* baseInformation ------------------------------------------------------------------------------------------------------------------------*/
            Route::resource('memberships', MembershipController::class)->except('show');
            Route::post('memberships/{id}/publish', [MembershipController::class, 'publish'])->name('memberships.publish');
            Route::post('memberships/bdestroy', [MembershipController::class, 'bDestroy'])->name('memberships.b-destroy');
            Route::post('memberships/bpublish', [MembershipController::class, 'bPublish'])->name('memberships.b-publish');
            Route::post('memberships/bunpublish', [MembershipController::class, 'bUnpublish'])->name('memberships.b-unpublish');

            Route::resource('banners', BannerController::class)->except('show');
            Route::post('banners/{id}/publish', [BannerController::class, 'publish'])->name('banners.publish');
            Route::post('banners/bdestroy', [BannerController::class, 'bDestroy'])->name('banners.b-destroy');
            Route::post('banners/bpublish', [BannerController::class, 'bPublish'])->name('banners.b-publish');
            Route::post('banners/bunpublish', [BannerController::class, 'bUnpublish'])->name('banners.b-unpublish');

            Route::resource('states', StateController::class)->except('show');
            Route::post('states/{id}/publish', [StateController::class, 'publish'])->name('states.publish');
            Route::post('states/bdestroy', [StateController::class, 'bDestroy'])->name('states.b-destroy');
            Route::post('states/bpublish', [StateController::class, 'bPublish'])->name('states.b-publish');
            Route::post('states/bunpublish', [StateController::class, 'bUnpublish'])->name('states.b-unpublish');

            Route::resource('cities', CityController::class)->except('show');
            Route::post('cities/{id}/publish', [CityController::class, 'publish'])->name('cities.publish');
            Route::post('cities/bdestroy', [CityController::class, 'bDestroy'])->name('cities.b-destroy');
            Route::post('cities/bpublish', [CityController::class, 'bPublish'])->name('cities.b-publish');
            Route::post('cities/bunpublish', [CityController::class, 'bUnpublish'])->name('cities.b-unpublish');

            Route::resource('banks', BankController::class)->except('show');
            Route::post('banks/{id}/publish', [BankController::class, 'publish'])->name('banks.publish');
            Route::post('banks/bdestroy', [BankController::class, 'bDestroy'])->name('banks.b-destroy');
            Route::post('banks/bpublish', [BankController::class, 'bPublish'])->name('banks.b-publish');
            Route::post('banks/bunpublish', [BankController::class, 'bUnpublish'])->name('banks.b-unpublish');

            /* cacheManagement ------------------------------------------------------------------------------------------------------------------------*/
            Route::resource('cachekeys', CacheKeyController::class)->except(['show', 'create', 'edit']);
            Route::post('cachekeys/bdestroy', [CacheKeyController::class, 'bDestroy'])->name('cachekeys.b-destroy');

            Route::get('cachekeys/delete-full', [CacheKeyController::class, 'deleteFull'])->name('cachekeys.delete-full');
            Route::get('cachekeys/delete-current', [CacheKeyController::class, 'deleteCurrent'])->name('cachekeys.delete-current');

            Route::get('cachekeys/delete-widgets', [CacheKeyController::class, 'deleteWidgets'])->name('cachekeys.delete-widgets');
            Route::get('cachekeys/delete-pages', [CacheKeyController::class, 'deletePages'])->name('cachekeys.delete-pages');
            Route::get('cachekeys/delete-sitemaps', [CacheKeyController::class, 'deleteSitemaps'])->name('cachekeys.delete-sitemaps');
            Route::post('cachekeys/{page_id}', [CacheKeyController::class, 'deletePage'])->name('cachekeys.delete-page');


            Route::resource('files', FileController::class)->except('show', 'edit', 'create');


            // documents ---------------------------------------------------------------------------------------------------------
            Route::resource('documents', DocumentController::class)->only(['index', 'destroy']);
            Route::get('documents/user/{user}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
            Route::post('documents/user/store', [DocumentController::class, 'store'])->name('documents.store');
            Route::patch('documents/reject', [DocumentController::class, 'reject'])->name('documents.reject');
            Route::patch('documents/approve', [DocumentController::class, 'approve'])->name('documents.approve');
            Route::get('documents/image/{id}', [DocumentController::class, 'image'])->name('documents.image');

            // logos ---------------------------------------------------------------------------------------------------------
            Route::resource('logos', LogoController::class)->only(['index', 'destroy']);
            Route::post('logos/user/store', [LogoController::class, 'store'])->name('logos.store');
            Route::patch('logos/reject', [LogoController::class, 'reject'])->name('logos.reject');
            Route::patch('logos/approve', [LogoController::class, 'approve'])->name('logos.approve');

            // locations ---------------------------------------------------------------------------------------------------------
            Route::resource('locations', LocationController::class)->only(['index', 'destroy']);
            Route::post('locations/user/store', [LocationController::class, 'store'])->name('locations.store');
            Route::patch('locations/reject', [LocationController::class, 'reject'])->name('locations.reject');
            Route::patch('locations/approve', [LocationController::class, 'approve'])->name('locations.approve');

            // branches ---------------------------------------------------------------------------------------------------------
            Route::resource('branches', BranchesController::class)->only(['index', 'destroy']);
            Route::post('branches/user/store', [BranchesController::class, 'store'])->name('branches.store');
            Route::patch('branches/reject', [BranchesController::class, 'reject'])->name('branches.reject');
            Route::patch('branches/approve', [BranchesController::class, 'approve'])->name('branches.approve');


            // careers ---------------------------------------------------------------------------------------------------------
            Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
            Route::get('/careers/{id}', [CareerController::class, 'show'])->name('careers.show');
            Route::post('/careers/approve', [CareerController::class, 'approve'])->name('careers.approve');
            Route::post('/careers/reject', [CareerController::class, 'reject'])->name('careers.reject');
            Route::post('/careers/archive', [CareerController::class, 'archive'])->name('careers.archive');
            Route::post('/careers/unarchive', [CareerController::class, 'unarchive'])->name('careers.unarchive');
            Route::delete('/careers/{id}', [CareerController::class, 'destroy'])->name('careers.destroy');

            // TicketingGroup --tickets ---------------------------------------------------------------------------------------------------------
            Route::get('/ticketing-groups', [TicketingGroupController::class, 'index'])->name('ticketing-groups.index');
            Route::post('/ticketing-group/{id}/edit', [TicketingGroupController::class, '_edit'])->name('ticketing-group.edit');
            Route::post('/ticketing-group/store', [TicketingGroupController::class, 'store'])->name('ticketing-group.store');
            Route::delete('/ticketing-group/{id}', [TicketingGroupController::class, 'destroy'])->name('ticketing-group.destroy');


            Route::get('/tickets', [TicketController::class, 'index'])->name('ticket.index');//here

            Route::get('/ticket/{ticket_id}/messages', [TicketController::class, 'messages']);//ok
            Route::post('/ticket/{ticket_id}/status', [TicketController::class, 'status']);//here
            Route::post('/ticket/{ticket_id}/refer', [TicketController::class, 'refer']);//here
            Route::post('/ticket/{ticket_id}/reply', [TicketController::class, 'reply']);//here
            Route::delete('/ticket/{ticket_id}', [TicketController::class, 'destroy']);//ok

            // reports ---------------------------------------------------------------------------------------------------------
            Route::resource('/report-settings', ReportSettingsController::class)->except('show', 'create');;
            Route::post('/report-settings/{id}/publish', [ReportSettingsController::class, 'publish'])->name('report-settings.publish');;
            Route::get('/reports/tech-workers', [ReportController::class, 'techWorkers'])->name('reports.tech-workers');
            Route::get('/reports/tech-workers-chart', [ReportController::class, 'techWorkersChart'])->name('reports.tech-workers-chart');
            Route::get('/reports/tech-workers-my-chart', [ReportController::class, 'techWorkersMyChart'])->name('reports.tech-workers-my-chart');
            Route::get('/reports/sale-workers', [ReportController::class, 'saleWorkers'])->name('reports.sale-workers');
            Route::get('/reports/sales-chart', [ReportController::class, 'salesChart'])->name('reports.sales-chart');

            // Wallets ---------------------------------------------------------------------------------------------------------
            Route::patch('wallets', [WalletController::class, 'update'])->name('wallets.update');

            /* migration ------------------------------------------------------------------------------------------------------------------------------*/
            Route::get('migration', [_MigrationController::class, 'index'])->name('migration.index');
            Route::post('migration/start', [_MigrationController::class, 'start'])->name('migration.start');
            Route::post('migration/make-update', [_MigrationController::class, 'makeUpdate'])->name('migration.make-update');

            Route::post('calculate-end-at', [HomeController::class, 'calculateEndAt'])->name('calculate-end-at');

            Route::get('logout', [HomeController::class, 'logout'])->name('logout');

            // Read
            Route::get('read', [ReadController::class, 'index'])->name('read.index');
            // Digikala --------------------------------------------------------------------------------------------------------
            Route::group(['prefix' => 'digikala', 'as' => 'digikala.', 'namespace' => 'Admin'], function () {
                Route::get('category-links', [DigikalaController::class, 'getCategoryLinks'])->name('get-category-links');
                Route::post('category-links', [DigikalaController::class, 'setCategoryLinks'])->name('set-category-links');
                Route::get('products-detail', [DigikalaController::class, 'getProductsDetail'])->name('get-products-detail');
                Route::post('products-detail', [DigikalaController::class, 'setProductsDetail'])->name('set-products-detail');
            });

            // Laboratory Metas ------------------------------------------------------------------------------------------------
            Route::get('/laboratory/accessibility', [AdminLaboratoryAccessibilityController::class, 'index'])->name('laboratory.accessibility.index');
            Route::post('/laboratory/accessibility/run', [AdminLaboratoryAccessibilityController::class, 'run'])->name('laboratory.accessibility.run');

            // Laboratory Metas ------------------------------------------------------------------------------------------------
            Route::get('/laboratory/metas', [AdminLaboratoryMetasController::class, 'index'])->name('laboratory.metas.index');
            Route::post('/laboratory/metas/test', [AdminLaboratoryMetasController::class, 'test'])->name('laboratory.metas.test');
            Route::post('/laboratory/metas/run', [AdminLaboratoryMetasController::class, 'run'])->name('laboratory.metas.run');

            // Laboratory Find & Replace ---------------------------------------------------------------------------------------
            Route::get('/laboratory/find-replace', [AdminLaboratoryFindReplaceController::class, 'index'])->name('laboratory.find-replace.index');
            Route::post('/laboratory/find-replace/test', [AdminLaboratoryFindReplaceController::class, 'test'])->name('laboratory.find-replace.test');
            Route::post('/laboratory/find-replace/run', [AdminLaboratoryFindReplaceController::class, 'run'])->name('laboratory.find-replace.run');

            // Laboratory Keyword Research -------------------------------------------------------------------------------------
            Route::get('/laboratory/google-research', [AdminLaboratoryKeywordResearchController::class, 'index'])->name('laboratory.keyword-research.index');
            Route::post('/laboratory/google-research/get-data', [AdminLaboratoryKeywordResearchController::class, 'getDataFromGoogle'])->name('laboratory.keyword-research.get-data');
            Route::post('/laboratory/google-suggestions/store', [AdminLaboratoryKeywordResearchController::class, 'createSuggestion'])->name('laboratory.keyword-research.store');
            Route::post('/laboratory/google-suggestions/destroy/{id}', [AdminLaboratoryKeywordResearchController::class, 'destroySuggestion'])->name('laboratory.keyword-research.delete');

            // Sms Log -------------------------------------------------------------------------------------
            Route::get('/sms-logs', [SmsLogController::class, 'index'])->name('sms-logs.index');
            Route::delete('/sms-logs/delete/{month}', [SmsLogController::class, 'deleteByMonth'])->name('sms-logs.delete');

            // Footer -------------------------------------------------------------------------------------
            Route::get('/footer/items', [FooterItemController::class, 'index'])->name('footer.items');
            Route::put('/footer/items/{id}', [FooterItemController::class, 'update'])->name('footer.items.update');

            // Remote Panel -------------------------------------------------------------------------------------
            Route::get('/crawler/bots', [CrawlerController::class, 'bots'])->name('crawler.bots');
            Route::get('/sb-categories/{bot}', [CrawlerController::class, 'categories'])->name('crawler.categories');
            Route::get('/crawler/products/{bot}', [CrawlerController::class, 'products'])->name('crawler.products');

            // Prompts
            Route::get('prompts', [PromptController::class, 'index'])->name('prompts.index');
            Route::post('prompts', [PromptController::class, 'store'])->name('prompts.store');
            Route::delete('prompts/{prompt}', [PromptController::class, 'destroy'])->name('prompts.destroy');

            Route::post('prompts/test', [PromptController::class, 'test']);

            // CrawlResource
            Route::get('crawl-resources', [CrawlResourcesController::class, 'index'])->name('crawl.resources.index');
            Route::post('crawl-resources', [CrawlResourcesController::class, 'store']);
            Route::delete('crawl-resources/{crawlResource}', [CrawlResourcesController::class, 'destroy']);
            Route::get('crawl-resources/test', [CrawlResourcesController::class, 'crawlRequestTest']);

            // CrawlRequest
            Route::get('crawl-request/step-one', [CrawlRequestController::class, 'crawlRequestStepOne']);
            Route::get('crawl-request/step-two', [CrawlRequestController::class, 'crawlRequestStepTwo']);
 
         
        });

        Route::get('/admin', [HomeController::class, 'index'])->name('admin.index');
    }

}
