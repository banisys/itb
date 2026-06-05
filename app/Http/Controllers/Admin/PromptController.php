<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Models\Category;
use App\Models\ProductPrompt;
use Illuminate\Http\Request;

class PromptController extends AdminController
{
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            $prompts = ProductPrompt::with('categories')->paginate(50);

            return response($prompts);
        }

        $allcategories = Category::select('id', 'name', 'parent_id', '_lft', '_rgt')
            ->orderBy('ordering', 'asc')
            ->get()
            ->toTree();

        $allcategories->prepend(['id' => 'all', 'name' => 'همه دسته بندی ها']);

        return view('admin.sb-bots.prompts', [
            'user' => auth()->user(),
            'allcategories' => $allcategories
        ]);
    }

    public function store(Request $request)
    {
        $ordering = 3;
        if ($request->section === 'general' && $request->category_ids[0] === 'all') {
            $ordering = 1;
        } elseif ($request->section === 'general') {
            $ordering = 2;
        }

        $section = null;
        if ($request->section !== 'general') $section = $request->section;

        $prompt = ProductPrompt::updateOrCreate(
            [
                'id' => $request->id
            ],
            [
                'section' => $section,
                'text' => $request->text,
                'ordering' => $ordering
            ]
        );

        $prompt->categories()->detach();

        foreach ($request->category_ids as $categoryId) {
            if ($categoryId === 'all') {
                $prompt->all_categories = 1;
                $prompt->save();
                break;
            } else {
                $prompt->categories()->attach($categoryId);
            }
        }

        return response(['message' => 'done!']);
    }

    public function destroy(ProductPrompt $prompt)
    {
        $prompt->categories()->detach();
        $prompt->delete();

        return response(['message' => 'done!']);
    }

    public function test(Request $request)
    {
        $category = Category::find($request->category_id);

        $categoryIds = [$category->id, $category->parent_id];

        if ($request->section === 'all') {


            $promptsText = ProductPrompt::where('all_categories', 1)->orWhere(function ($q) use ($categoryIds) {
                $q->whereHas('categories', function ($q) use ($categoryIds) {

                    $q->whereIn('id', $categoryIds);
                });
            })->orderBy('ordering', 'asc')->get();

        } else {

            $promptsText = ProductPrompt::where(function ($q) {
                $q->where([
                    'all_categories' => 1,
                    'section' => null
                ]);
            })->orWhere(function ($q) use ($categoryIds) {

              

                $q->whereHas('categories', function ($q) use ($categoryIds) {

                    $q->whereIn('id', $categoryIds);
                })->where('section', null);
            })->orWhere(function ($q) use ($request) {
                $q->where([
                    'all_categories' => 1,
                    'section' => $request->section
                ]);
            })->orWhere(function ($q) use ($request, $categoryIds) {

                $q->whereHas('categories', function ($q) use ($categoryIds) {

                    $q->whereIn('id', $categoryIds);
                })->where('section', $request->section);
            })
                ->orderBy('ordering', 'asc')
                ->get();
        }


        $finalPrompt = '';
        foreach ($promptsText as $prompt)
            $finalPrompt .= $prompt['section'] . ": " . $prompt['text'] . "\n";


        // info($finalPrompt);


        return response(substr($this->mergeKeys($finalPrompt), 2));
    }

    private function mergeKeys($text)
    {
        $lines = explode("\n", trim($text));
        $data = [];

        foreach ($lines as $line) {
            if (strpos($line, ':') !== false) {
                list($key, $value) = explode(':', $line, 2);
                $key = trim($key);
                $value = trim($value);

                if (!isset($data[$key])) {
                    $data[$key] = [];
                }
                $data[$key][] = $value;
            } else {
                $data[] = $line;
            }
        }

        $result = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $result[] = $key . ': ' . implode(',', $value);
            } else {
                $result[] = $value;
            }
        }

        return implode("\n", $result);
    }
}
