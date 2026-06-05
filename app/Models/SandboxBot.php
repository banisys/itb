<?php

namespace App\Models;

use App\Interfaces\IListModel;
use App\Lib\Traits\ModelFilterTrait;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * hadi
 * April 30, 2024
 * 11:28
 */
class SandboxBot extends Bot implements IListModel
{

    use ModelFilterTrait;

    protected $table = 'sandbox_bots';
    protected $appends = [];
    protected $fillable = [
        'user_id',
        'currency',
        'period',
        'selector',
        'cms',
        'status',
        'active',
        'comment',
        'created_at',
        'updated_at',
        'clean_up',
        'selector_type',
        'attr',
        'stock_selector',
        'stock_selector_type',
        'stock_attr',
        'fake_bot'
    ];
    public static array $statuses = [
        'a' => 'Approved',
        'r' => 'Rejected',
        'p' => 'Pending',
        'na' => 'No Bot',
    ];
    public static array $actives = [
        '0' => 'Not Active',
        '1' => 'Active',
    ];
    public static array $csrs = [
        '0' => 'Doesnt Have',
        '1' => 'Has',
    ];
    public static array $cmses = [
        'wordpress' => 'Wordpress',
        'opencart' => 'Opencart',
        'prestashop' => 'Prestashop',
        'other' => 'Other',
    ];

    /**
     * @return BelongsTo
     *
     * hadi
     * April 30, 2024
     * 11:28
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(SandboxUser::class, 'user_id');
    }

    /**
     * @param $query
     * @param $q
     * @return mixed
     *
     * hadi
     * April 30, 2024
     * 11:28
     */
    public function scopeSearch($query, $q): mixed
    {
        if (0 === stripos($q, 'id:')) {
            $query->where('id', trim(substr($q, 3)));
        }

        return $query;
    }

    /**
     * @return MorphToMany
     *
     * hadi
     * April 30, 2024
     * 11:28
     */
    public function AdminNotes(): MorphToMany
    {
        return $this->morphToMany(AdminNote::class, 'noteable');
    }

}
