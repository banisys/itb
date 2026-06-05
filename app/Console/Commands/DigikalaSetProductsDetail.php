<?php

namespace App\Console\Commands;

use App\Console\MyCommand;
use App\Jobs\DigikalaSetProductsDetail as DigikalaSetProductsDetailJob;
use Illuminate\Support\Facades\Log;

/**
 * Class DigikalaSetProductsDetail
 * @package App\Console\Commands
 */
class DigikalaSetProductsDetail extends MyCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-digikala:set-products-detail {--category=} {--from-page=} {--to-page=}';

    /**
     * The console command description.
     *
     * @var string
     *
     * --category should be set same as Digikala's category e.g. mobile-phone
     * --from-page starts fetching from the page specified
     * --to-page limits fetching up to the page specified
     *
     */
    protected $description = "Fetch the products data with specified category from DigiKala and update the database";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        try {
            $params['category'] = $this->option('category');
            while (!$params['category']) {
                $params['category'] = $this->ask('Please enter one of Digikala\'s categories like `mobile-phone`');
            }

            $params['fromPage'] = (int)($this->option('from-page'));
            if ($params['fromPage'] < 1) {
                $params['fromPage'] = 1;
            }

            $params['toPage'] = (int)($this->option('to-page'));
            if ($params['toPage'] < 1) {
                $params['toPage'] = 500;
            }

            $jobParams = ['category' => $params['category']];
            for($page = $params['fromPage']; $page <= $params['toPage']; $page++) {
                $jobParams['page'] = $page;
                DigikalaSetProductsDetailJob::dispatch($jobParams)->onQueue('digikala-products');
            }
        } catch (\Exception $e) {
            $message = $e->getMessage() . ' in file: ' . $e->getFile() . ' on line: ' . $e->getLine();
            Log::error($message);
        }
    }

}
