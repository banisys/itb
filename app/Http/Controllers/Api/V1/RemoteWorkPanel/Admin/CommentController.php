<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\CommentRequest;
use App\Http\Requests\Admin\RemoteWorkPanel\ProductRequest;
use App\Models\Comment;
use App\Models\Product;
use App\Repositories\Admin\CommentRepository;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{

    /**
     * @var ProductRepository
     */
    private CommentRepository $comment;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\Comment';

    public function __construct(CommentRepository $commentRepository)
    {
        $this->comment = $commentRepository;
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('_list',$this->model_name);

        $filters = [
            ['title' => 'name', 'type' => 'input']
        ];
        $comments = $this->comment;

        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;

        $comments = $comments->getPaginate($request->page_count ? $request->page_count : 10);
        $data = ['results' => $comments->toArray(),'query' => $query];
        if(!$request->only_data) {
            $data['filters'] = $filters;
        }
        return response()->json($data,200);
    }


    /**
     * @param ProductRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(ProductRequest $request): JsonResponse
    {
        $this->authorize('create', $this->model_name);

        $data = $request->only([
            'status', 'name', 'seo_title', 'seo_meta_description',
            'slug', 'page_up_title', 'page_down_title',
            'structure_data', 'parent_id'
        ]);
        $product = $this->product->store($data);
        return response()->json(['id' => $product->id, 'message' => 'product created successfully'], 200);
    }


    /**
     * @param string $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function show(string $id, Request $request): JsonResponse
    {
        $this->authorize('view', $this->model_name);

        $filters = [
            ['title' => 'name', 'type' => 'input']
        ];
        $comments = $this->comment;

        // $request->commentable_type = 'product';
        // $request->commentable_id = $id;

        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;

        $comments = $comments->getPaginate($request->page_count ? $request->page_count : 10);
        $data = ['results' => $comments->toArray(), 'query' => $query];
        if (!$request->only_data) {
            $data['filters'] = $filters;
        }
        $data['product'] = Product::find($id);



        return response()->json($data, 200);
    }


    /**
     * @param ProductRequest $request
     * @param string $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(CommentRequest $request, string $id): JsonResponse
    {
        $this->authorize('update',$this->model_name);

        $data = $request->only([
            'status','name'
        ]);
        if($request->ids){
            $this->comment->updateAllByIds($request->ids,$data);
        }else{
            $this->comment->update($id,$data);
        }
        return response()->json(['message' => 'comment updated successfully'],200);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy(int $id): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->product->destroy($id);
            return response()->json(['message' => 'product deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'product not found!'], 422);
        }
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
            $this->product->destroyAllSelected($request->ids);
            return response()->json(['message' => 'product deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'product not found!'], 422);
        }
    }
}
