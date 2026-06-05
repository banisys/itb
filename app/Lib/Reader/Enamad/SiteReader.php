<?php

namespace App\Lib\Reader\Enamad;

use App\Lib\Reader\Reader;
use Carbon\Carbon;
use Morilog\Jalali\CalendarUtils;

class SiteReader extends Reader
{
    protected array $enamadData = ['extra' => []];
    protected array $enamadJson = [];
    protected string $status = 'd';

    public function read(): array
    {
        // API
        $this->enamadJson = file_get_contents('https://trustseal.enamad.ir/Home/GetData?domain=' . $this->curlOptions['referrer']);

        // CURL
        // Section 1 & 2
        $mainuls = $this->domxpath->query('//div[@class="mainul"]');
        if ($mainuls->length) {
            $rows = $this->domxpath->query('.//div[@class="row"]', $mainuls[0]);
            if ($rows->length) {
                foreach ($rows as $row) {
                    $divs = $this->domxpath->query('.//div', $row);
                    if ($divs->length) {
                        $key = strip_tags($divs[0]->nodeValue);

                        $value = strip_tags($divs[1]->nodeValue);
                        $value = rtrim($value, '&nbsp;');
                        $value = str_replace('&nbsp;', ' ', $value);
                        $value = preg_replace('/\s\s+/', ' ', $value);
                        $value = trim($value);

                        if (strpos($key, 'صاحب امتیاز') > -1) {
                            $key = 'owner';
                            $this->enamadData[$key] = $value;
                        } elseif (strpos($key, 'تاریخ اعطا') > -1) {
                            $key = 'approvedate';
                            $keyAlt = 'approvedate_gregorian';

                            $gregorian = explode('/', $value);
                            if (count($gregorian) != 3) {
                                $gregorian = explode('-', $value);
                            }
                            $gregorian = CalendarUtils::toGregorian($gregorian[0], $gregorian[1], $gregorian[2]);
                            $gregorian = implode('-', $gregorian);

                            $this->enamadData[$key] = $value;
                            $this->enamadData[$keyAlt] = $gregorian;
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
                                    $this->status = 'e';
                                }
                            } else {
                                $gregorian = CalendarUtils::toGregorian($gregorian[0], $gregorian[1], $gregorian[2]);
                                $gregorian = implode('-', $gregorian);
                                $this->enamadData[$key] = $value;
                                $this->enamadData[$keyAlt] = $gregorian;
                                $this->status = Carbon::parse($gregorian)->isPast() ? 'e' : 'h';
                            }
                        } else {
                            $this->enamadData['extra'][] = $value;
                        }
                    }
                }
            }

            $rows = $this->domxpath->query('.//div[@class="row"]', $mainuls[1]);
            if ($rows->length) {
                foreach($rows as $row) {
                    $divs = $this->domxpath->query('.//div', $row);
                    if ($divs->length) {
                        $key = strip_tags($divs[0]->nodeValue);

                        $value = strip_tags($divs[1]->nodeValue);
                        $value = rtrim($value, '&nbsp;');
                        $value = preg_replace('/\s\s+/', ' ', $value);
                        $value = trim($value);

                        if (strpos($key, 'آدرس') > -1) {
                            $key = 'address';
                            $this->enamadData[$key] = $value;
                        } elseif (strpos($key, 'تلفن') > -1) {
                            $key = 'telephone';
                            $this->enamadData[$key] = $value;
                        } elseif (strpos($key, 'پست الكترونیكی') > -1) {
                            $key = 'email';
                            $value = str_replace('[at]', '@', $value);
                            $this->enamadData[$key] = $value;
                        } elseif (strpos($key, 'ساعت پاسخگویی') > -1) {
                            $key = 'answer_time';
                            $this->enamadData[$key] = $value;
                        } else {
                            $this->enamadData['extra'][] = $value;
                        }
                    }

                }
            }
        }

        // More Extra
        $this->enamadData['more_extra'] = [];
        $enamadSiteElement = $this->domxpath->query('//section[contains(@class, "enamadSite-element")][5]');
        if ($enamadSiteElement->length) {
            $table = $this->domxpath->query('.//table', $enamadSiteElement[0]);
            if ($table->length) {
                $ths = $this->domxpath->query('.//thead/tr/th[@class="cls_th"]', $table[0]);
                $tbody_trs = $this->domxpath->query('.//tbody/tr', $table[0]);

                if ($ths->length && $tbody_trs->length) {
                    foreach ($tbody_trs as $tbody_tr) {
                        $tds = $this->domxpath->query('.//td[@class="cls_td"]', $tbody_tr);
                        if ($tds->length) {
                            for ($t = 0; $t < count($tds); $t++) {
                                $thsTInnertext = strip_tags($ths[$t+1]->nodeValue);
                                $tdsTInnertext = strip_tags($tds[$t]->nodeValue);
                                $thsTInnertext = trim(preg_replace('/\s\s+/', ' ', $thsTInnertext));
                                $tdsTInnertext = trim(preg_replace('/\s\s+/', ' ', $tdsTInnertext));

                                $this->enamadData['more_extra'][$thsTInnertext] = $tdsTInnertext;
                                if (strpos($thsTInnertext, 'وضعیت') > -1) {
                                    if (strpos($tdsTInnertext, 'انقضا') > -1 || strpos($tdsTInnertext, 'منقضی') > -1) {
                                        $this->status = 'e';
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        // Map
        $this->enamadData['geo_point'] = '[]';
        $map = $this->domxpath->query('//div[@id="map"]');
        if ($map->length) {
            if (isset($map[1])) {
                $map_script = $map[1];
                preg_match("/(setView.+?)]/", $map_script->nodeValue, $map_script);
                if (isset($map_script[0])) {
                    $map_script = $map_script[0];
                    preg_match("/\[\d.+?\]/", $map_script, $map_script);
                    if (isset($map_script[0])) {
                        $this->enamadData['geo_point'] = $map_script[0];
                    }
                }
            }
        }

        return [
            'domain' => $this->curlOptions['referrer'],
            'enamad' => $this->url,
            'owner' => $this->enamadData['owner'] ?? '',
            'approvedate' => $this->enamadData['approvedate'] ?? '',
            'approvedate_gregorian' => $this->enamadData['approvedate_gregorian'] ?? '',
            'expdate' => $this->enamadData['expdate'] ?? '',
            'expdate_gregorian' => $this->enamadData['expdate_gregorian'] ?? '',
            'address' => $this->enamadData['address'] ?? '',
            'telephone' => $this->enamadData['telephone'] ?? '',
            'geo_point' => $this->enamadData['geo_point'] ?? '',
            'email' => $this->enamadData['email'] ?? '',
            'answer_time' => $this->enamadData['answer_time'] ?? '',
            'extra' => json_encode($this->enamadData['extra'] ?? '', JSON_UNESCAPED_UNICODE),
            'more_extra' => json_encode($this->enamadData['more_extra'] ?? '', JSON_UNESCAPED_UNICODE),
            'api_data' => $this->enamadJson,
            'status' => $this->status,
        ];
    }
}
