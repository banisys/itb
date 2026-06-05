<?php

namespace App\Jobs;

use App\Models\DigikalaCategory;
use App\Models\DigikalaProduct;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DigikalaSetProductsDetail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        try {
            $digikalaCategories = DigikalaCategory::where('category', $this->data['category'])
                                                ->where('page', $this->data['page'])
                                                ->get();

            foreach ($digikalaCategories as $digikalaCategory) {
                preg_match("/dkp-\d+/", $digikalaCategory->url, $productId);
                if (isset($productId[0])) {
                    $productId = ltrim($productId[0], 'dkp-');
                    $product = file_get_contents('https://api.digikala.com/v1/product/' . $productId . '/');
                    $product = json_decode($product, true);
                    if (isset($product['data']['product'])) {
                        if (count($product['data']['product'])) {
                            $productData = $product['data']['product'];
                            DigikalaProduct::updateOrCreate(
                                ['digi_id' => $productData['id']],
                                [
                                    'title_fa' => $productData['title_fa'],
                                    'title_en' => $productData['title_en'],
                                    'url' => $productData['url']['uri'],
                                    'json_data' => json_encode($product['data'], JSON_UNESCAPED_UNICODE)
                                ]
                            );
                        }
                    }

                    sleep(mt_rand(2, 4));
                }
            }
        } catch (\Exception $e) {
            $message = $e->getMessage() . ' in file: ' . $e->getFile() . ' on line: ' . $e->getLine();
            Log::error($message);
        }
    }
}
