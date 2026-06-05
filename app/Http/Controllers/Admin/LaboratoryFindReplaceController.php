<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Models\Product;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;

/**
 * Class LaboratoryFindReplaceController
 * @package App\Http\Controllers\Admin
 */
class LaboratoryFindReplaceController extends AdminController
{

    protected $model = 'App\Models\FindReplace';
    private ?string $find = null;
    private ?string $replace = null;
    private ?array $ids = null;
    private ?array $fields = null;
    private ?array $finds = null;

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function test(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('test', $this->model);

        $validator = Validator::make($request->all(), [
                'find' => [
                    'bail',
                    'required',
                ],
            ]
        );

        // check requested data validation
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors(), 'message' => 'The given data was invalid.'], 422);
        }

        $fields = $this->getFields();
        $message = '';
        foreach ($fields as $field => $field_fa) {
            $count = $this->getCount($field);

            $ids = '';
            if ($count) {
                $ids = $this->getSomeIds($field);
            }

            $message = $message . $field_fa . ': ' . $count . ' مورد ' . ($ids ? '(' . $ids . ', ...)' : '') . "\n";
        }

        return response()->json(['message' => $message], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function run(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('run', $this->model);

        $validator = Validator::make($request->all(), [
                'find' => [
                    'bail',
                    'required',
                ],
                'replace' => [
                    'bail',
                    'required',
                ],
            ]
        );

        // check requested data validation
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors(), 'message' => 'The given data was invalid.'], 422);
        }

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('view', $this->model);

        return view('admin.laboratory.find-replace', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * @return mixed|string|null
     */
    private function getFind(): mixed
    {
        if (!$this->find) {
            $request = Request::capture();
            $this->find = $request->input('find', '');
        }

        return $this->find;
    }

    /**
     * @return mixed|string|null
     */
    private function getReplace(): mixed
    {
        if (!$this->replace) {
            $request = Request::capture();
            $this->replace = $request->input('replace', '');
        }

        return $this->replace;
    }

    /**
     * @return array|null
     */
    private function getIds(): ?array
    {
        if (!$this->ids) {
            $request = Request::capture();
            $request_ids = $request->input('ids', []);
            $ids = [];
            foreach ($request_ids as $id) {
                if ((int)$id) {
                    $ids[] = (int)$id;
                }
            }
            $this->ids = $ids;
        }

        return $this->ids;
    }

    /**
     * @return string[]|null
     */
    private function getFields(): ?array
    {
        if (!$this->fields) {
            $this->fields = [
                'api_products.name' => 'نام کالا',
                'api_products.title' => 'نام انگلیسی کالا',
                'api_products.page_title' => 'عنوان مرورگر',
                'api_products.meta_keywords' => 'عبارات کلیدی',
                'api_products.meta_description' => 'توضیحات متا',
                'api_product_descriptions.description' => 'شرح کالا',
            ];
        }

        return $this->fields;
    }

    /**
     * @return array|null
     */
    private function getFinds(): ?array
    {
        if (!$this->finds) {
            $find = $this->getFind();

            $this->finds = [
                '% ' . $find . ' %',
                $find . ' %',
                '% ' . $find,
                $find,
            ];
        }

        return $this->finds;
    }

    /**
     * @param $field
     * @return mixed
     */
    private function getCount($field): mixed
    {
        return $this->getQuery($field)->count();
    }

    /**
     * @param $field
     * @return mixed
     */
    private function getQuery($field): mixed
    {
        $fields = $this->getFields();
        $ids = $this->getIds();
        $finds = $this->getFinds();

        return Product::select(array_keys($fields))
            ->leftJoin('api_product_descriptions', 'api_product_descriptions.product_id', '=', 'api_products.id')
            ->where('status', 'p')
            ->where(function ($query) use ($ids) {
                if (count($ids)) {
                    $query->whereIn('api_products.id', $ids);
                }
            })
            ->where(function ($query) use ($finds, $field) {
                $query->where($field, 'like', $finds[0]);
                foreach ($finds as $find) {
                    $query->orWhere($field, 'like', $find);
                }
            });
    }

    /**
     * @param $field
     * @return string
     */
    private function getSomeIds($field): string
    {
        $fields = $this->getFields();

        $ret = $this->getQuery($field)
            ->select(array_merge(array_keys($fields), ['api_products.id']))
            ->take(20)
            ->get();

        $result = [];
        foreach ($ret as $item) {
            $result[] = '<a href="' . route('admin.products.edit', ['product' => $item->id]) .
                '" target="_blank">' . $item->id . '</a>';
        }

        return join(', ', $result);
    }

}
