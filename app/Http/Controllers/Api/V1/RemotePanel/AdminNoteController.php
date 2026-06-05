<?php

namespace App\Http\Controllers\Api\V1\RemotePanel;

use App\Http\Controllers\Controller;
use App\Interfaces\IList;
use App\Lib\Traits\IndexQueryTrait;
use App\Models\AdminNote;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * hadi
 * April 30, 2024
 * 11:45
 */
class AdminNoteController extends Controller implements IList
{

    use IndexQueryTrait;

    private string $model = AdminNote::class;

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        // authorization
        $this->authorize('_list', $this->model);

        // pre
        $this->preIndexQuery($request, $per_page, $sort_field, $sort_direction, $q, $filters);

        // list of admin notes
        $admin_notes = $this
            ->getQuery()

            // search
            ->when(null !== $q, function ($query) use ($q) {
                $query->search($q);
            })

            // noteable_id & noteable_type
            ->when(null !== $filters['noteable_id'] && $this->model->hasFilter($filters['noteable_type'], 'noteable_types'),
                function ($query) use ($filters) {
                    $query->filterPolymorphism($filters['noteable_id'], $filters['noteable_type']);
                })
            ->orderBy($sort_field, $sort_direction)
            ->paginate($per_page);

        // post
        $this->postIndexQuery($admin_notes);

        // response
        return response()->json($admin_notes);
    }

    /**
     * @return Builder
     *
     * hadi
     * April 30, 2024
     * 11:53
     */
    public function getQuery(): Builder
    {
        return $this->model::select(['id', 'user_id', 'noteable_id', 'noteable_type', 'text']);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * April 30, 2024
     * 11:53
     */
    public function sorts(Request $request): JsonResponse
    {
        return response()->json([
            'id', 'updated_at', 'created_at'
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', $this->model);

        $data = $request->only(['text', 'noteable_id', 'noteable_type']);

        $this->validation($data);

        $data['id'] = auth('sanctum')->user()->id;
        $this->model::create($data);

        return response()->json(['message' => 'Successfully created!']);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function update(Request $request, $id): JsonResponse
    {
        $this->authorize('update', $this->model);

        $admin_note = $this->model::findOrFail($id);

        $data = $request->only(['text']);

        $this->validation($data, true);

        $admin_note->update($data);

        return response()->json(['message' => 'Successfully saved!']);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        $this->authorize('delete', $this->model);

        $admin_note = $this->model::findOrFail($id);
        try {
            $admin_note->delete();
            return response()->json(['message' => 'Successfully deleted!']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'An error occurred!'], 500);
        }
    }


    /**
     * @param array $data
     * @param bool $edit
     * @return void
     * @throws ValidationException
     */
    private function validation(array $data, bool $edit = false): void
    {
        $v = [
            'text' => 'max:1024|required',
            'noteable_id' => 'required',
            'noteable_type' => 'required|in:' . join(',', array_keys(AdminNote::$noteable_types)),
        ];

        if (true === $edit) {
            unset($v['noteable_id'], $v['noteable_type']);
        }

        Validator::make($data, $v)->validate();
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * April 30, 2024
     * 11:54
     */
    public function filters(Request $request): JsonResponse
    {
        return response()->json([
            'noteable_id' => [
                'type' => 'select',
                'options' => [],
            ],
            'noteable_type' => [
                'type' => 'select',
                'options' => AdminNote::$noteable_types,
            ],
        ]);
    }
}