<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Events\ProductEvent;
use App\Models\Guaranty;
use App\Helpers\Helper;
use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\FileRequest;
use App\Http\Controllers\AdminController;
use App\Models\File;
use App\Models\Module;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class FileController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\File';
    protected $route = 'admin.files';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));


        $q = $request->input('q', null);
        $fileable_type = $request->input('fileable_type', null);
        $fileable_id = $request->input('fileable_id', null);
        $per_page = Setting::get('back.perpage', 20);


        if (!$fileable_id) {
            $col = 'id';
            $dir = 'desc';
        }

        $files = File::where(function ($query) use ($q) {
            if ($q !== null) {
                if (stripos($q, 'id:') === 0) {
                    $query->where('id', (int)substr($q, 3));
                } else {
                    $query
                        ->orWhere('path', 'like', '%' . $q . '%')
                        ->orWhere('title', 'like', '%' . $q . '%')
                        ->orWhere('alt', 'like', '%' . $q . '%');
                }
            }
        })
            ->where(function ($query) use ($fileable_type, $fileable_id) {
                if ($fileable_type !== null) {
                    if ($fileable_type == 'seller') {
                        $query
                            ->orWhere(function ($query) use ($fileable_id) {
                                $query
                                    ->where('fileable_type', 'seller')
                                    ->where('fileable_id', $fileable_id)
                                    ->where('ordering', '!=', 3);
                            })
                            ->orWhere(function ($query) use ($fileable_id) {
                                $fileable_id = Seller::find($fileable_id)->user_id;
                                $query
                                    ->where('fileable_type', 'user')
                                    ->where('fileable_id', $fileable_id);
                            });
                    } else {
                        $query->where('fileable_type', $fileable_type);
                    }
                }
            })
            ->where(function ($query) use ($fileable_type, $fileable_id) {
                if ($fileable_id !== null) {
                    if ($fileable_type != 'seller') {
                        $query->where('fileable_id', $fileable_id);
                    }
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);


        foreach ($files as $i => $file) {
            $file->created_at_fa;
            $file->url;
        }


        if ($request->wantsJson()) {
            return $files;
        }


        return view($this->route . '.index', compact('files'),
            [
                'user' => Auth::user(),
            ])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }

    /**
     * @param FileRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(FileRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $file = File::findOrFail($id);

        // Get request data
        $data = $request->only('link', 'link_target', 'alt', 'title', 'ordering', 'rel');

        if($file->fileable_type == 'product'){
            $product = Product::findOrFail($file->fileable_id);
            if($product){
                event(new ProductEvent($product, 'updated'));
            }
        }
        // Update object
        $file->update($data);


        return response()->json([], 201);
    }


    /**
     * @param FileRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(FileRequest $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        $method = 'store' . ucfirst($request->input('fileable_type'));


        if (method_exists($this, $method)) {
            return $this->$method($request);
        }

        return response()->json('Method ' . $method . ' not exists!', 500);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);

        // Get file
        $file = File::findOrFail($id);
        $info = pathinfo($file->path);

        // Delete file from disk
        foreach (File::$sizes[$file->fileable_type] as $prefix => $size) {
            // delete original image and webp image
            Storage::delete('public/' . $file->path);
            Storage::delete('public/' . str_replace('.' . $info['extension'], '.webp', $file->path));

            // delete thumbnails image and webp
            Storage::delete('public/' . str_replace('.' . $info['extension'], '-' . $prefix . '.' . $info['extension'],
                    $file->path));
            Storage::delete('public/' . str_replace('.' . $info['extension'], '-' . $prefix . '.webp',
                    $file->path));
        }

        // Delete file from database
        $file->delete();


        return response()->json([], 200);
    }

    /**
     * @param FileRequest $request
     * @return JsonResponse
     */
    protected function storeProduct(FileRequest $request): JsonResponse
    {
        // Get request data
        $data = $request->only('link', 'link_target', 'alt', 'title', 'rel', 'fileable_id',
            'fileable_type', 'ordering', 'slug');


        // Get product
        $product = Product::findOrFail($data['fileable_id']);

        // Get parent category
        $category = Helper::getTopParentCategory($product);


        // Get uploaded file
        $uploadedFile = $request->file('image');


        // Upload image
        $now = new Carbon(Helper::toGregorian($product->created_at));
        $path = $category->slug . '/' . $now->format('Y') . '/' . $now->format('m'); // Ex: mobiles/2021/01
        $fileName = Helper::secureUpload($uploadedFile, 'public/' . $path);


        // Create record in database
        $file = File::create([
            'fileable_id' => $product->id,
            'fileable_type' => 'product',
            'path' => $path . '/' . $fileName,

            'link' => $data['link'],
            'link_target' => $data['link_target'],
            'alt' => $data['alt'],
            'title' => $data['title'],
            'ordering' => $data['ordering'],
            'rel' => $data['rel'],
        ]);

        event(new ProductEvent($product, 'updated'));
        // Make thumbnails
        Helper::makeThumbnails('app/public/' . $path . '/' . $fileName, File::$sizes['product']);


        // upload images to cdn
        Helper::copyFileFromPublicToCDN($file, true);


        return response()->json([], 200);
    }

    /**
     * @param FileRequest $request
     * @return JsonResponse
     */
    protected function storeGuaranty(FileRequest $request): JsonResponse
    {
        // Get request data
        $data = $request->only('link', 'link_target', 'alt', 'title', 'rel', 'fileable_id',
            'fileable_type');

        $guaranty = Guaranty::findOrFail($data['fileable_id']);
        $file = $request->file('image');

        /*$fileName = $file->getClientOriginalName();$fileExt = $file->getClientOriginalExtension();$fileMime = $file->getClientMimeType();*/

        // Upload image
        $fileName = Helper::secureUpload($file, 'public/guaranties');

        // Create record in database
        File::create([
            'fileable_id' => $guaranty->id,
            'fileable_type' => 'guaranty',
            'path' => 'guaranties/' . $fileName,

            'link' => $data['link'],
            'link_target' => $data['link_target'],
            'alt' => $data['alt'],
            'title' => $data['title'],
            'ordering' => 0,
            'rel' => $data['rel'],
        ]);

        // Make thumbnails
        Helper::makeThumbnails('app/public/guaranties/' . $fileName, File::$sizes['guaranty']);

        return response()->json([], 200);
    }

    /**
     * @param FileRequest $request
     * @return JsonResponse
     */
    protected function storeCategory(FileRequest $request): JsonResponse
    {
        // Get request data
        $data = $request->only('link', 'link_target', 'alt', 'title', 'rel', 'fileable_id',
            'fileable_type', 'ordering');

        $category = Category::findOrFail($data['fileable_id']);
        $file = $request->file('image');

        /*$fileName = $file->getClientOriginalName();$fileExt = $file->getClientOriginalExtension();$fileMime = $file->getClientMimeType();*/

        // Upload image
        $fileName = Helper::secureUpload($file, 'public/categories');

        // Create record in database
        File::create([
            'fileable_id' => $category->id,
            'fileable_type' => 'category',
            'path' => 'categories/' . $fileName,

            'link' => $data['link'],
            'link_target' => $data['link_target'],
            'alt' => $data['alt'],
            'title' => $data['title'],
            'ordering' => $data['ordering'],
            'rel' => $data['rel'],
        ]);

        // Make thumbnails
        Helper::makeThumbnails('app/public/categories/' . $fileName, File::$sizes['category']);

        return response()->json([], 200);
    }

    /**
     * @param FileRequest $request
     * @return JsonResponse
     */
    protected function storeModule(FileRequest $request): JsonResponse
    {
        if ($request->hasFile("image")) {
            $data = $request->file("image");
            if ($data->getClientOriginalExtension() === 'jpg') {
                $im = imagecreatefromjpeg($data);
                $rgb = imagecolorat($im, 0, 0);
                $colors = imagecolorsforindex($im, $rgb);
                $request['rgb'] = 'rgb(' . $colors['red'] . ',' . $colors['green'] . ',' . $colors['blue'] . ')';
//                $request->request->add(['rgb' => 'rgb(' . $colors['red'] . ',' . $colors['green'] . ',' . $colors['blue'] . ')']);
            }
        }


        // Get request data
        $data = $request->only('link','rgb', 'link_target', 'alt', 'title', 'rel', 'fileable_id',
            'fileable_type', 'ordering');

        $module = Module::findOrFail($data['fileable_id']);


        $file = $request->file('image');

        // Upload image
        $fileName = Helper::secureUpload($file, 'public/banners');

        // if file exists then change image else create an new one
        $fileRecord = File::where('fileable_type', 'module')
            ->where('fileable_id', $module->id)->first();
        if (($module->widget && $module->widget->widgettype->name === 'slideshow') || !$fileRecord) {
            // Create record in database
            File::create([
                'fileable_id' => $module->id,
                'fileable_type' => 'module',
                'path' => 'banners/' . $fileName,
                'rgb' => $data['rgb'],
                'link' => $data['link'],
                'link_target' => $data['link_target'],
                'alt' => $data['alt'],
                'title' => $data['title'],
                'ordering' => 0,
                'rel' => $data['rel'],
            ]);
        } else {
            $fileRecord->path = 'banners/' . $fileName;
            $fileRecord->save();
        }

        // Make thumbnails
        $fileExt = $file->getClientOriginalExtension();
        if ($fileExt !== 'gif') {
            // slideshow
            if ($module->widget && $module->widget->widgettype->name === 'slideshow') {
                Helper::makeThumbnails('app/public/banners/' . $fileName, File::$sizes['slideshow']);
            } else {
                Helper::makeThumbnails('app/public/banners/' . $fileName, File::$sizes['module']);
            }
        }

        return response()->json([], 200);
    }

    /**
     * @param FileRequest $request
     * @return JsonResponse
     */
    protected function storeSeller(FileRequest $request): JsonResponse
    {
        // Get request data
        $data = $request->only('link', 'link_target', 'alt', 'title', 'rel', 'fileable_id',
            'fileable_type', 'ordering');


        $seller = Seller::findOrFail($data['fileable_id']);

        // For user
        if ($data['ordering'] == 0) {
            $fileable_id = $seller->user_id;
            return $this->storeUser($request, $fileable_id);
        }

        $file = $request->file('image');


        // Upload image
        $fileName = Helper::secureUpload($file, 'public/sellers');


        // Create record in database
        File::create([
            'fileable_id' => $seller->id,
            'fileable_type' => 'seller',
            'path' => 'sellers/' . $fileName,

            'link' => $data['link'],
            'link_target' => $data['link_target'],
            'alt' => $data['alt'],
            'title' => $data['title'],
            'ordering' => $data['ordering'],
            'rel' => $data['rel'],
        ]);


        // Make thumbnails
        Helper::makeThumbnails('app/public/sellers/' . $fileName, File::$sizes['seller']);


        return response()->json([], 200);
    }

    /**
     * @param FileRequest $request
     * @param null $fileable_id
     * @return JsonResponse
     */
    protected function storeUser(FileRequest $request, $fileable_id = null): JsonResponse
    {
        // Get request data
        $data = $request->only('link', 'link_target', 'alt', 'title', 'rel', 'fileable_id',
            'fileable_type', 'ordering');

        $user_id = $fileable_id ? $fileable_id : $request->input('fileable_id');
        $user = User::findOrFail($user_id);
        $file = $request->file('image');

        // Upload image
        $fileName = Helper::secureUpload($file, 'public/users');

        // Create record in database
        File::create([
            'fileable_id' => $user->id,
            'fileable_type' => 'user',
            'path' => 'users/' . $fileName,

            'link' => $data['link'],
            'link_target' => $data['link_target'],
            'alt' => $data['alt'],
            'title' => $data['title'],
            'ordering' => $data['ordering'],
            'rel' => $data['rel'],
        ]);

        // Make thumbnails
        Helper::makeThumbnails('app/public/users/' . $fileName, File::$sizes['user']);

        return response()->json([], 200);
    }

    /**
     * @param FileRequest $request
     * @return JsonResponse
     */
    protected function storeContent(FileRequest $request): JsonResponse
    {
        // Get request data
        $data = $request->only('link', 'link_target', 'alt', 'title', 'rel', 'fileable_id',
            'fileable_type', 'ordering');

        $file = $request->file('image');

        // Upload image
        $fileName = Helper::secureUpload($file, 'public/content');


        // Create record in database
        File::create([
            'fileable_type' => 'content',
            'path' => 'content/' . $fileName,
            'link' => $data['link'],
            'link_target' => $data['link_target'],
            'alt' => $data['alt'],
            'title' => $data['title'],
            'rel' => $data['rel'],
        ]);


        // Make thumbnails
        Helper::makeThumbnails('app/public/content/' . $fileName, File::$sizes['content']);

        return response()->json([], 200);
    }


    /**
     * @param $filename
     * @return bool
     */
    protected function is_animated($filename): bool
    {
        $filecontents = file_get_contents($filename);

        $str_loc = 0;
        $count = 0;
        while ($count < 2) { // There is no point in continuing after we find a 2nd frame

            $where1 = strpos($filecontents, "\x00\x21\xF9\x04", $str_loc);
            if (!$where1) {
                break;
            } else {
                $str_loc = $where1 + 1;
                $where2 = strpos($filecontents, "\x00\x2C", $str_loc);
                if (!$where2) {
                    break;
                } else {
                    if ($where1 + 8 == $where2) {
                        ++$count;
                    }
                    $str_loc = $where2 + 1;
                }
            }
        }

        return $count > 1;
    }

}
