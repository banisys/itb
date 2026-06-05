<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Lib\Traits\ModelScopeSearchIdTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class UserReport
 * @package App\Models
 * October 28, 2023
 */
class UserReport extends Model
{

    use ModelScopeSearchIdTrait;

    protected $table = 'api_user_reports';
    protected $fillable = ['price_id', 'message_id', 'amount'];
    protected $appends = ['reply'];

    public static function boot()
    {
        parent::boot();

        static::deleted(function ($userReport) {
            if ($message = $userReport->message) {
                $message->delete();
            }
        });
    }

    /**
     * @return BelongsTo
     */
    public function price(): BelongsTo
    {
        return $this->belongsTo(Price::class);
    }

    /**
     * @return BelongsTo
     */
    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    /**
     * @return mixed
     */
    public function getCreatedAtAttribute(): mixed
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @return bool|int
     */
    public function getReplyAttribute(): bool|int
    {
        return $this->message->chats->count() > 0 ? 1 : 0;
    }

    /**
     * @param $query
     * @param $q
     * @return mixed
     */
    public function scopeSearch($query, $q): mixed
    {
        if (null !== $q && 0 !== stripos($q, 'id:')) {
            $query
                ->whereHas('message', function ($query) use ($q) {
                    $query->search($q);
                })
                ->orWhereHas('message.sender', function ($query) use ($q) {
                    $query->search($q);
                })
                ->orWhereHas('message.sender.seller', function ($query) use ($q) {
                    $query->search($q);
                });
        }

        return $query;
    }

    /**
     * @param $query
     * @param array $filters
     * @return mixed
     * October 28, 2023
     */
    public function scopeFilter($query, array $filters): mixed
    {
        $done = $filters['done'] ?? null;
        $reply = $filters['reply'] ?? null;
        $user_id = $filters['user_id'] ?? null;

        // filter on done
        if (in_array($done, ['0', '1'])) {
            $query->where('done', $done);
        }

        // filter on reply
        if (in_array($reply, ['0', '1'])) {
            switch ($reply) {
                case '0':
                    $query->whereDoesntHave('message.chats');
                    break;
                case '1':
                    $query->whereHas('message.chats');
                    break;
            }
        }

        // filter on user_id
        if (null !== $user_id) {
            $query->whereHas('price.user', function ($query) use ($user_id) {
                $query->where('id', $user_id);
            });
        }

        return $query;
    }

}
