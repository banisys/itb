<?php

namespace App\Http\Controllers\Site;

use App\Models\Brand;
use App\Models\Category;
use App\Models\CField;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Guest\SellerRequest;
use App\Http\Requests\Guest\UserRequest;
use App\Http\Requests\User\PasswordRequest;
use App\Lib\Traits\CacheClearTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Models\Page;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * Class ITBAConnectionController
 * @package App\Http\Controllers\Site
 */
class ITBAConnectionController extends Controller
{

    use GetCategoriesTrait;
    use CacheClearTrait;

    /**
     * ITBAConnectionController constructor.
     */
    public function __construct()
    {
        $this->middleware('throttle:30,1');
    }

    protected array $allowed_post_methods = [
        'storeUserMethod',
        'storeSellerMethod',
        'updateUserMethod',
        'updateSellerMethod',
        'updatePasswordMethod',
    ];
    protected array $allowed_get_methods = [
        'getUsersMethod',
        'getCategoriesMethod',
        'getProductsMethod',
        'getSellersMethod',
        'getPagesMethod',
        'getCFieldsMethod',
        'getBrandsMethod',
        'getBrandCategoryMethod',
        'getStoreStatisticsMethod',
    ];
    protected array $allowed_ips = [
        '127.0.0.1',
        '185.13.230.60',
        '185.141.105.136',
        '85.133.176.90',
        '5.112.187.224',
        '85.133.240.3'
    ];

    /**
     * @param Request $request
     * @return mixed
     */
    public function getIndex(Request $request): mixed
    {
        $data = $request->only('p', 'm');

        if (isset($data['m'])) {
            $method = $data['m'] . 'Method';

            if (in_array($method, $this->allowed_get_methods) && method_exists($this, $method)) {

                $params = $request->input('p', []);

                return $this->$method($params);
            }
        }
        return response()->json([], 500);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function postIndex(Request $request): mixed
    {
        $data = $request->only('p', 'm');
        if (isset($data['m'])) {
            $method = $data['m'] . 'Method';
            if (in_array($method, $this->allowed_post_methods) && method_exists($this, $method)) {
                $params = $request->input('p', []);

                return $this->$method($params);
            }
        }

        return response()->json([], 500);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function getCategoriesMethod($params): JsonResponse
    {
        $cacheKey = 'agahi-categories';

        $result = Cache::remember($cacheKey, 86400, function () {
            return Category::select(['id', 'slug', 'name', 'ordering', 'icon', 'parent_id', '_lft', '_rgt'])
                ->get()
                ->toTree();
        });

        return response()->json(['result' => $result], 200);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function getProductsMethod($params): JsonResponse
    {
        $cacheKey = 'agahi-products';

        $result = Cache::remember($cacheKey, 900, function () {
            $result = DB::table('api_products')
                ->select('id', 'name', 'category_id', 'brand_id')
                ->where('status', 'p')
                ->whereNull('product_id')
                ->orderBy('id', 'asc')
                ->get();

            return $result;
        });

        return response()->json(['result' => $result], 200);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function getSellersMethod($params): JsonResponse
    {
        $cacheKey = 'agahi-sellers';

        $result = Cache::remember($cacheKey, 86400, function () {
            $date = Carbon::now();
            $date->subDays(5);
            $result = DB::table('api_sellers')
                ->select('id', 'status')
                ->where('updated_at', '>=', $date->format('Y-m-d H:i:s'))
                ->orderBy('id', 'asc')
                ->get();

            return $result;
        });

        return response()->json(['result' => $result], 200);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function getPagesMethod($params): JsonResponse
    {
        $cacheKey = 'agahi-pages';

        $result = Cache::remember($cacheKey, 900, function () {
            return Page::get()->toTree();
        });

        return response()->json(['result' => $result], 200);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function getCFieldsMethod($params): JsonResponse
    {
        $cacheKey = 'agahi-c-fields';

        $result = Cache::remember($cacheKey, 900, function () {
            $result = CField::select(['id', 'label', 'name'])->get();

            return $result;
        });

        return response()->json(['result' => $result], 200);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function getBrandsMethod($params): JsonResponse
    {
        $cacheKey = 'agahi-brands';

        $result = Cache::remember($cacheKey, 900, function () {
            return Brand::select(['id', 'name', 'page_title'])->get();
        });

        return response()->json(['result' => $result], 200);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function getBrandCategoryMethod($params): JsonResponse
    {
        $cacheKey = 'agahi-brand-category';

        $result = Cache::remember($cacheKey, 900, function () {
            return DB::table('api_brand_category')->select(['brand_id', 'category_id'])->get();
        });

        return response()->json(['result' => $result], 200);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function getUsersMethod($params): JsonResponse
    {
        // priority: id, email, mobile
        $id = isset($params['id']) ? (int)$params['id'] : 0;
        $email = $params['email'] ?? null;
        $mobile = $params['mobile'] ?? null;

        if ($id || $email || $mobile) {
            $users = User::select(['id', 'role_id', 'city_id', 'name', 'email', 'birth_date', 'gender',
                'mobile', 'mobile_public', 'active', 'active_mobile', 'active_email', 'password'])
                ->with([
                    'seller' => function ($query) {
                        $query->select(['id', 'user_id', 'store_name', 'store_name_official', 'alias',
                            'store_file_id', 'manager_name', 'manager_national_code', 'manager_email', 'manager_file_id',
                            'manager_gender', 'website', 'tel', 'pre_tel', 'fax', 'pre_fax', 'address',
                            'activity_description', 'telegram', 'linkedin', 'instagram', 'status', 'clicks_update',
                            'clicks', 'page_title', 'meta_keywords', 'meta_description', 'created_at', 'updated_at',
                            'negative_score', 'type',
                            'basket', 'agency', 'national_card', 'business_license', 'address_document']);
                    },
                    'seller.logo' => function ($query) {
                        $query->select(['fileable_id', 'fileable_type', 'path', 'ordering', 'created_at', 'updated_at']);
                    },
                    /*'role' => function ($query) {
                        $query->select(['id', 'name', 'description', 'created_at', 'updated_at']);
                    }*/
                ])
                ->where(function ($query) use ($id, $email, $mobile) {
                    if ($id) {
                        $query->where('id', $id);
                    } elseif ($email) {
                        $query->where('email', $email);
                    } else {
                        $query->where('mobile', $mobile);
                    }
                })
                ->get()
                ->makeVisible(['password']);

            return response()->json(['result' => $users], 200);
        }

        return response()->json([], 500);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function storeUserMethod($params): JsonResponse
    {
        $request = new UserRequest();
        $request->replace($params);

        $validator = Validator::make($request->all(), $request->rules());

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        $params = $request->only('name', 'email', 'mobile', 'city_id', 'gender', 'birth_date',
            'password');

        $params['password'] = bcrypt($params['password']);
        $params['active'] = 2;
        $params['role_id'] = 3;
        $params['activation_code'] = User::createActivationCode();
        $params['mobile'] = Helper::correctMobile($params['mobile']);


        // create user
        User::create($params);

        return $this->getUsersMethod(['email' => $params['email']]);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function storeSellerMethod($params): JsonResponse
    {
        $request = new SellerRequest();
        $request->replace($params);

        $validator = Validator::make($request->all(), $request->rules());

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        $params = $request->only('name', 'email', 'mobile', 'mobile_public', 'city_id', 'gender', 'birth_date',
            'password', 'store_name', 'manager_name', 'manager_email', 'tel', 'fax', 'pre_tel', 'pre_fax',
            'address', 'activity_description', 'website', 'telegram', 'linkedin', 'instagram');


        $params['password'] = bcrypt($params['password']);
        $params['mobile'] = Helper::correctMobile($params['mobile']);
        $params['active'] = 2;
        $params['role_id'] = 2;
        $params['activation_code'] = User::createActivationCode();

        // create user
        $user = User::create($params);

        // create seller
        $data['user_id'] = $user->id;
        $data['alias'] = Helper::generateSellerAlias();
        $data['prices_count'] = Setting::get('prices.count', 300);
        $data['website'] = trim($data['website'], '/');
        $data['basket'] = 'r';
        Seller::create($data);

        return $this->getUsersMethod(['email' => $params['email']]);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function updateUserMethod($params): JsonResponse
    {
        if (isset($params['id'])) {
            $user = User::findOrFail($params['id']);

            if ($user->role_id == 3) {
                $request = new \App\Http\Requests\User\UserRequest();
                $request->replace($params);

                $validator = Validator::make($request->all(), $request->rules());

                if ($validator->fails()) {
                    return response()->json(['message' => $validator->errors()->first()], 422);
                }

                $params = $request->only('name', 'gender', 'birth_date', 'city_id');

                $user->update($params);

                return response()->json([], 200);
            }
        }

        return response()->json([], 500);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    protected function updatePasswordMethod($params): JsonResponse
    {
        if (isset($params['id'])) {
            $user = User::findOrFail($params['id']);

            switch ($user->role_id) {
                case 2:
                case 3:
                    $request = new PasswordRequest();
                    $request->replace($params);

                    $rules = $request->rules();
                    $rules['old_password'] = Rule::requiredIf(!Hash::check('default', $user->password));
                    $validator = Validator::make($request->all(), $rules);

                    if ($validator->fails()) {
                        return response()->json(['message' => $validator->errors()->first()], 422);
                    }

                    $params = $request->only('old_password', 'new_password');

                    if (Hash::check($params['old_password'], $user->password)) {

                        // Update new password
                        $user->update([
                            'password' => bcrypt($params['new_password'])
                        ]);

                        return response()->json([], 200);
                    }
            }
        }

        return response()->json([], 500);
    }

    /**
     * @param $params
     * @return JsonResponse
     */
    public function getStoreStatisticsMethod($params): JsonResponse
    {
        $id = isset($params['id']) ? (int)$params['id'] : 0;
        $cacheKey = 'store-statistics:' . $id;

        $result = Cache::remember($cacheKey, 900, function () use ($id) {
            $seller = Seller::select(['id', 'user_id', 'clicks_update', 'clicks'])
                ->where('user_id', $id)
                ->with([
                    'user' => function ($query) {
                        $query->select(['id'])->withCount(['activePrices', 'prices']);
                    },
                    'user.activeMembershipService' => function ($query) {
                        $query->select(['id', 'user_id', 'end_at', 'prices_count']);
                    },
                ])
                ->first();

            $result = [];

            if ($seller) {
                $result = [
                    'has_service' => 0,
                    'visit_profile' => $seller->clicks,
                    // 'visit_price' => 0,
                    'update_clicks' => $seller->clicks_update,
                    'allow_prices' => 0,
                    'expire_date' => '',
                    'active_prices' => $seller->user->active_prices_count,
                    'all_prices' => $seller->user->prices_count,
                ];
                if ($seller->user->activeMembershipService) {
                    $result['has_service'] = 1;
                    $result['allow_prices'] = $seller->user->activeMembershipService->prices_count;
                    $result['expire_date'] = substr($seller->user->activeMembershipService->end_at, 0, 10);
                }
            }

            return $result;
        });

        return response()->json(['result' => $result], 200);
    }
}
