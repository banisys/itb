<?php

namespace App\Jobs;

use App\Models\DigikalaCategory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class DigikalaSetCategories implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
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
            $data = file_get_contents('https://api.digikala.com/v1/categories/'.$this->data['category'].'/search/?sort=1&page='.$this->data['page']);
            $data = json_decode($data, true);

            if(isset($data['data']['products']) && count($data['data']['products'])) {
                foreach($data['data']['products'] as $product) {
                    if(isset($product['url']['uri'])) {
                        DigikalaCategory::updateOrCreate(
                            ['url' => $product['url']['uri'], 'category' => $this->data['category']],
                            ['page' => $this->data['page'], 'category' => $this->data['category'], 'url' => $product['url']['uri']]
                        );
                    }
                }
            }

            sleep(mt_rand(2, 4));
        } catch (\Exception $e) {
            $message = $e->getMessage() . ' in file: ' . $e->getFile() . ' on line: ' . $e->getLine();
            Log::error($message);
        }
    }
}
