<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class DocumentsCheckExpire
 * @package App\Console\Commands
 */
class DocumentsCheckExpire extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-documents:check-expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire documents which their expiration_date are past';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }


    /**
     * @return void
     */
    public function handle(): void
    {
        try {
            $now = Carbon::now()->format('Y-m-d');
            DB::table('api_badges')
                ->whereDate('expire_date', '<', $now)
                ->where('status', 'p')
                ->update([
                    'status' => 'u',
                    'loose_date' => $now,
                    'comment' => 'system',
                ]);

            $expiredDocuments = DB::table('api_document_extras')
                ->where('key', 'expiration_date')
                ->whereDate('value', '<', $now)
                ->get(['document_id'])
                ->pluck('document_id')
                ->toArray();

            if(count($expiredDocuments)) {
                DB::table('api_documents')
                        ->whereIn('id', $expiredDocuments)
                        ->where('status', 'a')
                        ->update(['status' => 'e']);

                $userIds = DB::table('api_documents')
                            ->groupBy('user_id')
                            ->orderBy('user_id')
                            ->pluck('user_id')
                            ->toArray();

                foreach($userIds as $userId) {
                    $upData = [];

                    $documents = ['national_card', 'address_document', 'business_license'];

                    foreach($documents as $document) {
                        $doc = DB::table('api_documents')
                                        ->where('user_id', $userId)
                                        ->where('type', $document)
                                        ->where('status', 'p')
                                        ->first();

                        if($doc) {
                            $upData[$document] = $doc->status;
                        } else {
                            $doc = DB::table('api_documents')
                                        ->where('user_id', $userId)
                                        ->where('type', $document)
                                        ->where('status', 'a')
                                        ->orderBy('id', 'desc')
                                        ->first();
                            if($doc) {
                                $upData[$document] = $doc->status;
                            } else {
                                $eDoc = DB::table('api_documents')
                                            ->where('user_id', $userId)
                                            ->where('type', $document)
                                            ->where('status', 'e')
                                            ->orderBy('id', 'desc')
                                            ->first();
                                $rDoc = DB::table('api_documents')
                                            ->where('user_id', $userId)
                                            ->where('type', $document)
                                            ->where('status', 'r')
                                            ->orderBy('id', 'desc')
                                            ->first();

                                if($eDoc && $rDoc) {
                                    $upData[$document] = $rDoc->id > $eDoc->id ? $rDoc->status : $eDoc->status;
                                } elseif($eDoc) {
                                    $upData[$document] = $eDoc->status;
                                } else {
                                    $upData[$document] = $rDoc ? $rDoc->status : 'n';
                                }
                            }
                        }
                    }

                    $agency = DB::table('api_documents')
                                    ->where('user_id', $userId)
                                    ->where('type', 'agency')
                                    ->where('status', 'a')
                                    ->first();
                    if($agency) {
                        $upData['agency'] = $agency->status;
                    } else {
                        $agency = DB::table('api_documents')
                                    ->where('user_id', $userId)
                                    ->where('type', 'agency')
                                    ->where('status', 'p')
                                    ->first();

                        if($agency) {
                            $upData['agency'] = $agency->status;
                        } else {
                            $rAgency = DB::table('api_documents')
                                            ->where('user_id', $userId)
                                            ->where('type', 'agency')
                                            ->where('status', 'r')
                                            ->orderBy('id', 'desc')
                                            ->first();
                            $eAgency = DB::table('api_documents')
                                            ->where('user_id', $userId)
                                            ->where('type', 'agency')
                                            ->where('status', 'e')
                                            ->orderBy('id', 'desc')
                                            ->first();

                            if($eAgency && $rAgency) {
                                $upData['agency'] = $rAgency->id > $eAgency->id ? $rAgency->status : $eAgency->status;
                            } elseif($eAgency) {
                                $upData['agency'] = $eAgency->status;
                            } else {
                                $upData['agency'] = $rAgency ? $rAgency->status : 'n';
                            }
                        }
                    }

                    DB::table('api_sellers')->where('user_id', $userId)->update($upData);

                    $lastUserId = $userId;
                }
            }
        } catch(\Exception $e) {
            Log::error('@Ali: '.$e->getMessage().' on: '.$e->getLine().' --- last_user_id: '.$lastUserId);
            echo "Err!";
        }
    }
}
