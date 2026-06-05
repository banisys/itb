<?php

namespace App\Console\Commands;

use App\Models\Seller;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class SellerIndexCategories
 * @package App\Console\Commands
 * December 02, 2023
 */
class SellerIndexCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-seller:index-categories';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Index sellers categories';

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
     * @return mixed
     * December 02, 2023
     */
    private function get_sellers(): mixed
    {
        // get all sellers with at least one price
        return Seller::select(['id', 'user_id'])
            ->whereHas('user', function ($query) {
                $query->whereHas('prices');
            })
            ->with([
                'user' => function ($query) {
                    $query->select('id');
                },
                'user.prices' => function ($query) {
                    $query->select(['id', 'user_id', 'product_id']);
                },
                'user.prices.product' => function ($query) {
                    $query->select(['id', 'category_id']);
                },
                'user.prices.product.category' => function ($query) {
                    $query->select(['id', 'parent_id']);
                },
                'user.prices.product.category.parent' => function ($query) {
                    $query->select(['id', 'parent_id']);
                },
                'user.prices.product.category.parent.parent' => function ($query) {
                    $query->select(['id', 'parent_id']);
                }
            ])
            ->get();
    }

    /**
     * @param $category
     * @return null
     * December 02, 2023
     */
    private function get_level_2($category)
    {
        if (!$category->parent) {
            return null;
        } else {
            return ($category->parent && !$category->parent->parent) ? $category->id : $category->parent->id;
        }
    }

    /**
     * @param $seller_id
     * @param $category_id
     * December 04, 2023
     */
    private function update_index($data)
    {
        $seller_id = $data['seller_id'];

        DB::table('api_category_seller')
            ->where('seller_id', $seller_id)
            ->delete();

        $record_data = [];
        foreach ($data['category_ids'] as $category_id) {
            if ($data['pass'][$category_id]) {
                $record_data[] = [
                    'seller_id' => $seller_id,
                    'category_id' => $category_id
                ];
            }
        }

        //dd($record_data);
        DB::table('api_category_seller')->insert($record_data);
    }

    /**
     * @param $total
     * @param $count
     * @return int
     * December 04, 2023
     */
    private function pass($total, $count): int
    {
        return ($count >= 10 || ($count / $total) * 100 >= 10) ? 1 : 0;
    }

    /**
     * December 02, 2023
     */
    public function handle()
    {
        $start = microtime(true);

        // get all sellers with at least one price
        $sellers = $this->get_sellers();

        $result = [];
        $rows = [];
        $i = 1;
        foreach ($sellers as $seller) {
            $category_ids = [];
            $count = [];
            $pass = [];
            $total = $seller->user->prices->count();

            foreach ($seller->user->prices as $price) {
                $cat_id = $this->get_level_2($price->product->category);
                $category_ids[$cat_id] = $cat_id;

                if (isset($count[$cat_id])) {
                    $count[$cat_id] = $count[$cat_id] + 1;
                } else {
                    $count[$cat_id] = 1;
                }

                $pass[$cat_id] = $this->pass($total, $count[$cat_id]);
            }

            $result[] = [
                'user_id' => $seller->user_id,
                'seller_id' => $seller->id,
                'total' => $total,
                'category_ids' => $category_ids,
                'count' => $count,
                'pass' => $pass,
            ];

            $rows[] = [$i, $seller->user_id, $seller->id, $total, join("\n", $category_ids),
                join("\n", $count), join("\n", $pass)];
            $i++;
        }


        foreach ($result as $data) {
            $this->update_index($data);
        }

        $end = microtime(true);

        // print into table
        $headers = ['row', 'user_id', 'seller_id', 'total', 'category_ids', 'count', 'pass'];
        $this->table($headers, $rows);

        $this->line(round($end - $start, 3) . ' seconds');
    }

}
