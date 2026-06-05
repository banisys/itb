<?php

namespace App\Console\Commands;

use App\Models\Price;
use Illuminate\Console\Command;

/**
 * Class PricesUnpublish
 * @package App\Console\Commands
 */
class PricesUnpublish extends Command
{

    /**
     * @var string
     */
    protected $signature = 'z-prices:unpublish';

    /**
     * @var string
     */
    protected $description = 'unpublish prices for sellers that has not any active membershipservices';

    /**
     * PricesUnpublish constructor.
     */
    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        Price::where('status', 'p')
            ->whereDoesntHave('user.activeMembershipService')
            ->update(['status' => 'u']);
    }

}
