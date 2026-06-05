<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Class SandboxUser
 * @package App\Models
 *
 * March 01, 2024
 */
class SandboxUser extends User
{

	protected $table = 'sandbox_users';
	protected $appends = [];
	protected $fillable = [];

	public static $actives = [
        '0' => 'Blocked',
        '1' => 'Active',
        '2' => 'Pending',
	];
	public static $genders = [
        'male' => 'Male',
        'female' => 'Female',
	];

	/**
	 * @return HasOne
	 *
	 * March 01, 2024
	 */
	public function seller(): HasOne
	{
		return $this->hasOne(SandboxSeller::class, 'user_id');
	}

    /**
     * @return HasOne
     *
     * March 02, 2024
     */
    public function bot(): HasOne
    {
        return $this->hasOne(SandboxBot::class, 'user_id');
    }

    public function scopeFilterActive($query, $active)
    {
        return $query->where('active', $active);
    }

    /**
     * @return HasOne
     */
    public function AdminNote(): HasOne
    {
        return $this->hasOne(AdminNote::class, 'user_id');
    }

}
