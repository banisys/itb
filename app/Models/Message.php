<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Helper;
use Illuminate\Support\Facades\DB;
use stdClass;

class Message extends Model
{

    use UserActionsObserverableTrait;

    protected $table = 'api_messages';
    protected $fillable = [
        'sender_hide_status', 'receiver_hide_status', 'parent_id', 'user_sender_id', 'user_receiver_id', 'subject', 'group',
        'text', 'ip', 'sender_status', 'receiver_status', 'name', 'email', 'website', 'mobile', 'address', 'tel',
        'sender_group', 'receiver_group', 'can_reply', 'updated_at'];
    protected $appends = [];


    /**
     *  this is a recommended way to declare event handlers
     */
    public static function boot()
    {
        parent::boot();

        static::deleting(function ($message) {
            // before delete() method call this
            $message->chats()->delete();
        });
    }

    /**
     * @return BelongsTo
     */
    public function sender(): BelongsTo
    {
        if (Auth::user()->group === 'admin') {
            return $this->belongsTo(User::class, 'user_sender_id');
        } else {
            return $this->belongsTo(User::class, 'user_sender_id')->select('id', 'name', 'role_id');
        }
    }

    /**
     * @return BelongsTo
     */
    public function receiver(): BelongsTo
    {
        if (Auth::user()->group === 'admin') {
            return $this->belongsTo(User::class, 'user_receiver_id');
        } else {
            return $this->belongsTo(User::class, 'user_receiver_id')->select('id', 'name', 'role_id');
        }
    }

    /**
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'parent_id');
    }

    /**
     * @return HasMany
     */
    public function chats(): HasMany
    {
        return $this->hasMany(Message::class, 'parent_id')->orderBy('id', 'desc');
    }

    /**
     * @return HasOne|Builder
     */
    public function latestChat(): HasOne|Builder
    {
        return $this->hasOne(Message::class, 'parent_id')->latest('id');
    }

    /**
     * @return string
     */
    public function whoAmI(): string
    {
        $user = Auth::user();

        $userIds = [$user->id];
        if ($user->group === 'admin') {
            $userIds[] = 3; // fake admin
        }

        if (in_array($this->user_sender_id, $userIds)) {
            return 'sender';
        } elseif (in_array($this->user_receiver_id, $userIds)) {
            return 'receiver';
        }

        return 'nobody';
    }

    /**
     * mark message as read
     */
    public function read()
    {
        $whoami = $this->whoAmI();
        if (in_array($whoami, ['sender', 'receiver'])) {
            $this->{$whoami . '_status'} = 'r';
            $this->timestamps = false;
            $this->save();
        }
    }

    /**
     * mark message as unread
     */
    public function unread()
    {
        $whoami = $this->whoAmI();
        if (in_array($whoami, ['sender', 'receiver'])) {
            $this->{$whoami . '_status'} = 'u';
            $this->timestamps = false;
            $this->save();
        }
    }

    /**
     * @param $val
     */
    public function setUpdatedAtAttribute($val)
    {
        $this->attributes['updated_at'] = Helper::toGregorian($val);
    }

    /**
     * @return string|null
     */
    public function getUpdatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['updated_at']);
    }

    /**
     * @param $val
     */
    public function setCreatedAtAttribute($val)
    {
        $this->attributes['created_at'] = Helper::toGregorian($val);
    }

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @return HasOne
     */
    public function userReport(): HasOne
    {
        return $this->hasOne(UserReport::class);
    }

    /**
     * @return HasOne
     */
    public function adUserReport(): HasOne
    {
        return $this->hasOne(AdUserReport::class);
    }


    /**
     * @return stdClass
     * @deprecated
     */
    public function getLastSenderAttribute(): stdClass
    {
        //DB::table()

        $last_sender = new stdClass();
        $last_sender->name = 'name';
        $last_sender->email = 'email';

        $this->attributes['last_sender'] = $last_sender;
        return $this->attributes['last_sender'];
    }

    /**
     * @return mixed
     * @deprecated
     */
    public function getLastChildAttribute(): mixed
    {
        $l = $this->children()->where('id', $this->attributes['last_child_id'])->first();
        $this->attributes['last_child'] = $l;

        return $this->attributes['last_child'];
    }

    /**
     * @return mixed
     * @deprecated
     */
    public function getSender1Attribute(): mixed
    {
        $this->attributes['sender1'] = $this->sender;
        return $this->attributes['sender1'];
    }

    /**
     * @return mixed
     * @deprecated
     */
    public function getChildrenCountAttribute(): mixed
    {
        $this->attributes['children_count'] = $this->children()->count();
        return $this->attributes['children_count'];
    }

    /**
     * @return mixed
     * @deprecated
     */
    public function getStatusAttribute(): mixed
    {
        $user = Auth::user();

        if ($this->attributes['user_receiver_id'] === $user->id)
            $this->attributes['status'] = $this->attributes['receiver_status'];
        else
            $this->attributes['status'] = $this->attributes['sender_status'];

        return $this->attributes['status'];
    }

    /**
     * @return mixed
     * @deprecated
     */
    public function getChatterAttribute(): mixed
    {
        $user = Auth::user();

        if ($this->attributes['user_sender_id'] === $user->id)
            $this->attributes['chatter'] = $this->receiver;
        else
            $this->attributes['chatter'] = $this->sender;

        return $this->attributes['chatter'];
    }

    /**
     * @param $query
     * @param $q
     * @return mixed
     * October 28, 2023
     */
    public function scopeSearch($query, $q): mixed
    {
        if (null !== $q && 0 !== stripos($q, 'id:')) {
            $query
                ->where('text', 'like', '%' . $q . '%');
        }

        return $query;
    }

}

