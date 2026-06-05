<?php

namespace App\Lib;

use Curl\Curl;
use Illuminate\Support\Facades\Config;

class PassargadPay
{
    public string $paymentUrl;
    public string $terminal;
    public string $siteUrl;
    public string $token;
    public Curl $curl;
    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->paymentUrl = Config::get('payment.base_url');
        $this->terminal = Config::get('payment.terminal');
        $this->siteUrl = env('APP_DEBUG') ? Config::get('payment.test_url') : Config::get('app.url');
        $this->curl = new Curl();
        $this->curl->setOpts([
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            //CURLOPT_SSL_CIPHER_LIST => 'DEFAULT:!DH',
        ]);
        $getTokenData = [
            'username' => Config::get('payment.username'),
            'password' => Config::get('payment.password'),
        ];

        $result = $this->curl->post($this->paymentUrl.'/token/getToken',json_encode($getTokenData));
        $this->curl->setHeader('Authorization','Bearer '.$result->token);
    }

    public function getPaymentUrl($getData)
    {
        $data = [
            ...$getData,
            "amount" => $getData['amount'] * 10,
            "callbackApi" => $this->siteUrl.$getData['callbackApi'],
            "serviceCode" => 8,
            "serviceType" => "PURCHASE",
            "terminalNumber" => $this->terminal,
        ];
        return $this->curl->post($this->paymentUrl.'/api/payment/purchase', json_encode($data));
    }

    public function checkPaymentConfirm($getData)
    {
        // ["invoice" => $invoice->id,"urlId" => $invoice->payment_url_id]
        return $this->curl->post(
            $this->paymentUrl.'/api/payment/confirm-transactions',
            json_encode([
                "invoice" => (string) $getData['invoice'],
                "urlId" => (string) $getData['urlId']
            ])
        );
    }
    public function checkPaymentInquiry($getData)
    {
        // ["invoice" => $invoice->id,"urlId" => $invoice->payment_url_id]
        return $this->curl->post(
            $this->paymentUrl.'/api/payment/payment-inquiry',
            json_encode([
                "invoiceId" => (string) $getData['invoice'],
            ])
        );
    }
}