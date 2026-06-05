<?php

namespace App\Jobs;


use App\Lib\CrawlerSbBot;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;


/**
 * Class ProcessSbProductsDownloadImages
 * @package App\Jobs
 */
class ProcessSbProductsDownloadImages implements ShouldQueue
{


    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $chunk;


    /**
     * ProcessSellerProductCrawl constructor.
     * @param array $chunk
     */
    public function __construct(Array $chunk)
    {
        $this->chunk = $chunk;
    }


    /**
     *
     */
    public function handle()
    {
        $crawlerSbBot = new CrawlerSbBot($this->chunk);
        $crawlerSbBot->downloadImages();
    }


}
