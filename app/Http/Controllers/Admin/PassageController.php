<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Models\Passage;
use App\Models\Product;
use App\Models\Seller;
use App\Models\State;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

/**
 * Class PassageController
 * @package App\Http\Controllers\Admin
 */
class PassageController extends AdminController
{

    protected $model = 'App\Models\Passage';

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Factory|Response|View
     * @throws AuthorizationException
     */
    public function index(Request $request)
    {
        $this->authorize('_list', $this->model);

        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request['sort']);
            return response(Passage::
            where(function ($query) use ($request) {
                if ($request->q) {
                    $query->where('name', 'like', '%' . $request->q . '%');
                }
                if ($request->state_id && !$request->city_id) {
                    $state = State::findOrFail($request->state_id);
                    $query->whereIn('city_id', $state->cities()->pluck('id')->toArray());
                } elseif ($request->city_id) {
                    $query->where('city_id', $request->city_id);
                }
            })->
            with(['sellers' => function ($q1) {
                $q1->
                select('id', 'user_id', 'passage_id','store_name')->
                with(['user' => function ($q2) {
                    $q2->select(['id', 'name']);
                }]);
            }])->
            withCount('sellers')->
            with(['city', 'city.state'])->
            where(function ($query) use ($request) {
                if ($request->q) {
                    if (str_contains($request->q, 'id:') && isset(explode('id:', $request->q)[1])) {
                        $query->where('id', (int)explode('id:', $request->q)[1]);
                    } else {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    }
                }
            })->
            orderBy($col, $dir)->
            paginate(20));
        } else {
            return view('admin.passages.index', [
                'user' => Auth::user(),
                'states' => State::with('cities')->get()
            ]);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        $products = $this->getProducts($request);

        foreach ($products['products']['data'] as $key => $product) {
            $product = Product::with('image')->find($product['id']);
            if (!$product) {
                continue;
            }
            $variable_group = $product->variableGroups()->first();
            if ($variable_group) {
                $variable_group['variables'] = $variable_group->variables()->with([
                    'product' => function ($query) {
                        $query->select('id', 'name');
                    },
                ])->get()->toArray();
            }
            $product['variable_group'] = $variable_group;
            $products['products']['data'][$key] = $product;
        }
        return response()->json($products);
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function store(Request $request)
    {
        $this->authorize('create', $this->model);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'max:191'],
            'lat' => ['required'],
            'lon' => ['required'],
            'zoom' => ['required'],
            'user_ids' => ['nullable'],
            'city_id' => ['required'],
        ]);
        $validator->validate();
        $passage = Passage::create([
            'name' => $request->name,
            'lat' => $request->lat,
            'lon' => $request->lon,
            'zoom' => $request->zoom,
            'city_id' => $request->city_id
        ]);
        foreach ($request->user_ids as $user_id) {
            $user = User::findOrFail($user_id);
            if ($user->seller) {
                $user->seller->passage_id = $passage->id;
                $user->seller->save();
            }
        }
        return response(['message' => 'done !!']);
    }

    /**
     * @param Request $request
     * @param $passage_id
     * @return Application|ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function update(Request $request, $passage_id)
    {
        $this->authorize('update', $this->model);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'max:191'],
            'lat' => ['required'],
            'lon' => ['required'],
            'zoom' => ['required'],
            'user_ids' => ['nullable'],
            'city_id' => ['required'],
        ]);
        $validator->validate();
        $passage = Passage::findOrFail($passage_id);
        $passage->update([
            'name' => $request->name,
            'lat' => $request->lat,
            'lon' => $request->lon,
            'zoom' => $request->zoom,
            'city_id' => $request->city_id
        ]);
        $passage->sellers()->update(['passage_id' => null]);
        foreach ($request->user_ids as $user_id) {
            $user = User::findOrFail($user_id);
            if ($user->seller) {
                $user->seller->passage_id = $passage->id;
                $user->seller->save();
            }
        }
        return response(['message' => 'done !!']);
    }

    /**
     * @param $passage_id
     * @return Application|ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function destroy($passage_id)
    {
        $this->authorize('delete', $this->model);

        $passage = Passage::findOrFail($passage_id);
        Seller::where('passage_id', $passage_id)->update([
            'passage_id' => null
        ]);
        $passage->delete();
        return response(['message' => 'done!'], 200);
    }

}
