<?php

namespace App\Http\Controllers\Admin;

use App\Models\Ad;
use App\Models\File as ItbFile;
use App\Http\Controllers\AdminController;

use App\Lib\Traits\GetStatesTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\CacheClearTrait;
use App\Lib\Traits\GetTagsTrait;
use App\Http\Requests\Admin\AdRequest;

use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

use Intervention\Image\Facades\Image;
use Facades\App\Lib\PaymentPasargad\Parser;

use Carbon\Carbon;


/**
 * Class AdController
 * @package App\Http\Controllers\Admin
 */
class AdController extends AdminController
{
	use GetStatesTrait;
	use GetCategoriesTrait;
	use GetTagsTrait;
	use CacheClearTrait;

	protected $model = 'App\Models\Ad';
    protected $route = 'admin.ads';

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        $this->authorize('_list', $this->model);

        $user = auth()->user()->load('role');

        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $perPage = 20;

        $excludeId = (int)($request->input('id'));
        $parentId = (int)($request->input('parent_id'));
        $parentId = $parentId > 0 ? $parentId : null;
        $userId = $request->user_id ? (int)($request->user_id) : null;

        $ads = Ad::with([
                    'category', 'brand', 'cfields', 'district.city', 'tags',
                    'reports.message', 'images', 'owner', 'transactions'
                ])
                ->when($userId, function($query) use ($userId) {
                    $query->where('user_id', $userId);
                })
                ->when($parentId, function($query) use ($parentId, $excludeId) {
                    $query->where('id', '!=', $excludeId)
                            ->where(function($innerQuery) use ($parentId) {
                                $innerQuery->where('id', $parentId)
                                    ->orWhere('parent_id', $parentId);
                            });
                })
                /**
                 * `->whereNotIn('status', ['d', 'g'])` is not used
                 * because when another status added later
                 * that status would be excluded here too
                 */
                ->whereIn('status', ['p', 'u', 'e', 'r'])
                ->orderBy($col, $dir)
                ->paginate($perPage);

        if($request->wantsJson()) {
            return $ads;
        }

        return view('admin.ads.index', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        if(!request()->user_id) {
            abort(404);
        }

        $userId = (int)(request()->user_id);
    }


    /**
     * @param AdRequest $request
     * @return void
     */
    public function store(AdRequest $request): void
    {
        if(!$request->user_id) {
            abort(404);
        }

        $userId = (int)($request->user_id);
    }


    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     */
    public function edit(int $id)
    {
        //
    }


    /**
     * @param $id
     * @param AdRequest $request
     * @return RedirectResponse
     */
    public function update($id, AdRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $ad = Ad::whereNull('parent_id')->with('lastChild')->findOrFail($id);
            $ad->update([
                'category_id' => $request->category_id,
                'brand_id' => $request->brand_id,
                'product_id' => $request->brand_id && $request->product_id ? $request->product_id : null,
                'title' => $request->title,
                'district_id' => $request->district_id,
                'guaranty' => $request->guaranty,
                'ad_type' => $request->ad_type,
                'price_type' => $request->price_type,
                'price' => $request->price,
                'genuineness' => $request->genuineness,
                'liftup' => $request->liftup,
                'special' => $request->special,
                'product_condition' => $request->product_condition,
                'status_confirm' => 'c',
                'status' => 'u',
                'sell_reason' => $request->sell_reason,
                'description' => $request->description,
                'link' => $request->link,
                'can_answer_from' => $request->can_answer_from,
                'can_answer_to' => $request->can_answer_to,
                'ad_rank' => $request->ad_rank,
                'publish_date' => $request->publish_date,
                'ad_expiration_date' => $request->ad_expiration_date,
                'special_expiration_date' => $ad->special == 0 && $request->special && is_null($ad->special_expiration_date) ? Carbon::now()->addDays(30) : $ad->special_expiration_date,
            ]);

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
            $userId = (int)($request->user_id);
            if($adTempImages = Session::get('ad_temp_images_' . $userId)) {
                foreach($adTempImages as $adTempImage) {
                    $ad->image()->create(['path' => $adTempImage]);
                }
            }
            if(isset($request->deleted_images)) {
                $ad->images()->whereIn('id', $request->deleted_images)->delete();
            }

            Session::forget('ad_temp_images_' . $userId);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors($e->getMessage().': '.$e->getLine().': '.$e->getFile())->withInput();
        }

        return redirect()->back()->withErrors('با موفقیت ویرایش شد.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $ad = Ad::where('id', $id)->firstOrFail();
        $ad->delete();

        return response()->json(null, 204);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function uploadImage(Request $request): JsonResponse
    {
        if(!$request->user_id) {
            abort(404);
        }

        if($request->has('image')) {
            try {
                DB::beginTransaction();

                $userId = (int)($request->user_id);
                $imageCount = 0;
                if($request->ad) {
                    $adId = (int)($request->ad);
                    $adTempImages = Session::get('ad_temp_images_' . $userId);
                    $imageCount = $adTempImages ? count($adTempImages) : 0;

                    $ad = Ad::with('images', 'lastChild.images')
                                ->whereNull('parent_id')
                                ->where('id', $adId)
                                ->where('user_id', $userId)
                                ->first();

                    if($ad) {
                        if($ad->lastChild && $ad->lastChild->status_confirm != 'c') {
                            $imageCount += count($ad->lastChild->images);
                        } elseif($ad->status_confirm != 'c') {
                            $imageCount += count($ad->images);
                        }
                    }
                } else {
                    $draftAd = Ad::with('images')
                            ->where('user_id', $userId)
                            ->where('status', 'd')
                            ->first();

                    if($draftAd) {
                        $imageCount = count($draftAd->images);
                    } else {
                        $draftAd = Ad::create([
                            'user_id' => $userId,
                        ]);
                    }
                }

                if($imageCount >= 10) {
                    return response()->json(['errors' => ['حداکثر میتوان 10 تصویر بارگذاری کرد.']], 422);
                }

                if(!isset($ad) && !isset($draftAd)) {
                    return response()->json(['errors' => ['Err!']], 422);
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

                // Get filename
                $extension = Ad::DEFAULT_IMAGE_EXTENSION;
                $image = Image::make($request->image)->encode($extension);
                $fileName = Str::random(40);

                // Upload main file
                $mainFileName = $fileName.'.'.$extension;
                $uploadTo = $saveTo.'/'.$mainFileName;
                Storage::disk('ftp')->put($uploadTo, (string)($image));

                // Upload thumbnails
                $sizes = Ad::getSize(['tm', 'sm']);
                foreach($sizes as $size) {
                    $resizedImage = Image::make($request->image)->resize($size[0], $size[1])->encode($extension);
                    $thumbName = $fileName.'-'.$size[0].'x'.$size[1].'.'.$extension;
                    $upload = $saveTo.'/'.$thumbName;
                    Storage::disk('ftp')->put($upload, (string)($resizedImage));
                }

                if($request->ad) {
                    if(!Session::has('ad_temp_images_' . $userId)) {
                        Session::put('ad_temp_images_' . $userId, []);
                    }
                    Session::push('ad_temp_images_' . $userId, $uploadTo);
                    $image = count(Session::get('ad_temp_images_' . $userId)) - 1;
                } else {
                    $image = $draftAd->image()->create(['path' => $uploadTo]);
                }

                DB::commit();

                return response()->json(['imageId' => is_object($image) ? $image->id : $image], 200);
            } catch (\Exception $e) {
                DB::rollback();
                return response()->json(['errors' => [$e->getMessage().': '.$e->getLine().': '.$e->getFile()]], 500);
            }
        }
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function deleteImage($id, Request $request): JsonResponse
    {

        if(!$request->user_id) {
            abort(404);
        }

        if($request->delete_temp_image) {
            if(Session::has('ad_temp_images_' . $request->user_id)) {
                Session::forget('ad_temp_images_' . $request->user_id . '.' . $id);

                return response()->json(null, 204);
            }
        } else {
            // delete image in the process of creating ad (NOT IN EDITING).
            $image = ItbFile::with(['fileable' => function($query) use ($request) {
                    $query->where('status_confirm', '!=', 'c')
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

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function approve(Request $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            // Approve parents.
            // To set the `special_expiration_date` for 30 days if it's paid for being special.
            $expirationDate = 'IF(ad_expiration_date IS NULL, ADDDATE(NOW(), INTERVAL 30 DAY), ad_expiration_date)';
            Ad::where('status_confirm', '!=', 'c')
                ->whereIn('status', ['p', 'u'])
                ->whereIn('id', $request->ids)
                ->whereNull('parent_id')
                ->update([
                    'status_confirm' => 'c',
                    'status' => 'p',
                    'publish_date' => Carbon::now()->format('Y-m-d H:i:s'),
                    'ad_expiration_date' => DB::raw($expirationDate),
                    'special_expiration_date' => DB::raw($expirationDate),
                ]);

            $this->approveEdit($request);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => $e->getMessage().': '.$e->getLine().': '.$e->getFile()], 500);
        }

        return response()->json(['message' => 'با موفقیت تائید شد.'], 200);
    }

    /**
     * @param Request $request
     */
    public function approveEdit(Request $request)
    {
        // Approve childs.
        $childAds = Ad::with('parent')
            ->where('status_confirm', '!=', 'c')
            ->whereIn('status', ['p', 'u', 'e', 'r'])
            ->whereIn('id', $request->ids)
            ->whereNotNull('parent_id')
            ->get();

        $expirationDate = 'IF(ad_expiration_date IS NULL, ADDDATE(NOW(), INTERVAL 30 DAY), ad_expiration_date)';
        foreach($childAds as $childAd) {
            $updateData = [
                'category_id' => $childAd->category_id,
                'brand_id' => $childAd->brand_id,
                'product_id' => $childAd->product_id,
                'title' => $childAd->title,
                'slug' => $childAd->slug,
                'district_id' => $childAd->district_id,
                'guaranty' => $childAd->guaranty,
                'ad_type' => $childAd->ad_type,
                'price_type' => $childAd->price_type,
                'price' => $childAd->price,
                'genuineness' => $childAd->genuineness,
                'liftup' => $childAd->liftup,
                'product_condition' => $childAd->product_condition,
                'sell_reason' => $childAd->sell_reason,
                'description' => $childAd->description,
                'link' => $childAd->link,
                'can_answer_from' => $childAd->can_answer_from,
                'can_answer_to' => $childAd->can_answer_to,
                'ad_expiration_date' => DB::raw($expirationDate),
                'special_expiration_date' => DB::raw($expirationDate),
            ];

            if($request->fundamentally == '1') {
                // If it has not got 'g' status in previous iteration.
                if($childAd->parent->status != 'g') {
                    $newAd = $childAd->parent->replicate();
                    $newAd->save();

                    // Delete previous cfields
                    $childAd->parent->cfields()->detach();

                    // Delete previous tags
                    $childAd->parent->tags()->detach();

                    // Update previous images
                    $childAd->parent->images()->delete();
                    $childAd->images()->update(['fileable_id' => $newAd->id]);

                    // Update parent ad to be 'Gone:410'
                    $childAd->parent->update(['status' => 'g']);

                    $canonical = route('ads.show', [
                        'id' => $childAd->parent->hashid,
                        'slug' => $childAd->parent->slug
                    ]);
                    Cache::forget($canonical);

                    // Update child's parent_id to its new parent_id
                    $childAd->parent->children()->update(['parent_id' => $newAd->id]);

                    // Get updated $childAd
                    $childAd = Ad::with('parent')->where('id', $childAd->id)->first();
                }
            }

            $childAd->parent->update($updateData);

            // Custom Fields
            $childAd->parent->cfields()->detach();
            if(count($childAd->cfields)) {
                $childAdCfields = [];
                foreach($childAd->cfields as $childAdCfield) {
                    $childAdCfields[] = [
                        'ad_id' => $childAd->parent_id,
                        'cfield_id' => $childAdCfield->pivot->cfield_id,
                        'value' => $childAdCfield->pivot->value,
                    ];
                }
                DB::table('api_ad_cfield')->insert($childAdCfields);
            }
            $childAd->cfields()->detach();

            // Tags
            $childAd->parent->tags()->detach();
            if(count($childAd->tags)) {
                $childAdTags = [];
                foreach($childAd->tags as $childAdTag) {
                    $childAdTags[] = [
                        'ad_id' => $childAd->parent_id,
                        'tag_id' => $childAdTag->pivot->tag_id,
                    ];
                }
                DB::table('api_ad_tag')->insert($childAdTags);
            }
            $childAd->tags()->detach();

            // Images
            if($request->fundamentally != '1') {
                $childAd->parent->images()->delete();
                $childAd->images()->update(['fileable_id' => $childAd->parent_id]);
            }

            $childAd->status_confirm = 'c';
            $childAd->save();
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function reject(Request $request): JsonResponse
    {
        Ad::where('status_confirm', '!=', 'r')
            ->whereIn('status', ['p', 'u'])
            ->whereIn('id', $request->ids)
            ->update([
                'status_confirm' => 'r',
                'comment' => $request->reject_reason ?? 'رد شد',
            ]);
        return response()->json(['message' => 'با موفقیت رد شد.'], 200);
    }
}
