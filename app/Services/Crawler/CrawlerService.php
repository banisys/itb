<?php

namespace App\Services\Crawler;

use App\Exceptions\Admin\ReportException;
use App\Models\SbBot;
use App\Models\SbBot as CrawlerBot;
use App\Models\Crawler\CrawlerCategory;
use App\Models\SbCategory;
use App\Models\SbProduct;
use App\Models\SbProduct as CrawlerProduct;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

use function Laravel\Prompts\info;

class CrawlerService
{
    public string $host;
    public string $token;
    public string $category_url;
    public string $scrap_categories_products_url;
    public string $get_crawled_products_by_categories_url;

    public int $waited_min_for_crawl;
    public string $get_crawled_products_bot_url;
    public string $price_url;
    public string $scrapydo_categories_products_uri;

    public function __construct()
    {
        $this->host = config('crawler.host');
        $this->token = config('crawler.token');
        $this->waited_min_for_crawl = config('crawler.waited_min_for_crawl');
        $this->category_url = $this->host . config('crawler.category_uri');
        $this->scrap_categories_products_url = $this->host . config('crawler.scrap_categories_products_uri');
        $this->scrapydo_categories_products_uri = $this->host . config('crawler.scrapydo_categories_products_uri');
        $this->get_crawled_products_by_categories_url = $this->host . config('crawler.get_crawled_products_by_categories_uri');
        $this->get_crawled_products_bot_url = $this->host . config('crawler.get_crawled_products_bot_uri');
        $this->price_url = $this->host . config('crawler.price_uri');
        $this->product_url = $this->host . config('crawler.product_uri');
    }

    public function send($url, $token, array $data, string $method = 'post')
    {
        try {
            $response = Http::withHeaders([
                'accept' => 'application/json',
                'Content-Type' => 'application/json'
            ])->withToken($token)
                ->timeout(2000)
                ->$method(
                    $url,
                    $data
                );
            if ($response->successful()) {
                return $response->json();
            } else {
                $errors = $response->body();
                throw new \Exception(@$errors, $response->status());
            }
        } catch (\Throwable $exception) {
            $logArray = ['file' => $exception->getFile(), 'line' => $exception->getLine(), 'message' => $exception->getMessage(),];
            Log::channel('report')->error($logArray);
            throw new ReportException(
                'crawler_send_error',
                $exception
            );
        }
    }

    public function getCategories(CrawlerBot $bot)
    {
        //        if (!$bot->is_crawlable)
        //            throw new \Exception(__('crawler.is_not_crawlable'));
        $url = $this->category_url;
        $token = $this->token;
        $requestBody = $this->getCategoryCrawlerRequestBody($bot);
        return $this->send($url, $token, $requestBody);
    }

    public function storeCategories(CrawlerBot $bot, $cleanup)
    {
        $result = $this->getCategories($bot);
        DB::beginTransaction();
        try {
            $data = [];
            foreach ($result['result']['urls'] as $item) {
                $link = $item['link'];
                $link = $this->extractCategoryPath($link, $bot->domain, $cleanup);
                $title = $item['title'];
                $data[] = [
                    'bot_id' => $bot->id,
                    'title' => $title,
                    'link' => $link,
                ];
            }
            CrawlerCategory::upsert($data, ['link'], ['title',]);
        } catch (\Throwable $exception) {
            DB::rollBack();
            $this->saveCrawlMsgException($exception, $bot, 'storeCategoriesException');
            throw new ReportException(
                'storeCategories',
                $exception
            );
        }
        DB::commit();
        return response()->json(['message' => __('crawler.categories_successfully_crawled_and_stored')]);
    }

    /**
     * @param mixed $url
     * @return mixed
     */
    public function cleanLink(string $url): string
    {
        $url = preg_replace("/https?:\/\/[^\/]+(\/.*)/", '$1', $url);
        $url = str_replace(' ', '', $url);
        $url = preg_replace("/\?.*$/", '', $url);
        $url = $url[0] !== '/' ? '/' . $url : $url;
        $url = substr($url, -1) === '/' ? rtrim($url, '/') : $url;
        return $url;
    }

    public function getCategoryCrawlerRequestBody(CrawlerBot $bot)
    {
        $params = (object)json_decode(json_encode($bot->params));
        $selector = $params?->category?->selector;
        $driver = $params?->category?->driver;
        return [
            "is_csr" => $driver?->is_csr,
            "url" => $bot->domain,
            "headless" => true,
            "user_agent" => $driver?->user_agent ?? "",
            "timeout" => $driver?->timeout ?? 200,
            "selector" => $selector?->selector ?? "",
            "waited_xpath" => $driver?->waited_xpath ?? "",
            "window_width" => $driver?->window_width ?? "1920",
            "window_height" => $driver?->window_height ?? "800",
            "script" => $driver?->script ?? "",
        ];
    }

    public function sendProductsCrawlRequest(CrawlerBot $bot)
    {
        try {
            //            if (!$bot->is_crawlable)
            //                throw new \Exception(__('crawler.is_not_crawlable'));
            $url = $this->scrap_categories_products_url;
            $token = $this->token;
            $data = $this->getScrapCategoriesProductsRequestBody($bot);
            $result = $this->send($url, $token, $data);
            $request_id = @$result['request_id'];
            if ($request_id) {
                $bot->requests()->attach([$request_id]);
            }
            return $result;
        } catch (\Throwable $exception) {
            throw new ReportException(
                'crawler_send_error',
                $exception
            );
        }
    }

    /**
     * @param CrawlerBot $bot
     * @param array $categories_links
     * @return array
     * @throws \Exception
     */
    public function getScrapCategoriesProductsRequestBody(CrawlerBot $bot, array $categories_links = []): array
    {
        $params = (object)json_decode(json_encode($bot->params));
        $selector = $params?->category?->product?->selector;
        $driver = $params?->category?->product?->driver;
        if (!count($categories_links)) {
            $categories_links = $bot->getApprovedCategoriesLinks();
            if (empty($categories_links)) {
                throw new \Exception(__('crawler.empty_approved_categories_links'));
            }
        }
        return [
            "is_csr" => $driver?->is_csr,
            "url" => $bot->domain,
            "headless" => true,
            "user_agent" => $driver?->user_agent ?? "",
            "timeout" => $driver?->timeout ?? 200,
            "waited_xpath" => $driver?->waited_xpath ?? "",
            "window_width" => $driver?->window_width ?? "1920",
            "window_height" => $driver?->window_height ?? "800",
            "script" => $driver?->script ?? "",
            "selectors" => $selector ?? "",
            "categories_links" => $categories_links
        ];
    }

    public function getCrawledProductsByCategories(CrawlerBot $bot, CrawlerCategory $category, $page = 1)
    {
        try {
            //            if (!$bot->is_crawlable)
            //                throw new \Exception(__('crawler.is_not_crawlable'));
            $request = DB::table('api_crawler_bot_request')->where('bot_id', $bot->id)->latest()->first();
            if (empty($request->id)) {
                throw new \Exception(__('crawler.crawl_request_not_found'));
            }
            if ($request->created_at >= now()->subMinutes($this->waited_min_for_crawl)->format('Y-m-d H:i:s')) {
                throw new \Exception(__('crawler.crawl_time_has_not_ended'));
            }
            $request_id = $request->request_id;
            $url = $this->get_crawled_products_by_categories_url;
            $token = $this->token;
            $category_link = $category->link;
            $domain = $bot->domain;
            $category_link = $this->getLinkWithDomain($category_link, $domain);
            $data = [
                'request_id' => $request_id,
                'category_link' => $category_link,
                'page' => $page,
            ];
            $result = $this->send($url, $token, $data, 'get');
            return $result;
        } catch (\Throwable $exception) {
            //  $this->saveCrawlMsgException($exception, $bot, 'getCrawledProductsByCategories');
            throw new ReportException(
                'getCrawledProductsByCategories',
                $exception
            );
        }
    }

    public function storeCrawledProductsByCategories(CrawlerBot $bot, CrawlerCategory $category, $page = 1)
    {
        Log::channel('report')->info('start_storeCrawledProductsByCategories', ['bot_id' => $bot->id, 'category_id' => $category->id]);
        DB::beginTransaction();
        try {
            $currency = $bot->user->bot->currency === 'r';

            $res = $this->getCrawledProductsByCategories($bot, $category, $page);
            $total_page = @$res['total_page'] ?? 0;
            $products_items = $res['result'];
            $this->storeProducts($products_items, $currency, $category, $bot);

            if ($total_page > 1) {
                for ($i = 2; $i <= $total_page; $i++) {
                    $page = $i;
                    $res = $this->getCrawledProductsByCategories($bot, $category, $page);
                    $products_items = $res['result'];
                    $this->storeProducts($products_items, $currency, $category, $bot);
                }
            }

            if (!isset($res['result'])) {
                throw new \Exception(__('crawler.no_products_were_received_from_the_crawler'));
            }
            $bot->update(['processing' => 0, 'state' => 's', 'crawl_last_date' => now()->format('Y-m-d H:i:s')]);
        } catch (\Throwable $exception) {
            DB::rollBack();

            $this->saveCrawlMsgException($exception, $bot, 'storeCrawledProductsByCategories');
            $reportException = new ReportException(
                'store',
                $exception
            );
            $reportException->report();
        }
        DB::commit();
        Log::channel('report')->info('end_storeCrawledProductsByCategories', ['bot_id' => $bot->id, 'category_id' => $category->id]);
        return response()->json(['message' => __('crawler.products_successfully_crawled_and_stored')]);
    }

    public function getLinkWithDomain($link, $domain): string
    {
        if (!str_starts_with($link, 'http://') && !str_starts_with($link, 'https://')) {
            $link = $domain . "/" . ltrim($link, '/');
        }
        return $link;
    }

    public function extractNumbers($string)
    {
        $persianToEnglishDigits = [
            '۰' => '0',
            '۱' => '1',
            '۲' => '2',
            '۳' => '3',
            '۴' => '4',
            '۵' => '5',
            '۶' => '6',
            '۷' => '7',
            '۸' => '8',
            '۹' => '9',
        ];
        $string = strtr($string, $persianToEnglishDigits);
        preg_match_all('/\d+/', $string, $matches);
        $numbers = (int)implode('', $matches[0]);
        if (empty($numbers))
            $numbers = 0;
        return $numbers;
    }

    /**
     * @param \Throwable|\Exception $exception
     * @param CrawlerBot $bot
     * @return void
     */
    public function saveCrawlMsgException(\Throwable|\Exception $exception, CrawlerBot $bot, $pre_msg = null): void
    {
        $bot->crawl_last_status = $exception->getCode();
        $bot->crawl_last_message = $pre_msg . '_error:' . $exception->getCode() . '_' . $exception->getMessage() . '_' . $exception->getFile() . '_' . $exception->getLine();
        $bot->crawl_last_date = now()->format('Y-m-d H:i:s');
        $bot->save();
    }

    /**
     * @param $result
     * @param string $currency
     * @param CrawlerCategory $category
     * @param CrawlerBot $bot
     * @return void
     */
    public function storeProducts(array $products_items, string $currency, CrawlerCategory $category, CrawlerBot $bot): void
    {
        Log::channel('report')->info('storeProducts_$products_items', ['$products_items_count' => count($products_items), '$category->id' => $category->id]);
        $data = [];
        $now = Carbon::now();
        foreach ($products_items as $item) {
            $link = $item['link'];
            $title = $item['title'];
            $image = $item['image'];
            $price = $this->extractNumbers($item['price']);
            if ($currency === 'r' && is_numeric($price)) {
                $price = (int)($price / 10);
            }
            $product_data = [
                'categories' => json_encode(["id" => $category->id, "name" => $category->title], true),
                'title' => $title,
                'thumbnail' => $image,
                'images' => json_encode([$image], true),
                'permalink' => $link,
                'sale_price' => $price,
                'user_id' => $bot->user_id,
                'crawl_last_date' => $now->format('Y-m-d H:i:s'),
                'created_at' => $now->format('Y-m-d H:i:s'),
                'updated_at' => $now->format('Y-m-d H:i:s'),
            ];
            $data[$link] = $product_data;
        }
        $product_links = array_keys($data);
        $existing_product_links = DB::table('api_sb_products')->select(['user_id', 'permalink',])->where('user_id', $bot->user_id)->pluck('permalink')->toArray();
        $new_product_links = array_diff($product_links, $existing_product_links);
        $new_products_data = array_intersect_key($data, array_flip($new_product_links));
        if (!empty($new_products_data)) {
            $new_products_data = array_values($new_products_data);
            DB::table('api_sb_products')->insert($new_products_data);
            $new_products_ids = DB::table('api_sb_products')->select(['id', 'permalink'])->whereIn('permalink', $new_product_links)->pluck('id')->toArray();
            Log::channel('report')->info('start_insertSbCategoryProducts', ['bot_id' => $bot->id, 'category_id' => $category->id, '$new_products_ids_count' => count($new_products_ids)]);
            $this->insertSbCategoryProducts($bot, $category, $new_products_ids);
            Log::channel('report')->info('end_insertSbCategoryProducts');
        }
    }

    private function insertSbCategoryProducts(SbBot $bot, $category, $new_products_ids): void
    {
        $sbCategory = DB::table('api_sb_categories')->where('external_category_id', $category->id)->first();

        if (!$sbCategory) {
            $sbCategory = SbCategory::create([
                'user_id' => $bot->user_id,
                'external_category_id' => $category->id,
                'name' => $category->title,
            ]);
        }
        $category_product_data = array_map(function ($new_product_id) use ($sbCategory) {
            return [
                'sb_category_id' => $sbCategory->id,
                'sb_product_id' => $new_product_id,
            ];
        }, $new_products_ids);
        DB::table('api_sb_category_product')->insert($category_product_data);
    }

    public function getCrawledProductsBot(CrawlerBot $bot, $page = 1)
    {
        try {
            //            if (!$bot->is_crawlable)
            //                throw new \Exception(__('crawler.is_not_crawlable'));
            $request = DB::table('api_crawler_bot_request')->where('bot_id', $bot->id)->latest()->first();
            if (empty($request->id)) {
                throw new \Exception(__('crawler.crawl_request_not_found'));
            }
            if ($request->created_at <= now()->subMinutes($this->waited_min_for_crawl)->format('Y-m-d H:i:s')) {
                $request_id = $request->request_id;
                $url = $this->get_crawled_products_bot_url;
                $token = $this->token;
                $data = [
                    'request_id' => $request_id,
                    'page' => $page,
                    'per_page' => 500
                ];
                $result = $this->send($url, $token, $data, 'get');
                return $result;
            }
        } catch (\Throwable $exception) {
            $this->saveCrawlMsgException($exception, $bot, 'getCrawledProductsByCategories');
            throw new ReportException(
                'getCrawledProductsByCategories',
                $exception
            );
        }
    }

    public function storeCrawledProductsBot(CrawlerBot $bot, $page = 1)
    {
        Log::channel('report')->info('start_storeCrawledProductsBot', ['bot_id' => $bot->id,]);
        DB::beginTransaction();
        try {
            $currency = $bot->user->bot->currency === 'r';
            $request = DB::table('api_crawler_bot_request')->where('bot_id', $bot->id)->latest()->first();
            if (empty($request->id)) {
                throw new \Exception(__('crawler.crawl_request_not_found'));
            }
            if ($request->created_at <= now()->subMinutes($this->waited_min_for_crawl)->format('Y-m-d H:i:s')) {
                $res = $this->getCrawledProductsBot($bot, $page);
                $total_page = @$res['total_page'] ?? 0;
                $products_items = $res['result'];
                $approvedCategories = $bot->approvedCategories;
                $this->storeBotProducts($products_items, $currency, $approvedCategories, $bot);
                if ($total_page > 1) {
                    for ($i = 2; $i <= $total_page; $i++) {
                        $page = $i;
                        $res = $this->getCrawledProductsBot($bot, $page);
                        $total_page = @$res['total_page'] ?? 0;
                        $products_items = $res['result'];
                        $this->storeBotProducts($products_items, $currency, $approvedCategories, $bot);
                    }
                }
                if (!isset($res['result'])) {
                    throw new \Exception(__('crawler.no_products_were_received_from_the_crawler'));
                }
                $bot->update([
                    'processing' => 0,
                    'state' => 's',
                    'crawl_last_date' => now()->format('Y-m-d H:i:s')
                ]);
            }
        } catch (\Throwable $exception) {
            DB::rollBack();
            $this->saveCrawlMsgException($exception, $bot, 'storeCrawledProductsByCategories');
            $reportException = new ReportException(
                'store',
                $exception
            );
            $reportException->report();
        }
        DB::commit();
        Log::channel('report')->info('end_storeCrawledProductsBot', ['bot_id' => $bot->id,]);
        return response()->json(['message' => __('crawler.products_successfully_crawled_and_stored')]);
    }


    public function storeBotProducts(array $products_items, string $currency, $approvedCategories, CrawlerBot $bot): void
    {

        $cat_links = Arr::pluck($products_items, 'link');
        $domain = $bot->domain;
        $approvedCategoriesWithFullLinks = $approvedCategories->map(function ($category) use ($domain, $bot) {
            $category->link = $this->getLinkWithDomain($category->link, $domain);
            return $category;
        });
        $categories = $approvedCategoriesWithFullLinks->whereIn('link', $cat_links);


        $all_filtered_products = [];
        $new_product_links = [];
        foreach ($categories as $category) {

            $filtered_products = Arr::where($products_items, function ($item) use ($category) {
                return $item['link'] === $category->link;
            });
            $filtered_products = Arr::pluck($filtered_products, 'products');
            $filtered_products = @$filtered_products[0];
            $now = Carbon::now();
            $new_filtered_products = $this->makeProductsDataArray($filtered_products, $currency, $category, $bot, $now);
            $products_links = Arr::pluck($new_filtered_products, 'permalink');
            $category->products_links = $products_links;
            $all_filtered_products = array_merge($all_filtered_products, $new_filtered_products);
        }

        // info(json_encode($all_filtered_products));
        if (!empty($all_filtered_products)) {



            $product_links = array_keys($all_filtered_products);
            $existing_product_links = DB::table('api_sb_products')->select(['user_id', 'permalink',])->where('user_id', $bot->user_id)->pluck('permalink')->toArray();
            $new_product_links = array_diff($product_links, $existing_product_links);

            // info('$product_links: ' . json_encode($product_links));
            // info('$new_product_links: ' . json_encode($new_product_links));

            if (!empty($new_product_links)) {

                $new_products_data = array_intersect_key($all_filtered_products, array_flip($new_product_links));

                info(json_encode($new_products_data));

                DB::table('api_sb_products')->insert($new_products_data);

                Log::channel('report')->info('insert_uniqe_api_sb_products', ['$new_products_data_count' => count($new_products_data)]);
            }
        }
        if (!empty($new_product_links)) {
            $inserted_product_links = Arr::pluck($all_filtered_products, 'permalink');
            $inserted_products = DB::table('api_sb_products')
                ->whereIn('permalink', $inserted_product_links)
                ->get(['id', 'permalink']);
            $category_product_data = [];
            foreach ($categories as $category) {
                $category_products_links = $category->products_links;
                $intersect_product_links = array_intersect($category_products_links, $new_product_links);
                $new_products_ids = $inserted_products->whereIn('permalink', $intersect_product_links)->pluck('id')->toArray();
                $category_title = trim($category->title);
                $sbCategory = DB::table('api_sb_categories')->where('user_id', $bot->user_id)->where('name', 'like', '%' . $category_title . '%')->first();
                if (!$sbCategory) {
                    $sbCategory = SbCategory::create([
                        'user_id' => $bot->user_id,
                        'external_category_id' => $category->id,
                        'name' => $category->title,
                    ]);
                    Log::channel('report')->info('$sbCategory', ['$sbCategory' => $sbCategory]);
                }
                $new_category_product_data = array_map(function ($new_product_id) use ($sbCategory) {
                    return [
                        'sb_category_id' => $sbCategory->id,
                        'sb_product_id' => $new_product_id,
                    ];
                }, $new_products_ids);
                $category_product_data = array_merge($category_product_data, $new_category_product_data);
                Log::channel('report')->info('$category_product_data_merge', ['$category_product_data' => $category_product_data]);
            }
            Log::channel('report')->info('insert_$category_product_data', ['$category_product_data' => count($category_product_data)]);
            if (!empty($category_product_data)) {
                DB::table('api_sb_category_product')->insert($category_product_data);
                Log::channel('report')->info('insert_$category_product_data', ['$category_product_data' => count($category_product_data)]);
            }
        }
    }


    public function makeProductsDataArray(array $products, string $currency, mixed $category, CrawlerBot $bot, Carbon $now): array
    {
        $all_products = [];
        if (!empty($products)) {
            foreach ($products as $product) {
                $item = $product;
                $link = $item['link'];
                $title = $item['title'];
                $image = $item['image'];
                $price = $this->extractNumbers($item['price']);
                if ($currency === 'r' && is_numeric($price)) {
                    $price = (int)($price / 10);
                }
                $product_data = [
                    'categories' => json_encode(["id" => $category->id, "name" => $category->title], true),
                    'title' => $title,
                    'thumbnail' => $image,
                    'images' => json_encode([$image], true),
                    'permalink' => $link,
                    'sale_price' => $price,
                    'user_id' => $bot->user_id,
                    'crawl_last_date' => $now->format('Y-m-d H:i:s'),
                    'created_at' => $now->format('Y-m-d H:i:s'),
                    'updated_at' => $now->format('Y-m-d H:i:s'),
                ];
                $all_products[$link] = $product_data;
            }
        }
        return $all_products;
    }


    /**
     * @param $sb_bot
     * @param string $productLink
     * @return array
     */
    public function getProductRequestBody($sb_bot, string $productLink): array
    {
        $params = (object)json_decode(json_encode($sb_bot->params));
        $driver = $params?->product?->driver;

        return [
            "is_csr" => $driver?->is_csr,
            "url" => $productLink,
            "headless" => $driver?->headless,
            "user_agent" => $driver?->user_agent ?? "",
            "timeout" => $driver?->timeout ?? 200,
            "waited_xpath" => $driver?->waited_xpath ?? "",
            "window_width" => $driver?->window_width ?? "1920",
            "window_height" => $driver?->window_height ?? "800",
            "script" => $driver?->script ?? "",
            "selectors" => $params?->product?->selector,
        ];
    }

    /**
     * @param $sb_bot
     * @param string $productLink
     * @return array
     * @throws ReportException
     */
    public function getProduct($sb_bot, string $productLink): array
    {
        try {
            $data = $this->getProductRequestBody($sb_bot, $productLink);
            return $this->send($this->product_url, $this->token, $data);
        } catch (\Throwable $exception) {
            throw new ReportException('getProduct', $exception);
        }
    }


    public function getPriceRequestBody($sb_bot, $url): array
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
            "script" => $driver?->script ?? "",
            "selector" => $selector
        ];
        return $request_body;
    }

    public function getPrice(CrawlerBot $bot, $product_link)
    {
        try {
            $url = $this->price_url;
            $token = $this->token;
            $data = $this->getPriceRequestBody($bot, $product_link);
            $result = $this->send($url, $token, $data, 'post');
            $result = $result['result'];
            return @$result['amount'];
        } catch (\Throwable $exception) {
            throw new ReportException(
                'getPrice',
                $exception
            );
        }
    }

    public function extractCategoryPath($url, $baseUrl, $cleanup): string
    {
        if ($cleanup) {
            $basePath = parse_url($baseUrl, PHP_URL_PATH);
            $fullPath = parse_url($url, PHP_URL_PATH);
            $relativePath = str_replace($basePath, '', $fullPath);
            $result = rawurldecode($relativePath);
        } else {
            $relativeUrl = str_replace($baseUrl, '', $url);
            $result = ltrim($relativeUrl, '/');
        }
        return $result;
    }
}
