<?php

namespace App\Lib;

use App\Helpers\Helper;
use App\Models\Price;
use App\Models\Bot;
use App\Models\ProductBotReader;
use App\Models\SellerProduct;
use App\Models\Setting;
use Carbon\Carbon;
use ErrorException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Curl\MultiCurl;

/**
 * @param $ch
 * @return false|string|null
 */
function curl_multi_getcontent_utf8($ch): bool|string|null
{
    $data = curl_multi_getcontent($ch);
    if (!is_string($data))
        return $data;

    unset($charset);
    $content_type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

    /* 1: HTTP Content-Type: header */
    preg_match('@([\w/+]+)(;\s*charset=(\S+))?@i', $content_type, $matches);
    if (isset($matches[3]))
        $charset = $matches[3];

    /* 2: <meta> element in the page */
    if (!isset($charset)) {
        preg_match('@<meta\s+http-equiv="Content-Type"\s+content="([\w/]+)(;\s*charset=([^\s"]+))?@i', $data, $matches);
        if (isset($matches[3]))
            $charset = $matches[3];
    }

    /* 3: <xml> element in the page */
    if (!isset($charset)) {
        preg_match('@<\?xml.+encoding="([^\s"]+)@si', $data, $matches);
        if (isset($matches[1]))
            $charset = $matches[1];
    }

    /* 4: PHP's heuristic detection */
    if (!isset($charset)) {
        $encoding = mb_detect_encoding($data);
        if ($encoding)
            $charset = $encoding;
    }

    /* 5: Default for HTML */
    if (!isset($charset)) {
        if (strstr($content_type, "text/html") === 0)
            $charset = "ISO 8859-1";
    }

    /* Convert it if it is anything but UTF-8 */
    /* You can change "UTF-8"  to "UTF-8//IGNORE" to
       ignore conversion errors and still output something reasonable */
    if (isset($charset) && strtoupper($charset) != "UTF-8")
        $data = iconv($charset, 'UTF-8', $data);

    return $data;
}

class Crawler
{

    protected $id = null;
    protected $user_id = null;
    protected $prices_period = null;
    protected $bot_period = null;
    protected $bot_status = null;
    protected $options = [
        'num_connections' => 30,
        'time_out' => 50,
    ];


    /*protected $url = '';
    protected $options = [
        'connections' => 1,
        'successRate' => 30,
        'timeOut' => 20,
        'log' => false,
    ];
    public $connections = [];
    protected $new_proxies = 0;
    protected $exist_proxies = 0;
    protected $failed = 0;
    protected $success = 0;
    protected $res = [];*/

    /**
     * Crawler constructor.
     * @param null $id
     * @param null $user_id
     */
    public function __construct($id = null, $user_id = null)
    {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->prices_period = (integer)Setting::get('prices.period', 15);
        $this->bot_period = (integer)Setting::get('bot_period', 60);
        $this->bot_status = (integer)Setting::get('bot.status', 0);
    }


    public function run($zeroprices = false)
    {
        if ($this->bot_status != 1) {
            return;
        }


        // Make a list of all prices for crawling
        $time1 = Carbon::now();
        $time2 = Carbon::now();
        if (!$this->id && !$this->user_id)
            $time1->subMinutes($this->bot_period);
        else
            $time1->subMinutes($this->prices_period);


        $prices = $this->getWaitingPrices($time1, $time2, $zeroprices);


        $res = [];
        foreach ($prices as $i => $price) {
            $url = parse_url($price->bot_url);
            $url = trim($price->user->seller->website, '/') . (isset($url['path']) ? $url['path'] : '') .
                (isset($url['query']) ? '?' . $url['query'] : '');

            $res[$price->id] = [
                'id' => $price->id,
                'url' => $url,
                'selector' => $price->user->bot->selector,
                'currency' => $price->user->bot->currency
            ];
        }



        $multi_curl = new MultiCurl();
        $multi_curl->setOpts([
            CURLOPT_HEADER => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_AUTOREFERER => true,
            CURLOPT_TIMEOUT => $this->options['time_out'],
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_ENCODING => '',
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/72.0.3626.81 Safari/537.36',
        ]);
        $dom = new Dom;

        $findByUrl = function ($url) use ($res) {
            $id = (int) explode('#!', $url)[1];
            return $res[$id];
        };


        /**
         * on success
         */
        $multi_curl->success(function ($instance) use ($dom, $findByUrl) {
            //dd($instance);
            // Success! $instance->response
            echo 'Success!' . "\n";


            $item = $findByUrl($instance->url);

            $dom->loadHTML($instance->response);

            $el = $dom->find($item['selector']);

            $amount = $this->readPrice($el);


            if ($item['currency'] == 't')
                $amount = $amount * 10;

            echo $item['id'] . ': ' . $amount .  ' <a href="'.$item['url'].'" target="_blank">URL</a>' . "<br />";

            // Update price
            DB::table('api_prices')
                ->where('id', $item['id'])
                ->update([
                    'amount' => $amount,
                    'status' => (($amount == 0) ? 'u' : 'p'),
                    'updated_at' => Carbon::now(),
                    'attempts' => 0,
                    'last_updated_by' => 'BOT',
                ]);
        });


        /**
         * on error
         */
        $multi_curl->error(function ($instance) use ($findByUrl) {
            // Error! $instance->url, $instance->errorCode, $instance->errorMessage
            $item = $findByUrl($instance->url);

            echo 'Error!' . "\n";
            echo $item['id'] . "<br />";

            Log::info('Crawler Error! on price id: ' . $item['id'] . ', url: ' . $instance->url);
            Log::info($instance->errorCode);

        });


        /**
         * on complete
         */
        $multi_curl->complete(function ($instance) use ($findByUrl) {
            // Complete!
            $item = $findByUrl($instance->url);

            // Set processing off
            DB::table('api_prices')
                ->where('id', $item['id'])
                ->update(['processing' => 0]);
        });


        foreach ($res as $id => $item) {
            $multi_curl->addGet($item['url'] . '#!' . $item['id']);
        }


        $multi_curl->start();
    }

    /**
     * @param bool $zeroprices
     * @return array
     * @deprecated
     */
    public function run_old($zeroprices = false)
    {
        // Init vars
        $s = microtime(true);
        $result = [
            'time' => 0,
            'log' => [],
        ];
        $time1 = Carbon::now();
        $time2 = Carbon::now();
        if (!$this->id && !$this->user_id)
            $time1->subMinutes($this->bot_period);
        else
            $time1->subMinutes($this->prices_period);


        //echo $time1;exit;
        // Create list of prices
        $id = $this->id;
        $user_id = $this->user_id;
        //$prefix = config('database.connections.mysql.prefix');


        $prices = new Collection();
        if ($this->bot_status == 1) {
            $prices = $this->getWaitingPrices($time1, $time2, $zeroprices);
        }


        // Surf prices urls
        $res = [];
        foreach ($prices as $i => $price) {
            $url = parse_url($price->bot_url);
            $url = trim($price->user->seller->website, '/') . (isset($url['path']) ? $url['path'] : '') .
                (isset($url['query']) ? '?' . $url['query'] : '');

            $res[$price->id] = [
                'url' => $url,
                'selector' => $price->user->bot->selector,
                'currency' => $price->user->bot->currency
            ];
        }

        $resources = [];
        foreach ($res as $i => $item) {
            $resources[$i] = ['CURLOPT_URL' => $item['url'],];
        }

        $resources = $this->multiCurl($resources);

        // find prices values
        $dom = new Dom;

        $pricevalues = [];
        $log = [];

        foreach ($resources as $id => $item) {
            if (!$item['Result']['error']) {
                $dom->loadHTML($item['Result']['return']);

                $el = $dom->find($res[$id]['selector']);

                $pricevalues[$id] = $this->readPrice($el);

                if ($res[$id]['currency'] == 't')
                    $pricevalues[$id] = $pricevalues[$id] * 10;

                $log[$id] = true;
            } else {
                $log[$id] = false;
            }
        }

        unset($resources);

        // update prices
        foreach ($pricevalues as $id => $amount) {
            $f = $prices->search(function ($item, $key) use ($id) {
                return $item->id === $id;
            });
            if ($f >= 0) {
                // Update price

                DB::table('api_prices')
                    ->where('id', $prices[$f]->id)
                    ->update([
                        'amount' => $amount,
                        'status' => $amount == 0 ? 'u' : 'p',
                        'updated_at' => Carbon::now(),
                        'processing' => 0
                    ]);
            }
        }


        // Set processing to zero for unsuccessfull prices
        $pids = [];
        foreach ($log as $id => $val) {
            if ($val === false) {
                $pids[] = $id;
            }
        }
        DB::table('api_prices')
            ->whereIn('id', $pids)
            ->update(['processing' => 0]);


        // Return result
        $e = microtime(true);
        $result['time'] = $e - $s;
        $result['log'] = $log;
        return $result;
    }

    /**
     * @param $data
     * @return bool|int|string
     */
    public function test($data)
    {
        $resources = [
            ['CURLOPT_URL' => $data['url'],]
        ];

        $resources = $this->multiCurl($resources);

        $dom = new Dom;

        if (!$resources[0]['Result']['error']) {
            $str = $resources[0]['Result']['return'];

            $dom->loadHTML($str);

            $el = $dom->find($data['selector']);

            $result = $this->readPrice($el);
        } else {
            $result = $resources[0]['Result']['error'];
        }

        return $result;
    }


    public function newTest($data)
    {
        $resources = [
            ['CURLOPT_URL' => $data['url'],]
        ];

        $resources = $this->multiCurl($resources);

        $dom = new Dom;

        if (!$resources[0]['Result']['error']) {
            $str = $resources[0]['Result']['return'];
            $dom->loadHTML($str);
            $els = $dom->find($data['selector']);

            return $this->readContents($els);
        } else {
            return $resources[0]['Result']['error'];
        }
    }


    /**
     * @param $els
     * @param bool $utf8
     * @return array
     */
    public function readContents($els,bool $utf8 = true): array
    {
        if ($els instanceof \DOMElement) {
            $els = [$els];
        }

        $result = [];
        foreach ($els as $i => $el) {
            if ($utf8 === true) {
                $result[] = preg_replace('/\s+/', ' ', utf8_decode(trim($el->childNodes[0]->textContent)));
            } else {
                $result[] = preg_replace('/\s+/', ' ', trim($el->childNodes[0]->textContent));
            }
        }

        return $result;
    }


    /**
     * @param $el
     * @return string
     */
    protected function readText($el): string
    {
        if (!($el instanceof \DOMElement)) {
            if ($el->count() > 0) {
                $el = $el[0];
            } else
                return '';
        }

        return trim($el->textContent);
    }


    /**
     * @param $el
     * @param string $src
     * @return string
     */
    protected function readImage($el,string $src = 'src'): string
    {
        if (!($el instanceof \DOMElement)) {
            if ($el->count() > 0) {
                $el = $el[0];
            } else
                return '';
        }

        return $el->getAttribute($src);;
    }


    /**
     * @param $el
     * @return int
     */
    protected function readPrice($el): int
    {
        if (!($el instanceof \DOMElement)) {
            if ($el->count() > 0) {
                $el = $el[0];
            } else
                return 0;
        }

        switch ($el->tagName) {
            case 'meta':
                foreach ($el->attributes as $i => $attribute) {
                    if ($attribute->name === 'content') {
                        $result = utf8_decode($attribute->textContent);
                        break;
                    }
                }

                break;
            case 'input':
                $temp = $el->getAttribute('value');
                $temp = json_decode($temp);

                if ($temp && isset($temp[0])) {
                    $result = $temp[0]->CalculatedPrice;
                } else
                    $result = 0;

                break;
            default:
                $result = utf8_decode($el->textContent);
                if (Helper::convert2Number($result) === 0) {
                    $result = $el->textContent;
                }
        }

        return Helper::convert2Number($result);
    }


    /**
     * @param $res
     * @return void
     */
    public function setRes($res): void
    {
        $this->res = $res;
    }

    /**
     * @param $resources
     * @return array|mixed
     *
     * public function run()
     * {
     * $resources = [];
     * foreach ($this->res as $i => $res) {
     * $resources[$i] = [
     * 'CURLOPT_URL' => $res['url'],
     * ];
     * }
     *
     * $resources = $this->multiCurl($resources);
     *
     * return $resources;
     * }
     *
     * /**
     * @return mixed
     * @deprecated
     */
    public function multiCurl_old($resources)
    {
        //dd($resources);
        $handles = [];

        $options = [
            CURLOPT_HEADER => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_AUTOREFERER => true,
            CURLOPT_TIMEOUT => $this->options['time_out'],
            //CURLOPT_MAXREDIRS => 5,
            //CURLOPT_HTTPPROXYTUNNEL => true,
            CURLOPT_ENCODING => '',
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/72.0.3626.81 Safari/537.36',
        ];

        // add curl options to each handle
        $ch = [];
        foreach ($resources as $k => $row) {
            $ch[$k] = curl_init();

            foreach ($row as $key => $value) {
                $options[constant($key)] = $value;
            }

            $opt = curl_setopt_array($ch[$k], $options);


            $handles[$k] = $ch[$k];
        }

        $mh = curl_multi_init();

        // add handles
        foreach ($handles as $k => $handle) {
            $err = curl_multi_add_handle($mh, $handle);
        }

        $running_handles = null;

        do {
            curl_multi_exec($mh, $running_handles);
            curl_multi_select($mh);
        } while ($running_handles > 0);

        foreach ($resources as $k => $row) {
            $resources[$k]['Result']['error'] = curl_error($handles[$k]);
            if (!empty($resources[$k]['error']))
                $resources[$k]['Result']['return'] = '';
            else
                $resources[$k]['Result']['return'] = curl_multi_getcontent($handles[$k]);  // get results

            // close current handler
            curl_multi_remove_handle($mh, $handles[$k]);
        }
        curl_multi_close($mh);

        $this->connections = $resources;

        return $resources;
    }


    /**
     * @param $resources
     * @return array
     */
    public function multiCurl($resources): array
    {

        $mh = curl_multi_init();
        $conn = [];
        foreach ($resources as $id => $row) {
            $conn[$id] = curl_init($row['CURLOPT_URL']);
            curl_setopt($conn[$id], CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($conn[$id], CURLOPT_HEADER, 0);
            curl_setopt($conn[$id], CURLOPT_NOBODY, 0);
            curl_setopt($conn[$id], CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($conn[$id], CURLOPT_TIMEOUT, $this->options['time_out']);
            curl_setopt($conn[$id], CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/72.0.3626.81 Safari/537.36');
            curl_setopt($conn[$id], CURLOPT_AUTOREFERER, 1);
            curl_setopt($conn[$id], CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($conn[$id], CURLOPT_MAXREDIRS, 5);
            curl_multi_add_handle($mh, $conn[$id]);
        }

        $active = FALSE;
        do {
            $mrc = curl_multi_exec($mh, $active);
        } while ($mrc == CURLM_CALL_MULTI_PERFORM);
        while ($active && $mrc == CURLM_OK) {
            do {
                $mrc = curl_multi_exec($mh, $active);
            } while ($mrc == CURLM_CALL_MULTI_PERFORM);
        }
        foreach ($resources as $id => $row) {
            $resources[$id]['Result']['error'] = curl_error($conn[$id]);
            $resources[$id]['Result']['return'] = curl_multi_getcontent($conn[$id]);

            curl_multi_remove_handle($mh, $conn[$id]);
            curl_close($conn[$id]);
        }
        curl_multi_close($mh);

        $this->connections = $resources;

        return $resources;
    }

    /**
     * @param $time1
     * @param $time2
     * @param bool $zero
     * @return Collection
     */
    public function getWaitingPrices($time1, $time2,bool $zero = false): Collection
    {
        $max_connections = 400;
        $max_connections_per_seller = 10;
        $db_prefix = config('database.connections.mysql.prefix');


        /**
         * only active membership services with active and approved bot
         */
        $bots = Bot::select('api_bots.user_id', 'api_bots.period',
            DB::raw('(SELECT MIN(attempts) FROM ' . $db_prefix . 'api_prices WHERE ' .
                'status = \'p\' and amount > 0 AND processing = 0 and user_id = ' . $db_prefix . 'api_bots.user_id and ' .
                'bot_status = \'a\' and bot_url is not null and attempts < 10) AS attempts'))
            ->leftJoin('api_membership_services', 'api_membership_services.user_id', '=', 'api_bots.user_id')
            ->where('api_bots.status', 'a')
            ->whereNotNull('api_bots.selector')
            ->where('api_bots.active', 1)
            ->where('api_membership_services.active', 1)
            ->orderBy('attempts', 'asc')
            ->take($max_connections)
            ->get();

        $sellers_count = count($bots);

        $prices_per_seller = (int)($max_connections / $sellers_count);

        $prices_per_seller = $prices_per_seller > $max_connections_per_seller ? $max_connections_per_seller : $prices_per_seller;


        /*$html = '<style type="text/css">th{width:60px;}td{border:1px solid;text-align:center;}</style>' .
            '<table><tr><th>i</th><th>m (حداکثر)</th><th>n (پیشفرض)</th><th>e (موجود)</th><th>r (مانده از قبل)</th><th>c (تعداد)</th><th>user_id</th>' .
                '<th>time1</th><th>time2</th><th>period</th>'.
            '</tr>';*/

        $prices = new Collection();
        $n = $prices_per_seller;
        $m = $max_connections_per_seller;
        $r = 0;
        foreach ($bots as $i => $bot) {

            if ($r > 0) {
                $c = $r + $n;
                $r = 0;
            } else {
                $c = $n;
            }

            if ($c > $m) {
                $c = $m;
            }

            $temp = Price::where(function ($query) use ($zero) {
                if ($zero === true) {
                    $query
                        ->where('status', 'u')
                        ->where('amount', 0);
                } else {
                    $query
                        ->where('status', 'p')
                        ->where('amount', '>', 0);
                }
            })
                ->where('processing', 0)
                ->where('user_id', $bot->user_id)
                ->where('bot_status', 'a')
                ->whereNotNull('bot_url')
                ->where('updated_at', '<', $time1)
                ->where('attempts', '<', 20)
                ->whereRaw(
                    'TIME_TO_SEC(TIMEDIFF(\'' . $time2 . '\', ' . $db_prefix . 'api_prices.updated_at)) / 60 > ' .
                    $bot->period)
                ->take($c)
                ->orderBy('attempts', 'asc')
                ->get();

            //echo $temp;exit;
            $e = $temp->count();



            /*$html = $html .
                '<tr>' .
                    '<td>' . $i . '</td>' .
                    '<td>' . $m . '</td>' .
                    '<td>' . $n . '</td>' .
                    '<td>' . $e . '</td>' .
                    '<td>' . $r . '</td>' .
                    '<td>' . $c . '</td>' .
                    '<td>' . $bot->user_id . '</td>' .
                    '<td>' . $time1 . '</td>' .
                    '<td>' . $time2 . '</td>' .
                    '<td>' . $bot->period . '</td>' .
                '</tr>';*/

            $r = $r + ($c - $e);

            $prices = $prices->merge($temp);
        }

        $pids = array_map(function ($p) {
            return $p['id'];
        }, $prices->toArray());


        DB::table('api_prices')
            ->whereIn('id', $pids)
            ->update([
                'processing' => 1,
                'attempts' => DB::raw('attempts + 1')
            ]);


        return $prices;
    }

    /**
     * @return array|Collection
     */
    public function getWaitingProducts(): array|Collection
    {
        $max_connections = 200;
        $max_connections_per_seller = 10;
        $db_prefix = config('database.connections.mysql.prefix');


        /**
         * only active active bots that not crawled yet.
         */
        $bots = ProductBotReader::select('api_product_bot_readers.user_id',
            DB::raw('(SELECT MIN(attempts) FROM ' . $db_prefix . 'api_sellers_products WHERE ' .
                'status = \'created\' and processing = 0 and user_id = ' . $db_prefix .
                'api_product_bot_readers.user_id ' .
                'and attempts < 10) AS attempts'))
            ->where('api_product_bot_readers.active', 1)
            ->where('api_product_bot_readers.status', 'created')
            ->orderBy('attempts', 'asc')
            ->take($max_connections)
            ->get();



        $sellers_count = count($bots);
        if ($sellers_count === 0) {
            return [];
        }

        $per_seller = (int)($max_connections / $sellers_count);
        $per_seller = $per_seller > $max_connections_per_seller ? $max_connections_per_seller : $per_seller;


        $products = new Collection();
        $n = $per_seller;
        $m = $max_connections_per_seller;
        $r = 0;
        foreach ($bots as $i => $bot) {

            if ($r > 0) {
                $c = $r + $n;
                $r = 0;
            } else {
                $c = $n;
            }

            if ($c > $m) {
                $c = $m;
            }

            $temp = SellerProduct::where('processing', 0)
                ->where('user_id', $bot->user_id)
                ->where('attempts', '<', 20)
                ->where('status', 'created')
                ->take($c)
                ->orderBy('attempts', 'asc')
                ->get();


            $e = $temp->count();


            $r = $r + ($c - $e);

            $products = $products->merge($temp);
        }



        $pids = array_map(function ($p) {
            return $p['id'];
        }, $products->toArray());


        //dd($pids);
        //exit;

        DB::table('api_sellers_products')
            ->whereIn('id', $pids)
            ->update([
                'processing' => 1,
                'attempts' => DB::raw('attempts + 1')
            ]);


        return $products;
    }

    /**
     * @param MultiCurl $multi_curl
     */
    protected function setDeafultCurlOptions(MultiCurl &$multi_curl): void
    {
        $multi_curl->setOpts([
            //CURLOPT_COOKIEFILE => '',
            //CURLOPT_FRESH_CONNECT => true,
            //CURLOPT_COOKIESESSION => false,
            CURLOPT_SSL_VERIFYPEER  => false,
            CURLOPT_HEADER => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_AUTOREFERER => true,
            CURLOPT_TIMEOUT => $this->options['time_out'],
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_ENCODING => '',
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/72.0.3626.81 Safari/537.36',
        ]);
    }

    public function runPrice($data)
    {
        //return 'p';
        // load price
        $temps = [$data];


        // initial urls
        $res = [];
        foreach ($temps as $i => $temp) {
            $res[$data['id']] = $data;
        }



        // init MultiCurl and dom
        $dom = new Dom;
        $multi_curl = new MultiCurl();
        $this->setDeafultCurlOptions($multi_curl);
        $result = [];
        $errors = [];


        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on success
         * $instance->response
         */
        $multi_curl->success(function ($instance) use ($dom, $res, &$result) {


            $item = Crawler::findItemByUrl($res, $instance->url);

            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $instance->response);

            $el = $dom->find($item['selector']);

            $result[$item['url']]['price'] = $this->readPrice($el);
        });
        // -------------------------------------------------------------------------------------------------------------------------



        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on error
         * $instance->url, $instance->errorCode, $instance->errorMessage
         */
        $multi_curl->error(function ($instance) use ($res, &$errors) {

            $item = Crawler::findItemByUrl($res, $instance->url);



            $errors[$item['url']] = $instance->errorCode . ' - ' . $instance->errorMessage;
        });
        // -------------------------------------------------------------------------------------------------------------------------



        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on complete
         */
        $multi_curl->complete(function ($instance) use ($res) {

        });
        // -------------------------------------------------------------------------------------------------------------------------





        // Add urls
        foreach ($res as $id => $item) {
            $url = $item['url'];
            if ($id === 0) {
                $url = explode('#!', $url)[0];
            }
            $multi_curl->addGet($url . '#!' . $id);
        }



        // Start crawling
        $multi_curl->start();


        return [
            'return' => $result,
            'errors' => $errors,
        ];
    }

    /**
     * @param $data
     * @return array
     * @throws ErrorException
     */
    public function runProduct($data): array
    {
        // initial urls
        $res = [];
        foreach ([$data] as $i => $temp) {
            $res[$data['id']] = $data;
        }


        // init MultiCurl and dom
        $dom = new Dom;
        $multi_curl = new MultiCurl();
        $this->setDeafultCurlOptions($multi_curl);
        $result = [];
        $errors = [];



        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on success
         * $instance->response
         */
        $multi_curl->success(function ($instance) use ($dom, $res, &$result) {

            $item = Crawler::findItemByUrl($res, $instance->url);

            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $instance->response);

            $el = $dom->find($item['name_selector']);
            $result[$item['url']]['name'] = $this->readText($el);



            $el = $dom->find($item['title_selector']);
            $result[$item['url']]['title'] = $this->readText($el);

            $el = $dom->find($item['description_selector']);
            $result[$item['url']]['description'] = $this->readText($el);

            $els = $dom->find($item['images_selector']);
            $urlinfo = parse_url($item['url']);


            $result[$item['url']]['images'] = [];
            foreach ($els as $i => $image) {
                $im = $this->readImage($image, $item['images_attr']);
                $inf = parse_url($im);
                if (!isset($inf['scheme'])) {
                    $im = $urlinfo['scheme'] . '://' . $urlinfo['host'] . $inf['path'];
                }
                $result[$item['url']]['images'][] = $im;
            }



            $els_cfield_name = $dom->find($item['cfields_name_selector']);
            $els_cfield_value = $dom->find($item['cfields_value_selector']);

            $result[$item['url']]['cfields'] = [];
            foreach ($els_cfield_name as $i => $el_cfield_name) {
                $el_cfield_value = $els_cfield_value[$i];

                $temp = [
                    'name' => $this->readText($el_cfield_name),
                    'value' => $this->readText($el_cfield_value),
                ];

                $result[$item['url']]['cfields'][] = $temp;
            }

        });
        // -------------------------------------------------------------------------------------------------------------------------



        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on error
         * $instance->url, $instance->errorCode, $instance->errorMessage
         */
        $multi_curl->error(function ($instance) use ($res, &$errors) {
            $item = Crawler::findItemByUrl($res, $instance->url);
            $errors[$item['url']] = $instance->errorCode;
        });
        // -------------------------------------------------------------------------------------------------------------------------



        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on complete
         */
        $multi_curl->complete(function ($instance) use ($res) {

        });
        // -------------------------------------------------------------------------------------------------------------------------



        // Add urls
        foreach ($res as $id => $item) {
            $multi_curl->addGet($item['url'] . '#!' . $item['id']);
        }



        // Start crawling
        $multi_curl->start();


        return [
            'return' => $result,
            'errors' => $errors,
        ];
    }

    /**
     * multi curl sellers products addresses.
     *
     * @throws ErrorException
     */
    public function runProducts(): void
    {
        $products = $this->getWaitingProducts();

        //dd($products);

        // initial urls
        $res = [];
        foreach ($products as $i => $product) {
            $url = parse_url($product->url);
            $url = trim($product->user->seller->website, '/') . (isset($url['path']) ? $url['path'] : '') .
                (isset($url['query']) ? '?' . $url['query'] : '');

            $res[$product->id] = [
                'id' => $product->id,
                'url' => $url,
                'name_selector' => $product->user->productBotReader->name_selector
            ];
        }

        //dd($res);

        // init MultiCurl and dom
        $dom = new Dom;
        $multi_curl = new MultiCurl();
        $this->setDeafultCurlOptions($multi_curl);



        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on success
         * $instance->response
         */
        $multi_curl->success(function ($instance) use ($dom, $res) {
            echo 'Success!' . "<br />";

            $item = Crawler::findItemByUrl($res, $instance->url);

            echo $item['id'] . "<br />";

            $dom->loadHTML('<?xml encoding="utf-8" ?>' . $instance->response);


            $el = $dom->find($item['name_selector']);
            $name = $this->readText($el);
            $data = [
                'name' => $name,
                'status' => 'readed',
                'attempts' => 0,
            ];

            // Update seller product
            DB::table('api_sellers_products')->where('id', $item['id'])->update($data);
        });
        // -------------------------------------------------------------------------------------------------------------------------



        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on error
         * $instance->url, $instance->errorCode, $instance->errorMessage
         */
        $multi_curl->error(function ($instance) use ($res) {
            $item = Crawler::findItemByUrl($res, $instance->url);

            // Set processing off
            DB::table('api_sellers_products')
                ->where('id', $item['id'])
                ->update(['processing' => 0]);
        });
        // -------------------------------------------------------------------------------------------------------------------------



        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on complete
         */
        $multi_curl->complete(function ($instance) use ($res) {
            $item = Crawler::findItemByUrl($res, $instance->url);

            // Set processing off
            DB::table('api_sellers_products')
                ->where('id', $item['id'])
                ->update(['processing' => 0]);
        });
        // -------------------------------------------------------------------------------------------------------------------------

        // Add urls
        foreach ($res as $id => $item) {
            $multi_curl->addGet($item['url'] . '#!' . $item['id']);
        }

        // Start crawling
        $multi_curl->start();
    }

    /**
     * @param array $res
     * @param String $url
     * @return mixed
     */
    public static function findItemByUrl(Array $res, String $url): mixed
    {
        $id = (int) explode('#!', $url)[1];
        return $res[$id];
    }

}
