<?php

namespace App\Console\Commands;

use App\Console\MyCommand;
use Illuminate\Support\Facades\DB;

/**
 * Class SetBadgeStatus
 * @package App\Console\Commands
 */
class SetBadgeStatus extends MyCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'set:badge';

    /**
     * If the command is disabled.
     *
     * @var bool
     */
    protected $disabled = true;

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Set the status of badges in sellers table.";

    /**
     * @return void
     */
    public function handle(): void
    {
        try {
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
                            $doc = DB::table('api_documents')
                                ->where('user_id', $userId)
                                ->where('type', $document)
                                ->where('status', 'r')
                                ->orderBy('id', 'desc')
                                ->first();

                            $upData[$document] = $doc ? $doc->status : 'n';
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
                        $agency = DB::table('api_documents')
                            ->where('user_id', $userId)
                            ->where('type', 'agency')
                            ->where('status', 'r')
                            ->first();

                        $upData['agency'] = $agency ? $agency->status : 'n';
                    }
                }

                DB::table('api_sellers')->where('user_id', $userId)->update($upData);

                echo $userId . "\n";
            }

            dd('Done!');
        } catch(\Exception $e) {
            dd($e->getMessage() . ' on: ' . $e->getLine());
        }
    }
}
