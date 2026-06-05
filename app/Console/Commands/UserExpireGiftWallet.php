<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UserExpireGiftWallet extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:expire-gift-wallet';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire users\' gift wallet';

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
        $now = Carbon::now()->format('Y-m-d H:i:s');
        DB::table('api_users')
            ->where('wallet_gift_credit_expire', '<=', $now)
            ->update([
                'wallet_gift_credit' => null,
                'wallet_gift_credit_expire' => null,
            ]);
    }
}
