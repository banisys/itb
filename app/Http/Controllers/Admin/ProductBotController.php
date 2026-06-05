<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Requests\Admin\ProductBotRequest;
use App\Models\ProductBot;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class ProductBotController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\ProductBot';
    protected $route = 'admin.product-bots';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);


	    list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
		$q = $request->input('q', null);
        $per_page = Setting::get('back.perpage', 20);

        $productbots = ProductBot::where(function ($query) use ($q) {
				if ($q !== null) {
					if (stripos($q, 'id:') === 0) {
						$query->where('id', (int) substr($q, 3));
					} else {
						$query->orWhere('domain', 'like', '%' . $q . '%');
					}
				}
	        })
		    ->orderBy($col, $dir)
            ->paginate($per_page);



	    if ($request->wantsJson()) {
		    return $productbots;
	    }


	    return view($this->route . '.index',
            compact('productbots'),
            [
                'user' => Auth::user(),
            ]);
    }


    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        return [];
    }


    /**
     * @return array|View
     * @throws AuthorizationException
     */
    public function create(): array|View
    {
        list($data, $mergeData) = parent::create1();

        return view($this->route . '.create', $data, $mergeData);
    }

    /**
     * @param $id
     * @return array|View
     * @throws AuthorizationException
     */
    public function edit($id): array|View
    {
        list($data, $mergeData) = parent::edit1($id);

        return view($this->route . '.edit', $data, $mergeData);
    }


    /**
     * @param ProductBotRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(ProductBotRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('domain', 'name_selector', 'title_selector', 'cfield_selector', 'utf8');


        // Create object
        $productBot = ProductBot::create($data);


        return $this->redirect($request, $productBot->id, true);
    }


    /**
     * @param ProductBotRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(ProductBotRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $productBot = ProductBot::findOrFail($id);

        // Get request data
        $data = $request->only('domain', 'name_selector', 'title_selector', 'cfield_selector', 'utf8');

        // Update object
        $productBot->update($data);

        // Return view
        return $this->redirect($request, $productBot->id);
    }

}
