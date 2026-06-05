<?php

namespace App\Console\Commands;

use App\Models\Bot;
use App\Models\Price;
use App\Models\SbBot;
use Illuminate\Console\Command;

/**
 * Class MembershipServicesCheck
 * @package App\Console\Commands
 */
class MembershipServicesCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-membership-services:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this command used for deactivate bot, prices and sb_bots';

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
     * @return array
     */
    private function unpublishedPrices(): array
    {
        $result = [];
        $prices = Price::where('status', 'p')
            ->whereDoesntHave('user.activeMembershipService');

        foreach ($prices->cursor() as $price) {
            $price->timestamps = false;
            $price->status = 'u';
            $price->save();
            $result[] = $price->id;
        }

        return $result;
    }

    /**
     * @return array
     */
    private function deactivateBots(): array
    {
        $result = [];
        $bots = Bot::where('active', 1)
            ->whereDoesntHave('user.activeMembershipService');

        foreach ($bots->cursor() as $bot) {
            $bot->active = 0;
            $bot->save();
            $result[] = $bot->id;
        }

        return $result;
    }

    /**
     * @return array
     */
    private function activateBots(): array
    {
        $result = [];
        $bots = Bot::where('active', 0)
            ->whereHas('user.activeMembershipService');

        foreach ($bots->cursor() as $bot) {
            $bot->active = 1;
            $bot->save();
            $result[] = $bot->id;
        }

        return $result;
    }

    /**
     * @return array
     */
    private function deactivateSbBots(): array
    {
        $result = [];
        $sb_bots = SbBot::where('status', 'e')
            ->whereDoesntHave('user.activeMembershipService');

        foreach ($sb_bots->cursor() as $sb_bot) {
            $sb_bot->status = 'd';
            $sb_bot->save();
            $result[] = $sb_bot->id;
        }

        return $result;
    }

    /**
     * @return array
     */
    private function activateSbBots(): array
    {
        $result = [];
        $sb_bots = SbBot::where('status', 'd')
            ->whereHas('user.activeMembershipService');

        foreach ($sb_bots->cursor() as $sb_bot) {
            $sb_bot->status = 'e';
            $sb_bot->save();
            $result[] = $sb_bot->id;
        }

        return $result;
    }


    /**
     * @return void
     */
    public function handle(): void
    {
        // unpublished prices
        $ids = $this->unpublishedPrices();
        $this->line("Unpublished Prices: ");
        $this->line(join(', ', $ids));

        // deactivate bots
        $ids = $this->deactivateBots();
        $this->line("Deactivate Bots: ");
        $this->line(join(', ', $ids));

        // activate bots
        $ids = $this->activateBots();
        $this->line("Activate Bots: ");
        $this->line(join(', ', $ids));

        // deactivate sb_bots
        $ids = $this->deactivateSbBots();
        $this->line("Deactivate SB Bots: ");
        $this->line(join(', ', $ids));

        // activate sb_bots
//        $ids = $this->activateSbBots();
//        $this->line("Activate SB Bots: ");
//        $this->line(join(', ', $ids));
    }

}
