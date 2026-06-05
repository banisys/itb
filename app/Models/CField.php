<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Class CField
 * @package App
 */
class CField extends Model
{
    use UserActionsObserverableTrait;

    protected $table = 'api_cfields';
    protected $fillable = ['label', 'name', 'type', 'unit', 'values', 'status'];

    protected static $map_cfield_site = [
        'gsmarena' => [
            'screen_type' => 'display_type',
            'processor' => 'platform_cpu',
            'storage_storage_included' => 'memory_internal',
            'connectivity_usb' => 'comms_usb',
            'connectivity_wireless' => 'comms_wlan',
            'physical_battery' => 'battery_type',
        ],
    ];

    /**
     * @return BelongsToMany
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'api_category_cfield', 'cfield_id', 'category_id');
    }

    /**
     * @return BelongsToMany
     */
    public function categoriesWithPivot(): BelongsToMany
    {
        return $this->categories()->withPivot('ad');
    }

    /**
     * @return BelongsToMany
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'api_cfield_product', 'cfield_id', 'product_id');
    }

    /**
     * @param $value
     * @return mixed
     */
    public function getValuesAttribute($value): mixed
    {
        return json_decode($value);
    }

    /**
     * @param Model $parent
     * @param array $attributes
     * @param string $table
     * @param bool $exists
     * @param null $using
     * @return CFieldProduct|Pivot
     */
    public function newPivot(Model $parent, array $attributes, $table, $exists, $using = null): CFieldProduct|Pivot
    {
        if ($parent instanceof Product) {
            return new CFieldProduct($attributes);
        }

        return parent::newPivot($parent, $attributes, $table, $exists, $using);
    }

    /**
     * @return BelongsToMany
     */
    public function gCfields(): BelongsToMany
    {
        return $this->belongsToMany(GCfield::class, 'api_cfield_g_cfield', 'cfield_id', 'g_cfield_id');
    }

    public static function getData($data_source, $name)
    {
        $i = stripos($name, '_');
        $g = substr($name, 0, $i);
        $a = substr($name, $i + 1, strlen($name));
        if ($i && $g && $a && !isset($data_source[$g][$a])) {
            $i = stripos($name, '_', $i + 1);
            $g = substr($name, 0, $i);
            $a = substr($name, $i + 1, strlen($name));
        }
        return $data_source[$g][$a] ?? null;
    }

    /**
     * @param $data_source
     * @param $site
     * @param $cfield_name
     * @return int|null
     */
    public static function getValueFromMap($data_source, $site, $cfield_name)
    {

        $name = $cfield_name;
        if (isset(self::$map_cfield_site[$site][$cfield_name])) {
            $name = self::$map_cfield_site[$site][$cfield_name];
        }
        //<=============taheri
        if (in_array($name, ['gsmarena_main_final_camera_count', 'gsmarena_selfie_final_camera_count', 'gsmarena_main_final_camera_result', 'gsmarena_selfie_final_camera_result'])) {
            if (in_array('main', explode('_', $name))) {
                $indicator = 'main_camera_';
            } else {
                $indicator = 'selfie_camera_';
            }
            if (in_array('count', explode('_', $name))) {
                $type = 'count';
            } else {
                $type = 'normal';
            }
            $str_num_arr = [
                'single' => 1,
                'dual' => 2,
                'triple' => 3,
                'quad' => 4,
                'five' => 5,
            ];
            foreach (['single', 'dual', 'triple', 'quad', 'five'] as $str_count) {
                $data = self::getData($data_source, $indicator . $str_count);
                if ($data) {
                    if ($type === 'normal') {
                        return $data;
                    } else {
                        return $str_num_arr[$str_count];
                    }
                }
            }
        }
        //<=============taheri
        return self::getData($data_source, $name);
    }

}
