<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactFaq extends Model
{
    /**
     * @var string
     */
    protected $table = 'api_contact_faqs';
    /**
     * @var string[]
     */
    protected $fillable = [
        'question','tel','email','status','questioner_id'
    ];

    /**
     * @return BelongsTo
     */
    public function questioner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'questioner_id');
    }


    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }
}
