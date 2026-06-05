<?php

namespace App\Models;

use App\Lib\Traits\ModelDateTrait;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Morilog\Jalali\CalendarUtils;

/**
 * Class Document
 * @package App
 */
class Document extends Model
{
    use ModelDateTrait;
    const DEFAULT_IMAGE_EXTENSION = 'jpg';
    const SIZES = [
        'tm' => [50, 50],
        'sm' => [200, 200],
    ];
    const TYPES = [
        'agency' => 'مجوز نمایندگی',
        'address_document' => 'اجاره نامه، سند مالکیت',
        'business_license' => 'جواز کسب یا روزنامه رسمی',
        'national_card' => 'کارت ملی مسئول فروش',
    ];

    protected $guarded = [];
    protected $table = 'api_documents';
    // TODO: Remove it after testing.
     protected $casts = ['extra' => 'array'];

     /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();
        static::deleting(function($document) {
            $document->extras()->delete();
            $document->badges()->delete();
        });
    }

    /**
     * @return MorphOne
     */
    public function file(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable');
    }

    /**
     * @return BelongsTo
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return MorphOne
     */
    public function action(): MorphOne
    {
        return $this->morphOne(UserAction::class, 'actionable');
    }

    /**
     * @return MorphMany
     */
    public function actions(): MorphMany
    {
        return $this->morphMany(UserAction::class, 'actionable');
    }

    /**
     * @param array $columns
     */
    public function related(array $columns = ['id'])
    {
        $related = self::where('type', $this->attributes['type'])
            ->where('user_id', $this->attributes['user_id'])
            ->get($columns);

        $this->attributes['related'] = $related;
    }

    /**
     * @return HasMany
     */
    public function extras(): HasMany
    {
        return $this->hasMany(DocumentExtra::class);
    }

    public function getExtraValue($whatToGet)
    {
        $value = $this->extras()->where('key', $whatToGet)->first()->value;
        if ($whatToGet == 'expiration_date') {
            $value = CalendarUtils::strftime('Y/m/d', strtotime($value));
        }

        return $value;
    }

    /**
     * @param $whatToGet
     * @return HigherOrderBuilderProxy|mixed
     */
    public function getOriginalExtraValue($whatToGet): mixed
    {
        return $this->extras()->where('key', $whatToGet)->first()->value;
    }

    /**
     * @return HasMany
     */
    public function badges(): HasMany
    {
        return $this->hasMany(Badge::class);
    }

    /**
     * @param $value
     * @return mixed
     */
    public function getOriginalExtraAttribute($value): mixed
    {
        return json_decode($this->attributes['extra'], true);
    }

    /**
     * @param $type
     * @return string
     */
    public static function getType($type): string
    {
        return self::TYPES[$type];
    }

    /**
     * @param $size
     * @return array
     */
    public static function getSize($size): array
    {
        // if $size is an array, return value is an array of sizes.
        if (is_array($size)) {
            $sizes = [];
            foreach ($size as $eachSize) {
                if (isset(self::SIZES[$eachSize])) {
                    $sizes[$eachSize] = self::SIZES[$eachSize];
                }
            }

            if (count($sizes) === 0) {
                $sizes['sm'] = self::SIZES['sm'];
            }

            return $sizes;
        }

        // if $size is not an array, return value is an array of one size.
        if (isset(self::SIZES[$size])) {
            return self::SIZES[$size];
        }

        return self::SIZES['sm'];
    }

}
