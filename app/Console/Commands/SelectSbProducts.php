<?php

namespace App\Console\Commands;

use App\Models\Price;
use App\Models\SbProduct;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SelectSbProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:select-sb-products {select_value} {--select=u} {--user_id=null} {--sb_category_id=null} {--q=null}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sbProductIds = SbProduct::where(function ($query) {
            if ($this->option('q') !== 'null') {
                $query->where('title', 'like', '%' . $this->option('q') . '%');
            }
            if ($this->option('sb_category_id')) {
                $query->whereHas('sbCategories', function ($query) {
                    $query->where('id', $this->option('sb_category_id'));
                });
            }
            if ($this->option('select')) {
                $query->where('select', $this->option('select'));
            }
        })
            ->where('user_id', $this->option('user_id'))
            ->pluck('id');

        $confirmation = $this->ask('This command affects ' . $sbProductIds->count() . ' records. Do you want to continue? (y/n)');
        if (strtolower($confirmation) !== 'y') exit();

        $user = User::findOrFail($this->option('user_id'));
        $select = $this->argument('select_value');

        $now = now();
        foreach ($sbProductIds as $sbProductId) {
            $sbProduct = $user->sbProducts()->findOrFail($sbProductId);
            if (($sbProduct->select === 's' && $select === 's') ||
                ($sbProduct->select === 'u' && $select === 'u')
            ) continue;
            $user_id = $sbProduct->user->id;
            $product_id = $sbProduct->product_id;
            if ($select === 's') {
                if ($sbProduct->status === 'a') {
                    if ($product_id) {
                        $sbProduct->state = 'f';
                    }
                    $sbProduct->select = 's';
                    $sbProduct->select_at = $now->format("Y-m-d H:i:s");
                    $sbProduct->save();
                }
                if ($product_id) {
                    if (!Price::where('user_id', $user_id)->where('product_id', $product_id)->count()) {
                        try {
                            Price::create([
                                'product_id' => $product_id,
                                'user_id' => $user_id,
                                'amount' => 0,
                                'bot_url' => $sbProduct->permalink,
                                'status' => 'u',
                                'bot_status' => 'a',
                                'last_updated_by' => 'BOT',
                                'created_by' => $user_id
                            ]);
                        } catch (\Exception $e) {
                        }
                    }
                }
            } else {
                if ($product_id) {
                    try {
                        Price::where('user_id', $user_id)
                            ->where('product_id', $product_id)
                            ->delete();
                    } catch (\Exception $e) {
                        return response()->json(['message' => 'به علت تخلف قیمت، نمی توانید این کالا را از انتخاب خارج کنید.'], 500);
                    }
                }
                $sbProduct->select = 'u';
                $sbProduct->state = 's';
                $sbProduct->select_at = $now->format("Y-m-d H:i:s");
                $sbProduct->save();
            }
        }
        exit("done!\n");
    }
}
