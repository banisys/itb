<?php

namespace App\Lib\Reader\Gsmarena;

use App\Lib\Reader\BaseAttributeReader;
use DOMNodeList;

class AttributeReader extends BaseAttributeReader
{
    public function read()
    {
        $specsList = $this->domxpath->query("//*[@id='specs-list']")->item(0);
        $tables = $this->domxpath->query('.//table', $specsList);
        foreach ($tables as $table) {
            $th = $this->domxpath->query('.//th[1]', $table);
            $trs = $this->domxpath->query('.//tr', $table);
            foreach ($trs as $tr) {
                $firstTd = $this->domxpath->query('.//td[1]', $tr);
                $firstTd = $firstTd[0];
                if ($firstTd && !$firstTd instanceof DOMNodeList) {
                    $firstTd = $firstTd->nodeValue;
                    $firstTd = preg_replace('/\s+/', ' ', $firstTd);
                    $ttl = in_array($firstTd, ['"&nbsp;"', "nbsp;", "&nbsp;", "&nbsp", "nbsp", " "]) ? "empty" : $firstTd;
                    if ($ttl != 'empty') {
                        $previousTtl = $ttl;
                    } else {
                        $ttl = $previousTtl;
                    }
                    $ttl = trim($ttl);

                    $search = array(".", ",", "&", "-", " ");
                    $replace = array("", "", "", "_", "_");
                    $ttl = strtolower(str_ireplace($search, $replace, $ttl));
                    $ttl = preg_replace('/\s\s+/', ' ', $ttl);
                    $nfo = $this->domxpath->query('.//td[2]', $tr);
                    $nfo = $nfo[0]->nodeValue;
                    $nfo = str_ireplace(['&nbsp;', '&nbsp', 'nbsp'], ' ', $nfo);
                    $nfo = preg_replace('/\s\s+/', ' ', $nfo);
                    $nfo = str_ireplace(['<br>', '<br />', '<br/>'], ' |', $nfo);
                    $nfoTrimmed = trim(strip_tags($nfo));
                    $nudeTtl = trim(strip_tags($ttl));
                    $nudeTh = trim(strtolower($th[0]->nodeValue));
                    $nudeTh = str_ireplace($search, $replace, $nudeTh);
                    $result[$nudeTh][$nudeTtl] = isset($result[$nudeTh][$nudeTtl]) ? $result[$nudeTh][$nudeTtl] . ' | ' . $nfoTrimmed : $nfoTrimmed;
                }
            }
        }
        $search = array("},{", "[", "]", '","nbsp;":"', 'nbsp;');
        $replace = array(",", "", "", " ", "");
        $this->json = str_ireplace($search, $replace, json_encode($result));
        $this->json = json_decode($this->json, true);
        $target = __CLASS__;
        $target = str_replace('App\\Lib\\Reader\\', '', $target);
        $target = str_replace('\\AttributeReader', '', $target);
        $target = strtolower($target);
        $this->update($target);
    }
}
