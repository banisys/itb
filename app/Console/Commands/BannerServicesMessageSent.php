<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Curl\Curl;
use App\Models\Setting;
use App\Models\BannerService;
use App\Models\Message;

/**
 * Class BannerServicesMessageSent
 * @package App\Console\Commands
 */
class BannerServicesMessageSent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-bannerservices:message-sent';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send message to whom their banner has been uploaded and approved';

    /**
     * @return void
     */
    public function handle(): void
    {
        try {
            $curl = new Curl();
            $apiKey = Setting::get('sms.apikey');

            $curl->setOpts([
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => 0,
                //CURLOPT_SSL_CIPHER_LIST => 'DEFAULT:!DH',
            ]);

            $banners = BannerService::with('user.seller')->where('message_sent', 0)->take(200)->get();
            $data = [
                'template' => 'ITBUploadedBanner',
                'type' => 'sms', // sms or call
            ];
            foreach($banners as $banner) {
                $data['receptor'] = $banner->user->mobile;
                $data['token'] = $banner->user->seller->store_name;

                $banner->message_sent = 1;
                $banner->save();

                $curl->post('https://api.kavenegar.com/v1/' . $apiKey . '/verify/lookup.json', $data);
                if($curl->getErrorCode() !== 0) {
                    throw new \Exception($curl->getErrorMessage());
                } elseif($curl->getCurlErrorCode() !== 0) {
                    throw new \Exception($curl->getCurlErrorMessage());
                } elseif($curl->getHttpStatusCode() !== 200) {
                    throw new \Exception($curl->getHttpErrorMessage());
                }

                $subject = 'بنر منتشر شد';
                $text = $banner->user->seller->store_name . ' عزیز، بنر شما با موفقیت در آی تی بازار منتشر شد.';
                Message::create([
                    'user_sender_id' => 3,
                    'user_receiver_id' => $banner->user->id,
                    'subject' => $subject,
                    'ip' => request()->ip(),
                    'text' => $text,
                    'sender_status' => 'r',
                    'receiver_status' => 'u',
                    'sender_group' => 'admin',
                    'receiver_group' => 'seller',
                ]);
            }
        } catch (\Exception $e) {
            Log::error($e->getMessage().' on: '.$e->getLine().' in: '.$e->getFile());
            dd('Server Error!');
        }
        dump('Done!');
    }

}
