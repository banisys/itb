<?php

namespace App\Jobs\Crawler;

use App\Exceptions\Admin\ReportException;
use App\Services\Crawler\CrawlerService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendCrawlRequestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $chunk;
    public CrawlerService $crawlerService;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct( $chunk)
    {
        $this->chunk = $chunk;
        $this->crawlerService = new CrawlerService();
    }


    public function handle()
    {
        foreach ($this->chunk as $bot){
            $this->crawlerService->sendProductsCrawlRequest($bot);
        }

    }

}

