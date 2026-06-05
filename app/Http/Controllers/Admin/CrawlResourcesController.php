<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Models\Category;
use App\Models\CrawlResource;
use App\Services\Crawler\CrawlerService;
use Illuminate\Http\Request;

class CrawlResourcesController extends AdminController
{

    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            $resources = CrawlResource::with('categories')->orderBy('updated_at', 'desc')->paginate(50);

            return response($resources);
        }

        $allcategories = Category::select('id', 'name', 'parent_id', '_lft', '_rgt')
        ->orderBy('ordering', 'asc')
        ->get()
        ->toTree();

        return view('admin.sb-bots.crawl-resources', [
            'user' => auth()->user(),
            'allcategories' => $allcategories
        ]);
    }

    public function store(Request $request)
    {
        $resource = CrawlResource::updateOrCreate([
            'id' => $request->id,
        ], [
            'website' => $request->website,
            'params' => json_encode($request->params)
        ]);

        $resource->categories()->detach();

        foreach ($request->category_ids as $categoryId) {

            $resource->categories()->attach($categoryId);
        }

        return response(['message' => 'done!']);
    }

    public function destroy(CrawlResource $crawlResource)
    {
        $crawlResource->categories()->detach();
        $crawlResource->delete();

        return response(['message' => 'done!']);
    }

    public function crawlRequestTest(Request $request)
    {
        $params = CrawlResource::find($request->resource_id)->pluck('params');
        $params = json_decode($params->first(), true);
        $params['url'] = $request->productLink;

        $crawlerService = new CrawlerService();

        $returnValue = $crawlerService->send(
            config('crawler.host') . '/product',
            config('crawler.token'),
            $params,
        );

        return $returnValue['result'];
    }

}
