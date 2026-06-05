<?php

namespace App\Lib\Traits;

use App\Models\Page;
use Carbon\Carbon;
use Exception;
use Morilog\Jalali\Jalalian;

/**
 * Trait AddDateToPageTitleTrait
 * @package App\Lib\Traits
 */
trait AddDateToPageTitleTrait
{


    /**
     * @param Page $page
     * @param $date
     * @throws Exception
     */
    public function addDateToPageTitle(Page &$page, $date, $pre = ''): void
    {
        $now = now();
        $now_g = $now->subSeconds(15 * 24 * 60 * 60);

        $date_g = new Carbon($date);
        $date_j = Jalalian::forge($date);

        $postfix = ' - ' . __('ITBazar');
        $page->page_title = str_replace($postfix, '', $page->page_title);

        if ($date_g->format('Y-m-d H:i:s') < $now_g->format('Y-m-d H:i:s')) {
            $date_j = ' ' . $date_j->format('(F)');
        } else {
            $date_j = ' ' . $date_j->format('(' . ($pre ? $pre . ' ' : '') . 'd F)');
        }


        $page->page_title = $page->page_title . ' ' . $date_j . $postfix;
        $page->title = $page->title . ' ' . $date_j;
    }

}
