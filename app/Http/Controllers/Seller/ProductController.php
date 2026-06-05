<?php

namespace App\Http\Controllers\Seller;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Auth;

class ProductController extends SellerController
{


    /**
     * @param Request $request
     * @return false
     */
    public function index(Request $request): bool
    {
        if (!$request->wantsJson()) {
            return false;
        }
        $user = Auth::user();

        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $category_id = $request->input('category_id', null);
        $parent_category_id = $request->input('parent_category_id', null);
        $brand_id = $request->input('brand_id', null);
        $per_page = 10;
        return Product::select('id', 'category_id', 'brand_id', 'name', 'lock_pricing')
            ->with(['category', 'brand'])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('name', 'like', '%' . $q . '%')
                            ->orWhere('title', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where('status', 'p')
            ->where(function ($query) use ($category_id) {
                if ($category_id !== null) {
                    $category_ids = array_map(function ($c) {
                        return $c['id'];
                    }, Category::descendantsAndSelf($category_id)->toArray());

                    $query->whereIn('category_id', $category_ids);
                }
            })
            ->where(function ($query) use ($parent_category_id) {
                if ($parent_category_id !== null) {
                    $category_ids = array_map(function ($c) {
                        return $c['id'];
                    }, Category::descendantsAndSelf($parent_category_id)->toArray());

                    $query->whereIn('category_id', $category_ids);
                }
            })
            ->where(function ($query) use ($brand_id) {
                if ($brand_id !== null) {
                    $query->where('brand_id', $brand_id);
                }
            })
            //->whereNotIn('id', $nids)
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

}
