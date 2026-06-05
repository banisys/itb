<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Collaboration
 * @package App\Models
 * November 11, 2023
 */
class Collaboration extends Model
{

    use HasFactory;

    protected $table = 'api_collaborations';
    
    protected $fillable = [
        'user_id', 'membership', 'banner', 'it_takhfif', 'slider', 'total_service'
    ];

    /**
     * @return string
     * November 11, 2023
     */
    public function getMembershipHumanAttribute()
    {
        return Helper::daysToHuman($this->attributes['membership']);
    }

    /**
     * @return string
     * November 11, 2023
     */
    public function getBannerHumanAttribute()
    {
        return Helper::daysToHuman($this->attributes['banner']);
    }

    /**
     * @return string
     * November 11, 2023
     */
    public function getItTakhfifHumanAttribute()
    {
        return Helper::daysToHuman($this->attributes['it_takhfif']);
    }

    /**
     * @return string
     * November 11, 2023
     */
    public function getSliderHumanAttribute()
    {
        return Helper::daysToHuman($this->attributes['slider']);
    }

    /**
     * @return string
     * November 11, 2023
     */
    public function getTotalServiceHumanAttribute()
    {
        return Helper::daysToHuman($this->attributes['total_service']);
    }

}
