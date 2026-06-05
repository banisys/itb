<?php

namespace App\Models;


use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * Class SbToken
 * @package App
 */
class SbToken extends Model
{


    protected $table = 'api_sb_tokens';
    protected $fillable = ['token', 'expired_at'];
    public $timestamps = false;


    /**
     * @return string
     */
    public static function make(): string
    {
        $result = md5(now()->timestamp . 'XcbdG534RsgdajtttRefsfagQASxasQAsf');

        self::create([
            'token' => $result,
            'expired_at' => now()->addMinutes(20)->format('Y-m-d H:i:s'),
        ]);

        return $result;
    }

}
