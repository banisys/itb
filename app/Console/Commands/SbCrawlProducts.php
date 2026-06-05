<?php

namespace App\Console\Commands;

use App\Console\MyCommand;
use App\Jobs\ProcessSbProductsDownloadThumbnail;
use App\Models\PackExt;
use App\Models\SbProduct;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class SbCrawlProducts
 * @package App\Console\Commands
 */
class SbCrawlProducts extends MyCommand
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-sb:crawl-products {--ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'download sb products thumbnail and images. If use with --ID, only that product will process';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    protected function checkForJoin()
    {
        $now = Carbon::now();
        $now->subHour();

        SbProduct::where('state', 's')
            ->where('select', 's')
            ->where('select_at', '<=', $now->format('Y-m-d H:i:s'))
            ->update(['state' => 'j']);

    }

    protected function productsDownloadThumbnailOnQueue()
    {
        $now = now();
        $now = $now->format('Y-m-d H:i:s');

        $sbProducts = SbProduct::select(['id', 'user_id'])
//            ->where('user_id',48844)
            ->where('processing', 0)
            ->where('status', 'a')
            ->where('state', 't')
            ->whereNull('thumbnail_filename')
            ->whereNull('python_bot_product_id')
            ->take(256)
            ->get();

        $pack = new PackExt($sbProducts, 'user_id', 200, 10);

        foreach ($pack->chunks as $i => $chunk) {
            $ids = [];
            foreach ($chunk as $ch){
                $ids[] = $ch->id;
            }

            ProcessSbProductsDownloadThumbnail::dispatch($ids)
                ->onQueue('sb-product-thumbnail')
                ->delay(now()->addSeconds(30));

            DB::table('api_sb_products')
                ->whereIn('id', $ids)
                ->update([
                    'processing' => 1,
                    'updated_at' => $now,
                ]);

        }
    }
    private function checkHasThumbnail(){
        $sbProducts = SbProduct::select(['id', 'user_id','state'])
            ->where('status', 'a')
            ->where('state', 't')
            ->whereNotNull('thumbnail_filename')
            ->whereNull('python_bot_product_id')
            ->take(1000)
            ->get();
        foreach ($sbProducts as $sbProduct){
            $sbProduct->state = 's';
            $sbProduct->save();
        }
    }

    /**
     * @return void
     */
    protected function productsProcessingError(): void
    {
        $date = now();
        $date->subDay();
        $date = $date->format('Y-m-d H:i:s');

        DB::table('api_sb_products')
            ->where('processing', 1)
            ->where('updated_at', '<', $date)
            ->update([
                'processing' => 0
            ]);
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        if ($this->option('ID')) {
            $id = (int)$this->ask('Enter sb-product id?');
            $sbProduct = SbProduct::select(['id', 'user_id'])->find($id);

            if ($sbProduct) {
                //$sbProduct->
                ProcessSbProductsDownloadThumbnail::dispatchSync([$sbProduct->id]);
            }
        } else {
            // check has thumbnail filename
            $this->checkHasThumbnail();

            // Send products to do sb-product-thumbnail queue
            $this->productsDownloadThumbnailOnQueue();

            // Check selected products and send for joining
            $this->checkForJoin();

            // check products with error and stay on processing
            $this->productsProcessingError();
        }
    }

}
