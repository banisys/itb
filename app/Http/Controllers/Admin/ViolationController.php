<?php

namespace App\Http\Controllers\Admin;

use App\Models\Violation;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

/**
 * Class ViolationController
 * @package App\Http\Controllers\Admin
 * October 28, 2023
 */
class ViolationController extends AdminController
{

    protected $model = 'App\Models\Violation';
    protected $route = 'admin.violations';


    /**
     * @param Request $request
     * @return Application|LengthAwarePaginator|Factory|View|\Illuminate\Foundation\Application
     * @throws AuthorizationException
     * October 28, 2023
     */
    public function index(Request $request): \Illuminate\Foundation\Application|View|Factory|LengthAwarePaginator|Application
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));
            $q = $request->input('q', null);
            $product_id = $request->input('product_id', null);
            $user_id = $request->input('user_id', null);
            $notify = $request->input('notify', null);
            $num = $request->input('num', null);
            $price_status = $request->input('price_status', null);
            $cause = $request->input('cause', null);
            $per_page = Setting::get('back.perpage', 20);

            return Violation::with(
                [
                    'price.product',
                    'price.user.seller',
                    'price.userActions.user' => function ($query) {
                        $query->select('id', 'name');
                    }
                ])
                ->searchId($q)
                ->search($q)
                ->where(function ($query) use ($product_id) {
                    if ($product_id !== null) {
                        $product_id = (integer) $product_id;
                        if (is_numeric($product_id)) {
                            $query->whereHas('price.product', function ($query) use ($product_id) {
                                $query->where('id', $product_id);
                            });
                        }
                    }
                })
                ->where(function ($query) use ($user_id) {
                    if ($user_id !== null) {
                        $user_id = (integer) $user_id;
                        if (is_numeric($user_id)) {
                            $query->whereHas('price.user', function ($query) use ($user_id) {
                                $query->where('id', $user_id);
                            });
                        }
                    }
                })
                ->where(function ($query) use ($notify) {
                    if ($notify !== null) {
                        $notify = (integer) $notify;
                        if (in_array($notify, [0, 1])) {
                            $query->where('notify', $notify);
                        }
                    }
                })
                ->where(function ($query) use ($num) {
                    if ($num !== null) {
                        $num = (integer) $num;
                        if (in_array($num, [1, 2, 3, 4])) {
                            $query->where('num', $num);
                        }
                    }
                })
                ->where(function ($query) use ($price_status) {
                    if ($price_status !== null) {
                        if (in_array($price_status, ['p', 'u', 's'])) {
                            $query->whereHas('price', function ($query) use ($price_status) {
                                $query->where('status', $price_status);
                            });
                        }
                    }
                })
                ->where(function ($query) use ($cause) {
                    if ($cause !== null) {
                        if (in_array($cause, ['guaranty', 'different', 'fake', 'stoke', 'notexists', 'notupdate', 'notsame'])) {
                            $query->where('cause', $cause);
                        }
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

        return view($this->route . '.index',
            [
                'user' => Auth::user(),
            ]);
    }


    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);

        $violation = Violation::findOrFail($id);

        // check if this price has greather num then error
        $num_violations = $violation->num;
        $num = Violation::where('num', '>', $num_violations)->where('price_id', $violation->price_id)->count();
        if ($num) {
            return response()->json(['message' => __('Please remove greather violations first!')], 500);
        }

        $price = $violation->price;
        $seller = $price->user->seller;

        try {
            $violation->delete();
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }

        // update seller
        $seller->negative_score = $seller->negative_score - $num_violations;
        $seller->save();


        // update price
        $price->num_violations = $price->num_violations - 1;
        $price->suspend_end_at = null;
        $price->status = $price->status === 's' ? 'u' : $price->status;
        $price->timestamps = false;
        $price->save();


        return response()->json(['message' => __('Successfully Removed.')], 200);
    }

}
