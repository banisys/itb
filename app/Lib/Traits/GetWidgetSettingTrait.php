<?php

namespace App\Lib\Traits;

use App\Models\ApiSetting;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Facades\URL;

/**
 * Trait GetBrandTrait
 * @package App\Lib\Traits
 */
trait GetWidgetSettingTrait
{
    /**
     * @param $type
     * @return array
     */
    private function getWidgetSetting($type): array //
    {
        $setting = Setting::where('name', $type)->first();
        $value = $setting ? json_decode($setting->value, true) : null;
        if ($value) {
            if ($type === 'widget.image.shortcuts.category.brand') {
                $value = $this->changeImageShortcutsCategoryBrand($value);
            }
            if ($type === 'widget.mobile.slider.menu') {
                $value = $this->changeMobileSliderMenu($value);
            }
            //....
        }
        return [
            'setting' => $setting,
            'value' => $value,
        ];
    }

    private function changeMobileSliderMenu($value): array
    {
        foreach ($value as $key => $item) {
            $category = Category::find($item['id']);
            $value[$key]['name'] = $category->name;
        }
        $value = collect($value);
        return $value->sortBy('ordering')->values()->toArray();
    }

    private function changeImageShortcutsCategoryBrand($value)
    {
        foreach ($value as $key => $item) {
            $item['direction'] = URL::to('/') . '/' . 'storage/';
        }
        return $value;
    }
}
