<?php

namespace App\Lib\Traits;

use App\Models\Document;
use App\Models\DocumentExtra;
use App\Helpers\Helper;
use App\Models\SellerBranch;
use App\Models\SellerBranchLog;
use App\Models\UserAction;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Encoders\JpegEncoder;
use Morilog\Jalali\CalendarUtils;
use Morilog\Jalali\Jalalian;

/**
 * Trait DocumentTrait
 * @package App\Lib\Traits
 */
trait DocumentTrait
{

    private function storeParent($request)
    {
        $user = auth()->user();
        $seller_branch_id = $request->branch_id;
        if (!in_array($request->type, ['national_card', 'business_license', 'address_document', 'agency', 'logo_image'])) {
            return false;
        }
        $type = $request->type;
//        try {
//            DB::beginTransaction();
        //<==
        $expiration_date = $this->getExtra($type);
        if (isset($expiration_date['expiration_date'])) {
            $expiration_date = explode('/', $expiration_date['expiration_date']);
            if (count($expiration_date) != 3) {
                return response()->json(['message' => 'تاریخ وارد شده صحیح نیست!'], 422);
            }
            if ((new Jalalian($expiration_date[0], $expiration_date[1], $expiration_date[2]))->isPast()) {
                return response()->json(['message' => 'تاریخ وارد شده صحیح نیست!'], 422);
            }
        }

        $documents_path = $type === 'logo_image' ? 'logos' : 'documents';

        $save_to = "{$documents_path}/{$user->id}";
        if (Storage::disk('ftp')->missing($documents_path)) {
            Storage::disk('ftp')->makeDirectory($documents_path);
        }
        if (Storage::disk('ftp')->missing($save_to)) {
            Storage::disk('ftp')->makeDirectory($save_to);
        }

        if (Storage::missing($documents_path)) {
            Storage::makeDirectory($documents_path);
        }

        if (Storage::missing($save_to)) {
            Storage::makeDirectory($save_to);
        }

        // Get filename
        $extension = Document::DEFAULT_IMAGE_EXTENSION;

        //$image = ImageManager::make($request->all()[$request->type])->encode($extension);
        $image = ImageManager::gd()->read($request->all()[$request->type]);
        $encoded = $image->encode(new JpegEncoder(quality: 90));

        $file_name = Str::random(40);
        // Upload main file
        $main_file_name = $file_name . '.' . $extension;
        $upload_to = $save_to . '/' . $main_file_name;

        Storage::disk('ftp')->put($upload_to, $encoded->toString());

        // Upload thumbnails
        $sizes = Document::getSize(['tm', 'sm']);
        foreach ($sizes as $size) {
            $resized_image = ImageManager::gd()->read($request->all()[$request->type])->resize($size[0], $size[1]);
            $encoded = $resized_image->encode(new JpegEncoder(quality: 90));

            $thumb_name = $file_name . '-' . $size[0] . 'x' . $size[1] . '.' . $extension;
            $upload = $save_to . '/' . $thumb_name;
            Storage::put($upload, $encoded->toString());
        }

        $document = Document::create([
            'user_id' => $user->id,
            'type' => $type,
            'status' => $user->group == 'admin' ? 'a' : 'p',
            'seller_branch_id' => $seller_branch_id,
        ]);

        if ($seller_branch_id) {
            $branch = SellerBranch::findOrFail($seller_branch_id);
            //<== log
            $branch->update(['status' => 's']);
            $log = $branch->logs()->latest()->first();
            $log->status = 's';
            $log->save();
            //<== log
        }

        $extra = $this->getExtra($type, true);
        $extra['document_id'] = $document->id;

        DocumentExtra::create($extra);
        $document->file()->create(['path' => $upload_to]);

        if ($user->group == 'admin') {
            if ($type == 'national_card') {
                $user->update(['national_code' => $request->national_code]);
            } elseif ($type == 'address_document' && !$seller_branch_id) {
                $user->seller()->update(['address' => $request->address]);
            }
        }


        // $docType: agency | national_card | business_license | address_document
        $doc_type = $document->type;
        $approved_document = Document::where('id', '!=', $document->id)
            ->where('user_id', $user->id)
            ->where('type', $doc_type)
            ->where('status', 'a')
            ->first();
        //<== here
        if (!$approved_document) {
            $document->owner->seller->$doc_type = $document->status;
            $document->owner->seller->save();
        }
        //<== here
        UserAction::create([
            'user_id' => $user->id,
            'action' => 'created',
            'actionable_id' => $document->id,
            'actionable_type' => 'document',
        ]);

//            DB::commit();
        return response()->json(null, 204);
//        } catch (Exception $e) {
//            DB::rollback();
//            //return response()->json(['message' => 'Err!'], 500);
//            return response()->json(['message' => $e->getMessage() . ':' . $e->getLine()], 500);
//        }

    }

    private function getImage($id, Request $request, $userId = null)
    {
        $document = Document::when($userId, function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->find($id);

        if ($document) {
            $fileSystem = 'local';
            $filename = $document->file->path;

            $pathInfo = pathinfo($filename);
            $path = $pathInfo['dirname'];
            $extension = $pathInfo['extension'];
            $fileName = $pathInfo['filename'];

            if (is_null($request->get('s'))) {
                $fileSystem = 'ftp';
                $fileName = $fileName . '.' . $extension;
            } else {
                $size = Document::getSize($request->get('s'));
                $fileName = $fileName . '-' . $size[0] . 'x' . $size[1] . '.' . $extension;
            }

            $image = $path . '/' . $fileName;
            if (Storage::disk($fileSystem)->exists($image)) {
                header('Content-Type: image/' . $extension);
                die(Storage::disk($fileSystem)->get($image));
            }
        }

        abort(404);
    }

    private function getExtra($type, $keyValue = false): ?array
    {
        if ($type == 'national_card') {
            $nationalCode = Helper::convertToLatinNumbers(request()->national_code);
            if ($keyValue) {
                return [
                    'key' => 'national_code',
                    'value' => $nationalCode,
                ];
            }

            return ['national_code' => $nationalCode];
        }

        if ($type == 'business_license') {
            if ($keyValue) {
                $expirationDate = strpos(request()->business_license_expiration_date, '/') ?
                    $this->shamsiToGregorian(request()->business_license_expiration_date) :
                    request()->business_license_expiration_date;
                return [
                    'key' => 'expiration_date',
                    'value' => $expirationDate,
                ];
            }

            return ['expiration_date' => request()->business_license_expiration_date];
        }

        if ($type == 'address_document') {
            if ($keyValue) {
                return [
                    'key' => 'address',
                    'value' => request()->address,
                ];
            }

            return ['address' => request()->address];
        }

        if ($type == 'agency') {
            if ($keyValue) {
                $expirationDate = strpos(request()->agency_expiration_date, '/') ?
                    $this->shamsiToGregorian(request()->agency_expiration_date) :
                    request()->agency_expiration_date;
                return [
                    'key' => 'expiration_date',
                    'value' => $expirationDate,
                ];
            }

            return ['expiration_date' => request()->agency_expiration_date];
        }

        return null;
    }

    private function shamsiToGregorian($date): string
    {
        $dateString = CalendarUtils::convertNumbers($date, true);
        return CalendarUtils::createCarbonFromFormat('Y/m/d', $dateString)->format('Y-m-d');
    }
}
