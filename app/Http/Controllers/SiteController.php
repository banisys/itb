<?php

namespace App\Http\Controllers;

use App\Lib\Traits\CacheClearTrait;
use App\Models\Setting;

/**
 * Class SiteController
 * @package App\Http\Controllers
 */
class SiteController extends Controller
{

    use CacheClearTrait;

    protected ?int $cachetime_price = null;
    protected ?int $cachetime_page = null;


    public function __construct()
    {
        $this->cachetime_price = (int) Setting::get('cachetime.price');
        $this->cachetime_page = (int) Setting::get('cachetime.page');
    }


    /**
     * @return string
     */
    protected function makeCacheKey(): string
    {
        return md5(url()->full());
    }

}
