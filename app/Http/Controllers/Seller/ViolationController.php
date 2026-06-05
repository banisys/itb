<?php


namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ViolationController extends SellerController
{

    /**
     * /seller/messages
     *
     * @param Request $request
     * @return LengthAwarePaginator|View
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        $user = Auth::user();

        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));
            $per_page = 10;// Setting::get('back.perpage', 10);
            $num = $request->input('num', null);

            return $user->violations()
                ->with(['price.product'])
                ->where(function ($query) use ($num) {
                    // filter on num
                    if ($num !== null) {
                        $query
                            ->where('num', $num)
                            ->whereHas('price.product', function ($query) use ($num) {
                                $query->where('num_violations', $num);
                            });
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

        // Load page component and modules
        $data = $this->loadPage();
        $data['user'] = $user;

        return view('seller.violations.index', $data);
    }

}
