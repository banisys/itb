<?php

namespace App\Http\Controllers\Api\V1\SellerPanel;

use App\Http\Controllers\SellerController;
use App\Lib\Traits\DocumentTrait;
use App\Rules\AlreadyUploaded;
use App\Rules\NationalCode;
use App\Rules\XSS;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Morilog\Jalali\CalendarUtils;
use Illuminate\Http;

/**
 * Class DocumentController
 * @package App\Http\Controllers\Seller
 */
class DocumentController extends SellerController
{
    use DocumentTrait;

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Http\Response
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $docs = [];
        // National Card
        $nationalCard = Document::where('user_id', $user->id)->where('type', 'national_card')->orderBy('id', 'desc')->first();
        if ($nationalCard) {
            $docs[$nationalCard->type][] = [
                'image' => route('seller.documents.image', ['id' => $nationalCard->id, 's' => 'sm']),
                'description' => $nationalCard->description,
                'status' => $nationalCard->status,
                'national_code' => $user->national_code,
            ];
        }

        // Business License
        $businessLicense = Document::where('user_id', $user->id)->where('type', 'business_license')->orderBy('id', 'desc')->first();
        if ($businessLicense) {
            $docs[$businessLicense->type][] = [
                'image' => route('seller.documents.image', ['id' => $businessLicense->id, 's' => 'sm']),
                'description' => $businessLicense->description,
                'status' => $businessLicense->status,
                'expiration_date' => $businessLicense->getExtraValue('expiration_date'),
            ];
        }

        // Address Document
        $addressDocument = Document::where('user_id', $user->id)->where('type', 'address_document')->whereNull('seller_branch_id')->orderBy('id', 'desc')->first();
        if ($addressDocument) {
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

        foreach ($agencies as $key => $agency) {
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

        foreach ($userDocuments as $userDocument) {
            $docsHistory[] = [
                'type' => Document::getType($userDocument->type),
                'image' => route('seller.documents.image', ['id' => $userDocument->id, 's' => 'tm']),
                'main_image' => route('seller.documents.image', ['id' => $userDocument->id]),
                'status' => $userDocument->status,
                'created_at' => CalendarUtils::strftime('Y/m/d', strtotime($userDocument->created_at)),
            ];
        }

        $branches = $user->seller->branches()->with(['documents'])->get();
        foreach ($branches as $key => $branch) {
            if ($branch['documents']) {
                $document = $branch['documents']->last();
                if($document){
                    $branch['document'] = [
                        'image' => route('seller.documents.image', ['id' => $document['id'], 's' => 'sm']),
                        'description' => $document['description'],
                        'status' => $document['status'],
                        //'address' => $user->seller->address,
                        'address' => null,
                    ];
                }
                foreach ($branch['documents'] as $document){
                    $docsHistory[] = [
                        'type' => Document::getType($document->type) . ' - ' . $branch->title ,
                        'image' => route('seller.documents.image', ['id' => $document->id, 's' => 'tm']),
                        'main_image' => route('seller.documents.image', ['id' => $document->id]),
                        'status' => $document->status,
                        'created_at' => CalendarUtils::strftime('Y/m/d', strtotime($document->created_at)),
                    ];
                }
            }
            $branches[$key] = $branch;
        }

        $data = [
            //'route' => Route::current(),
            'docs' => $docs,
            'docsHistory' => $docsHistory,
            'branches' => $branches,
        ];
        return response($data);
        //return view('seller.documents.index', $data);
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
     * @param Request $request
     * @return false|Http\JsonResponse
     * @throws ValidationException
     */
    public function store(Request $request)
    {
        $rules = [
            'type' => [
                'required',
                //'in:address_document,agency,national_card,business_license',
                new XSS()
            ],
            'business_license_expiration_date' => [
                'nullable',
                'required_with:business_license',
                function ($attribute, $value, $fail) {
                    if (Carbon::hasFormat($value, 'Y/m/d') === false) {
                        $fail($attribute . ' اشتباه است.');
                    }
                },
                new XSS()
            ],
            'agency_expiration_date' => [
                'nullable',
                'required_with:agency',
                function ($attribute, $value, $fail) {
                    if (Carbon::hasFormat($value, 'Y/m/d') === false) {
                        $fail($attribute . ' اشتباه است.');
                    }
                },
                new XSS()
            ],
            'national_code' => [
                'nullable',
                'required_with:national_card',
                new NationalCode,
                new XSS()
            ],
            'address' => [
                'nullable',
                'required_with:address_document',
                'string',
                'max:300',
                new XSS()
            ],
            'address_document' => [
                new AlreadyUploaded,
                new XSS()
            ],
            'agency' => [
                new AlreadyUploaded,
                new XSS()
            ],
            'national_card' => [
                new AlreadyUploaded,
                new XSS()
            ],
            'business_license' => [
                new AlreadyUploaded,
                new XSS()
            ],
        ];
        Validator::make($request->all(), $rules)->validate();
        return $this->storeParent($request);
    }
}