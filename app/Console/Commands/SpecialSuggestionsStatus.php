<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class SpecialSuggestionsStatus
 * @package App\Console\Commands
 */
class SpecialSuggestionsStatus extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'special-suggestions:status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'check special-suggestions and active or deactive it over time';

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
        $this->line('This command is deprecated!');
        /*

        $n1 = Carbon::now();
        $n2 = Carbon::now();
        $n2->subHours(24);

        $n1 = $n1->format('Y-m-d H:i:s');
        $n2 = $n2->format('Y-m-d H:i:s');

        DB::table('api_special_suggestions')
            ->where('start_at', '<=', $n1)
            ->where('end_at', '>', $n2)
            ->update(['status' => 'p']);

        DB::table('api_special_suggestions')
            ->where('start_at', '>', $n1)
            ->orWhere('end_at', '<=', $n2)
            ->update(['status' => 'u']);*/
    }

}
