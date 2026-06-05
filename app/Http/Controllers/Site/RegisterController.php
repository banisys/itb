<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetPageTrait;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Class RegisterController
 * @package App\Http\Controllers\Site
 */
class RegisterController extends SiteController
{
    use GetPageTrait;

    public function user()
    {
        $data['title'] = 'ثبت نام کاربر';
        return view('site.register.index', $data);
    }

    public function seller()
    {
        $data['title'] = 'ثبت نام فروشگاه';
        $data['route'] = route('user.seller.create');
        return view('site.register.index', $data);
    }

}
