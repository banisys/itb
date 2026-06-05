<?php

namespace App\Lib\Traits;

use App\Models\Setting;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

/**
 * Trait GetBrandTrait
 * @package App\Lib\Traits
 */
trait DestroyWidgetSettingTrait
{
    /**
     * @param $key
     * @param $item
     * @return void
     */
    private function removeImages($key, $item): void
    {
        if ($item) {
            $images = $item[$key]['alternatives'];
            foreach ($images as $image) {
                Storage::delete('public/' . $image);
            }
            Storage::delete('public/' . $item[$key]['main']);
        }
    }

    /**
     * @param $type
     * @param $request
     * @return Application|ResponseFactory|Response
     */
    private function destroyWidgetSetting($type, $request): Response|Application|ResponseFactory
    {
        $widget_setting = $this->getWidgetSetting($type);
        $setting = $widget_setting['setting'];
        $value = $widget_setting['value'] ?: [];
        if ($value) {
            if ($type === 'widget.shortcuts.category.brand') {
                $this->destroyImageShortcutsCategoryBrand($setting, $value, $request);
            } else if ($type === 'widget.mobile.slider.menu') {
                $this->destroyChangeMobileSliderMenu($setting, $value, $request);
            } else {
                Setting::where('name', $type)->delete();
            }
        }
        return response('done!', 200);
    }

    /**
     * @param $setting
     * @param $value
     * @param $request
     * @return void
     */
    private function destroyImageShortcutsCategoryBrand($setting, $value, $request): void
    {
        $related_key = array_search($request->category_id, array_column($value, 'category_id'));
        $item = $related_key !== false ? $value[$related_key] : null;
        $this->removeImages('desktop_image_file', $item);
        $this->removeImages('mobile_image_file', $item);
        unset($value[$related_key]);
        if (count($value)) {
            $setting->update([
                'value' => json_encode(array_values($value))
            ]);
        } else {
            $setting->delete();
        }
    }

    /**
     * @param $setting
     * @param $value
     * @param $request
     * @return void
     */
    private function destroyChangeMobileSliderMenu($setting, $value, $request): void
    {
        $related_key = array_search($request->category_id, array_column($value, 'category_id'));
        unset($value[$related_key]);
        if (count($value)) {
            $setting->update([
                'value' => json_encode(array_values($value))
            ]);
        } else {
            $setting->delete();
        }
    }
}
