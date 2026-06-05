<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\DestroyableTrait;
use App\Models\Bot;
use App\Http\Requests\Admin\BotRequest;
use App\Lib\Crawler;
use App\Lib\CrawlerSinglePrice;
use App\Models\Price;
use App\Models\Seller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;


/**
 * Class BotController
 * @package App\Http\Controllers\Admin
 */
class BotController extends AdminController
{
    use DestroyableTrait;

    protected $model = 'App\Models\Bot';
    protected $route = 'admin.bots';

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
            $q = $request->input('q', null);
            $status = $request->input('status', null);
            $active = $request->input('active', null);
            $user_id = $request->input('user_id', null);
            $currency = $request->input('currency', null);
            $cms = $request->input('cms', null);
            $per_page = Setting::get('back.perpage', 20);

            return Bot::with(['user.seller'])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $user_ids = array_map(function ($u) {
                                return $u['user_id'];
                            }, Seller::orWhere('website', 'like', '%' . $q . '%')
                                ->orWhere('store_name', 'like', '%' . $q . '%')
                                ->get()
                                ->toArray());

                            $query->whereIn('user_id', $user_ids);
                        }
                    }
                })
                ->where(function ($query) use ($status) {
                    if ($status !== null) {
                        $query->where('status', $status);
                    }
                })
                ->where(function ($query) use ($cms) {
                    if ($cms !== null) {
                        $query->where('cms', $cms);
                    }
                })
                ->where(function ($query) use ($active) {
                    if ($active !== null) {
                        $query->where('active', $active);
                    }
                })
                ->where(function ($query) use ($user_id) {
                    if ($user_id !== null) {
                        $query->where('user_id', $user_id);
                    }
                })
                ->where(function ($query) use ($currency) {
                    if ($currency !== null) {
                        $query->where('currency', $currency);
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }


        // page must loads without list

        return view($this->route . '.index',
            [
                'user' => Auth::user()
            ]);
    }


    /**
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function create(): LengthAwarePaginator|View
    {
        parent::create1();

        return view($this->route . '.create');
    }

    /**
     * @param $id
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function edit($id): LengthAwarePaginator|View
    {
        $data = parent::editData($id);

        $data['user'] = $data['bot']->user;

        return view($this->route . '.edit', $data);
    }

    /**
     * @param BotRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(BotRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('currency', 'period', 'user_id', 'status', 'website', 'selector', 'comment',
            'cms', 'clean_up', 'active',
            'selector_type', 'attr', 'stock_selector', 'stock_selector_type', 'stock_attr', 'fake_bot',
        );
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
            unset($data['active']);
        }


        if ((integer)$data['period'] < (integer)Setting::get('bot.period', 60))
            $data['period'] = (integer)Setting::get('bot.period', 60);


        // Create object
        $bot = Bot::create($data);


        return $this->redirect($request, $bot->id, true);
    }

    /**
     * @param BotRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(BotRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $bot = Bot::findOrFail($id);

        // Get request data
        $data = $request->only('currency', 'period', 'user_id', 'status', 'website', 'selector', 'comment',
            'cms', 'clean_up', 'active', 'fake_bot',
            'selector_type', 'attr', 'stock_selector', 'stock_selector_type', 'stock_attr',
        );
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
            unset($data['active']);
        }

        if ((integer)$data['period'] < (integer)Setting::get('bot.period', 60))
            $data['period'] = (integer)Setting::get('bot.period', 60);


        if (isset($data['status']) && $data['status'] == 'a' && empty($data['selector'])) {
            return redirect()->back()->with('danger', __('The selector field must be filled!'));
        }

        // Update object
        $bot->update($data);


        // Return view
        return $this->redirect($request, $bot->id);
    }


    /**
     * @param Request $request
     * @return View
     */
    public function test(Request $request): View
    {
        // Return view
        return view($this->route . '.test');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function startTest(Request $request): JsonResponse
    {
        $url = $request->input('url');

        $selector = $request->input('selector');

        $crawler = new Crawler();
        $result = $crawler->test([
            'url' => $url,
            'selector' => $selector,
        ]);

        if (is_numeric($result))
            return response()->json(['success' => __('Test successfully done!'), 'result' => $result], 200);
        else if ($result)
            return response()->json(['error' => __('An error ocoured!'), 'result' => $result], 200);
        else
            return response()->json(['warning' => __('An error ocoured!'), 'result' => $result], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function read(Request $request)
    {
        // Get request data
        $data = $request->only('url', 'selector', 'test_mode', 'price_id', 'clean_up',
            'selector_type', 'attr', 'stock_selector', 'stock_selector_type', 'stock_attr', 'fake_bot'
        );
        $price = null;
        if (isset($data['price_id']) && $data['price_id']) {
            $price = Price::findOrFail($data['price_id']);
        }


        if ($price) {
            $url = $price->bot_url;
            $data = [
                'id' => $price->id,
                'url' => $url,
                'selector' => $price->user->bot->selector,
                'stock_selector' => $price->user->bot->stock_selector,
                'clean_up' => $price->user->bot->clean_up,
                'selector_type' => $price->user->bot->selector_type,
                'attr' => $price->user->bot->attr,
                'stock_selector_type' => $price->user->bot->stock_selector_type,
                'stock_attr' => $price->user->bot->stock_attr,
                'fake_bot' => $price->user->bot->fake_bot,
            ];
        } else {
            $data['id'] = 0;
            $data['attr'] = $request->attr ? $request->attr : '';
            $data['stock_attr'] = $request->stock_attr ? $request->stock_attr : '';
            $data['fake_bot'] = $request->fake_bot ? $request->fake_bot : '';
        }


        $crawler = new CrawlerSinglePrice();

        $ret = $crawler->run($data, true);

        if (isset($data['test_mode']) && $data['test_mode']) {
            //print_r($crawler);
            print_r($data);
            print_r($ret);
        } else {
            return response()->json(['data' => $data, 'ret' => $ret], 200);
        }
    }

}
