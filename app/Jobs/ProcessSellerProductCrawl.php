<?php

namespace App\Jobs;

use App\Lib\CrawlerSellerProduct;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessSellerProductCrawl implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $chunk;

    /**
     * ProcessSellerProductCrawl constructor.
     * @param array $chunk
     */
    public function __construct(Array $chunk)
    {
        $this->chunk = $chunk;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        $crawlerSellerProduct = new CrawlerSellerProduct($this->chunk);
        $crawlerSellerProduct->run();
    }

}
