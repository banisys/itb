<?php


namespace App\Lib;

use Illuminate\Support\Facades\Log;

class CrawlerSellerProduct extends CrawlerBase
{

    public function run()
    {
        // initial urls
        foreach ($this->list as $i => $sellerProduct) {
            $url = parse_url($sellerProduct->url);
            $url = trim($sellerProduct->user->seller->website, '/') . (isset($url['path']) ? $url['path'] : '') .
                (isset($url['query']) ? '?' . $url['query'] : '');

            $this->res[$sellerProduct->id] = [
                'id' => $sellerProduct->id,
                'url' => $url,
                'name_selector' => $sellerProduct->user->productBotReader->name_selector
            ];
        }

        $multi_curl = $this->multi_curl;
        $dom = $this->dom;
        $res = $this->res;


        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on success
         * $instance->response
         */
        $multi_curl->success(function ($instance) use ($dom, $res) {
            $ret = $this->findItemByCustomID($instance->customID);

            $sellerProduct = $ret['item'];
            $resitem = $ret['resitem'];

            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $instance->response);

            $el = $dom->find($resitem['name_selector']);
            $name = $this->readText($el);


            // update sellerProduct
            $sellerProduct->name = $name;
            $sellerProduct->status = 'readed';
            $sellerProduct->processing = false;
            $sellerProduct->save();
        });
        // -------------------------------------------------------------------------------------------------------------------------



        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on error
         * $instance->url, $instance->errorCode, $instance->errorMessage
         */
        $multi_curl->error(function ($instance) use ($res) {

            $ret = $this->findItemByCustomID($instance->customID);
            $sellerProduct = $ret['item'];

            Log::error('sellerProductId: ' . $sellerProduct->id);

            // Set processing off
            $sellerProduct->attempts++;
            $sellerProduct->processing = false;
            $sellerProduct->save();
        });
        // -------------------------------------------------------------------------------------------------------------------------

        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on complete
         */
        $multi_curl->complete(function ($instance) use ($res) {
            //dd($instance);

            $ret = $this->findItemByCustomID($instance->customID);

            $sellerProduct = $ret['item'];

            // Set processing off
            $sellerProduct->processing = false;
            $sellerProduct->save();
        });
        // -------------------------------------------------------------------------------------------------------------------------

        // Add urls
        foreach ($res as $id => $item) {
            $curl = $multi_curl->addGet($item['url']);
            $curl->customID = $item['id'];
        }

        // Start crawling
        $multi_curl->start();
    }

}
