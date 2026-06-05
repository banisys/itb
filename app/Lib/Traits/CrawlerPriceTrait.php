<?php

namespace App\Lib\Traits;

use App\Events\PriceEvent;
use App\Helpers\Helper;
use App\Models\Price;
use App\Models\PriceCrawlErrorLog;
use Illuminate\Support\Facades\Log;
use PHPHtmlParser\Dom\Collection;
use PHPHtmlParser\Dom\HtmlNode;

/**
 * Trait CrawlerPriceTrait
 * @package App\Lib\Traits
 */
trait CrawlerPriceTrait
{
    public $errors = [];
    public $result = [];

    public function run($data = [],$flag = false)
    {
        $this->list = Price::select('id', 'user_id','amount', 'bot_status','status','bot_url', 'updated_at', 'product_id','attempts','reject_bot_comment')
            ->whereIn('id',$this->list)->get();

        if ($data){
            $temps = [$data];

            // initial urls
            foreach ($temps as $i => $temp) {
                $this->res[$data['id']] = $data;
            }
        }else{
            // initial urls
            foreach ($this->list as $i => $price) {
                $url_info = parse_url($price->bot_url);
                $path = $url_info['path'] ?? '';

                $site_info = parse_url(trim($price->user->seller->website));

                $url = $site_info['scheme'] . '://' . $site_info['host'] . $path .
                    (isset($url_info['query']) ? '?' . $url_info['query'] : '');

                /*$url = trim($price->user->seller->website, '/') . (isset($url['path']) ? $url['path'] : '') .
                    (isset($url['query']) ? '?' . $url['query'] : '');*/

                $this->res[$price->id] = [
                    'id' => $price->id,
                    'url' => $url,
                    'selector' => $price->user->bot->selector,
                    'clean_up' => $price->user->bot->clean_up,
                    'currency' => $price->user->bot->currency,
                ];
            }
        }

        $multi_curl = $this->multi_curl;
        $dom = $this->dom;
        $res = $this->res;
        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on success
         * $instance->response
         */
        $multi_curl->success(function ($instance) use ($res,$flag) {
            $ret = $this->findItemByCustomID($instance->customID);
            $price = $ret['item'];
            $resitem = $ret['resitem'];
            if ($flag){
                $clean_up = $resitem['clean_up'];
                try {
                    $this->result[$resitem['id']]['price'] = $this->readValueBySelector(
                        $instance->response,
                        $resitem['selector'],
                        $resitem['selector_type'],
                        $resitem['attr'],
                        $resitem['stock_selector'],
                        $resitem['stock_selector_type'],
                        $resitem['stock_attr'],
                        $clean_up,
                        $resitem['id']
                    );
                    // update price
                    if ($price){
                        $amount = (int)$this->result[$resitem['id']]['price'];
                        if ($resitem['currency'] == 'r') {
                            $amount = ($amount / 10);
                        }
                        $price->amount = $amount;
                        $price->status = ($this->result[$resitem['id']]['price'] <= 1000 ? 'u' : 'p');
                        $price->attempts = 0;
                        $price->last_updated_by = 'BOT';
                        if (isset($price->last_update)) {
                            unset($price->last_update);
                        }
                        $price->timestamps = true;
                        $price->processing = false;
                        $price->save();
                    }

                } catch (\Exception $e) {
                    Log::error('CrawlerPrice:readValueBySelector' . ' priceId: ' .
                        $resitem['id'] . ' DOM Error');
                    if ($price){
                        PriceCrawlErrorLog::create([
                            'price_id' => $price->id,
                            'error_code' => $e->getCode(),
                            'error_message' => $e->getMessage()
                        ]);
                        $price->attempts = $price->attempts + 1;
                        $price->timestamps = false;
                        $price->processing = false;
                        $price->save();
                    }
                    $this->errors[$resitem['id']] = $e->getCode().": ".$e->getMessage();
                }

            }else{
                try {
                    $amount = $this->readValueBySelector(
                        $instance->response,
                        $resitem['selector'],
                        $resitem['selector_type'],
                        $resitem['attr'],
                        $resitem['stock_selector'],
                        $resitem['stock_selector_type'],
                        $resitem['stock_attr'],
                        $resitem['clean_up'],
                        $price->id
                    );
                    if ($resitem['currency'] == 'r') {
                        $amount = (int)($amount / 10);
                    }
                    // update price
                    $price->amount = $amount;
                    $price->status = ($amount <= 1000 ? 'u' : 'p');
                    $price->attempts = 0;
                    $price->last_updated_by = 'BOT';
                    if (isset($price->last_update)) {
                        unset($price->last_update);
                    }
                    $price->timestamps = true;
                    // event
                    event(new PriceEvent($price));
                } catch (\Exception $e) {
                    Log::error('CrawlerPrice:readValueBySelector' . ' priceId: ' .
                        $price->id . ' DOM Error');
                    PriceCrawlErrorLog::create([
                        'price_id' => $price->id,
                        'error_code' => $e->getCode(),
                        'error_message' => $e->getMessage()
                    ]);
                    $price->attempts = $price->attempts + 1;
                    $price->timestamps = false;
                }
                $price->processing = false;
                $price->save();
            }

        });
        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on error
         * $instance->url, $instance->errorCode, $instance->errorMessage
         */

        $multi_curl->error(function ($instance) use ($res,$flag) {
            $ret = $this->findItemByCustomID($instance->customID);
            $price = $ret['item'];
            $resitem = $ret['resitem'];
            if ($flag){
                $this->errors[$resitem['id']] = $instance->errorCode . ' - ' . $instance->errorMessage;
            }else{
                Log::error('priceId: ' . $resitem['id'] . ' errorCode:' . $instance->errorMessage);
            }
            if ($price){
                PriceCrawlErrorLog::create([
                    'price_id' => $price->id,
                    'error_code' => $instance->errorCode,
                    'error_message' => $instance->errorMessage
                ]);
                $price->attempts = $price->attempts + 1;
                $price->processing = false;
                $price->timestamps = false;

                if (isset($price->last_update)) {
                    unset($price->last_update);
                }
                $price->save();
            }
        });
        // -------------------------------------------------------------------------------------------------------------------------


        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on complete
         */
        $multi_curl->complete(function ($instance) use ($res,$flag) {
            if (!$flag){
                //dd($instance);
                $ret = $this->findItemByCustomID($instance->customID);
                $price = $ret['item'];

                // Set processing off
                $price->processing = false;
                $price->timestamps = false;
                if (isset($price->last_update)) {
                    unset($price->last_update);
                }
                $price->save();
            }
        });
        // -------------------------------------------------------------------------------------------------------------------------

        // Add urls
        foreach ($res as $id => $item) {
            $curl = $multi_curl->addGet($item['url']);
            $curl->customID = $item['id'];
        }

        // Start crawling
        $multi_curl->start();
        if ($flag){
            return [
                'return' => $this->result,
                'errors' => $this->errors,
            ];
        }
    }

    /**
     * @param $html
     * @param $selector
     * @param $clean_up
     * @param null $price_id
     * @return int
     */
    private function readValueBySelector($html, $selector, $clean_up, $price_id = null): int
    {
        $dom = $this->dom;
        $amount = 0;

        if ($html){
            try {
                if (strpos($html,'<html') == true){
                    $dom->loadStr('<?xml encoding="utf-8" ?>' . $html,['cleanupInput' => $clean_up]);
                    $temp_selector = explode(' ', $selector);

                    if (count($temp_selector)) {
                        $index = $temp_selector[count($temp_selector) - 1];
                        if (is_numeric($index)) {
                            unset($temp_selector[count($temp_selector) - 1]);
                            $selector = join(' ', $temp_selector);

                            $el = $dom->find($selector, $index);
                        } else {
                            $el = $dom->find($selector);
                        }
                    } else {
                        $el = $dom->find($selector);
                    }

                    $node = null;
                    if ($el instanceof HtmlNode) {
                        $node = $el;
                    } elseif ($el instanceof Collection) {

                        if ($el->count()) {
                            $node = $el[0];
                        }
                    }

                    if ($node) {
                        if ($node->tag->name() === 'input') {
                            $temp = $node->tag->getAttribute('value');

                            if (isset($temp['value'])) {
                                $temp = json_decode(html_entity_decode($temp['value']));

                                if ($temp && isset($temp[0])) {
                                    $amount = $temp[0]->CalculatedPrice;
                                }
                            }
                        } else {
                            $amount = $node->text;
                        }
                    }
                }else{
                    Log::error('CrawlerPrice:readValueBySelector' . ' bot_id: ' . $price_id ? $price_id : '' . 'bot_url is not valid');
                }
            } catch (\Exception $e) {
                Log::error('CrawlerPrice:readValueBySelector' . ' bot_id: ' . $price_id ? $price_id : '');
            }

        }else{
            if ($price_id) {
                $price = Price::find($price_id);
                if ($price){
                    $price->attempts = $price->attempts + 1;
                    $price->save();
                }
                Log::error('CrawlerPrice:readValueBySelector' . ' bot_id: ' . $price_id . ' html null');
            }

        }
        //dd($node);
        //dd(Helper::convert2Number($amount));
        return Helper::convert2Number($amount);
    }

}
