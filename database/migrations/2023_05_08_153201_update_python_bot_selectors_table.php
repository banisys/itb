<?php

use App\Models\Bot;
use App\Models\PythonBot;
use App\Models\PythonBotSelector;
use App\Models\PythonBotSelectorType;
use App\Models\PythonBotSiteLink;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;

class UpdatePythonBotSelectorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $bots = Bot::select('id','status','user_id','currency','period','comment','selector')
            ->whereNotNull('selector')
            ->where('selector','<>','')
            ->get();
        $selectorType = PythonBotSelectorType::whereTitle('price')->first();
        if($selectorType){
            foreach ($bots as $bot){
                if(User::find($bot->user_id)){
                    $data = [
                        'user_id' => $bot->user_id,
                        'currency' => $bot->currency,
                        'period' => $bot->period,
                        'status' => $bot->status,
                        'comment' => $bot->comment,
                    ];
                    $python_bot = PythonBot::create($data);
                    PythonBotSelector::create([
                        'user_id' => $bot->user_id,
                        'bot_id' => $python_bot->id,
                        'selector_type_id' => $selectorType->id,
                        'selector' => $bot->selector,
                        'name' => 'price',
                        'status' => 'p',
                    ]);
                }
            }
        }
        Setting::create([
            'name' => 'site_reader_filter_links',
            'label' => 'فیلتر لینک هایی که شامل عبارات مشخص شده هستند',
            'value' => ".js,.css,.woff,.woff2,.woff3,.woff4,.woff5,.ttf,tel:,mailto:,javascript:,#,None"
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        $python_bots = PythonBot::select('id')->get();
        foreach ($python_bots as $bot){
            $site_links = PythonBotSiteLink::where('bot_id',$bot->id)->get();
            $ids = [];
            foreach ($site_links as $site_link){
                $ids[] = $site_link->id;
            }
            PythonBotSelector::whereIn('id', $ids)->delete();
        }
        Setting::whereName('site_reader_filter_links')->delete();
    }
}
