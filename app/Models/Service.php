<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Service
 * @package App\Models
 *
 * March 01, 2024
 */
class Service extends Model
{

	public static $types = [
		['label' => 'پنل', 'value' => 'p'],
		['label' => 'بنر', 'value' => 'b'],
		['label' => 'آی تی تخفیف', 'value' => 'i'],
		['label' => 'اسلایدر', 'value' => 's'],
	];
	public static $actives = [
		['label' => 'فعال', 'value' => 'a'],
		['label' => 'غیر فعال', 'value' => 'u'],
		['label' => 'بدون سرویس', 'value' => 'na'],
	];

}
