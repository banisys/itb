<?php

namespace App\Console\Commands\Crawler;

use App\Exceptions\Admin\ReportException;
use App\Jobs\Crawler\SendCrawlRequestJob;
use App\Models\SbBot;
use App\Models\SbCategory;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StoreCategoriesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'crawl:store-categories {--bot_id=*}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'sample with bot ids: artisan  crawl:store-categories --bot_id=1 --bot_id=2   or without bot id  crawl:store-categories';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $bots_ids = $this->option('bot_id') ?? [];
        if(empty($bots_ids)){
            $this->error("Error: insert bot id");
        }
        $allow_bots = [366,369,370,371,372];
        $allow_bots_str=implode(',', $allow_bots);
        foreach ($bots_ids as $id) {
            if (!in_array($id, $allow_bots)) {
                $this->error("Error: The bot ID {$id} is not in the allowed list:{ $allow_bots_str}");
            }
        }
        DB::beginTransaction();
        try {
            $bots = SbBot::where(['crawler_type' => SbBot::CRAWLED_BY_PYTHON,])
                ->whereIn('id', $bots_ids)
                ->get();

            $count = $bots->count();
            if ($count > 0) {
                $category_product_data = [];
                foreach ($bots as $bot) {
                    Log::channel('report')->info('$bot', ['$bot_id' => $bot->id,'$bot_user'=>$bot->user->id]);
                    foreach ($bot->user->sbProducts as $product) {
                        $categories = $product->categories;
                        if (!is_array($categories)) {
                            $categories = json_decode($product->categories);
                        }
                        $categoryId = $categories["id"];
                        $categoryTitle = $categories["name"];
                        $sbCategory = DB::table('api_sb_categories')->where('user_id', $bot->user_id)->where('name', 'like', '%' . trim($categoryTitle) . '%')->first();
                        if (!$sbCategory) {
                            $sbCategory = SbCategory::create([
                                'user_id' => $bot->user_id,
                                'external_category_id' => $categoryId,
                                'name' => $categoryTitle,
                            ]);
                            Log::channel('report')->info('$sbCategory', ['$sbCategory' => $sbCategory->name]);
                        }
                        $category_product_data[] = [
                            'sb_category_id' => $sbCategory->id,
                            'sb_product_id' => $product->id,
                        ];
                    }
                    if (!empty($category_product_data)) {
                        $category_product_data = collect($category_product_data);

                        //sync categories delete old and store new cats
                        $products_id =$bot->user->sbProducts->pluck('id')->toArray();
                        if(!empty($products_id)){
                            $products_ids_collection = collect($products_id);
                            $products_ids_collection->chunk(500)->each(function ($chunk) {
                               $deleted= DB::table('api_sb_category_product')->whereIn('sb_product_id', $chunk->toArray())->delete();
                                Log::channel('report')->info('$products_ids_collection', ['$deleted' => $deleted, '$chunk' => count($chunk)]);
                            });
                            $category_product_data->chunk(500)->each(function ($chunk) {
                                DB::table('api_sb_category_product')->insert($chunk->toArray());
                                Log::channel('report')->info('insert_cat_category_product', ['$chunk' => count($chunk)]);
                            });
                        }
                        Log::channel('report')->info('$category_product_data', ['$category_product_data_count' => $category_product_data->count()]);
                    }
                }
            }
        }catch (\Throwable $exception) {
                DB::rollBack();
                $reportException = new ReportException(
                    'store_crawler_cats',
                    $exception
                );
                $reportException->report();
            }
        DB::commit();
    }


}
