<?php

namespace App\Console\Commands;

use App\Models\Enamad;
use Carbon\Carbon;
use Curl\Curl;
use DOMDocument;
use DOMXPath;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Morilog\Jalali\CalendarUtils;

/**
 * Class EnamadCheck
 * @package App\Console\Commands
 */
class EnamadCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-enamad:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks enamad status of active sellers';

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
     * @return void
     */
    public function handle()
    {
        $enamads = Enamad::with('seller')
            ->whereHas('seller', function ($query) {
                $query
                    ->whereNotNull('website')->where('website','<>','')
                    ->whereHas('user.activeMembershipService');
            })
            ->orderBy('updated_at','asc')
            ->take(2)
            ->get();

        $ids = [];
        foreach ($enamads as $e) {
            $ids[] = $e->id;
            echo $e->id . ', ';
            $domain = parse_url($e->seller->website);
            if (isset($domain['host'])) {
                $domain = $domain['host'];
                $data = $this->read($e->enamad, ['referrer' => $domain]);
                if (count($data)){
                    $e->update($data);
                    $e->updated_at = Carbon::now();
                    $e->save();
                }
            }
        }

        $headers = ['id', 'domain', 'status', 'expdate', 'created_at', 'updated_at'];
        $rows = Enamad::select($headers)
            ->whereIn('id', $ids)
            ->get();

        $this->table($headers, $rows);
    }

    /**
     * @param $url
     * @param $method
     * @param $options
     * @return null
     */
    protected function customRequest($url, $method, $options)
    {
        try {
            $curl = new Curl();

            $curl->setUserAgent($options['headers']['User-Agent']);
            $curl->setReferrer($options['headers']['referer']);

            $curl->setOpts([
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_HEADER => false,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_AUTOREFERER => true,
                CURLOPT_TIMEOUT => 50,
                CURLOPT_MAXREDIRS => 5,
                CURLOPT_ENCODING => '',
                CURLOPT_SSLVERSION => 7, // 1, 4, 5, 6, 7
            ]);

            $curl->$method($url);
            return $curl->response;
        }catch (\Exception $e){
            Log::error('EnamadCheck: '.$options['headers']['referer']);
            return "";
        }
    }

    /**
     * @param $url
     * @param array $options
     * @return array
     */
    protected function read($url, array $options = []): array
    {
        $enamadData = ['extra' => []];
        $status = 'd';
        // API END
        $domString = $this->customRequest($url, 'GET', [
            'verify' => false,
            'referer' => true,
            'stream' => true,
            'headers' => [
                'referer' => $options['referrer'],
                //'User-Agent' => "Googlebot/2.1 (https://www.googlebot.com/bot.html)",
                'User-Agent' => "Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/72.0.3626.81 Safari/537.36",
            ]
        ]);
//        $libxml_previous_state = libxml_use_internal_errors(true);
        if (!$domString){
            return [];
        }
        libxml_use_internal_errors(true);
        $content = mb_convert_encoding($domString, 'HTML-ENTITIES', 'UTF-8');
        $content = utf8_decode($content);
        $dom = new DOMDocument();
        $dom->loadHTML($content,LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
        $dom = new DomXPath($dom);
        // CURL
        // Section 1 & 2
        $mainuls = $dom->query('//div[@class="mainul"]');
        if ($mainuls->length) {
            $rows = $dom->query('.//div[@class="row"]', $mainuls[0]);
            if ($rows->length) {
                foreach ($rows as $row) {
                    $divs = $dom->query('.//div', $row);
                    if ($divs->length) {
                        $key = strip_tags($divs[0]->nodeValue);

                        $value = strip_tags($divs[1]->nodeValue);
                        $value = rtrim($value, '&nbsp;');
                        $value = str_replace('&nbsp;', ' ', $value);
                        $value = preg_replace('/\s\s+/', ' ', $value);
                        $value = trim($value);

                        if (strpos($key, 'صاحب امتیاز') > -1) {
                            $key = 'owner';
                            $enamadData[$key] = $value;
                        } elseif (strpos($key, 'تاریخ اعطا') > -1) {
                            $key = 'approvedate';
                            $keyAlt = 'approvedate_gregorian';

                            $gregorian = explode('/', $value);
                            if (count($gregorian) != 3) {
                                $gregorian = explode('-', $value);
                            }
                            $gregorian = CalendarUtils::toGregorian($gregorian[0], $gregorian[1], intval($gregorian[2]));
                            $gregorian = implode('-', $gregorian);

                            $enamadData[$key] = $value;
                            $enamadData[$keyAlt] = $gregorian;
                        } elseif (strpos($key, 'تاریخ اعتبار') > -1) {
                            $key = 'expdate';
                            $keyAlt = 'expdate_gregorian';
                            $value = str_replace('معتبر تا تاریخ', '', $value);
                            $value = trim($value);

                            $gregorian = explode('/', $value);

                            if (count($gregorian) != 3) {
                                $gregorian = explode('-', $value);
                            }
                            if (count($gregorian) != 3) {
                                if (strpos($value, 'انقضا') > -1 || strpos($value, 'منقضی') > -1) {
                                    $status = 'e';
                                }
                            } else {
                                $gregorian = CalendarUtils::toGregorian($gregorian[0], $gregorian[1], intval($gregorian[2]));
                                $gregorian = implode('-', $gregorian);
                                $enamadData[$key] = $value;
                                $enamadData[$keyAlt] = $gregorian;
                                $status = Carbon::parse($gregorian)->isPast() ? 'e' : 'h';
                            }
                        } else {
                            $enamadData['extra'][] = $value;
                        }
                    }
                }
            }

            $rows = $dom->query('.//div[@class="row"]', $mainuls[1]);
            if ($rows->length) {
                foreach ($rows as $row) {
                    $divs = $dom->query('.//div', $row);
                    if ($divs->length) {
                        $key = strip_tags($divs[0]->nodeValue);

                        $value = strip_tags($divs[1]->nodeValue);
                        $value = rtrim($value, '&nbsp;');
                        $value = preg_replace('/\s\s+/', ' ', $value);
                        $value = trim($value);

                        if (strpos($key, 'آدرس') > -1) {
                            $key = 'address';
                            $enamadData[$key] = $value;
                        } elseif (strpos($key, 'تلفن') > -1) {
                            $key = 'telephone';
                            $enamadData[$key] = $value;
                        } elseif (strpos($key, 'پست الكترونیكی') > -1) {
                            $key = 'email';
                            $value = str_replace('[at]', '@', $value);
                            $enamadData[$key] = $value;
                        } elseif (strpos($key, 'ساعت پاسخگویی') > -1) {
                            $key = 'answer_time';
                            $enamadData[$key] = $value;
                        } else {
                            $enamadData['extra'][] = $value;
                        }
                    }

                }
            }
        }

        // More Extra
        $enamadData['more_extra'] = [];
        $enamadSiteElement = $dom->query('//section[contains(@class, "enamadSite-element")][5]');
        if ($enamadSiteElement->length) {
            $table = $dom->query('.//table', $enamadSiteElement[0]);
            if ($table->length) {
                $ths = $dom->query('.//thead/tr/th[@class="cls_th"]', $table[0]);
                $tbody_trs = $dom->query('.//tbody/tr', $table[0]);

                if ($ths->length && $tbody_trs->length) {
                    foreach ($tbody_trs as $tbody_tr) {
                        $tds = $dom->query('.//td[@class="cls_td"]', $tbody_tr);
                        if ($tds->length) {
                            for ($t = 0; $t < count($tds); $t++) {
                                $thsTInnertext = strip_tags($ths[$t + 1]->nodeValue);
                                $tdsTInnertext = strip_tags($tds[$t]->nodeValue);
                                $thsTInnertext = trim(preg_replace('/\s\s+/', ' ', $thsTInnertext));
                                $tdsTInnertext = trim(preg_replace('/\s\s+/', ' ', $tdsTInnertext));

                                $enamadData['more_extra'][$thsTInnertext] = $tdsTInnertext;
                                if (strpos($thsTInnertext, 'وضعیت') > -1) {
                                    if (strpos($tdsTInnertext, 'انقضا') > -1 || strpos($tdsTInnertext, 'منقضی') > -1) {
                                        $status = 'e';
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        // Map
        $enamadData['geo_point'] = '[]';
        $map = $dom->query('//div[@id="map"]');
        if ($map->length) {
            if (isset($map[1])) {
                $map_script = $map[1];
                preg_match("/(setView.+?)]/", $map_script->nodeValue, $map_script);
                if (isset($map_script[0])) {
                    $map_script = $map_script[0];
                    preg_match("/\[\d.+?\]/", $map_script, $map_script);
                    if (isset($map_script[0])) {
                        $enamadData['geo_point'] = $map_script[0];
                    }
                }
            }
        }

        return [
            'domain' => $options['referrer'],
            'enamad' => $url,
            'owner' => $enamadData['owner'] ?? '',
            'approvedate' => $enamadData['approvedate'] ?? '',
            'approvedate_gregorian' => $enamadData['approvedate_gregorian'] ?? '',
            'expdate' => $enamadData['expdate'] ?? '',
            'expdate_gregorian' => $enamadData['expdate_gregorian'] ?? '',
            'address' => $enamadData['address'] ?? '',
            'telephone' => $enamadData['telephone'] ?? '',
            'geo_point' => $enamadData['geo_point'] ?? '',
            'email' => $enamadData['email'] ?? '',
            'answer_time' => $enamadData['answer_time'] ?? '',
            'extra' => json_encode($enamadData['extra'] ?? '', JSON_UNESCAPED_UNICODE),
            'more_extra' => json_encode($enamadData['more_extra'] ??  '', JSON_UNESCAPED_UNICODE),
            'api_data' => [],
            'status' => $status,
        ];
    }

    /**
     * @param $date
     * @return string
     */
    protected function getGDate($date): string
    {
        $g = explode('/', $date);
        $g = CalendarUtils::toGregorian($g[0], $g[1], intval($g[2]));
        return implode('-', $g);
    }

}
