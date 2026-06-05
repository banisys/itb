<?php

namespace App\Console\Commands;

use App\Console\MyCommand;
use Illuminate\Support\Facades\DB;

/**
 * Class SbCheckTokens
 * @package App\Console\Commands
 */
class SbCheckTokens extends MyCommand
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-sb:check-tokens';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove expired tokens.';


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
     * @return void
     */
    public function handle(): void
    {
        DB::table('api_sb_tokens')
            ->where('expired_at', '<', now()->format('Y-m-d H:i:s'))
            ->delete();
    }

}
