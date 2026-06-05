<?php

namespace App\Http\Controllers\Site;

use App\Helpers\ModuleHelper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetItTakhfifBannersTrait;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Class CyberMondayController
 * @package App\Http\Controllers\Site
 */
class CyberMondayController extends SiteController
{

    use GetCategoriesTrait;
    use GetGuarantiesTrait;
    use GetActiveSellersCountTrait;
    use GetItTakhfifBannersTrait;


    /**
     * @param Request $request
     * @return View|null
     */
    public function index(Request $request): View|null
    {
        $route = Route::current();

        // Load page
        $page = Page::where('route_uri', $route->uri)->first();
        if (!$page)
            return null;

        // Load modules
        $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

        $data = [
            'route' => $route,
            'page' => $page,
            'modules' => $modules,
            'it_takhfif_banners' => $this->getItTakhfifBanners($page->id),
        ];

        return view('site.cyber-monday', $data);
    }

}
