<?php

namespace App\Models;

use App\Interfaces\IListModel;
use App\Lib\Traits\ModelFilterTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * hadi
 * April 30, 2024
 * 11:54
 */
class AdminNote extends Model implements IListModel
{

    use HasFactory;
    use ModelFilterTrait;

    protected $table = 'sandbox_admin_notes';
    protected $fillable = ['user_id', 'noteable_id', 'noteable_type', 'text'];
    public static $noteable_types = [
        'bot' => 'Robot',
        'seller' => 'Store',
    ];

    /**
     * @return BelongsTo
     *
     * hadi
     * April 30, 2024
     * 11:55
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(SandboxUser::class, 'user_id');
    }

    /**
     * @return MorphTo
     *
     * hadi
     * April 30, 2024
     * 11:55
     */
    public function noteable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @param $query
     * @param $noteable_id
     * @param $noteable_type
     * @return mixed
     *
     * hadi
     * April 30, 2024
     * 11:56
     */
    public function scopeFilterPolymorphism($query, $noteable_id, $noteable_type): mixed
    {
        return $query
            ->where('noteable_id', $noteable_id)
            ->where('noteable_type', $noteable_type);
    }

    /**
     * @param $query
     * @param $q
     * @return mixed
     *
     * hadi
     * April 30, 2024
     * 11:56
     */
    public function scopeSearch($query, $q): mixed
    {
        if (0 === stripos($q, 'id:')) {
            $query->where('id', trim(substr($q, 3)));
        } else {
            $query->where('text', 'like', '%' . $q . '%');
        }

        return $query;
    }

}
