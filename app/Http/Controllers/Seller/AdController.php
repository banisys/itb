<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Ad;
use App\Models\Category;
use App\Models\State;
use App\Models\Transaction;
use App\Models\File as ItbFile;
use App\Models\Setting;
use Illuminate\Support\Facades\{Cache, Route, DB, Storage, Session};
use App\Lib\Traits\GetBrandsTrait;
use App\Lib\Traits\GetProductTrait;
use App\Lib\Traits\GetStatesTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetTagsTrait;
use App\Http\Requests\Seller\AdRequest;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Str;
use App\Helpers\Helper;
use Kalnoy\Nestedset\Collection;
use Morilog\Jalali\CalendarUtils;
use Vinkla\Hashids\Facades\Hashids;

/**
 * Class AdController
 * @package App\Http\Controllers\Seller
 */
class AdController extends SellerController
{
	use GetStatesTrait;
	use GetCategoriesTrait;
	use GetTagsTrait;
	use GetBrandsTrait;
	use GetProductTrait;

	public function __construct()
    {
        parent::__construct();
        $this->middleware([\App\Http\Middleware\Tester::class]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Status
        $status = null;
        if($request->status) {
            $requestStatuses = explode('|', $request->status);
            $statusCount = count($requestStatuses);
            if($statusCount >= 1 && $statusCount <= 3) {
                foreach($requestStatuses as $requestStatus) {
                    // published | expired | removed
                    if(in_array($requestStatus, ['p', 'e', 'r'])) {
                        $status[] = $requestStatus;
                    }
                }
            }
        }
        if(is_null($status)) {
            $status = ['p', 'u', 'e'];
        }

        // Status Confirm
        $statusConfirm = null;
        if($request->status_confirm) {
            $requestStatusConfirms = explode('|', $request->status_confirm);
            $statusConfirmCount = count($requestStatusConfirms);
            if($statusConfirmCount >= 1 && $statusConfirmCount <= 3) {
                foreach($requestStatusConfirms as $requestStatusConfirm) {
                    // pending | confirmed | rejected
                    if(in_array($requestStatusConfirm, ['p', 'c', 'r'])) {
                        $statusConfirm[] = $requestStatusConfirm;
                    }
                }
            }
        }

        // Order By
        $orderBy = 'created_at';

        // Order Type
        $orderType = $request->order_type == 'asc' ? 'asc' : 'desc';

        $route = Route::current();
        $user = auth()->user();
        $ads = Ad::with(['lastChild', 'district', 'images'])
            ->whereNull('parent_id')
            ->where('user_id', $user->id)
            ->whereNotIn('status', ['d', 'g'])
            ->where(function($query) use ($status, $statusConfirm) {
                $query->whereIn('status', $status);
                if($statusConfirm) {
                    $query->orWhereIn('status_confirm', $statusConfirm);
                }
            });

        $ads = $ads->orderBy($orderBy, $orderType)->paginate(5);

        $adsArray = $this->indexPresenter($ads);

        $data = [
            'ads' => $adsArray,
            'last_page' => $ads->lastPage(),
        ];

        if($request->wantsJson()) {
            return response()->json($data, 200);
        }

        return view('seller.ads.index', compact('adsArray', 'route'));
    }

    private function indexPresenter($ads)
    {
        $adsArray = [];
        $a = 0;
        $xDaysTillExpire = Setting::get('ads.x-days-till-expire');
        foreach($ads as $ad) {
            // ad edits
            if($ad->lastChild && in_array($ad->lastChild->status_confirm, ['p', 'r'])) {
                $ad = $ad->lastChild;
            }

            // ad items
            $district = $ad->district->name;
            if($district != $ad->district->city->name) {
                $district .= ' '.$ad->district->city->name;
            }
            $adsArray[$a] = [
                'id' => Hashids::connection('ads')->encode($ad->id),
                'parent_id' => Hashids::connection('ads')->encode($ad->parent_id),
                'title' => $ad->title,
                'price_type' => $ad->price_type,
                'price' => $ad->price ? number_format($ad->price) : $ad::PRICE_TYPE[$ad->price_type],
                'status_confirm' => $ad->status_confirm,
                'status_confirm_title' => $ad::STATUS_CONFIRM[$ad->status_confirm],
                'comment' => $ad->comment,
                'status' => $ad->status,
                'status_title' => $ad::STATUS[$ad->status],
                'special' => $ad->special,
                'special_selected' => 0,
                'special_title' => 'ویژه',
                'liftup' => $ad->liftup,
                'liftup_selected' => 0,
                'liftup_title' => 'آسانسور',
                'cost_to_pay' => 0,
                'location' => Carbon::parse($ad->created_at)->diffForHumans().' در '.$district,
                'start_date' => $ad->publish_date ?
                                CalendarUtils::strftime('Y/m/d', strtotime($ad->publish_date)) :
                                '- - - -/- -/- -',
                'end_date' => $ad->ad_expiration_date ?
                                CalendarUtils::strftime('Y/m/d', strtotime($ad->ad_expiration_date)) :
                                '- - - -/- -/- -',
                'can_extend' => !is_null($ad->ad_expiration_date) &&
                                Carbon::now()->floatDiffInDays(Carbon::parse($ad->ad_expiration_date), false) <= $xDaysTillExpire ?
                                true : false,
            ];

            /*// Cfields
            if(count($ad->cfields)) {
                $cfields = [];
                foreach($ad->cfields as $cfield) {
                    $cfields[] = $cfield->label.': '.$cfield->pivot->value;
                }
                $adsArray[$a]['cfields'] = implode(' | ', $cfields);
            } else {
                $adsArray[$a]['cfields'] = ' - ';
            }

            // Reports
            if(count($ad->reports)) {
                $reports = [];
                foreach($ad->reports as $report) {
                    $reports[] = $report->message->text;
                }
                $adsArray[$a]['reports'] = implode(' | ', $reports);
            } else {
                $adsArray[$a]['reports'] = ' - ';
            }*/

            // Images
            $adsArray[$a]['images'] = [];
            if(isset($ad->images[0])) {
                foreach($ad->images as $image) {
                    $adsArray[$a]['images'][] = $image->url;
                }
            }

            $a++;
        }

        return $adsArray;
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        $route = Route::current();
        $userTmp = auth()->user();
        $adUser = new Collection([
            'mobile' => $userTmp->mobile,
            'is_seller' => $userTmp->seller ? true : false,
            'group' => $userTmp->group,
        ]);

        $draftAd = Ad::select([
                        'id', 'category_id', 'brand_id', 'brand_name', 'product_id',
                        'product_name', 'title', 'district_id', 'guaranty', 'ad_type',
                        'price_type', 'price', 'genuineness', 'liftup', 'special',
                        'product_condition', 'sell_reason', 'description', 'link',
                        'mobile', 'can_answer_from', 'can_answer_to',
                    ])
                    ->with([
                        'category:id,name',
                        'category.adCfields:id,label,name,type',
                        'images:id,fileable_id,fileable_type,path',
                        'brand:id,name,page_title',
                        'product:id,name',
                        'district.city',
                        'tags:id,name'
                    ])
                    ->where('user_id', $userTmp->id)
                    ->where('status', 'd')
                    ->first();

        $draftAd = $this->createPresenter($draftAd);

        $adCategories = $this->getCategoriesWithCfields();
        $states = $this->getStatesWithDistricts();
        $tags = $this->getTags();

        return view('seller.ads.create', compact(
            'draftAd', 'adCategories',
            'states', 'tags', 'adUser', 'route'
        ));
    }

    private function createPresenter($draftAd)
    {
        $tempDraftAd = [];

        if($draftAd) {
            if($draftAd->brand) {
                $brandName = $draftAd->brand->page_title . ' - ' . $draftAd->brand->name;
            } else {
                $brandName = $draftAd->category && count($draftAd->category->brands) ? 'other' : '';
            }
            $tempDraftAd = [
                'category_id' => $draftAd->category_id ? $draftAd->category_id : '',
                'brand_name' => $brandName,
                /**
                 * TODO: Might be used later.
                 * 'other_brand_name' => '',
                 */
                'product_id' => $draftAd->product_id ? $draftAd->product_id : '',
                'product_name' => $draftAd->product ? $draftAd->product->name : '',
                /**
                 * TODO: Might be used later.
                 * 'other_product_name' => '',
                 */
                'title' => $draftAd->title,
                'city_id' => $draftAd->district ? $draftAd->district->city_id : '',
                'district_id' => $draftAd->district_id ? $draftAd->district_id : '',
                'guaranty' => $draftAd->guaranty,
                'ad_type' => $draftAd->ad_type ? $draftAd->ad_type : 's',
                'price_type' => $draftAd->price_type ? $draftAd->price_type : '',
                'price' => $draftAd->price,
                'genuineness' => $draftAd->genuineness ? $draftAd->genuineness : 'o',
                'liftup' => $draftAd->liftup,
                'special' => $draftAd->special,
                'product_condition' => $draftAd->product_condition ? $draftAd->product_condition : 'n',
                'sell_reason' => $draftAd->sell_reason ? $draftAd->sell_reason : '',
                'description' => $draftAd->description ? $draftAd->description : '',
                'link' => $draftAd->link ? $draftAd->link : '',
                'mobile' => $draftAd->mobile ? $draftAd->mobile : '',
                'can_answer_from' => $draftAd->can_answer_from ? $draftAd->can_answer_from : '00:00',
                'can_answer_to' => $draftAd->can_answer_to ? $draftAd->can_answer_to : '00:00',
                'old_cfields' => $draftAd->category ? $draftAd->category->adCfields->makeHidden('pivot') : [],
                'images' => [],
            ];

            if($draftAd->brand_id) {
                $tempDraftAd['brand_id'] = $draftAd->brand_id;
            } else {
                $tempDraftAd['brand_id'] = 'other';
                /**
                 * TODO: Might be used later.
                 * if(is_null($draftAd->brand_name)) {
                 * $tempDraftAd['brand_id'] = '';
                 * } else {
                 * $tempDraftAd['brand_id'] = 'other';
                 * $tempDraftAd['other_brand_name'] = $draftAd->brand_name;
                 * }
                 */
            }

            if($draftAd->product_id) {
                $tempDraftAd['product_id'] = $draftAd->product_id;
            } elseif(!is_null($draftAd->product_name)) {
                $tempDraftAd['other_product_name'] = $draftAd->product_name;
            }

            $i = 0;
            foreach($draftAd->images as $image) {
                $tempDraftAd['images'][$i] = $image->url;
                $tempDraftAd['images'][$i]['id'] = Hashids::connection('ad_images')->encode($image->id);
                $i++;
            }

            if($draftAd->category) {
                $tempDraftAd['category_name'] = $draftAd->category->name;

                if(count($draftAd->cfields)) {
                    // The number of OldCfields are 4 maximum
                    foreach($tempDraftAd['old_cfields'] as &$oldCfield) {
                        $oldCfield->value = '';
                        foreach($draftAd->cfields as $cfield) {
                            if($oldCfield->id == $cfield->id) {
                                $oldCfield->value = $cfield->pivot->value;
                            }
                        }
                    }
                }
            }

            if($draftAd->district) {
                $draftDistrict = $draftAd->district;
                $draftCity = $draftDistrict->city;
                if($draftDistrict->name == $draftCity->name) {
                    $tempDraftAd['district_name'] = $draftCity->state->name;
                } else {
                    $tempDraftAd['district_name'] = $draftCity->name;
                }
                $tempDraftAd['district_name'] .= ' - ' . $draftDistrict->name;
            }

            if($draftAd->tags) {
                $tempDraftAd['tags'] = $draftAd->tags->makeHidden('pivot')->toArray();
            }
        }

        return $tempDraftAd;
    }

    private function getCategoriesWithCfields()
    {
        $cacheKey = 'categories-cfields';

        // check cache state
        $this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 900, function () {
            $categories = Category::select('id', 'name', 'parent_id', '_lft', '_rgt', 'icon')
                ->with('children.adCfields:id,label,name,type')
                ->where('status', 'p')
                ->orderBy('ordering', 'asc')
                ->get()
                ->toTree()
                ->makeHidden(['parent_id', '_lft', '_rgt', 'link', 'amp_link', 'price_list_link']);

            foreach($categories as $category) {
                $category->makeHidden('adCfields');
                foreach($category->children as $child) {
                    $child->makeHidden(['icon', 'children']);
                    foreach($child->adCfields as $childCfield) {
                        $childCfield->unsetRelation('pivot');
                        $childCfield->makeHidden(['unit', 'values', 'status', 'created_at', 'updated_at']);
                    }
                    $child->makeHidden(['parent_id', '_lft', '_rgt', 'link', 'amp_link', 'price_list_link']);
                }
                foreach($category->adCfields as $cfield) {
                    $cfield->unsetRelation('pivot');
                }
            }

            return $categories->toArray();
        });
    }

    private function getStatesWithDistricts()
    {
        $cacheKey = 'states-districts';

        // check cache state
        $this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 900, function () {
            $states = State::select(['id', 'name'])
                ->with([
                    'cities' => function ($query) {
                        $query->select(['id', 'name', 'state_id'])
                            ->where('status', 'p')
                            ->orderBy('name', 'asc')
                            ->with(['districts' => function ($query) {
                                $query->select(['id', 'city_id', 'name'])
                                    ->where('status', 'p')
                                    ->orderBy('name', 'asc');
                            }]);
                    }
                ])
                ->where('status', 'p')
                ->orderBy('name', 'asc')
                ->get();

            foreach($states as $state) {
                $state->makeHidden('id');
                foreach($state->cities as $city) {
                    $city->makeHidden(['link', 'state_id']);
                    foreach($city->districts as $district) {
                        $district->makeHidden(['city_id']);
                    }
                }
            }

            return $states;
        });
    }

    /**
     * Store a temporary created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    public function tempStore(Request $request)
    {
        try {
            DB::beginTransaction();

            $user = auth()->user();
            $draftAd = Ad::where('user_id', $user->id)->where('status', 'd')->first();
            $productId = $request->brand_id && $request->brand_id != 'other' && $request->product_id ? Helper::stripMaliciousStrings($request->product_id) : null;
            $data = [
                'user_id' => $user->id,
                'category_id' => $request->category_id ? Helper::stripMaliciousStrings($request->category_id) : null,
                'brand_id' => $request->brand_id && $request->brand_id != 'other' ? Helper::stripMaliciousStrings($request->brand_id) : null,
                /**
                 * TODO: Might be used later.
                 * 'brand_name' => Helper::stripMaliciousStrings($request->other_brand_name),
                 */
                'product_id' => $productId,
                /**
                 * TODO: Might be used later.
                 * 'product_name' => Helper::stripMaliciousStrings($request->other_product_name),
                 */
                'title' => Helper::stripMaliciousStrings($request->title),
                'district_id' => $request->district_id ? Helper::stripMaliciousStrings($request->district_id) : null,
                'guaranty' => $request->guaranty == '1' ? 1 : 0,
                'ad_type' => Helper::stripMaliciousStrings($request->ad_type),
                'price_type' => Helper::stripMaliciousStrings($request->price_type),
                'price' => Helper::stripMaliciousStrings($request->price),
                'genuineness' => Helper::stripMaliciousStrings($request->genuineness),
                'special' => $request->special == '1' ? 1 : 0,
                'liftup' => $request->liftup == '1' ? 1 : 0,
                'product_condition' => Helper::stripMaliciousStrings($request->product_condition),
                'sell_reason' => Helper::stripMaliciousStrings($request->sell_reason),
                'description' => Helper::stripMaliciousStrings($request->description),
                'mobile' => Helper::stripMaliciousStrings(Helper::convertToLatinNumbers(ltrim($request->mobile, '0'))),
                'link' => Helper::stripMaliciousStrings($request->link, ['link' => false]),
                'can_answer_from' => Helper::stripMaliciousStrings($request->can_answer_from),
                'can_answer_to' => Helper::stripMaliciousStrings($request->can_answer_to),
            ];
            if($draftAd) {
                $draftAd->update($data);
            } else {
                $draftAd = Ad::create($data);
            }

            // Custom Fields
            if(isset($request->cfields)) {
                // TODO: After setting which cfields are for ads, check count of $request->cfields to be 4.
                foreach($request->cfields as $cfieldId => $cfieldValue) {
                    if(!empty($cfieldValue)) {
                        $cfields[$cfieldId] = ['value' => Helper::stripMaliciousStrings($cfieldValue)];
                    }
                }

                if(isset($cfields)) {
                    $draftAd->cfields()->sync($cfields);
                } else {
                    $draftAd->cfields()->detach();
                }
            } else {
                $draftAd->cfields()->detach();
            }

            // Tags
            $draftAd->tags()->sync($request->tags);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            // return redirect()->back()->withErrors('Err!')->withInput();
            return response()->json($e->getMessage().': '.$e->getLine().': '.$e->getFile(), 500);
        }

        return response()->json(null, 204);
    }

    public function store(AdRequest $request)
    {
        try {
            DB::beginTransaction();

            $user = auth()->user();
            $title = Helper::stripMaliciousStrings($request->title);
            $slug = Helper::makeSluggish($title);
            $ad = Ad::create([
                'parent_id' => null,
                'user_id' => $user->id,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id && $request->brand_id != 'other' ? $request->brand_id : null,
                /**
                 * TODO: Might be used later.
                 * 'brand_name' => Helper::stripMaliciousStrings($request->other_brand_name),
                 */
                'product_id' => $request->brand_id && $request->product_id ? $request->product_id : null,
                /**
                 * TODO: Might be used later.
                 * 'product_name' => Helper::stripMaliciousStrings($request->other_product_name),
                 */
                'title' => $title,
                'slug' => $slug,
                'district_id' => $request->district_id,
                'guaranty' => $request->guaranty,
                'ad_type' => $request->ad_type,
                'price_type' => $request->price_type,
                'price' => $request->price,
                'genuineness' => $request->genuineness,
                'product_condition' => $request->product_condition,
                'status_confirm' => 'p',
                'status' => 'u',
                'sell_reason' => Helper::stripMaliciousStrings($request->sell_reason),
                'description' => Helper::stripMaliciousStrings($request->description),
                'mobile' => Helper::convertToLatinNumbers(ltrim($request->mobile, '0')),
                'link' => Helper::stripMaliciousStrings($request->link, ['link' => false]),
                'can_answer_from' => $request->can_answer_from,
                'can_answer_to' => $request->can_answer_to,
            ]);

            // Custom Fields
            if(isset($request->cfields)) {
                foreach($request->cfields as $cfieldId => $cfieldValue) {
                    if(!empty($cfieldValue)) {
                        $cfields[$cfieldId] = ['value' => Helper::stripMaliciousStrings($cfieldValue)];
                    }
                }

                if(isset($cfields)) {
                    $ad->cfields()->attach($cfields);
                }
            }

            // Tags
            $ad->tags()->attach($request->tags);

            if($ad->product_id) {
                $sluggishName = Helper::makeSluggish($ad->product->title);
            } else {
                $sluggishName = Helper::makeSluggish($ad->category->slug);
                if($ad->brand_id) {
                    $brandSlug = $ad->brand->alias;
                    if(strlen(trim($brandSlug)) > 0) {
                        $sluggishName .= '-'.Helper::makeSluggish($brandSlug);
                    }
                }
            }

            $draftAd = Ad::where('user_id', $user->id)->where('status', 'd')->first();
            if($draftAd) {
                $draftAdId = $draftAd->id;
                $draftAd->delete();
                $images = ItbFile::where('fileable_id', $draftAdId)->where('fileable_type', 'ad')->get();
                $extension = Ad::DEFAULT_IMAGE_EXTENSION;
                $extension2 = Ad::SECONDARY_IMAGE_EXTENSION;
                foreach($images as $image) {
                    $sluggishFileName = $sluggishName.'-'.Str::random(6);
                    $path = $image->path;
                    $pathInfo = pathinfo($path);
                    $newPathRaw = str_replace($pathInfo['filename'], $sluggishFileName, $path);

                    // Rename webp main image
                    $newPath = $newPathRaw.'.'.$extension;
                    Storage::disk('ftp')->move($path.'.'.$extension, $newPath);

                    // Rename jpg main image
                    $newPath = $newPathRaw.'.'.$extension2;
                    Storage::disk('ftp')->move($path.'.'.$extension2, $newPath);

                    $sizes = Ad::getSize(['tm', 'sm']);
                    foreach($sizes as $size) {
                        $sizeAppend = '-'.$size[0].'x'.$size[1];

                        // Rename webp thumb image
                        $thumbPathRaw = str_replace($pathInfo['filename'], $pathInfo['filename'].$sizeAppend, $path);
                        $thumbNewPathRaw = str_replace($pathInfo['filename'], $sluggishFileName.$sizeAppend, $path);

                        $thumbPath = $thumbPathRaw.'.'.$extension;
                        $thumbNewPath = $thumbNewPathRaw.'.'.$extension;

                        Storage::disk('ftp')->move($thumbPath, $thumbNewPath);

                        // Rename jpg thumb image
                        $thumbPath = $thumbPathRaw.'.'.$extension2;
                        $thumbNewPath = $thumbNewPathRaw.'.'.$extension2;

                        Storage::disk('ftp')->move($thumbPath, $thumbNewPath);
                    }

                    $image->fileable_id = $ad->id;
                    $image->path = $newPathRaw;
                    $image->save();
                }
            }

            if($request->special || $request->liftup) {
                $now = Carbon::now();
                $cost = 0;
                $transactionDescription = '';

                if($request->special) {
                    $cost += Setting::get('ads.cost');
                    $transactionDescription .= 'ویژه + ';
                }
                if($request->liftup) {
                    $cost += Setting::get('ads.cost-liftup');
                    $transactionDescription .= 'آسانسور';
                }
                $transactionDescription = rtrim($transactionDescription, ' +');

                $transaction = Transaction::create([
                    'verified' => 0,
                    'bank' => 'pasargad', // TODO: Get it from user input.
                    'user_id' => $user->id,
                    'ad_id' => $ad->id,
                    'order_id' => null,
                    'reference_number' => null,
                    'cost' => $cost,
                    'cost_paid' => 0,
                    'description' => $transactionDescription,
                    'requested_at' => $now,
                    'paid_at' => null,
                ]);

                $invoiceNumber = $transaction->id;
                $invoiceDate = $transaction->requested_at->format('Y/m/d H:i:s');

                app('App\Http\Controllers\Site\PayController')
                    ->setThankYouData([
                        'invoiceNumber' => $invoiceNumber,
                        'invoiceDate' => $invoiceDate,
                        'cost' => $cost * 10, // Toman to Rial
                        'liftup' => $request->liftup,
                        'special' => $request->special,
                    ]);

                DB::commit();
                return response()->json([
                    'message' => 'به درگاه هدایت می شوید...',
                    'goto' => route('site.ads.pay.thank-you')
                ], 200);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => $e->getMessage().': '.$e->getLine().': '.$e->getFile()], 500);
        }

        return response()->json([
            'message' => 'با موفقیت درج شد.',
            'goto' => route($user->group.'.ads.index')
        ], 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show(int $id)
    {
        abort(404);
    }

    /**
     * @param int $id
     * @return View
     */
    public function edit(int $id): View
    {
        $id = Hashids::connection('ads')->decode($id);
        if(count($id) == 0) {
            abort(404);
        }
        $id = $id[0];
        /**
         * If the user refreshes the page it doesn't have any temp uploaded image,
         * so it just shows the stored images in the database.
         * It is declared to show temp images when validation fails and it return back to the page.
         */
        if(!old('temp_image_uploaded')) {
            Session::forget('ad_temp_images');
        }
        $route = Route::current();
        $userTmp = auth()->user();
        $adUser = new Collection([
            'mobile' => $userTmp->mobile,
            'is_seller' => $userTmp->seller ? true : false,
        ]);

        $ad = Ad::select([
                    'id', 'parent_id', 'category_id', 'brand_id', 'brand_name', 'product_id',
                    'product_name', 'title', 'district_id', 'guaranty', 'ad_type', 'price_type',
                    'price', 'genuineness', 'liftup', 'special', 'status_confirm', 'product_condition',
                    'sell_reason', 'description', 'link', 'mobile', 'can_answer_from', 'can_answer_to',
                ])
                ->with([
                    'category:id,name',
                    'category.adCfields:id,label,name,type',
                    'images:id,fileable_id,fileable_type,path',
                    'brand:id,name,page_title',
                    'product:id,name',
                    'district.city',
                    'tags:id,name'
                ])
                ->whereNull('parent_id')
                ->where('user_id', $userTmp->id)
                ->whereIn('status', ['p', 'u', 'e'])
                ->findOrFail($id);

        /**
         * It shows only the last edited ad that hasn't been confirmed yet.
         * or the main ad that hasn't been edited yet.
         */
        if($ad->lastChild && in_array($ad->lastChild->status_confirm, ['p', 'r'])) {
            $ad = $ad->lastChild;
        }
        $ad->load('images', 'cfields', 'district.city');

        $ad = $this->editPresenter($ad);

        $adCategories = $this->getCategoriesWithCfields();
        $states = $this->getStatesWithDistricts();
        $tags = $this->getTags();

        return view('seller.ads.edit', compact(
            'ad', 'adCategories',
            'states', 'tags', 'adUser', 'route'
        ));
    }

    /**
     * @param Ad $ad
     * @return array
     */
    private function editPresenter(Ad $ad)
    {
        $tempAd = $this->createPresenter($ad);
        $tempAd['id'] = $ad->id ? Hashids::connection('ads')->encode($ad->id) : null;
        $tempAd['parent_id'] = $ad->parent_id ? Hashids::connection('ads')->encode($ad->parent_id) : null;

        return $tempAd;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     * @param AdRequest $request
     * @return JsonResponse
     */
    public function update(int $id, AdRequest $request): JsonResponse
    {
        $id = Hashids::connection('ads')->decode($id);
        if(count($id) == 0) {
            return response()->json(['message' => 'آگهی مورد نظر یافت نشد.'], 422);
        }
        $id = $id[0];

        try {
            DB::beginTransaction();

            $user = auth()->user();
            $parentAd = Ad::whereNull('parent_id')->with('lastChild')->where('user_id', $user->id)->findOrFail($id);
            $productId = $request->brand_id && $request->brand_id != 'other' && $request->product_id ? $request->product_id : null;
            $title = Helper::stripMaliciousStrings($request->title);
            $slug = Helper::makeSluggish($title);
            $data = [
                'user_id' => $user->id,
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id && $request->brand_id != 'other' ? $request->brand_id : null,
                /**
                 * TODO: Might be used later.
                 * 'brand_name' => Helper::stripMaliciousStrings($request->other_brand_name),
                 */
                'product_id' => $productId,
                /**
                 * TODO: Might be used later.
                 * 'product_name' => Helper::stripMaliciousStrings($request->other_product_name),
                 */
                'title' => $title,
                'slug' => $slug,
                'district_id' => $request->district_id,
                'guaranty' => $request->guaranty,
                'ad_type' => $request->ad_type,
                'price_type' => $request->price_type,
                'price' => $request->price,
                'genuineness' => $request->genuineness,
                'product_condition' => $request->product_condition,
                'status_confirm' => 'p',
                'status' => 'u',
                'sell_reason' => Helper::stripMaliciousStrings($request->sell_reason),
                'description' => Helper::stripMaliciousStrings($request->description),
                'mobile' => Helper::convertToLatinNumbers(ltrim($request->mobile, '0')),
                'link' => Helper::stripMaliciousStrings($request->link, ['link' => false]),
                'can_answer_from' => $request->can_answer_from,
                'can_answer_to' => $request->can_answer_to,
                'ad_expiration_date' => $parentAd->ad_expiration_date,
                'special_expiration_date' => $parentAd->special_expiration_date,
            ];

            if($parentAd->special) {
                $data['special'] = $parentAd->special;
            }

            if($parentAd->liftup) {
                $data['liftup'] = $parentAd->liftup;
            }

            $adEditRequested = false;
            $message = 'با موفقیت ویرایش شد.';
            if($parentAd->lastChild && in_array($parentAd->lastChild->status_confirm, ['p', 'r'])) {
                $parentAd->lastChild->update($data);
                $ad = $parentAd->lastChild;
            } elseif(in_array($parentAd->status_confirm, ['p', 'r'])) {
                $parentAd->update($data);
                $ad = $parentAd;
            } else {
                $data['parent_id'] = $parentAd->id;
                $ad = Ad::create($data);
                $message = 'درخواست ویرایش ارسال شد.';
                $adEditRequested = true;
            }

            // Custom Fields
            if(isset($request->cfields)) {
                foreach($request->cfields as $cfieldId => $cfieldValue) {
                    if(!empty($cfieldValue)) {
                        $cfields[$cfieldId] = ['value' => $cfieldValue];
                    }
                }

                isset($cfields) ? $ad->cfields()->sync($cfields) : $ad->cfields()->detach();
            } else {
                $ad->cfields()->detach();
            }

            // Tags
            $ad->tags()->sync($request->tags);

            // Images
            if($adEditRequested) {
                $adExistingImages = $parentAd->images()->whereNotIn('id', $request->deleted_images)->get();
                foreach($adExistingImages as $adExistingImage) {
                    $ad->image()->create(['path' => $adExistingImage->path]);
                }
            }

            if($adTempImages = Session::get('ad_temp_images')) {

                $extension = Ad::DEFAULT_IMAGE_EXTENSION;
                $extension2 = Ad::SECONDARY_IMAGE_EXTENSION;

                if($ad->product_id) {
                    $sluggishName = Helper::makeSluggish($ad->product->title);
                } else {
                    $sluggishName = Helper::makeSluggish($ad->category->slug);
                    if($ad->brand_id) {
                        $brandSlug = $ad->brand->alias;
                        if(strlen(trim($brandSlug)) > 0) {
                            $sluggishName .= '-'.Helper::makeSluggish($brandSlug);
                        }
                    }
                }

                foreach($adTempImages as $path) {

                    $sluggishFileName = $sluggishName.'-'.Str::random(6);
                    $pathInfo = pathinfo($path);
                    $newPathRaw = str_replace($pathInfo['filename'], $sluggishFileName, $path);

                    // Rename webp main image
                    $newPath = $newPathRaw.'.'.$extension;
                    Storage::disk('ftp')->move($path.'.'.$extension, $newPath);

                    // Rename jpg main image
                    $newPath = $newPathRaw.'.'.$extension2;
                    Storage::disk('ftp')->move($path.'.'.$extension2, $newPath);

                    $sizes = Ad::getSize(['tm', 'sm']);
                    foreach($sizes as $size) {
                        $sizeAppend = '-'.$size[0].'x'.$size[1];

                        // Rename webp thumb image
                        $thumbPathRaw = str_replace($pathInfo['filename'], $pathInfo['filename'].$sizeAppend, $path);
                        $thumbNewPathRaw = str_replace($pathInfo['filename'], $sluggishFileName.$sizeAppend, $path);

                        $thumbPath = $thumbPathRaw.'.'.$extension;
                        $thumbNewPath = $thumbNewPathRaw.'.'.$extension;

                        Storage::disk('ftp')->move($thumbPath, $thumbNewPath);

                        // Rename jpg thumb image
                        $thumbPath = $thumbPathRaw.'.'.$extension2;
                        $thumbNewPath = $thumbNewPathRaw.'.'.$extension2;

                        Storage::disk('ftp')->move($thumbPath, $thumbNewPath);
                    }

                    $ad->image()->create(['path' => $newPathRaw]);
                }

            }

            if(isset($request->deleted_images)) {
                $ad->images()->whereIn('id', $request->deleted_images)->delete();
            }

            Session::forget('ad_temp_images');

            if(($request->special && $ad->special == 0) || ($request->liftup && $ad->liftup == 0)) {
                $cost = 0;
                $transactionDescription = '';
                if($request->special && $ad->special == 0) {
                    $cost += Setting::get('ads.cost');
                    $transactionDescription .= 'ویژه + ';
                }
                if($request->liftup && $ad->liftup == 0) {
                    $cost += Setting::get('ads.cost-liftup');
                    $transactionDescription .= 'آسانسور';
                }
                $transactionDescription = rtrim($transactionDescription, ' +');

                $now = Carbon::now()->format('Y-m-d H:i:s');
                $transaction = Transaction::create([
                    'verified' => 0,
                    'bank' => 'pasargad', // TODO: Get it from user input.
                    'user_id' => $user->id,
                    'ad_id' => $ad->id,
                    'order_id' => null,
                    'reference_number' => null,
                    'cost' => $cost,
                    'cost_paid' => 0,
                    'description' => $transactionDescription,
                    'requested_at' => $now,
                    'paid_at' => null,
                ]);

                $invoiceNumber = $transaction->id;
                $invoiceDate = $transaction->requested_at->format('Y/m/d H:i:s');

                app('App\Http\Controllers\Site\PayController')
                    ->setThankYouData([
                        'invoiceNumber' => $invoiceNumber,
                        'invoiceDate' => $invoiceDate,
                        'cost' => $cost * 10, // Toman to Rial
                        'liftup' => $request->liftup,
                        'special' => $request->special,
                    ]);

                DB::commit();

                return response()->json([
                    'message' => 'به درگاه هدایت می شوید...',
                    'goto' => route('site.ads.pay.thank-you')
                ], 200);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            // TODO: Uncomment it.
//            return response()->json(['message' => 'Err!'], 500);
            return response()->json(['message' => $e->getMessage().': '.$e->getLine().': '.$e->getFile()], 500);
        }

        return response()->json([
            'message' => $message,
            'goto' => route($user->group.'.ads.index')
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $id = Hashids::connection('ads')->decode($id);
        if(count($id) == 0) {
            return response()->json(['message' => 'آگهی مورد نظر یافت نشد.'], 422);
        }
        $id = $id[0];

        $ad = Ad::where('user_id', auth()->user()->id)
            ->where('id', $id)
            ->whereNotIn('status', ['r', 'd', 'g'])
            ->first();

        if($ad) {
            $ad->update(['status' => 'r']);
            $canonical = route('ads.show', [
                'id' => $ad->hashid,
                'slug' => $ad->slug
            ]);
            Cache::forget($canonical);
        }

        return response()->json(['message' => 'با موفقیت حذف شد.'], 200);
    }

    public function uploadImage(Request $request)
    {
        if($request->has('image')) {
            try {
                // Greater than 1 MB
                $maxImageSize = 1000;
                $imageContentSize = (mb_strlen($request->image) * 0.12) / 1000;
                if($imageContentSize > $maxImageSize) {
                    return response()->json(['message' => 'حجم تصویر نباید بیش از 1 مگابایت باشد.'], 422);
                }

                DB::beginTransaction();

                $user = auth()->user();

                $imageCount = 0;
                if($request->ad) {
                    $adId = (int)($request->ad);
                    $adTempImages = Session::get('ad_temp_images');
                    $imageCount = $adTempImages ? count($adTempImages) : 0;

                    $ad = Ad::with('images', 'lastChild.images')
                                ->whereNull('parent_id')
                                ->where('id', $adId)
                                ->where('user_id', $user->id)
                                ->first();

                    if($ad) {
                        if($ad->lastChild && in_array($ad->lastChild->status_confirm, ['p', 'r'])) {
                            $imageCount += count($ad->lastChild->images);
                        } elseif(in_array($ad->status_confirm, ['p', 'r'])) {
                            $imageCount += count($ad->images);
                        }
                    }
                } else {
                    $draftAd = Ad::with('images')
                            ->where('user_id', $user->id)
                            ->where('status', 'd')
                            ->first();

                    if($draftAd) {
                        $imageCount = count($draftAd->images);
                    } else {
                        $draftAd = Ad::create([
                            'user_id' => $user->id,
                        ]);
                    }
                }

                $maxImage = 10;
                if($imageCount > $maxImage) {
                    return response()->json(['message' => 'حداکثر میتوان '.$maxImage.' تصویر بارگذاری کرد.'], 422);
                }

                if(!isset($ad) && !isset($draftAd)) {
                    return response()->json(['message' => 'Err!'], 422);
                }

                $adsPath = 'ads';
                $directories = [$adsPath, date('Y'), date('m')];
                $saveTo = implode('/', $directories);

                $path = '';
                foreach($directories as $directory) {
                    $path .= $directory.'/';
                    if(Storage::disk('ftp')->missing($path)) {
                        Storage::disk('ftp')->makeDirectory($path);
                    }
                }

                /**
                 * The variables here end with number 2 related to jpg that are acting same as webp.
                 */

                $extension = Ad::DEFAULT_IMAGE_EXTENSION;
                $extension2 = Ad::SECONDARY_IMAGE_EXTENSION;
                $size = Ad::getSize('md');
                $imageRaw = Image::make($request->image)->fit($size[0], $size[1], function($constraint) {
                    $constraint->upsize();
                    $constraint->aspectRatio();
                });

                $image = $imageRaw->encode($extension);
                // Resize image, if it is smaller than $size[0]x$size[1] // TODO: Move it into another method
                $toWidth = $image->width() != $size[0] ? $size[0] : null;
                $toHeight = $image->height() != $size[1] ? $size[1] : null;
                if($toWidth || $toHeight) {
                    $image->resize($toWidth, $toHeight);
                    $image2 = $imageRaw->resize($toWidth, $toHeight)->encode($extension2);
                } else {
                    $image2 = $imageRaw->encode($extension2);
                }
                $fileName = Str::random(40);

                // Upload main file
                $mainFileName = $fileName.'.'.$extension;
                $mainFileName2 = $fileName.'.'.$extension2;
                $uploadTo = $saveTo.'/'.$mainFileName;
                $uploadTo2 = $saveTo.'/'.$mainFileName2;
                Storage::disk('ftp')->put($uploadTo, (string)($image));
                Storage::disk('ftp')->put($uploadTo2, (string)($image2));

                // Upload thumbnails
                $sizes = Ad::getSize(['tm', 'sm']);
                foreach($sizes as $size) {
                    $resizedImageRaw = Image::make($request->image)->fit($size[0], $size[1], function($constraint) {
                        $constraint->upsize();
                        $constraint->aspectRatio();
                    });

                    $resizedImage = $resizedImageRaw->encode($extension);
                    // Resize image, if it is smaller than $size[0]x$size[1] // TODO: Move it into another method
                    $toWidth = $resizedImage->width() != $size[0] ? $size[0] : null;
                    $toHeight = $resizedImage->height() != $size[1] ? $size[1] : null;
                    if($toWidth || $toHeight) {
                        $resizedImage->resize($toWidth, $toHeight);
                        $resizedImage2 = $resizedImageRaw->resize($toWidth, $toHeight)->encode($extension2);
                    } else {
                        $resizedImage2 = $resizedImageRaw->encode($extension2);
                    }

                    $thumbName = $fileName.'-'.$size[0].'x'.$size[1].'.'.$extension;
                    $thumbName2 = $fileName.'-'.$size[0].'x'.$size[1].'.'.$extension2;
                    $upload = $saveTo.'/'.$thumbName;
                    $upload2 = $saveTo.'/'.$thumbName2;
                    Storage::disk('ftp')->put($upload, (string)($resizedImage));
                    Storage::disk('ftp')->put($upload2, (string)($resizedImage2));
                }

                if($request->ad) {
                    if(!Session::has('ad_temp_images')) {
                        Session::put('ad_temp_images', []);
                    }
                    Session::push('ad_temp_images', $saveTo.'/'.$fileName);
                    $image = count(Session::get('ad_temp_images')) - 1;
                } else {
                    $image = $draftAd->image()->create(['path' => $saveTo.'/'.$fileName])->id;
                }

                DB::commit();

                return response()->json(['imageId' => $image], 200);
            } catch (\Exception $e) {
                DB::rollback();
                // TODO: Uncomment!
//                return response()->json(['message' => ['Err!']], 500);
                return response()->json(['message' => [$e->getMessage().': '.$e->getLine().': '.$e->getFile()]], 500);
            }
        }
    }

    public function deleteImage($id, Request $request)
    {
        $id = Hashids::connection('ad_images')->decode($id);
        if(count($id) == 0) {
            return response()->json(['message' => 'تصویر مورد نظر یافت نشد.'], 422);
        }
        $id = $id[0];

        if($request->delete_temp_image) {
            if(Session::has('ad_temp_images')) {
                Session::forget('ad_temp_images.'.$id);

                return response()->json(null, 204);
            }
        } else {
            // delete image in the process of creating ad (NOT IN EDITING).
            $image = ItbFile::with(['fileable' => function($query) {
                    $query->where('user_id', auth()->user()->id)
                        ->whereIn('status_confirm', ['p', 'r'])
                        ->where('status', 'd');
                }])
                ->where('id', $id)
                ->where('fileable_type', 'ad')
                ->first();

            if($image && $image->fileable) {
                $imagePath = $image->path;
                $image->delete();

                Storage::disk('ftp')->delete($imagePath);

                $pathInfo = pathinfo($imagePath);
                $sizes = Ad::getSize(['tm', 'sm']);
                $imagePaths = [];
                foreach($sizes as $size) {
                    $deleteImagePath = $pathInfo['filename'].'-'.$size[0].'x'.$size[1];
                    $deleteImagePath = str_replace($pathInfo['filename'], $deleteImagePath, $imagePath);
                    $imagePaths[] = $deleteImagePath;
                }

                Storage::disk('ftp')->delete($imagePaths);

                return response()->json(null, 204);
            }
        }

        return response()->json(['message' => 'خطا در حذف فایل!'], 422);
    }

    public function extendAd($id, Request $request)
    {
        $id = Hashids::connection('ad')->decode($id);
        if(count($id) == 0) {
            return response()->json(['message' => 'آگهی مورد نظر یافت نشد.'], 422);
        }
        $id = $id[0];

        $ad = Ad::where('user_id', auth()->user()->id)
            ->where('id', $id)
            ->where('status_confirm', 'c')
            ->whereIn('status', ['p', 'u', 'e'])
            ->whereNull('parent_id')
            ->first();

        if($ad) {
            $xDaysTillExpire = Setting::get('ads.x-days-till-expire');
            if(!is_null($ad->ad_expiration_date)) {
                $now = Carbon::now();
                $expirationDate = Carbon::parse($ad->ad_expiration_date);
                $daysRemaining = $now->floatDiffInDays($expirationDate, false);
            }

            if(is_null($ad->ad_expiration_date) || $daysRemaining > $xDaysTillExpire) {
                return response()->json(['message' => "تا قبل از {$xDaysTillExpire} روز مانده به تاریخ انقضا، امکان تمدید وجود ندارد."], 422);
            }

            if($daysRemaining < 0) {
                $expirationDate = $now;
            }

            $ad->ad_expiration_date = $expirationDate->addDays(30);
            $ad->save();

            if($request->special == '1' || $request->liftup == '1') {
                return $this->directPay($request, $ad, true);
            }
        }

        return response()->json(['message' => 'آگهی شما با موفقیت تمدید شد.'], 200);
    }

    public function directPay(Request $request, $ad, $ajax = false)
    {
        $ad = Hashids::connection('ads')->decode($ad);
        if(count($ad) == 0) {
            if($ajax) {
                return response()->json(['message' => 'آگهی مورد نظر یافت نشد.'], 422);
            }

            abort(404);
        }
        $ad = $ad[0];

        $ad = Ad::find($ad);

        $user = auth()->user();
        // This ad belongs to correct user.
        if($ad->user_id != $user->id) {
            abort(404);
        }

        // Has not been removed nor draft.
        if(!in_array($ad->status, ['p', 'u', 'e'])) {
            abort(404);
        }

        // It is not rejected.
        if($ad->status_confirm == 'r') {
            abort(404);
        }

        if( $request->special == '1' || $request->liftup == '1' ) {
            $now = Carbon::now();
            $cost = 0;
            $transactionDescription = '';
            if(is_null($ad->special_expiration_date)) {
                $daysRemaining = 0;
            } else {
                $daysRemaining = $now->floatDiffInDays(Carbon::parse($ad->special_expiration_date), false);
            }
            $xDaysTillExpire = Setting::get('ads.x-days-till-expire');

            if($request->special == '1') {
                if($ad->special && $daysRemaining > $xDaysTillExpire) {
                    if($ajax) {
                        return response()->json(['message' => 'از قبل ویژه شده است.'], 422);
                    }

                    return redirect()->route('home')->withWarning('از قبل ویژه شده است.');
                }

                $cost += Setting::get('ads.cost');
                $transactionDescription .= 'ویژه + ';
            }

            if($request->liftup == '1') {
                if($ad->liftup && $daysRemaining > $xDaysTillExpire) {
                    if($ajax) {
                        return response()->json(['message' => 'از قبل آسانسور شده است.'], 422);
                    }

                    return redirect()->route('home')->withWarning('از قبل آسانسور شده است.');
                }

                $cost += Setting::get('ads.cost-liftup');
                $transactionDescription .= 'آسانسور';
            }
            $transactionDescription = rtrim($transactionDescription, ' +');

            $transaction = Transaction::create([
                'verified' => 0,
                'bank' => 'pasargad', // TODO: Get it from user input.
                'user_id' => $user->id,
                'ad_id' => $ad->id,
                'order_id' => null,
                'reference_number' => null,
                'cost' => $cost,
                'cost_paid' => 0,
                'description' => $transactionDescription,
                'requested_at' => $now,
                'paid_at' => null,
            ]);

            $invoiceNumber = $transaction->id;
            $invoiceDate = $transaction->requested_at->format('Y/m/d H:i:s');

            app('App\Http\Controllers\Site\PayController')
                ->setThankYouData([
                    'invoiceNumber' => $invoiceNumber,
                    'invoiceDate' => $invoiceDate,
                    'cost' => $cost * 10, // Toman to Rial
                    'liftup' => $request->liftup,
                    'special' => $request->special,
                ]);

            if($ajax) {
                return response()->json([
                    'message' => 'به درگاه هدایت می شوید...',
                    'goto' => route('site.ads.pay.thank-you')
                ], 200);
            }

            return view('site.ads.pay.thank-you');
        }

        if($ajax) {
            return response()->json([
                'message' => 'به صفحه اصلی هدایت میشوید...',
                'goto' => route('home')
            ], 422);
        }

        return redirect()->route('home');
    }

    /*public function setSold(int $id)
    {
        Ad::where('user_id', auth()->user()->id)->where('id', $id)->update(['sold' => 's']);
    }

    public function setUnsold(int $id)
    {
        Ad::where('user_id', auth()->user()->id)->where('id', $id)->update(['sold' => 'u']);
    }*/
}
