<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PricesSnapshot;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LightenSnapshotsTbl extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-prices:lighten-snapshot';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'lighten snapshots table';

    /**
     * Create a new command instance.
     *
     * @return void
     */

    private $nameDays = [
        'Saturday',  //1
        'Sunday',    //2
        'Monday',    //3
        'Tuesday',   //4
        'Wednesday', //5
        'Thursday',  //6
        'Friday',    //7
    ];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        try {
            $now = Carbon::now();
            $snaps = PricesSnapshot::whereDate('created_at', '<', $now->subYears(1))
                ->orderBy('created_at', 'ASC')->get();

            $nameDays = $this->nameDays;

            $snaps->groupBy('product_id')->each(function ($snap) use ($nameDays, $now) {

                $min = $max = $day = $flag = 0;
                foreach ($snap as $key => $item) {
                    $nextDay = $snap[$key + 1];
                    if (!isset($nextDay->created_at)) continue;

                    $nameDay = Carbon::parse($item->created_at)->format('l');
                    $nameNextDay = Carbon::parse($nextDay->created_at)->format('l');

                    if ($nameDay === 'Saturday') $flag = 1;
                    if (!$flag) continue;
                    $day++;

                    $currentDayNum = array_search($nameDay, $nameDays) + 1;
                    $nextDayNum = array_search($nameNextDay, $nameDays) + 1;

                    $min += $item->min;
                    $max += $item->max;

                    if ($nameDay === 'Friday') {
                        DB::table('api_prices_snapshots')->where([
                            'product_id' => $item->product_id,
                            'min' => $item->min,
                            'max' => $item->max,
                            'created_at' => $item->created_at
                        ])->update([
                            'min' => $min / $day,
                            'max' => $max / $day,
                            'avg' => (($min / $day) + ($max / $day)) / 2,
                            'updated_at' => $now,
                        ]);
                        $min = $max = $day = 0;
                    } elseif ($nextDayNum <= $currentDayNum) {
                        $friday = null;
                        if ($currentDayNum === 6) $friday = (new Carbon($item->created_at))->addDays(1);
                        if ($currentDayNum === 5) $friday = (new Carbon($item->created_at))->addDays(2);
                        if ($currentDayNum === 4) $friday = (new Carbon($item->created_at))->addDays(3);
                        if ($currentDayNum === 3) $friday = (new Carbon($item->created_at))->addDays(4);
                        if ($currentDayNum === 2) $friday = (new Carbon($item->created_at))->addDays(5);

                        if ($friday) {
                            DB::table('api_prices_snapshots')->insert([
                                'product_id' => $item->product_id,
                                'min' => $min / $day,
                                'max' => $max / $day,
                                'avg' => (($min / $day) + ($max / $day)) / 2,
                                'date' => $friday,
                                'created_at' => $friday,
                                'updated_at' => $now
                            ]);
                        }
                    } else {
                        DB::table('api_prices_snapshots')->where([
                            'product_id' => $item->product_id,
                            'min' => $item->min,
                            'max' => $item->max,
                            'created_at' => $item->created_at
                        ])->delete();
                    }
                }
            });
        } catch (\Exception $e) {
            info($e);
        }
    }
}
