<?php

namespace App\Http\Controllers\Site;

use App\Models\ContactSubject;
use App\Helpers\ModuleHelper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Models\Page;
use App\Models\SiteFaq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Class SiteFaqController
 * @package App\Http\Controllers\Site
 */

class SiteFaqController extends SiteController
{
    use GetCategoriesTrait;
    use GetGuarantiesTrait;
    use GetActiveSellersCountTrait;
    /**
     * @param Request $request
     * @return View
     */
    public function faqs(Request $request)
    {
        // Canonical
        $canonical = Str::lower(route('site.faqs'));
        $faqs = SiteFaq::whereStatus('p')->whereNotNull('answer')->where('answer','<>','')
            ->with([
                'creator' => function($query) {
                    $query->select('id','name');
                }, 'subject'
            ])
            ->get();
        $mainEntity = [];
        foreach ($faqs as $faq){
            $mainEntity[] = (object) [
                '@type' => 'Question',
                'name' => $faq->question,
                'acceptedAnswer' => [
                    '@type' =>'Answer',
                    'text' => $faq->answer
                ]
            ];
        }
        $faqs_json_data = (object) [
          '@context' =>'https://schema.org',
          '@type' => 'FAQPage',
          'mainEntity' => $mainEntity
        ];
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.faqs', $params);
        // Get route
        $route = Route::current();
        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {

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
        $data['faqs_json_data'] = json_encode($faqs_json_data);
        $data['canonical'] = $canonical;
        $data['faqs'] = $faqs;
        $data['route'] = $route;
        $data['options'] = [
            'subjects' => ContactSubject::whereStatus(1)->get()->toArray(),
        ];
        if (!$data)
            abort(404);
        if ($data){
            $data['modules'] = ModuleHelper::filterModules($data['modules']);
        }
        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->GetActiveSellersCount();
        $data['guaranties_count'] = $this->GetGuarantiesCount();
        $data['user'] = Auth::user() ? Auth::user() : null;
        return view('site.site-faqs',$data);
    }
}
