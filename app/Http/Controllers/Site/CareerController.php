<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\SiteController;
use App\Models\Career;
use App\Http\Requests\Guest\CareerRequest;
use App\Helpers\Helper;
use App\Models\Page;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetActiveSellersCountTrait;

class CareerController extends SiteController
{
    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;

    /**
     * CareerController constructor.
     */
    public function __construct()
    {
        parent::__construct();
        $this->middleware('throttle:20,1,careers')->only('store');
    }

    /**
     * @return LengthAwarePaginator|View
     */
    public function index(): LengthAwarePaginator|View
    {
        $route = Route::current();

        $page = new Page();
        $page->page_title = 'استخدام در آی تی بازار';
        $page->meta_description = 'اگر دوست دارید عضوی از خانواده آی تی بازار باشید، خوشحال می شویم که رزومه شما را دریافت کنیم. فرصت های شغلی آی تی بازار را مشاهده کنید و جهت استخدام، رزومه خود را ارسال نمایید.';

        return view('site.careers.index', [
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'route' => $route,
            'page' => $page,
        ]);
    }

    /**
     * @param $string
     * @return array|string|string[]
     */
    private function latinToPersian($string): array|string
    {
        $string = str_replace(' ', '-', $string);
        $string = preg_replace("/--+/", '-', $string);
        $string = preg_replace("/[^a-zA-Zا-ی\-\ئ\آ]/ui", "_", $string);
        $persianChars = [
            'ئ', 'آ', 'ا', 'ب',
            'پ', 'ت', 'ث', 'ج',
            'چ', 'ح', 'خ', 'د',
            'ذ', 'ر', 'ز', 'ژ',
            'س', 'ش', 'ص', 'ض',
            'ط', 'ظ', 'ع', 'غ',
            'ف', 'ق', 'ک', 'گ',
            'ل', 'م', 'ن', 'و',
            'ه', 'ی',
        ];

        $latinChars = [
            'y', 'a', 'a', 'b',
            'p', 't', 's', 'j',
            'ch', 'h', 'kh', 'd',
            'z', 'r', 'z', 'zh',
            's', 'sh', 's', 'z',
            't', 'z', 'a', 'gh',
            'f', 'q', 'k', 'g',
            'l', 'm', 'n', 'v',
            'h', 'y',
        ];

        return str_replace($persianChars, $latinChars, $string);
    }

    /**
     * @param $position
     * @return string
     */
    private function getPositionName($position): string
    {
        $positions = [
            'هوش مصنوعی' => 'ai',
            'حسابدار' => 'accountant',
            'کارشناس تولید محتوا (حضوری)' => 'content-creator',
            'کارشناس تولید محتوا (دورکاری)' => 'content-creator-remote',
            'کارشناس فروش' => 'sale',
            'توسعه دهنده Laravel + Vue' => 'web-developer',
            'توسعه دهنده اپلیکیشن' => 'mobile-developer',
            'شبکه های اجتماعی' => 'social-network',
            'حمل و نقل' => 'transportation',
            'گرافیست' => 'designer',
            'نیروی خدماتی' => 'cleaner',
            'تسهیل دار' => 'motor-rider',
            'تحلیلگر کسب و کار' => 'business-analyst',
            'ادمین سوشیال مدیا' => 'social-media-admin',
        ];

        if (isset($positions[$position])) {
            return $positions[$position];
        }

        return 'other';
    }

    /**
     * @param CareerRequest $request
     * @return mixed
     */
    public function store(CareerRequest $request): mixed
    {
        try {
            $path = 'resumes/' . date('Y') . '/' . date('m');
            $file = $request->file('resume');

            $now = Carbon::now();
            $now = Helper::toJalali($now->format('Y-m-d'), '-', false);
            $now = trim($now);
            $name = $this->latinToPersian($request->name);
            $position = $this->getPositionName($request->position);

            $resume = Storage::disk('ftp')->putFileAs($path, $file, "[$now][$position][$name].pdf");

            Career::create([
                'user_id' => auth()->check() ? auth()->user()->id : null,
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'married' => $request->married ? 1 : 0,
                'address' => $request->address,
                'date_of_birth' => $request->date_of_birth,
                'education' => $request->education,
                'certificate' => $request->certificate,
                'position' => $request->position,
                'description' => $request->description,
                'resume' => $resume,
                'ip' => $request->ip(),
            ]);

        } catch (\Exception $e) {
            Log::error($e->getMessage() . ': ' . $e->getLine() . ': ' . $e->getFile());
            return back()->withErrors('خطا در سیستم!');
        }

        return back()->with('success', 'اطلاعات شما با موفقیت ثبت گردید و بررسی خواهد شد.');
    }
}
