<?php

namespace App\Lib\Reader;

use Curl\Curl;
use DOMDocument;
use DOMXPath;

class Reader
{
    protected Curl $curl;
    protected $content;
    protected $domxpath;
    protected $dom;
    protected $json;
    protected $url;
    protected $curlOptions;

    public function __construct($url, $curlOptions = [])
    {
        $this->url = $url;
        $this->curlOptions = $curlOptions;

        $this->curl = new Curl();

        if (isset($curlOptions['referrer'])) {
            $this->curl->setReferrer($curlOptions['referrer']);
            unset($curlOptions['referrer']);
        }

        $curlOptions = $curlOptions + [
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_USERAGENT => "Googlebot/2.1 (https://www.googlebot.com/bot.html)",
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_HEADER => 0,
            CURLOPT_FOLLOWLOCATION => 1,
        ];

        $this->curl->setOpts($curlOptions);

        $this->curl->get($url);

        $this->readLoad();
    }

    /**
     * @return void
     */
    private function readLoad(): void
    {
        $this->content = mb_convert_encoding($this->curl->response, 'HTML-ENTITIES', 'UTF-8');
        $this->dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $this->content = utf8_decode($this->content);
        $this->dom->loadHTML($this->content, LIBXML_HTML_NOIMPLIED);
        $this->domxpath = new DOMXPath($this->dom);
    }

}
