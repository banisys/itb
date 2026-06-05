<?php

namespace App\Console\Commands;

use App\Models\Bot;
use Illuminate\Console\Command;

/**
 * Class BotsCheck
 * @package App\Console\Commands
 */
class BotsCheck extends Command
{

    protected $signature = 'z-bots:check';
    protected $description = 'Check bots healthy';

    /**
     * BotsCheck constructor.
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
        // Bots with no website
        Bot::where('active', 1)
            ->whereHas('user.seller', function ($query) {
                $query
                    ->where('website', '')
                    ->orWhereNull('website');
            })
            ->update(['active' => 0]);

        // Bots with no panels
        Bot::where('active', 1)
            ->whereDoesntHave('user.activeMembershipService')
            ->update(['active' => 0]);
    }

}
