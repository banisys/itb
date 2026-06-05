<?php

namespace App\Console\Commands;

use App\Models\Document;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\CalendarUtils;

/**
 * Class DocumentsExtraToTable
 * @package App\Console\Commands
 */
class DocumentsExtraToTable extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-documents:extra2table';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move document json data that are in extra field, to the documents_extra table.';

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
            $documents = DB::table('api_documents')->get();
            // Move `extra`s to `document_extras` table
            foreach($documents as $document) {
                if(!is_null($document->extra)) {
                    $extras = json_decode($document->extra, true);
                    if(is_countable($extras)) {
                        foreach($extras as $extraKey => $extraValue) {
                            if($extraKey == 'expiration_date') {
                                if(strpos($extraValue, '/')) {
                                    $dateString = CalendarUtils::convertNumbers($extraValue, true);
                                    $extraValue = CalendarUtils::createCarbonFromFormat('Y/m/d', $dateString)->format('Y-m-d');
                                }
                            }
                            DB::table('api_document_extras')->insert([
                                'document_id' => $document->id,
                                'key' => $extraKey,
                                'value' => $extraValue,
                                'created_at' => $document->created_at,
                                'updated_at' => $document->updated_at,
                            ]);

                            echo $document->id."\n\r";
                        }
                    }
                }
            }

            // Give badge
            $approvedAgencies = Document::where('type', 'agency')
                                    ->where('status', 'a')
                                    ->where('extra->expiration_date', '>=', date('Y-m-d'))
                                    ->get();

            foreach($approvedAgencies as $document) {
                $now = Carbon::now()->format('Y-m-d H:i:s');
                DB::table('api_badges')->insert([
                    'document_id' => $document->id,
                    'user_id' => $document->user_id,
                    'type' => 'agency',
                    'achieve_date' => $now,
                    'expire_date' => $document->extra['expiration_date'],
                    'status' => 'u',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }


            $approvedBusinessLicenses = Document::where('type', 'business_license')
                                    ->where('status', 'a')
                                    ->where('extra->expiration_date', '>=', date('Y-m-d'))
                                    ->orderBy('extra->expiration_date', 'desc')
                                    ->get();

            foreach($approvedBusinessLicenses as $document) {
                $nationalCard = DB::table('api_documents')->where('user_id', $document->user_id)
                                        ->where('status', 'a')
                                        ->where('type', 'national_card')
                                        ->first();
                $addressDocument = DB::table('api_documents')->where('user_id', $document->user_id)
                                            ->where('status', 'a')
                                            ->where('type', 'address_document')
                                            ->first();

                if($nationalCard && $addressDocument) {
                    $now = Carbon::now();
                    DB::table('api_badges')->insert([
                        'document_id' => $document->id,
                        'user_id' => $document->user_id,
                        'type' => 'identity',
                        'achieve_date' => $now,
                        'expire_date' => $document->extra['expiration_date'],
                        'status' => 'u',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            $identityBadgeIds = DB::table('api_badges')
                            ->where('type', 'identity')
                            ->groupBy('user_id')
                            ->orderBy('expire_date', 'desc')
                            ->orderBy('id', 'desc')
                            ->get(['id'])
                            ->pluck('id')
                            ->toArray();

            $agencyBadgeIds = DB::table('api_badges')
                            ->where('type', 'agency')
                            ->where('expire_date', '>=', Carbon::now()->format('Y-m-d'))
                            ->get(['id'])
                            ->pluck('id')
                            ->toArray();

            $badgeIds = array_merge($identityBadgeIds, $agencyBadgeIds);

            DB::table('api_badges')->whereIn('id', $badgeIds)->update(['status' => 'p']);

        } catch(\Exception $e) {
            dd($e->getMessage().' on: '.$e->getLine());
        }

        dd('Successfully Moved!');
    }
}
