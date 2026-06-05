<?php

namespace App\Http\Controllers\Site;

use App\Models\ContactFaq;
use App\Helpers\ModuleHelper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Models\Page;
use App\Rules\XSS;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Class ContactUsController
 * @package App\Http\Controllers\Site
 */

class ContactUsController extends SiteController
{
    use GetCategoriesTrait;
    use GetGuarantiesTrait;
    use GetActiveSellersCountTrait;

    /**
     * @param Request $request
     * @return View
     */
    public function contact(Request $request): View
    {

        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.contact1', $params);
        // Canonical
        $canonical = Str::lower(route('site.contact1'));

        $mergeData = [
            'canonical' => $canonical,
            'route' => Route::current(),
        ];
        // Get route
        $route = Route::current();
        if ($route->uri == '_21.aspx'){
            return redirect(route('site.contact1'),301);
        }
        // Load page component
        $data = Cache::remember($cache_key, $this->cachetime_page, function () use ($cache_key, $route) {

            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // Return
            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });

        if (!$data)
            abort(404);

        if ($data){
            $data['modules'] = ModuleHelper::filterModules($data['modules']);
        }
        // This needed for filtering only modules for current user and by random
        $data['route'] = $route;
        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->GetActiveSellersCount();
        $data['guaranties_count'] = $this->GetGuarantiesCount();
        $data['user'] = Auth::user() ? Auth::user() : null;
        return view('site.contact-us',$data,$mergeData);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function storeFaq(Request $request): JsonResponse
    {
        $validateArray = [
            'question' => 'required|min:20',
        ];
        if ($request->email){
            $validateArray['email'] = 'email';
        }
        if ($request->tel){
            $validateArray['tel'] = ['digits:11', new XSS()];
        }
        $request->validate($validateArray);
        $user = Auth::user();
        ContactFaq::create([
            'question' => $request->question,
            'email' => $request->email ? $request->email : null,
            'tel' => $request->tel ? $request->tel : null,
            'questioner_id' => $user ? $user->id : null
        ]);

        return response()->json([], 200);
    }
}
