<?php

namespace App\Lib;

use App\Models\SbBot;
use App\Models\SbCategory;
use App\Models\SbProduct;
use App\Models\SbRejectCause;
use App\Models\SbToken;
use Carbon\Carbon;
use Curl\MultiCurl;
use ErrorException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

/**
 * Class CrawlerSbBot
 * @package App\Lib
 */
class CrawlerSbBot extends CrawlerBase
{

    private string $path = 'temp/sb-products/';

    /**
     * test with curl
     * curl -X GET --ftp-pasv --max-time 2000 --header '' -k -i 'https://www.behiranpc.com?rest_route=/itb-products-exporter/v1/get-products&page=1&posts_per_page=1&itb_token=c1fbbdec2e0202a2caaba4bdb8a57d54&full_data=1'
     * parameters:
     * rest_route=/itb-products-exporter/v1/get-products
     * posts_per_page=500
     * itb_token=c1fbbdec2e0202a2caaba4bdb8a57d54
     * full_data=1
     * itb_update=1
     * itb_display_errors=1
     * itb_log=1
     * id=15585
     * itb_json_options=1
     * itb_display_buffer=1
     */

    /**
     * FARJAM Notes start
     *
     * =================================================================================================================
     * get_last_error=1
     * یه ارور معمولیه که وسط صفحه میاد! یه اروریه که تولید شده ولی نشون نداده! مثل json_decode() که بعد اینکه ارور میده باید با استفاده از get_last_error و یا json_last_error() اون ارور رو بگیرم!  حالا وقتی itb_display_erors مساوی با 1 باشه get_last_error دیگه کاری نمیکنه و ارور رو میده بیرون!
     *
     * itb_extra_data=1
     * موارد
     * php_version
     * plugin_version
     * wordpress_version
     * woocommerce_version
     * rest_url
     * رو برمیگردونه!
     *
     *
     * itb_utf8_ignore=1
     * بعضی وقتا دیتای جیسون ارور داره! که با این میشه utf8ش کرد و اگه نفهمه چیه، علامت سوالش میکنه! یعنی خوبیش اینه که بالاخره یه چیزی برمیگردونه!
     *
     *
     * itb_json_options=1,2,4,8,256,2097152,4194304
     * اینها کانستنت‌ها و آپشنهای جیسون هستن! که موقعی که دیتای جیسون ارور داره، این باعث میشه اون نوع از دیتا رو escape کنه! یا مسلن ارور رو نشون بده! مقادیر بدین شرح است:
     * 1, // JSON_HEX_TAG
     * 2, // JSON_HEX_AMP
     * 4, // JSON_HEX_APOS
     * 8, // JSON_HEX_QUOT
     * 256, // JSON_UNESCAPED_UNICODE
     * 2097152, // JSON_INVALID_UTF8_SUBSTITUTE | PHP 7.2
     * 4194304, // JSON_THROW_ON_ERROR | PHP 7.3
     *
     * FARJAM Notes end
     */

    /**
     * @throws ErrorException
     */
    public function crawlSite($log = false)
    {
        // Initialize urls
        foreach ($this->list as $i => $sbBot) {
            //if ($sbBot->state === 'c') {
            //$site = 'http://127.0.0.1/projects/wordpress';
            //$itb_token = '1';
            //$site = $sbBot->user->seller->website;
            //$url = $site . '/wp-json/itb-products-exporter/v1/get-products';
            //$url = $site . '/wp-json/itb-products-exporter/v1/get-products?page=' . ($sbBot->crawl_current_page + 1) .
            //'&posts_per_page=' . $sbBot->crawl_per_page . '&itb_token=' . $itb_token . '&full_data=true';
            $this->res[$sbBot->id] = [
                'id' => $sbBot->id,
                //'url' => $sbBot->user->seller->website . '/wp-json/itb-products-exporter/v1/get-products',
                //rest_route=/itb-products-exporter/v1/get-products
                'url' => $sbBot->user->seller->website . '/?rest_route=/itb-products-exporter/v1/get-products',
                'currency' => $sbBot->user->bot->currency,
                'page' => $sbBot->crawl_current_page + 1,
                'posts_per_page' => $sbBot->crawl_per_page,
                'itb_token' => SbToken::make(), // '239c31107169f8645cb29d61316404e0'
                'full_data' => '1', // or? 1 todo
                'itb_json_options' => $sbBot->json_options ? 1 : 0,
                'itb_display_buffer' => $sbBot->display_buffer ? 1 : 0,
            ];
            // }
        }

        $multi_curl = $this->multi_curl;
        $res = $this->res;
        /**
         * on success
         * $instance->response
         */
        $multi_curl->success(function ($instance) use ($res, $log) {
            $ret = $this->findItemByCustomID($instance->customID);

            $sbBot = $ret['item'];
            $resitem = $ret['resitem'];

            $response = $instance->response;

            $now = Carbon::now();
            $sbBot->crawl_last_date = $now->format('Y-m-d H:i:s');
            $sbBot->timestamps = false;
            $sbBot->processing = false;
            $sbBot->crawl_last_status = '';
            $sbBot->crawl_last_message = '';

            if (is_string($response)) {
                $bom = pack('H*', 'EFBBBF');
                $response = preg_replace("/^$bom/", '', $response);
                $response = json_decode($response);
            }

            if ($response) {
                if (isset($response->products)) {
                    try {
                        $sbBot->plugin_version = $response->version;
                        $sbBot->crawl_current_page++;
                        if ($response->total) {
                            $sbBot->total = $response->total;
                        }

                        if ($sbBot->total && $sbBot->crawl_current_page * $sbBot->crawl_per_page >= $sbBot->total) {
                            $sbBot->state = 'r';
                            $sbBot->crawl_current_page = 0;
                        }
                    } catch (\Exception $e) {
                        $sbBot->crawl_last_status = $e->getCode();
                        $sbBot->crawl_last_message = $e->getMessage();
                        $this->log($sbBot, $resitem, 'success');
                    }

                    foreach ($response->products as $i => $product) {
                        try {
                            // make products
                            $this->mekeSbProduct($sbBot, $product);
                        } catch (\Exception $e) {
                            $sbBot->crawl_last_status = 'custom-1';
                            $sbBot->crawl_last_message = $e->getMessage() .
                                ', line: ' . $e->getLine() .
                                ', file: ' . $e->getFile();
                            $this->log($sbBot, $resitem, 'success');
                        }
                    }
                } else {
                    $sbBot->crawl_last_status = 'custom-2';
                    $sbBot->crawl_last_message = 'no-products';
                    $this->log($sbBot, $resitem, 'success');
                    if ($log) {
                        dd($instance);
                    }
                }
            } else {
                $this->log($sbBot, $resitem, 'success');
            }

            // Save bot
            $sbBot->save();
        });


        /**
         * on error
         * $instance->url, $instance->errorCode, $instance->errorMessage
         */
        $multi_curl->error(function ($instance) use ($res, $log) {

            $ret = $this->findItemByCustomID($instance->customID);

            $sbBot = $ret['item'];
            $resitem = $ret['resitem'];

            $sbBot->timestamps = false;
            $sbBot->processing = false;
            $sbBot->crawl_last_status = $instance->errorCode;
            $sbBot->crawl_last_message = $instance->errorMessage;

            //dump($instance);

            $this->log($sbBot, $resitem, 'error');

            if ($log) {
                dd($instance);
            }
        });


        /**
         * on complete
         */
        $multi_curl->complete(function ($instance) use ($res) {
            //
        });


        // Add urls
        foreach ($res as $id => $item) {
            $curl = $multi_curl->addGet($item['url'], [
                'page' => $item['page'],
                'posts_per_page' => $item['posts_per_page'],
                'itb_token' => $item['itb_token'],
                'full_data' => $item['full_data'],
                'itb_json_options' => $item['itb_json_options'],
                'itb_display_buffer' => $item['itb_display_buffer'],
                //'itb_update' => 1,
            ]);

            //$url = $site . '/wp-json/itb-products-exporter/v1/get-products?page=' . ($sbBot->crawl_current_page + 1) .
            //'&posts_per_page=' . $sbBot->crawl_per_page . '&itb_token=' . $itb_token . '&full_data=true';
            // https://www.behiranpc.com?rest_route=/itb-products-exporter/v1/get-products?page=3&posts_per_page=500&itb_token=6bb26df37b52a55c72121324388ed260&full_data=true
            $curl->customID = $item['id'];
        }

        /*if ($log) {
            echo 'endpoint: ' . $item['url'] . '?itb_token=' . $item['itb_token'] . '&page=' . $item['page'] . '&posts_per_page=' .
                $item['posts_per_page'] . '&full_data=' . $item['full_data'] . "\n";
        }*/

        // Start crawling
        $multi_curl->start();
    }

    /**
     * @throws ErrorException
     */
    public function downloadThumbnail($log = false)
    {
        $noImage = function ($sbProduct) {
            //$sbProduct->timestamps = false;

            //*$sbProduct->status = 'tr';
            //*$sbProduct->state = 'r';
            //*$sbProduct->processing = false;
            //*$sbProduct->save();

            $sbProduct->state = 's';
            $sbProduct->processing = false;
            $sbProduct->save();

            SbRejectCause::where('sb_product_id', $sbProduct->id)->delete();
            SbRejectCause::create([
                'text' => 'فاقد تصویر',
                'type' => 't',
                'sb_product_id' => $sbProduct->id,
            ]);
        };
        $this->list = SbProduct::select(['id', 'user_id', 'thumbnail', 'state', 'status'])
            ->whereIn('id', $this->list)
            ->get();


        // Initial urls
        $res = [];
        foreach ($this->list as $sbProduct) {
            if ($sbProduct->state === 't') {
                if ($sbProduct->thumbnail) {
                    $pathinfo = pathinfo($sbProduct->thumbnail);
                    if (isset($pathinfo['extension'])) {
                        $res[$sbProduct->id] = [
                            'id' => $sbProduct->id,
                            'url' => $sbProduct->thumbnail,
                            'filename' => Str::random(40) . '.' . $pathinfo['extension'],
                            'user_id' => $sbProduct->user_id,
                        ];
                    }
                } else {
                    $noImage($sbProduct);
                }
            }
        }

        // Fix not found images
        $this->multi_curl->setOpts([
            CURLOPT_MAXREDIRS => 0,
            CURLOPT_TIMEOUT => 10,
        ]);

        $multi_curl = $this->multi_curl;
        $this->res = $res;

        /**
         * on success
         * $instance->response
         */
        $multi_curl->success(function ($instance) use ($res, $log) {

        });


        /**
         * on error
         * $instance->url, $instance->errorCode, $instance->errorMessage
         */
        $multi_curl->error(function ($instance) use ($res, $log, $noImage) {

        });


        /**
         * on complete
         */
        $multi_curl->complete(function ($instance) use ($res) {

        });


        // Add urls Str::random(40)
        foreach ($res as $id => $item) {
            $path = $this->path . $item['user_id'];

            if (!Storage::disk('public')->exists($path)) {
                Storage::disk('public')->makeDirectory($path);
            }

            $filename = storage_path('app/public/' . $path . '/' . $item['filename']);
            $curl = $multi_curl->addDownload($item['url'], $filename);
            $curl->customID = $item['id'];

        }

        // Start crawling
        $multi_curl->start();


        // secure file after download complete
        ini_set('memory_limit', '2048M');
        foreach ($res as $id => $item) {
            $path = $this->path . $item['user_id'];

            $filename = storage_path('app/public/' . $path . '/' . $item['filename']);

            $ret = $this->findItemByCustomID($id);
            $sbProduct = $ret['item'];
            $resitem = $ret['resitem'];
            if ($sbProduct) {
                try {
                    if (file_exists($filename)) {
                        $im = Image::make($filename);
                        $im->resize(49, 45);
                        $im->save($filename);

                        $sbProduct->thumbnail_filename = $resitem['filename'];
                    }

                    // update sbProduct
                    $sbProduct->state = 's';
                    $sbProduct->processing = false;
                    $sbProduct->save();
                } catch (\Exception $e) {
                    Log::error('CrawlerSbBot->downloadThumbnail: ' . 'sbProductId: ' . $sbProduct->id);
                    // $sbProduct->processing = false;
                    // $sbProduct->state = 'r';
                    // $sbProduct->product_id = null;
                    // $sbProduct->status = 'tr';
                    // $sbProduct->save();\
                    //<==
                    $sbProduct->state = 's';
                    $sbProduct->processing = false;
                    $sbProduct->save();
                    //<==
                    SbRejectCause::create([
                        'text' => 'سایز تصویر',
                        'type' => 't',
                        'sb_product_id' => $sbProduct->id,
                    ]);
                }
//                try {
//                    if (file_exists($filename)) {
//                        $im = Image::make($filename);
//                        $im->resize(49, 45);
//                        $im->save($filename);
//
//                        $sbProduct->thumbnail_filename = $resitem['filename'];
//                    }
//
//                    // update sbProduct
//                    $sbProduct->state = 's';
//                    $sbProduct->processing = false;
//                    $sbProduct->save();
//                }
//                catch (\Exception $e) {
//
//                    Log::error('CrawlerSbBot->downloadThumbnail: ' . 'sbProductId: ' . $sbProduct->id);
//
//                    // update sbProduct
//                    $sbProduct->processing = false;
//                    $sbProduct->state = 'r';
//                    $sbProduct->product_id = null;
//                    $sbProduct->status = 'tr';
//                    $sbProduct->save();
//                    SbRejectCause::create([
//                        'text' => 'سایز تصویر',
//                        'type' => 't',
//                        'sb_product_id' => $sbProduct->id,
//                    ]);
//                }
            } else {
                $sbProduct = SbProduct::find($resitem['id']);
                Log::error('CrawlerSbBot->downloadThumbnail: ' . 'sbProductId: ' . $sbProduct->id);
                $sbProduct->processing = false;
                $sbProduct->state = 'r';
                $sbProduct->product_id = null;
                $sbProduct->status = 'tr';
                SbRejectCause::create([
                    'text' => 'نقص اطلاعات',
                    'type' => 't',
                    'sb_product_id' => $sbProduct->id,
                ]);
                $sbProduct->save();
            }
        }
    }

    /**
     * @throws ErrorException
     */
    public function downloadImages(): bool
    {
        return true;

        // Init curl options
        $this->initCurl();

        // Initial urls
        foreach ($this->list as $i => $sbProduct) {
            if ($sbProduct->state === 'j' && $sbProduct->thumbnail && $sbProduct->images) {
                $images = [];
                $images[] = $sbProduct->thumbnail;
                foreach ($sbProduct->images as $image) {
                    $images[] = $image;
                }

                foreach ($images as $j => $image) {
                    $pathinfo = pathinfo($image);
                    if (isset($pathinfo['extension'])) {
                        $this->res[$sbProduct->id] = [
                            'id' => $sbProduct->id . '-' . $j,
                            'url' => $sbProduct->thumbnail,
                            'filename' => Str::random(40) . '.' . $pathinfo['extension'],
                        ];
                    }
                }
            } else {
                $sbProduct->timestamps = false;
                $sbProduct->status = 'p';
                $sbProduct->state = 'r';
                $sbProduct->processing = false;
                $sbProduct->save();
            }
        }

        $multi_curl = $this->multi_curl;
        $res = $this->res;


        /**
         * on success
         * $instance->response
         */
        $multi_curl->success(function ($instance) use ($res) {
            $ret = $this->findItemByCustomID($instance->customID);


            $sbProduct = $ret['item'];
            $resitem = $ret['resitem'];


            // update sbProduct
            $sbProduct->timestamps = false;
            $sbProduct->processing = false;
            $sbProduct->thumbnail_filename = $resitem['filename'];
            $sbProduct->save();
        });


        /**
         * on error
         * $instance->url, $instance->errorCode, $instance->errorMessage
         */
        $multi_curl->error(function ($instance) use ($res) {
            $ret = $this->findItemByCustomID($instance->customID);

            $sbProduct = $ret['item'];


            $sbProduct->timestamps = false;
            $sbProduct->processing = false;
            $sbProduct->save();


            Log::error('CrawlerSbBot:downloadImages->error sbProductId: ' . $sbProduct->id . ', code: ' . $instance->errorCode .
                ', message: ' . $instance->errorMessage);
        });


        /**
         * on complete
         */
        $multi_curl->complete(function ($instance) use ($res) {

        });


        // Add urls Str::random(40)
        foreach ($res as $id => $item) {
            $path = $this->path . $id;
            if (!Storage::disk('public')->exists($path)) {
                Storage::disk('public')->makeDirectory($path);
            }
            $filename = storage_path('app/public/' . $path . '/' . $item['filename']);
            $curl = $multi_curl->addDownload($item['url'], $filename);
            $curl->customID = $item['id'];
        }


        // Start crawling
        $multi_curl->start();


        // secure file after download complete
        foreach ($res as $id => $item) {
            $path = $this->path . $id;
            $filename = storage_path('app/public/' . $path . '/' . $item['filename']);
            try {
                $im = Image::make($path);
                $im->resize($im->width(), $im->height());
                $im->save($path);
            } catch (\Exception $e) {
                Log::error('CrawlerSbBot:downloadImages:secure sbProductId: ' . $id . ', code: ' . $e->getCode() .
                    ', message: ' . $e->getMessage());
            }
        }
    }

    /**
     * @param SbBot $sbBot
     * @param $product
     * @return mixed
     */
    private function mekeSbProduct(SbBot $sbBot, $product): mixed
    {
        $product->categories = $product->categories ?? [];

        $sbProduct = $sbBot->user
            ->sbProducts()
            ->where('external_product_id', $product->id)
            ->first();


        $regular_price = $sale_price = 0;

        if ($sbBot->user->bot->currency === 'r' && is_numeric($product->regular_price) && is_numeric($product->sale_price)) {
            $regular_price = (int)($product->regular_price / 10);
            $sale_price = (int)($product->sale_price / 10);
            $sale_price = $sale_price ? $sale_price : $regular_price;
        }

        $correctArrayEncoding = function ($arr) {
            $arr = urldecode(json_encode($arr));
            return json_decode($arr, true);
        };
        $now = Carbon::now();
        if (!$sbProduct) {
            $data = [
                'user_id' => $sbBot->user_id,
                'status' => 'p',
                'state' => 'r',
                'select' => 'u',
                'external_product_id' => $product->id,
                'title' => $product->title,
//                'short_description' => $product->short_description,
                'regular_price' => $regular_price,
                'sale_price' => $sale_price,
                'is_on_sale' => $product->is_on_sale,
                'is_in_stock' => $product->is_in_stock,
                'permalink' => $product->permalink,
                'categories' => json_encode($product->categories, true),
                'thumbnail' => $product->thumbnail,
                'images' => json_encode($product->images, true),
                'custom_fields' => json_encode($correctArrayEncoding($product->custom_fields)),
                'attributes' => json_encode($correctArrayEncoding($product->attributes)),
                'variations' => json_encode($correctArrayEncoding($product->variations)),
                'created_at' => $now->format('Y-m-d H:i:s'),
                'updated_at' => $now->format('Y-m-d H:i:s'),
                'crawl_last_date' => $now->format('Y-m-d H:i:s')
            ];
            DB::table('api_sb_products')->insert($data);
            $sbProduct = $sbBot->user
                ->sbProducts()
                ->where('external_product_id', $product->id)
                ->first();
        } else {
            $sbProduct->update([
                'title' => $product->title,
                //'short_description' => $product->short_description,
                'regular_price' => $regular_price,
                'sale_price' => $sale_price,
                'is_on_sale' => $product->is_on_sale,
                'is_in_stock' => $product->is_in_stock,
                'permalink' => $product->permalink,
                'categories' => $product->categories,
                'thumbnail' => $product->thumbnail,
                'images' => $product->images,
                'custom_fields' => $correctArrayEncoding($product->custom_fields),
                'attributes' => $correctArrayEncoding($product->attributes),
                'variations' => $correctArrayEncoding($product->variations),
                'crawl_last_date' => $now->format('Y-m-d H:i:s')
            ]);
        }
        $data = [];
        foreach ($product->categories as $category) {
            $sbCategory = $this->mekeSbCategory($sbBot, $category);

            $data[] = ['sb_category_id' => $sbCategory->id, 'sb_product_id' => $sbProduct->id];
        }

        //sync categories
        DB::table('api_sb_category_product')->where('sb_product_id', $sbProduct->id)->delete();
        DB::table('api_sb_category_product')->insert($data);

        return $sbProduct;
    }

    /**
     * @param SbBot $sbBot
     * @param $category
     * @return mixed
     */
    private function mekeSbCategory(SbBot $sbBot, $category): mixed
    {
        $sbCategory = $sbBot->user
            ->sbCategories()
            ->where('external_category_id', $category->id)
            ->first();


        if (!$sbCategory) {
            $sbCategory = SbCategory::create([
                'user_id' => $sbBot->user_id,
                'external_category_id' => $category->id,
                'name' => $category->name,
            ]);
        }


        return $sbCategory;
    }

    private function initCurl()
    {
        $this->multi_curl = new MultiCurl();

        $this->multi_curl->setOpts([
            //10018 => "PHP-Curl-Class/8.9.0 (+https://github.com/php-curl-class/php-curl-class) PHP/7.4.21 curl/7.61.1",
            // CURLOPT_USERAGENT
            CURLOPT_USERAGENT => "Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/72.0.3626.81 Safari/537.36",
            CURLOPT_TIMEOUT => 60,       # CURLOPT_TIMEOUT
            //CURL_IPRESOLVE_V6 => true,      # CURL_IPRESOLVE_V6
            CURLOPT_RETURNTRANSFER => true,  # CURLOPT_RETURNTRANSFER
            //10036 => "GET", # CURLOPT_CUSTOMREQUEST
            //80 => true,        # CURLOPT_HTTPGET
            //10023 => [],        #CURLOPT_HTTPHEADER
            //44 => false,        # CURLOPT_NOBODY,
            CURLOPT_SSL_VERIFYPEER => false,
            //CURLOPT_ENCODING => '',
        ]);
    }

    /**
     * @param $sbBot
     * @param $resitem
     * @param $part
     */
    private function log($sbBot, $resitem, $part)
    {
        $sbBot->save();
        Log::error('CrawlerSbBot:crawlSite:' . $part . ' sbBotId: ' .
            $sbBot->id .
            ', code: ' . $sbBot->crawl_last_status .
            ', message: ' . $sbBot->crawl_last_message .
            ', url:' . $resitem['url']);
    }
}
