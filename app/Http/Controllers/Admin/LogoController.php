<?php

namespace App\Http\Controllers\Admin;

use App\Models\File;
use App\Lib\Traits\FileTrait;
use App\Models\Message;
use App\Models\Seller;
use Carbon\Carbon;
use Exception;
use App\Lib\Traits\DocumentTrait;
use Illuminate\Http\Request;
use App\Models\UserAction;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Response;
use Morilog\Jalali\CalendarUtils;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;

/**
 * Class LogoController
 * @package App\Http\Controllers\Admin
 */
class LogoController extends AdminController
{
    use DocumentTrait;
    use FileTrait;

    protected $model = 'App\Models\Document';

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function index(Request $request): mixed
    {
        $this->authorize('_list', $this->model);
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        if ($col === 'file_created_at') {
            $col = 'api_files.created_at';
        } elseif ($col === 'file_checked_at') {
            $col = 'api_files.checked_at';
        }
        $perPage = 20;
        $logos = File::where('api_files.fileable_type', 'seller')->
        where('api_files.ordering', 3)->
        leftJoin('api_sellers', function ($join) {
            $join->on('api_sellers.id', '=', 'api_files.fileable_id');
        })->
        where(function ($query) use ($request) {
            if ($request->description) {
                $query->where('api_files.description', $request->description);
            }
            if ($request->status) {
                $query->where('api_files.status', $request->status);
            }
            if ($request->user_id) {
                $query->where('api_sellers.user_id', $request->user_id);
            }
        })->
        select(
            'api_files.id AS id',
            'api_files.fileable_type',
            'api_files.fileable_id',
            'api_sellers.store_name AS seller_store_name',
            'api_sellers.website AS seller_website',
            'api_sellers.id AS seller_id',
            'api_files.path AS file_path',
            'api_files.status AS file_status',
            'api_files.id AS file_id',
            'api_files.created_at AS file_created_at',
            'api_files.checked_at AS file_checked_at',
            'api_files.description AS file_description'
        )->
        orderBy($col, $dir)->
        groupBy('api_files.id')->
        paginate($perPage);
        foreach ($logos as $key1 => $logo) {
            $seller = Seller::find($logo->seller_id);
            $files = [
                'uploaded' => $seller->lastUpdatedLogo('g')->first()->url['icon'],
                'approved' => $seller->logo()->first() ? $seller->logo()->first()->url['icon'] : null,
                'editable' => $seller->lastUpdatedLogo('g')->first()->url['original'],
            ];
            $logo['files'] = $files;
            $logo['file_created_at'] = CalendarUtils::strftime('Y/m/d H:i:s', strtotime($logo->file_created_at));
            if ($logo['file_checked_at']) {
                $logo['file_checked_at'] = CalendarUtils::strftime('Y/m/d H:i:s', strtotime($logo->file_checked_at));
            } else {
                $logo['file_checked_at'] = '-';
            }
            $logos [$key1] = $logo;
        }
        return $logos;
    }


    /**
     * @param Request $request
     * @return JsonResponse|Response
     */
    public function approve(Request $request): Response|JsonResponse
    {
        try {
            $seller = Seller::find($request->seller_id);
            $lLogo = $seller->lastUpdatedLogo('g')->first();
            $checked_at = Carbon::now();
            $created_at = $lLogo->created_at;
            $seller->lastUpdatedLogo('g')->update([
                'status' => 'a',
                'checked_at' => Carbon::now()
            ]);
            $logos = $seller->logo()->get();
            if (count($logos)) {
                foreach ($logos as $logo){
                    $this->destroyFile($logo);
                }
            }
            $result = $this->storeBase64File($request->editedImage, 'jpg', 'public/sellers', 'sellers/', 1024, [
                'fileable_id' => $seller->id,
                'fileable_type' => 'seller',
                'ordering' => 1,
                'status' => 'a'
            ],
                false,
                'app/public/sellers/',
                'seller',
                $checked_at,
                $created_at
            );
            if ($result === 'max-size') {
                return response(['type' => 'error', 'message' => 'حداکثر حجم مجاز برای لگو یک مکابایت تعیین شده!'], 403);
            }
            if ($result === 'failed') {
                return response(['type' => 'error', 'message' => 'خطای سرور مرکزی!'], 500);
            }
            UserAction::create([
                'user_id' => auth()->user()->id,
                'action' => 'approving logo',
                'actionable_id' => $request->seller_id,
                'actionable_type' => 'seller',
            ]);
        } catch (Exception $e) {
            return response()->json(['statusText' => $e->getMessage() . ' on: ' . $e->getLine() . ' on: ' . $e->getFile()], 500);
        }
        return response()->json(['message' => 'با موفقیت تائید شد.'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function reject(Request $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $sender = auth()->user();
            $receiver = Seller::findOrFail($request->seller_id)->user;
            $file = File::findOrFail($request->file_id);
            $text = 'فروشنده ی گرامی تصویر لوگوی شما به دلیل ' . $request->reject_reason . ' تایید نشد! ';
            Message::create([
                'user_sender_id' => $sender->id,
                'user_receiver_id' => $receiver->id,
                'subject' => 'رد تصویر لوگو',
                'text' => $text,
                'can_reply' => 0,
                'sender_group' => $sender->group,
                'receiver_group' => $receiver->group,
            ]);
            $file->status = 'r';
            $file->description = $request->reject_reason;
            $file->checked_at = Carbon::now();
            $file->save();
            UserAction::create([
                'user_id' => $sender->id,
                'action' => 'rejecting logo',
                'actionable_id' => $request->seller_id,
                'actionable_type' => 'seller',
            ]);
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['statusText' => $e->getMessage()], 500);
        }
        return response()->json(['message' => 'با موفقیت رد شد.'], 200);
    }


    /**
     * @param $id
     * @return JsonResponse|Response|void
     */
    public function destroy($id)
    {
        $user = auth()->user();
        try {
            DB::beginTransaction();
            $file = File::findOrFail($id);
            if ($file->fileable_type !== 'seller' && $file->ordering !== 3) {
                return response([], 403);
            }
            $seller = Seller::findOrFail($file->fileable_id);
            $this->destroyFile($file);
            UserAction::create([
                'user_id' => $user->id,
                'action' => 'destroying logo',
                'actionable_id' => $seller->id,
                'actionable_type' => 'seller',
            ]);
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['statusText' => $e->getMessage()], 500);
        }
    }
}
