<?php

namespace App\Models;

use App\Interfaces\IListModel;
use App\Lib\Traits\ModelFilterTrait;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * hadi
 * April 30, 2024
 * 12:30
 */
class SandboxSeller extends Seller implements IListModel
{

    use ModelFilterTrait;

	protected $table = 'sandbox_sellers';
	protected $appends = [];
	protected $fillable = [];

	public static $types = [
        'store' => 'Store',
        'file' => 'File',
	];
	public static $statuses = [
        'a' => 'Approved',
        'r' => 'Rejected',
        'p' => 'Pending',
	];
	public static $websites = [
        '0' => 'Without Site',
        '1' => 'Contains Site',
	];
	public static $enamads = [
        'h' => 'Has',
        'd' => 'Doesnt Have',
        'e' => 'Expired',
        'n' => 'Not Reviewed',
	];
	public static $coordinates =  [
        '0' => 'Doesnt Have',
        '1' => 'Has',
	];

	/**
	 * @return BelongsTo
	 *
	 * March 01, 2024
	 */
	public function user(): BelongsTo
	{
		return $this->belongsTo(SandboxUser::class, 'user_id');
	}

    public function scopeFilterUserType($query, $user_type)
    {
        return $query->where('type', $user_type);
    }

    public function scopeFilterUserActive($query, $user_active)
    {
        return $query
            ->whereHas('user', function ($query) use ($user_active){
                $query->filterActive($user_active);
            });
    }

}
