<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait DestroyableTrait
{


    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        $model = $this->model;
        // Check authorization
        $this->authorize('delete', $model);
        try {
            $model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }


        return response()->json([], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bDestroy(Request $request): JsonResponse
    {
        $ids = $request->input('ids');


        foreach ($ids as $i => $id) {
            $ret = $this->destroy($id);
            if ($ret->status() != 200)
                return response()->json($ret->getData(), 500);
        }


        return response()->json(['success' => count($ids) . __('items successfully deleted!'), 'error' => ''], 200);
    }

}
