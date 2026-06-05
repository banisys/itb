<?php

namespace App\Http\Controllers\Admin;

use App\Models\Document;
use App\Models\LatLonLog;
use App\Models\Message;
use App\Models\Seller;
use App\Models\SellerBranch;
use Carbon\Carbon;
use App\Lib\Traits\DocumentTrait;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use App\Models\UserAction;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Morilog\Jalali\CalendarUtils;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;

/**
 * Class LogoController
 * @package App\Http\Controllers\Admin
 */
class BranchesController extends AdminController
{
    use DocumentTrait;

    protected $model = 'App\Models\Document';

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function index(Request $request)
    {
        $this->authorize('_list', $this->model);
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $per_page = 20;
        if ($col === 'created_at') {
            $col = 'api_seller_branches.created_at';
        } elseif ($col === 'checked_at') {
            $col = 'api_seller_branches.checked_at';
        }
        $branches = SellerBranch::
        with(
            [
                'logs' => function ($q) {
                    $q->orderBy('created_at', 'desc');
                },
                'documents' => function ($q) {
                    $q->with(['extras'])->orderBy('created_at', 'desc');
                }
            ])->
        leftJoin('api_sellers', function ($join) {
            $join->on('api_sellers.id', '=', 'api_seller_branches.seller_id');
        })->
        leftJoin('api_documents', function ($join) {
            $join->on('api_documents.seller_branch_id', '=', 'api_seller_branches.id');
        })->
        leftJoin('api_document_extras', function ($join) {
            $join->on('api_document_extras.document_id', '=', 'api_documents.id')->
            where('api_document_extras.key', 'address');
        })->
        leftJoin('api_files', function ($join) {
            $join->on('api_files.fileable_id', '=', 'api_documents.id')->
            where('api_files.fileable_type', 'document');
        })->
        whereHas('documents')->
        where(function ($query) use ($request) {
            if ($request->description) {
                $query->where('api_seller_branches.description', $request->description);
            }
            if ($request->status) {
                $query->where('api_seller_branches.status', $request->status);
            }
            if ($request->user_id) {
                $query->where('api_sellers.user_id', $request->user_id);
            }
        })->
        select(
            'api_seller_branches.id AS id',
            'api_sellers.id AS seller_id',
            'api_sellers.store_name',
            'api_seller_branches.lat AS lat',
            'api_seller_branches.lon AS lon',
            'api_seller_branches.zoom AS zoom',
            'api_seller_branches.title AS title',
            'api_seller_branches.status AS branch_status',
            'api_documents.status AS address_status',
            'api_seller_branches.created_at',
            'api_seller_branches.checked_at',
            'api_seller_branches.description as branch_description',
            'api_documents.description as document_description',
            'api_documents.id as document_id',
            'api_documents.status AS document_status',
            'api_document_extras.value AS document_address',
        )->
        orderBy($col, $dir)->
        groupBy('api_seller_branches.id')->
        paginate($per_page)->toArray();
        foreach ($branches['data'] as $key => $branch) {
            $created_at = CalendarUtils::strftime('Y/m/d H:i:s', strtotime($branch['created_at']));
            if ($branch['checked_at']) {
                $checked_at = CalendarUtils::strftime('Y/m/d H:i:s', strtotime($branch['checked_at']));
            } else {
                $checked_at = '-';
            }
            $branch['created_at'] = $created_at;
            $branch['checked_at'] = $checked_at;
            $branch['document_image'] = route('admin.documents.image', ['id' => $branch['document_id'], 's' => 'sm']);
            $branch['original_image'] = route('admin.documents.image', ['id' => $branch['document_id']]);
            foreach ($branch['documents'] as $key1 => $document) {
                $document['document_image'] = route('admin.documents.image', ['id' => $document['id'], 's' => 'sm']);
                $document['original_image'] = route('admin.documents.image', ['id' => $document['id']]);
                $branch['documents'][$key1] = $document;
            }
            $branches['data'][$key] = $branch;
        }
        return response($branches);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function approve(Request $request): JsonResponse
    {
        $branch = SellerBranch::findOrFail($request->branch_id);
        $lat = $request->final_lat ?: $branch->lat;
        $lon = $request->final_lon ?: $branch->lon;
        $zoom = $request->final_zoom ?: $branch->zoom;
        $branch->update(
            [
                'lat' => $lat,
                'lon' => $lon,
                'zoom' => $zoom,
                'checked_at' => Carbon::now(),
                'status' => 'a',
                'description' => null
            ]
        );
        $log = $branch->logs()->latest()->first();
        $log->status = 'a';
        $log->description = null;
        $log->save();
        $document = $branch->documents()->latest()->first();
        if ($document) {
            $document->status = 'a';
            $document->description = null;
            $document->save();
        }
        UserAction::create([
            'user_id' => auth()->user()->id,
            'action' => 'approving seller branch',
            'actionable_id' => $request->seller_id,
            'actionable_type' => 'seller',
        ]);
        //$logs_count = LatLonLog::where('status', 'p')->count();
        return response()->json([
            'message' => 'شعبه با موفقیت تایید شد!',
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function reject(Request $request): JsonResponse
    {
        $sender = auth()->user();
        $receiver = Seller::findOrFail($request->seller_id)->user;
        $branch = SellerBranch::findOrFail($request->branch_id);
        $text = 'فروشنده ی گرامی شعبه ی  ' . $branch->title . ' به دلیل ' . $request->reject_reason . ' تایید نشد! ';
        Message::create([
            'user_sender_id' => $sender->id,
            'user_receiver_id' => $receiver->id,
            'subject' => 'رد شعبه ی ثبت شده',
            'text' => $text,
            'can_reply' => 0,
            'sender_group' => $sender->group,
            'receiver_group' => $receiver->group,
        ]);
        $branch->status = 'r';
        $branch->description = $request->reject_reason;
        $branch->checked_at = Carbon::now();
        $log = $branch->logs()->latest()->first();
        $log->status = 'r';
        $log->description = $request->reject_reason;
        $log->save();
        $document = $branch->documents()->latest()->first();
        if ($document) {
            $document->status = 'r';
            $document->description = $request->reject_reason;
            $document->save();
        }
        $branch->save();
        UserAction::create([
            'user_id' => $sender->id,
            'action' => 'rejecting registered branch',
            'actionable_id' => $request->seller_id,
            'actionable_type' => 'seller',
        ]);
        return response()->json(['message' => 'با موفقیت رد شد.']);
    }


    /**
     * @param $id
     * @return JsonResponse|void
     */
    public function destroy($id)
    {
        $branch = SellerBranch::findOrFail($id);
        $branch->logs()->delete();
        foreach ($branch->documents()->get() as $document) {
            Document::destroy($document->id);
        }
        $branch->save();
        UserAction::create([
            'user_id' => Auth::user()->id,
            'action' => 'destroy registered branch',
            'actionable_id' => $branch->seller_id,
            'actionable_type' => 'seller',
        ]);
        $branch->delete();
        return response()->json(['message' => 'با موفقیت حذف شد.']);
    }
}
