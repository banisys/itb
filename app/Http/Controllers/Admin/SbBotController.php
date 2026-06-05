<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Http\Requests\Admin\SbBotRequest;
use App\Lib\Traits\GetUserTrait;
use App\Models\Bot;
use App\Models\SbBot;
use App\Models\SbProduct;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\User;
use App\Services\AI\OpenAIService;
use App\Services\Crawler\CrawlerService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Class SbBotController
 * @package App\Http\Controllers\Admin
 */
class SbBotController extends AdminController
{
    use GetUserTrait;

    protected $model = 'App\Models\SbBot';

    protected CrawlerService $crawlerService;
    protected OpenAIService $openAIService;

    public function __construct(CrawlerService $crawlerService, OpenAIService $openAIService)
    {
        $this->crawlerService = $crawlerService;
        $this->openAIService = $openAIService;
    }


    public function test(Request $request)
    {
        $seller = new Seller();
        $seller->website = $request->website;
        $bot = new SbBot();
        $bot->params = $request->params;
        $bot->seller = $seller;
        $sample = $request->sample;
        $type = $request->type;
        switch ($type) {
            case 'category.product':
                $sample = $sample ? [$sample] : [];
                $requestBody = $this->crawlerService->getScrapCategoriesProductsRequestBody($bot, $sample);
                $url = $this->crawlerService->scrapydo_categories_products_uri;
                break;
            case 'price':
                $requestBody = $this->crawlerService->getPriceRequestBody($bot, $sample);
                $url = $this->crawlerService->price_url;
                break;
            case 'product':
                $requestBody = $this->crawlerService->getProductRequestBody($bot, $sample);
                $url = $this->crawlerService->product_url;
                break;
            default:
                $requestBody =  $this->crawlerService->getCategoryCrawlerRequestBody($bot);
                $url = $this->crawlerService->category_url;
        }
        $result = $this->crawlerService->send($url, $this->crawlerService->token, $requestBody);
        return response()->json($result);
    }


    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
            $q = $request->input('q', null);
            $status = $request->input('status', null);
            $state = $request->input('state', null);
            $cms = $request->input('cms', null);
            $per_page = Setting::get('back.perpage', 20);

            $sbBots = SbBot::select([
                'id',
                'crawler_type',
                'params',
                'user_id',
                'max_product_changes_count',
                'product_changes_count',
                'status',
                'state',
                'crawl_last_date',
                'total',
                'crawl_per_page',
                'crawl_current_page',
                'crawl_last_status',
                'crawl_last_message',
                'plugin_version',
                'processing',
            ])
                ->with([
                    'user' => function ($query) {
                        $query
                            ->select(['id'])
                            ->withCount(['sbProductsPending', 'sbProductsJoining']);
                    },
                    'user.bot' => function ($query) {
                        $query->select(['id', 'user_id', 'cms', 'currency', 'period']);
                    },
                    'user.seller' => function ($query) {
                        $query->select(['id', 'user_id', 'store_name', 'website', 'enamad_id']);
                    },
                    'user.seller.enamad',
                ])

                // filter on search q
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $q = '%' . $q . '%';
                            $query
                                ->whereHas('user.seller', function ($query) use ($q) {
                                    $query
                                        ->where('store_name', 'like', $q)
                                        ->orWhere('store_name_official', 'like', $q)
                                        ->orWhere('website', 'like', $q);
                                });
                        }
                    }
                })

                // filter on cms
                ->where(function ($query) use ($cms) {
                    if ($cms !== null) {
                        $query->whereHas('user.bot', function ($query) use ($cms) {
                            $query->where('cms', $cms);
                        });
                    }
                })

                // filter on status -> e, d, w, er
                ->where(function ($query) use ($status) {
                    if ($status !== null) {
                        if (in_array($status, ['e', 'd'])) {
                            $query->where('status', $status);
                        } elseif ($status === 'w') {
                            $query->where('processing', 1);
                        } elseif ($status === 'er') {
                            $query
                                ->whereNotNull('crawl_last_message')
                                ->where('crawl_last_message', '<>', '');
                        }
                    }
                })

                // filter on state -> c, r, s, j
                ->where(function ($query) use ($state) {
                    if ($state !== null) {
                        if (in_array($state, ['c', 'r', 's'])) {
                            $query
                                ->where(function ($query) {
                                    $query
                                        ->whereNull('crawl_last_message')
                                        ->orWhere('crawl_last_message', '');
                                })
                                ->where('status', 'e')
                                ->where('state', $state);
                        } elseif ($state === 'j') {
                            $query
                                ->where('status', 'e')
                                ->whereHas('user.sbProducts', function ($query) {
                                    $query->where('state', 'j');
                                });
                        }
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);

            foreach ($sbBots as $sbBot) {
                $sbBot->crawlLastDateFa();
                $sbBot->sbProductsCount();
                $sbBot->sbProductsSelectedCount();
                $sbBot->sbProductsReadyCount();
            }

            return $sbBots;
        }

        return view('admin.sb-bots.index',
            [
                'user' => Auth::user(),
            ]);
    }


    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        return [
            'user' => $this->getCurrentUser(),
        ];
    }


    /**
     * @return JsonResponse|View
     * @throws AuthorizationException
     */
    public function create(): View|JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        $request = Request::capture();
        if ($request->wantsJson()) {
            $store_id = $request->input('store_id', null);

            $user = User::select(['id'])
                ->with([
                    'seller' => function ($query) {
                        $query->select(['id', 'user_id', 'store_name', 'website']);
                    },
                    'seller.enamad',
                    'bot' => function ($query) {
                        $query->select(['id', 'user_id', 'cms', 'currency', 'period']);
                    },
                ])
                ->where('id', $store_id)
                ->first();

            if ($user->sbBot) {
                return response()->json([
                    'message' => 'فروشگاه ' . $user->seller->store_name . ' ربات سایت خوان دارد!',
                ], 422);
            }

            return response()->json([
                'user' => $user,
            ], 200);
        }


        $mergeData = $this->loadMergeData();

        return view('admin.sb-bots.create', [

        ], $mergeData);
    }


    /**
     * @param $id
     * @return View|JsonResponse
     * @throws AuthorizationException
     */
    public function edit($id): View|JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        $request = Request::capture();

        if ($request->wantsJson()) {
            $sbBot = SbBot::select(['id', 'user_id', 'plugin_version', 'crawl_last_date', 'crawl_last_status',
                'crawl_last_message', 'state', 'max_product_changes_count', 'product_changes_count', 'status'])
                ->with([
                    'user' => function ($query) {
                        $query->select(['id']);
                    },
                    'user.seller' => function ($query) {
                        $query->select(['id', 'user_id', 'store_name', 'website', 'enamad_id']);
                    },
                    'user.seller.enamad',
                    'user.bot' => function ($query) {
                        $query->select(['id', 'user_id', 'cms', 'currency', 'period']);
                    },
                ])
                ->where('id', $id)
                ->first();

            return response()->json([
                'sbBot' => $sbBot,
            ], 200);
        }

        $mergeData = $this->loadMergeData();


        return view('admin.sb-bots.edit', [
            'sbBotId' => $id,
            'user' => $this->getCurrentUser(),
        ], $mergeData);
    }


    /**
     * @param SbBotRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(SbBotRequest $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only(
            'crawler_type',
            'params',
            'user_id',
            'user.bot.cms',
            'user.bot.currency',
            'user.bot.period',
            'max_product_changes_count',
            'status',
            'user.seller.website',
            'user.seller.enamad',
            'user.seller.enamad_date_fa'
        );

        // Validate store
        $store = User::find($data['user_id']);
        if (!$store || ($store && !$store->seller)) {
            return response()->json(['message' => 'فروشگاه یافت نشد!'], 500);
        }


        // Check if this store has a siteBot
        if ($store->sbBot) {
            return response()->json(['message' => 'فروشگاه ' .
                $store->seller->store_name . ' ربات سایت خوان دارد!'], 500);
        }


        // Create priceBot
        if (!$store->bot) {
            Bot::create([
                'user_id' => $store->id,
                'currency' => $data['user']['bot']['currency'],
                'period' => $data['user']['bot']['period'],
                'selector' => $data['user']['bot']['cms'] === 'wordpress' ? '#itbazar' : '',
                'cms' => $data['user']['bot']['cms'],
                'status' => 'p',
            ]);
        } else {
            $store->bot->update([
                'currency' => $data['user']['bot']['currency'],
                'period' => $data['user']['bot']['period'],
                'cms' => $data['user']['bot']['cms'],
            ]);
        }


        // Create sbBot
        $sbBotData = [
            'crawler_type' => $data['crawler_type'],
            'params' => $data['params'],
            'user_id' => $store->id,
            'max_product_changes_count' => $data['max_product_changes_count'],
            'state' => 'c',
            'crawl_per_page' => 50,
        ];

        $user = Auth::user();
        if ($user->can('status', $this->model)) {
            $sbBotData['status'] = $data['status'];
        }

        // check status
        if (!$store->activeMembershipService) {
            $sbBotData['status'] = 'd';
        } else {
            $sbBotData['max_product_changes_count'] = $store->activeMembershipService->prices_count + 500;
        }

        $sbBot = SbBot::create($sbBotData);

        $sbBot->user->seller->update([
            'website' => rtrim($data['user']['seller']['website'], '/'),
        ]);

        if (isset($data['enamad'])) {
            $enamad = $sbBot->user->seller->enamad;
            $enamad->status = $data['enamad'];
            $enamad->expdate = isset($data['enamad_date']) ? $data['enamad_date'] : '';
            $enamad->save();
        }


        $sbBot->load(['user', 'user.seller', 'user.seller.enamad', 'user.bot']);
        return response()->json(['sbBot' => $sbBot, 'message' => 'با موفقیت به روزرسانی شد!']);
    }


    /**
     * @param SbBotRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(SbBotRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get request data
        $data = $request->only(
            'crawler_type',
            'params',
            'user.bot.cms',
            'user.bot.currency',
            'user.bot.period',
            'max_product_changes_count',
            'status',
            'user.seller.website',
            'user.seller.enamad',
            'user.seller.enamad_date_fa'
        );

        // Get object
        $sbBot = SbBot::findOrFail($id);

        // check processing
//        if ($sbBot->processing) {
//            return response()->json(['message' => 'ذخیره نشد. ربات در حال فعالیت است!'], 500);
//        }

        // Update price bot
        $sbBot->user->bot->update([
            'currency' => $data['user']['bot']['currency'],
            'period' => $data['user']['bot']['period'],
            'cms' => $data['user']['bot']['cms'],
        ]);


        // update seller
        $enamad = Helper::checkEnamad([
            'enamad' => $data['user']['seller']['enamad'],
            'enamad_date_fa' => $data['user']['seller']['enamad_date_fa']
        ]);

        $sbBot->user->seller->update([
            'website' =>rtrim($data['user']['seller']['website'], '/'),
            'enamad' => $enamad['enamad'],
            'enamad_date' => isset($enamad['enamad_date']) ? $enamad['enamad_date'] : null,
        ]);


        // Update site bot
        $sbBotData = [
            'crawler_type' => $data['crawler_type'],
            'max_product_changes_count' => $data['max_product_changes_count'],
        ];

        $user = Auth::user();

        if ($user->can('status', $this->model)) {
            $sbBotData['status'] = $data['status'];
        }

        // check status
        if (!$sbBot->user->activeMembershipService) {
            $sbBotData['status'] = 'd';
        } else {
            $sbBotData['max_product_changes_count'] = $sbBot->user->activeMembershipService->prices_count + 500;
        }

        $sbBotData['params'] = $data['params'];

        if($data['crawler_type'] == 1 && !$sbBotData['params']){
            return response()->json(['message' => 'پارامتر های پایتون خالی است!'], 422);
        }

        $sbBot->update($sbBotData);

        return response()->json(['message' => 'با موفقیت به روزرسانی شد!'], 200);
    }


    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);


        try {
            $this->model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }


        return response()->json([], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bulkDisable(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);
        $this->authorize('bulk', $this->model);

        // Get request data
        $data = $request->only('ids');

        $sbBots = SbBot::whereIn('id', $data['ids'])
            ->get();

        $disable_count = 0;
        $processing_count = 0;
        foreach ($sbBots as $sbBot) {
            $sbBot->update(['status' => 'd']);
            $disable_count++;

            if ($sbBot->processing === 1) {
                $processing_count++;
            }
        }

        return response()->json(['message' => $disable_count . ' ' . 'آیتم غیر فعال شد!' . ' (' .
            $processing_count . ' ' . 'آیتم در حال فعالیت است!' . ')'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bulkEnable(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);
        $this->authorize('bulk', $this->model);

        // Get request data
        $data = $request->only('ids');

        $sbBots = SbBot::whereIn('id', $data['ids'])
            ->get();

        $enable_count = 0;
        $disable_count = 0;
        $processing_count = 0;
        foreach ($sbBots as $sbBot) {
            if ($sbBot->user->activeMembershipService) {
                $sbBot->update(['status' => 'e']);
                $enable_count++;
            } else {
                $sbBot->update(['status' => 'd']);
                $disable_count++;
            }

            if ($sbBot->processing === 1) {
                $processing_count++;
            }
        }

        return response()->json(['message' => $enable_count . ' ' . 'آیتم فعال شد!' . ' (' . $processing_count . ' ' . 'آیتم در حال فعالیت است!' . ')<br />' .
            $disable_count . ' ' . 'آیتم قرارداد فعال ندارد!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bulkRecrawl(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('recrawl', $this->model);

        // Get request data
        $data = $request->only('ids');

        $sbBots = SbBot::whereIn('id', $data['ids'])->get();

        foreach ($sbBots as $sbBot) {
            $sbBot->processing = 0;
            $sbBot->state = 'c';
            $sbBot->crawl_last_status = null;
            $sbBot->crawl_last_message = null;
            $sbBot->crawl_current_page = 0;
            $sbBot->status = $sbBot->user->activeMembershipService ? 'e' : 'd';
            $sbBot->save();
        }

        // delete temporary rejected products
        foreach ($sbBots as $sbBot) {
            // get sb_product_ids
            $sb_product_ids = array_map(function ($sbp) {
                return $sbp['id'];
            }, SbProduct::select(['id'])
                ->where('user_id', $sbBot->user_id)
                ->where('status', 'tr')
                ->get()
                ->toArray());

            // detach sb_categories
            DB::table('api_sb_category_product')
                ->whereIn('sb_product_id', $sb_product_ids)
                ->delete();

            // delete reject_causes
            DB::table('api_sb_reject_causes')
                ->whereIn('sb_product_id', $sb_product_ids)
                ->delete();

            // delete products
            DB::table('api_sb_products')
                ->whereIn('id', $sb_product_ids)
                ->delete();
        }

        return response()->json(['message' => 'کالاهای ' . $sbBots->count() . ' فروشگاه در صف کراول دوباره قرار گرفت!'], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function clearError(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        $id = $request->input('id', null);

        $sbBot = SbBot::findOrFail($id);

        $sbBot->update([
            'crawl_last_status' => null,
            'crawl_last_message' => null,
            'processing' => 0,
        ]);

        return response()->json(['message' => 'با موفقیت در صف کراول قرار گرفت!'], 200);
    }

}
