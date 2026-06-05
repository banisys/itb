<?php

namespace App\Jobs;

use App\Lib\CrawlerSbBot;
use ErrorException;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

/**
 * Class ProcessSbProductsDownloadThumbnail
 * @package App\Jobs
 */
class ProcessSbProductsDownloadThumbnail implements ShouldQueue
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
     * @throws ErrorException
     */
    public function handle()
    {
        $crawlerSbBot = new CrawlerSbBot($this->chunk);
        $crawlerSbBot->downloadThumbnail();
    }

}
