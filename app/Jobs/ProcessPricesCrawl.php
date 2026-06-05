<?php

namespace App\Jobs;

use App\Lib\CrawlerSinglePrice;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessPricesCrawl implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $chunk;
    protected $sbbot;

    /**
     * @param array $chunk
     * @param object|null $sbbot
     */
    public function __construct(array $chunk, object $sbbot = null)
    {
        $this->chunk = $chunk;
        $this->sbbot = $sbbot;
    }

    /**
     * @return array
     */
    public function getChunk(): array
    {
        return $this->chunk;
    }


    /**
     * @return object|null
     */
    public function getSbbot(): ?object
    {
        return $this->sbbot;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        $crawlerPrice = new CrawlerSinglePrice($this->chunk, $this->sbbot);
        $crawlerPrice->run();
    }

}
