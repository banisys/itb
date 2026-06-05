<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DestroyableTrait;
use App\Http\Requests\Admin\ProductBotReaderRequest;
use App\Lib\Crawler;
use App\Models\ProductBotReader;
use App\Models\Seller;
use App\Models\SellerProduct;
use App\Models\User;
use ErrorException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ProductBotReaderController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\ProductBotReader';
    protected $route = 'admin.product-bot-readers';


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
        $status = $request->input('status', null);
        $active = $request->input('active', null);
        $products_list_link_type = $request->input('products_list_link_type', null);
        $per_page = Setting::get('back.perpage', 20);

        $productbotreaders = ProductBotReader::with(['user.seller'])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $user_ids = array_map(function ($s) {
                            return $s['user_id'];
                        }, Seller::orWhere('store_name', 'like', '%' . $q . '%')
                            ->orWhere('website', 'like', '%' . $q . '%')
                            ->get()
                            ->toArray());

                        $query->whereIn('user_id', $user_ids);
                    }
                }
            })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->where(function ($query) use ($active) {
                if ($active !== null) {
                    $query->where('active', $active);
                }
            })
            ->where(function ($query) use ($products_list_link_type) {
                if ($products_list_link_type !== null) {
                    $query->where('products_list_link_type', $products_list_link_type);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);

        if ($request->wantsJson()) {
            return $productbotreaders;
        }

        return view($this->route . '.index', compact('productbotreaders'),
            [
                'user' => Auth::user(),
            ])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }


    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        return [
            'user' => Auth::user(),
            'seller' => $item?->user->seller,
        ];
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
     * @param ProductBotReaderRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(ProductBotReaderRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('name_selector', 'title_selector', 'cfields_name_selector', 'cfields_value_selector',
            'user_id', 'images_selector', 'images_attr',
            'description_selector', 'products_list_link', 'products_list_link_type',
            'active');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['active']);
        }

        // Check seller has an active membership_service
        $seller_user = User::findOrFail($data['user_id']);
        $membership_service = $seller_user->membershipService;
        if (!$membership_service || $membership_service->active !== 1) {
            return redirect()->back()->with('danger', __('The seller :seller has not an active membership service yet!', ['seller' => $seller_user->seller->store_name]));
        }

        if (isset($data['active'])) {
            $data['active'] = 1;
        }

        // Check for unique user_id
        $temp = ProductBotReader::where('user_id', $data['user_id'])->first();
        if ($temp) {
            $link = ' <a href="' . route('admin.product-bot-readers.edit', [$temp->id]) . '">' . __('View') . '</a>';
            return redirect()->back()->with('danger', __('The product bot reader allready defined for this seller!') . $link);
        }

        if ($data['products_list_link_type'] !== 'list') {
            $temp = explode(";", $data['products_list_link']);
            $data['products_list_link'] = isset($temp[0]) ? $temp[0] : '';
        }

        // Create object
        $productBotReader = ProductBotReader::create($data);

        $links = [];
        $method = 'getListLink' . ucfirst($data['products_list_link_type']);
        if (method_exists($this, $method)) {
            $links = $this->$method($data['products_list_link']);
        }

        // Save seller products
        foreach ($links as $i => $link) {
            if ($link) {
                $temp = SellerProduct::where('url', $link)->first();
                if (!$temp) {
                    SellerProduct::create([
                        'user_id' => $data['user_id'],
                        'url' => $link,
                    ]);
                }
            }
        }

        return $this->redirect($request, $productBotReader->id, true);
    }


    /**
     * @param ProductBotReaderRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(ProductBotReaderRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        $productBotReader = ProductBotReader::findOrFail($id);

        // Get request data
        $data = $request->only('name_selector', 'title_selector', 'cfields_name_selector', 'cfields_value_selector',
            'user_id', 'images_selector', 'images_attr',
            'description_selector', 'products_list_link', 'products_list_link_type',
            'active');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['active']);
        }


        if (isset($data['active'])) {
            $data['active'] = 1;
        }


        // Update data
        $productBotReader->update($data);


        // Save seller products
        $links = [];
        $method = 'getListLink' . ucfirst($data['products_list_link_type']);
        if (method_exists($this, $method)) {
            $links = $this->$method($data['products_list_link']);
        }


        // Save seller products
        foreach ($links as $i => $link) {
            if ($link) {
                $temp = SellerProduct::where('url', $link)->first();
                if (!$temp) {
                    SellerProduct::create([
                        'user_id' => $productBotReader->user_id,
                        'url' => $link,
                    ]);
                }
            }
        }


        // Return view
        return $this->redirect($request, $productBotReader->id);
    }

    /**
     * @param $data
     * @return array
     */
    protected function getListLinkList($data): array
    {
        $data = explode(";", $data);
        foreach ($data as $i => $link) {
            $link = trim($link);
            $data[$i] = $link;
        }

        return $data;
    }

    /**
     * @param $data
     * @return array
     */
    protected function getListLinkSitemap($data): array
    {
        $result = [];
        StreamParser::xml($data)->each(function(Collection $link) use (&$result) {
            $result[] = trim($link->get('loc'));
        });

        return $result;
    }

    /**
     * @param Request $request
     * @return JsonResponse|void
     * @throws ErrorException
     */
    public function read(Request $request)
    {
        // Get request data
        $data = $request->only('url', 'name_selector', 'title_selector', 'cfields_name_selector', 'cfields_value_selector',
            'images_selector', 'description_selector', 'seller_product_id', 'test_mode', 'images_attr');

        $sellerProduct = null;
        if (isset($data['seller_product_id']) && $data['seller_product_id']) {
            $sellerProduct = SellerProduct::findOrFail($data['seller_product_id']);
        }

        if ($sellerProduct) {
            $url = $sellerProduct->url;
            $data = [
                'id' => $sellerProduct->id,
                'url' => $url,
                'name_selector' => $sellerProduct->user->productBotReader->name_selector,
                'title_selector' => $sellerProduct->user->productBotReader->title_selector,
                'cfields_name_selector' => $sellerProduct->user->productBotReader->cfields_name_selector,
                'cfields_value_selector' => $sellerProduct->user->productBotReader->cfields_value_selector,
                'images_selector' => $sellerProduct->user->productBotReader->images_selector,
                'description_selector' => $sellerProduct->user->productBotReader->description_selector,
                'images_attr' => $sellerProduct->user->productBotReader->images_attr,
            ];
        } else {
            $data['id'] = 0;
        }

        $crawler = new Crawler();
        $ret = $crawler->runProduct($data);


        if (isset($data['test_mode']) && $data['test_mode']) {
            foreach ($ret['return'] as $url => &$item) {
                $item['description'] = mb_substr($item['description'], 0, 1000) . '...';
            }
            print_r($data);
            print_r($ret);
        } else {
            return response()->json(['data' => $data, 'ret' => $ret], 200);
        }
    }

}
