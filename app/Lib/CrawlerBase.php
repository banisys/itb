<?php


namespace App\Lib;

use App\Helpers\Helper;
use Curl\MultiCurl;
use PHPHtmlParser\Dom;

class CrawlerBase
{

    protected $multi_curl;
    protected $dom;
    protected $list = [];
    protected $res = [];
    protected $testConfig = [];
    protected $price_id = null;

    public function __construct(Array $list = [], Array $testConfig = [])
    {
        $this->multi_curl = new MultiCurl();

        $this->multi_curl->setOpts([
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HEADER => false,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_AUTOREFERER => true,
            CURLOPT_TIMEOUT => 50,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_ENCODING => '',
            //CURLOPT_SSLVERSION => 7,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/72.0.3626.81 Safari/537.36',
            //CURLOPT_USERAGENT => 'Googlebot/2.1 (https://www.googlebot.com/bot.html)',
        ]);

        $this->dom = new Dom;
        $this->list = $list;
        $this->testConfig = $testConfig;
    }

    /**
     * @param $el
     * @return bool|int|string
     */
    protected function readText($el)
    {
        if (!($el instanceof \DOMElement)) {
            if ($el->count() > 0) {
                $el = $el[0];
            } else
                return '';
        }

        switch ($el->tagName) {
            default:
                $result = trim($el->textContent);
        }

        return $result;
    }

    /**
     * @param String $url
     * @return array
     */
    protected function findItemByCustomID($customID)
    {
        $resitem = null;
        $item = null;

        if (isset($this->res[$customID])) {
            $resitem = $this->res[$customID];
        }

        foreach($this->list as $temp) {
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
     * @param $el
     * @return int
     */
    protected function readPrice($el)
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

}
