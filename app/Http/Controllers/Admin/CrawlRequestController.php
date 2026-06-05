<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Models\Category;
use App\Models\CfieldGCfield;
use App\Models\ProductPrompt;
use App\Models\SbBot;
use App\Models\SbProduct;
use App\Services\AI\OpenAIService;
use App\Services\Crawler\CrawlerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CrawlRequestController extends AdminController
{
    protected OpenAIService $openAIService;

    /**
     * __construct
     *
     * @param mixed $openAIService
     * @return void
     */
    public function __construct(OpenAIService $openAIService)
    {
        $this->openAIService = $openAIService;
    }

    public function crawlRequestStepOne(Request $request)
    {
        $crawlerService = new CrawlerService();

        if ($request->resource === 'predefined') {
            $category = Category::with('crawlResources')->find($request->category_id);
            $crawlResource = $category->crawlResources->first();

            $sb_bot = (object)[
                'params' => json_decode($crawlResource->params, true)
            ];
        } elseif ($request->resource === 'seller_website') {
            $sb_bot = SbBot::where('user_id', $request->user_id)->first();
        }

        // گرفتن محصول از سرویس
        $crawlerResult = $crawlerService->getProduct($sb_bot, $request->productLink);

        // پردازش با AI
        $aiResult = $this->requestToAiStepOne($request, $crawlerResult);

        return $aiResult;
    }


//    public function crawlRequestStepOne(Request $request)
//    {
//        $crawlerService = new CrawlerService();
//
//        if ($request->resource === 'predefined') {
//
//            $category = Category::with('crawlResources')->find($request->category_id);
//            $crawlResource = $category->crawlResources->first();
//            $params = json_decode($crawlResource->params, true);
//        } elseif ($request->resource === 'seller_website') {
//
//            $params = SbBot::where('user_id', $request->user_id)->pluck('params');
//            $params = json_decode($params, true)[0]['product'];
//        }
//
//        $params['url'] = $request->productLink;
//
//
//        //$params['driver']['timeout'] = (int)$params['driver']['timeout'];
//
//        $crawlerResult = Cache::remember($request->productLink, 900, function () use ($crawlerService, $params) {
//            return $crawlerService->getProductRequestBody(
//                config('crawler.host') . '/product',
//                config('crawler.token'),
//                $params
//            );
//        });
//
//        $aiResult = $this->requestToAiStepOne($request, $crawlerResult);
//
//        // return $crawlerResult['result'];
//        return $aiResult;
//    }

    private function mergeKeys($text)
    {
        $lines = explode("\n", trim($text));
        $data = [];

        foreach ($lines as $line) {
            if (strpos($line, ':') !== false) {
                list($key, $value) = explode(':', $line, 2);
                $key = trim($key);
                $value = trim($value);

                if (!isset($data[$key])) {
                    $data[$key] = [];
                }
                $data[$key][] = $value;
            } else {
                $data[] = $line;
            }
        }

        $result = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $result[] = $key . ':' . implode(',', $value);
            } else {
                $result[] = $value;
            }
        }

        return implode("\n", $result);
    }

    /**
     * تمیز کردن متن HTML
     */
    private function cleanHtmlContent($html): string
    {
        // 1. تبدیل <br> به خط جدید
        $html = str_ireplace(['<br>', '<br/>', '<br />'], "\n", $html);

        // 2. حذف همه تگ‌های HTML
        $text = strip_tags($html);

        // 3. تبدیل موجودیت‌های HTML
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // 4. تمیز کردن فاصله‌های اضافی (بدون حذف خط جدیدهای لازم)
        $text = preg_replace("/[ \t]+/", " ", $text);
        $text = preg_replace("/\n{2,}/", "\n", $text);

        return trim($text);
    }


    private function requestToAiStepOne($request, $crawlerResult)
    {
        // حذف موارد اضافی
        unset($crawlerResult['result']['images']);
        unset($crawlerResult['result']['attributes']);
        $crawlerResult['result']['pros_and_cons']['pros'] = [];
        $crawlerResult['result']['pros_and_cons']['cons'] = [];
        if (!empty($crawlerResult['result']['description'])) {
            $crawlerResult['result']['description'] = $this->cleanHtmlContent($crawlerResult['result']['description']);
        }
        // دریافت پرامپت‌ها
        $promptsText = ProductPrompt::where('all_categories', 1)
            ->orWhere(function ($q) use ($request) {
                $q->whereHas('categories', function ($q) use ($request) {
                    $q->where('id', $request->category_id);
                })
                    ->whereIn('section', [
                        'title.en',
                        'title.fa',
                        'page_title',
                        'meta.description',
                        'meta.keywords',
                        'description',
                        'pros_and_cons.pros',
                        'pros_and_cons.cons',
                    ]);
            })
            ->orderBy('ordering', 'asc')
            ->get();
        // حذف سکشن attributes
        $promptsText = $promptsText->reject(fn($item) => $item->section === "attributes")->values();
        // تبدیل به آرایه مرتب‌شده
        $sections = [];
        foreach ($promptsText as $prompt) {
            $key = $prompt['section'] ?? 'general';
            $sections[$key] = $this->cleanHtmlContent($prompt['text']);
        }
        // ترتیب دلخواه سکشن‌ها
        $order = [
            'title.en',
            'title.fa',
            'page_title',
            'meta.description',
            'meta.keywords',
            'description',
            'pros_and_cons.pros',
            'pros_and_cons.cons',
        ];

        $halfUpPrompt = $sections['general'];
        // ساخت رشته پرامپت به صورت YAML-like
        $halfUpPrompt = $halfUpPrompt . "--- PRODUCT SECTIONS ---\n";
        foreach ($order as $key) {
            if (!empty($sections[$key])) {
                $halfUpPrompt .= $key . ":\n" . "- " . str_replace("\n", "\n  ", $sections[$key]) . "\n\n";
            }
        }
        // نهایی‌سازی پرامپت
        $fullPrompt = $this->mergeKeys($halfUpPrompt) . "\n\n--- PRODUCT DATA ---\n" .
            json_encode($crawlerResult['result'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $result = $this->openAIService->send('gpt-4o-mini', [['role' => 'user', 'content' => $fullPrompt]]);
        $result = trim($result['choices'][0]['message']['content'], "```json \n");
        SbProduct::find($request->sb_product_id)->update(['ai_data' => json_encode($result)]);
        return $result;
    }

    public function crawlRequestStepTwo(Request $request)
    {
        $crawlerService = new CrawlerService();

        if ($request->resource === 'predefined') {

            $category = Category::with('crawlResources')->find($request->category_id);
            $crawlResource = $category->crawlResources->first();
            $params = json_decode($crawlResource->params, true);
        } elseif ($request->resource === 'seller_website') {

            // $params = SbBot::where('user_id', $request->user_id)->pluck('params');
            // $params = json_decode($params, true)[0]['product'];
        }

        $params['url'] = $request->productLink;
        $crawlerResult = $crawlerService->send(
            config('crawler.host') . '/product',
            config('crawler.token'),
            $params
        );


        $aiResult = $this->requestToAiStepTwo($request, $crawlerResult['result']['attributes']);

        // return $crawlerResult['result'];
    }

    private function requestToAiStepTwo($request, $crawlerResult)
    {
        $promptsText = ProductPrompt::where('section', 'attributes')->pluck('text')->first();

        $fullPrompt = $promptsText . "\n" .
            "template: " . $this->attributeTempate($request->category_id) . "\n" .
            "crawled attributes: " . json_encode(['attributes' => $crawlerResult], JSON_UNESCAPED_UNICODE);


        info($fullPrompt);


        // $result = $this->openAIService->send('gpt-4o-mini', [['role' => 'user', 'content' => $fullPrompt]]);
        // $result = trim($result['choices'][0]['message']['content'], "```json \n");

        // SbProduct::find($request->sb_product_id)->update(['ai_data' => json_encode($result)]);

        // return trim($result['choices'][0]['message']['content'], "```json \n");
    }

    private function attributeTempate($categoryId)
    {
        $this_attrs = [];
        $attrs = CfieldGCfield::whereHas('gCField', function ($query) use ($categoryId) {
            $query->where('category_id', $categoryId);
        })->with([
            'unitGroups' => function ($query) {
                $query->with(['units', 'ranges']);
            },
        ])->with([
            'values' => function ($query) {
                $query->select('id', 'value');
            },
        ])->select(
            [
                'id',
                'type',
                'cfield_id',
                'g_cfield_id',
                'ordering',
                'icon',
                'shortname',
                'value_rtl',
                'shortvalue_rtl',
                'filter_status',
                'boolean_zero_equal',
                'boolean_one_equal',
                'string_values_type',
                'attr_logs',
                'string_multiple',
            ]
        )
            ->with(['cfield'])
            ->orderBy('ordering', 'asc')
            ->get();
        foreach ($attrs as $attr) {
            $groups = [];
            $values = [];
            if ($attr->type === 'numeric') {
                foreach ($attr->unitGroups as $unit_group) {
                    $units = [];
                    foreach ($unit_group->units as $unit) {
                        $units[] = [
                            'unit_id' => $unit->id,
                            'unit_name' => $unit->name,
                        ];
                    }
                    $groups[] = [
                        'units' => $units,
                        'group_name' => $unit_group->name,
                        'group_id' => $unit_group->id,
                    ];
                }
            }
            foreach ($attr->values as $value) {
                $values[] = [
                    'id' => $value->id,
                    'value' => $value->value
                ];
            }

            $this_attrs[] = [
                'id' => $attr->id,
                'type' => $attr->type,
                'name' => $attr->cfield->label,
                'defaults' => $values,
                'groups' => $groups
            ];
        }
        return json_encode($this_attrs, JSON_UNESCAPED_UNICODE);
    }
}
