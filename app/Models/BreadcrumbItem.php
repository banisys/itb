<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BreadcrumbItem extends Model
{

    /**
     * @param $value
     * @return void
     */
    public function setNameAttribute($value): void
    {
		$this->attributes['name'] = $value;
	}

    /**
     * @param $value
     * @return void
     */
    public function setIconAttribute($value): void
    {
		$this->attributes['icon'] = $value;
	}

    /**
     * @param $value
     * @return void
     */
    public function setTitleAttribute($value): void
    {
		$this->attributes['title'] = $value;
	}

    /**
     * @param $value
     * @return void
     */
    public function setLinkAttribute($value): void
    {
		$this->attributes['link'] = $value;
	}

}
