<?php

namespace App\Lib;

use App\Helpers\Helper;
use App\Models\PythonBot;
use App\Models\PythonBotProduct;
use App\Models\PythonBotSelectorResult;
use App\Models\PythonBotSetting;
use App\Models\PythonBotSiteLink;
use App\Models\PythonCrawlerLog;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PythonCrawler
{
    public array $headers = ['Content-Type: application/json', 'accept: application/json'];
    public string $ssrUrl;
    public string $csrUrl;
    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->ssrUrl = Config::get('python-bot.host') . Config::get('python-bot.ssr_url');
        $this->csrUrl = Config::get('python-bot.host') . Config::get('python-bot.csr_url');
        $this->headers[] = "authorization: Bearer " . Config::get('python-bot.token');
    }

    private function getDomainAndProtocol($website)
    {
        $separateWebsite = explode('/', $website);
        if (str_contains($separateWebsite[0], 'http')) {
            $protocol = str_replace(':', '', $separateWebsite[0]);
            $domain = $separateWebsite[2];
        } else {
            $protocol = 'https';
            $domain = $separateWebsite[0][1] === '/' ? $separateWebsite[0] : '/' . $separateWebsite[1];
        }
        return ['protocol' => $protocol, 'domain' => str_replace('www.', '', $domain)];
    }

    /**
     * @param $siteLinkIds
     * @return void
     */
    public function setSiteLinksBySiteLinkPython($siteLinkIds): void
    {
        $siteLinks = PythonBotSiteLink::with([
            'pythonBot',
            'pythonBot.selectors' => function ($query) {
                $query
                    ->select(['id', 'bot_id', 'selector_type_id', 'check', 'status', 'attr', 'selector',
                    'json_data_key', 'xpath'])
                    //->where('check', 0)
                    ->where('status', 'a');
            },
            'pythonBot.selectors.selectorType' => function ($query) {
                $query->select('id', 'title', 'fa_title');
            }
        ])
            ->whereIn('id', $siteLinkIds)
            ->whereHas('pythonBot', function ($query) {
                $query
                    ->where('status', 'a')
                    ->where('active', 1);
            })
            ->whereHas('pythonBot.user.membershipService', function ($query) {
                $query->where('active', 1);
            })
            ->get();

        foreach ($siteLinks as $siteLink) {
            $siteLink->processing = true;
            $website = $siteLink->pythonBot->user->seller->website;
            $bot = $siteLink->pythonBot;
            if ($website) {
                $decodeWebsite = $this->getDomainAndProtocol($website);
                $ssr = $bot->is_ssr;
                $url = $ssr ? $this->ssrUrl : $this->csrUrl;
                try {
                    $protocol = $decodeWebsite['protocol'];
                    $domain = $decodeWebsite['domain'] . ($siteLink->link[0] === '/' ? $siteLink->link : '/' . $siteLink->link);
                    $data = [
                        'url' => $url,
                        'ssr' => $ssr,
                        'bot' => $bot,
                        'site_link_id' => $siteLink->id,
                        'domain' => $domain,
                        'protocol' => $protocol,
                        'selectors' => $bot->selectors,
                        'get_links' => true,
                        'own_link' => true
                    ];
                    $response = $this->getDataFromPython($data, true);

                    if ($response['status']) {
                        $siteLink->check = true;
                    } else {
                        $siteLink->attempts++;
                        PythonCrawlerLog::create([
                            'store' => $bot->user->seller->store_name,
                            'url' => $protocol . '://' . $domain,
                            'cause' => $domain . ": " . (is_array($response['message']) ? $response['message'][0] : $response['message'])
                        ]);
                        if (is_array($response['message']) && strpos('redirect', $response['message'][0])) {
                            $siteLink->redirect = true;
                        }
                    }
                } catch (Exception $exception) {
                    $bot->attempts++;
                    PythonCrawlerLog::create([
                        'store' => $bot->user->seller->store_name,
                        'url' => $website,
                        'cause' => $domain . ": " . $exception->getMessage()
                    ]);
                }
            } else {
                PythonCrawlerLog::create([
                    'store' => $bot->user->seller->store_name,
                    'url' => $website,
                    'cause' => "seller " . $bot->user->seller->id . ": seller has not website"
                ]);
            }
            $siteLink->processing = false;
            $siteLink->save();
        }
    }

    /**
     * @param $data
     * @return void
     */
    private function createSiteLink($data): void
    {
        $links = $data['links'];
        $botId = $data['bot_id'];
        $preProductUrl = $data['pre_product_url'];
        $checkStringsInLink = ['/', ''];
        foreach ($links as $link) {
            $checkLink = urldecode(trim(str_replace("'", "", $link)));
            if ($checkLink) {
                if (str_contains($checkLink, 'http')) {
                    $explodeLink = explode("/", $checkLink);
                    for ($i = 0; $i <= 2; $i++) {
                        unset($explodeLink[$i]);
                    }
                    $finalLink = '/' . implode("/", $explodeLink);
                } else {
                    $finalLink = $checkLink;
                }
                if (!in_array($finalLink, $checkStringsInLink)) {
                    $siteLink = PythonBotSiteLink::where('link', $finalLink)->where('bot_id', $botId)->first();

                    if (!$siteLink) {
                        $storeData = [
                            'status' => 'p',
                            'bot_id' => $botId,
                            'link' => $finalLink,
                            'is_product' => $preProductUrl && str_contains($finalLink, $preProductUrl)
                        ];
                        PythonBotSiteLink::create($storeData);
                    } else {
                        $siteLink->is_product = $preProductUrl && str_contains($finalLink, $preProductUrl);
                        $siteLink->save();
                    }
                }
            }
        }
    }
    /**
     * @param $botIds
     * @return void
     */
    public function setSiteLinksByPython($botIds): void
    {
        $bots = PythonBot::with([
            'user' => function ($query) {
                $query->select('id');
            },
            'user.seller' => function ($query) {
                $query->select('website', 'id', 'user_id', 'store_name');
            },
            'userAgent' => function ($query) {
                $query->select('title', 'value', 'status');
            },
            'selectors' => function ($query) {
                $query->select('id', 'bot_id', 'xpath', 'selector', 'status', 'selector_type_id', 'attr')
                    //->where('check', 0)
                    ->where('status', 'p');
            },
            'selectors.selectorType' => function ($query) {
                $query->select('id', 'fa_title', 'title', 'check_currency', 'is_int');
            }
        ])
            ->whereIn('id', $botIds)
            ->whereIn('check_bot_status', ['p', 'r'])
            ->get();
        foreach ($bots as $bot) {
            $website = $bot->user->seller->website;
            if (trim($website)) {
                $decodeWebsite = $this->getDomainAndProtocol($website);
                try {
                    $protocol = $decodeWebsite['protocol'];
                    $domain = $decodeWebsite['domain'];
                    $ssr = $bot->is_ssr;
                    $url = $ssr ? $this->ssrUrl : $this->csrUrl;
                    $data = [
                        'url' => $url,
                        'ssr' => $ssr,
                        'bot' => $bot,
                        'domain' => $domain,
                        'protocol' => $protocol,
                        'selectors' => $bot->selectors,
                        'get_links' => true,
                        'own_link' => true,
                        'site_link_id' => null
                    ];
                    $response = $this->getDataFromPython($data);
                    if ($response && $response['status']) {
                        $bot->check_bot_count++;
                        $bot->check_bot_status = 'c';
                        $bot->start_crawl_date_time = $response['start_date_time'] ?? null;
                        $bot->end_crawl_date_time = $response['end_date_time'] ?? null;

                        if (isset($response['result']['links'])) {
                            $this->createSiteLink([
                                'links' => $response['result']['links'],
                                'bot_id' => $bot->id,
                                'pre_product_url' => $bot->website_product_pre_path
                            ]);
                        }
                    } elseif ($response) {
                        $bot->attempts++;
                        PythonCrawlerLog::create([
                            'bot_id' => $bot->id,
                            'store' => $bot->user->seller->store_name,
                            'url' => $protocol . '://' . $domain,
                            'cause' => $domain . ": " . (is_array($response['message']) ? $response['message'][0] : $response['message'])
                        ]);
                    } else {
                        $bot->attempts++;
                        PythonCrawlerLog::create([
                            'bot_id' => $bot->id,
                            'store' => $bot->user->seller->store_name,
                            'url' => $protocol . '://' . $domain,
                            'cause' => $domain . ": domain has problem"
                        ]);
                    }

                    $bot->updated_at = Carbon::now();
                } catch (Exception $exception) {
                    $bot->attempts++;
                    PythonCrawlerLog::create([
                        'bot_id' => $bot->id,
                        'store' => $bot->user->seller->store_name,
                        'url' => $website,
                        'cause' => $website . ": " . $exception->getMessage()
                    ]);
                }
            } else {
                $bot->attempts++;
                PythonCrawlerLog::create([
                    'bot_id' => $bot->id,
                    'store' => $bot->user->seller->store_name,
                    'cause' => "store has not website"
                ]);
            }
            $bot->check_bot_status = 'c';
            $bot->processing = false;
            $bot->save();
        }
    }

    /**
     * @param array $data
     * @param bool $saveInResult
     * @return mixed
     */
    public function getDataFromPython(array $data, bool $saveInResult = false): mixed
    {
        $ssr = $data['ssr'];
        $url = $ssr ? $this->ssrUrl : $this->csrUrl;
        $bot = $data['bot'];
        $domain = $data['domain'];
        $protocol = $data['protocol'];
        $getSelectors = $data['selectors'];
        $getLinks = $data['get_links'] ?? false;
        $ownLink = $data['own_link'] ?? false;
        $siteLinkId = $data['site_link_id'];
        $selectors = [];

        foreach ($getSelectors as $selector) {
            $selectors[] = (object)[
                "name" => $selector['selectorType']['title'],
                "elem" => [
                    "xpath" => str_replace('"', "'", $selector['xpath']),
                    "selector" => $selector['selector']
                ],
                "attr" => $selector['attr'] ? $selector['attr'] : "",
                "json_keys" => $selector['json_data_key'] ? $selector['attr'] : ""
            ];
        }
        $args = [
            "selectors" => $selectors,
            "get_links" => $getLinks, // boolean
            "own_link" => $ownLink // boolean
        ];
        $userAgent = $bot->userAgent ? $bot->userAgent->value : "";
        // get excludes
        $defaultExcludes = ".js,.css,.woff,.woff2,.woff3,.woff4,.woff5,.ttf,tel:,mailto:,javascript:,#,None";
        $excludes = explode(',', PythonBotSetting::get('site_reader_filter_links', $defaultExcludes));
        $configs = [
            "excludes" => $excludes,
            "domain" => $domain,
            "protocol" => $protocol,
            "user_agent" => $userAgent,
            "headless" => true,
            "timeout" => $ssr ? 50 : 15
        ];

        $response = json_decode($this->curlRequest(
            'post',
            $url,
            json_encode(['configData' => $configs, 'req' => $args], true),
            $this->headers,
            $ssr ? 50 : 15
        ), true);

        if ($saveInResult && $response['status']) {
            if (isset($response['result']['links'])) {
                $linksData = [
                    'links' => $response['result']['links'],
                    'bot_id' => $bot->id,
                    'pre_product_url' => $bot->website_product_pre_path
                ];
                $this->createSiteLink($linksData);
            }
            if (isset($response['result']['has_elements'])) {
                $results = $response['result']['has_elements'];
                foreach ($results as $key => $result) {
                    $id = '';
                    $isInt = false;
                    $checkCurrency = false;
                    $priceDecimalChar = '';
                    foreach ($getSelectors as $getSelector) {
                        if ($key === $getSelector->selectorType->title) {
                            $id = $getSelector->id;
                            $isInt =  $getSelector->selectorType->is_int;
                            $checkCurrency =  $getSelector->selectorType->check_currency;
                            $priceDecimalChar = $bot->price_decimal_separator;
                            $getSelector->check = true;
                            $getSelector->save();
                        }
                    }
                    $pythonProduct = PythonBotProduct::where('site_link_id', $siteLinkId)->first();
                    if (!$pythonProduct) {
                        $pythonProductData = [
                            'site_link_id' => $siteLinkId,
                            'status' => 'p'
                        ];
                        $pythonProduct = PythonBotProduct::create($pythonProductData);
                    }

                    $selectorResult = PythonBotSelectorResult::where('selector_id', $id)
                        ->where('python_bot_product_id', $pythonProduct->id)
                        ->where('created_at', '<', Carbon::tomorrow()->format('Y-m-d H:i:s'))
                        ->where('created_at', '>=', Carbon::today()->format('Y-m-d H:i:s'))
                        ->first();


                    // check price decimal
                    if ($priceDecimalChar) {
                        $explodeResult = explode($priceDecimalChar, $result);
                        $result = $explodeResult[0];
                    }
                    // check get selector calue
                    if ($isInt) $result = filter_var(Helper::convertToLatinNumbers($result), FILTER_SANITIZE_NUMBER_INT);

                    //check currency
                    if ($checkCurrency && $pythonProduct->currency === 'r') $result = $result / 10;
                    if ($selectorResult) {
                        $selectorResult->value = $result;
                        $selectorResult->save();
                    } else {

                        PythonBotSelectorResult::where('selector_id', $id)
                            ->where('python_bot_product_id', $pythonProduct->id)
                            ->update(['status' => 'u']);
                        $data = [
                            'python_bot_product_id' => $pythonProduct->id,
                            'selector_id' => $id,
                            'value' => $result,
                            'status' => 'a'
                        ];
                        PythonBotSelectorResult::create($data);
                    }
                }
            }
        }

        return $response;
    }

    /**
     * @param string $method
     * @param $url
     * @param $data
     * @param $headers
     * @param int $timeout
     * @return bool|string
     */
    private function curlRequest(string $method, $url, $data, $headers, int $timeout = 10): bool|string
    {
        return Http::withToken(Config::get('python-bot.token'))
            ->withHeaders($headers)
            ->timeout($timeout)
            ->post($url, json_decode($data, true));
    }
}
