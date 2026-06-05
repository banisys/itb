<?php

namespace App\Console\Commands;

use App\Models\Price;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class PricesCrawlFailedJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-prices:crawl-failed-jobs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'crawl non-attempts prices in failed jobs';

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
     * @return mixed
     */
    private function getQuery(): mixed
    {
        $failedJobs = DB::table('api_failed_jobs')
            ->select(['payload','id','queue'])
            ->where('queue','price-n')
            ->orWhere('queue','price-z')
            ->take(10)
            ->get();

        $failedIdes = [];
        foreach ($failedJobs as $failedJob){
            $payloadDecode = json_decode($failedJob->payload);
            $ides = (array) unserialize($payloadDecode->data->command)->getChunk();
            foreach ($ides as $id){
                $failedIdes[] = $id;
            }
            Artisan::call('queue:forget',["id" => $failedJob->id]);
        }
        return Price::select('id', 'user_id', 'bot_url', 'updated_at', 'product_id')
            ->whereIn('id',$failedIdes)
            ->where('attempts', 0)
            ->where('processing',1);
    }


    /**
     * @return void
     */
    public function handle(): void
    {
        $this->getQuery()->update([
            'processing' => 0,
            'updated_at' => DB::raw('updated_at'),
        ]);
    }
}
