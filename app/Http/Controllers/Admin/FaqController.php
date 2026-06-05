<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;


class FaqController extends AdminController
{

    protected $model = 'App\Models\Faq';
    protected $route = 'admin.faqs';


    /**
     * @param Request $request
     * @return mixed
     */
    public function index(Request $request): mixed
    {
        $product_id = (int)$request->input('product_id');
        $category_id = (int)$request->input('category_id');


        $per_page = Setting::get('back.perpage', 20);

        $faqs = Faq::where(function ($query) use ($product_id) {
            if ($product_id) {
                $query->where('product_id', $product_id);
            }
        })
            ->where(function ($query) use ($category_id) {
                if ($category_id) {
                    $query->where('category_id', $category_id);
                }
            })
            ->orderBy('id', 'asc')
            ->paginate($per_page);

        foreach ($faqs as $i => $faq) {
            $faq->correctAnswer();
        }

        return $faqs;
    }


    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);

        Faq::findOrFail($id)->delete();

        return response()->json([], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create',  $this->model);

        // Get request data
        $data = $request->only('product_id', 'question', 'answer');


        $faq = Faq::create($data);


        return response()->json(['faq' => $faq], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update',  $this->model);

        if ($id == 0) {
            $data = $request->only('product_id', 'question', 'answer');
            Faq::create($data);
        } else {
            $faq = Faq::findOrfail($id);
            // Get request data
            $data = $request->only('question', 'answer');
            $faq->update([
                'question' => $data['question'],
                'answer' => $data['answer'],
            ]);
        }


        return response()->json([], 200);
    }

}
