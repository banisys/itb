<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin\Products;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\CategoryRequest;
use App\Repositories\Admin\CategoryRepository;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    /**
     * @var CategoryRepository
     */
    private CategoryRepository $category;

    /**
     * @var string
     */
    private string $model_name = 'Category';

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->category = $categoryRepository;
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('list-'.$this->model_name);

        $filters = [
            ['title' => 'name', 'type' => 'input']
        ];
        $categories = $this->category;

        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;

        $categories = $categories->getPaginate($request->page_count ? $request->page_count : 10);
        $data = ['results' => $categories->toArray(),'query' => $query];
        if(!$request->only_data) {
            $data['filters'] = $filters;
        }
        return response()->json($data,200);
    }


    /**
     * @param CategoryRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(CategoryRequest $request): JsonResponse
    {
        $this->authorize('create-'.$this->model_name);

        $data = $request->only([
            'status','name','seo_title','seo_meta_description',
            'slug','page_up_title','page_down_title',
            'structure_data','parent_id'
        ]);
        $category = $this->category->store($data);
        return response()->json(['id' => $category->id,'message' => 'category created successfully'],200);
    }


    /**
     * @param string $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function show(string $id): JsonResponse
    {
        $this->authorize('view-'.$this->model_name);

        return response()->json([
            'category' => $id > 0 ? $this->category->getById($id) : (object) [
                'name' => '',
                'seo_title' => '',
                'seo_meta_description' => '',
                'page_up_title' => '',
                'page_down_title' => '',
                'structure_data' => '',
                'status' => false,
            ],
            'categories' => $this->category->getMainCategories($id)->toArray()
        ],200);
    }


    /**
     * @param CategoryRequest $request
     * @param string $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(CategoryRequest $request, string $id): JsonResponse
    {
        $this->authorize('update-'.$this->model_name);

        $data = $request->only([
            'status','name','seo_title','seo_meta_description',
            'page_up_title','page_down_title',
            'structure_data','parent_id'
        ]);
        if($request->ids){
            $this->category->updateAllByIds($request->ids,$data);
        }else{
            $this->category->update($id,$data);
        }
        return response()->json(['message' => 'category updated successfully'],200);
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
        $this->authorize('delete-'.$this->model_name);

        try {
            $this->category->destroy($id);
            return response()->json(['message' => 'category deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'category not found!'], 422);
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
        $this->authorize('delete-'.$this->model_name);

        try {
            $this->category->destroyAllSelected($request->ids);
            return response()->json(['message' => 'categories deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'categories not found!'], 422);
        }
    }

}
