<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use App\Lib\Traits\DocumentTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Requests\Seller\DocumentRequest;
use App\Models\Document;
use Morilog\Jalali\CalendarUtils;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Class DocumentController
 * @package App\Http\Controllers\Seller
 */
class DocumentController extends SellerController
{
    use DocumentTrait;

    /**
     * @return View
     */
    public function index(): View
    {
        $user = auth()->user();
        $docs = [];

        // National Card
        $nationalCard = Document::where('user_id', $user->id)->where('type', 'national_card')->orderBy('id', 'desc')->first();
        if($nationalCard) {
            $docs[$nationalCard->type][] = [
                'image' => route('seller.documents.image', ['id' => $nationalCard->id, 's' => 'sm']),
                'description' => $nationalCard->description,
                'status' => $nationalCard->status,
                'national_code' => $user->national_code,
            ];
        }

        // Business License
        $businessLicense = Document::where('user_id', $user->id)->where('type', 'business_license')->orderBy('id', 'desc')->first();
        if($businessLicense) {
            $docs[$businessLicense->type][] = [
                'image' => route('seller.documents.image', ['id' => $businessLicense->id, 's' => 'sm']),
                'description' => $businessLicense->description,
                'status' => $businessLicense->status,
                'expiration_date' => $businessLicense->getExtraValue('expiration_date'),
            ];
        }

        // Address Document
        $addressDocument = Document::where('user_id', $user->id)->where('type', 'address_document')->orderBy('id', 'desc')->first();
        if($addressDocument) {
            $docs[$addressDocument->type][] = [
                'image' => route('seller.documents.image', ['id' => $addressDocument->id, 's' => 'sm']),
                'description' => $addressDocument->description,
                'status' => $addressDocument->status,
                // 'address' => $user->seller->address,
                'address' => null,
            ];
        }

        // Agency
        $agencies = Document::where('user_id', $user->id)
                            ->where('type', 'agency')
                            ->orderBy('id', 'desc')
                            ->take(4)
                            ->get();

        foreach($agencies as $key => $agency) {
            $docs['agency'][$key]['image'] = route('seller.documents.image', ['id' => $agency->id, 's' => 'sm']);
            $docs['agency'][$key]['description'] = $agency->description;
            $docs['agency'][$key]['status'] = $agency->status;
        }

        $userDocuments = Document::select(['id', 'type', 'status', 'created_at'])
                                ->with('file:fileable_id,path')
                                ->where('user_id', $user->id)
                                ->where('status', 'a')
                                ->get();
        $docsHistory = [];
        foreach($userDocuments as $userDocument) {
            $docsHistory[] = [
                'type' => Document::getType($userDocument->type),
                'image' => route('seller.documents.image', ['id' => $userDocument->id, 's' => 'tm']),
                'main_image' => route('seller.documents.image', ['id' => $userDocument->id]),
                'status' => $userDocument->status,
                'created_at' => CalendarUtils::strftime('Y/m/d', strtotime($userDocument->created_at)),
            ];
        }

        $data = [
            'route' => Route::current(),
            'docs' => $docs,
            'docsHistory' => $docsHistory,
        ];

        return view('seller.documents.index', $data);
    }


    /**
     * @param $id
     * @param Request $request
     * @return null
     */
    public function image($id, Request $request)
    {
        return $this->getImage($id, $request, auth()->user()->id);
    }


    /**
     * @param DocumentRequest $request
     * @return JsonResponse|null
     */
    public function store(DocumentRequest $request): ?JsonResponse
    {
        return $this->storeParent($request);
    }
}
