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

/**
 * Class LaboratoryMetasController
 * @package App\Http\Controllers\Admin
 */
class LaboratoryMetasController extends AdminController
{

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('view', 'App\Metas');

        return view('admin.laboratory.metas', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function test(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('test', 'App\Metas');

        $format = $request->input('format', null);
        $product_field = $request->input('field', null);
        $product_id = (int)$request->input('id', null);

        $ret = $this->correctMeta($product_id, $product_field, $format);

        if ($ret === false) {
            return response()->json(['message' => 'کالا با آیدی: ' . $product_id . ' یافت نشد!'], 500);
        }

        return response()->json($ret, 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function run(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('run', 'App\Metas');

        $format = $request->input('format', null);
        $product_field = $request->input('field', null);
        $ids = $request->input('ids', null);

        if ($ids) {
            $ids = explode("\n", $ids);
        }

        $count = 0;
        foreach ($ids as $product_id) {
            $product_id = (int)$product_id;
            $this->correctMeta($product_id, $product_field, $format, true);
            $count++;
        }

        return response()->json(['message' => $count . ' کالا با موفقیت بروزرسانی شد!'], 200);
    }

    /**
     * @param $product_id
     * @param $product_field
     * @param $format
     * @param bool $run
     * @return array|false
     */
    private function correctMeta($product_id, $product_field, $format, bool $run = false): bool|array
    {
        $product = Product::select(['id', 'name', 'title', 'page_title', 'meta_keywords', 'meta_description'])
            ->with([
                'cFields' => function ($query) {
                    $query->select(['name']);
                }
            ])
            ->find($product_id);

        if (!$product) {
            return false;
        }


        $re = '/{.+?}/s';

        preg_match_all($re, $format, $matches, PREG_SET_ORDER, 0);

        $s = [];
        $r = [];
        foreach ($matches as $match) {
            $s[] = $match[0];
            $r[] = $this->getValueByMatchField($product, $match[0]);
        }

        $result = str_replace($s, $r, $format);
        $existing = $product->$product_field;

        if ($run === true) {
            $product->$product_field = $result;
            $product->save();
        }

        return [
            'existing' => $existing,
            'result' => $result
        ];
    }

    /**
     * @param Product $product
     * @param $field
     * @return mixed|string
     */
    private function getValueByMatchField(Product $product, $field): mixed
    {
        $field = str_replace(['{', '}'], ['', ''], $field);
        $temp = explode('.', $field);
        if (count($temp) === 2) {
            if (in_array($temp[0], ['product', 'cfield'])) {
                $f = $temp[1];
                if ($temp[0] === 'product') {
                    return $product->$f;
                } else {
                    foreach ($product->cFields as $cField) {
                        if ($cField->name === $f) {
                            return $this->translateCfieldValue($cField->pivot->value);
                        }
                    }
                }
            }
        }

        return '';
    }

    /**
     * @param string $str
     * @return array|string|string[]
     */
    private function translateCfieldValue(string $str): array|string
    {
        $s = ['GHz'];
        $r = ['گیگا هرتز'];

        return str_replace($s, $r, $str);
    }

}
