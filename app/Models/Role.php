<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Role
 * @package App\Models
 */
class Role extends Model
{

    protected $connection = 'mysql';
    protected $table = 'api_roles';
    protected $fillable = ['name', 'description', 'permissions', 'is_operator', 'is_sales_expert'];

    /**
     * @return HasMany
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return HasMany
     */
    public function activeUsers(): HasMany
    {
        return $this->users()->where('active', 1);
    }

    /**
     * @return HasMany
     */
    public function blockUsers(): HasMany
    {
        return $this->users()->where('active', 0);
    }





    /**
     * @param $value
     * @return mixed
     */
    public function getPermissionsAttribute($value): mixed
    {
        return json_decode($value, true);
    }

    public function setPermissionsAttribute($val)
    {
        $this->attributes['permissions'] = json_encode($val);
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeSalesExpert($query): mixed
    {
        return $query->where('is_sales_expert', 1);
    }

}
