<?php

namespace App\Http\Controllers\Api\V1\SellerPanel;

use App\Models\City;
use App\Models\Document;
use App\Http\Controllers\SellerController;
use App\Lib\Traits\FileTrait;
use App\Rules\XSS;
use App\Models\State;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\Foundation;
use Illuminate\Contracts\Routing;
use Illuminate\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class StoreInfosController extends SellerController
{
    use FileTrait;

    /**
     * @return Response
     */
    public function getBranches(): Response
    {
        return response(['branches' => Auth::user()->seller->
        branches()->
        take(20)->
        get()]);
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    public function editBranch(Request $request)
    {
        $user = Auth::user();
        $seller = $user->seller;
        Validator::make($request->all(), [
            'id' => [new XSS()],
            'lat' => ['required', 'numeric', new XSS()],
            'lon' => ['required', 'numeric', new XSS()],
            'title' => ['required', 'max:191', new XSS()],
            'zoom' => ['required', 'numeric', new XSS()],
        ])->validate();
        $branch = $request->all();
        if (isset($branch['id'])) {
            $id = $branch['id'];
            $related_branch = $seller->branches()->findOrFail($id);
            $branch['status'] = $related_branch->status;
            if ($related_branch->lat != $branch['lat'] || $related_branch->lon != $branch['lon'] || $related_branch->title != $branch['title']) {
                if ($related_branch->status != 'w') {
                    $branch['status'] = 's';
                }
            }
            $related_branch->update($branch);
            unset($branch['id']);
            $branch = $related_branch->logs()->create($branch);
        } else {
            $related_branch = $seller->branches()->create($branch);
            $branch = $related_branch->logs()->create($branch);
            $branch['status'] = 'w';
        }
        return response(['branch' => $branch]);
    }

    /**
     * @param Request $request
     * @return Foundation\Application|Routing\ResponseFactory|Http\Response
     */
    public function destroyBranch(Request $request)
    {
        $user = Auth::user();
        if (isset($request->all()['id'])) {
            $branch = $user->seller->branches()->where('id', $request->all()['id'])->first();
            if ($branch) {
                $document = $branch->document;
                if ($document) {
                    $file = $document->file;
                    if ($file) {
                        $this->destroyFile($file);
                    }
                    $document->extras()->delete();
                    $document->delete();
                }
                $branch->delete();
            }
        }
        return response(['message' => 'done!']);
    }


    /**
     * @param Request $request
     * @return Foundation\Application| Routing\ResponseFactory|Http\Response
     */
    public function getStoreInfos(Request $request)
    {
        $user = Auth::user();
        $seller = $user->seller;
        $states = State::pluckGroupCities();
        $city_name = '';
        foreach ($states as $state) {
            foreach ($state as $key => $item) {
                if ($key === $user->city_id) {
                    $city_name = $item;
                }
            }
        }
        $address_status = Document::where('user_id', $seller->user_id)->where('type', 'address_document')->where('status', 'a')->exists();
        if ($seller->latLonLog && $seller->latLonLog->status === 'p') {
            $related_lat = $seller->latLonLog->lat;
            $related_lon = $seller->latLonLog->lon;
            $related_zoom = $seller->latLonLog->zoom;
            $lat_lon_status = 'p';
        } elseif ($seller->lat && $seller->lon) {
            $related_lat = $seller->lat;
            $related_lon = $seller->lon;
            $related_zoom = $seller->zoom;
            $lat_lon_status = 'a';
        } else {
            $city = City::find($user->city_id);
            $related_lat = $city ? $city->lat : 35.6833306;
            $related_lon = $city ? $city->lon : 51.333332;
            $related_zoom = $city ?  $city->zoom : 15;
            $lat_lon_status = 'a';
        }
        if ($seller->lastUpdatedLogo('a')->first() || $seller->lastUpdatedLogo('p')->first()) {
            $logo_src = $seller->lastUpdatedLogo('g')->first()->url['small'];
        } elseif ($seller->logo()->first()) {
            $logo_src = $seller->logo()->first()->url['small'];
        } else {
            $logo_src = null;
        }
        // => just local
        //$logo_src = str_replace('https://www.itbazar.com/uploadfiles/', 'http://127.0.0.1:8000/storage/', $logo_src);
        // => just local
        $details = [
            'logo_src' => $logo_src,
            'logo_status' => $seller->lastUpdatedLogo('p')->first() ? 'p' : 'a',
            'social_networks' => [
                'telegram' => $seller->telegram,
                'website' => $seller->website,
                'linkedin' => $seller->linkedin,
                'instagram' => $seller->instagram
            ],
            //
            "lat" => $related_lat,
            "lon" => $related_lon,
            "zoom" => $related_zoom,
            "lat_lon_status" => $lat_lon_status,
            'store_name' => $seller->store_name,
            'manager_name' => $seller->manager_name,
            'tel' => $seller->tel,
            'manager_email' => $seller->manager_email,
            'mobile' => $user->mobile,
            'mobile_public' => $user->mobile_public,
            'fax' => $seller->fax,
            'city_name' => $city_name,
            'website' => $seller->website,
            'telegram' => $seller->telegram,
            'linkedin' => $seller->linkedin,
            'instagram' => $seller->instagram,
            'address' => $seller->address,
            //'address_status' => $address_status,
            'address_status' => true,
            'activity_description' => $seller->activity_description,
        ];


        //local => delete
        //$logo_src = str_replace('https://www.itbazar.com/uploadfiles/', 'http://127.0.0.1:8000/storage/', $details['logo_src']);
        //$details['logo_src'] = $logo_src;
        //local => delete

        return response(['details' => $details], 200);
    }

    /**
     * @param Request $request
     * @return Foundation\Application|Routing\ResponseFactory|Http\Response
     */
    public function updateStoreInfos(Request $request)
    {
        $user = auth()->user();
        $seller = $user->seller;
        if (!$user->seller) {
            return response('دسترسی غیر مجاز!', 403);
        }
        if ($request->logo_image) {
            if ($seller->lastUpdatedLogo('g')->first()) {
                $this->destroyFile($seller->lastUpdatedLogo('g')->first());
            }
            $result = $this->storeBase64File($request->logo_image, 'jpg', 'public/sellers', 'sellers/', 1024, [
                'fileable_id' => $seller->id,
                'fileable_type' => 'seller',
                'ordering' => 3,
                'status' => 'p'
            ],
                false,
                'app/public/sellers/',
                'seller'
            );
            if ($result === 'max-size') {
                return response(['type' => 'error', 'message' => 'حداکثر حجم مجاز برای لگو یک مگابایت تعیین شده!'], 403);
            }
            if ($result === 'failed') {
                return response(['type' => 'error', 'message' => 'خطای سرور مرکزی!'], 500);
            }
        }
        if ($request->from && $request->from === 'geo' && $request->lat && $request->lon) {
            if (!$seller->latLonLog) {
                $seller->latLonLog()->create
                ([
                    'lat' => $request->lat,
                    'lon' => $request->lon,
                    'zoom' => $request->zoom,
                ]);
            } else {
                $seller->latLonLog()->update
                ([
                    'lat' => $request->lat,
                    'lon' => $request->lon,
                    'zoom' => $request->zoom,
                    'created_at' => Carbon::now(),
                    'status' => 'p'
                ]);
            }
        }
        $user->update([
            'mobile_public' => $request->mobile_public,
        ]);
        return response(['type' => 'success', 'message' => 'اطلاعات فروشگاه با موفقیت ویرایش شد!'], 200);
    }
}
