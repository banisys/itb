<?php

namespace App\Console\Commands;

use App\Console\MyCommand;
use App\Jobs\DigikalaSetCategories as DigikalaSetCategoriesJob;
use Illuminate\Support\Facades\Log;

/**
 * Class DigikalaSetCategories
 * @package App\Console\Commands
 */
class DigikalaSetCategories extends MyCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-digikala:set-categories {--category=} {--from-page=} {--to-page=}';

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
    protected $description = "Fetch the links of the specified category from DigiKala and update the database";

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

            $params['fromPage'] = (int)$this->option('from-page');
            if($params['fromPage'] < 2) {
                $params['fromPage'] = 2;
            }

            $params['toPage'] = (int)$this->option('to-page');

            // The first page fetched here in order to set $data['toPage']
            $data = file_get_contents('https://api.digikala.com/v1/categories/'.$params['category'].'/search/?sort=1&page=1');
            $data = json_decode($data, true);
            if(isset($data['data']['products']) && count($data['data']['products'])) {
                $totalPages = $data['data']['pager']['total_pages'];
                if($params['toPage'] > $totalPages) {
                    $params['toPage'] = $totalPages;
                }

                $jobParams = [
                    'category' => $params['category'],
                    'page' => 1,
                ];

                DigikalaSetCategoriesJob::dispatch($jobParams)->onQueue('digikala-categories');

                for($page = $params['fromPage']; $page <= $params['toPage']; $page++) {
                    $jobParams['page'] = $page;
                    DigikalaSetCategoriesJob::dispatch($jobParams)->onQueue('digikala-categories');
                }
            }
        } catch (\Exception $e) {
            $message = $e->getMessage() . ' in file: ' . $e->getFile() . ' on line: ' . $e->getLine();
            Log::error($message);
        }
    }

}
