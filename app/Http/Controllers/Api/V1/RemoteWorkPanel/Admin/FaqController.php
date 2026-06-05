<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin;

use App\Models\Faq;
use Exception;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Repositories\Admin\FaqRepository;
use Illuminate\Http\JsonResponse;


class FaqController extends Controller
{

    private string $model_name = 'App\Models\Faq';

    private FaqRepository $faq;

    public function __construct(FaqRepository $faq)
    {
        $this->faq = $faq;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('_list', $this->model_name);

        $faqs = $this->faq->getPaginate($request->page_count ? $request->page_count : 10);

        foreach ($faqs as $i => $faq) {
            $faq->correctAnswer();
        }

        return response()->json(['results' => $faqs],200);
    }


    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model_name);

        $this->faq->destroy($id);

        return response()->json([], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create',  $this->model_name);

        $data = $request->only('product_id', 'question', 'answer');
        $this->faq->store($data);

        $faqs = $this->faq->getProductFaqs($data['product_id']);

        return response()->json(['faqs' => $faqs],200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(Request $request, $id): JsonResponse
    {
        $this->authorize('update',  $this->model_name);

        $faq = $this->faq->getById($id);
        // Get request data

        $data = $request->only('question', 'answer');
        $faq->update([
            'question' => $data['question'],
            'answer' => $data['answer'],
        ]);

        $faqs = $this->faq->getProductFaqs($faq->product_id);

        return response()->json(['faqs' => $faqs], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroyAll(Request $request): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->faq->destroyAllSelected($request->ids);
            return response()->json(['message' => 'faq deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'faq not found!'], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function fetchAll(Request $request): JsonResponse
    {
        $faqs = $this->faq->getProductFaqs($request->product_id);

        return response()->json($faqs, 200);
    }
}
