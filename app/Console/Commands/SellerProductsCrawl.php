<?php

namespace App\Console\Commands;

use App\Jobs\ProcessSellerProductCrawl;
use App\Models\PackExt;
use App\Models\SellerProduct;
use Illuminate\Console\Command;

class SellerProductsCrawl extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sellerproducts:crawl';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'crawl name of seller products every 1 minutes';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     *
     */
    public function handle()
    {
        $this->line('This command has been deprecated!');
        /*
        $query = SellerProduct::where('status', 'created')
            ->where('attempts', '<=', 20)
            ->where('processing', 0)
            ->orderBy('attempts', 'asc');

        $list = $query->get();
        $query->update(['processing' => true]);
        $pack = new PackExt($list, 'user_id', 200, 10);

        foreach ($pack->chunks as $i => $chunk) {
            ProcessSellerProductCrawl::dispatch($chunk);
        }}*/
    }

}
