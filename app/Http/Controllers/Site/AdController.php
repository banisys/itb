<?php

namespace App\Http\Controllers\Site;

use App\Models\AdUserReport;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Http\Request;
use App\Models\Ad;

class AdController extends Controller
{

    /**
     * @param $category
     * @param Request $request
     * @return LengthAwarePaginator|View
     */
    public function index($category, Request $request): LengthAwarePaginator|View
    {
        $ads = Ad::select([
                    'id', 'category_id', 'brand_id', 'brand_name', 'product_id', 'product_name',
                    'title', 'slug', 'district_id', 'guaranty', 'ad_type', 'price_type', 'price', 'genuineness',
                    'liftup', 'special', 'sold', 'product_condition', 'sell_reason', 'description',
                    'link', 'mobile', 'can_answer_from', 'can_answer_to', 'ad_rank', 'ad_expiration_date'
                ])
                ->with([
                    'category:id,name', 'cfields:id,label,name', 'district:id,city_id,name',
                    'district.city:id,name', 'tags:id,name', 'reports.message:id,name,text',
                    'images:fileable_id,fileable_type,path',
                ])
                ->whereHas('category', function($query) use ($category) {
                    $query->where('slug', $category);
                })
                ->where('status', 'p');

        // Title
        if($request->ti && strlen($request->ti) <= 40) {
            $ads->where('title', 'LIKE', '%'.$request->ti.'%');
        }

        // Product Id
        $this->sanitizeFilters($ads, $request->pro, 'product_id', 5);
        // Brand Id
        $this->sanitizeFilters($ads, $request->br, 'brand_id', 5);
        // District Id
        $this->sanitizeFilters($ads, $request->di, 'district_id', 5);
        // Ad Type: b:Buy|s:Sell|e:Exchange
        $ads = $this->sanitizeFilters($ads, $request->at, 'ad_type', 3, ['b', 's', 'e']);
        // Genuineness
        $ads = $this->sanitizeFilters($ads, $request->ge, 'genuineness', 2, ['o', 'f']);
        // Product Condition
        $ads = $this->sanitizeFilters($ads, $request->pc, 'product_condition', 2, ['n', 'u']);

        // Cfields
        if($cfields = $request->cf) {
            $cfields = explode('|', $cfields);
            $cfieldsCount = count($cfields);
            if($cfieldsCount > 0 && $cfieldsCount <= 4) {
                foreach($cfields as $cfield) {
                    $cfieldExploded = explode(':', $cfield);
                    if(count($cfieldExploded) == 2) {
                        $cfieldId = (int)($cfieldExploded[0]);
                        if($cfieldId > 0) {
                            $cfieldIds[] = $cfieldId;
                            $cfieldValues[] = $cfieldExploded[1];
                        }
                    }
                }

                if(isset($cfieldIds) && isset($cfieldValues)) {
                    $ads->whereHas('cfields', function($query) use ($cfieldIds, $cfieldValues) {
                        $query->whereIn('api_ad_cfield.cfield_id', $cfieldIds)
                            ->whereIn('api_ad_cfield.value', $cfieldValues);
                    });
                }
            }
        }

        // Tags
        if($tags = $request->ta) {
            $tags = explode('|', $tags);
            $tagsCount = count($tags);
            if($tagsCount > 0 && $tagsCount <= 5) {
                foreach($tags as $tag) {
                    $tagId = (int)($tag);
                    if($tagId > 0) {
                        $tagIds[] = $tagId;
                    }
                }

                if(isset($tagIds)) {
                    $ads->whereHas('tags', function($query) use ($tagIds) {
                        $query->whereIn('api_ad_tag.tag_id', $tagIds);
                    });
                }
            }
        }

        // Price
        if($request->pri) {
            $price = explode('|', $request->pri);
            if(count($price) == 2) {
                if(!empty($price[0])) {
                    $prices['fromPrice'] = (int)($price[0]);
                }
                if(!empty($price[1])) {
                    $price[1] = (int)($price[1]);
                    if($price[1] > 0) {
                        $prices['toPrice'] = $price[1];
                    }
                }

                if(isset($prices)) {
                    $ads->where('price_type', 'p');
                    if(isset($prices['fromPrice'])) {
                        $ads->where('price', '>=', $prices['fromPrice']);
                    }
                    if(isset($prices['toPrice'])) {
                        $ads->where('price', '<=', $prices['toPrice']);
                    }
                }
            }
        }

        // Has Image
        if($request->hi == '1') {
            $ads->whereHas('images');
        }

        // Has Guaranty
        if($request->gu == '1') {
            $ads->where('guaranty', 1);
        }

        // Price Type: Only Deals
        if($request->pt == 'd') {
            $ads->where('price_type', 'd');
        }

        $ads = $ads->paginate(20);

        return view('site.ads.index', compact('ads'));
    }

    /**
     * @param $ads
     * @param $item
     * @param $column
     * @param int $max
     * @param string $validation
     * @return mixed
     */
    private function sanitizeFilters($ads, $item, $column,int $max = 5,string $validation = 'int'): mixed
    {
        if($item) {
            $keys = explode('|', $item);
            $keysCount = count($keys);
            if($keysCount > 0 && $keysCount <= $max) {
                if(is_array($validation)) {
                    foreach($keys as $key) {
                        if(in_array($key, $validation)) {
                            $validKeys[] = $key;
                        }
                    }
                } else {
                    foreach($keys as $key) {
                        $key = (int)($key);
                        if($key > 0) {
                            $validKeys[] = $key;
                        }
                    }
                }

                if(isset($validKeys)) {
                    $ads->whereIn($column, $validKeys);
                }
            }
        }

        return $ads;
    }

    /**
     * @return RedirectResponse|void
     */
    public function create()
    {
        if(auth()->check()) {
            return redirect()->route(auth()->user()->group . '.ads.create');
        }

        abort(404);
    }


    /**
     * @param $slug
     * @param $id
     * @return LengthAwarePaginator|View
     */
    public function show($slug, $id): LengthAwarePaginator|View
    {
        $hashId = $id;
        $id = Hashids::connection('ads')->decode($id);
        if(count($id) == 0) {
            abort(404);
        }
        $id = $id[0];

        $canonical = route('ads.show', ['id' => $hashId, 'slug' => $slug]);
        $ad = Cache::get($canonical);
        if(!$ad) {
            $ad = Ad::select([
                'id', 'parent_id', 'category_id', 'brand_id', 'brand_name', 'product_id',
                'product_name', 'title', 'district_id', 'guaranty', 'ad_type',
                'price_type', 'price', 'genuineness', 'liftup', 'special',
                'product_condition', 'status', 'sell_reason', 'description',
                'link', 'mobile', 'can_answer_from', 'can_answer_to', 'ad_rank',
                'ad_expiration_date',
            ])
                ->with([
                    'category:id,name', 'cfields:id,label,name', 'district:id,city_id,name',
                    'district.city:id,name', 'tags:id,name', 'reports.message:id,name,text',
                    'images:fileable_id,fileable_type,path',
                ])
                ->where('status_confirm', 'c')
                ->whereIn('status', ['p', 'e', 'g'])
                ->find($id);

            $cacheDuration = Setting::get('ads.cache-duration');
            Cache::put($canonical, $ad, $cacheDuration);
        }

        if(!$ad) {
            abort(404);
        }

        if($ad->status == 'g') {
            abort(410);
        }

        $ad->increment('views');

        $ad = $ad->toArray();
        $ad['id'] = $hashId;
        $ad['parent_id'] = $ad['parent_id'] ? Hashids::encode($ad['parent_id']) : null;

        return view('site.ads.show', compact('ad', 'user', 'canonical'));
    }

    /**
     * @param $id
     * @return RedirectResponse|void
     */
    public function edit($id)
    {
        $id = Hashids::connection('ads')->decode($id);
        if(count($id) == 0) {
            abort(404);
        }
        $id = $id[0];

        if(auth()->check()) {
            return redirect()->route(auth()->user()->group . '.ads.edit', ['id' => $id]);
        }

        abort(404);
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function report($id, Request $request): JsonResponse
    {
        $id = Hashids::connection('ads')->decode($id);
        if(count($id) == 0) {
            return response()->json(['message' => 'آگهی مورد نظر یافت نشد.'], 422);
        }
        $id = $id[0];

        $user = auth()->user();
        if(!$user) {
            return response()->json([
                'message' => 'ابتدا باید وارد سایت شوید.',
                'goto_newtab' => route('login'),
            ], 403);
        }

        if(isset($request->title)) {
            $titleLength = strlen($request->title);
            if($titleLength > 191) {
                return response()->json(['message' => 'طول عنوان نمیتواند بیش از 191 نویسه باشد.'], 422);
            }
        } else {
            return response()->json(['message' => 'انتخاب یک مورد الزامی است.'], 422);
        }

        if(isset($request->name)) {
            $nameLength = strlen($request->name);
            if($nameLength < 2 || $nameLength > 70) {
                return response()->json(['message' => 'نام وارد شده صحیح نیست.'], 422);
            }
        }

        if(isset($request->email)) {
            $emailLength = strlen($request->email);
            if($emailLength > 191 || !filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
                return response()->json(['message' => 'ایمیل وارد شده صحیح نیست.'], 422);
            }
        }

        if(isset($request->phone)) {
            $phoneLength = strlen($request->phone);
            if($phoneLength < 8 || $phoneLength > 13) {
                return response()->json(['message' => 'شماره تماس وارد شده صحیح نیست.'], 422);
            }
        }

        if(isset($request->message)) {
            $messageLength = strlen($request->message);
            if($messageLength > 1000) {
                return response()->json(['message' => 'طول پیام نمیتواند بیش از 1000 نویسه باشد.'], 422);
            }
        }

        $adExists = Ad::where('id', $id)->whereNull('parent_id')->where('status', 'p')->count();

        if($adExists < 1) {
            return response()->json(['message' => 'آگهی وجود ندارد.'], 422);
        }

        // User already reported this ad
        $alreadyReported = AdUserReport::where('ad_id', $id)
            ->whereHas('message', function($query) use ($user) {
                $query->where('user_sender_id', $user->id);
            })->count();

        if($alreadyReported) {
            return response()->json(['message' => 'از قبل گزارش کرده اید.'], 422);
        }

        // User can't report more than 10 in a day
        $alreadyReported = AdUserReport::whereHas('message', function($query) use ($user) {
            $yesterday = Carbon::now()->subSeconds(86400);
            $query->where('user_sender_id', $user->id)->where('created_at', '>', $yesterday);
        })->count();

        if($alreadyReported >= 10) {
            return response()->json(['message' => 'تعداد گزارشهای شما بیش از حد مجاز!'], 422);
        }

        $message = Message::create([
            'user_sender_id' => $user->id,
            'user_receiver_id' => 3, // fake admin
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->phone,
            'subject' => $request->title,
            'text' => $request->message ?? $request->title,
            'ip' => $request->ip(),
            'sender_status' => 'r',
            'receiver_status' => 'u',
            'sender_group' => $user->group,
            'receiver_group' => 'admin',
            'can_reply' => false,
        ]);

        $message->adUserReport()->create(['ad_id' => $id, 'status' => 'u']);

        return response()->json(['message' => 'با تشکر از همراهی شما'], 200);
    }
}
