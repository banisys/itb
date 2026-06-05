<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\BotRequest;
use App\Lib\PythonCrawler;
use App\Lib\Traits\GetOptionsTrait;
//use App\Lib\Traits\IndexQueryTrait;
use App\Models\Bot;
use App\Models\PythonBot;
use App\Repositories\Admin\BotRepository;
use App\Repositories\Admin\BotSelectorRepository;
use App\Repositories\Admin\SellerRepository;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

/**
 * Class PythonBotController
 * @package App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin
 * November 04, 2023
 */
class PythonBotController extends Controller
{

    use GetOptionsTrait;
    //use IndexQueryTrait;

    /**
     * @var BotRepository
     */
    private BotRepository $bot;

    /**
     * @var SellerRepository
     */
    private SellerRepository $seller;

    /**
     * @var BotSelectorRepository
     */
    private BotSelectorRepository $botSelector;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\PythonBot';

    public function __construct(
        BotRepository $botRepository,
        BotSelectorRepository $botSelectorRepository,
        SellerRepository $sellerRepository
    )
    {
        $this->bot = $botRepository;
        $this->botSelector = $botSelectorRepository;
        $this->seller = $sellerRepository;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     * January 13, 2024
     */
    public function index(Request $request): JsonResponse
    {
        Log::info('PythonBotController: index!');

        // Check authorization
        $this->authorize('_list', PythonBot::class);

        // before
        $this->preIndexQuery($request, $per_page, $sort_field, $sort_direction, $q);

        // filters
        $user_id = $request->input('user_id', null);
        $currency = $request->input('currency', null);
        $status = $request->input('status', null);
        $active = $request->input('active', null);
        $is_ssr = $request->input('is_ssr', null);
        $processing = $request->input('processing', null);
        $check_bot_status = $request->input('check_bot_status', null);

        // collection
        $bots = PythonBot::with([
            'user' => function ($query) {
                $query->select('id', 'name');
            },
            'user.seller' => function ($query) {
                $query->select('id', 'user_id', 'store_name', 'website');
            },
            'selectors',
            'selectors.selectorType' => function ($query) {
                $query->select('id', 'title', 'fa_title');
            },
            'errorLogs'
        ])
            ->searchId($q)
            ->search($q)
            ->filterUser($user_id)
            ->filterCurrency($currency)
            ->filterStatus($status)
            ->filterActive($active)
            ->filterIsSsr($is_ssr)
            ->filterProcessing($processing)
            ->filterCheckBotStatus($check_bot_status)
            ->orderBy($sort_field, $sort_direction)
            ->paginate($per_page);


        // after
        $this->postIndexQuery($bots);

        // return
        return response()->json(['results' => $bots], 200);
    }

    private function getUserId($sellerId)
    {
        $seller = $this->seller->getById($sellerId, [], false, ['id', 'user_id']);
        if ($seller) {
            return $seller->user_id;
        }
        return null;
    }

    /**
     * Store a newly created resource in storage.
     * @throws AuthorizationException
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', $this->model_name);
        $data = $request->only([
            'seller_id', 'currency', 'period',
            'comment', 'user_agent_id',
            'is_ssr', 'status', 'robots_url',
            'website_category_pre_path',
            'website_product_pre_path',
            'price_decimal_separator',
            // 'csr_per_second_requests',
            // 'ssr_per_second_requests',
            // 'csr_per_minute_requests',
            // 'ssr_per_minute_requests',
            // 'csr_per_hour_requests',
            // 'ssr_per_hour_requests',
        ]);
        $data['user_id'] = $this->getUserId($data['seller_id']);
        unset($data['seller_id']);
        $bot = $this->bot->store($data);

        if ($request->selectors) $bot->updateSelectors($request->selectors);
        return response()->json(['id' => $bot->id, 'message' => 'bot created successfully'], 200);
    }

    public function homePageCrawl(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('recrawl', $this->model_name);

        $botId = $request->bot_id;
        if (!$botId) return response()->json(['message' => 'لطفا شناسه ربات سایت خوان را ارسال کنید'], 422);

        $bot = $this->bot->getById($botId);
        if (!$bot) return response()->json(['message' => 'شناسه ربات ارسالی اشتباه است'], 422);

        $bot->check_bot_status = 'r';
        $bot->save();

        Artisan::call("z-python-bot:crawl-home-pages $botId 1");
        return response()->json(['message' => 'وبسایت موردنظر با موفقیت در صف کراول قرار گرفت'], 200);
    }

    private function checkUrl($data, $saveResult)
    {
        $botId = $data['botId'];
        $ssr = $data['is_ssr'] ?? null;
        $url = $data['url'];
        $siteLinkId = $data['site_link_id'] ?? null;
        $getLinks = $data['getLinks'];
        $bot = $this->bot->getById($botId, [
            'user' => function ($query) {
                $query->select('name', 'id');
            },
            'user.seller' => function ($query) {
                $query->select('store_name', 'id', 'user_id', 'website');
            }, 'selectors', 'selectors.selectorType'
        ]);
        if (!$bot) {
            return response()->json(['message' => 'bot_id is wrong!'], 422);
        }
        $domain = '';
        $protocol = 'https';
        if ($url) {
            $separateWebsite = explode('/', $url);
            $domain = $separateWebsite[2];
            $domain .= explode($domain, $url)[1];
            $protocol = str_replace(':', '', $separateWebsite[0]);
        } else {
            if ($bot->user->seller) {
                $website = $bot->user->seller->website;
                $separateWebsite = explode('/', $website);
                $domain = $separateWebsite[2];
                $protocol = str_replace(':', '', $separateWebsite[0]);
            }
        }
        if (trim($url == '' || $url == null)) {
            return response()->json(['message' => 'bot seller has not website'], 422);
        }
        if (!$ssr) $ssr = $bot->ssr;
        $selectors = $data['selectors'] ?? [];
        if (count($selectors)) {
            foreach ($selectors as $selectorKey => $selector) {
                $newSelector = $selector;
                $newSelector['selectorType'] = $selector['selector_type'];
                unset($newSelector['selector_type']);
                $selectors[$selectorKey] = $newSelector;
            }
        }
        $getData = [
            'url' => $url,
            'ssr' => $ssr,
            'bot' => $bot,
            'site_link_id' => $siteLinkId,
            'domain' => $domain,
            'protocol' => $protocol,
            'selectors' => count($selectors) ? $selectors : $bot->selectors,
            'get_links' => $getLinks ?? false,
            'own_link' => true
        ];

        $crawler = new PythonCrawler();

        return $crawler->getDataFromPython($getData, $saveResult);
    }

    public function botTest(Request $request): JsonResponse
    {

        $data = $request->only(['url', 'is_ssr', 'botId', 'getLinks', 'selectors', 'site_link_id']);
        $url = $data['url'];
        $botId = isset($data['botId']) ? $data['botId'] : null;

        if (trim($url == '' || $url == null)) {
            return response()->json(['message' => 'please send url'], 422);
        }

        if (trim($botId == '' || $botId == null)) {
            return response()->json(['message' => 'please send bot_id'], 422);
        }

        $result = $this->checkUrl($data, false);

        return response()->json(['data' => $result], 200);
    }

    /**
     * Display the specified resource.
     * @throws AuthorizationException
     */
    public function show(string $id): JsonResponse
    {
        $this->authorize('view', $this->model_name);
        $bot = (object)[
            'user_id' => '',
            'currency' => '',
            'period' => '',
            'comment' => '',
            'robots_url' => '',
            'website_category_pre_path' => '',
            'website_product_pre_path' => '',
            'user_agent_id' => '',
            'is_ssr' => false,
            'status' => 'p',
            'active' => false,
            // 'csr_per_second_requests' => '',
            // 'ssr_per_second_requests' => '',
            'csr_per_minute_requests' => '',
            'ssr_per_minute_requests' => '',
            'csr_per_hour_requests' => '',
            'ssr_per_hour_requests' => '',
            'selectors' => []
        ];
        if ($id > 0) {
            $bot = $this->bot->getById($id, [
                'selectors',
                'selectors.selectorType',
                'user' => function ($query) {
                    $query->select('id', 'name', 'role_id');
                },
                'user.seller' => function ($query) {
                    $query->select('id', 'store_name', 'user_id', 'website');
                },
                'user.seller.user' => function ($query) {
                    $query->select('id', 'name', 'role_id');
                }
            ]);
            $bot->seller_id = $bot->user->seller->id;
        }
        if (isset($bot->id)) request()->query->add(['seller_ids' => [$bot->seller_id]]);
        $userAgents = isset($bot->id) ? $this->getUserAgents(true) : [];
        $sellers = isset($bot->id) ? $this->getSellers(true) : [];
        $selectorTypes = $this->getSelectorTypes(true);

        return response()->json([
            'results' => [
                'bot' => $bot,
                'user_agents' => $userAgents,
                'sellers' => $sellers,
                'selector_types' => $selectorTypes
            ]
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     * @throws AuthorizationException
     */
    public function update(BotRequest $request, string $id): JsonResponse
    {
        $this->authorize('update', $this->model_name);
        $data = $request->only([
            'seller_id', 'currency',
            'period', 'comment', 'user_agent_id',
            'is_ssr', 'status', 'active', 'robots_url',
            'website_category_pre_path',
            'website_product_pre_path',
            'price_decimal_separator',
            'csr_per_second_requests',
            'ssr_per_second_requests',
            'csr_per_minute_requests',
            'ssr_per_minute_requests',
            'csr_per_hour_requests',
            'ssr_per_hour_requests',
        ]);

        if ($request->ids) {
            $this->bot->updateAllByIds($request->ids, $data);
        } else {
            if (isset($data['seller_id'])) {
                $data['user_id'] = $this->getUserId($data['seller_id']);
            }
            unset($data['seller_id']);
            $bot = $this->bot->update($id, $data);
            if ($request->selectors && $bot) $bot->updateSelectors($request->selectors);
        }
        return response()->json(['message' => 'bot updated successfully'], 200);
    }

    /**
     * Remove the specified resource from storage.
     * @throws AuthorizationException
     */
    public function destroy(string $id): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->bot->destroy($id);
            return response()->json(['message' => 'bot deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'bot not found!'], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroyAll(Request $request): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->bot->destroyAllSelected($request->ids);
            return response()->json(['message' => 'bot deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'bot not found!'], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function sync(Request $request)
    {
        $botUserIds = Bot::pluck('user_id')->toArray();
        $pythonBotUserIds = PythonBot::pluck('user_id')->toArray();
        $diff = array_diff($botUserIds, $pythonBotUserIds);

        foreach ($diff as $item) {
            $bot = Bot::where('user_id', $item)->first();

            PythonBot::create([
                'user_id' => $item,
                'currency' => $bot->currency,
                'period' => $bot->period,
                'status' => $bot->status,
                'active' => $bot->active,
                'comment' => $bot->comment,
            ]);
        }

        $bots = $this->bot;
        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;
        $bots = $bots->getPaginate($request->page_count ? $request->page_count : 10);

        return response($bots->toArray());
    }
}
