<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



class SiteFaq extends Model
{
    /**
     * @var string
     */
    protected $table = 'api_site_faqs';
    /**
     * @var string[]
     */
    protected $fillable = [
        'subject_id','question','answer','status','creator_id'
    ];

    /**
     * @return BelongsTo
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(ContactSubject::class, 'subject_id');
    }
    /**
     * @return BelongsTo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

}
