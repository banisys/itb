<?php

namespace App\Console\Commands;

use App\Console\MyCommand;

class SiteMapPingGoogle extends MyCommand
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'site-map:ping-google';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ping google to recrawl the sitemap';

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
        $result = file_get_contents('http://www.google.com/ping?sitemap=https://www.itbazar.com/siiteemmmmapedd.xml');
        dd($result);
    }

}
