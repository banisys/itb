<?php

namespace App\Models;


use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use PHPHtmlParser\Dom;
use PHPHtmlParser\Exceptions\ChildNotFoundException;
use PHPHtmlParser\Exceptions\CircularException;
use PHPHtmlParser\Exceptions\CurlException;
use PHPHtmlParser\Exceptions\NotLoadedException;
use PHPHtmlParser\Exceptions\StrictException;


/**
 * Class Bot
 * @package App
 */
class Bot extends Model
{

    protected $table = 'api_bots';
    protected $fillable = [
        'user_id', 'currency', 'period', 'status', 'selector', 'comment', 'cms', 'clean_up',
        'active', 'selector_type', 'attr', 'stock_selector', 'stock_selector_type', 'stock_attr', 'fake_bot'
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    /**
     * @param Price $price
     * @return bool
     * @throws ChildNotFoundException
     * @throws CircularException
     * @throws CurlException
     * @throws NotLoadedException
     * @throws StrictException
     */
    public static function curlUpdatePrice(Price $price): bool
    {
        if (!$price || !$price->bot_url)
            return false;

        if (!$seller = $price->user->seller)
            return false;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $seller->website . $price->bot_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.3; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/67.0.3396.99 Safari/537.36');

        $html = curl_exec($ch);

        curl_close($ch);

        $dom = new Dom;
        $dom->load($html);
        $tag = $dom->find('.js-price-value')[0];

        $pricevalue = self::cleanPriceValue($tag->text);

        if ($pricevalue) {
            $price->amount = $pricevalue;
            $price->save();
        }

        return true;
    }

    /**
     * @param $value
     * @return int
     */
    public static function cleanPriceValue($value): int
    {
        $fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', ','];
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', ''];
        return (int) trim(str_replace($fa, $en, $value));
    }

    /**
     * @return mixed
     */
    public function getCreatedAtAttribute(): mixed
    {
        return Helper::toJalali($this->attributes['created_at']);
    }
}
