<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\CustomLog;
use App\Models\Price;
use App\Models\Product;
use App\Models\UserAction;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UserActionsUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-user-actions:update {Date}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this command created for update user actions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $startDateTime = $this->argument('Date').' 00:00:00';
        $endDateTime = $this->argument('Date').' 23:59:59';
        $result = [];
        // created products
        $createdProducts = Product::select('id','created_at','updated_at','created_by','updated_by')
            ->where('created_at', '>=',$startDateTime)
            ->where('created_at', '<=',$endDateTime)
            ->get();

        foreach ($createdProducts as $createdProduct){
            if(!UserAction::where('user_id', $createdProduct->created_by)
                ->where('actionable_type','product')
                ->where('action','created')
                ->where('actionable_id', $createdProduct->id)
                ->where('created_at', '>=',$startDateTime)
                ->exists()
            ){
                $data = [
                    'actionable_id' => $createdProduct->id,
                    'action' => 'created',
                    'actionable_type' => 'product',
                    'user_id' => $createdProduct->created_by,
                    'created_at' => Helper::toGregorian($createdProduct->created_at),
                    'updated_at' => Helper::toGregorian($createdProduct->created_at)
                ];
                UserAction::create($data);
                $result[] = $data;
            }
        }
        // update products
        $updatedProducts = Product::select('id','created_at','updated_at','created_by','updated_by')
            ->where('updated_at', '>=',$startDateTime)
            ->where('updated_at', '<=',$endDateTime)
            ->get();

        foreach ($updatedProducts as $updatedProduct){
            if(!UserAction::where('user_id', $updatedProduct->updated_by)
                ->where('actionable_type','product')
                ->where('action','updated')
                ->where('actionable_id', $updatedProduct->id)
                ->where('created_at', '>=',$startDateTime)
                ->where('created_at', '<=',$endDateTime)
                ->exists()
            ){
                $data = [
                    'actionable_id' => $updatedProduct->id,
                    'action' => 'updated',
                    'actionable_type' => 'product',
                    'user_id' => $updatedProduct->updated_by,
                    'created_at' => Helper::toGregorian($updatedProduct->updated_at),
                    'updated_at' => Helper::toGregorian($updatedProduct->updated_at)
                ];
                UserAction::create($data);

                $result[] = $data;
            }
        }
//        $createdPrices = Price::select('id','product_id','created_by','created_at')
//            ->whereNotNull('created_by')
//            ->where('created_at', '>=',$startDateTime)
//            ->where('created_at', '<=',$endDateTime)
//            ->get();
//        foreach ($createdPrices as $price){
//            if(!UserAction::where('user_id', $price->created_by)
//                ->where('actionable_type','product')
//                ->where('action','pricing')
//                ->where('actionable_id', $price->product_id)
//                ->where('created_at', '>=',$startDateTime)
//                ->exists()
//            ){
//
//                UserAction::create([
//                    'actionable_id' => $price->product_id,
//                    'action' => 'pricing',
//                    'actionable_type' => 'product',
//                    'user_id' => $price->created_by,
//                    'created_at' => $price->created_at,
//                    'updated_at' => $price->created_at
//                ]);
//            }
//        }
        // update sbProducts
        $customLogs = CustomLog::where('loggable_type','sbproduct')
            ->where('created_at', '>=',$startDateTime)
            ->where('created_at', '<=',$endDateTime)
            ->whereNotNull('user_id')
            ->get();

        foreach ($customLogs as $customLog){
            $data = json_decode($customLog->new_data,true);
            $action = null;
            if(isset($data['product_id'])){
                if($data['product_id'] == null) {
                    $action = 'unjoined';
                }else{
                    if(Product::where('created_by',$customLog->user_id)
                        ->where('created_at', '>=',$startDateTime)
                        ->where('created_at', '<=',$endDateTime)
                        ->where('id',$data['product_id'])
                        ->exists()){
                        $action = 'created';
                    }else{
                        $action = 'joined';
                    }
                }
            }elseif(isset($data['status'])){
                $status = $data['status'];
                if($status == 'pr'){
                    $action = 'permanent_rejection';
                }elseif ($status == 'tr'){
                    $action = 'temporary_rejection';
                }
            }
            if($action){
                if(
                    !UserAction::where('user_id', $customLog->user_id)
                    ->where('actionable_type','sbproduct')
                    ->where('action',$action)
                    ->where('actionable_id', $customLog->loggable_id)
                    ->where('created_at', '>=',$startDateTime)
                    ->where('created_at', '<=',$endDateTime)
                    ->exists()
                ){
                    $data = [
                        'actionable_id' => $customLog->loggable_id,
                        'action' => $action,
                        'actionable_type' => 'sbproduct',
                        'user_id' => $customLog->user_id,
                        'created_at' => Helper::toGregorian($customLog->created_at),
                        'updated_at' => Helper::toGregorian($customLog->created_at)
                    ];
                    UserAction::create($data);
                    $result[] = $data;
                }
            }
        }
        $headers = ['actionable_id','action','actionable_type','user_id','created_at','updated_at'];

        $this->table($headers,$result);
    }
}
