<?php

namespace App\Jobs;

use App\Lib\PythonCrawler;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Class PythonBotCrawler
 * @package App\Jobs
 */
class PythonBotCrawler implements ShouldQueue
{

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $chunk;
    protected string $type;

    /**
     * ProcessSellerProductCrawl constructor.
     * @param array $chunk
     * @param string $type
     */
    public function __construct(array $chunk, string $type)
    {
        $this->chunk = $chunk;
        $this->type = $type;
    }

    /**
     * @return array
     */
    public function getChunk(): array
    {
        return $this->chunk;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $pythonCrawler = new PythonCrawler();
        if ($this->type === 'home-page') {
            $pythonCrawler->setSiteLinksByPython($this->chunk);
        } elseif ($this->type === 'internal-page') {
            $pythonCrawler->setSiteLinksBySiteLinkPython($this->chunk);
        } else {
            return;
        }
    }

}
