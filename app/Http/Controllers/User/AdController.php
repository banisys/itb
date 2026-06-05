<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\UserController as UserController;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Ad;
use App\Models\File as ItbFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use App\Lib\Traits\GetStatesTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetTagsTrait;
use App\Http\Requests\User\AdRequest;

/**
 * Class AdController
 * @package App\Http\Controllers\User
 */
class AdController extends UserController
{
	use GetStatesTrait;
	use GetCategoriesTrait;
	use GetGuarantiesTrait;
	use GetTagsTrait;


    /**
     * @return View|LengthAwarePaginator
     */
    public function index(): View|LengthAwarePaginator
    {
        $user = auth()->user();
        $ads = Ad::with([
            'category', 'cfields', 'guaranty', 'district',
            'comments', 'tags', 'reports.message', 'images'
        ])
        ->where('user_id', $user->id)
        ->paginate();

        return view('ads.index', compact('ads'));
    }


    /**
     * @return View|LengthAwarePaginator
     */
    public function create(): View|LengthAwarePaginator
    {
        $draftAd = Ad::with('image')->where('user_id', auth()->user()->id)->where('status', 'd')->first();

        $categories = $this->GetCategories();
        $products = DB::table('mobiles')->get();
        $categories[0]->children[0]->setRelation('products', $products);
        $states = $this->GetStates();
        $guaranties = $this->getGuaranties(request(), false);
        $tags = $this->getTags();

        if(old('cfield_label')) {
            $oldCfieldLabels = old('cfield_label');
        } else {
            $oldCfieldLabels = null;
        }

        if(old('cfields')) {
            $oldCfields = old('cfields');
        } else {
            $oldCfields = null;
        }

        if($draftAd && count($draftAd->cfields) && is_null(old('cfields'))) {
            foreach($draftAd->cfields as $cfield) {
                $oldCfields[$cfield->id] = $cfield->pivot->value;
                $oldCfieldLabels[$cfield->id] = $cfield->label;
            }
        }

        return view('ads.create', compact('draftAd', 'categories', 'states', 'guaranties', 'tags', 'oldCfieldLabels', 'oldCfields'));
    }

    /**
     * @param AdRequest $request
     * @return RedirectResponse
     */
    public function store(AdRequest $request): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $user = auth()->user();
            $ad = Ad::create([
                'user_id' => $user->id,
                'category_id' => $request->category_id,
                'title' => $request->title,
                'district_id' => $request->district_id,
                'guaranty_id' => $request->guaranty_id,
                'duration' => $request->guaranty_duration,
                'ad_type' => $request->ad_type,
                'price_type' => $request->price_type,
                'price' => $request->price,
                'genuineness' => $request->genuineness,
                'liftup' => $request->liftup ? $request->liftup : 0,
                'status' => $request->status,
                'product_condition' => $request->product_condition,
                'sell_reason' => $request->sell_reason,
                'description' => $request->description,
                'can_answer_from' => $request->can_answer_from,
                'can_answer_to' => $request->can_answer_to,
                'stars' => $request->stars,
                'expiration_date' => $request->expiration_date,
            ]);

            // Custom Fields
            if(isset($request->cfields)) {
                foreach($request->cfields as $cfieldId => $cfieldValue) {
                    if(!empty($cfieldValue)) {
                        $cfields[$cfieldId] = ['value' => $cfieldValue];
                    }
                }

                if(isset($cfields)) {
                    $ad->cfields()->attach($cfields);
                }
            }

            // Images|Gallery
            if($files = Session::get('ad_images')) {
                $adDirectories = ['ads', date('Y'), date('m')];
                $adsPath = '';
                foreach($adDirectories as $adDirectory) {
                    $adsPath .= $adDirectory.'/';

                    if(Storage::disk('ftp')->missing($adsPath)) {
                        Storage::disk('ftp')->makeDirectory($adsPath);
                    }
                }

                foreach($files as $file) {
                    $id = ItbFile::insertGetId([
                        'fileable_id' => $ad->id,
                        'fileable_type' => 'ad',
                        'path' => $file,
                        'created_at' => Carbon::now(),
                    ]);

                    $extension = pathinfo($file, PATHINFO_EXTENSION);
                    $path = "$adsPath{$id}.{$extension}";

                    Storage::disk('ftp')->move('temp_images/'.$file, $path);
                    ItbFile::where('id', $id)->update(['path' => $path]);
                }

                Session::forget('ad_images');
            }

            // Tags
            $ad->tags()->attach($request->tags);

            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->withErrors('Err!')->withInput();
        }
        return redirect()->back()->withMessage('با موفقیت درج شد.');
    }


    /**
     * @param $id
     * @return void
     */
    public function show($id): void
    {
        //
    }


    /**
     * @param $id
     * @return void
     */
    public function edit($id): void
    {
        //
    }


    /**
     * @param Request $request
     * @param $id
     * @return void
     */
    public function update(Request $request, $id): void
    {
        //
    }


    /**
     * @param $id
     * @return void
     */
    public function destroy($id): void
    {
        //
    }
}
