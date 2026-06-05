<?php

namespace App\Http\Controllers\Admin;


use App\Models\Badge;
use App\Models\DocumentExtra;
use App\Models\File;
use App\Models\LatLonLog;
use App\Models\SellerBranch;
use Carbon\Carbon;
use Exception;
use App\Lib\Traits\DocumentTrait;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\DocumentRequest;
use App\Models\User;
use App\Models\Document;
use App\Models\UserAction;
use App\Http\Controllers\AdminController;
use Intervention\Image\ImageManager;
use Intervention\Image\Encoders\JpegEncoder;
use Morilog\Jalali\CalendarUtils;
use Illuminate\Support\Facades\{DB, Auth, Storage};
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;


/**
 * Class DocumentController
 * @package App\Http\Controllers\Admin
 */
class DocumentController extends AdminController
{
    use DocumentTrait;

    protected $model = 'App\Models\Document';
    protected $route = 'admin.documents';

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        $this->authorize('_list', $this->model);
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $status = $request->input('status', null);
        $documentType = $request->input('document_type', null);
        $description = $request->input('description', null);
        $q = $request->input('q', null);
        $userId = $request->input('user_id', null);
        $perPage = 20;
        $documents = Document::whereNull('seller_branch_id')
            ->with(['file', 'owner.seller', 'actions', 'extras:document_id,key,value'])
            ->when(isset($status), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when(isset($documentType), function ($query) use ($documentType) {
                $query->where('type', $documentType);
            })
            ->when(isset($description), function ($query) use ($description) {
                $query->where('description', $description);
            })
            ->when(isset($userId), function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->when($q, function ($query) use ($q) {
                $q2 = explode('-', $q);
                if (count($q2) != 3) {
                    $q2 = explode('/', $q);
                }

                if (count($q2) == 3) {
                    $q = implode('-', CalendarUtils::toGregorian($q2[0], $q2[1], $q2[2]));
                    $query->whereHas(['extras' => function ($innerQuery) use ($q) {
                        $innerQuery->whereDate(DB::raw('DATE_FORMAT(value, "%Y-%m-%d")'), $q);
                    }])
                        ->orWhereDate('created_at', $q);
                } elseif (stripos($q, 'id:') === 0) {
                    $query->where('id', (int)substr($q, 3));
                } else {
                    $query->whereHas(['extras' => function ($innerQuery) use ($q) {
                        $innerQuery->where('value', 'like', '%' . $q . '%');
                    }]);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($perPage);

        foreach ($documents as &$document) {
            $document->sent_day_shamsi = $document->created_at;//CalendarUtils::strftime('d F', strtotime($document->created_at));
            $document->sent_date_shamsi = $document->created_at;//CalendarUtils::strftime('Y/m/d H:i:s', strtotime($document->created_at));
            $document->related();
        }

        if ($request->wantsJson()) {
            return $documents;
        }

        $i = (request()->input('page', 1) - 1) * $perPage;

        $statistics = [
            'documents' => Document::where('status', 'p')->count(),
            'lanLonLogs' => LatLonLog::where('status', 'p')->count(),
            'logos' => File::where('status', 'p')->
            where('ordering', 3)->
            where('fileable_type', 'seller')->count(),
            'branches' => SellerBranch::where('status', 's')->count(),
        ];

        return view('admin.documents.index', compact('documents', 'i', 'statistics'));
    }

    /**
     * @param DocumentRequest $request
     */
    public function store(DocumentRequest $request)
    {
        $this->storeParent($request);
    }

    /**
     * @param $id
     * @return array|View
     */
    public function edit($id): array|View
    {
        $seller = User::findOrFail($id);
        $admin = Auth::user();
        $docs = [];

        // National Card
        $nationalCard = Document::where('user_id', $seller->id)->where('type', 'national_card')->orderBy('id', 'desc')->first();
        if ($nationalCard) {
            $docs[$nationalCard->type][] = [
                'image' => route('admin.documents.image', ['id' => $nationalCard->id, 's' => 'sm']),
                'description' => $nationalCard->description,
                'status' => $nationalCard->status,
                'national_code' => $seller->national_code,
            ];
        }

        // Business License
        $businessLicense = Document::where('user_id', $seller->id)
            ->where('type', 'business_license')
            ->orderBy('id', 'desc')
            ->first();
        if ($businessLicense) {
            $docs[$businessLicense->type][] = [
                'image' => route('admin.documents.image', ['id' => $businessLicense->id, 's' => 'sm']),
                'description' => $businessLicense->description,
                'status' => $businessLicense->status,
                'expiration_date' => $businessLicense->getExtraValue('expiration_date'),
            ];
        }

        // Address Document
        $addressDocument = Document::where('user_id', $seller->id)
            ->where('type', 'address_document')
            ->orderBy('id', 'desc')
            ->first();
        if ($addressDocument) {
            $docs[$addressDocument->type][] = [
                'image' => route('admin.documents.image', ['id' => $addressDocument->id, 's' => 'sm']),
                'description' => $addressDocument->description,
                'status' => $addressDocument->status,
                'address' => $seller->seller->address,
            ];
        }

        // Agency
        $agencies = Document::where('user_id', $seller->id)
            ->where('type', 'agency')
            ->orderBy('id', 'desc')
            ->take(4)
            ->get();

        foreach ($agencies as $key => $agency) {
            $docs['agency'][$key]['image'] = route('admin.documents.image', ['id' => $agency->id, 's' => 'sm']);
            $docs['agency'][$key]['description'] = $agency->description;
            $docs['agency'][$key]['status'] = $agency->status;
        }

        $sellerDocuments = Document::select(['id', 'type', 'status', 'created_at'])
            ->with('file:fileable_id,path')
            ->where('user_id', $seller->id)
            ->get();
        $docsHistory = [];
        foreach ($sellerDocuments as $sellerDocument) {
            $docsHistory[] = [
                'type' => Document::getType($sellerDocument->type),
                'image' => route('admin.documents.image', ['id' => $sellerDocument->id, 's' => 'tm']),
                'main_image' => route('admin.documents.image', ['id' => $sellerDocument->id]),
                'status' => $sellerDocument->status,
                'created_at' => CalendarUtils::strftime('Y/m/d', strtotime($sellerDocument->created_at)),
            ];
        }

        return view('admin.documents.edit', compact('docs', 'docsHistory', 'seller', 'admin'));
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $user = auth()->user();
        try {
            DB::beginTransaction();

            Document::destroy($id);
            UserAction::create([
                'user_id' => $user->id,
                'action' => 'deleted',
                'actionable_id' => $id,
                'actionable_type' => 'document',
            ]);

            DB::commit();
            return response()->json(['statusText' => 'true'], 201);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['statusText' => $e->getMessage()], 500);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function reject(Request $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $user = auth()->user();
            $documents = Document::whereIn('status', ['p', 'a'])
                ->whereIn('id', $request->ids)
                ->get();

            foreach ($documents as $document) {
                $documentStatus = $document->status;

                $document->status = 'r';
                $document->description = $request->reject_reason;
                $document->save();

                // $docType: agency | national_card | business_license | address_document
                $docType = $document->type;
                $approvedOrPendingDocument = Document::where('id', '!=', $document->id)
                    ->where('user_id', $document->user_id)
                    ->where('type', $docType)
                    ->whereIn('status', ['p', 'a'])
                    ->first();

                if (!$approvedOrPendingDocument) {
                    $document->owner->seller->$docType = 'r';
                    $document->owner->seller->save();
                }

                $document->action()->create([
                    'user_id' => $user->id,
                    'action' => 'rejected',
                ]);

                if ($documentStatus == 'a') {
                    $this->removeBadge($document);
                }
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['statusText' => $e->getMessage()], 500);
        }

        return response()->json(['message' => 'با موفقیت رد شد.'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function approve(Request $request): JsonResponse
    {
        try {
            $admin = auth()->user();
            $documents = Document::with('owner')
                ->whereIn('status', ['p', 'r', 'a', 'e'])
                ->whereIn('id', $request->ids)
                ->get();

            foreach ($documents as $document) {
                if ($requestImage = $request->editedImage) {

                    // Get filename
                    $extension = Document::DEFAULT_IMAGE_EXTENSION;
                    $image = ImageManager::gd()->read($requestImage);
                    $encoded = $image->encode(new JpegEncoder(quality: 90));

                    $pathInfo = pathinfo($document->file->path);
                    $saveTo = $pathInfo['dirname'];
                    $fileName = $pathInfo['filename'];
                    $uploadTo = $saveTo . '/' . $fileName;
                    $deleteFile = $uploadTo . '-d.' . $extension;
                    $exists = true;
                    $d = 2;
                    while ($exists) {
                        if (Storage::disk('ftp')->exists($deleteFile)) {
                            $deleteFile = $uploadTo . "-d$d." . $extension;
                            $d++;
                        } else {
                            $exists = false;
                        }
                    }

                    $uploadTo .= '.' . $extension;

                    // Duplicate the file as a backup.
                    Storage::disk('ftp')->move($uploadTo, $deleteFile);
                    // Upload main file
                    Storage::disk('ftp')->put($uploadTo, $encoded->toString());

                    // Upload thumbnails
                    $sizes = Document::getSize(['tm', 'sm']);
                    foreach ($sizes as $size) {
                        $resizedImage = ImageManager::gd()->read($requestImage)->resize($size[0], $size[1]);
                        $resizedImage =  $resizedImage->encode(new JpegEncoder(quality: 90));

                        $thumbName = $fileName . '-' . $size[0] . 'x' . $size[1] . '.' . $extension;
                        $upload = $saveTo . '/' . $thumbName;
                        Storage::put($upload, $resizedImage->toString());
                    }
                }

                $now = Carbon::now();
                if (
                    $document->type == 'national_card' &&
                    (isset($request->user_name) && isset($request->national_code)) ||
                    (isset($request->manager_name) && isset($request->manager_national_code))
                ) {
                    // user_name
                    $documentExtra = DocumentExtra::where('document_id', $document->id)->where('key', 'user_name')->first();
                    if ($documentExtra) {
                        $documentExtra->update(['value' => $request->user_name]);
                    } else {
                        DocumentExtra::insert([
                            'document_id' => $document->id,
                            'key' => 'user_name',
                            'value' => $request->user_name,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    // national_code
                    $documentExtra = DocumentExtra::where('document_id', $document->id)->where('key', 'national_code')->first();
                    if ($documentExtra) {
                        $documentExtra->update(['value' => $request->national_code]);
                    } else {
                        DocumentExtra::insert([
                            'document_id' => $document->id,
                            'key' => 'national_code',
                            'value' => $request->national_code,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    // manager_name
                    $documentExtra = DocumentExtra::where('document_id', $document->id)->where('key', 'manager_name')->first();
                    if ($documentExtra) {
                        $documentExtra->update(['value' => $request->manager_name]);
                    } else {
                        DocumentExtra::insert([
                            'document_id' => $document->id,
                            'key' => 'manager_name',
                            'value' => $request->manager_name,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    // manager_national_code
                    $documentExtra = DocumentExtra::where('document_id', $document->id)->where('key', 'manager_national_code')->first();
                    if ($documentExtra) {
                        $documentExtra->update(['value' => $request->manager_national_code]);
                    } else {
                        DocumentExtra::insert([
                            'document_id' => $document->id,
                            'key' => 'manager_national_code',
                            'value' => $request->manager_national_code,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    $document->owner->national_code = $request->national_code;
                    $document->owner->name = $request->user_name;
                    $document->owner->save();
                    $document->owner->seller->manager_name = $request->manager_name;
                    $document->owner->seller->manager_national_code = $request->manager_national_code;
                    $document->owner->seller->save();
                } elseif (
                    $document->type == 'business_license' && isset($request->expiration_date)
                ) {
                    $documentExtra = DocumentExtra::where('document_id', $document->id)->where('key', 'expiration_date')->first();
                    $expirationDate = strpos($request->expiration_date, '/') ? $this->shamsiToGregorian($request->expiration_date) : $request->expiration_date;
                    if ($documentExtra) {
                        $documentExtra->value = $expirationDate;
                        $documentExtra->save();
                    } else {
                        DocumentExtra::insert([
                            'document_id' => $document->id,
                            'key' => 'expiration_date',
                            'value' => $expirationDate,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    if (isset($request->store_name_official)) {
                        $documentExtra = DocumentExtra::where('document_id', $document->id)->where('key', 'store_name_official')->first();
                        if ($documentExtra) {
                            $documentExtra->value = $request->store_name_official;
                            $documentExtra->save();
                        } else {
                            DocumentExtra::insert([
                                'document_id' => $document->id,
                                'key' => 'store_name_official',
                                'value' => $request->store_name_official,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);
                        }

                        $document->owner->seller->store_name_official = $request->store_name_official;
                        $document->owner->seller->save();
                    }
                } elseif ($document->type == 'address_document') {
                    if (
                        $document->owner->group == 'seller' &&
                        isset($request->address) &&
                        $request->address_changed
                    ) {
                        $documentExtra = DocumentExtra::where('document_id', $document->id)->where('key', 'address')->first();
                        if ($documentExtra) {
                            $documentExtra->value = $request->address;
                            $documentExtra->save();
                        } else {
                            DocumentExtra::insert([
                                'document_id' => $document->id,
                                'key' => 'address',
                                'value' => $request->address,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]);
                        }
                        $document->owner->seller()->update(['address' => $request->address]);
                    }
                } elseif ($document->type == 'agency' && isset($request->agency_name) && isset($request->expiration_date)) {

                    $documentExtra = DocumentExtra::where('document_id', $document->id)->where('key', 'agency_name')->first();
                    if ($documentExtra) {
                        $documentExtra->value = $request->agency_name;
                        $documentExtra->save();
                    } else {
                        DocumentExtra::insert([
                            'document_id' => $document->id,
                            'key' => 'agency_name',
                            'value' => $request->agency_name,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    $documentExtra = DocumentExtra::where('document_id', $document->id)->where('key', 'agency_text')->first();
                    if ($documentExtra) {
                        $documentExtra->value = $request->agency_text ?? 'دارای نمایندگی ';
                        $documentExtra->save();
                    } else {
                        DocumentExtra::insert([
                            'document_id' => $document->id,
                            'key' => 'agency_text',
                            'value' => $request->agency_text ?? 'دارای نمایندگی ',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }

                    $documentExtra = DocumentExtra::where('document_id', $document->id)->where('key', 'expiration_date')->first();
                    $expirationDate = strpos($request->expiration_date, '/') ? $this->shamsiToGregorian($request->expiration_date) : $request->expiration_date;
                    if ($documentExtra) {
                        $documentExtra->value = $expirationDate;
                        $documentExtra->save();
                    } else {
                        DocumentExtra::insert([
                            'document_id' => $document->id,
                            'key' => 'expiration_date',
                            'value' => $expirationDate,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                } else {
                    return response()->json(['message' => 'موارد خواسته شده را تکمیل نمائید.'], 422);
                }

                if ($document->status != 'a') {
                    $document->status = 'a';
                    $document->save();

                    $document->action()->create([
                        'user_id' => $admin->id,
                        'action' => 'approved',
                    ]);
                } else {
                    $document->action()->create([
                        'user_id' => $admin->id,
                        'action' => 'updated',
                    ]);
                }

                // $docType: agency | national_card | business_license | address_document
                $docType = $document->type;
                $document->owner->seller->$docType = 'a';
                $document->owner->seller->save();

                $this->addBadge($document);
            }
        } catch (Exception $e) {
            return response()->json(['statusText' => $e->getMessage() . ' on: ' . $e->getLine() . ' on: ' . $e->getFile()], 500);
        }

        return response()->json(['message' => 'با موفقیت تائید شد.'], 200);
    }

    public function image($id, Request $request)
    {
        return $this->getImage($id, $request);
    }

    /**
     * @param $document
     * @return void
     */
    private function addBadge($document): void
    {
        $previousBadge = Badge::where('document_id', $document->id)->first();
        if ($document->type == 'agency') {
            if ($previousBadge) {
                $previousBadge->expire_date = $document->getOriginalExtraValue('expiration_date');
                if ($previousBadge->status == 'u') {
                    $previousBadge->status = 'p';
                    $previousBadge->achieve_date = Carbon::now()->format('Y-m-d H:i:s');
                }
                $previousBadge->save();
            } else {
                Badge::create([
                    'document_id' => $document->id,
                    'user_id' => $document->user_id,
                    'type' => 'agency',
                    'status' => 'p',
                    'achieve_date' => Carbon::now()->format('Y-m-d H:i:s'),
                    'expire_date' => $document->getOriginalExtraValue('expiration_date'),
                ]);
            }
        } else {
            $previousBadge2 = null;
            if (!$previousBadge) {
                $previousBadge2 = Badge::where('type', 'identity')
                    ->where('user_id', $document->user_id)
                    ->where('status', 'p')
                    ->first();
            }
            /*
             * If the user has uploaded 3 types of documents for identity-verification,
             * to give him the badge for this purpose.
            */
            $nationalCard = Document::where('user_id', $document->user_id)
                ->where('status', 'a')
                ->where('type', 'national_card')
                ->first();
            $addressDocument = Document::where('user_id', $document->user_id)
                ->where('status', 'a')
                ->where('type', 'address_document')
                ->first();
            $businessLicenseIds = Document::where('user_id', $document->user_id)
                ->where('status', 'a')
                ->where('type', 'business_license')
                ->get(['id'])
                ->pluck('id')
                ->toArray();
            $businessLicense = DocumentExtra::where('key', 'expiration_date')
                ->where('value', '>=', date('Y-m-d'))
                ->whereIn('document_id', $businessLicenseIds)
                ->orderBy('value', 'desc')
                ->first();

            if ($nationalCard && $addressDocument && $businessLicense) {
                if ($previousBadge) {
                    if ($document->type == 'business_license') {
                        $previousBadge->expire_date = $businessLicense->value;
                    }
                    if ($previousBadge->status == 'u') {
                        $previousBadge->status = 'p';
                        $previousBadge->achieve_date = Carbon::now()->format('Y-m-d H:i:s');
                    }
                    $previousBadge->save();
                } elseif ($previousBadge2) {
                    if ($document->type == 'business_license') {
                        $previousBadge2->expire_date = $businessLicense->value;
                        $previousBadge2->save();
                    }
                } else {
                    Badge::create([
                        'document_id' => $document->id,
                        'user_id' => $document->user_id,
                        'type' => 'identity',
                        'status' => 'p',
                        'achieve_date' => Carbon::now()->format('Y-m-d H:i:s'),
                        'expire_date' => $businessLicense->value,
                    ]);
                }
            }
        }
    }

    /**
     * @param $document
     * @return void
     */
    private function removeBadge($document): void
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');
        // Undo the badge of the document that had approved.
        if ($document->type == 'agency') {
            Badge::where('document_id', $document->id)->update([
                'status' => 'u',
                'loose_date' => $now,
                'comment' => 'admin',
            ]);
        } else {
            $badge = Badge::where('user_id', $document->user_id)
                ->where('type', 'identity')
                ->where('status', 'p')
                ->first();
            if ($badge) {
                /*
                 * If the user has uploaded 3 types of documents for identity-verification,
                 * to give him the badge for this purpose.
                */
                $nationalCard = Document::where('user_id', $document->user_id)
                    ->where('status', 'a')
                    ->where('type', 'national_card')
                    ->first();
                $addressDocument = Document::where('user_id', $document->user_id)
                    ->where('status', 'a')
                    ->where('type', 'address_document')
                    ->first();
                $businessLicenseIds = Document::where('user_id', $document->user_id)
                    ->where('status', 'a')
                    ->where('type', 'business_license')
                    ->pluck('id')
                    ->toArray();
                $businessLicense = DocumentExtra::where('key', 'expiration_date')
                    ->where('value', '>=', date('Y-m-d'))
                    ->whereIn('document_id', $businessLicenseIds)
                    ->orderBy('value', 'desc')
                    ->first();

                if (!$nationalCard || !$addressDocument || !$businessLicense) {
                    // Set status of all other records to u
                    $badge->status = 'u';
                    $badge->loose_date = $now;
                    $badge->comment = 'admin';
                    $badge->save();
                }
            }
        }
    }

    /**
     * @param $date
     * @return string
     */
    private function shamsiToGregorian($date): string
    {
        $date = explode('/', $date);
        if (count($date) == 3) {
            $date = CalendarUtils::toGregorian($date[0], $date[1], $date[2]);
            if ($date[1] < 10) {
                $date[1] = '0' . $date[1];
            }
            if ($date[2] < 10) {
                $date[2] = '0' . $date[2];
            }

            $date = implode('-', $date);
        } else {
            $date = date('Y-m-d');
        }

        return $date;
    }
}
