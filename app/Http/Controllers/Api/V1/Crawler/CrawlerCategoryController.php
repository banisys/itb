<?php

namespace App\Http\Controllers\Api\V1\Crawler;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Crawler\CrawlerCategoryRequest;
use App\Http\Resources\Crawler\CrawlerCategoryResource;
use App\Models\SbBot as CrawlerBot;
use App\Models\Crawler\CrawlerCategory;
use App\Services\Crawler\CrawlerCategoryService;
use App\Services\Crawler\CrawlerService;
use Illuminate\Http\Request;


class CrawlerCategoryController extends Controller
{
    public function __construct(private CrawlerCategoryService $crawlerCategoryService, private CrawlerService $crawlerService)
    {
    }

    public function index()
    {
        $this->authorize('_list', CrawlerCategory::class);

        return $this->crawlerCategoryService->list();
    }

    public function store(CrawlerCategoryRequest $request)
    {
        $this->authorize('create', CrawlerCategory::class);

        $category = $this->crawlerCategoryService->store($request);

        return CrawlerCategoryResource::make($category);
    }

    public function getCategoryProductFromCrawler(CrawlerCategory $category)
    {
        return $this->crawlerService->getCategoryProducts($category);
    }

    public function storeProductsFromCrawler(CrawlerCategory $category)
    {
        return $this->crawlerService->storeCategoryProducts($category);
    }

    public function updateStatus(Request $request)
    {
        $this->authorize('update', CrawlerCategory::class);

        $request->validate([
            'categoriyIds' => 'required|array',
            'status' => 'required',
        ]);

        foreach ($request['categoriyIds'] as $id) {
            CrawlerCategory::where('id', $id)->update([
                'status' => $request['status']
            ]);
        }

        return response()->json(['message' => "status updated successfully"]);
    }

    public function fetch(CrawlerCategoryRequest $request)
    {
        $bot = CrawlerBot::with(['seller'])->find($request->input('bot_id'));
        return $this->crawlerService->storeCategories($bot, $request->input('cleanup', true));
    }

    public function destroy(CrawlerCategory $category)
    {
        $this->authorize('delete', CrawlerCategory::class);

        if ($this->crawlerCategoryService->destroy($category)) {
            return response()->json(['message' => __('crawler.delete.success', ['model_name' => trans('crawler.models.CrawlerBot')])]);
        }

        return response()->json(['message' => __('crawler.delete.fail', ['model_name' => trans('crawler.models.CrawlerBot')])]);
    }

    public function update(CrawlerCategoryRequest $request, CrawlerCategory $category)
    {
        $this->authorize('update', CrawlerCategory::class);

        $this->crawlerCategoryService->update($request, $category);

        return CrawlerCategoryResource::make($category->fresh());
    }

    public function updateAllStatus(CrawlerCategoryRequest $request)
    {
        $this->authorize('update', CrawlerCategory::class);

        CrawlerCategory::where('bot_id', $request->bot_id)
            ->when($request->category_ids, function ($q) use ($request) {
                $q->whereIn('id', $request->category_ids);
            })
            ->update(['status' => $request->status]);

        return response('updated!');
    }


    public function destroyAll(CrawlerCategoryRequest $request)
    {
        $this->authorize('delete', CrawlerCategory::class);

        CrawlerCategory::where('bot_id', $request->bot_id)
            ->when($request->category_ids, function ($query) use ($request) {
                $query->whereIn('id', $request->category_ids);
            })
            ->delete();

        return response('deleted!');
    }

    public function getCrawledProducts(CrawlerCategory $category)
    {
        $bot = $category->bot;
        return $this->crawlerService->getCrawledProductsByCategories($bot, $category);
    }

    public function storeCrawledProducts(CrawlerCategory $category)
    {
        $bot = $category->bot;
        return $this->crawlerService->storeCrawledProductsByCategories($bot, $category);
    }
}
