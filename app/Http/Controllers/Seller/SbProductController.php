<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use App\Lib\Traits\MakeBreadcrumbTrait;
use App\Models\Price;
use App\Models\SbCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Class SbProductController
 * @package App\Http\Controllers\Seller
 */
class SbProductController extends SellerController
{

    use MakeBreadcrumbTrait;

    protected $model = 'App\Models\SbProduct';
    protected $route = 'seller.sb-products';

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Load page component and modules
        $data = $this->loadPage();
        $user = Auth::user();

        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'api_sb_products.id|asc'));
            $q = $request->input('q', null);
            $status = $request->input('status', null);
            $select = $request->input('select', null);
            $sb_category_id = $request->input('sb_category_id', null);
            $per_page = $request->input('per_page', 20);

            return $user
                ->sbProducts()
                ->select(['id', 'product_id', 'title', 'select', 'permalink', 'thumbnail_filename', 'regular_price',
                    'sale_price', 'state', 'status'])
                ->with([
                    'product' => function ($query) {
                        $query->select(['id', 'name']);
                    },
                    'sbRejectCauses' => function ($query) {
                        $query->select(['id', 'text', 'sb_product_id', 'created_at']);
                    },
                ])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $query->where('title', 'like', '%' . $q . '%');
                        }
                    }
                })
                ->whereHas('user.sbBot', function ($query) {
                    $query->where('state', 's');
                })
                ->whereIn('state', ['r', 's', 'j', 'f'])
                ->where('status', '<>', 'p')
                ->where(function ($query) use ($status) {
                    if ($status !== null) {
                        if (in_array($status, ['pr', 'tr', 'a'])) {
                            $query->where('status', $status);
                        }
                    }
                })
                ->where(function ($query) use ($select) {
                    if ($select !== null) {
                        if (in_array($select, ['s', 'u'])) {
                            $query->where('select', $select);
                        }
                    }
                })
                ->where(function ($query) use ($sb_category_id) {
                    if ($sb_category_id !== null) {
                        $query->whereHas('sbCategories', function ($query) use ($sb_category_id) {
                            $query->where('id', $sb_category_id);
                        });
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }


        $data['route'] = Route::current();
        $data['breadcrumb'] = $this->makeBreadcrumbFromArray([
            ['icon' => 'home', 'link' => route('site.index'), 'title' => 'آی تی بازار'],
            ['name' => 'داشبورد', 'link' => route('seller.index'), 'title' => 'کنترل پنل فروشنده'],
            ['name' => 'لیست کالاهای سایت شما', 'link' => route('seller.sb-products.index')],
        ]);
        $data['sbCategories'] = SbCategory::select(['id AS value', 'name AS text'])
            ->where('user_id', $user->id)
            ->orderBy('name', 'asc')
            ->get();

        return view('seller.sb-products.index', $data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function select(Request $request, $id): JsonResponse
    {
        $select = $request->input('select', 'u');
        $now = now();

        $user = Auth::user();
        $sbProduct = $user->sbProducts()->findOrFail($id);

        $user_id = $sbProduct->user->id;
        $product_id = $sbProduct->product_id;

        //dd($select, $product_id, $user_id);
        if ($select === 's') {
            $max_prices_count = $sbProduct->user->activeMembershipService ? $sbProduct->user->activeMembershipService->prices_count : 0;

            $prices_count = $sbProduct->user
                ->prices()
                ->whereDoesntHave('product.sbProducts', function ($query) use($user_id) {
                    $query->where('user_id', $user_id);
                })
                ->count();

            $allow_select = $max_prices_count > ($prices_count + $user
                ->sbProducts()
                ->where('select', 's')
                ->where('status', 'a')
                ->count());

            $sbBot = $sbProduct->user->sbBot;
            $allow_changes = false;
            $max_product_changes_count = 0;
            if ($sbBot) {
                $max_product_changes_count = $sbBot->max_product_changes_count;
                $product_changes_count = $sbBot->product_changes_count;
                $allow_changes = $max_product_changes_count > $product_changes_count;
            }

            if ($sbProduct->status === 'a') {
                if ($allow_select) {
                    if ($allow_changes) {
                        if ($product_id) {
                            $sbProduct->state = 'f';
                        }

                        $sbProduct->select = 's';
                        $sbProduct->select_at = $now->format("Y-m-d H:i:s");
                        $sbProduct->save();
                    } else {
                        return response()->json(['message' => 'شما مجاز به حداکثر ' . $max_product_changes_count . ' تغییر هستید!'], 500);
                    }
                } else {
                    return response()->json(['message' => 'شما نمی توانید بیشتر از ' . ($max_prices_count - $prices_count) . ' کالا را انتخاب یا قیمت گذاری کنید. لطفا تعدادی از کالاها را از انتخاب خارج کنید و یا تعدادی از قیمت ها را حذف کنید.'], 500);
                }
            }

            if ($product_id) {
                if (!Price::where('user_id', $user_id)->where('product_id', $product_id)->count()) {
                    // create new price
                    try {
                        $price = Price::create([
                            'product_id' => $product_id,
                            'user_id' => $user_id,
                            'amount' => 0,
                            'bot_url' => $sbProduct->permalink,
                            'status' => 'u',
                            'bot_status' => 'a',
                            'last_updated_by' => 'BOT',
                            'created_by' => $user_id,
                        ]);
                    }catch (\Exception $e){}
                }
            }
        } else {
            // delete price if exists
            if (isset($product_id)) {
                if ($product_id) {
                    try {
                        Price::where('user_id', $user_id)
                            ->where('product_id', $product_id)
                            ->delete();

                    } catch(\Exception $e) {
                        return response()->json(['message' => 'به علت تخلف قیمت، نمی توانید این کالا را از انتخاب خارج کنید.'], 500);
                    }
                }
            }

            $sbProduct->select = 'u';
            $sbProduct->state = 's';
            $sbProduct->select_at = $now->format("Y-m-d H:i:s");
            $sbProduct->save();
        }

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function bulkSelect(Request $request): JsonResponse
    {
        $user = Auth::user();

        $listQuery = $user->sbProducts()
            ->whereIn('id', $request->input('ids', []))
            ->where('status', 'a')
            ->where('select', 'u');

        $count = $listQuery->count();

        $listQuery->update([
            'select' => 's',
            'state' => 's',
            'select_at' => now()->format("Y-m-d H:i:s"),
        ]);

        return response()->json(['message' => $count . ' کالا در وضعیت انتخاب قرار گرفت!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function bulkUnselect(Request $request): JsonResponse
    {
        $user = Auth::user();

        $listQuery = $user->sbProducts()
            ->whereIn('id', $request->input('ids', []))
            ->where('status', 'a')
            ->where('select', 's');

        $count = $listQuery->count();

        $listQuery->update([
            'select' => 'u',
            'state' => 's',
            'select_at' => now()->format("Y-m-d H:i:s"),
        ]);

        return response()->json(['message' => $count . ' کالا از وضعیت انتخاب خارج شد!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function statistics(Request $request): JsonResponse
    {
        $user = Auth::user();

        $query = function () use ($user) {
            return $user
                ->sbProducts()
                ->whereHas('user.activeMembershipService');
        };

        $all = $query()->count();
        $stateStatusSelectPS = $query()
            ->whereHas('user.sbBot', function ($query) {
                $query->where('state', 's');
            })
            ->whereIn('state', ['s', 'j', 'f'])
            ->where('status', 'a')
            ->count();

        $stateStatusSelectS = $query()
            ->where('select', 's')
            //->where('state', 'j')
            ->where('status', 'a')
            ->count();

        $stateStatusSelectPR = $query()
            ->where('status', 'pr')
            ->count();

        $stateStatusSelectTR = $query()
            ->where('status', 'tr')
            ->count();

        $max = 0;
        if ($user->activeMembershipService) {
            $max = $user->activeMembershipService->prices_count;
        }

        $max_product_changes_count = 0;
        $product_changes_count = 0;
        if ($user->sbBot) {
            $product_changes_count = $user->sbBot->product_changes_count;
            $max_product_changes_count = $user->sbBot->max_product_changes_count;
        }

        $statistics = [
            'all' => $all,  // کل کالاهای سایت شما
            'stateStatusSelectPS' => $stateStatusSelectPS,  // قابل انتخاب
            'stateStatusSelectS' => $stateStatusSelectS,  // انتخاب شده
            'stateStatusSelectPR' => $stateStatusSelectPR,  //  رد دائم
            'stateStatusSelectTR' => $stateStatusSelectTR,  //  رد موقت
            'max' => $max,  //  حداکثر کالای مجاز
            'max_product_changes_count' => $max_product_changes_count,  // حداکثر تغییر مجاز
            'product_changes_count' => $product_changes_count,  // تعداد تغییرات
        ];

        return response()->json(['message' => '', 'statistics' => $statistics], 200);
    }

}
