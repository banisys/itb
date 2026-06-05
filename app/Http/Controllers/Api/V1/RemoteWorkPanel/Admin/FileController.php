<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin;

use App\Events\ProductEvent;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\FileRequest;
use App\Repositories\Admin\FileRepository;
use App\Repositories\Admin\ProductRepository;
use Carbon\Carbon;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use function event;
use function response;

class FileController extends Controller
{
    /**
     * @var FileRepository
     */
    private FileRepository $file;

    /**
     * @var ProductRepository
     */
    private ProductRepository $product;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\File';

    public function __construct(
        FileRepository $fileRepository,ProductRepository $productRepository
    ) {
        $this->file = $fileRepository;
        $this->product = $productRepository;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('_list', $this->model_name);

        $files = $this->file;

        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;

        $files = $files->getPaginate($request->page_count ? $request->page_count : 8);
        $data = ['results' => $files->toArray(), 'query' => $query];
        $data['filters'] = [
            ['type' => 'select','title' => 'fileable_type','options' => [
                    ['value' => 'content','label' => 'محتوا'],
                    ['value' => 'product','label' => 'محصول']
                ]
            ]
        ];
        return response()->json($data, 200);
    }


    /**
     * @param FileRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(FileRequest $request): JsonResponse
    {
        $this->authorize('create', $this->model_name);
        $data = $request->only([
            'link', 'link_target', 'alt', 'title', 'rel', 'fileable_id',
            'fileable_type', 'ordering', 'slug'
        ]);

        // Get uploaded file
        $uploadedFile = $request->file('image');
        if(!$uploadedFile){
            return response()->json(['message' => 'please send image file'], 422);
        }

        $fileType = $data['fileable_type'];
        if($fileType === 'product'){
            // Get product
            $product = $this->product->getById($data['fileable_id']);
            if(!$product){
                return response()->json(['message' => 'product id is wrong'], 422);
            }
            $object = $product;
            // Get parent category
            $category = Helper::getTopParentCategory($object);

            // Upload image
            $now = new Carbon(Helper::toGregorian($object->created_at));
            $path = $category->slug . '/' . $now->format('Y') . '/' . $now->format('m'); // Ex: mobiles/2021/01
            $fileName = Helper::secureUpload($uploadedFile, 'public/' . $path);

            $data['path'] = $path . '/' . $fileName;

            // Create record in database
            $file = $this->file->store($data);
            if($data['fileable_type'] === 'product') {
                event(new ProductEvent($object, 'updated'));
                // Make thumbnails
                Helper::makeThumbnails('app/public/' . $path . '/' . $fileName, $this->file->sizes('product'));
            }

            // upload images to cdn
            Helper::copyFileFromPublicToCDN($file, true);

        }else if($fileType === 'content'){

            // Upload image
            $fileName = Helper::secureUpload($uploadedFile, 'public/content');


            // Create record in database
            $file = $this->file->store([
                'fileable_type' => 'content',
                'path' => 'content/' . $fileName,
                'link' => $data['link'],
                'link_target' => $data['link_target'],
                'alt' => $data['alt'],
                'title' => $data['title'],
                'rel' => $data['rel'],
            ]);


            // Make thumbnails
            Helper::makeThumbnails('app/public/content/' . $fileName, $this->file->sizes('content'));
        }else{
            $file = '';
        }

        return response()->json(['file' => $file, 'message' => 'file created successfully'], 200);
    }


    /**
     * @param FileRequest $request
     * @param string $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(FileRequest $request, string $id): JsonResponse
    {
        $this->authorize('update', $this->model_name);

        // Get request data
        $data = $request->only('link', 'link_target', 'alt', 'title', 'ordering', 'rel');

        // load model
        $file = $this->file->getById($id);


        if($file->fileable_type == 'product'){
            // Get product
            $product = $this->product->getById($file['fileable_id']);
            if(!$product){
                return response()->json(['message' => 'product id is wrong'], 422);
            }
            event(new ProductEvent($product, 'updated'));
        }
        $file->update($data);

        return response()->json(['message' => 'file updated successfully'], 200);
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
            $this->file->destroy($id);
            return response()->json(['message' => 'file deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'file not found!'], 422);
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
            $this->file->destroyAllSelected($request->ids);
            return response()->json(['message' => 'file deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'file not found!'], 422);
        }
    }
}
