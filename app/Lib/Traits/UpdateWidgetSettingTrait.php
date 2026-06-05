<?php

namespace App\Lib\Traits;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Trait GetBrandTrait
 * @package App\Lib\Traits
 */
trait UpdateWidgetSettingTrait
{
    protected array $desktop_sizes =
        [

            [
                'key' => 'lg-el-xx',
                'size' => 301,
                'sizes' => [
                    '1x' => 1,
                    '1.5x' => 1.5,
                    '2x' => 2,
                ],
            ],
            [
                'key' => 'xl',
                'size' => 274,
                'sizes' => [
                    '1x' => 1,
                    '1.5x' => 1.5,
                    '2x' => 2,
                ],
            ],
        ];
    protected array $mobile_sizes =
        [
            [
                'key' => 'tm',
                'size' => 334,
                'sizes' => [
                    '1x' => 1,
                    '1.5x' => 1.5,
                    '2x' => 2,
                    '2.5x' => 2.5,
                    '3x' => 3,
                ],
            ],
            [
                'key' => 'sm',
                'size' => 540,
                'sizes' => [
                    '1x' => 1,
                    '1.5x' => 1.5,
                    '2x' => 2,
                    '2.5x' => 2.5,
                    '3x' => 3,
                ],
            ],

            [
                'key' => 'md',
                'size' => 720,
                'sizes' => [
                    '1x' => 1,
                    '1.5x' => 1.5,
                    '2x' => 2,
                    '2.5x' => 2.5,
                    '3x' => 3,
                ],
            ],
        ];


    /**
     * @param $type
     * @param $request
     * @return Response|Application|ResponseFactory
     * @throws ValidationException
     */
    private function updateWidgetSetting($type, $request): Response|Application|ResponseFactory
    {
        if ($type === 'widget.popular.products') {
            return $this->updatePopularProducts($request, $type);
        }
        if ($type === 'widget.image.shortcuts.category.brand') {
            return $this->updateImageShortcutsCategoryBrand($request, $type);
        }
        if ($type === 'widget.mobile.slider.menu') {
            return $this->updateMobileSliderMenu($request, $type);
        }
        return response(['message' => 'عدم تطبیق اطلاعات!'], 403);
    }

    /*************************/
    /**
     * @param $request
     * @param $type
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    private function updatePopularProducts($request, $type): Response|Application|ResponseFactory
    {
        $validator = Validator::make($request->all(), [
            'pinned_count' => ['required', 'numeric'],
            'pinned_items_count' => ['required', 'numeric'],
            'unpinned_count' => ['required', 'numeric'],
            'unpinned_items_count' => ['required', 'numeric'],
            'pinned_selected_categories' => ['required'],
            'unpinned_selected_categories' => ['required'],
        ]);
        $validator->validate();
        function checkValues($values): array
        {
            $final_values = [];
            foreach ($values as $value) {
                $final_values[] =
                    [
                        'id' => $value['id'],
                        'name' => $value['name'],
                        'label' => $value['label'] ?? $value['name'],
                        'ordering' => $value['ordering'] ?? 0
                    ];
            }
            return $final_values;
        }

        $setting = Setting::where('name', $type)->first();
        $data = [
            'pinned_count' => $request->pinned_count,
            'unpinned_count' => $request->unpinned_count,
            'pinned_items_count' => $request->pinned_items_count,
            'unpinned_items_count' => $request->unpinned_items_count,
            'pinned_selected_categories' => checkValues($request->pinned_selected_categories),
            'unpinned_selected_categories' => checkValues($request->unpinned_selected_categories),
        ];
        if ($setting) {
            Setting::where('name', $type)->update(['value' => json_encode($data)]);
        } else {
            Setting::create([
                'name' => $type,
                'value' => json_encode($data)
            ]);
        }
        return response(['message' => 'done'], 200);
    }

    /**
     * @param $request
     * @param $type
     * @return \Illuminate\Foundation\Application|Response|Application|ResponseFactory
     * @throws ValidationException
     */
    private function updateMobileSliderMenu($request, $type): \Illuminate\Foundation\Application|Response|Application|ResponseFactory
    {
        Validator::make($request->all(), [
            "id" => ['required', 'numeric'],
            "ordering" => ['required', 'numeric'],
            "icon" => ['required'],
        ])->validate();
        $widget_setting = $this->getWidgetSetting($type);
        $setting = $widget_setting['setting'];
        $value = $widget_setting['value'] ?: [];
        $value[] = $request->all();
        $setting ? $setting->update(['value' => json_encode($value)]) : Setting::create([
            'name' => $type,
            'value' => json_encode($value)
        ]);
        return response(['message' => 'done'], 200);
    }

    /**
     * @param $request
     * @param $type
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    private function updateImageShortcutsCategoryBrand($request, $type): Response|Application|ResponseFactory
    {
        $validator = Validator::make($request->all(), [
            'mobile_image_file' => ['nullable',],
            'desktop_image_file' => ['nullable',],
            'color' => [
                'required',
                Rule::notIn(['undefined', 'null']),
            ],
            'brand_id' => [
                'nullable',
                Rule::notIn(['undefined', 'null']),
            ],
            'category_id' => [
                'required',
                Rule::notIn(['undefined', 'null']),
            ]
        ]);
        $category_id = $request->category_id;
        //<==
        $type = str_replace('-', '.', $type);
        $widget_setting = $this->getWidgetSetting($type);
        $setting = $widget_setting['setting'];
        $value = $widget_setting['value'] ?: [];
        //<==
        $related_key = array_search($category_id, array_column($value, 'category_id'));
        $validator->sometimes('desktop_image_file', 'required', function ($related_key) {
            return $related_key === false;
        });
        $validator->sometimes('mobile_image_file', 'required', function ($related_key) {
            return $related_key === false;
        });
        $validator->validate();
        $setting = $setting ? $setting : Setting::create
        ([
            'name' => $type,
            'value' => json_encode([]),
        ]);

        $item = $related_key !== false ? $value[$related_key] : null;
        $mobile_image_file = $item ? $item['mobile_image_file'] : '';
        $desktop_image_file = $item ? $item['desktop_image_file'] : '';
        /********delete-related-files*******/
        function removeImages($key, $item): void
        {
            if ($item) {
                $options = $item[$key]['alternatives'];
                foreach ($options as $option) {
                    if (is_array($option)) {
                        foreach ($option as $image) {
                            Storage::delete('public/' . $image);
                        }
                    } else {
                        Storage::delete('public/' . $option);
                    }
                }
                Storage::delete('public/' . $item[$key]['main']);
            }
        }

        /********upload-related-files*******/
        if ($request->hasFile('mobile_image_file')) {
            removeImages('mobile_image_file', $item);
            $mobile_image_file = $this->storeClassicFile
            (
                'app/public/shortcuts/',
                $request->file('mobile_image_file'),
                'shortcuts/',
                $setting->id,
                'setting',
                'fixed-relative',
                $this->mobile_sizes,
                true,
                false
            );
        }
        if ($request->hasFile('desktop_image_file')) {
            removeImages('desktop_image_file', $item);
            $desktop_image_file = $this->storeClassicFile
            (
                'app/public/shortcuts/',
                $request->file('desktop_image_file'),
                'shortcuts/',
                $setting->id,
                'setting',
                'fixed-relative',
                $this->desktop_sizes,
                true,
                false
            );
        }
        /********update-data*******/
        $category = Category::find($request->category_id);
        $brand = Brand::find($request->brand_id);
        $data = [
            'mobile_image_file' => $mobile_image_file,
            'desktop_image_file' => $desktop_image_file,
            'color' => $request->color,
            'ordering' => $request->ordering,
            'brand_id' => $request->brand_id,
            'category_id' => $request->category_id,
            'category_name' => $category ? $category->name : '',
            'brand_name' => $brand ? $brand->page_title : '',
        ];

        if ($related_key !== false) {
            $value[$related_key] = $data;
        } else {
            $value[] = $data;
        }
        $setting->update([
            'value' => json_encode($value)
        ]);
        return response(['message' => 'done'], 200);
    }
}
