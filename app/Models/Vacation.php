<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Vacation
 * @package App\Models
 */
class Vacation extends Model
{

    protected $table = 'api_vacations';
    protected $fillable = ['year', 'month', 'vacations'];
    protected $casts = ['vacations' => 'array'];


    /*public function getVacationsAttribute($value): mixed
    {
        return json_decode($value, true);
    }

    public function setVacationsAttribute($value)
    {
        $this->attributes['vacations'] = json_encode($value);
    }*/

}
