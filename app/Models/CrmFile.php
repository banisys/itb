<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CrmFile extends Model
{

    protected $table = 'api_crm_files';
    protected $fillable = ['user_city_id', 'store_name', 'website', 'pre_tel', 'tel', 'pre_fax', 'fax', 'address', 'activity_description',
        'telegram', 'linkedin', 'instagram', 'manager_name', 'manager_email', 'user_name', 'user_email', 'user_mobile', 'status',
        'store_id', 'user_gender', 'manager_gender'];


    /**
     * @return BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'user_city_id');
    }

    /**
     * @return BelongsTo
     */
    public function salesExpert(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_expert_id');
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'store_id');
    }

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        if (!isset($this->attributes['created_at'])) {
            return '';
        }

        return Helper::toJalali($this->attributes['created_at']);
    }

}
