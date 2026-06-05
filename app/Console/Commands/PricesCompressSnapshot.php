<?php

namespace App\Console\Commands;

use App\Models\PricesSnapshot;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class PricesCompressSnapshot
 * @package App\Console\Commands
 */
class PricesCompressSnapshot extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-prices:compress-snapshot';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Compress snapshot table.';

    private ?Carbon $now = null;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->now = Carbon::now();
    }

    /**
     *
     */
    private function calculateWeekDetails(): array
    {
        $date = clone $this->now;
        $date->subYear();

        $start = $date->subDays(((int)$date->format('w') + 1) % 7);
        $end = clone $start;
        $end = $end->addDays(6);

        return [$start, $end];
    }


    /**
     * @return int
     */
    private function getDiffWithOldest(): int
    {
        $date_e = clone $this->now;
        $date_e->subYear();

        $ret = PricesSnapshot::where('created_at', 'like', DB::raw("CONCAT('%', wp_api_prices_snapshots.date, '%')"))
            ->where('date', '<', $date_e->format('Y-m-d'))
            ->orderBy('created_at', 'asc')
            ->first();

        if ($ret) {
            $date_s = Carbon::createFromDate($ret->date);
            $dif = $date_e->diffInDays($date_s, false);

            return $dif < 0 ? -$dif : 0;
        }

        return 0;
    }

    /**
     * @param $product_id
     * @param $start
     * @param $end
     * @return mixed
     */
    private function getProductPricesBetween($product_id, $start, $end): mixed
    {
        return PricesSnapshot::select('product_id')
            ->where('product_id', $product_id)
            ->whereBetween('date', [$start, $end])
            ->get();
    }

    /**
     * @param $records
     * @return array
     */
    private function calculateMinMaxAvg($records): array
    {
        $max = $sum = 0;
        foreach ($records as $record) {
            if (!isset($min)) {
                $min = $record->min;
            }
            $sum = $sum + $record->avg;
            $max = $record->max > $max ? $record->max : $max;
            $min = $record->min < $min ? $record->min : $min;
        }

        $avg = (int) ($sum / $records->count());

        return [$min, $max, $avg];
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        // todo
        $start = microtime(true);

        $diff_with_oldest = $this->getDiffWithOldest();
        list($start_date, $end_date) = $this->calculateWeekDetails();

        $index = 0;
        while ($index <= $diff_with_oldest) {
            $str_start_date = $start_date->format('Y-m-d');
            $this->line($str_start_date);

            $str_end_date = $end_date->format('Y-m-d');
            $this->line($str_end_date);

            $pricesSnapshots = PricesSnapshot::select('product_id')
                ->whereBetween('date', [$str_start_date, $str_end_date])
                ->where('created_at', 'like', DB::raw("CONCAT('%', wp_api_prices_snapshots.date, '%')"))
                ->distinct()
                ->get();

            $bar = $this->output->createProgressBar($pricesSnapshots->count());
            $bar->start();

            foreach ($pricesSnapshots as $pricesSnapshot) {
                $bar->advance();
                $records_query = PricesSnapshot::where('product_id', $pricesSnapshot->product_id)
                    ->whereBetween('date', [$str_start_date, $str_end_date]);

                $records = $records_query->get();

                list($min, $max, $avg) = $this->calculateMinMaxAvg($records);

                try {
                    DB::beginTransaction();

                    $records_query->delete();

                    PricesSnapshot::create([
                        'product_id' => $pricesSnapshot->product_id,
                        'max' => $max,
                        'min' => $min,
                        'avg' => $avg,
                        'date' => $str_end_date,
                        'created_at' => $this->now->format('Y-m-d H:i:s'),
                        'updated_at' => $this->now->format('Y-m-d H:i:s'),
                    ]);

                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollback();
                    dd($e->getMessage());
                }

            }

            $bar->finish();
            dd('ok');

            $this->line(' ');

            $index = $index + 7;
            $start_date->subDays(7);
            $end_date->subDays(7);
        }

        $end = microtime(true);
        $this->line('Time: ' . round(($end - $start), 3) . ' Seconds');
    }

}
