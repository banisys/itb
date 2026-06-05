<?php

namespace App\Http\Controllers\Admin;

use App\Events\CrmEvent;
use App\Http\Requests\Admin\StoreRelation2Request;
use App\Models\StoreRelation2;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use App\Http\Controllers\AdminController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class StoreRelation2Controller extends AdminController
{

    protected $model = 'App\Models\StoreRelation2';
    protected $route = 'admin.store-relation2';


    /**
     * @param StoreRelation2Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(StoreRelation2Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('store_id', 'text', 'relation_tags');


        // onlyown check
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);
        $seller_user = User::findOrFail($data['store_id']);
        if ($onlyOwn) {
            if (!$seller_user->sales_expert || $seller_user->sales_expert->id !== $user->id) {
                abort(404);
            }
        }

        $user = Auth::user();
        $data['admin_id'] = $user->id;

        // Create object
        $storeRelation = StoreRelation2::create($data);

        $storeRelation->tags()->sync($data['relation_tags']);

        // event
        $seller = $seller_user->seller;
        event(new CrmEvent($seller->user));

        return response()->json(['message' => __('Successfully created.')], 200);
    }


    /**
     * @param StoreRelation2Request $request
     * @param $id
     * @return JsonResponse
     */
    public function update(StoreRelation2Request $request, $id): JsonResponse
    {
        $user = Auth::user();
        $now = Carbon::now();
        $now->subSeconds(300);

        // Get object
        $storeRelation = StoreRelation2::findOrFail($id);

        // Check authorization
        if ($user->cant('update', $this->model)) {
            if ($storeRelation->updated_at < $now->format('Y-m-d H:i:s')) {
                return response()->json(['message' => __('Can not save!')], 403);
            }
        }

        // Get request data
        $data = $request->only('store_id', 'text', 'relation_tags');

        // onlyown check
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);
        $seller_user = User::findOrFail($data['store_id']);
        if ($onlyOwn) {
            if (!$seller_user->sales_expert || $seller_user->sales_expert->id !== $user->id) {
                abort(404);
            }
        }

        if ($storeRelation->admin_id !== $user->id) {
            return response()->json(['message' => __('Can not save!')], 403);
        }

        // Update object
        $storeRelation->update($data);
        $storeRelation->tags()->sync($data['relation_tags']);

        // event
        $seller = $seller_user->seller;
        event(new CrmEvent($seller->user));

        // redirect
        return response()->json(['message' => __('Successfully updated.')], 201);
    }


    /**
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $user = Auth::user();
        $now = Carbon::now();
        $now->subSeconds(300);

        // Get object
        $storeRelation = StoreRelation2::findOrFail($id);

        // Check authorization
        if ($user->cant('delete', $this->model)) {
            if ($storeRelation->updated_at < $now->format('Y-m-d H:i:s')) {
                return response()->json(['message' => __('Can not delete!')], 403);
            }
        }

        try {
            $seller = $storeRelation->store->seller;

            if ($storeRelation->admin_id !== $user->id) {
                return response()->json(['message' => __('Can not delete!')], 403);
            }

            $storeRelation->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }

        // event
        event(new CrmEvent($seller->user));

        return response()->json(['message' => __('Successfully deleted.')], 200);
    }

}
