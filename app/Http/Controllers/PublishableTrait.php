<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait PublishableTrait
{
    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function publish($id): JsonResponse
    {
        $model = $this->model;

        // Check authorization
        $this->authorize('status', $model);


        $item = $model::findOrFail($id);
        $item->update(['status' => ($item->status == 'p' ? 'u' : 'p')]);


        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bPublish(Request $request): JsonResponse
    {
        $model = $this->model;

        // Check authorization
        $this->authorize('status', $model);


        $ids = $request->input('ids');
        $model::find($ids)->each(function ($item, $key) {
            $item->update(['status' => 'p']);
        });


        return response()->json(['success' => count($ids) . __('items successfully published!'), 'error' => ''], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bUnpublish(Request $request): JsonResponse
    {
        $model = $this->model;

        // Check authorization
        $this->authorize('status', $model);


        $ids = $request->input('ids');
        $model::find($ids)->each(function ($item, $key) {
            $item->update(['status' => 'u']);
        });


        return response()->json(['success' => count($ids) . __('items successfully unpublished!'), 'error' => ''], 200);
    }


}
