<?php

namespace App\Http\Controllers\Admin;

use App\Models\File;
use App\Helpers\Helper;
use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\SpecialSuggestionRequest;
use App\Models\SpecialSuggestion;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;


class SpecialSuggestionController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\SpecialSuggestion';
    protected $route = 'admin.special-suggestions';


    /**
     * @param Request $request
     * @return LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);

	    list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
		$q = $request->input('q', null);
        $status = $request->input('status', null);
        $widget_id = $request->input('widget_id', null);
        $per_page = Setting::get('back.perpage', 20);

        return SpecialSuggestion::with('image')
                    ->where('widget_id', $widget_id)
                    ->where(function ($query) use($q) {
                                    if ($q !== null) {
                                        if (stripos($q, 'id:') === 0)
                                        {
                                            $query->where('id', (int) substr($q, 3));
                                        }
                                        else
                                        {
                                            $query
                                                ->orWhere('button1', 'like', '%' . $q . '%')
                                                ->orWhere('button2', 'like', '%' . $q . '%');
                                        }
                                    }
                                })
                    ->where(function ($query) use($status) {
                        if ($status !== null) {
                            $query->where('status', $status);
                        }
                    })
                    ->where(function ($query) use($widget_id) {
                        if ($widget_id !== null) {
                            $query->where('widget_id', $widget_id);
                        }
                    })
                        ->orderBy($col, $dir)
                        ->paginate($per_page);
    }


    /**
     * @param SpecialSuggestionRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(SpecialSuggestionRequest $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('widget_id', 'button1', 'button1_link', 'button2', 'button2_link', 'ordering',
            'status', 'start_at', 'end_at', 'price', 'price_with_discount', 'description',
            'link', 'link_target', 'alt', 'title', 'rel', 'note');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $specialSuggestion = SpecialSuggestion::create($data);

        // Upload file
        $file = $request->file('image', null);
        if ($file !== null) {
            $fileName = Helper::secureUpload($file, 'public/banners');

            // Update record in database
            File::create([
                'fileable_id' => $specialSuggestion->id,
                'fileable_type' => 'specialsuggestion',
                'path' => 'banners/' . $fileName,

                'link' => $data['link'],
                'link_target' => $data['link_target'],
                'alt' => $data['alt'],
                'title' => $data['title'],
                'ordering' => 0,
                'rel' => $data['rel'],
            ]);

            // Make thumbnails
            $fileExt = $file->getClientOriginalExtension();
            if ($fileExt !== 'gif') {
                Helper::makeThumbnails('app/public/banners/' . $fileName, File::$sizes['specialsuggestion']);
            }
        }


        return response()->json([], 200);
    }


    /**
     * @param SpecialSuggestionRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(SpecialSuggestionRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $specialSuggestion = SpecialSuggestion::findOrFail($id);

        // Get request data
        $data = $request->only('widget_id', 'button1', 'button1_link', 'button2', 'button2_link', 'ordering',
            'status', 'start_at', 'end_at', 'price', 'price_with_discount', 'description',
            'link', 'link_target', 'alt', 'title', 'rel', 'note');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update object
        $specialSuggestion->update($data);

        // Upload file
        $file = $request->file('image', null);
        if ($file !== null) {
            $fileName = Helper::secureUpload($file, 'public/banners');

            $image = $specialSuggestion->image;

            // Update record in database
            $image->update([
                'fileable_id' => $specialSuggestion->id,
                'fileable_type' => 'specialsuggestion',
                'path' => 'banners/' . $fileName,

                'link' => $data['link'],
                'link_target' => $data['link_target'],
                'alt' => $data['alt'],
                'title' => $data['title'],
                'ordering' => 0,
                'rel' => $data['rel'],
            ]);

            // Make thumbnails
            $fileExt = $file->getClientOriginalExtension();
            if ($fileExt !== 'gif') {
                Helper::makeThumbnails('app/public/banners/' . $fileName, File::$sizes['specialsuggestion']);
            }
        }
        else {
            $specialSuggestion->image->update($data);
        }

        // Return view
        return response()->json([], 201);
    }

}
