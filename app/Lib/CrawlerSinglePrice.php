<?php

namespace App\Lib;

use App\Events\PriceEvent;
use App\Helpers\Helper;
use App\Models\Price;
use App\Models\PriceCrawlErrorLog;
use App\Models\SbBot;
use Curl\Curl;
use Curl\MultiCurl;
use DOMDocument;
use DOMXPath;
use ErrorException;
use Illuminate\Support\Facades\Log;
use PHPHtmlParser\Dom;
use PHPHtmlParser\Dom\Collection;
use PHPHtmlParser\Dom\HtmlNode;
use Symfony\Component\DomCrawler\Crawler;

/**
 * Class CrawlerSinglePrice
 * @package App\Lib
 */
class CrawlerSinglePrice
{
    public $errors = [];
    public $result = [];
    protected $dom;
    protected $list = [];
    protected $res = [];
    protected $multi_curl = '';
    protected $curl = '';
    protected ?object $sbbot;
    private string $crawler_price_url;

    public function __construct(array $list = [], object $sbbot = null)
    {
        $this->sbbot = $sbbot;
        $options = [
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HEADER => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_AUTOREFERER => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_TIMEOUT => 200,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_ENCODING => '',
//            CURLOPT_SSLVERSION => 7,
            //CURLOPT_SSL_VERIFYSTATUS => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/72.0.3626.81 Safari/537.36',
            //CURLOPT_USERAGENT => 'Googlebot/2.1 (https://www.googlebot.com/bot.html)',
        ];
        $this->token = config('crawler.token');
        if ($this->sbbot?->crawler_type == SbBot::CRAWLED_BY_PYTHON) {
            $options[CURLOPT_HTTPHEADER] = [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->token
            ];
        }
        $this->multi_curl = new MultiCurl();
        $this->multi_curl->setOpts($options);
        $this->curl = new Curl();
        $this->curl->setOpts($options);
        $this->dom = new Dom;
        $this->list = $list;
        $this->crawler_price_url = config('crawler.host') . config('crawler.price_uri');
    }

    /**
     * @param array|null $data
     * @param bool $flag
     * @return array|void|null
     */
    public function run(?array $data = [], bool $flag = false)
    {
        $this->list = Price::select(
            'id',
            'user_id',
            'amount',
            'bot_status',
            'status',
            'bot_url',
            'updated_at',
            'product_id',
            'attempts',
            'reject_bot_comment'
        )->whereIn('id', $this->list)->get();

        if ($data) {
            $temps = [$data];

            // initial urls
            foreach ($temps as $i => $temp) {
                $this->res[$data['id']] = $data;
            }
        } else {

            // initial urls
            foreach ($this->list as $i => $price) {
                $url_info = parse_url($price->bot_url);
                $path = $url_info['path'] ?? '';

                $site_info = parse_url(trim($price->user->seller->website));

                $url = $site_info['scheme'] . '://' . $site_info['host'] . $path .
                    (isset($url_info['query']) ? '?' . $url_info['query'] : '');

                $this->res[$price->id] = [
                    'id' => $price->id,
                    'url' => $url,
                    'selector' => $price->user->bot->selector,
                    'stock_selector' => $price->user->bot->stock_selector,
                    'clean_up' => $price->user->bot->clean_up,
                    'currency' => $price->user->bot->currency,
                    'selector_type' => $price->user->bot->selector_type,
                    'attr' => $price->user->bot->attr,
                    'stock_selector_type' => $price->user->bot->stock_selector_type,
                    'stock_attr' => $price->user->bot->stock_attr,
                    'fake_bot' => $price->user->bot->fake_bot,
                ];
            }
        }
        $res = $this->res;
        $item = array_shift($res);
        try {
            //Log::info($item);die();
            //$this->curl->setOpts([CURLOPT_USERAGENT => 'Googlebot/2.1 (https://www.googlebot.com/bot.html)']);
            $this->curl->get($item['url']);

            if ($this->curl->curlErrorCode === 35) {
                $this->multi_curl->setOpts([CURLOPT_SSLVERSION => 7]);
            }
            $this->curl->close();

            if (isset($item['fake_bot']) && $item['fake_bot']) {
                $this->multi_curl->setOpts([CURLOPT_USERAGENT => 'Googlebot/2.1 (https://www.googlebot.com/bot.html)']);
            }

            if ($flag) {
                return $this->getMultiPrices($flag);
            } else {
                $this->getMultiPrices($flag);
            }
        } catch (\Exception $e) {
            if ($item['id'] > 0) {
                $price = Price::find($item['id']);
                PriceCrawlErrorLog::create([
                    'price_id' => $price->id,
                    'error_code' => $this->curl->curlErrorCode,
                    'error_message' => $this->curl->curlErrorMessage
                ]);
                $price->attempts = $price->attempts + 1;
                $price->timestamps = false;
                $price->processing = false;
                $price->save();
            }
        }
    }

    /**
     * @param $html
     * @param $selector
     * @param $selector_type
     * @param $attr
     * @param $stock_selector
     * @param $stock_selector_type
     * @param $stock_attr
     * @param $clean_up
     * @param null $price_id
     * @return int
     */
    private function readValueBySelector(
        $html,
        $selector,
        $selector_type,
        $attr,
        $stock_selector,
        $stock_selector_type,
        $stock_attr,
        $clean_up,
        $price_id = null
    ): int
    {
        $dom = $this->dom;
        $amount = 0;
        $stock = true;

        if ($html) {
            try {
                if (is_string($html) && is_numeric(strpos($html, '<html'))) {
                    if ($selector_type == 's') {
                        libxml_use_internal_errors(true);
                        $crawler = new Crawler($html);
                        $temp_selectors = explode(' ', $selector);
                        $childNumber = 0;
                        if (count($temp_selectors) > 1) {
                            foreach ($temp_selectors as $selectorKey => $temp_selector) {
                                if (is_numeric($temp_selector)) {
                                    $childNumber = $temp_selector;
                                    unset($temp_selectors[$selectorKey]);
                                }
                            }
                            $selector = implode(' ', $temp_selectors);
                        }

                        $elements = $crawler->filter($selector);

                        foreach ($elements as $elementKey => $element) {
                            if ($elementKey == $childNumber) {
                                if ($element->nodeName === 'input') {
                                    foreach ($element->attributes as $at) {
                                        if ($at->nodeName === 'value') {
                                            $temp = json_decode(html_entity_decode($at->value));
                                            if ($temp && isset($temp[0])) {
                                                $amount = $temp[0]->CalculatedPrice;
                                            }
                                        }
                                    }
                                } else {
                                    $amount = Helper::convert2Number($element->nodeValue);
                                }
                            }
                        }
                    } else {
                        $dom = new DOMDocument();
                        libxml_use_internal_errors(true);
                        $dom->loadHTML(utf8_decode(
                            mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8')),
                            LIBXML_HTML_NOIMPLIED
                        );
                        $domXpath = new DOMXPath($dom);

                        if ($stock_selector) {
                            $a = explode('=', $stock_selector);
                            if ($stock_selector_type == 's') {
                                if (isset($a[1])) {
                                    if (strpbrk($a[1], '#')) {
                                        $id = str_replace('#', '', $a[1]);
                                        $nodes = $domXpath->query("//$a[0][@id='" . $id . "']");
                                    } elseif (strpbrk($a[1], '.')) {
                                        $class = str_replace('.', '', $a[1]);
                                        $nodes = $domXpath->query("//$a[0][@class='" . $class . "']");
                                    }
                                }
                                if (isset($nodes)) {
                                    foreach ($nodes as $node) {
                                        $stock = $node->nodeValue;
                                        break;
                                    }
                                }
                            } elseif ($stock_selector_type == 'm') {

                                $nodes = $dom->getElementsByTagName('meta');
                                if (isset($a[1])) {

                                    foreach ($nodes as $node) {
                                        if (
                                            $node->hasAttribute($a[0]) &&
                                            $node->getAttribute($a[0]) == str_replace('"', '', $a[1])
                                        ) {
                                            $stock = $node->getAttribute($attr);
                                        }
                                    }
                                }
                            } elseif ($stock_selector_type == 'a') {
                                $scripts = $dom->getElementsByTagName('script');
                                if (isset($a[1])) {
                                    foreach ($scripts as $script) {
                                        if ($script->hasAttribute('type') && $script->getAttribute('type') == 'application/ld+json') {
                                            $json_txt = preg_replace('@/\*.*?\*/@', '', $script->textContent);
                                            $json_txt = preg_replace("/\r|\n/", " ", trim($json_txt));
                                            $json = json_decode($json_txt, 1);
                                            $explodeSelectors = explode('=>', $stock_selector);
                                            $count = count($explodeSelectors);
                                            if ($count >= 2) {
                                                foreach ($json as $rowsKey => $rows) {
                                                    if ($rowsKey === $explodeSelectors[0]) {
                                                        if ($count == 2) {
                                                            if ($rows[$explodeSelectors[0]] === $explodeSelectors[1]) {
                                                                $stock = $rows[$stock_attr];
                                                            }
                                                        } else {
                                                            foreach ($rows as $rowKey => $row) {
                                                                if ($row[$explodeSelectors[1]] === $explodeSelectors[2]) {
                                                                    $stock = $row[$stock_attr];
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            } else {
                                $nodes = $domXpath->query($stock_selector);
                                foreach ($nodes as $node) {
                                    $stock = $node->nodeValue;
                                    break;
                                }
                            }
                        }

                        if ($selector_type == 'm') {
                            $nodes = $dom->getElementsByTagName('meta');
                            $a = explode('=', $selector);
                            if (isset($a[1])) {
                                foreach ($nodes as $node) {
                                    if (
                                        $node->hasAttribute($a[0]) &&
                                        $node->getAttribute($a[0]) == str_replace('"', '', $a[1])
                                    ) {
                                        $amount = $node->getAttribute($attr);
                                    }
                                }
                            }
                        } elseif ($selector_type == 'a') {
                            $scripts = $dom->getElementsByTagName('script');
                            $a = explode('=', $selector);
                            if (isset($a[1])) {
                                foreach ($scripts as $script) {
                                    if ($script->hasAttribute('type') && $script->getAttribute('type') == 'application/ld+json') {
                                        $json_txt = preg_replace('@/\*.*?\*/@', '', $script->textContent);
                                        $json_txt = preg_replace("/\r|\n/", " ", trim($json_txt));
                                        $json = json_decode($json_txt, 1);
                                        $explodeSelectors = explode('=>', $selector);
                                        $count = count($explodeSelectors);
                                        if ($count >= 2) {
                                            foreach ($json as $rowsKey => $rows) {
                                                if ($rowsKey === $explodeSelectors[0]) {
                                                    if ($count == 2) {
                                                        if ($rows[$explodeSelectors[0]] === $explodeSelectors[1]) {
                                                            $amount = $rows[$attr];
                                                        }
                                                    } else {
                                                        foreach ($rows as $rowKey => $row) {
                                                            if ($row[$explodeSelectors[1]] === $explodeSelectors[2]) {
                                                                $amount = $row[$attr];
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        } else {
                            $nodes = $domXpath->query($selector);
                            foreach ($nodes as $node) {
                                $amount = $node->nodeValue;
                                break;
                            }
                        }
                    }
                } else {
                    Log::error('CrawlerPrice:readValueBySelector' . ' bot_id: ' . $price_id ? $price_id : '' . 'bot_url is not valid');
                }
            } catch (\Exception $e) {
                Log::error('CrawlerPrice:readValueBySelector' . ' bot_id: ' . $price_id ? $price_id : '');
            }

            // some html codes has incorrect syntax. So we check itbazar tag matches
            /*if (!$amount) {
                $re = '/(?<=<span id="itbazar" style="display:none">)(.*)(?=<\/span>)/m';
                preg_match_all($re, $html, $matches);
                if (isset($matches[0]) && isset($matches[0][0]) && $matches[0][0]) {
                    $amount = $matches[0][0];
                }
            }*/

        } else {
            if ($price_id) {
                $price = Price::find($price_id);
                if ($price) {
                    $price->attempts = $price->attempts + 1;
                    $price->save();
                }
                Log::error('CrawlerPrice:readValueBySelector' . ' bot_id: ' . $price_id . ' html null');
            }
        }

        if (!$stock || 'outofstock' === $stock) {
            $amount = 0;
        }

        return Helper::convert2Number($amount);
    }

    /**
     * @param $customID
     * @return array
     */
    protected function findItemByCustomID($customID): array
    {
        $resitem = null;
        $item = null;

        if (isset($this->res[$customID])) {
            $resitem = $this->res[$customID];
        }
        foreach ($this->list as $temp) {
            if ($customID == $temp->id) {
                $item = $temp;
                break;
            }
        }

        return [
            'resitem' => $resitem,
            'item' => $item,
        ];
    }

    /**
     * @param $price
     * @param $amount
     */
    private function updatePrice($price, $amount)
    {
        $price->attempts = 0;
        $price->timestamps = true;
        $price->processing = false;
        $price->last_updated_by = 'BOT';
        $price->status = $amount <= 1000 ? 'u' : 'p';
        if (isset($price->last_update)) {
            unset($price->last_update);
        }

        $violation = $price->violations()->orderBy('num', 'desc')->first();
        if ($violation && in_array($violation->cause, ['fake', 'fake_down', 'fake_up']) && $violation->amount === $price->amount) {
            $price->status = 'u';
        } else {
            $price->amount = $amount;
        }

        $price->save();
    }

    /**
     * @param $flag
     * @return array
     * @throws ErrorException
     */
    private function getMultiPrices($flag)
    {
        $multi_curl = $this->multi_curl;
        $res = $this->res;
        // -------------------------------------------------------------------------------------------------------------------------
        /**
         * on success
         * $instance->response
         */
        $multi_curl->success(function ($instance) use ($res, $flag) {
            //Log::info('success---');
            $ret = $this->findItemByCustomID($instance->customID);

            $price = $ret['item'];
            $resitem = $ret['resitem'];
            if ($flag) {
                $clean_up = $resitem['clean_up'];
                try {
                    if ($this->sbbot?->crawler_type == SbBot::CRAWLED_BY_WORDPRESS) {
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
                    } else {
                        $this->result[$resitem['id']]['price'] = $instance->response?->result?->amount;
                    }
                    // update price
                    if ($price) {
                        $amount = (int)$this->result[$resitem['id']]['price'];
                        if ($resitem['currency'] == 'r') {
                            $amount = ($amount / 10);
                        }

                        $this->updatePrice($price, $amount);
                    }
                } catch (\Exception $e) {
                    Log::error('CrawlerPrice:readValueBySelector' . ' priceId: ' .
                        $resitem['id'] . ' DOM Error');
                    if ($price) {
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
                    $this->errors[$resitem['id']] = $e->getCode() . ": " . $e->getMessage();
                }

            } else {
                try {
                    if ($this->sbbot?->crawler_type == SbBot::CRAWLED_BY_WORDPRESS) {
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
                    } else {
                        $amount = $instance->response?->result?->amount;
                    }

                    if (@ $resitem['currency'] == 'r') {
                        $amount = (int)($amount / 10);
                    }

                    // update price
                    $this->updatePrice($price, $amount);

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
                    $price->processing = false;
                    $price->timestamps = false;
                    $price->save();
                }
            }

        });
        /**
         * on error
         * $instance->url, $instance->errorCode, $instance->errorMessage
         */
        $multi_curl->error(function ($instance) use ($res, $flag) {
            //Log::info($instance->errorMessage);
            $ret = $this->findItemByCustomID($instance->customID);
            $price = $ret['item'];
            $resitem = $ret['resitem'];
            if ($flag) {
                $this->errors[$resitem['id']] = $instance->errorCode . ' - ' . $instance->errorMessage;
            } else {
                Log::error('priceId: ' . $resitem['id'] . ' errorCode:' . $instance->errorMessage);
            }
            if ($price) {
                PriceCrawlErrorLog::create([
                    'price_id' => $price->id,
                    'error_code' => $instance->errorCode,
                    'error_message' => $instance->errorMessage
                ]);

                if ($instance->errorCode === 404) {
                    $price->status = 'u';
                    $price->amount = 0;
                    $price->timestamps = true;
                } else {
                    $price->timestamps = false;
                }
                $price->attempts = $price->attempts + 1;
                $price->processing = false;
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
        $multi_curl->complete(function ($instance) use ($res, $flag) {
            //Log::info('complete---');
            if (!$flag) {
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
            if ($this->sbbot?->crawler_type == SbBot::CRAWLED_BY_PYTHON) {
                $data = $this->getPriceSelectors($this->sbbot, $item['url']);
                $price_url = $this->crawler_price_url;
                $data = json_encode($data);
                $curl = $multi_curl->addPost($price_url, $data);
            } else {
                $curl = $multi_curl->addGet($item['url']);
            }
            $curl->customID = $item['id'];
        }
        // Start crawling
        $multi_curl->start();
        if ($flag) {
            return [
                'return' => $this->result,
                'errors' => $this->errors,
            ];
        }
    }

    public function getPriceSelectors($sb_bot, $url): array
    {
        $params = (object)json_decode(json_encode($sb_bot->params));
        $selector = $params?->price?->selector;
        $driver = $params?->price?->driver;
        $selector = [
            "element" => ["selector" => $selector?->element?->selector, "xpath" => $selector?->element?->xpath],
            "json_keys" => ["key" => $selector?->json_keys?->key, "type" => $selector?->json_keys?->type]
        ];
        $request_body = [
            "is_csr" => $driver?->is_csr,
            "url" => $url,
            "headless" => true,
            "user_agent" => $driver?->user_agent ?? "",
            "timeout" => $driver?->timeout ?? 200,
            "waited_xpath" => $driver?->waited_xpath ?? "",
            "window_width" => $driver?->window_width ?? "1920",
            "window_height" => $driver?->window_height ?? "800",
            "selector" => $selector
        ];
        return $request_body;
    }

}
